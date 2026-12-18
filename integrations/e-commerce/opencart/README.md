# Redirect one OpenCart product to a regional collection

[All integrations](../../) · [E-commerce](../) · [Read on IPFly](https://ipfly.world/billing/blog-post?slug=opencart-product-country-redirect)

Install the IPFly OCMOD package for OpenCart 3.0.4.1, match one product ID and diagnose a redirect that works only once during testing.

| Integration | Code | Download | IPFly |
| --- | --- | --- | --- |
| Product Redirect | [Source](opencart/) | [ZIP](../../downloads/ipfly-opencart-1.0.0.ocmod.zip?raw=true) | [Setup](https://ipfly.world/extensions/e-commerce#opencart) |

An old product link still gets traffic in Canada, where a different collection is available. Redirecting the entire storefront would interrupt shoppers browsing unrelated products. A rule tied to one product ID keeps the change small enough to test.

The IPFly Product Redirect package targets the stock OpenCart 3.0.4.1 product controller. A modified controller can change where the extension is inserted, so check the modification log after installation.

## Install the original archive

Keep the `.ocmod.zip` filename intact. Upload it using **Extensions → Installer**, then refresh Modifications. Check that your installation supports PHP 8.1+ with cURL. Set `IPFLY_TOKEN` for the PHP worker.

## Start with one product and one path

Find the numeric ID in your store and create the destination collection first. Put the following JSON in the server environment variable `IPFLY_ROUTES`, substituting your own values.

~~~json
[{"product":42,"country":"CA","to":"/canada/collection"}]
~~~

Keep `42` as a JSON number. A quoted string will fail the strict product comparison. The destination must be a local path starting with a slash. Avoid full URLs, query strings and destinations that send shoppers back to the same product.

## Why did the second test stay on the product?

The helper sets an `ipfly_route` cookie for 30 seconds to prevent repeated automatic routing. A second test in the same browser can fall inside that window. Wait for it to expire or start a new browser session before changing the rule.

Try a different product from the same network and the original product from another country. Both should keep the normal product page. If every request bypasses the rule, check full-page caching and the modification log.

Set the rules to `[]` to stop routing. Disable the modification and refresh its cache before removing the files.

---

[Developer documentation](https://ipfly.world/documentation) · [Verify downloads](../../downloads/SHA256SUMS) · [Article JSON](../../articles/opencart-product-country-redirect.json)
