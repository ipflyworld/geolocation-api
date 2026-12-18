# How to personalize WordPress posts with nine IPFly plugins

[All integrations](../../) · [WordPress](../) · [Read on IPFly](https://ipfly.world/billing/blog-post?slug=wordpress-ip-geolocation-shortcodes-and-visitor-map)

Show regional content, add a local clock and preview a visitor map in WordPress. See which IPFly shortcodes need a key and when to bypass page caching.

| Integration | Code | Download | IPFly |
| --- | --- | --- | --- |
| Country Tags | [Source](country-tags/) | [ZIP](../../downloads/ipfly-country-tags-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/blog#country-tags) |
| Location Fields | [Source](location-fields/) | [ZIP](../../downloads/ipfly-location-fields-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/blog#location-fields) |
| Welcome Message | [Source](welcome-message/) | [ZIP](../../downloads/ipfly-welcome-message-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/blog#welcome-message) |
| Local Hello | [Source](hello/) | [ZIP](../../downloads/ipfly-hello-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/blog#hello) |
| World Clock | [Source](world-clock/) | [ZIP](../../downloads/ipfly-world-clock-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/blog#world-clock) |
| Country Redirect | [Source](country-redirect/) | [ZIP](../../downloads/ipfly-country-redirect-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/blog#country-redirect) |
| Country Blocker | [Source](country-blocker/) | [ZIP](../../downloads/ipfly-country-blocker-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/blog#country-blocker) |
| Live Visitors | [Source](live-visitors/) | [ZIP](../../downloads/ipfly-live-visitors-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/blog#live-visitors) |
| Visitor Map | [Source](visitor-map/) | [ZIP](../../downloads/ipfly-visitor-map-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/blog#visitor-map) |

A community blog has one announcement for a meetup in Toronto and another for the online session. Publishing two copies of the post makes every correction twice as much work. A WordPress shortcode can change just the invitation and leave the rest of the article alone.

Start with Country Tags. The other eight IPFly plugins solve different problems, from displaying the time on a reader’s device to showing recent visits on a map. Install only the pieces you plan to use.

## Publish one post with two invitations

1. On a staging site running WordPress 6.4+ and PHP 8.0+, open **Plugins → Add New Plugin → Upload Plugin**. Upload the Country Tags ZIP and activate it.
2. Open **Settings → IPFly**. Enter a dedicated [API key](https://ipfly.world/billing/) or define `IPFLY_TOKEN` in `wp-config.php`. The plugins share these settings.
3. Insert a Shortcode block in the announcement and try this invitation.

~~~
[ipfly_country codes="CA" fallback="Join our online session"]See the Toronto meetup schedule[/ipfly_country]
~~~

A Canadian address suggests the in-person event. Anyone else, including a reader whose country is unavailable, gets the online invitation. Keep a normal link to both schedules so people planning a trip can choose.

## Use the smallest amount of location data

Install Location Fields for a single value. Welcome Message handles an entire sentence. Local Hello lets editors maintain country-specific greetings such as `CA=Hello / Bonjour` in settings. Each line below belongs in its own Shortcode block with the corresponding plugin active.

~~~
[ipfly_field name="city" fallback="your area"]
[ipfly_welcome text="Welcome, readers in {country}!" fallback="Welcome!"]
[ipfly_hello fallback="Hello"]
~~~

Readers often travel or use a corporate network. Keep the language picker available. If all you need is a clock, World Clock can read the device time through JavaScript without an API key.

~~~
[ipfly_clock zone="visitor" style="digital"]
~~~

## When a whole page needs a different destination

For Country Redirect, add a rule such as `CA | /events | /canada/events` in settings. Create both paths first and test the destination directly. Country Blocker handles a different editorial choice, restricting the front end, admin screens or both for selected countries. Test with a signed-out browser and a subscriber account. Administrators retain access and an unavailable lookup leaves the page open.

## Preview visitor activity privately

Enable shared visitor history only after reviewing what your site may collect and display. Live Visitors shows the last five minutes. Visitor Map plots up to 100 recent locations and keeps entries without coordinates in the table. Start with the private preview in settings.

Enabling the public Live Visitors display also opens its visitor list API. If public sharing is appropriate, enable the corresponding display and add `[ipfly_live]` or `[ipfly_map]`. Avoid publishing small groups where a time and city could identify a reader.

## Check the second visitor

Exclude personalized pages from shared HTML caches and purge old copies. Open the same post from two different networks. If both see the same invitation, check whether the second request reached WordPress and whether your trusted proxy passes the actual visitor address. The plugins also cache successful lookups for 30 minutes, so reloading a page may reuse a result.

For a separate walkthrough of site entry rules, read [WordPress country redirects](https://ipfly.world/billing/blog-post?slug=wordpress-country-redirect-with-geolocation).

---

[Developer documentation](https://ipfly.world/documentation) · [Verify downloads](../../downloads/SHA256SUMS) · [Article JSON](../../articles/wordpress-ip-geolocation-shortcodes-and-visitor-map.json)
