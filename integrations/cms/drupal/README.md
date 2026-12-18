# How to suggest a regional help page in Drupal 10 and 11

[All integrations](../../) · [CMS extensions](../) · [Read on IPFly](https://ipfly.world/billing/blog-post?slug=drupal-visitor-country-service)

Use the ipfly.country service in a Drupal controller or hook, handle a missing country code and test a regional help link without sharing it through cache.

| Integration | Code | Download | IPFly |
| --- | --- | --- | --- |
| Visitor Country | [Source](drupal/) | [ZIP](../../downloads/ipfly-drupal-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/cms#drupal) |

A help page links to different return instructions for Canada and the rest of the world. The article itself is identical. Drupal can keep one article and change a small suggestion near the return form.

The IPFly Visitor Country module exposes a service called `ipfly.country`. It returns a two-letter country code when available. Build the default experience first so someone using a private network can still find the instructions.

## Enable the module

1. Extract the `ipfly` directory into `web/modules/custom` or the equivalent `modules/custom` beneath your Drupal root.
2. Set `IPFLY_TOKEN` in the environment of the PHP process that serves the site. Add the assignment below to `sites/default/settings.php`.
3. Open **Extend**, enable IPFly Visitor Country and rebuild Drupal’s caches.

~~~php
$settings['ipfly_token'] = getenv('IPFLY_TOKEN');
~~~

## Choose the link in a hook

Use dependency injection for a controller that already receives Drupal services. Inside a procedural hook, a direct service lookup lets you see the decision in two lines.

~~~php
$country = \Drupal::service('ipfly.country')->code();
$helpPath = $country === 'CA' ? '/ca/returns' : '/returns';
~~~

Create those routes in your site first. The strict comparison covers an important case. A missing key, private address or failed lookup can yield `NULL`. All three lead to the global help page.

The first call makes the lookup within a Drupal request. If two components need the same country, they can reuse the service result. Calling a second API client from the template would waste quota.

## Keep the cached article generic

A cached page assembled for a Canadian visitor could show the same regional link to everyone. Put the personalized link in an uncached response or a correctly varied placeholder. Leave a visible region selector on the page.

Test through the same reverse proxy the site uses in production. Check the suggested link from two networks and once with the key missing on staging. When every visitor gets the global link, first check the PHP worker environment and Drupal’s trusted proxy configuration.

See [IPFly response fields](https://ipfly.world/documentation) if your module also needs region or city.

---

[Developer documentation](https://ipfly.world/documentation) · [Verify downloads](../../downloads/SHA256SUMS) · [Article JSON](../../articles/drupal-visitor-country-service.json)
