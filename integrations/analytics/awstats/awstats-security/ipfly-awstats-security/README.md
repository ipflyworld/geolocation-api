# IPFly Host Signals for AWStats · 1.0.0

See proxy, VPN, Tor and threat indicators beside each host’s location. Group matching log lines by country and reported signals.

## Install

Copy ipflysignals.pm into the AWStats plugins folder. Build a private snapshot using a key with security access.

Set IPFLY_TOKEN privately in the environment of the process performing the lookups.
Keep it out of files served by the web server, shell history and diagnostic logs.

~~~sh
python3 prepare.py access.log /var/lib/ipfly/signals.json --limit 25
~~~

Set DNSLookup=0 and add LoadPlugin="ipflysignals /var/lib/ipfly/signals.json" to the site configuration. The Hosts report reads the snapshot locally.

## Data and limits

The integration sends the selected public IP address to https://ipfly.world/api via HTTPS GET.
The key is a query parameter. Redact outbound URLs from logs.
Review your data permissions before processing visitor addresses.
Every uncached lookup can consume plan quota. Network, company and security
fields depend on the plan. Treat missing values as unknown. IP location is approximate.
Never treat a single network signal as proof of abuse.

https://ipfly.world/documentation
https://ipfly.world/pricing
https://ipfly.world/privacy
https://ipfly.world/extensions/analytics#awstats-security


## Refresh

Python 3.13+, standard library only. Use an IP per line or a whitespace-separated
log starting with the client IP. Verify proxy handling first. The first 25 distinct
public addresses are selected by default. --limit accepts 1 to 500. This is a sample,
not a full traffic count. Each run makes one lookup per selected IP and waits 250 ms
between requests. A failed request aborts the build and leaves existing output alone.
Use a dedicated output path. A successful run replaces that file. Keep both input and
output outside the web root with restricted access. They contain IP addresses.

## AWStats configuration

Use AWStats with the ShowInfoHost hook and Perl JSON::PP and Socket.
Create the private output directory first. Run prepare.py as the report user or
grant the report process read access after each refresh. Reload the Hosts page
or regenerate the static report. No changes to the AWStats history are needed.
Only literal IPs in the Hosts table can match. Unmatched entries show Unknown.
prepare.py prints a JSON summary of matched input lines, including repeat hits,
to stdout. These are log lines, not unique visitors or AWStats sessions.
https://awstats.sourceforge.io/docs/awstats_dev_plugins_hooks.html
