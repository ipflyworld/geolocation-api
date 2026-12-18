# IPFly Continent Geo Zones for LiteCart · 1.0.0

Group 249 countries and territories into seven continent geo zones. Preview the matches against your store before adding new memberships.

2.7 · Data kit
https://ipfly.world/extensions/e-commerce#litecart-continents

## Setup

Extract the CSV and CLI importer outside the web root. Set the database connection variables in README.md.

~~~
php import.php
~~~

Review the preview and back up your database. Run again with --apply to insert missing groups and links. No IPFly key required.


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

Seven groups use codes IPFLY-AF through IPFLY-SA. Existing groups with those
codes are reused. Whole-country links use empty zone_code and city values.
Only countries present in the store can be linked. No shipping or tax setting is changed.
