"""IPFly offline integration. See README.md for input formats."""
import ipaddress
import json
import re
import sys
from pathlib import Path
import xml.etree.ElementTree as ET

MODE = "security"
REPORT = False
FLAGS = {'is_proxy':'Proxy','is_vpn':'VPN','is_tor':'Tor','is_datacenter':'Datacenter'}


def load_text(name):
    with Path(name).open('rb') as f:
        data = f.read(8_388_609)
    if len(data) > 8_388_608:
        raise ValueError('Input exceeds 8 MiB')
    return data.decode('utf-8-sig')


def address(value):
    if not isinstance(value, str) or '%' in value:
        raise ValueError('Expected an IP address')
    return str(ipaddress.ip_address(value))


def read_data(name):
    data = json.loads(load_text(name))
    if isinstance(data, dict):
        data = data.get('results', data)
    if isinstance(data, dict) and 'ip' in data:
        data = [data]
    if isinstance(data, dict):
        data = [dict(v, ip=k) for k, v in data.items() if isinstance(v, dict)]
    if not isinstance(data, list) or not data:
        raise ValueError('Expected saved JSON results')
    rows = {}
    for row in data:
        if not isinstance(row, dict) or row.get('error'):
            raise ValueError('Expected successful lookup results')
        ip = address(row.get('ip'))
        if ip in rows:
            raise ValueError('Duplicate IP in results')
        if MODE == 'security':
            signals = row.get('security') or {}
            rows[ip] = {k: signals[k] for k in FLAGS if isinstance(signals, dict) and isinstance(signals.get(k), bool)}
        else:
            keys = ['country_code2', 'country_name', 'state_prov', 'city']
            fields = {k: row[k] for k in keys if isinstance(row.get(k), str) and row[k]}
            if isinstance(row.get('asn'), dict):
                for k in ['asn', 'name']:
                    if isinstance(row['asn'].get(k), (int, str)):
                        fields['asn_'+k] = row['asn'][k]
            rows[ip] = fields
    return rows


def inventory(name, rows):
    xml = load_text(name)
    if re.search(r'<!ENTITY|<!DOCTYPE\s+[^>]*\[', xml, re.I):
        raise ValueError('XML entities and internal subsets are not supported')
    tree = ET.fromstring(xml)
    if tree.tag != 'nmaprun':
        raise ValueError('Expected Nmap XML')
    found = {}
    for node in tree.findall('./host/address'):
        if node.get('addrtype') not in ('ipv4', 'ipv6'):
            continue
        ip = address(node.get('addr'))
        found[ip] = {'ip':ip, 'matched':ip in rows, MODE:rows.get(ip) or None}
    return json.dumps(list(found.values()), indent=2, ensure_ascii=True)


def vcl(rows):
    if len(rows) > 500:
        raise ValueError('Limit exceeded (500 addresses)')
    prefix = 'ipfly_' + MODE
    headers = ['Country', 'Region'] if MODE == 'geo' else list(FLAGS.values())
    acl = []
    body = ['sub '+prefix+' {'] + ['  unset req.http.X-IPFly-'+h+';' for h in headers]
    for i, (ip, row) in enumerate(rows.items()):
        if MODE == 'security':
            values = {FLAGS[k]: str(v).lower() for k,v in row.items()}
        else:
            values = {}
            if re.fullmatch('[A-Z]{2}', row.get('country_code2','')):
                values['Country'] = row['country_code2']
            if re.fullmatch('[A-Za-z0-9 ._-]{1,64}', row.get('state_prov','')):
                values['Region'] = row['state_prov']
        if not values:
            continue
        rule = prefix + '_' + str(i)
        acl.append('acl '+rule+' { "'+ip+'"; }')
        body.append('  if (client.ip ~ '+rule+') {')
        for k,v in values.items():
            body.append('    set req.http.X-IPFly-'+k+' = "'+v+'";')
        body.append('  }')
    if not acl:
        raise ValueError('No usable '+MODE+' fields found')
    return '\n'.join(acl+body+['}'])


if __name__ == '__main__':
    if len(sys.argv) != (3 if REPORT else 2):
        sys.exit('Usage: '+sys.argv[0]+(' inventory.xml' if REPORT else '')+' results.json')
    try:
        rows = read_data(sys.argv[-1])
        print(inventory(sys.argv[1], rows) if REPORT else vcl(rows))
    except (OSError, ValueError, ET.ParseError, RecursionError) as err:
        sys.exit(str(err))
