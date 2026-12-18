# Generate Vinyl Cache request headers from saved IP data

[All integrations](../../) · [Browsers, data and automation](../) · [Read on IPFly](https://ipfly.world/billing/blog-post?slug=vinyl-cache-ipfly-vcl-request-headers)

Generate exact-address VCL rules from saved IPFly results, clear incoming headers and check cache behavior for matched and unknown clients.

| Integration | Code | Download | IPFly |
| --- | --- | --- | --- |
| Country Headers | [Source](vinyl-geo/) | [ZIP](../../downloads/ipfly-vinyl-geo-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/others#vinyl-geo) |
| Security Headers | [Source](vinyl-security/) | [ZIP](../../downloads/ipfly-vinyl-security-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/others#vinyl-security) |

A staging environment needs to reproduce the regional banner seen by a few known clients. Calling a remote service for every cache request would make the test harder to repeat. A small local snapshot lets you hold the input constant.

The two IPFly generators produce VCL includes from saved JSON. Each supports up to 500 exact addresses. A client outside the snapshot has no match. That makes the kit useful for a bounded set of known addresses.

## Generate the includes separately

Unzip Country Headers and Security Headers into different directories. Both contain `generate.py`. Try the fictional samples using Python 3.10+ and new output filenames. Run each command inside the appropriate package.

~~~sh
python generate.py results.json > ipfly_geo.vcl
~~~

~~~sh
python generate.py results.json > ipfly_security.vcl
~~~

Inspect the generated files before loading them. The geography rules can set country and region. The security rules cover VPN, proxy, Tor and data center indicators. An absent signal leaves its header unset.

## Call the rules in the right place

Put the includes alongside your staging VCL. Declare them at top level and merge the calls into your existing `vcl_recv`. Use only the includes you actually generated.

~~~
include "ipfly_geo.vcl";
include "ipfly_security.vcl";

sub vcl_recv {
    call ipfly_geo;
    call ipfly_security;
}
~~~

Each subroutine clears its own incoming headers before applying matches. It compares `client.ip` directly. If an upstream proxy connects to the cache, that address may belong to the proxy.

## Check what the next visitor receives

Validate the combined VCL on staging. Try a known client and an unmatched one. Confirm that the second request has no leftover `X-IPFly-Country` value. If the origin personalizes HTML, vary the cache key on every relevant dimension or bypass caching for that response.

Regenerate the include as your authorized data changes. The generator works offline, so the rules never refresh themselves.

---

[Developer documentation](https://ipfly.world/documentation) · [Verify downloads](../../downloads/SHA256SUMS) · [Article JSON](../../articles/vinyl-cache-ipfly-vcl-request-headers.json)
