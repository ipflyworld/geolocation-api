# Match a saved Nmap inventory with IPFly JSON offline

[All integrations](../../) · [Browsers, data and automation](../) · [Read on IPFly](https://ipfly.world/billing/blog-post?slug=nmap-xml-inventory-ipfly-json-offline)

Join an existing Nmap XML file with saved IPFly JSON using Python. Distinguish an unmatched address from a missing VPN flag or a reported false value.

| Integration | Code | Download | IPFly |
| --- | --- | --- | --- |
| Inventory Locations | [Source](nmap-geo/) | [ZIP](../../downloads/ipfly-nmap-geo-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/others#nmap-geo) |
| Inventory Security | [Source](nmap-security/) | [ZIP](../../downloads/ipfly-nmap-security-1.0.0.zip?raw=true) | [Setup](https://ipfly.world/extensions/others#nmap-security) |

You have an approved inventory of your organization’s assets and an IPFly export from an earlier review. A spreadsheet comparison shows gaps. Some addresses never appeared in the export. Others were present but had no security data. Those cases deserve different labels.

The two IPFly report packages read saved files locally. They only use address entries from the inventory. They do not run Nmap, contact assets or make IPFly requests.

## Start with the fictional records

Extract Inventory Locations and Inventory Security into separate directories. Each contains a Python script called `report.py`, a sample `inventory.xml` and a sample `results.json`. Use Python 3.10+ and run each example from the corresponding directory. Choose fresh output filenames because shell redirection replaces an existing file.

~~~sh
python report.py inventory.xml results.json > locations.json
~~~

From the security package’s directory, run the second report.

~~~sh
python report.py inventory.xml results.json > signals.json
~~~

## Read the match and the value separately

The supplied inventory has three addresses. Only two have matching JSON records. Find `192.0.2.1` in the security output. Its example includes `is_proxy` set to `false` and lacks `is_tor`. The absence of the Tor field cannot be counted as a negative result.

For `192.0.2.2`, the sample has no corresponding lookup at all. The report records `matched` as `false`. A record with `matched` set to `true` and an empty data group tells you that the address exists but the selected fields are unavailable.

## Repeat with your own approved inventory

Use UTF-8 files up to 8 MiB each. Keep the nested structure of the IPFly export and use one successful result per address. The report accepts a single object, an array or a results collection. Remove duplicate lookup records first.

Compare the dates of the two exports before interpreting a mismatch. An address can change owners between snapshots. Store both inputs and the report with the same access restrictions as the original inventory.

---

[Developer documentation](https://ipfly.world/documentation) · [Verify downloads](../../downloads/SHA256SUMS) · [Article JSON](../../articles/nmap-xml-inventory-ipfly-json-offline.json)
