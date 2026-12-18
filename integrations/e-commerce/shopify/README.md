# Build a Shopify regional store prompt with Liquid and an app proxy

[All integrations](../../) · [E-commerce](../) · [Read on IPFly](https://ipfly.world/billing/blog-post?slug=shopify-app-proxy-store-router)

Connect a Liquid snippet to a signed Shopify app proxy, suggest a local storefront by country or state and test the manual choice before enabling redirects.

| Integration | Code | Download | IPFly |
| --- | --- | --- | --- |
| Regional Store Router | [Source](shopify/) | [ZIP](../../downloads/ipfly-shopify-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/e-commerce#shopify) |

A shopper opens your homepage from a Canadian network. A small invitation to visit the Canadian store can save a few clicks. It also leaves room for someone buying a gift abroad to stay in the current store.

The IPFly Regional Store Router is a starter for a custom Shopify app. It has two pieces. A Liquid snippet displays the suggestion, and a PHP backend handles the signed proxy request and chooses a destination. The IPFly key belongs on the backend.

## Connect the proxy in a test store

Use an installed app with the `write_app_proxy` scope and a duplicate theme. Host the contents of `backend/` at an HTTPS endpoint running PHP 8.1+ with cURL. The packaged example uses this app configuration.

~~~
[app_proxy]
url = "https://app.example.com/ipfly/"
prefix = "apps"
subpath = "ipfly"
~~~

Replace the example URL with your backend. The storefront path becomes `/apps/ipfly`. Set `SHOPIFY_API_SECRET`, the permanent `IPFLY_SHOP` hostname and `IPFLY_TOKEN` in the server environment. Keep signature verification enabled. Only accept the forwarded visitor address at the trusted proxy boundary.

## Choose the destination

Add `IPFLY_ROUTES` on the backend. This example assumes both routes already exist on the store.

~~~json
[{"country":"US","state":"CA","to":"/pages/california"},
 {"country":"CA","to":"/en-ca"}]
~~~

The first rule describes California. The second describes Canada. Keep paths on the current store and order any more specific rules ahead of broader ones.

## Render the prompt

Copy `snippets/ipfly-market.liquid` into the duplicate theme. Render it once in `layout/theme.liquid` using the supplied snippet name.

~~~liquid
{% render 'ipfly-market' %}
~~~

Leave `automatic` set to `false` for the first test. Check acceptance, dismissal and an unmatched visitor. The snippet uses session storage to limit prompts, so use a fresh session when repeating a test.

A working prompt changes the destination. Check the destination’s actual price display and country selector separately in Shopify Markets. Keep the manual selector available if the proxy request fails.

For the difference between detecting a country and choosing a currency, read [Shopify country and currency detection](https://ipfly.world/billing/blog-post?slug=shopify-country-currency-detection-ipfly).

---

[Developer documentation](https://ipfly.world/documentation) · [Verify downloads](../../downloads/SHA256SUMS) · [Article JSON](../../articles/shopify-app-proxy-store-router.json)
