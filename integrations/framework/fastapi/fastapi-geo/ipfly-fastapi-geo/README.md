# IPFly Geolocation for FastAPI · v1.0.0

Attach location fields to request.state on selected routes. The middleware runs the lookup outside the event loop.

## Requirements

FastAPI 0.115+. Python 3.13+ and FastAPI 0.115+. Uses the Python standard library for HTTPS.

Set IPFLY_TOKEN as a server process environment variable before starting the app.
Ensure the web worker can see the variable. A value only present in a framework's
.env reader may be invisible to the process. Never include a token in source,
templates, frontend JavaScript or logs.

## Installation

Place ipfly_geo.py beside the application module. Register it after creating app and before serving requests.

~~~python
import ipfly_geo
ipfly_geo.install(app, paths=["/shop"])
~~~

In a route with a Request parameter, read request.state.ipfly_geo.get("country_code2"). Change /shop to your route prefix.

Register both modules on the same app to share one lookup where paths overlap. A prefix covers the exact path and its children, including all HTTP methods. Use "/" only if every route should trigger lookups. Unmatched requests get empty dictionaries. Explicit lookup(ip) is synchronous.

~~~python
from fastapi import Request

@app.get("/shop")
async def shop(request: Request):
    value = request.state.ipfly_geo.get("country_code2")
    # Use value on the server. Avoid exposing sensitive signals.
    return {"available": value is not None}
~~~


For trusted application-configured hostnames, use ipfly_geo.lookup_host("example.com"). This optional helper performs synchronous DNS resolution and chooses one public IP. It locates hosting infrastructure. Never pass an untrusted Host header or user-supplied domain. For visitors use their validated address.

## Result

Returns available location fields with nested time_zone, currency, company and asn objects. Requested fields include

country_code2,country_name,state_prov,state_code,city,zipcode,latitude,longitude,time_zone.name,currency.code,asn.asn,asn.name,asn.domain,asn.type,company.name,company.domain,company.type

## Operation

Verify your framework's trusted proxy configuration. These examples use the
framework-provided client address. Do not trust arbitrary forwarded headers.
The IPFly service receives the selected public IP via an HTTPS GET to
https://ipfly.world/api. Redact query strings in all request tracing.
Review data sharing permissions and use a dedicated API key.
Uncached calls count toward your plan quota. PHP and Rails feature modules
make separate lookups. If both Python modules are registered on the same app,
matching routes share a single call.

Private or invalid IPs, missing keys and unavailable lookups yield empty results.
Use a neutral fallback and keep personalized responses out of shared caches.
Test on a staging route with a known public IP and check usage before broad rollout.
Disable by removing the registration and references before deleting the file.

https://ipfly.world/documentation
https://ipfly.world/privacy
https://ipfly.world/pricing
https://ipfly.world/extensions/framework#fastapi-geo
