IPFly Visitor Map 1.0.0
Plot up to 100 recent locations on a world map and review visit times in a table. The map loads directly from your WordPress site.

1. Use Plugins > Add New Plugin > Upload Plugin and select this ZIP. Activate.
2. Visit Settings > IPFly. All nine plugins share these settings on this site.
3. Use the following example in a Shortcode block or configure the rule in settings.

[ipfly_map]

Requires WordPress 6.4+ and PHP 8.0+. Test on staging first.
Get updates manually at https://ipfly.world/extensions/blog#visitor-map
Copyright IPFly. Licensed under GPL-2.0-or-later.

API setup & privacy
Set a dedicated IPFly key in Settings > IPFly or define IPFLY_TOKEN in wp-config.php.
https://ipfly.world/billing/ | https://ipfly.world/documentation
When needed the plugin sends the public REMOTE_ADDR and key to https://ipfly.world/api via HTTPS GET. Configure trusted proxies on the server. Do not log request URLs. Each uncached lookup uses plan quota. Successful results are cached in WordPress transients for 30 minutes under a keyed hash, failures for one minute.
Review https://ipfly.world/privacy and https://ipfly.world/tos. Explain data sharing and get any required permissions before use. Your consent integration can return false via the ipfly_allow_lookup filter to disable lookups.
Exclude affected pages from shared page and CDN caches. Country results are approximate. Never gate confidential material on IP geolocation.
Clear the saved key before removing all plugins. Removing one plugin preserves shared settings.

Enable shared visitor history to start collection on single posts and pages. Signed-in users and requests with DNT or GPC enabled are skipped. Up to 100 keyed IP hashes with approximate locations and visit times remain until replaced or cleared. Repeat views from one IP share a record. This is not a unique person count. Preview in Settings > IPFly. To display on the site, enable public display for this specific plugin. This discloses locations and visit times, including through the live widget REST route when enabled. Clear history before deactivation and purge caches after changing settings.

Map data from Natural Earth (public domain), https://www.naturalearthdata.com/
