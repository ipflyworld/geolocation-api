# IPFly Location Step for Pipedream

Node.js step · 1.0.0

Map an event’s IP address to country, city, local time zone, currency and ASN. Pass the returned fields to the next step in your workflow.

## Setup

Set IPFLY_TOKEN as a project secret and paste step.mjs into a Node.js step.

    {{steps.trigger.event.body.ip}}

Map the IP input to your event and test with a public address.

Create a [Node.js code step](https://pipedream.com/docs/workflows/building-workflows/code/nodejs/) with fetch support. The platform resolves the ipaddr.js dependency. Paste the entire file and configure the Public IP address prop using the event picker. The example expression assumes a trigger with a body.ip field. Test with a single public address and map the returned values to the next step. Review event retention and restrict trigger access. Never include credentials in the event or return value.

## Data and limits

Live lookups send the address and your key to IPFly over HTTPS and use your plan quota. Protect your key, redact request URLs in logs and only send authorized public addresses. Fields depend on the plan. IP location is approximate. Security signals may be incomplete.

[IPFly API documentation](https://ipfly.world/documentation) · [Privacy](https://ipfly.world/privacy)
