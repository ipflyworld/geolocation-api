"""IPFly Geolocation 1.0.0 for FastAPI. Server-side use only."""
from http.client import HTTPException
import ipaddress
import json
import os
from urllib.parse import urlencode
from urllib.request import HTTPRedirectHandler, build_opener

_MODE = "geo"
_FIELDS = {
    "geo": "country_code2,country_name,state_prov,state_code,city,zipcode,latitude,longitude,time_zone.name,currency.code,asn.asn,asn.name,asn.domain,asn.type,company.name,company.domain,company.type".split(","),
    "security": "security.is_vpn,security.is_proxy,security.is_tor,security.is_datacenter,security.is_anonymous,security.is_icloud_relay,security.is_known_abuser,security.is_known_attacker,security.is_threat,security.is_bogon".split(","),
}


class _NoRedirect(HTTPRedirectHandler):
    def redirect_request(self, *args):
        return None


def _fetch(query):
    url = "https://ipfly.world/api?" + urlencode(query)
    with build_opener(_NoRedirect).open(url, timeout=3) as response:
        if response.status == 200:
            return json.loads(response.read(65536))
    return None


def _lookup(raw, modes):
    results = {mode: {} for mode in modes}
    token = os.getenv("IPFLY_TOKEN", "").strip()
    if not token or not isinstance(raw, str) or "%" in raw:
        return results
    try:
        ip = ipaddress.ip_address(raw)
        ip = getattr(ip, "ipv4_mapped", None) or ip
        if not ip.is_global or ip.is_multicast or ip.is_reserved:
            return results
        query = {"ip": str(ip), "token": token,
                 "fields": ",".join(field for mode in modes for field in _FIELDS[mode])}
        if "security" in modes:
            query["include"] = "security"
        data = _fetch(query)
    except (OSError, ValueError, TypeError, RecursionError, HTTPException):
        return results
    if not isinstance(data, dict) or "error" in data:
        return results
    for mode in modes:
        for field in _FIELDS[mode]:
            path = field.split(".")
            value = data
            for key in path:
                value = value.get(key) if isinstance(value, dict) else None
            if mode == "security":
                if isinstance(value, bool):
                    results[mode][key] = value
            elif isinstance(value, (str, int, float)) and value != "":
                node = results[mode] if len(path) == 1 else results[mode].setdefault(path[0], {})
                node[key] = value
    return results


def lookup(ip):
    """Synchronous explicit lookup. Missing values stay absent."""
    return _lookup(ip, [_MODE])[_MODE]


def _paths(paths):
    if isinstance(paths, str):
        paths = (paths,)
    paths = tuple(paths)
    if not paths or not all(isinstance(p, str) and p.startswith("/") for p in paths):
        raise ValueError("Provide one or more URL paths beginning with /")
    return paths


def _matching(config, path):
    return [mode for mode, prefixes in config.items()
            if any(path == p or path.startswith(p.rstrip("/") + "/") for p in prefixes)]


def install(app, *, paths):
    """Register once during app setup. Paths include their subpaths."""
    from asyncio import to_thread

    prefixes = _paths(paths)
    if hasattr(app.state, "ipfly_v1"):
        app.state.ipfly_v1[_MODE] = prefixes
        return
    config = {_MODE: prefixes}
    app.state.ipfly_v1 = config

    @app.middleware("http")
    async def ipfly_context(request, call_next):
        modes = _matching(config, request.url.path)
        for mode in config:
            setattr(request.state, "ipfly_" + mode, {})
        if modes and request.client:
            results = await to_thread(_lookup, request.client.host, modes)
            for mode, data in results.items():
                setattr(request.state, "ipfly_" + mode, data)
        return await call_next(request)


def lookup_host(hostname):
    """Resolve an application-controlled hostname through the local DNS resolver."""
    import socket
    import re
    if not isinstance(hostname, str) or len(hostname) > 253 or "." not in hostname:
        return {}
    if not all(re.fullmatch(r"[A-Za-z0-9](?:[a-zA-Z0-9-]{0,61}[A-Za-z0-9])?", label)
               for label in hostname.split(".")):
        return {}
    try:
        for *_, address in socket.getaddrinfo(hostname, None, type=socket.SOCK_STREAM):
            ip = ipaddress.ip_address(address[0])
            if ip.is_global and not ip.is_multicast and not ip.is_reserved:
                return lookup(str(ip))
    except (OSError, ValueError):
        pass
    return {}
