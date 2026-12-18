<?php
declare(strict_types=1);

namespace App\Controller\Component;

/** IPFly Security 1.0.0. Use a request-scoped instance. */
class IpflySecurityComponent extends \Cake\Controller\Component
{
    private const FIELDS = 'security.is_vpn,security.is_proxy,security.is_tor,security.is_datacenter,security.is_anonymous,security.is_icloud_relay,security.is_known_abuser,security.is_known_attacker,security.is_threat,security.is_bogon';
    private const SECURITY = true;
    private ?string $lastKey = null;
    private array $lastResult = [];

    /** Missing fields are unknown. Invalid addresses and failed lookups return []. */
    public function lookup(?string $ip): array
    {
        $token = trim((string)getenv('IPFLY_TOKEN'));
        if (!$token || !$ip || !filter_var($ip, FILTER_VALIDATE_IP)) {
            return [];
        }
        $packed = inet_pton($ip);
        if (strlen($packed) === 16 && str_starts_with($packed, str_repeat("\0", 10)."\xff\xff")) {
            $packed = substr($packed, 12);
        }
        $ip = inet_ntop($packed);
        if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_GLOBAL_RANGE)
            || (strlen($packed) === 4 ? ord($packed[0]) >= 224 : ord($packed[0]) === 255)) {
            return [];
        }
        $key = hash_hmac('sha256', $ip, $token);
        if ($key === $this->lastKey) {
            return $this->lastResult;
        }
        $query = ['ip'=>$ip, 'token'=>$token, 'fields'=>self::FIELDS];
        if (self::SECURITY) {
            $query['include'] = 'security';
        }
        $data = $this->fetch($query);
        $result = [];
        if (!isset($data['error'])) {
            foreach (explode(',', self::FIELDS) as $field) {
                $path = explode('.', $field);
                $value = $data;
                foreach ($path as $part) {
                    $value = is_array($value) ? ($value[$part] ?? null) : null;
                }
                if (self::SECURITY) {
                    if (is_bool($value)) $result[$part] = $value;
                } elseif (is_scalar($value) && $value !== '') {
                    if (count($path) === 2) $result[$path[0]][$part] = $value;
                    else $result[$field] = $value;
                }
            }
        }
        $this->lastKey = $key;
        return $this->lastResult = $result;
    }

    protected function fetch(array $query): array
    {
        $ch = curl_init('https://ipfly.world/api?'.http_build_query($query, '', '&', PHP_QUERY_RFC3986));
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_CONNECTTIMEOUT_MS => 1000,
            CURLOPT_TIMEOUT_MS => 3000,
        ]);
        $body = curl_exec($ch);
        if (curl_getinfo($ch, CURLINFO_HTTP_CODE) !== 200 || !is_string($body) || strlen($body) > 65536) {
            return [];
        }
        $data = json_decode($body, true);
        return is_array($data) ? $data : [];
    }
}
