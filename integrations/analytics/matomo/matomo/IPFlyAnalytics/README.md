# IPFly Visit Signals for Matomo · 1.0.0

Compare visit counts with city, network owner, ASN and available VPN, proxy and Tor signals. Export a day of results as JSON without including raw IPs.

## Install

Copy IPFlyAnalytics into plugins/ and activate it with ./console plugin:activate IPFlyAnalytics. Use Matomo 5, PHP 8.2+ and cURL.

Set IPFLY_TOKEN privately in the environment of the process performing the lookups.
Keep it out of files served by the web server, shell history and diagnostic logs.

~~~sh
php ./console ipfly:report 1 2026-01-15 --limit=25
~~~

Replace 1 with your site ID and choose a UTC date. The report groups by stored address and counts visits by last action. Masked IPs can produce less precise results.

## Data and limits

The integration sends the selected public IP address to https://ipfly.world/api via HTTPS GET.
The key is a query parameter. Redact outbound URLs from logs.
Review your data permissions before processing visitor addresses.
Every uncached lookup can consume plan quota. Network, company and security
fields depend on the plan. Treat missing values as unknown. IP location is approximate.
Never treat a single network signal as proof of abuse.

https://ipfly.world/documentation
https://ipfly.world/pricing
https://ipfly.world/privacy
https://ipfly.world/extensions/analytics#matomo


This plugin runs only on explicit console invocation. It queries log_visit read-only,
groups by the stored IP and takes the top 25 groups (adjustable from 1 to 500).
Repeated runs consume quota again. It skips non-public groups. No requests run on page views.
Use shell redirection to save the JSON in a private directory. Check the exit code
before using the file. A failed lookup stops the report. Missing fields appear as null.
Do not disable Matomo IP anonymization. Masked addresses may represent many people.
Disable with php ./console plugin:deactivate IPFlyAnalytics.
https://developer.matomo.org/guides/piwik-on-the-command-line
