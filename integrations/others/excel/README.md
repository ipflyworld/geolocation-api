# How to look up IP addresses and convert IPv4 numbers in Excel

[All integrations](../../) · [Browsers, data and automation](../) · [Read on IPFly](https://ipfly.world/billing/blog-post?slug=excel-ip-geolocation-and-ipv4-conversion)

Turn public IP addresses into a new Excel location sheet, convert decimal IPv4 values locally and estimate how many lookups a selection will use.

| Integration | Code | Download | IPFly |
| --- | --- | --- | --- |
| IP Geolocation | [Source](excel-geo/) | [ZIP](../../downloads/ipfly-excel-geo-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/others#excel-geo) |
| IPv4 Converter | [Source](excel-convert/) | [ZIP](../../downloads/ipfly-excel-convert-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/others#excel-convert) |

A spreadsheet arrives with a column called client_ip. Some rows look like `8.8.8.8` and others look like `3221225985`. Sending the mixed column straight to a lookup tool will leave you wondering which rows failed and why.

IPFly provides two Excel task panes. IPv4 Converter changes how an address is represented. IP Geolocation looks up public addresses and creates a separate worksheet with available location and network data.

## Load the add-in you need

Extract each ZIP into its own directory. Both contain a file named `manifest.xml`. In an Excel environment that supports ExcelApi 1.9 and add-in sideloading, upload the appropriate manifest through the add-in manager. If your organization manages add-ins centrally, use its deployment process.

The panes load hosted files from IPFly and Microsoft’s Office.js runtime. They need internet access to open. The conversion itself runs locally without a key.

## Normalize a mixed list

Select one column of up to 1,000 rows without a header. Try the converter with these pairs in a test workbook.

~~~
192.0.2.1         3221225985
0.0.0.0           0
255.255.255.255   4294967295
~~~

The converter works in both directions. A dotted address becomes a number and a number becomes a dotted address. For a mixed source, take the dotted value from the appropriate column on each row. Preserve the original row identifier before sorting. These examples check arithmetic only and are unsuitable for a public location lookup.

## Estimate the request count

Open the geolocation pane and enter a dedicated [IPFly key](https://ipfly.world/billing/). Select up to 25 rows of public IPv4 or IPv6 addresses. A selection containing the same public address three times and one other address needs two lookups in that run. Starting a new run creates a fresh lookup cache.

The result sheet keeps the input and status next to the returned fields. Check the status before grouping rows by country or ASN. Private addresses are skipped, and blank provider fields may simply be unavailable on your plan. Close the task pane when finished.

---

[Developer documentation](https://ipfly.world/documentation) · [Verify downloads](../../downloads/SHA256SUMS) · [Article JSON](../../articles/excel-ip-geolocation-and-ipv4-conversion.json)
