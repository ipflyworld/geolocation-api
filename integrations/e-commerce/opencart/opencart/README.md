# IPFly Product Redirect for OpenCart · 1.0.0

Send visitors from a specific product to a local collection or replacement product based on their country. Other products keep their usual URL.

3.x · OCMOD
https://ipfly.world/extensions/e-commerce#opencart

## Setup

Upload the .ocmod.zip through Extensions → Installer. Refresh Modifications. Set IPFLY_ROUTES to the JSON below with your own product ID and destination.

~~~
[{"product":42,"country":"CA","to":"/canada/collection"}]
~~~

Use an existing path on the same store. Test the product with and without a match, bypassing page caches.


## Server configuration

Requires PHP 8.1+ with cURL on the machine performing lookups. Verify your platform
version supports this PHP release. Set IPFLY_TOKEN in the server environment.
Keep keys outside source control and redact outbound URLs from logs.
Lookups send the selected public IP via HTTPS GET to https://ipfly.world/api.
If APCu is enabled, lookups are cached under a keyed hash for up to 15 minutes
(success) or 30 seconds (failure). Each uncached lookup can use quota.

Use only trusted server proxy configuration to restore REMOTE_ADDR.
Shopify uses the verified proxy flow described below instead.
Never trust arbitrary client-supplied forwarded headers. Restrict traffic at the edge.
Exclude personalized pages from shared, CDN and full-page caches including any previously
cached responses. A cache hit can bypass the PHP hook completely.
These are storefront preferences, not authentication, fraud guarantees or order restrictions.
Unknown locations pass through. Do not rely on IP location as proof of residency.
Keep account recovery, callbacks, checkout and manual region selection available.

https://ipfly.world/documentation
https://ipfly.world/privacy
https://ipfly.world/pricing

## Routing rules

Set IPFLY_ROUTES to a JSON array in your server environment. First match wins.
Countries use uppercase ISO alpha-2 codes. State is optional and accepts a state
name or code. Destinations are root-relative paths with plain ASCII letters,
digits, slash, dot, underscore, tilde or hyphen. No absolute URLs, query strings,
backslashes or parent segments. An empty list disables routing. Pick a destination
outside the matching products and avoid redirect chains.

Product IDs must be positive JSON integers. A short-lived 30-second cookie prevents
repeated automatic routing. Test with cookies enabled and bypass full-page caches.
Disable the modification or module before removing its files.

Use the unmodified .ocmod.zip filename. Targeted to the stock 3.0.4.1 product controller. Check the modification log for template conflicts.
