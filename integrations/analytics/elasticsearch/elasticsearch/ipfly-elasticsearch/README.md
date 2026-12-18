# IPFly IP Enrichment for Elasticsearch · 1.0.0

Match source.ip against a local IPFly index to attach location, coordinates and network details. New addresses need a refreshed snapshot.

## Install

Build a bulk file from a list of public IPs or an access log. Use Python 3.13+ and a cluster with enrich policies available.

Set IPFLY_TOKEN privately in the environment of the process performing the lookups.
Keep it out of files served by the web server, shell history and diagnostic logs.

~~~sh
python3 prepare.py hosts.txt hosts.ndjson --limit 25
~~~

Follow README.md to create the lookup index, import the bulk file and execute the policy. Simulate the pipeline with a known IP before attaching it to an index.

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
https://ipfly.world/extensions/analytics#elasticsearch


## Refresh

Python 3.13+, standard library only. Use an IP per line or a whitespace-separated
log starting with the client IP. Verify proxy handling first. The first 25 distinct
public addresses are selected by default. --limit accepts 1 to 500. This is a sample,
not a full traffic count. Each run makes one lookup per selected IP and waits 250 ms
between requests. A failed request aborts the build and leaves existing output alone.
Use a dedicated output path. A successful run replaces that file. Keep both input and
output outside the web root with restricted access. They contain IP addresses.

## Elasticsearch setup

Use a test cluster first. Set ES_URL to your HTTPS endpoint without a trailing slash.
Use credentials authorized to create this index, enrich policy and pipeline. In Bash
set ES_API_KEY to an encoded Elasticsearch API key, separate from IPFLY_TOKEN.
Use a trusted certificate. Check the names are unused before creating resources.
For the sample simulation use hosts.example.txt as input when preparing hosts.ndjson.

~~~bash
es() { curl --fail-with-body -sS -H "Authorization: ApiKey $ES_API_KEY" "$@"; }
put() { es -X PUT -H 'Content-Type: application/json' "$ES_URL/$1" --data-binary "@$2"; }
put ipfly-hosts-v1 index.json
es -X POST -H 'Content-Type: application/x-ndjson' "$ES_URL/ipfly-hosts-v1/_bulk?refresh=wait_for" --data-binary @hosts.ndjson
~~~

Ensure the bulk response has errors=false before proceeding.

~~~bash
put _enrich/policy/ipfly-hosts-v1 policy.json
es -X PUT "$ES_URL/_enrich/policy/ipfly-hosts-v1/_execute"
put _ingest/pipeline/ipfly-v1 pipeline.json
es -X POST -H 'Content-Type: application/json' "$ES_URL/_ingest/pipeline/ipfly-v1/_simulate" --data-binary @simulate.json
~~~

A match adds ipfly.address and ipfly.details. Check the simulation before using
?pipeline=ipfly-v1 on writes. Map ipfly.details.location as geo_point in the
destination index before indexing for maps. Existing non-null ipfly fields are preserved.
Missing or unmatched IPs leave the document alone. Processor errors add a tag.

To update known addresses, rebuild the file, repeat the bulk step and execute the
policy again. ID-based updates retain omitted hosts. To expire old data, build a fresh
versioned index, policy and pipeline, switch ingestion after validation and retire
the prior resources according to your retention policy.
https://www.elastic.co/docs/manage-data/ingest/transform-enrich/example-enrich-data-based-on-exact-values
