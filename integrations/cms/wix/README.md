# Build a “Suggest my store” button in Wix Velo

[All integrations](../../) · [CMS extensions](../) · [Read on IPFly](https://ipfly.world/billing/blog-post?slug=wix-velo-regional-store-suggestion)

Connect a Wix Velo page to a backend HTTP function, keep your IPFly key in Secrets Manager and let shoppers choose their regional store.

| Integration | Code | Download | IPFly |
| --- | --- | --- | --- |
| Wix Velo Store Suggestion | [Source](wix-velo/) | [ZIP](../../downloads/ipfly-wix-velo-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/cms#wix) |

A visitor browsing from France might be buying a gift for someone in Canada. Redirecting them immediately can put the wrong catalog in front of them. A two-step store picker gives the shopper a chance to check the suggestion first.

The IPFly Wix starter contains a backend HTTP function and a page script. One button asks for a country lookup. The other takes the shopper to the suggested store after they confirm.

## Prepare the storefront

Create the regional pages and a general store page. Keep a manual selector visible even when the lookup is unavailable. In Wix developer mode, create two buttons with these IDs.

~~~
detectRegion    Suggest my store
visitRegion     Open suggested store
~~~

Collapse `visitRegion` on load. Showing it before a result arrives would offer a destination the script has yet to choose.

## Connect the browser and backend

1. Store a dedicated [IPFly key](https://ipfly.world/billing/) under `IPFLY_TOKEN` in Wix Secrets Manager.
2. Merge `backend/http-functions.js` into the existing backend file. Keep other exports and combine duplicate imports.
3. Copy `page.js` into the page code. Replace the example site address with the exact published site URL, including the site name on a free Wix URL. Remove the trailing slash.
4. Change the region paths and the `/store` fallback to pages that exist on your site.

The first button sends a POST to the site’s `/_functions/ipflyCountry` endpoint. Only the backend needs the key. Keep the request on the published site’s own origin.

## Test the two decisions separately

Publish to a test site. Click **Suggest my store** and check the destination label without leaving the page. Then choose the second button. Repeat with a country outside your regional list and confirm that the general store remains reachable.

A click-driven interface reduces unnecessary lookups during normal browsing. The HTTP endpoint itself is publicly callable, so monitor its quota separately and apply appropriate traffic limits. Check the browser’s network panel to confirm the key never appears in the page request.

For a store using an app proxy and Liquid, see the [Shopify store suggestion guide](https://ipfly.world/billing/blog-post?slug=shopify-app-proxy-store-router).

---

[Developer documentation](https://ipfly.world/documentation) · [Verify downloads](../../downloads/SHA256SUMS) · [Article JSON](../../articles/wix-velo-regional-store-suggestion.json)
