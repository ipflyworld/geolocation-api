# IPFly Regional Store Router for Shopify · 1.0.0

Offer shoppers a regional store on the home page. Match country, state or an exact IP and let shoppers choose whether to switch. Automatic routing is optional.

Liquid + app proxy
https://ipfly.world/extensions/e-commerce#shopify

## Setup

Host the PHP endpoint on your server. Configure an installed Shopify app proxy for /apps/ipfly and add the Liquid snippet to a duplicate theme.

~~~
{% render 'ipfly-market' %}
~~~

Set the signed proxy credentials and IPFLY_ROUTES as described in README.md. This is a developer kit for a custom app.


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

## Shopify app proxy

This starter requires an installed custom app with the write_app_proxy scope,
a public HTTPS PHP endpoint and a theme with Liquid support. Use a test store.
Host the contents of backend/ at a private-key-free URL such as
https://app.example.com/ipfly/ and set these server-only environment variables.

- SHOPIFY_API_SECRET is the installed app's client secret.
- IPFLY_SHOP is the permanent shop name, e.g. shop-name.myshopify.com.
- IPFLY_TOKEN is the IPFly key.
- IPFLY_ROUTES example
  [{"country":"US","state":"CA","to":"/pages/california"},{"country":"CA","to":"/en-ca"}]

For one exact public address, use an "ip" key instead of "country".
Use a local destination on the same store. Set the proxy to the backend URL
with prefix apps and subpath ipfly. Send no custom query parameters.

~~~toml
[app_proxy]
url = "https://app.example.com/ipfly/"
prefix = "apps"
subpath = "ipfly"
~~~

Use Shopify's app configuration workflow. The server checks the proxy signature,
shop, path and timestamp (120 seconds). Keep system clocks synchronized.
Accept only Shopify's forwarded visitor IP at the trusted proxy boundary.
The endpoint skips missing or multi-address headers. Apply rate limits and
do not cache proxy responses. Never send the app secret to Liquid.

Copy snippets/ipfly-market.liquid to the theme and render it once in layout/theme.liquid
inside the body. It runs on the home page outside design mode. Test in a new browser
session. Visitors can stay or open the destination. To auto-route change
const automatic = false to true in the snippet. Session storage limits prompts.
Remove the render line to disable it.
https://shopify.dev/docs/apps/build/online-store/app-proxies/authenticate-app-proxies
