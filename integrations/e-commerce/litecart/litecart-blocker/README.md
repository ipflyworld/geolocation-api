# IPFly Storefront Blocker for LiteCart · 1.0.0

Limit access to the home page, products, categories, brands and search. Keep customer service and checkout available.

2.7 · vMod
https://ipfly.world/extensions/e-commerce#litecart-blocker

## Setup

Copy includes/ into the shop. Place ipfly_blocker.xml in the active storage vmods folder and install it in LiteCart.

~~~
IPFLY_BLOCK_COUNTRIES=CA,US
~~~

Choose country codes with the included picker. Check a product page while signed out of the admin area.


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

## Choose countries

Open countries.html locally. Set IPFLY_BLOCK_COUNTRIES to a comma-separated list
of ISO alpha-2 codes in the server environment. The default is empty. An invalid
list disables blocking. Set IPFLY_BLOCK_MESSAGE for a custom plain-text 403.
Test catalog GET requests as a guest. Clear the variable and reload the PHP
workers to disable. Disable the hook before removing the files.

Requires LiteCart vMod support. If storage is separate, install the XML in the storage vmods directory. Keep includes/ipfly in the application directory. Disable the modification and refresh caches before removing its PHP helper.
