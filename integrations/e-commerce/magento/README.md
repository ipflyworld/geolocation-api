# How to order country and state rules for a Magento product

[All integrations](../../) · [E-commerce](../) · [Read on IPFly](https://ipfly.world/billing/blog-post?slug=magento-product-country-state-rules)

Configure IPFly Market for a Magento product view, put state-specific rules before country defaults and test what happens when region data is unavailable.

| Integration | Code | Download | IPFly |
| --- | --- | --- | --- |
| Product Region Rules | [Source](magento/) | [ZIP](../../downloads/ipfly-magento-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/e-commerce#magento) |

A US product is moving to a regional catalog, but California customers need a separate information page. The same visitor can satisfy both the state and country conditions. The order of the rules determines which page opens.

IPFly Market for Magento 2.4 intercepts the catalog product view controller. Its scope matters if your storefront also serves product data through GraphQL or REST. Those requests do not run through this controller.

## Enable the module on staging

Merge `app/code/IPFly/Market` into the project. Use a compatible PHP version with cURL and provide `IPFLY_TOKEN` to the PHP workers. Enable the module through your deployment process.

~~~sh
bin/magento module:enable IPFly_Market
~~~

Follow your usual setup upgrade, compilation and cache refresh steps. Exclude the affected URLs from full-page and edge caching while testing.

## Match the narrow rule first

Set `IPFLY_ROUTES` to an ordered JSON array. Replace product 42 and the two paths with real values in your store.

~~~json
[
  {"product":42,"country":"US","state":"CA","to":"/us/california"},
  {"product":42,"country":"US","to":"/us/catalog"}
]
~~~

Here `CA` is a state within the US. In a country field it would mean Canada. The first matching rule wins. Reversing the two rules would make the state-specific destination unreachable.

## Check four outcomes

1. Test a California result and expect the California page.
2. Try another US state and expect the general US catalog.
3. Omit the state from a US result. The country rule can still match.
4. Use another country or another product ID and confirm the normal view remains available.

Allow the 30-second redirect cookie to expire between tests. The string `"403"` is also supported as a destination when a product view must be unavailable. Keep order eligibility checks independent of page routing. An empty rule array disables the behavior.

---

[Developer documentation](https://ipfly.world/documentation) · [Verify downloads](../../downloads/SHA256SUMS) · [Article JSON](../../articles/magento-product-country-state-rules.json)
