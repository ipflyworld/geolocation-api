"""IPFly 1.0.0. Build a bounded local snapshot from a host list or access log."""
import argparse
import ipaddress
import json
import os
import sys
import tempfile
import time
from collections import Counter
from pathlib import Path
from urllib.parse import urlencode
from urllib.request import build_opener, HTTPRedirectHandler
from urllib.error import HTTPError

MODE = "security"
GEO = "country_code2 country_name state_prov city zipcode latitude longitude time_zone.name".split()
NETWORK = "asn.asn asn.name asn.domain asn.type company.name company.domain company.type".split()
SIGNALS = "is_proxy is_vpn is_tor is_datacenter is_anonymous is_icloud_relay is_known_attacker is_known_abuser is_threat".split()
FIELDS = GEO + ([] if MODE == "geo" else NETWORK)
if MODE == "security":
    FIELDS += ["security." + key for key in SIGNALS]

class NoRedirect(HTTPRedirectHandler):
    def redirect_request(self, *args):
        return None

def address(raw):
    try:
        if '%' in raw:
            return None
        ip = ipaddress.ip_address(raw)
        ip = getattr(ip, 'ipv4_mapped', None) or ip
        if ip.is_global and not ip.is_multicast and not ip.is_reserved:
            return str(ip)
    except ValueError:
        pass
    return None

def lookup(ip, key):
    query = dict(ip=ip, token=key, fields=','.join(FIELDS))
    if MODE == "security":
        query["include"] = "security"
    url = "https://ipfly.world/api?" + urlencode(query)
    with build_opener(NoRedirect).open(url, timeout=5) as response:
        if response.status != 200:
            raise ValueError()
        return json.loads(response.read(65536))

def select(data):
    if not isinstance(data, dict) or 'error' in data:
        raise ValueError()
    result = {}
    for field in FIELDS:
        value = data
        for part in field.split('.'):
            value = value.get(part) if isinstance(value, dict) else None
        if field.startswith('security.'):
            if isinstance(value, bool):
                result.setdefault('security', {})[part] = value
        elif isinstance(value, (str, int, float)) and not isinstance(value, bool) and str(value).strip():
            if '.' in field:
                result.setdefault(field.split('.')[0], {})[part] = str(value)
            else:
                result[field] = str(value)
    if not result:
        raise ValueError()
    if MODE == 'elastic' and 'latitude' in result and 'longitude' in result:
        try:
            lat, lon = float(result['latitude']), float(result['longitude'])
            if -90 <= lat <= 90 and -180 <= lon <= 180:
                result['location'] = {'lat':lat, 'lon':lon}
        except ValueError:
            pass
    return result

def build(source, limit, key):
    counts = Counter()
    skipped = 0
    with open(source, encoding='utf-8', errors='replace') as lines:
        for line in lines:
            parts = line.split(None, 1)
            ip = address(parts[0]) if parts else None
            if not ip or (ip not in counts and len(counts) >= limit):
                skipped += 1
                continue
            counts[ip] += 1
    if not counts:
        raise ValueError('No addresses')
    records = {}
    for ip in counts:
        if records:
            time.sleep(0.25)
        records[ip] = select(lookup(ip, key))
    print(f'{len(records)} lookups, {skipped} invalid, non-public or over-limit lines skipped.',file=sys.stderr)
    return records, counts

def write_snapshot(path, records, counts):
    with tempfile.NamedTemporaryFile(mode='w', encoding='utf-8', newline='\n', dir=path.parent, delete=False) as temp:
        name = temp.name
        try:
            if MODE == 'elastic':
                for ip, data in records.items():
                    print(json.dumps({'index':{'_id':ip}}),file=temp)
                    print(json.dumps({'address':ip,'details':data}),file=temp)
            else:
                print(json.dumps(records),file=temp)
        except Exception:
            temp.close()
            os.unlink(name)
            raise
    try:
        os.replace(name,path)
    finally:
        Path(name).unlink(missing_ok=True)
    if MODE != 'elastic':
        totals = Counter()
        for ip, item in records.items():
            flags = item.get('security',{})
            label = item.get('country_code2','unknown')
            if MODE == 'security':
                label += ' / ' + (', '.join(k for k,v in flags.items() if v) or ('none reported' if flags else 'unknown'))
            totals[label] += counts[ip]
        print(json.dumps({'matched_log_lines':dict(totals)},ensure_ascii=True,indent=2))

def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('source',type=Path)
    parser.add_argument('destination',type=Path)
    parser.add_argument('--limit',type=int,default=25,help='Maximum unique public addresses, 1 to 500')
    args = parser.parse_args()
    key = os.getenv('IPFLY_TOKEN','').strip()
    if not key or not 1 <= args.limit <= 500 or args.source.resolve()==args.destination.resolve():
        parser.error('Set IPFLY_TOKEN, choose distinct files and use a limit of 1 to 500.')
    try:
        records,counts = build(args.source,args.limit,key)
        write_snapshot(args.destination,records,counts)
    except HTTPError as exc:
        sys.exit(f'IPFly HTTP {exc.code}. Check authorization and quota. No new output written.')
    except Exception:
        sys.exit('Snapshot failed. Check the input, output permissions, API access and network.')
if __name__ == '__main__':
    main()
