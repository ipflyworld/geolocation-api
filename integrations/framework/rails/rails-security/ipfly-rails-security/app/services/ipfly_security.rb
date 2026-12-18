# IPFly Security 1.0.0
require 'ipaddr'
require 'uri'
require 'json'
require 'net/http'
require 'openssl'

class IpflySecurity
  FIELDS = %w[security.is_vpn security.is_proxy security.is_tor security.is_datacenter security.is_anonymous security.is_icloud_relay security.is_known_abuser security.is_known_attacker security.is_threat security.is_bogon].freeze
  SECURITY = true
  EXCLUDED = %w[0.0.0.0/8 10.0.0.0/8 100.64.0.0/10 127.0.0.0/8 169.254.0.0/16
    172.16.0.0/12 192.0.0.0/24 192.0.2.0/24 192.168.0.0/16 198.18.0.0/15
    198.51.100.0/24 203.0.113.0/24 224.0.0.0/3 2001:db8::/32 2002::/16
    2001::/32 3fff::/20].map { |cidr| IPAddr.new(cidr) }.freeze
  GLOBAL_V6 = IPAddr.new('2000::/3')

  def self.for_request(request)
    request.env['ipfly.security'] ||= lookup(request.remote_ip.to_s)
  end

  def self.lookup(raw)
    token = ENV['IPFLY_TOKEN'].to_s.strip
    return {} if token.empty? || !raw.is_a?(String) || raw.bytesize > 45 || !raw.match?(/\A[0-9a-fA-F:.]+\z/)
    ip = IPAddr.new(raw)
    ip = ip.native if ip.ipv4_mapped?
    return {} if ip.ipv6? && !GLOBAL_V6.include?(ip)
    return {} if EXCLUDED.any? { |block| block.include?(ip) }

    query = {ip: ip.to_s, token: token, fields: FIELDS.join(',')}
    query[:include] = 'security' if SECURITY
    http = Net::HTTP.new('ipfly.world', 443, nil)
    http.use_ssl = true
    http.verify_mode = OpenSSL::SSL::VERIFY_PEER
    http.open_timeout = 1
    http.read_timeout = 3
    http.max_retries = 0
    response = http.get('/api?' + URI.encode_www_form(query))
    return {} unless response.code == '200' && response.body.bytesize <= 65_536
    data = JSON.parse(response.body)
    return {} unless data.is_a?(Hash) && !data.key?('error')
    FIELDS.each_with_object({}) do |field, result|
      path = field.split('.')
      value = data.dig(*path)
      if SECURITY
        result[path.last] = value if [true, false].include?(value)
      elsif value.is_a?(String) || value.is_a?(Numeric) || [true, false].include?(value)
        node = path.size == 1 ? result : (result[path.first] ||= {})
        node[path.last] = value unless value == ''
      end
    end
  rescue StandardError
    # The request URL may contain the key. Never log it here.
    {}
  end
end
