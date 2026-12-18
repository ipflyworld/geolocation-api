# How to route one Joomla landing page by country

[All integrations](../../) · [CMS extensions](../) · [Read on IPFly](https://ipfly.world/billing/blog-post?slug=joomla-country-rules-landing-page)

Configure a Joomla 5.4 country rule for one entry path. Test a temporary redirect, an unmatched country and the fallback when IP geolocation is unavailable.

| Integration | Code | Download | IPFly |
| --- | --- | --- | --- |
| Country Rules | [Source](joomla/) | [ZIP](../../downloads/ipfly-joomla-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/cms#joomla) |

You want visitors to a campaign page to find the right local offer. A redirect across the whole site would also affect bookmarks, support pages and links people share. Start with a single entry path that you can test independently.

IPFly Country Rules for Joomla 5.4 can redirect a matching request or return a 403 for that path. This example uses a redirect and keeps the original page useful when a lookup fails.

## Prepare two real pages

Create an entry page at `/choose-region` and a Canadian edition at `/canada`. Put a manual country selector on the entry page. Visit both URLs directly before enabling the plugin. If Joomla lives in a subdirectory, include that prefix in the paths.

## Configure the rule

1. Enable PHP cURL and set `IPFLY_TOKEN` in the web server’s PHP environment. Obtain a dedicated key from the [dashboard](https://ipfly.world/billing/).
2. Install the ZIP through **System → Install → Extensions**. Find IPFly Country Rules under **System → Manage → Plugins**.
3. Choose **Redirect**. Supply the entry path, country codes and destination, then enable the plugin and save.

~~~
Entry path     /choose-region
Country codes  CA
Destination    /canada
~~~

Exclude the entry URL from Joomla page caching and any CDN cache. Make sure a trusted proxy restores the visitor’s address before PHP receives the request.

## Check the response in the browser

Open the network panel and visit `/choose-region?campaign=spring`. A matching GET returns a temporary 302 to `/canada`. The plugin drops the query string. If attribution matters, test the reporting impact before sending campaign traffic.

An unmatched visitor should remain on the original page. Repeat with a missing key in staging to verify the selector is still usable. Follow the entire redirect chain once. Another extension sending `/canada` back to the entry path would create a loop.

If the entry page is unavailable in a market, the 403 action is an alternative. Disable the plugin to remove the rule and clear any previously cached responses.

---

[Developer documentation](https://ipfly.world/documentation) · [Verify downloads](../../downloads/SHA256SUMS) · [Article JSON](../../articles/joomla-country-rules-landing-page.json)
