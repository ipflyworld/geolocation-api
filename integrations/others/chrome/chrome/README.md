# IPFly Site Location for Chrome

Unpacked extension · 1.0.0

Check the network behind the active website. On click, the extension sends the hostname to Google Public DNS and looks up one public address with IPFly.

## Setup

Enable Developer mode, choose Load unpacked and select the extracted folder.

    chrome://extensions

Check the hostname before choosing Lookup. Page paths, query strings and page contents stay in the browser.

Google Public DNS receives this hostname for resolution. Lookup sends one public IP to IPFly. Your key is sent to IPFly and cleared when the popup closes. The active tab permission supplies the current URL when you open the extension. Only use it on public sites. Check the displayed host each time. Public DNS may return a proxy, CDN or regional edge address that differs from the browser connection. The location belongs to that network, not to the visitor. This local development build has no background worker or browsing history collection.

Installation reference: https://developer.chrome.com/docs/extensions/get-started/tutorial/hello-world#load-unpacked

## Data and limits

Live lookups send the address and your key to IPFly over HTTPS and use your plan quota. Protect your key, redact request URLs in logs and only send authorized public addresses. Fields depend on the plan. IP location is approximate. Security signals may be incomplete.

[IPFly API documentation](https://ipfly.world/documentation) · [Privacy](https://ipfly.world/privacy)
