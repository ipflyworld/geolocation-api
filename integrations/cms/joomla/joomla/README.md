# System - IPFly Country Rules for Joomla 5.4

1. Set IPFLY_TOKEN in your PHP environment using a dedicated key from https://ipfly.world/billing/. Check that PHP cURL is enabled. The key stays on the server.
2. Install this ZIP in System > Install > Extensions. Open System > Manage > Plugins and find IPFly Country Rules.
3. Configure an existing public entry path such as /choose-region, country codes such as CA, and a destination such as /canada. Select Redirect, enable, and save. Use simple paths with letters, numbers, hyphens and underscores, including any subdirectory. Do not point the destination back at the entry page via other redirect rules.
4. Exclude the entry path from Joomla page caching and CDN caching. Verify REMOTE_ADDR contains the real client IP behind a trusted proxy. Test match, non-match and missing-key behavior on staging. A matching GET returns 302 without forwarding the query string. Choose the 403 action for an unavailable landing page instead. Disable the plugin to stop.

Only the exact entry path is affected. Other URLs and methods, including alternative Joomla routes, remain reachable. A failed lookup leaves the page available. This feature is for regional content, not security enforcement. Provide a manual route to the default site.

Each qualifying public request can consume API quota and sends its IP to IPFly. Redact outbound request URLs in logs. Check your privacy notice and rate limits. https://ipfly.world/privacy

License GPL-2.0-or-later. https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
