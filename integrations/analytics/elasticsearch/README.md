# Enrich Elasticsearch documents from a local IP lookup index

[All integrations](../../) · [Analytics and logs](../) · [Read on IPFly](https://ipfly.world/billing/blog-post?slug=elasticsearch-ip-enrichment-local-index)

Prepare a small IPFly bulk file, execute an Elasticsearch enrich policy and test the ingest pipeline with matching and missing source IPs.

| Integration | Code | Download | IPFly |
| --- | --- | --- | --- |
| IP Enrichment | [Source](elasticsearch/) | [ZIP](../../downloads/ipfly-elasticsearch-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/analytics#elasticsearch) |

When the same addresses recur in thousands of events, looking up each document individually can make ingestion depend on an external service. The IPFly Elasticsearch kit separates the two jobs. A preparation script builds a snapshot, then Elasticsearch matches incoming documents against a local index.

The tradeoff is freshness. An address first seen after the snapshot was built stays unmatched until the next refresh. Test this behavior before attaching the pipeline to a production writer.

## Prepare a small input file

Create `hosts.txt` with one authorized public IP per line. Use Python 3.13+ with `IPFLY_TOKEN` in the process environment. Store the input and output outside the web root.

~~~sh
python3 prepare.py hosts.txt hosts.ndjson --limit 25
~~~

The output is a bulk import file. Keep the original line structure intact. The IPFly key belongs to the preparation step. The cluster operations in the README use a separate Elasticsearch credential.

## Build the lookup in order

1. Use `index.json` to create the `ipfly-hosts-v1` lookup index in a test cluster that supports enrich policies.
2. Import `hosts.ndjson` through the bulk API. Check individual item results and confirm the imported documents are searchable.
3. Create `ipfly-hosts-v1` from `policy.json` and execute the policy.
4. Install `pipeline.json` as `ipfly-v1`. Use the supplied `simulate.json` with a known address from your input file.

## Run two simulations

Use one document with a matching `source.ip` and another with an address you omitted. Inspect the first document’s `ipfly` fields. The second should pass through unchanged. Also try an event with a preexisting non-null `ipfly` value to verify that it survives.

If the dashboard needs a map, define `ipfly.details.location` as `geo_point` in the destination mapping before indexing those documents. A successful simulation alone does not test that mapping.

## Refresh without interrupting ingestion

After updating the lookup data, execute the enrich policy again. For a larger change, build a new version of the index, policy and pipeline. Switch one test writer first and compare match coverage before moving the rest.

If you need lookups earlier in the pipeline, compare [IPFly’s Logstash filters](https://ipfly.world/billing/blog-post?slug=logstash-ip-geolocation-and-security-filters).

---

[Developer documentation](https://ipfly.world/documentation) · [Verify downloads](../../downloads/SHA256SUMS) · [Article JSON](../../articles/elasticsearch-ip-enrichment-local-index.json)
