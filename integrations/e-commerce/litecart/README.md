# LiteCart visitor location and shipping zones solve different problems

[All integrations](../../) · [E-commerce](../) · [Read on IPFly](https://ipfly.world/billing/blog-post?slug=litecart-geolocation-country-rules-and-zones)

Choose between four IPFly tools for LiteCart. Add a visitor location hint, test catalog rules or preview continent and subdivision imports offline.

| Integration | Code | Download | IPFly |
| --- | --- | --- | --- |
| Visitor Location | [Source](litecart-location/) | [ZIP](../../downloads/ipfly-litecart-location-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/e-commerce#litecart-location) |
| Storefront Blocker | [Source](litecart-blocker/) | [ZIP](../../downloads/ipfly-litecart-blocker-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/e-commerce#litecart-blocker) |
| Continent Geo Zones | [Source](litecart-continents/) | [ZIP](../../downloads/ipfly-litecart-continents-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/e-commerce#litecart-continents) |
| World Subdivisions | [Source](litecart-zones/) | [ZIP](../../downloads/ipfly-litecart-zones-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/e-commerce#litecart-zones) |

Someone in Berlin orders a present for a relative in Toronto. Their IP address can help suggest a regional storefront. The shipping destination comes from the address they enter. In LiteCart, those two decisions involve different data and different tools.

IPFly offers two vMods for live requests and two offline data kits for the shop’s zone tables. You can use the importers without a key or install the location hint without changing any database rows.

## Show a suggestion on Regional Settings

For Visitor Location, copy `includes/` into the shop root and install `ipfly_location.xml` in the active storage `vmods` folder. If storage lives outside the application, keep the PHP helper in the application directory.

Use a compatible PHP 8.1+ installation with cURL and set `IPFLY_TOKEN` for the web worker. Exclude Regional Settings from shared caches. Open the page as a visitor and check that the approximate location appears above the form. Leave the IP display disabled unless you specifically need it.

## Test a storefront rule independently

The Storefront Blocker uses `ipfly_blocker.xml`. Use `countries.html` to select codes and set `IPFLY_BLOCK_COUNTRIES` in the server environment. Check a product as a guest on both matching and unmatched networks. Clear the variable and reload workers to disable the restriction.

## Preview the offline data first

Continent Geo Zones groups countries and territories into seven regions. World Subdivisions supplies country subdivisions. Extract each into its own private directory outside the web root. For LiteCart 2.7, use PHP 8.2+ CLI with PDO MySQL and a copy of the database.

Configure `LITECART_DSN`, `LITECART_USER`, `LITECART_PASSWORD` and the correct `LITECART_PREFIX` for that copy. Start with a read-only account. Run this command from each kit’s directory.

~~~sh
php import.php --country=CA
~~~

Review the proposed rows and compare them with your existing zones. The default invocation previews changes. Before choosing `--apply`, back up the target database and ensure no other zone editor is running. The importer inserts missing records. A failed run can leave partial changes on some table engines.

## Verify what actually changed

Repeat the preview after importing and test a Canadian delivery address. A zone membership alone does not configure a shipping method or a rate. Test those settings separately from the location hint.

---

[Developer documentation](https://ipfly.world/documentation) · [Verify downloads](../../downloads/SHA256SUMS) · [Article JSON](../../articles/litecart-geolocation-country-rules-and-zones.json)
