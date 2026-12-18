# IPFly IP Lookup for Slack

Slash command · 1.0.0

Ask for the location and network of a public IPv4 or IPv6 address from Slack. A signed command returns a private reply to the person who asked.

## Setup

Host the PHP handler on HTTPS and register /ipfly in your Slack workspace.

    /ipfly 8.8.8.8

Configure the signing secret, workspace ID and IPFly key on the server.

Use PHP 8.2+ with cURL, a synchronized clock and an HTTPS server. Copy only ipfly.php to your server. Set IPFLY_TOKEN, SLACK_SIGNING_SECRET and SLACK_TEAM_ID in the PHP runtime environment. Keep display_errors off and protect logs. Create a Slack app in your workspace, enable slash commands with the commands scope and set /ipfly to POST to your handler URL. Install in a test workspace and run the sample. No bot token is needed.

Only valid Slack signatures for the configured workspace within five minutes are accepted. Slack receives the command text and reply. Limit installation to trusted members and rate-limit the endpoint. Slow lookups may time out within Slack's response window.

[Slack commands](https://docs.slack.dev/interactivity/implementing-slash-commands/) · [Signing secrets](https://docs.slack.dev/authentication/verifying-requests-from-slack/)

## Data and limits

Live lookups send the address and your key to IPFly over HTTPS and use your plan quota. Protect your key, redact request URLs in logs and only send authorized public addresses. Fields depend on the plan. IP location is approximate. Security signals may be incomplete.

[IPFly API documentation](https://ipfly.world/documentation) · [Privacy](https://ipfly.world/privacy)
