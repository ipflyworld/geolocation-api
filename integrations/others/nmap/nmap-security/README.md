# IPFly Inventory Security for Nmap

Offline XML report · 1.0.0

Compare a saved inventory with previously exported VPN, proxy, Tor and hosting indicators. Missing security data stays distinct from a negative result.

## Setup

Run the local report with Python 3.10+ and your saved IPFly security JSON.

    python report.py inventory.xml results.json > signals.json

Review unknown results separately. The script never initiates scans.

Run the command above from the extracted directory with Python 3.10 or later. Use a new output filename each time because shell redirection overwrites files. The included addresses and results are fictional. Replace the samples with your own authorized data. Use UTF-8, at most 8 MiB per file. Supply one IPFly JSON record, an array of records or a results array or mapping keyed by IP. Keep nested objects, include ip and remove duplicate records. Request include=security and fields=ip,security when preparing the original export. Missing signals mean unknown.

Use an existing [Nmap XML inventory](https://nmap.org/book/man-output.html) for assets you administer. The standalone report contains one row per unique host address, matched status and the available fields. A null data group means no fields available. Keep inputs and reports private. No Nmap installation or network access is needed.

## Data and limits

No API key is needed to run this tool. IP location is approximate. Security signals may be incomplete.

[IPFly API documentation](https://ipfly.world/documentation) · [Privacy](https://ipfly.world/privacy)
