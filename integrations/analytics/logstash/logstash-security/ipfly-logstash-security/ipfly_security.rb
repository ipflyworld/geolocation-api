# IPFly for the Logstash ruby filter. One instance may serve multiple workers.
require 'net/http'
require 'json'
require 'ipaddr'
require 'openssl'
require 'uri'

def register(params)
  @token = ENV.fetch('IPFLY_TOKEN').strip
  raise ArgumentError, 'Set IPFLY_TOKEN' if @token.empty?
  @source = params.fetch('source', '[source][ip]')
  @target = params.fetch('target', '[ipfly][security]')
  @fields = %w[security.is_vpn security.is_proxy security.is_tor security.is_anonymous security.is_datacenter security.is_icloud_relay security.is_threat security.is_known_attacker security.is_known_abuser].freeze
  @excluded = %w[0.0.0.0/8 10.0.0.0/8 100.64.0.0/10 127.0.0.0/8 169.254.0.0/16
    172.16.0.0/12 192.0.0.0/24 192.0.2.0/24 192.168.0.0/16 198.18.0.0/15
    198.51.100.0/24 203.0.113.0/24 224.0.0.0/3 2001:db8::/32 2002::/16
    2001::/32 3fff::/20].map { |cidr| IPAddr.new(cidr) }.freeze
  @v6 = IPAddr.new('2000::/3')
  @mutex = Mutex.new
  @cache = {}
  @next_request = 0.0
  @interval = Float(params.fetch('min_interval',0.25))
  raise ArgumentError, 'min_interval must be at least 0.1' unless @interval.between?(0.1, 3600)
end

def ipfly_address(raw)
  return nil unless raw.is_a?(String) && raw.bytesize <= 45 && raw.match?(/\A[0-9a-fA-F:.]+\z/)
  ip = IPAddr.new(raw)
  ip = ip.native if ip.ipv4_mapped?
  return nil if ip.ipv6? && !@v6.include?(ip)
  return nil if @excluded.any? { |range| range.include?(ip) }
  ip.to_s
rescue IPAddr::Error, ArgumentError
  nil
end

def ipfly_lookup(ip)
  query = {'ip'=>ip, 'token'=>@token, 'fields'=>@fields.join(',')}
  query['include'] = 'security'
  http = Net::HTTP.new('ipfly.world',443,nil)
  http.use_ssl = true
  http.verify_mode = OpenSSL::SSL::VERIFY_PEER
  http.open_timeout = 2
  http.read_timeout = 3
  http.max_retries = 0
  response = http.get('/api?' + URI.encode_www_form(query))
  return :paused if %w[401 403 429].include?(response.code)
  return :failed unless response.code == '200' && response.body.bytesize <= 65536
  payload = JSON.parse(response.body)
  return :failed unless payload.is_a?(Hash) && !payload.key?('error')
  result = {}
  @fields.each do |field|
    path = field.split('.')
    value = payload.dig(*path)
    if path.first == 'security'
      next unless value == true || value == false
      result[path.last] = value
    elsif value.is_a?(String) || value.is_a?(Numeric)
      next if value.to_s.empty?
      node = path.length == 1 ? result : (result[path.first] ||= {})
      node[path.last] = value.to_s
    end
  end
  result.empty? ? :unavailable : result
rescue StandardError
  :failed # Never log exceptions containing the request URL.
end

def filter(event)
  ip = ipfly_address(event.get(@source))
  return [event] if ip.nil? || !event.get(@target).nil?
  now = Process.clock_gettime(Process::CLOCK_MONOTONIC)
  result = @mutex.synchronize do
    hit = @cache[ip]
    if hit && hit.first > now
      hit.last
    elsif now < @next_request
      :throttled
    else
      @next_request = now + @interval
      nil
    end
  end
  if result.nil?
    result = ipfly_lookup(ip)
    @mutex.synchronize do
      @next_request = now + 60 if result == :paused
      @cache.shift if @cache.size >= 4096
      @cache[ip] = [now + (result.is_a?(Hash) ? 1800 : 60), result]
    end
  end
  if result.is_a?(Hash)
    event.set(@target,JSON.parse(JSON.generate(result)))
  else
    event.tag('_ipfly_security_' + result.to_s)
  end
  [event]
end
