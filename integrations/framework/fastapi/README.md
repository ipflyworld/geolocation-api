# Scope FastAPI geolocation middleware to the routes that need it

[All integrations](../../) · [Web frameworks](../) · [Read on IPFly](https://ipfly.world/billing/blog-post?slug=fastapi-ip-geolocation-request-state)

Install the IPFly FastAPI middleware on selected paths, share one lookup between location and security modules and check which requests use quota.

| Integration | Code | Download | IPFly |
| --- | --- | --- | --- |
| FastAPI Geolocation | [Source](fastapi-geo/) | [ZIP](../../downloads/ipfly-fastapi-geo-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/framework#fastapi-geo) |
| FastAPI Security | [Source](fastapi-security/) | [ZIP](../../downloads/ipfly-fastapi-security-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/framework#fastapi-security) |

A store API serves product pages, checkout helpers and a health endpoint. The product page needs a country suggestion. A health probe running every few seconds has no use for one. Choosing the middleware path carefully matters more than saving a few lines in the handler.

## Install after creating the application

Use Python 3.13+ and FastAPI 0.115+. Copy `ipfly_geo.py` and `ipfly_security.py` next to your application module and set `IPFLY_TOKEN` for the server process. In an existing project, reuse your current `app` instance.

~~~python
from fastapi import FastAPI, Request
import ipfly_geo
import ipfly_security

app = FastAPI()
ipfly_geo.install(app, paths=["/shop"])
ipfly_security.install(app, paths=["/shop/review"])

@app.get("/shop")
async def shop(request: Request):
    country = request.state.ipfly_geo.get("country_code2")
    return {"edition": "canada" if country == "CA" else "global"}
~~~

## Trace three paths

A request to `/shop` asks for geography. A request to `/shop/review` matches both prefixes. Registering both modules on the same application lets them share one lookup on that overlap. A request to `/health` matches neither, so the dictionaries are empty.

The prefix covers child paths and all HTTP methods. If a busy webhook also lives below `/shop`, narrow the prefix to the actual routes you want to enrich.

## Read the result in a dependency

An internal review dependency can use `request.state.ipfly_security.get("is_vpn")`. Preserve `None` as unavailable. Pass a small decision to the rest of the application and avoid exposing the full security object to public clients.

The explicit `lookup(ip)` helper is synchronous. Reading the populated request state avoids making another blocking call in an async handler. Verify the route matrix with a mocked response and count outbound calls before testing with a real key.

Review the [IPFly field reference](https://ipfly.world/documentation) for the location and security fields available on your plan.

---

[Developer documentation](https://ipfly.world/documentation) · [Verify downloads](../../downloads/SHA256SUMS) · [Article JSON](../../articles/fastapi-ip-geolocation-request-state.json)
