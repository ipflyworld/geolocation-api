import ipaddr from 'ipaddr.js';
'use strict';
function publicIP(value) {
  const s = String(value).trim();
  if (!/^[0-9a-f:.]{2,45}$/i.test(s) || (!s.includes(':') && !ipaddr.IPv4.isValidFourPartDecimal(s))) return '';
  try {
    const addr = ipaddr.process(s);
    return addr.range() === 'unicast' ? addr.toString() : '';
  } catch { return ''; }
}
const fields = ['ip','country_code2','country_name','state_prov','city','zipcode','latitude','longitude','calling_code','time_zone.name','currency.code','asn.asn','asn.name','asn.type','asn.domain','company.name','company.domain'];
async function lookup(ip, token, security = false) {
  if (!publicIP(ip) || !token?.trim()) throw Error('Enter a public IP and an API key');
  const params = new URLSearchParams({ip, token:token.trim(), fields:security ? 'ip,security' : fields.join(',')});
  if (security) params.set('include','security');
  const ctrl = new AbortController();
  const timer = setTimeout(() => ctrl.abort(), 6000);
  let data, status;
  try {
    const res = await fetch('https://ipfly.world/api?' + params, {
      signal:ctrl.signal, cache:'no-store', credentials:'omit', referrerPolicy:'no-referrer', redirect:'error'
    });
    status = res.status;
    if (res.ok) data = await res.json();
  } catch { throw Error('IPFly unavailable or timed out'); }
  finally { clearTimeout(timer); }
  if (!data || data.error || publicIP(data.ip) !== publicIP(ip)) throw Error('Lookup failed (HTTP ' + status + '). Check your key and quota');
  if (security) {
    const flags = Object.fromEntries(Object.entries(data.security || {}).filter(([k,v]) => /^is_[a-z_]+$/.test(k) && typeof v === 'boolean'));
    if (!Object.keys(flags).length) throw Error('No security indicators available. Check your plan');
    return {ip,...flags};
  }
  const out = {};
  for (const field of fields) {
    const v = field.split('.').reduce((obj,k) => obj?.[k],data);
    if (typeof v === 'string' || typeof v === 'number') out[field.replace('.','_')] = v;
  }
  return out;
}

export default defineComponent({
  props: {ip: {type:'string',label:'Public IP address'}},
  async run() {
    return await lookup(this.ip,process.env.IPFLY_TOKEN,false);
  }
});
