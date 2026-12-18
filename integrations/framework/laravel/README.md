# Suggest a currency in Laravel without overriding the customer

[All integrations](../../) · [Web frameworks](../) · [Read on IPFly](https://ipfly.world/billing/blog-post?slug=laravel-currency-country-ip-geolocation)

Resolve IPFly services in Laravel 12, read a nested currency code and test how saved choices, missing fields and VPN signals affect a storefront.

| Integration | Code | Download | IPFly |
| --- | --- | --- | --- |
| Laravel Geolocation | [Source](laravel-geo/) | [ZIP](../../downloads/ipfly-laravel-geo-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/framework#laravel-geo) |
| Laravel Security | [Source](laravel-security/) | [ZIP](../../downloads/ipfly-laravel-security-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/framework#laravel-security) |

A returning shopper has selected euros but opens the store from a US office. The store should remember euros. A first-time visitor with no preference can still benefit from a currency suggestion. Put that distinction in the controller before making a lookup.

## Install the two services independently

The packages target Laravel 12.x, PHP 8.2+ and cURL. Copy `IpflyGeo.php` into `app/Services/`. The optional network service is `app/Services/IpflySecurity.php`. Set `IPFLY_TOKEN` in the PHP worker environment and restart persistent workers after changing it.

## Check the session before calling IPFly

The example storefront supports three currencies. Adapt this list to the prices your store can actually display.

~~~php
$allowed = ['USD', 'EUR', 'CAD'];
$currency = session('currency');
if (!in_array($currency, $allowed, true)) {
    $client = app(\App\Services\IpflyGeo::class);
    $geo = $client->lookup(request()->ip());
    $guess = $geo['currency']['code'] ?? null;
    $currency = in_array($guess, $allowed, true) ? $guess : 'USD';
}
~~~

The nested `currency.code` describes a possible regional default. This code neither converts prices nor saves the guess as the shopper’s choice. Save a preference only when the shopper selects it. A supported session value skips the lookup entirely.

## Keep network signals separate from pricing

If you maintain a private review page, resolve `app(\App\Services\IpflySecurity::class)` there. Its `lookup(request()->ip())` returns available flags such as `is_vpn`. A missing flag is unknown. Keep the price list independent of those flags.

## Test the order of precedence

Start with a saved EUR choice and a CAD lookup fixture. Expect EUR. Clear the session and expect CAD. Remove the currency group and expect USD. Repeat after enabling your production-style cache on staging. Use a private response or correctly varied cache whenever rendered prices depend on the shopper.

Review the [IPFly field reference](https://ipfly.world/documentation) for the location and security fields available on your plan.

---

[Developer documentation](https://ipfly.world/documentation) · [Verify downloads](../../downloads/SHA256SUMS) · [Article JSON](../../articles/laravel-currency-country-ip-geolocation.json)
