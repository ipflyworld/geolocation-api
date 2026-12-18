# Check a website’s network location from Firefox

[All integrations](../../) · [Browsers, data and automation](../) · [Read on IPFly](https://ipfly.world/billing/blog-post?slug=firefox-website-ip-location-addon)

Load the temporary Firefox add-on, check which hostname will be resolved and interpret the city, time zone and network returned for one public IP.

| Integration | Code | Download | IPFly |
| --- | --- | --- | --- |
| Site Location | [Source](firefox/) | [ZIP](../../downloads/ipfly-firefox-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/others#firefox) |

Two colleagues load the same website from different countries and see different network providers in their reports. The first thing to compare is the address Firefox resolves for that hostname. A site can distribute traffic across several networks.

IPFly Site Location runs from the Firefox toolbar. It checks one public address for the active website when you ask for a lookup. It does not identify where the site owner lives or where the person reading the page is located.

## Load the temporary add-on

1. Extract the Firefox ZIP into a folder you can keep for testing.
2. Open `about:debugging#/runtime/this-firefox` and choose **Load Temporary Add-on**.
3. Select `manifest.json` inside the extracted folder. Open a public website and select IPFly Site Location in the extensions menu.

The package is a temporary development build. After restarting Firefox, repeat the loading step to use it again.

## Inspect the host before the request

Check the hostname shown in the popup. Use a public site you are authorized to examine. Enter your [IPFly key](https://ipfly.world/billing/) and choose **Lookup**. Firefox resolves the name through its DNS API. The extension selects one public address and sends it to IPFly for location and network details.

The key field clears when the popup closes. Opening the popup alone does not perform a lookup. An internal browser page or a private IP will not produce a public result.

## Compare the two reports

Record the hostname, IP and network name together. If the addresses differ, compare the corresponding ASNs before drawing conclusions from the city. A CDN can return different edges for the same name, and an address can represent shared infrastructure. A missing time zone or network field simply leaves less information to compare.

The [Chrome extension](https://ipfly.world/billing/blog-post?slug=chrome-website-ip-public-dns) uses a different resolver.

---

[Developer documentation](https://ipfly.world/documentation) · [Verify downloads](../../downloads/SHA256SUMS) · [Article JSON](../../articles/firefox-website-ip-location-addon.json)
