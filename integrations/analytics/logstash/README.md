# Enrich Logstash events without losing the original IP field

[All integrations](../../) · [Analytics and logs](../) · [Read on IPFly](https://ipfly.world/billing/blog-post?slug=logstash-ip-geolocation-and-security-filters)

Add IPFly location and security filters to Logstash. Check the target fields, understand throttled events and estimate lookup volume on a sample stream.

| Integration | Code | Download | IPFly |
| --- | --- | --- | --- |
| Event Locations | [Source](logstash-geo/) | [ZIP](../../downloads/ipfly-logstash-geo-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/analytics#logstash-geo) |
| Event Signals | [Source](logstash-security/) | [ZIP](../../downloads/ipfly-logstash-security-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/analytics#logstash-security) |

A dashboard shows fewer events with countries than the pipeline received. That gap can come from private addresses, missing fields or a rate limit. Keep the original event and the filter tags so you can tell those cases apart.

IPFly Event Locations and Event Signals are Ruby filters for Logstash. One writes location and network details. The other returns available VPN, proxy, Tor and hosting flags. Try each filter separately before you combine them.

## Follow one event through the filter

Use a development pipeline with a small sample. The supplied configuration expects a nested `[source][ip]` field. A literal key named `source.ip` has a different shape.

~~~json
{"source":{"ip":"8.8.8.8"},"event":{"action":"example"}}
~~~

1. Copy `ipfly_geo.rb` to `/etc/logstash/` and merge its `filter.conf` into the pipeline.
2. Set `IPFLY_TOKEN` for the Logstash service. If your source field differs, change the filter to read the trusted client IP. Leave the target empty.
3. Validate the pipeline configuration before running the sample.

~~~sh
bin/logstash -t -f /etc/logstash/conf.d/
~~~

Inspect `[ipfly][geo]` alongside the original fields. For security data, repeat with `ipfly_security.rb` and its configuration, keeping `[ipfly][security]` separate. Missing fields should stay unknown.

## Interpret an event with no location

Private and malformed addresses pass through. A tag such as `_ipfly_geo_throttled` means a new lookup arrived before the next slot. The event continues immediately. Check for failed, unavailable and paused tags separately.

The default filter allows four new requests per second per instance and holds up to 4,096 cached results for 30 minutes. Running both filters can consume two requests for one address. Measure distinct uncached addresses across all workers when estimating quota.

## Decide where enrichment belongs

If the first lookup delays a busy worker, sample upstream or enrich a separate stream. Compare the number of events entering and leaving the test pipeline and report enrichment coverage separately. A missing country should never make an event disappear from the dashboard.

For a local lookup index on the ingest side, see [Elasticsearch IP enrichment](https://ipfly.world/billing/blog-post?slug=elasticsearch-ip-enrichment-local-index).

---

[Developer documentation](https://ipfly.world/documentation) · [Verify downloads](../../downloads/SHA256SUMS) · [Article JSON](../../articles/logstash-ip-geolocation-and-security-filters.json)
