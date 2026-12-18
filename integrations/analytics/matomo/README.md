# Which networks drove yesterday’s traffic in Matomo?

[All integrations](../../) · [Analytics and logs](../) · [Read on IPFly](https://ipfly.world/billing/blog-post?slug=matomo-visit-signals-ip-geolocation)

Run a private JSON report for one UTC day in self-hosted Matomo. Compare visit counts, network owners and VPN flags while keeping IP masking enabled.

| Integration | Code | Download | IPFly |
| --- | --- | --- | --- |
| Visit Signals | [Source](matomo/) | [ZIP](../../downloads/ipfly-matomo-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/analytics#matomo) |

Yesterday’s visits doubled, but conversions hardly moved. Before changing a campaign, look at how the extra visits were distributed. A busy office network, for instance, can account for many sessions from a single stored address.

IPFly Visit Signals runs from the Matomo console. You choose a site and a UTC day. The command reads visit records, groups them by stored address and counts visits using the time of the last action. It leaves the tracking code alone.

## Prepare a small report

On self-hosted Matomo 5, use a PHP 8.2+ command-line environment with cURL. Copy `IPFlyAnalytics` into `plugins/`. Set `IPFLY_TOKEN` for the user running the command and check that your plan includes any security fields you intend to analyze.

From the Matomo directory, activate the plugin and run an initial sample. Replace the site ID and date with your own.

~~~sh
./console plugin:activate IPFlyAnalytics
php ./console ipfly:report 1 2026-01-15 --limit=25
~~~

Save the output to a new private JSON file if you need to compare days. Check the process exit status before importing it. A failed lookup stops the report, and a partially written file can distort a comparison.

## Read the groups before adding them up

Suppose one network accounts for 40 visits and five other networks account for two visits each. Counting rows gives every group equal weight. Summing the visits answers a different question about traffic volume. Keep both figures alongside the report’s selection limit.

The export omits raw IPs. Matomo may already have masked the stored addresses, which can combine unrelated visitors and reduce location precision. Leave that protection enabled. Treat a missing network or VPN field as unknown.

## Make a fair comparison

Use the same site ID, selection limit and UTC boundaries for both days. A session that starts before midnight and finishes after midnight can land on the second day. If the report and your dashboard disagree, check the dashboard time zone before investigating campaign performance.

For file-based web statistics, see [matching addresses in AWStats](https://ipfly.world/billing/blog-post?slug=awstats-hosts-country-and-proxy-reports).

---

[Developer documentation](https://ipfly.world/documentation) · [Verify downloads](../../downloads/SHA256SUMS) · [Article JSON](../../articles/matomo-visit-signals-ip-geolocation.json)
