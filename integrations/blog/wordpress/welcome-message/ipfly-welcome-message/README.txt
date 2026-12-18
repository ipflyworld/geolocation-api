IPFly Welcome Message 1.0.0
Write a personal introduction using city, region and country placeholders. Choose what to show when a field is missing.

1. Use Plugins > Add New Plugin > Upload Plugin and select this ZIP. Activate.
2. Visit Settings > IPFly. All nine plugins share these settings on this site.
3. Use the following example in a Shortcode block or configure the rule in settings.

[ipfly_welcome text="Welcome, readers in {country}!" fallback="Welcome!"]

Requires WordPress 6.4+ and PHP 8.0+. Test on staging first.
Get updates manually at https://ipfly.world/extensions/blog#welcome-message
Copyright IPFly. Licensed under GPL-2.0-or-later.

API setup & privacy
Set a dedicated IPFly key in Settings > IPFly or define IPFLY_TOKEN in wp-config.php.
https://ipfly.world/billing/ | https://ipfly.world/documentation
When needed the plugin sends the public REMOTE_ADDR and key to https://ipfly.world/api via HTTPS GET. Configure trusted proxies on the server. Do not log request URLs. Each uncached lookup uses plan quota. Successful results are cached in WordPress transients for 30 minutes under a keyed hash, failures for one minute.
Review https://ipfly.world/privacy and https://ipfly.world/tos. Explain data sharing and get any required permissions before use. Your consent integration can return false via the ipfly_allow_lookup filter to disable lookups.
Exclude affected pages from shared page and CDN caches. Country results are approximate. Never gate confidential material on IP geolocation.
Clear the saved key before removing all plugins. Removing one plugin preserves shared settings.
