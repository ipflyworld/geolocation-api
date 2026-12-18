# IPFly Client Area Blocker for WHMCS · 1.0.0

Restrict client dashboard, support, downloads and knowledge base pages by country. Sign-in, billing callbacks and checkout stay available.

Client area hook
https://ipfly.world/extensions/e-commerce#whmcs

## Setup

Merge includes/ into the WHMCS root. The ClientAreaPage hook loads automatically on supported pages.

~~~
IPFLY_BLOCK_COUNTRIES=CA,US
~~~

Set the codes in your server environment. Test the client dashboard with an allowed visitor and a blocked visitor.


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
