# IPFly Event Signals for Logstash · 1.0.0

Label events with available VPN, proxy, Tor, data center and threat flags. Keep missing signals separate from explicit false values.

## Install

Copy ipfly_security.rb to /etc/logstash/ and merge filter.conf into your pipeline. Set IPFLY_TOKEN for the service using a key with security access.

Set IPFLY_TOKEN privately in the environment of the process performing the lookups.
Keep it out of files served by the web server, shell history and diagnostic logs.

~~~sh
bin/logstash -t -f /etc/logstash/conf.d/
~~~

Read the booleans under [ipfly][security]. Use them for analysis alongside other evidence. Inspect the event tags for unavailable fields or throttling.

## Data and limits

The integration sends the selected public IP address to https://ipfly.world/api via HTTPS GET.
The key is a query parameter. Redact outbound URLs from logs.
Review your data permissions before processing visitor addresses.
Every uncached lookup can consume plan quota. Network, company and security
fields depend on the plan. Treat missing values as unknown. IP location is approximate.
Never treat a single network signal as proof of abuse.

https://ipfly.world/documentation
https://ipfly.world/pricing
https://ipfly.world/privacy
https://ipfly.world/extensions/analytics#logstash-security


## Operating the filter

Use the built-in Ruby filter with JRuby 9.4 and its standard libraries. Point source
at a trusted IP field. The target must be empty. Private or malformed inputs pass
through unchanged. The first lookup can block its worker for several seconds.
There are at most 4096 cached results per filter instance with a 30 minute lifetime.
The default interval allows four new requests per second per instance. Events arriving
before the next slot are passed through immediately with _ipfly_security_throttled.
Other suffixes include failed (network or API error), unavailable (no matching fields)
and paused (HTTP 401, 403 or 429, which pauses requests for 60 seconds).
The limits do not cap daily quota. Use upstream sampling on busy pipelines.
Running both IPFly filters can use two lookups per address. Use separate target fields.
https://www.elastic.co/docs/reference/logstash/plugins/plugins-filters-ruby
