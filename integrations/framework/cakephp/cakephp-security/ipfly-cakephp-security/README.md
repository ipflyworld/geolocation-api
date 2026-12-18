# IPFly Security for CakePHP · v1.0.0

Check VPN, proxy and Tor flags before a sensitive action. Pass available signals into your existing review logic.

## Requirements

CakePHP 5.x. PHP 8.2+ with cURL. Use the standard namespace shown in the example. Adjust the namespace for a custom app layout.

Set IPFLY_TOKEN as a server process environment variable before starting the app.
Ensure the web worker can see the variable. A value only present in a framework's
.env reader may be invisible to the process. Never include a token in source,
templates, frontend JavaScript or logs.

## Installation

Copy src/Controller/Component/IpflySecurityComponent.php into the matching folder in your application. Load the component in your controller before using it.

~~~php
$this->loadComponent('IpflySecurity');
$data = $this->IpflySecurity->lookup($this->request->clientIp());
~~~

Read $data['is_vpn'] ?? null. Reuse the same instance for repeated calls within this request.

Pass an explicit IPv4 or IPv6 string to lookup() for a different address. Each instance remembers its last result. Keep instances request-scoped, especially with long-running workers.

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
https://ipfly.world/extensions/framework#cakephp-security
