# Send CubeCart visitors to a regional information page

[All integrations](../../) · [E-commerce](../) · [Read on IPFly](https://ipfly.world/billing/blog-post?slug=cubecart-country-access-information-page)

Connect the IPFly controller.index snippet in CubeCart 6, choose a local information page or a 403 response and check for redirect loops on staging.

| Integration | Code | Download | IPFly |
| --- | --- | --- | --- |
| Catalog Access | [Source](cubecart/) | [ZIP](../../downloads/ipfly-cubecart-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/e-commerce#cubecart) |

When a catalog is unavailable in a visitor’s region, a short page with delivery information and a contact link is often more useful than a blank error page. CubeCart’s IPFly integration lets you choose a local destination and retain a plain-text fallback.

## Prepare a destination before enabling the rule

Create a simple local page such as `/region-info`. Verify that it opens directly as a guest, works without a session and sits outside any other regional redirect. Keep the page useful even when the visitor’s country is unknown.

## Install the hook snippet

1. On a CubeCart 6.x test store, merge the package’s `includes/` files into the store root. Use a compatible PHP 8.1+ runtime with cURL.
2. Open **Manage Hooks → Code Snippets**. Create a snippet with a unique ID and use `controller.index` as the trigger.
3. Copy the contents of `controller.index.txt`. Ensure the opening PHP tag occurs only once. Enable the snippet and clear the CubeCart cache.

Set a dedicated `IPFLY_TOKEN` in the PHP worker environment. Open `countries.html` locally to select country codes. These settings illustrate one test market.

~~~sh
IPFLY_BLOCK_COUNTRIES=CA
IPFLY_DENY_PATH=/region-info
IPFLY_BLOCK_MESSAGE=Please contact our store for delivery options.
~~~

## Follow the whole request

Try a product URL and a search page from a matching test network. Inspect the first response and the final destination. If the redirect cannot be used, check the 403 message. Remove the optional path on staging to test the plain-text response directly.

Use another network to confirm that ordinary catalog pages still load. A cached regional response can affect the wrong customer, so bypass shared caches for the affected pages. To roll back, clear the country list, reload the workers and disable the snippet before removing its helper files.

---

[Developer documentation](https://ipfly.world/documentation) · [Verify downloads](../../downloads/SHA256SUMS) · [Article JSON](../../articles/cubecart-country-access-information-page.json)
