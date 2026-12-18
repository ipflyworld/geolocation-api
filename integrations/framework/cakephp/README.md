# Choose a help center in CakePHP with a visitor country code

[All integrations](../../) · [Web frameworks](../) · [Read on IPFly](https://ipfly.world/billing/blog-post?slug=cakephp-visitor-country-controller-components)

Load IPFly components in a CakePHP 5 controller, select a regional support link and read optional VPN signals without sending raw lookup data to the view.

| Integration | Code | Download | IPFly |
| --- | --- | --- | --- |
| CakePHP Geolocation | [Source](cakephp-geo/) | [ZIP](../../downloads/ipfly-cakephp-geo-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/framework#cakephp-geo) |
| CakePHP Security | [Source](cakephp-security/) | [ZIP](../../downloads/ipfly-cakephp-security-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/framework#cakephp-security) |

A support page has different opening hours for Canadian and international callers. Putting a country lookup in the header, the contact block and the footer would make the same decision three times. A CakePHP controller can choose the link once and pass it to the view.

## Load the components you need

The downloads target CakePHP 5.x with PHP 8.2+ and cURL. Copy `IpflyGeoComponent.php` from the ZIP into `src/Controller/Component/`. The optional security ZIP adds `IpflySecurityComponent.php` to the same directory. Set `IPFLY_TOKEN` for the PHP worker.

In the controller’s existing initialization method, after the parent initialization, load the components you installed. Omit the second line if the page only needs a country.

~~~php
$this->loadComponent('IpflyGeo');
$this->loadComponent('IpflySecurity');
~~~

## Make one small decision in the action

~~~php
$ip = $this->request->clientIp();
$geo = $this->IpflyGeo->lookup($ip);
$canada = ($geo['country_code2'] ?? null) === 'CA';
$this->set('helpPath', $canada ? '/ca/help' : '/help');
~~~

Use existing local paths. Keep a link to the full directory available for visitors working abroad. A private address or unavailable lookup falls back to the general help page.

## Keep optional signals inside the controller

If your support team has a separate diagnostic action, call the second component there. A visitor opening the public hours page has no need for a security lookup.

~~~php
$flags = $this->IpflySecurity->lookup($this->request->clientIp());
$vpn = $flags['is_vpn'] ?? null;
~~~

Compare the result strictly with `true` or `false`. A missing value means the signal is unavailable. Keep the result out of the public view and reuse the component within the request.

Test from behind your actual trusted proxy configuration. If every visitor sees the same help center, verify the address reaching `clientIp()` and check whether a shared HTML cache is serving the previous response.

Review the [IPFly field reference](https://ipfly.world/documentation) for the location and security fields available on your plan.

---

[Developer documentation](https://ipfly.world/documentation) · [Verify downloads](../../downloads/SHA256SUMS) · [Article JSON](../../articles/cakephp-visitor-country-controller-components.json)
