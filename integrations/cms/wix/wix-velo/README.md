# IPFly country suggestion for Wix Velo

This starter contains two code files. It is not an App Market installer.

1. Enable Wix developer mode. Create a separate key at https://ipfly.world/billing/ and save it as IPFLY_TOKEN in Wix Secrets Manager.
2. Merge backend/http-functions.js into the site's backend/http-functions.js file. Preserve existing exports and combine duplicate imports. The backend reads only the named secret.
3. Add two Wix buttons to your page. Set their IDs to detectRegion and visitRegion. Set the first label to "Suggest my store" and collapse the second on load. Include a manual store selector separately.
4. Paste page.js in the page code. Replace the example site with the exact published site URL, including the site name for a Wix free URL, without a trailing slash. Update region paths and the /store fallback to existing pages. Use the same origin as the published page.
5. Publish. On the live site, click Suggest my store. The first click sends a POST to the site's public /_functions/ipflyCountry endpoint. The next button offers a destination. It never navigates automatically. Check a matched country and the global fallback.

The HTTP function is publicly callable and can use your IPFly quota. Use a dedicated key, monitor usage, and rate-limit access where available. The endpoint ignores supplied IP addresses and sends the Wix client IP to IPFly. Disclose this use to visitors. No key belongs in page code. Redact outbound URLs from logs.
https://ipfly.world/documentation
https://ipfly.world/privacy

License GPL-2.0-or-later. https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
