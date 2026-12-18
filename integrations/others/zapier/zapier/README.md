# IPFly Find IP Location for Zapier

Private CLI app · 1.0.0

Add an IP search to a private Zap. Map country, city, currency, time zone and network fields into a spreadsheet, ticket or other connected app.

## Setup

Install the dependencies and validate the app with the Zapier Platform CLI.

    npm install && zapier-platform validate

Connect your key through the private app’s authentication screen. The connection check uses one lookup.

Use Node.js 22 and the [Zapier Platform CLI](https://docs.zapier.com/platform/build-cli/overview). Install the CLI with npm install -g zapier-platform-cli@19.4.0 and sign in with zapier-platform login. From the extracted directory install dependencies and run validation. Use zapier-platform register for a new private integration or zapier-platform link for an existing one. Review the destination before running zapier-platform push. In a test Zap choose Find IP Location, connect the account and map one public address. Nested output fields use underscores, for example time_zone_name. Protect your Zap history and account connections.

## Data and limits

Live lookups send the address and your key to IPFly over HTTPS and use your plan quota. Protect your key, redact request URLs in logs and only send authorized public addresses. Fields depend on the plan. IP location is approximate. Security signals may be incomplete.

[IPFly API documentation](https://ipfly.world/documentation) · [Privacy](https://ipfly.world/privacy)
