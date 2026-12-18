# Give a CodeIgniter 4 store finder a useful starting location

[All integrations](../../) · [Web frameworks](../) · [Read on IPFly](https://ipfly.world/billing/blog-post?slug=codeigniter-4-store-finder-ip-location)

Read visitor coordinates in a CodeIgniter controller, preserve valid zero values and keep the manual store search available when location data is missing.

| Integration | Code | Download | IPFly |
| --- | --- | --- | --- |
| CodeIgniter Geolocation | [Source](codeigniter-geo/) | [ZIP](../../downloads/ipfly-codeigniter-geo-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/framework#codeigniter-geo) |
| CodeIgniter Security | [Source](codeigniter-security/) | [ZIP](../../downloads/ipfly-codeigniter-security-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/framework#codeigniter-security) |

A store finder opens on a world map. Most visitors immediately type a city, even when an approximate regional view would give them a useful starting point. The IPFly library supplies a possible map center. The shopper still chooses the store.

## Install the libraries

On CodeIgniter 4.x with PHP 8.2+ and cURL, copy `app/Libraries/IpflyGeo.php` into the matching directory. Set `IPFLY_TOKEN` for the PHP worker. Add `IpflySecurity.php` only if another action needs network signals.

Use the address resolved by the framework. If a load balancer sits in front of the application, check the trusted proxy settings first.

## Preserve a latitude or longitude of zero

In a controller action, validate the pair before handing it to the map. A simple truthiness check drops valid coordinates along the equator or prime meridian.

~~~php
$geo = new \App\Libraries\IpflyGeo();
$row = $geo->lookup($this->request->getIPAddress());
$lat = $row['latitude'] ?? null;
$lon = $row['longitude'] ?? null;
$center = null;
if (is_numeric($lat) && is_numeric($lon)
    && abs((float) $lat) <= 90 && abs((float) $lon) <= 180) {
    $center = [(float) $lat, (float) $lon];
}
~~~

This example returns latitude first. Check your map component’s expected coordinate order before using the pair. If either coordinate is absent, keep the normal search view. Avoid placing a pin at zero by converting missing values to numbers too early.

## Test with three fixtures

Try a valid pair, one with a zero longitude and one with no longitude. Only the last should fall back. Confirm that entering a postcode always overrides the suggestion.

For a separate internal workflow, instantiate `\App\Libraries\IpflySecurity` and call `lookup()` with the same trusted address source. A VPN flag can help explain an unexpected map center. It cannot tell the store which pickup point the shopper wants.

Review the [IPFly field reference](https://ipfly.world/documentation) for the location and security fields available on your plan.

---

[Developer documentation](https://ipfly.world/documentation) · [Verify downloads](../../downloads/SHA256SUMS) · [Article JSON](../../articles/codeigniter-4-store-finder-ip-location.json)
