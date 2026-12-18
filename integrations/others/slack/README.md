# Add a private IP lookup command to a Slack workspace

[All integrations](../../) · [Browsers, data and automation](../) · [Read on IPFly](https://ipfly.world/billing/blog-post?slug=slack-ip-lookup-slash-command)

Host the IPFly slash command, verify requests from one Slack workspace and test private location replies, invalid input and timeouts.

| Integration | Code | Download | IPFly |
| --- | --- | --- | --- |
| IP Lookup | [Source](slack/) | [ZIP](../../downloads/ipfly-slack-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/others#slack) |

A support engineer wants to check which network is associated with a public address during a conversation. Posting the full API response in a channel would expose more data than the team needs. The IPFly Slack handler replies only to the person who invoked the command.

The integration consists of one PHP endpoint and a slash command configured in your own workspace. The handler validates the request before it spends lookup quota.

## Prepare the endpoint

Host only `ipfly.php` at an HTTPS address on a PHP 8.2+ server with cURL. Keep the server clock synchronized and disable public error output. Configure three environment variables for the PHP worker.

1. `SLACK_SIGNING_SECRET` verifies the signature on the original request body.
2. `SLACK_TEAM_ID` restricts the handler to your intended workspace.
3. `IPFLY_TOKEN` supplies a dedicated [API key](https://ipfly.world/billing/) for public address lookups.

In a test Slack app, enable slash commands with the `commands` scope. Register `/ipfly` and use the HTTPS handler as the request URL. Install the app in the test workspace.

## Run a public example

~~~
/ipfly 8.8.8.8
~~~

The reply can include the address, city, region, country, time zone and network name. Check that a second participant cannot see the response. Then try a private address such as `10.0.0.1`. You should receive a usage hint without making an IPFly lookup.

## Diagnose a failure without logging secrets

For an unauthorized response, check the workspace ID, signing secret and timestamp. The handler rejects signatures outside a five-minute window. A lookup error after verification points instead to the key, quota or connection. The outbound request has a short timeout to keep the Slack response prompt.

Avoid logging full request bodies or outbound query strings. A private response limits channel visibility, but Slack still processes the command text. Only submit addresses appropriate for that workspace.

To send selected results into a workflow, see [the Pipedream guide](https://ipfly.world/billing/blog-post?slug=pipedream-ip-geolocation-security-steps).

---

[Developer documentation](https://ipfly.world/documentation) · [Verify downloads](../../downloads/SHA256SUMS) · [Article JSON](../../articles/slack-ip-lookup-slash-command.json)
