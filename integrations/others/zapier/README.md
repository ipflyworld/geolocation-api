# Add a Find IP Location search to a private Zapier integration

[All integrations](../../) · [Browsers, data and automation](../) · [Read on IPFly](https://ipfly.world/billing/blog-post?slug=zapier-private-ip-location-search)

Validate the IPFly Zapier CLI project, connect a key and map country, currency and time zone into a spreadsheet without losing the original record ID.

| Integration | Code | Download | IPFly |
| --- | --- | --- | --- |
| Find IP Location | [Source](zapier/) | [ZIP](../../downloads/ipfly-zapier-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/others#zapier) |

A contact form creates a spreadsheet row. You want to suggest a country and time zone for a follow-up, but a visitor may already have supplied both. A search step between the trigger and the spreadsheet action can fill just the blanks.

The IPFly ZIP contains source for a private Zapier CLI integration. You deploy it to your own developer account and connect your key through the app’s authentication screen.

## Validate the project locally

Extract the ZIP into a directory of its own. The packaged project targets Node.js 22 and uses Zapier Platform Core 19.4.0. From the folder containing `package.json`, install the matching CLI and validate the project.

~~~sh
npm install -g zapier-platform-cli@19.4.0
npm install
zapier-platform validate --without-style
~~~

Local validation checks the integration definition. It cannot tell you whether the key has quota or whether a form supplied the correct field.

## Connect a private integration

Use `zapier-platform login` to select the account. Register a new integration with `zapier-platform register` or link an existing one with `zapier-platform link`. Review the destination before using `zapier-platform push`.

Create a test Zap and select **Find IP Location**. Connect a dedicated [IPFly API key](https://ipfly.world/billing/). The connection check looks up `8.8.8.8` once. A search test uses another lookup.

## Keep the form record as the primary key

Map a trusted public IP from the trigger. Inspect the result and choose `country_code2`, `currency_code` or `time_zone_name` for the corresponding empty columns. Keep the form’s submission ID as the row identifier. The search result’s own `id` is an IP address, and many people can share it.

Test a contact with a country already entered and another with no country. The first should retain the submitted value. Send missing results to a manual queue and review which fields are retained in Zap history.

For code-based workflow steps, compare [Pipedream’s location and security integrations](https://ipfly.world/billing/blog-post?slug=pipedream-ip-geolocation-security-steps).

---

[Developer documentation](https://ipfly.world/documentation) · [Verify downloads](../../downloads/SHA256SUMS) · [Article JSON](../../articles/zapier-private-ip-location-search.json)
