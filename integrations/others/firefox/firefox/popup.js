'use strict';
const firefox = typeof browser !== 'undefined';
const $ = id => document.getElementById(id);
function siteHost(url) {
  const site = new URL(url);
  const host = site.hostname.replace(/^\[|\]$/g,'').replace(/\.$/,'');
  if (!['http:','https:'].includes(site.protocol)) return '';
  if (publicIP(host)) return host;
  if (ipaddr.isValid(host) || !host.includes('.') || /(?:^|\.)(local|internal|localhost|test|invalid|example|home|lan|corp|onion|arpa|localdomain)$/i.test(host)) return '';
  return host;
}
async function resolveIP(host) {
  if (publicIP(host)) return host;
  if (firefox) return (await browser.dns.resolve(host)).addresses.find(publicIP);
  for (const type of ['A','AAAA']) {
    const res = await fetch('https://dns.google/resolve?name='+encodeURIComponent(host)+'&type='+type, {
      credentials:'omit',redirect:'error',referrerPolicy:'no-referrer',signal:AbortSignal.timeout(4000)
    });
    if (!res.ok) throw Error();
    const addr = (await res.json()).Answer?.find(a => [1,28].includes(a.type) && publicIP(a.data));
    if (addr) return addr.data;
  }
}
async function init() {
  let host;
  try {
    const [tab] = await (firefox ? browser : chrome).tabs.query({active:true,currentWindow:true});
    host = siteHost(tab.url);
  } catch {}
  $('site').textContent = host || 'Open a public website first';
  if (!host) return;
  $('go').disabled = false;
  $('go').onclick = async () => {
    const token = $('key').value.trim();
    $('fields').replaceChildren();
    if (!token) { $('msg').textContent = 'Enter your key'; return; }
    $('go').disabled = true;
    $('msg').textContent = 'Looking up address…';
    try {
      const ip = await resolveIP(host).catch(() => null);
      if (!ip) throw Error('No public address found');
      const data = await lookup(ip,token);
      $('msg').textContent = 'One resolved address · location is approximate';
      for (const [k,label] of Object.entries({ip:'IP',country_name:'Country',state_prov:'Region',city:'City',time_zone_name:'Time zone',asn_asn:'ASN',asn_name:'Network',company_name:'Company'})) {
        const dt = document.createElement('dt'), dd = document.createElement('dd');
        dt.textContent = label;
        dd.textContent = data[k] || '—';
        $('fields').append(dt,dd);
      }
    } catch (err) { $('msg').textContent = err.message; }
    finally { $('go').disabled = false; }
  };
}
init();
