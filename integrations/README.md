# IP geolocation plugins and integration guides

Find a working example for your platform. Each guide links to the versioned ZIP, its unpacked source and the setup instructions. The 55 packages cover 31 platforms, from WordPress shortcodes to IP enrichment in Elasticsearch.

[IPFly API reference](https://ipfly.world/documentation) · [Get an API key](https://ipfly.world/billing/) · [Download checksums](downloads/SHA256SUMS) · [Machine-readable catalog](catalog.json)

## Choose by task

- **Localize a shop.** Start with the [Shopify store prompt](e-commerce/shopify/) for a choice between storefronts or [Laravel currency suggestions](framework/laravel/) for an application you maintain.
- **Analyze traffic.** Use [Matomo](analytics/matomo/) for visit counts, [AWStats](analytics/awstats/) for log hosts or [Logstash](analytics/logstash/) for event enrichment.
- **Build a workflow.** Reply privately in [Slack](others/slack/), enrich records in [Zapier](others/zapier/) or call [Pipedream steps](others/pipedream/). Our [n8n community node](https://github.com/ipflyworld/n8n-nodes-ipfly) lives in its own repository.
- **Work with saved data.** Convert IPv4 values in [Excel](others/excel/), compare existing [inventory exports](others/nmap/) or generate [Vinyl Cache rules](others/vinyl-cache/) without a live lookup.

## Browse by platform

### [WordPress](blog/)

| Platform | Example | Packages |
| --- | --- | --- |
| [WordPress](blog/wordpress/) | Country redirects, conditional shortcodes, local time and visitor maps | 9 |

### [CMS extensions](cms/)

| Platform | Example | Packages |
| --- | --- | --- |
| [Drupal](cms/drupal/) | Inject a country service into a module or controller | 1 |
| [Joomla](cms/joomla/) | Apply a country redirect to one entry page | 1 |
| [Wix](cms/wix/) | Offer a store suggestion with Wix Velo and a backend function | 1 |

### [Analytics and logs](analytics/)

| Platform | Example | Packages |
| --- | --- | --- |
| [AWStats](analytics/awstats/) | Match log hosts against local country and proxy snapshots | 2 |
| [Elasticsearch](analytics/elasticsearch/) | Build an IP lookup index for a local ingest pipeline | 1 |
| [Logstash](analytics/logstash/) | Enrich events and track missing or throttled results | 2 |
| [Matomo](analytics/matomo/) | Compare networks and visit counts in a daily CLI report | 1 |

### [Web frameworks](framework/)

| Platform | Example | Packages |
| --- | --- | --- |
| [CakePHP](framework/cakephp/) | Choose a support directory with controller components | 2 |
| [CodeIgniter](framework/codeigniter/) | Center a store finder with latitude and longitude | 2 |
| [FastAPI](framework/fastapi/) | Scope IP geolocation middleware to selected routes | 2 |
| [Flask](framework/flask/) | Show regional messages in Jinja using Flask’s request context | 2 |
| [Laravel](framework/laravel/) | Suggest a currency without overriding the customer’s choice | 2 |
| [Ruby on Rails](framework/rails/) | Reuse country results across a controller and its views | 2 |
| [Yii](framework/yii/) | Register separate geolocation and network signal components | 2 |

### [E-commerce](e-commerce/)

| Platform | Example | Packages |
| --- | --- | --- |
| [CubeCart](e-commerce/cubecart/) | Send unavailable catalog traffic to a regional information page | 1 |
| [LiteCart](e-commerce/litecart/) | Display visitor location or preview offline geo zone imports | 4 |
| [Magento](e-commerce/magento/) | Match a product against ordered country and state rules | 1 |
| [OpenCart](e-commerce/opencart/) | Redirect one product to a local collection with OCMOD | 1 |
| [PrestaShop](e-commerce/prestashop/) | Apply regional rules to storefront catalog pages | 1 |
| [Shopify](e-commerce/shopify/) | Suggest a regional store with Liquid and a signed app proxy | 1 |
| [WHMCS](e-commerce/whmcs/) | Test country rules on client area and ticket pages | 1 |
| [Zen Cart](e-commerce/zen-cart/) | Filter catalog pages through a storefront observer | 1 |

### [Browsers, data and automation](others/)

| Platform | Example | Packages |
| --- | --- | --- |
| [Chrome](others/chrome/) | Check a site’s network using Google Public DNS | 1 |
| [Firefox](others/firefox/) | Resolve a public hostname through the Firefox DNS API | 1 |
| [Microsoft Excel](others/excel/) | Create a location worksheet or convert IPv4 values to decimals | 2 |
| [Nmap](others/nmap/) | Join a saved XML inventory with IPFly JSON offline | 2 |
| [Pipedream](others/pipedream/) | Route workflow events with Node.js location and security steps | 2 |
| [Slack](others/slack/) | Reply to an IP lookup slash command in private | 1 |
| [Vinyl Cache](others/vinyl-cache/) | Generate VCL request headers from saved IP data | 2 |
| [Zapier](others/zapier/) | Add a public IP search to a private Zapier integration | 1 |

## Installation and data handling

1. Open the platform guide and download the ZIP for the feature you need. Keep the original filename if your installer expects a particular suffix.
2. Read the included README and license terms. Some downloads are scripts, examples or private app projects. Browser extensions require local loading and Excel add-ins use hosted task panes.
3. For live requests, use a dedicated key. Keep server keys out of source, logs and frontend bundles. Browser and Excel lookup tools accept the user's own key. Requests use the account's [plan quota](https://ipfly.world/pricing).
4. Verify behavior on staging with a matching address, an unknown address and a missing field. Treat IP location as approximate and unavailable security indicators as unknown. Exclude personalized responses from shared caches.

The [catalog](catalog.json) uses paths relative to this directory. Each package record includes the version, source directory, archive, SHA-256 and setup URL. From the downloads directory, run `sha256sum -c SHA256SUMS` to check the archived bytes. From the repository root, run `python3 integrations/verify.py` with Python 3.10+ to check the whole catalog offline.

The packages retain their individual licenses and third-party notices. Review the license or README within each source directory before redistribution.
