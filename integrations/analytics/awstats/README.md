# Add country and proxy details to the AWStats Hosts report

[All integrations](../../) · [Analytics and logs](../) · [Read on IPFly](https://ipfly.world/billing/blog-post?slug=awstats-hosts-country-and-proxy-reports)

Build a private IPFly snapshot for AWStats, add country or VPN details to the Hosts table and diagnose Unknown entries without changing historical logs.

| Integration | Code | Download | IPFly |
| --- | --- | --- | --- |
| Host Locations | [Source](awstats-geo/) | [ZIP](../../downloads/ipfly-awstats-geo-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/analytics#awstats-geo) |
| Host Signals | [Source](awstats-security/) | [ZIP](../../downloads/ipfly-awstats-security-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/analytics#awstats-security) |

A busy row in the AWStats Hosts table can raise two different questions. Which country is associated with that address? Did the network have a reported proxy or VPN signal? IPFly provides two plugins that read locally prepared JSON files to answer those questions.

Host Locations adds geography, postal code and time zone. Host Signals includes location and available network security flags. Choose one to start. The snapshot builder in each ZIP has the same filename, so extract the packages into separate folders.

## Build the right snapshot

Use Python 3.13+ and a private directory readable by the report process. The input can contain one address per line or a whitespace-separated access log with the client IP in the first column. Confirm that this column holds the client address you intend to analyze.

Set `IPFLY_TOKEN` in the builder’s environment. From the Host Locations directory, run a limited sample.

~~~sh
python3 prepare.py access.log /var/lib/ipfly/geo.json --limit 25
~~~

Copy `ipflygeo.pm` into your AWStats plugins directory. Add the following lines to the site configuration and reload Hosts or regenerate the static report.

~~~
DNSLookup=0
LoadPlugin="ipflygeo /var/lib/ipfly/geo.json"
~~~

## Use the security version

From the Host Signals package, use its own `prepare.py` with an output path ending in `signals.json`. Copy `ipflysignals.pm` and use the corresponding configuration with a key that can request security fields.

~~~
DNSLookup=0
LoadPlugin="ipflysignals /var/lib/ipfly/signals.json"
~~~

## Why does a host say Unknown?

The plugin matches literal addresses. A resolved hostname, an address outside the sample or a host added after the snapshot was built has no match. Check those cases before rebuilding a large file. Repeated page views read the existing snapshot locally.

The builder’s summary counts matching input lines, including repeated hits. Twenty-five selected addresses can account for thousands of lines. Label the result as a sample and protect both files because they contain addresses.

Compare this with [Matomo’s visit-based report](https://ipfly.world/billing/blog-post?slug=matomo-visit-signals-ip-geolocation).

---

[Developer documentation](https://ipfly.world/documentation) · [Verify downloads](../../downloads/SHA256SUMS) · [Article JSON](../../articles/awstats-hosts-country-and-proxy-reports.json)
