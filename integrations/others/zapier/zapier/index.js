const ipaddr = require('ipaddr.js');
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

const find = async (z,bundle) => {
  const result = await lookup(bundle.inputData.ip, bundle.authData.token);
  return [{id:result.ip,...result}];
};
module.exports = {
  version:require('./package.json').version,
  platformVersion:require('zapier-platform-core').version,
  authentication:{
    type:'custom',
    fields:[{key:'token',type:'password',label:'IPFly API key',required:true,helpText:'Testing this connection looks up 8.8.8.8 once.'}],
    test:async (z,bundle) => lookup('8.8.8.8', bundle.authData.token),
    connectionLabel:'IPFly'
  },
  searches:{
    find_ip:{
      key:'find_ip',noun:'IP Address',
      display:{label:'Find IP Location',description:'Finds location and network information for a public IP address.'},
      operation:{
        inputFields:[{key:'ip',label:'Public IP address',required:true,type:'string'}],
        perform:find,
        sample:{id:'8.8.8.8',ip:'8.8.8.8',country_code2:'US'},
        outputFields:[{key:'id'},...fields.map(k=>({key:k.replace('.','_'),label:k.replace(/[._]/g,' ')}))]
      }
    }
  }
};
