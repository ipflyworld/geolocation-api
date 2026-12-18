# IPFly Site Location for Firefox

Temporary add-on · 1.0.0

Resolve the current public hostname through Firefox and see the country, city, time zone and network of one matching IP. Lookups run on demand.

## Setup

Open This Firefox and choose Load Temporary Add-on. Select manifest.json from the extracted folder.

    about:debugging#/runtime/this-firefox

Open a public site, check the displayed host and choose Lookup. Reload the add-on after restarting Firefox.

Firefox resolves this hostname. Lookup sends one public IP to IPFly. Your key is sent to IPFly and cleared when the popup closes. The active tab permission supplies the current URL when you open the extension. Only use it on public sites. Check the displayed host each time. Public DNS may return a proxy, CDN or regional edge address that differs from the browser connection. The location belongs to that network, not to the visitor. This local development build has no background worker or browsing history collection.

Installation reference: https://extensionworkshop.com/documentation/develop/temporary-installation-in-firefox/

## Data and limits

Live lookups send the address and your key to IPFly over HTTPS and use your plan quota. Protect your key, redact request URLs in logs and only send authorized public addresses. Fields depend on the plan. IP location is approximate. Security signals may be incomplete.

[IPFly API documentation](https://ipfly.world/documentation) · [Privacy](https://ipfly.world/privacy)
