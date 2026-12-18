# IPFly Security Headers for Vinyl Cache

VCL generator · 1.0.0

Convert saved IPFly signals into VPN, proxy, Tor and data center request headers. Rebuild the include when you refresh your source data.

## Setup

Generate an include with Python 3.10+ from an IPFly export containing security fields.

    python generate.py results.json > ipfly_security.vcl

Call ipfly_security in vcl_recv. Missing headers indicate unknown signals.

Run the command above from the extracted directory with Python 3.10 or later. Use a new output filename each time because shell redirection overwrites files. The included addresses and results are fictional. Replace the samples with your own authorized data. Use UTF-8, at most 8 MiB per file. Supply one IPFly JSON record, an array of records or a results array or mapping keyed by IP. Keep nested objects, include ip and remove duplicate records. Request include=security and fields=ip,security when preparing the original export. Missing signals mean unknown.

This generates VCL source for a small snapshot of up to 500 exact IPs. No native binary is required. Place the generated file alongside your staging VCL. Add the include at top level and the call inside your existing vcl_recv.

    include "ipfly_security.vcl";

    sub vcl_recv {
        call ipfly_security;
    }

The subroutine clears its own incoming X-IPFly-* headers first. It uses client.ip directly and assumes the client connects directly to the cache. Reverse proxies may hide this address. Country accepts uppercase two-letter codes. Region accepts simple ASCII labels. Unsupported values are omitted. Security headers use true or false. Only the following headers are set by this package: X-IPFly-VPN, X-IPFly-Proxy, X-IPFly-Tor, X-IPFly-Datacenter.

Validate the combined VCL in staging before activation. Only expose these headers to trusted origins. Bypass caching or vary the cache key on every relevant header for personalized responses. Refresh snapshots as assignments change. Avoid using these signals alone for access control.

[Vinyl Cache ACL reference](https://vinyl-cache.org/docs/trunk/users-guide/vcl-example-acls.html)

## Data and limits

No API key is needed to run this tool. IP location is approximate. Security signals may be incomplete.

[IPFly API documentation](https://ipfly.world/documentation) · [Privacy](https://ipfly.world/privacy)
