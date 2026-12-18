# IPFly Geolocation for CakePHP · v1.0.0

Suggest a currency and local time zone in a controller. Pass the city or country to a view without a second request.

## Requirements

CakePHP 5.x. PHP 8.2+ with cURL. Use the standard namespace shown in the example. Adjust the namespace for a custom app layout.

Set IPFLY_TOKEN as a server process environment variable before starting the app.
Ensure the web worker can see the variable. A value only present in a framework's
.env reader may be invisible to the process. Never include a token in source,
templates, frontend JavaScript or logs.

## Installation

Copy src/Controller/Component/IpflyGeoComponent.php into the matching folder in your application. Load the component in your controller before using it.

~~~php
$this->loadComponent('IpflyGeo');
$data = $this->IpflyGeo->lookup($this->request->clientIp());
~~~

Read $data['country_code2'] ?? null. Reuse the same instance for repeated calls within this request.

Pass an explicit IPv4 or IPv6 string to lookup() for a different address. Each instance remembers its last result. Keep instances request-scoped, especially with long-running workers.

For trusted application-configured hostnames, use lookupHost("example.com") on the same instance. This optional helper performs synchronous DNS resolution and chooses one public IP. It locates hosting infrastructure. Never pass an untrusted Host header or user-supplied domain. For visitors use their validated address.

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
https://ipfly.world/extensions/framework#cakephp-geo
