# IPFly · IP geolocation API for SaaS and web applications

[IPFly](https://ipfly.world/) converts IPv4 and IPv6 addresses into location and network data. Use a single lookup to suggest a country or time zone at signup. Use one bulk request to enrich up to **100 unique addresses** for a traffic report.

[Get an API key](https://ipfly.world/billing/) · [API reference](https://ipfly.world/documentation) · [Try a lookup](https://ipfly.world/documentation#try-it-live) · [Plans](https://ipfly.world/pricing) · [Status](https://ipfly.world/status)

[Plugins and guides](integrations/) · [Bulk lookup](#bulk-ip-lookup) · [Field selection](#shape-the-json-response) · [Response fields](#response-fields) · [Errors](#handling-errors-and-quotas)

## Choose your integration

| Language | Get started | Example |
| --- | --- | --- |
| [JavaScript / Node.js](https://github.com/ipflyworld/geolocation-javascript) | `npm install ipfly` | Suggest a signup country in a Node.js backend |
| [Python](https://github.com/ipflyworld/geolocation-python) | `python -m pip install ipfly` | Count unique addresses by country from an export |
| [PHP](https://github.com/ipflyworld/geolocation-php) | `composer require ipfly/ipfly` | Suggest a supported currency at checkout |
| [Ruby](https://github.com/ipflyworld/geolocation-ruby) | [`gem install ipfly`](https://rubygems.org/gems/ipfly) | Set a time zone default for Rails users |
| [C# / .NET](https://github.com/ipflyworld/geolocation-dotnet) | [`dotnet add package IPFly`](https://www.nuget.org/packages/IPFly) | Cancel an async lookup when a request ends |

The SDKs handle caching, retries and concurrent lookups. For a single HTTP request across many IPs, start with [bulk POST](#bulk-ip-lookup). Each SDK repository includes a runnable REST example alongside its client.

## IP geolocation plugins and extensions

[Browse 55 downloads and 31 platform guides](integrations/) for IPv4 and IPv6 geolocation, country redirects, traffic analytics and workflow automation. Each guide includes a practical example, source code and installation notes.

| Category | Platform guides |
| --- | --- |
| [WordPress](integrations/blog/) | [WordPress](integrations/blog/wordpress/) |
| [CMS extensions](integrations/cms/) | [Drupal](integrations/cms/drupal/) · [Joomla](integrations/cms/joomla/) · [Wix](integrations/cms/wix/) |
| [Analytics and logs](integrations/analytics/) | [AWStats](integrations/analytics/awstats/) · [Elasticsearch](integrations/analytics/elasticsearch/) · [Logstash](integrations/analytics/logstash/) · [Matomo](integrations/analytics/matomo/) |
| [Web frameworks](integrations/framework/) | [CakePHP](integrations/framework/cakephp/) · [CodeIgniter](integrations/framework/codeigniter/) · [FastAPI](integrations/framework/fastapi/) · [Flask](integrations/framework/flask/) · [Laravel](integrations/framework/laravel/) · [Ruby on Rails](integrations/framework/rails/) · [Yii](integrations/framework/yii/) |
| [E-commerce](integrations/e-commerce/) | [CubeCart](integrations/e-commerce/cubecart/) · [LiteCart](integrations/e-commerce/litecart/) · [Magento](integrations/e-commerce/magento/) · [OpenCart](integrations/e-commerce/opencart/) · [PrestaShop](integrations/e-commerce/prestashop/) · [Shopify](integrations/e-commerce/shopify/) · [WHMCS](integrations/e-commerce/whmcs/) · [Zen Cart](integrations/e-commerce/zen-cart/) |
| [Browsers, data and automation](integrations/others/) | [Chrome](integrations/others/chrome/) · [Firefox](integrations/others/firefox/) · [Microsoft Excel](integrations/others/excel/) · [Nmap](integrations/others/nmap/) · [Pipedream](integrations/others/pipedream/) · [Slack](integrations/others/slack/) · [Vinyl Cache](integrations/others/vinyl-cache/) · [Zapier](integrations/others/zapier/) |

For [n8n IP geolocation workflows](https://github.com/ipflyworld/n8n-nodes-ipfly), use the standalone node. To find an integration programmatically, read the [JSON catalog](integrations/catalog.json).

## IP to location in one request

Set `IPFLY_TOKEN` in your server environment. Keep it out of client bundles, version control, analytics and access logs. IPFly authenticates via the `token` query parameter, so redact request URLs in HTTP tracing too.

```bash
curl -fsS --max-time 10 --get 'https://ipfly.world/api' \
  --data-urlencode "token=$IPFLY_TOKEN" \
  --data-urlencode 'ip=8.8.8.8' \
  --data-urlencode 'fields=country_code2,country_name,currency.code'
```

Example response for a country picker and currency suggestion

```json
{
  "country_code2": "US",
  "country_name": "United States",
  "currency": { "code": "USD" }
}
```

- **Visitor lookup** — pass the public IP from your server's trusted connection information. Only use forwarded headers when a trusted proxy sets them.
- **Server lookup** — omit `ip` to locate the caller's outbound IP. A request from your backend usually returns your hosting provider's location.
- **IPv6 test** — try `2001:4860:4860::8888`. Test for the fields you consume. Anycast, VPNs and mobile networks can change the apparent location.

### CORS and API keys

The [IPFly endpoint](https://ipfly.world/documentation) at `https://ipfly.world/api` supports CORS. Its preflight response allows origin `*` and methods `GET`, `POST` and `OPTIONS`. You can check these headers without a token.

```bash
curl -sS -i -X OPTIONS 'https://ipfly.world/api' \
  -H 'Origin: https://example.com' \
  -H 'Access-Control-Request-Method: GET'
```

Lookups require an API key in the `token` query parameter. Keep the key on your server. A browser app can request the fields it needs from your backend, which calls IPFly on its behalf.

## Bulk IP lookup

For a nightly SaaS usage report, deduplicate addresses first. Send a JSON object containing `ips` and keep the filters in the URL. This request returns a list for importing into a table.

```bash
curl -fsS --max-time 30 \
  --url-query "token=$IPFLY_TOKEN" \
  'https://ipfly.world/api?bulk=true&format=array&fields=ip,country_code2&meta=true' \
  -H 'Content-Type: application/json' \
  --data '{"ips":["8.8.8.8","2001:4860:4860::8888","8.8.8.8"]}'
```

This example uses curl 7.87+ for `--url-query`. For a short list you can also use GET with `bulk=true&ips=8.8.8.8,1.1.1.1` alongside your token.

| Response key | How to use it |
| --- | --- |
| `requested` | Number of addresses after deduplication. The example requests two unique IPs. |
| `successful` | Count of successful lookups charged to your quota. One HTTP call can consume multiple lookups. |
| `matched` | Number of entries left in `results`. A filter can reduce this without reducing usage. |
| `results` | Defaults to a map keyed by IP. With `format=array` each row carries its own `ip`. Check for an individual `error` even after HTTP 200. |
| `plan` and `_meta` | Read the plan and, with `meta=true`, inspect the applied filters, groups and timestamp. |

IPFly checks the remaining allowance against the batch before processing it. Split larger jobs into chunks of at most 100 distinct IPs. Track the `X-RateLimit-Daily-Used` and `X-RateLimit-Monthly-Used` response headers. These counters report usage so far. Read `X-User-Plan` for the current plan.

<details>
<summary>Inspect an example bulk result after deduplication</summary>

The first IP appeared twice. This illustrative response shows the two distinct addresses and omits the optional metadata for brevity. Region and plan values may differ.

```json
{
  "plan": "free",
  "requested": 2,
  "successful": 2,
  "matched": 2,
  "results": [
    { "ip": "8.8.8.8", "country_code2": "US" },
    { "ip": "2001:4860:4860::8888", "country_code2": "US" }
  ]
}
```

</details>

### Filtering a report

To keep US results, add `match=country_code2:US`. Multiple comma-separated rules must all match. Keep each matching field in the selected output. For example, `fields=ip,country_code2,asn.type&match=country_code2:US,asn.type:hosting` needs ASN access. Run an unfiltered batch if you need to inspect every failure.

## Shape the JSON response

| Parameter | Example | Effect |
| --- | --- | --- |
| `fields` | `country_code2,time_zone.name` | Select keys, groups or nested paths. Nested objects retain their structure. |
| `exclude` | `hostname,zipcode` | Drop these keys. |
| `mask` | `latitude,longitude` | Keep the keys and replace their values with `null`. |
| `flat=true` | `fields=currency.code&flat=true` | Read the literal key `data["currency.code"]` instead of `data.currency.code`. |
| `compact=true` | `fields=city&compact=true` | Remove JSON formatting whitespace. |
| `meta=true` | `fields=city&meta=true` | Add request metadata at the response root. |
| `include=security` | `include=security&fields=security.is_vpn` | Request optional security data on an eligible plan. Selecting the field alone does not activate it. |

These options work for single and bulk lookups. Unknown fields can be ignored, and an entirely unmatched selection can return the original payload. Build an explicit allowlist before forwarding data to a browser. In bulk output the IP can also appear as a map key or row identifier.

[Response filtering](https://ipfly.world/documentation#response-filtering) · [Bulk filtering](https://ipfly.world/documentation#bulk-filtering) · [Response metadata](https://ipfly.world/documentation#response-meta)

## GeoIP decisions in a SaaS product

| Product task | Useful data | Fallback |
| --- | --- | --- |
| Schedule onboarding emails | `time_zone.name` | Start with the workspace time zone. Store the user's choice so daylight saving changes follow local rules. |
| Localize checkout | `country_code2` and `currency.code` | Suggest only supported currencies. Keep the customer's selection and confirm the billing country separately. |
| Measure adoption by market | `country_code2` and `city` | Group missing data under “Unknown”. Count events separately from distinct IPs. Many people can share a public IP. |
| Investigate sign-in changes | `asn.name`, `company.domain` and `security.is_proxy` | Compare with account history. A change of network alone cannot establish identity or intent. |

IP geolocation estimates where a network exits to the internet. Coordinates are approximate. ASN data describes a network operator, which may differ from the visitor's employer.

## Network and security signals

For a sign-in review, request only the network and risk fields you need. This example requires a plan with ASN, company and security data.

```bash
curl -fsS --max-time 10 --get 'https://ipfly.world/api' \
  --data-urlencode "token=$IPFLY_TOKEN" \
  --data-urlencode 'ip=8.8.8.8' \
  --data-urlencode 'include=security' \
  --data-urlencode 'fields=asn.asn,asn.name,company.domain,security.is_vpn,security.is_proxy,security.is_tor'
```

Keep three states for each flag. A value of `true` indicates a signal, `false` means the lookup did not flag it, and an absent or null value means unknown. Combine these signals with the user's account activity before deciding whether to ask for additional verification.

## Response fields

Read only the keys you use and allow for missing or null values. Geography is in the `geo` group. Network ownership (`asn` and `company`) depends on your plan. For security signals, use an eligible token and `include=security`. An absent VPN flag means unknown.

<details>
<summary><b>Company data</b></summary>

| Field | Meaning |
| --- | --- |
| `company.name` | Organization associated with the address |
| `company.domain` | Organization domain, where available |
| `company.type` | Organization category |

</details>

<details open>
<summary><b>Country and address fields</b></summary>

| Field | Type | Description |
|---|---|---|
| `ip` | string | The queried IP address |
| `hostname` | string | Reverse DNS hostname of the IP |
| `country_code2` | string | ISO 3166-1 alpha-2 country code |
| `country_code3` | string | ISO 3166-1 alpha-3 country code |
| `country_name` | string | Common name of the country |
| `country_capital` | string | Capital city of the country |
| `country_emoji` | string | Country flag emoji |
| `calling_code` | string | International dialing code |
| `country_tld` | string | Country code top-level domain (e.g. `.ua`) |
| `languages` | string | Official languages of the country |
| `is_eu` | boolean | Whether the country is an EU member |

</details>

<details>
<summary><b>📍 Location fields</b></summary>

| Field | Type | Status | Description |
|---|---|:---:|---|
| `state_prov` | string | Optional | State / province / region name |
| `state_code` | string | Optional | State/province code |
| `district` | string | Optional | District or sub-region |
| `city` | string | Optional | City name |
| `zipcode` | string | Optional | ZIP / postal code |
| `latitude` | string | Optional | Latitude coordinate |
| `longitude` | string | Optional | Longitude coordinate |

</details>

<details>
<summary><b>🏢 <code>asn</code> object</b></summary>

| Field | Type | Description |
|---|---|---|
| `asn.asn` | string | AS number (e.g. `AS15169`) |
| `asn.name` | string | Organization name |
| `asn.domain` | string | Organization's domain |
| `asn.route` | string | IP route/prefix (CIDR notation) |
| `asn.type` | string | Network type: `isp`, `hosting`, `business`, `education` |

</details>

<details>
<summary><b>🕒 <code>time_zone</code> object</b></summary>

| Field | Type | Description |
|---|---|---|
| `time_zone.name` | string | IANA timezone name (e.g. `Europe/Paris`) |
| `time_zone.offset` | number | UTC offset in hours (without DST) |
| `time_zone.offset_with_dst` | number | UTC offset including DST |
| `time_zone.current_time` | string | Current local time string |
| `time_zone.current_time_unix` | number | Current time as Unix timestamp |
| `time_zone.current_tz_abbreviation` | string | Timezone abbreviation (e.g. `EEST`) |
| `time_zone.is_dst` | boolean | Whether DST is currently active |

</details>

<details>
<summary><b>🛡️ <code>security</code> object</b> — threat intelligence & anonymization detection</summary>

| Field | Type | Description |
|---|---|---|
| `security.is_tor` | boolean | IP is a Tor exit node |
| `security.is_vpn` | boolean | IP is used for a VPN |
| `security.is_icloud_relay` | boolean | IP is an iCloud (Apple) proxy |
| `security.is_proxy` | boolean | IP is a known proxy |
| `security.is_datacenter` | boolean | IP belongs to a datacenter allocation |
| `security.is_anonymous` | boolean | IP is used for anonymization |
| `security.is_known_attacker` | boolean | Reported attack activity |
| `security.is_known_abuser` | boolean | Reported abuse activity |
| `security.is_threat` | boolean | IP belongs to a high-risk threat |
| `security.is_bogon` | boolean | IP belongs to a bogon CIDR range |
| `security.blocklists` | array | Reported blocklist entries |
| `security.scores` | object | Available reputation metrics include `vpn_score`, `proxy_score`, `threat_score`, `trust_score` |

</details>

<details>
<summary><b>💱 <code>currency</code> object</b></summary>

| Field | Type | Description |
|---|---|---|
| `currency.code` | string | ISO 4217 currency code (e.g. `EUR`) |
| `currency.name` | string | Currency name (e.g. `Euro`) |
| `currency.symbol` | string | Currency symbol (e.g. `€`) |

</details>

---

## Handling errors and quotas

| Status | Next step |
| --- | --- |
| `400` | Validate the address, JSON structure and number of unique IPs before retrying. |
| `402` | Check the account's billing status. |
| `403` | Check the API key, access restrictions and whether the operation is enabled. |
| `429` | Pause the job. Inspect usage and remaining quota before resuming. |
| `500` or `503` | Use bounded retries with backoff and jitter. A lost response may have already consumed quota. |

A successful HTTP status on a bulk job describes the request as a whole. Check the rows before writing to your database. Keep the original records for a retry and retry only transient failures.

## Choosing a lookup method

| Input | SDK | HTTP |
| --- | --- | --- |
| One visitor at signup | Call the client with the visitor IP | `GET /api` with `ip` |
| A few repeated IPs in a worker | Use the SDK cache and batch helper | One GET per cache miss, plus any retries |
| A report with many distinct IPs | Use a runnable REST sample below | One POST per group of up to 100 IPs |

[Node.js bulk](https://github.com/ipflyworld/geolocation-javascript/blob/main/examples/bulk.cjs) · [Python bulk](https://github.com/ipflyworld/geolocation-python/blob/main/examples/bulk.py) · [PHP bulk](https://github.com/ipflyworld/geolocation-php/blob/main/examples/bulk.php) · [Ruby bulk](https://github.com/ipflyworld/geolocation-ruby/blob/main/examples/bulk.rb) · [.NET bulk](https://github.com/ipflyworld/geolocation-dotnet/blob/main/examples/bulk/Program.cs)

## Additional HTTP examples

Use the [five SDK guides](#choose-your-integration) for language-specific setup, error handling and runnable examples. The snippets below use standard HTTP clients.

<details>
<summary><b>Java</b> 11+</summary>

```java
import java.net.URI;
import java.net.http.*;
import java.time.Duration;

class Lookup {
    public static void main(String[] args) throws Exception {
        var client = HttpClient.newBuilder()
            .connectTimeout(Duration.ofSeconds(5))
            .build();

        var token = java.net.URLEncoder.encode(System.getenv("IPFLY_TOKEN"), java.nio.charset.StandardCharsets.UTF_8);
        var request = HttpRequest.newBuilder()
            .uri(URI.create("https://ipfly.world/api?token=" + token + "&ip=8.8.8.8"))
            .timeout(Duration.ofSeconds(5))
            .build();

        var response = client.send(request, HttpResponse.BodyHandlers.ofString());
        if (response.statusCode() != 200) {
            throw new RuntimeException("IPFly error: " + response.statusCode());
        }
        System.out.println(response.body());
    }
}
```

</details>

<details>
<summary><b>Go</b></summary>

```go
package main

import (
    "encoding/json"
    "fmt"
    "net/http"
    "net/url"
    "os"
    "time"
)

func main() {
    q := url.Values{}
    q.Set("token", os.Getenv("IPFLY_TOKEN"))
    q.Set("ip", "8.8.8.8")

    client := &http.Client{Timeout: 5 * time.Second}
    resp, err := client.Get("https://ipfly.world/api?" + q.Encode())
    if err != nil {
        panic("IPFly request failed")
    }
    defer resp.Body.Close()

    var data map[string]interface{}
    if resp.StatusCode != 200 || json.NewDecoder(resp.Body).Decode(&data) != nil {
        panic("IPFly lookup failed")
    }
    fmt.Println(data["country_name"])
}
```

</details>

---

## Developer resources

[Full API reference](https://ipfly.world/documentation) · [Account and key management](https://ipfly.world/billing/panel) · [Support](https://ipfly.world/contact/)

For tools that consume plain text, use the [documentation index](https://ipfly.world/llms.txt) or the [expanded reference](https://ipfly.world/llms-full.txt).
