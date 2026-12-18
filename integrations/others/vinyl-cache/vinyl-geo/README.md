# IPFly Country Headers for Vinyl Cache

VCL generator · 1.0.0

Generate exact-address rules from a saved JSON sample. Set country and region request headers for known clients without making API calls in the cache request path.

## Setup

Generate a VCL include with Python 3.10+ and load it into your test configuration.

    python generate.py results.json > ipfly_geo.vcl

Call ipfly_geo in vcl_recv. Review cache variations before personalizing responses.

Run the command above from the extracted directory with Python 3.10 or later. Use a new output filename each time because shell redirection overwrites files. The included addresses and results are fictional. Replace the samples with your own authorized data. Use UTF-8, at most 8 MiB per file. Supply one IPFly JSON record, an array of records or a results array or mapping keyed by IP. Keep nested objects, include ip and remove duplicate records. Keep country_code2, state_prov, city and asn in the export.

This generates VCL source for a small snapshot of up to 500 exact IPs. No native binary is required. Place the generated file alongside your staging VCL. Add the include at top level and the call inside your existing vcl_recv.

    include "ipfly_geo.vcl";

    sub vcl_recv {
        call ipfly_geo;
    }

The subroutine clears its own incoming X-IPFly-* headers first. It uses client.ip directly and assumes the client connects directly to the cache. Reverse proxies may hide this address. Country accepts uppercase two-letter codes. Region accepts simple ASCII labels. Unsupported values are omitted. Security headers use true or false. Only the following headers are set by this package: X-IPFly-Country, X-IPFly-Region.

Validate the combined VCL in staging before activation. Only expose these headers to trusted origins. Bypass caching or vary the cache key on every relevant header for personalized responses. Refresh snapshots as assignments change. Avoid using these signals alone for access control.

[Vinyl Cache ACL reference](https://vinyl-cache.org/docs/trunk/users-guide/vcl-example-acls.html)

## Data and limits

No API key is needed to run this tool. IP location is approximate. Security signals may be incomplete.

[IPFly API documentation](https://ipfly.world/documentation) · [Privacy](https://ipfly.world/privacy)
