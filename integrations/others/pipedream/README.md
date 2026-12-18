# Route Pipedream events by country and handle missing VPN data

[All integrations](../../) · [Browsers, data and automation](../) · [Read on IPFly](https://ipfly.world/billing/blog-post?slug=pipedream-ip-geolocation-security-steps)

Map an event IP into a Pipedream Node.js step, pass country and time zone fields downstream and distinguish a missing security result from false.

| Integration | Code | Download | IPFly |
| --- | --- | --- | --- |
| Location Step | [Source](pipedream-geo/) | [ZIP](../../downloads/ipfly-pipedream-geo-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/others#pipedream-geo) |
| Security Step | [Source](pipedream-security/) | [ZIP](../../downloads/ipfly-pipedream-security-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/others#pipedream-security) |

A support form creates a Pipedream event. Your queue needs a suggested region, while an internal review step sometimes needs network information. Running both lookups for every event would spend quota even when the second result goes unused.

IPFly provides two independent Node.js steps. Start with Location Step and add Security Step only on the branch that needs the extra information.

## Choose the right input

For a manual test, use a public address in a simple event body.

~~~json
{"ip":"8.8.8.8"}
~~~

Create `IPFLY_TOKEN` as a project secret. Copy the complete `step.mjs` from the location ZIP into a Node.js code step with fetch support. Map its **Public IP address** input using the event picker. For this example the expression is below.

~~~
{{steps.trigger.event.body.ip}}
~~~

A production workflow should use a trusted field captured by your own application. Do not base a sensitive decision on an address typed into a public form.

## Map the result to the next step

Test the step and inspect its returned object. Map `country_code2` into a region field and `time_zone_name` into a scheduling field. The helper flattens nested keys, so searching for `time_zone.name` in the step output can be misleading.

Keep the original ticket ID from the trigger. If the country is missing, send the ticket to a general queue and preserve that ID for follow-up.

## Handle missing security data

Add the security ZIP’s `step.mjs` as a second step on the relevant branch. Use a plan that includes security data. An explicit `is_vpn` value of `false` differs from a missing flag. If there are no boolean indicators, the step raises an error. Configure a fallback path for that failure.

Test each branch with a sample event and inspect the retained history. Limit access to workflow inputs, avoid printing secrets and protect the trigger from unnecessary calls.

If you prefer a visual search action, see [the private Zapier integration](https://ipfly.world/billing/blog-post?slug=zapier-private-ip-location-search).

---

[Developer documentation](https://ipfly.world/documentation) · [Verify downloads](../../downloads/SHA256SUMS) · [Article JSON](../../articles/pipedream-ip-geolocation-security-steps.json)
