# Test a Zen Cart country filter across different product types

[All integrations](../../) · [E-commerce](../) · [Read on IPFly](https://ipfly.world/billing/blog-post?slug=zen-cart-country-filter-observer)

Install the IPFly storefront observer in Zen Cart 2.x and test standard products, specials, search results and checkout as separate customer journeys.

| Integration | Code | Download | IPFly |
| --- | --- | --- | --- |
| Storefront Blocker | [Source](zencart/) | [ZIP](../../downloads/ipfly-zencart-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/e-commerce#zencart) |

A Zen Cart catalog can serve a standard product, a music product and a special offer through different storefront pages. Checking the homepage alone tells you very little about how a regional rule affects links from search results or newsletters.

The IPFly Storefront Blocker runs as an observer on selected catalog pages. Start by listing the kinds of product links your store actually publishes.

## Install the observer

Use a test copy of Zen Cart 2.x with a compatible PHP 8.1+ runtime and cURL. Copy the contents of the package’s `includes/` directory into the storefront, preserving the supplied paths. The observer loads automatically. Set `IPFLY_TOKEN` for the PHP process.

Open `countries.html` locally and select a test country. Configure the server environment, then reload the PHP workers.

~~~sh
IPFLY_BLOCK_COUNTRIES=CA
IPFLY_BLOCK_MESSAGE=This catalog is unavailable in your region.
~~~

## Build a short regression test

1. Open the category index and a standard product as a guest from a matching network. Check the HTTP status as well as the visible message.
2. Follow a direct link to any music or document product your store sells. Check specials and search results separately.
3. Repeat with a country outside the list. Confirm that a shopper with an existing cart can reach checkout.

The filter can return a 403 for a covered page. A missing country or an invalid list leaves the page available. Keep shipping and checkout rules independent of the catalog display.

## When a rule seems inconsistent

Check the client address reaching PHP through the trusted proxy. Then check whether your CDN served a cached product page without contacting the storefront. Purge affected responses after changing rules. Clear the country list and reload workers to stop filtering before removing the observer.

---

[Developer documentation](https://ipfly.world/documentation) · [Verify downloads](../../downloads/SHA256SUMS) · [Article JSON](../../articles/zen-cart-country-filter-observer.json)
