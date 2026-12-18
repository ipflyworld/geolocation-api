# IPFly Inventory Locations for Nmap

Offline XML report · 1.0.0

Join an existing Nmap XML inventory with saved IPFly results. Review country, region, city and ASN for each address, including a list of unmatched records.

## Setup

Use Python 3.10+ to match your own inventory with a saved IPFly JSON export.

    python report.py inventory.xml results.json > locations.json

The report reads host addresses only. It makes no network requests.

Run the command above from the extracted directory with Python 3.10 or later. Use a new output filename each time because shell redirection overwrites files. The included addresses and results are fictional. Replace the samples with your own authorized data. Use UTF-8, at most 8 MiB per file. Supply one IPFly JSON record, an array of records or a results array or mapping keyed by IP. Keep nested objects, include ip and remove duplicate records. Keep country_code2, state_prov, city and asn in the export.

Use an existing [Nmap XML inventory](https://nmap.org/book/man-output.html) for assets you administer. The standalone report contains one row per unique host address, matched status and the available fields. A null data group means no fields available. Keep inputs and reports private. No Nmap installation or network access is needed.

## Data and limits

No API key is needed to run this tool. IP location is approximate. Security signals may be incomplete.

[IPFly API documentation](https://ipfly.world/documentation) · [Privacy](https://ipfly.world/privacy)
