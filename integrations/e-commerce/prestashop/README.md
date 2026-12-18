# Apply a country rule to PrestaShop catalog pages

[All integrations](../../) · [E-commerce](../) · [Read on IPFly](https://ipfly.world/billing/blog-post?slug=prestashop-catalog-country-filter)

Install IPFly Catalog Blocker with Module Manager, choose countries and check that product, category and search pages behave consistently through your cache.

| Integration | Code | Download | IPFly |
| --- | --- | --- | --- |
| Catalog Blocker | [Source](prestashop/) | [ZIP](../../downloads/ipfly-prestashop-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/e-commerce#prestashop) |

A regional product link returns a 403 in a private browser window but opens normally through a cached category page. Before rewriting your rule, check which request actually reached PrestaShop.

IPFly Catalog Blocker uses `actionFrontControllerInitAfter`. It handles selected storefront controllers, including product, category, search, manufacturer and supplier pages. A full-page cache that answers earlier can bypass the module entirely.

## Install with Module Manager

On a staging copy of PrestaShop 8 or 9, verify that your PHP release supports the store and meets the module’s PHP 8.1+ and cURL requirements. Upload the original ZIP in **Module Manager** and install the IPFly module.

Set `IPFLY_TOKEN` for the storefront workers. Select two-letter country codes using the local `countries.html` helper. To test a single country, put the following values in your server environment.

~~~sh
IPFLY_BLOCK_COUNTRIES=CA
IPFLY_BLOCK_MESSAGE=Contact our team for regional availability.
~~~

Clear the PrestaShop cache. Exclude the affected pages from shared full-page and CDN caching and remove older cached responses.

## Compare two customer sessions

Choose a product reachable through both category navigation and search. Open those three URLs as a guest from a matching network. Repeat from an allowed network using the same paths. A denied response from one session must never be reused for the other.

If every request appears to come from one country, verify the trusted proxy setup before changing the country list. If no rule applies, check the PHP worker environment. Invalid lists disable blocking, and a failed lookup leaves the page open.

## Keep a rollback path

Disable the module in Module Manager and retest the product through the usual delivery path. Clear cached denials if needed. Keep order and delivery restrictions in the relevant checkout settings.

---

[Developer documentation](https://ipfly.world/documentation) · [Verify downloads](../../downloads/SHA256SUMS) · [Article JSON](../../articles/prestashop-catalog-country-filter.json)
