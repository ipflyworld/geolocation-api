# IPFly Security for FastAPI · v1.0.0

Read VPN, proxy and Tor signals in dependencies and route handlers from the same request state.

## Requirements

FastAPI 0.115+. Python 3.13+ and FastAPI 0.115+. Uses the Python standard library for HTTPS.

Set IPFLY_TOKEN as a server process environment variable before starting the app.
Ensure the web worker can see the variable. A value only present in a framework's
.env reader may be invisible to the process. Never include a token in source,
templates, frontend JavaScript or logs.

## Installation

Place ipfly_security.py beside the application module. Register it after creating app and before serving requests.

~~~python
import ipfly_security
ipfly_security.install(app, paths=["/shop"])
~~~

In a route with a Request parameter, read request.state.ipfly_security.get("is_vpn"). Change /shop to your route prefix.

Register both modules on the same app to share one lookup where paths overlap. A prefix covers the exact path and its children, including all HTTP methods. Use "/" only if every route should trigger lookups. Unmatched requests get empty dictionaries. Explicit lookup(ip) is synchronous.

~~~python
from fastapi import Request

@app.get("/shop")
async def shop(request: Request):
    value = request.state.ipfly_security.get("is_vpn")
    # Use value on the server. Avoid exposing sensitive signals.
    return {"available": value is not None}
~~~


## Result

Requests include=security on eligible plans and returns a flat mapping of available boolean flags.

is_vpn,is_proxy,is_tor,is_datacenter,is_anonymous,is_icloud_relay,is_known_abuser,is_known_attacker,is_threat,is_bogon

A missing flag means unknown. A VPN or shared network alone cannot establish intent.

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
https://ipfly.world/extensions/framework#fastapi-security
