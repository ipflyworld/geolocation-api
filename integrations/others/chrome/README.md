# Which IP address does a website use? A Chrome lookup walkthrough

[All integrations](../../) · [Browsers, data and automation](../) · [Read on IPFly](https://ipfly.world/billing/blog-post?slug=chrome-website-ip-public-dns)

Load IPFly Site Location as an unpacked Chrome extension. See which data goes to Google Public DNS and IPFly and why a CDN address can vary.

| Integration | Code | Download | IPFly |
| --- | --- | --- | --- |
| Site Location | [Source](chrome/) | [ZIP](../../downloads/ipfly-chrome-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/others#chrome) |

Your team moves a site to a CDN, but a lookup still shows the old hosting region. Before changing the configuration again, check which hostname you tested. The bare domain and its www subdomain can return different public addresses.

IPFly Site Location for Chrome gives you a quick way to compare them. It performs a public DNS lookup on demand and shows network details for one result. A browser’s current connection may use a different address.

## Load the local extension

1. Unzip the Chrome package into a permanent folder.
2. Open `chrome://extensions`, enable **Developer mode** and choose **Load unpacked**. Select the folder containing `manifest.json`.
3. Open a public site, then open the extension and confirm the hostname printed above the key field.

## Understand the two requests

Choosing **Lookup** sends the hostname to Google Public DNS. The extension asks for an A record first and tries AAAA if it finds no usable public IPv4 address. A public IP literal can skip name resolution.

IPFly receives the selected public address and the key you enter. The page path, search parameters and document contents are unnecessary for the lookup. The popup clears the key when you close it. Avoid running the tool on private company hostnames.

## Compare the right values

Try your published homepage and the www version. Check which hostname remains in the address bar after redirects. If both pages redirect to the same host, you are testing that final name twice.

Record the returned IP, ASN and network name. A different city with the same network operator can reflect CDN routing. If you need to know the exact address used for a particular page request, compare the connection details in Chrome’s Network panel with the public DNS result.

For a version that uses Firefox’s DNS API, see [Site Location for Firefox](https://ipfly.world/billing/blog-post?slug=firefox-website-ip-location-addon).

---

[Developer documentation](https://ipfly.world/documentation) · [Verify downloads](../../downloads/SHA256SUMS) · [Article JSON](../../articles/chrome-website-ip-public-dns.json)
