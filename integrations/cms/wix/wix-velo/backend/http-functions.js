// Wix Velo backend only. Keep IPFLY_TOKEN in Wix Secrets Manager.
import { ok } from 'wix-http-functions';
import { fetch } from 'wix-fetch';
import { secrets } from 'wix-secrets-backend.v2';
import { elevate } from 'wix-auth';

const readToken = elevate(secrets.getSecretValue);

export async function post_ipflyCountry(request) {
  const result = country => ok({
    headers: { 'Content-Type': 'application/json', 'Cache-Control': 'private, no-store' },
    body: JSON.stringify({ country })
  });
  // Use the address supplied by Wix. No caller-supplied IP, token or URL.
  const ip = request.ip;
  if (!ip || !/^[0-9a-f:.]{2,45}$/i.test(ip)) return result(null);
  try {
    const secret = await readToken('IPFLY_TOKEN');
    if (!secret.value) return result(null);
    const url = 'https://ipfly.world/api?fields=country_code2&ip=' +
      encodeURIComponent(ip) + '&token=' + encodeURIComponent(secret.value);
    const response = await fetch(url, { method: 'get' });
    if (!response.ok) return result(null);
    const data = await response.json();
    const code = data?.country_code2;
    return result(typeof code === 'string' && /^[A-Z]{2}$/.test(code) ? code : null);
  } catch {
    return result(null);
  }
}
