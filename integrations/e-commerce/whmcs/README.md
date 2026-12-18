# How to test country restrictions in the WHMCS client area

[All integrations](../../) · [E-commerce](../) · [Read on IPFly](https://ipfly.world/billing/blog-post?slug=whmcs-client-area-country-rules)

Install the IPFly ClientAreaPage hook, test which WHMCS pages receive a 403 and keep a way for traveling customers to reach your support team.

| Integration | Code | Download | IPFly |
| --- | --- | --- | --- |
| Client Area Blocker | [Source](whmcs/) | [ZIP](../../downloads/ipfly-whmcs-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/e-commerce#whmcs) |

A customer traveling abroad can still need an invoice, a download or an answer to a ticket. Before adding a regional rule to a hosting portal, write down which customer journeys need to stay available. Signing in is only the first step in most of them.

IPFly Client Area Blocker attaches to the WHMCS `ClientAreaPage` hook. Its list includes the client dashboard, support ticket pages, the knowledge base, announcements and downloads. A country added to the rule can affect several of those pages at once.

## Install with an empty list

Merge the package’s `includes/` directory into a staging WHMCS installation. The hook loads automatically. Use PHP 8.1+ with cURL on a compatible installation and provide a dedicated `IPFLY_TOKEN` in the server environment. Start with an empty country list and check the ordinary client journey.

## Test one country

Open the included `countries.html` locally to find a two-letter code. The following values illustrate a staging test. Replace the contact address with a channel customers can reach outside the portal.

~~~sh
IPFLY_BLOCK_COUNTRIES=CA
IPFLY_BLOCK_MESSAGE=For help, email support@example.com
~~~

Reload the PHP workers after changing their environment. Test a signed-in dashboard visit and a direct ticket link from a matching network. Expect a 403 for covered pages. Repeat from an allowed network. Check sign-in and checkout separately because the hook has a limited page list.

## Plan for unexpected matches

Verify that your trusted proxy restores the visitor IP and that a shared cache cannot reuse a denial across customers. IP location is approximate, and an unavailable lookup allows the request through. Keep WHMCS authentication and permissions in place.

Clear `IPFLY_BLOCK_COUNTRIES` and reload the workers to switch off the country rule. Disable the hook before removing its helper files.

---

[Developer documentation](https://ipfly.world/documentation) · [Verify downloads](../../downloads/SHA256SUMS) · [Article JSON](../../articles/whmcs-client-area-country-rules.json)
