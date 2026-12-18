# IPFly Security Step for Pipedream

Node.js step · 1.0.0

Route events using VPN, proxy, Tor and other available security indicators. An explicit error identifies results without security data.

## Setup

Set IPFLY_TOKEN as a project secret and add step.mjs as a Node.js step.

    {{steps.trigger.event.body.ip}}

Use a plan with security data and check for missing fields before branching.

Create a [Node.js code step](https://pipedream.com/docs/workflows/building-workflows/code/nodejs/) with fetch support. The platform resolves the ipaddr.js dependency. Paste the entire file and configure the Public IP address prop using the event picker. The example expression assumes a trigger with a body.ip field. Test with a single public address and map the returned values to the next step. Review event retention and restrict trigger access. Never include credentials in the event or return value.

## Data and limits

Live lookups send the address and your key to IPFly over HTTPS and use your plan quota. Protect your key, redact request URLs in logs and only send authorized public addresses. Fields depend on the plan. IP location is approximate. Security signals may be incomplete.

[IPFly API documentation](https://ipfly.world/documentation) · [Privacy](https://ipfly.world/privacy)
