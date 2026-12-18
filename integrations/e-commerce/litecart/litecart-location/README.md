# IPFly Visitor Location for LiteCart · 1.0.0

Show shoppers their approximate country, region, city, coordinates, postal code and time zone on Regional Settings. Their shipping address stays unchanged.

2.7 · vMod
https://ipfly.world/extensions/e-commerce#litecart-location

## Setup

Copy includes/ to the shop root and the XML file into the active storage vmods folder. Install the modification in LiteCart.

~~~
vmods/ipfly_location.xml
~~~

Exclude Regional Settings from shared caches. Open it as a visitor and check that the location appears above the form.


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


To show the visitor their own IP too, set IPFLY_DISPLAY_IP=1 only after confirming that the page is excluded from shared caches.

Requires LiteCart vMod support. If storage is separate, install the XML in the storage vmods directory. Keep includes/ipfly in the application directory. Disable the modification and refresh caches before removing its PHP helper.
