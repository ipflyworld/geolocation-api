# IPFly World Subdivisions for LiteCart · 1.0.0

Browse 5,046 subdivision records across 200 countries and territories. Add missing zones by country code without replacing existing names or codes.

2.7 · Data kit
https://ipfly.world/extensions/e-commerce#litecart-zones

## Setup

Extract the files outside the web root. Configure the importer for your database and select a country to preview.

~~~
php import.php --country=CA
~~~

Check the CSV for relevant subdivision types and back up the database. Add --apply to insert the selected entries. No IPFly key required.


## Database preparation

Requires PHP 8.2+ CLI with PDO MySQL and LiteCart 2.7 tables. No API calls.
Keep the kit outside the document root. Set environment variables in a private shell.

- LITECART_DSN e.g. mysql:host=localhost;dbname=shop;charset=utf8mb4
- LITECART_PREFIX defaults to lc_
- LITECART_USER and LITECART_PASSWORD for a restricted database account

Preview first using SELECT access. The default command makes no changes.
Optional --country=CA limits either tool to a single country.
Compare the CSV with your delivery requirements. Test a copy of the store.
Back up the database before applying. Allow INSERT on the target tables only when
ready. Run a single instance with no other zone editors active. MyISAM can retain
partial inserts after an error. Run the preview again to check what remains.
Restore your backup to undo changes. The importer never deletes or updates rows.

The importer uses the ISO suffix as the code and skips existing names or codes
within the same country. Countries without subdivision records are omitted.
The source contains multiple levels of administration. LiteCart presents a flat list.
Filter the editable UTF-8 CSV by type first if you only ship by state or province.
Some stores use different zone codes. Check checkout and shipping rules before release.
