<?php
// IPFly 1.0.0. Loaded with require, each adapter receives its own helper.
return new class {
    public function page(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? '') === 'GET'
            && !isset($_SERVER['HTTP_X_REQUESTED_WITH'])
            && (empty($_SERVER['HTTP_ACCEPT']) || str_contains($_SERVER['HTTP_ACCEPT'], 'text/html') || str_contains($_SERVER['HTTP_ACCEPT'], '*/*'));
    }

    public function ip(?string $input = null): string
    {
        $ip = trim($input ?? ($_SERVER['REMOTE_ADDR'] ?? ''));
        if (!filter_var($ip, FILTER_VALIDATE_IP)) return '';
        $packed = inet_pton($ip);
        if (strlen($packed) === 16 && str_starts_with($packed, str_repeat("\0",10)."\xff\xff")) {
            $packed = substr($packed,12);
        }
        $ip = inet_ntop($packed);
        if (defined('FILTER_FLAG_GLOBAL_RANGE')) {
            if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_GLOBAL_RANGE)) return '';
        } else {
            // PHP 8.1, for stores that have not moved to 8.2.
            if (!filter_var($ip,FILTER_VALIDATE_IP,FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) return '';
            if (strlen($packed) === 4 && preg_match('/^(?:0\.|100\.(?:6[4-9]|[7-9]\d|1[01]\d|12[0-7])\.|192\.0\.[02]\.|198\.(?:18|19)\.|198\.51\.100\.|203\.0\.113\.)/D',$ip)) return '';
            if (strlen($packed) === 16 && ((ord($packed[0]) & 224) !== 32 || str_starts_with($ip,'2001:db8:'))) return '';
        }
        if (strlen($packed) === 4 ? ord($packed[0]) >= 224 : ord($packed[0]) === 255) return '';
        return $ip;
    }

    public function locate(?string $address = null, bool $details = false): array
    {
        $token = trim((string)getenv('IPFLY_TOKEN'));
        $ip = $this->ip($address);
        if ($ip === '' || $token === '' || !function_exists('curl_init')) return [];
        $fields = 'country_code2,state_code,state_prov';
        if ($details) $fields .= ',country_name,city,latitude,longitude,zipcode,time_zone.name';
        $key = 'ipfly_ecom_1_'.hash_hmac('sha256',$ip.'|'.$fields,$token);
        $cache = function_exists('apcu_enabled') && apcu_enabled();
        if ($cache && is_array($hit = apcu_fetch($key))) return $hit;
        $query = http_build_query(['ip'=>$ip,'token'=>$token,'fields'=>$fields],'','&',PHP_QUERY_RFC3986);
        $ch = curl_init('https://ipfly.world/api?'.$query);
        curl_setopt_array($ch, [
            CURLOPT_CONNECTTIMEOUT_MS=>900, CURLOPT_TIMEOUT_MS=>2500,
            CURLOPT_RETURNTRANSFER=>true, CURLOPT_FOLLOWLOCATION=>false,
        ]);
        $body = curl_exec($ch);
        $data = [];
        if (curl_getinfo($ch,CURLINFO_HTTP_CODE) === 200 && is_string($body) && strlen($body)<=65536) {
            $json = json_decode($body,true);
            if (!isset($json['error']) && is_string($json['country_code2'] ?? null)
                && preg_match('/^[A-Z]{2}$/D',$json['country_code2'])) {
                foreach (explode(',',$fields) as $field) {
                    $value = $field === 'time_zone.name' ? ($json['time_zone']['name'] ?? null) : ($json[$field] ?? null);
                    if (is_scalar($value)) $data[$field] = (string)$value;
                }
            }
        }
        if ($cache) apcu_store($key,$data,$data ? 900 : 30);
        return $data;
    }

    public function safePath($path): bool
    {
        return is_string($path) && strlen($path) <= 512
            && preg_match('~^/(?:[A-Za-z0-9._\~-]+/)*[A-Za-z0-9._\~-]*$~D',$path)
            && !preg_match('~/(?:\.|\.\.)(?:/|$)~',$path);
    }

    public function blocked(): bool
    {
        if (!$this->page()) return false;
        $list = array_map('trim',explode(',',strtoupper((string)getenv('IPFLY_BLOCK_COUNTRIES'))));
        foreach ($list as $code) if (!preg_match('/^[A-Z]{2}$/D',$code)) return false;
        if (!headers_sent()) header('Cache-Control: private, no-store');
        return in_array($this->locate()['country_code2'] ?? '',$list,true);
    }

    public function reject(): never
    {
        http_response_code(403);
        header('Cache-Control: private, no-store');
        header('Content-Type: text/plain; charset=utf-8');
        echo trim((string)getenv('IPFLY_BLOCK_MESSAGE')) ?: 'This page is unavailable in your region.';
        exit;
    }

    // Rule order matters. Product IDs and IPs are exact matches.
    public function destination(?int $product, ?string $address = null, bool $allowBlock = false): ?string
    {
        $rules = json_decode((string)getenv('IPFLY_ROUTES'),true);
        if (!is_array($rules) || !array_is_list($rules)) return null;
        $data = null;
        foreach ($rules as $rule) {
            if (!is_array($rule) || array_diff(array_keys($rule),['product','country','state','ip','to'])) continue;
            if ($product !== null && (($rule['product'] ?? 0) !== $product || $product < 1)) continue;
            if ($product === null && array_key_exists('product',$rule)) continue;
            $target = $rule['to'] ?? null;
            if (!$this->safePath($target) && !($allowBlock && $target === '403')) continue;
            if (array_key_exists('ip',$rule)) {
                if (!is_string($rule['ip']) || !$this->ip($rule['ip']) || $this->ip($rule['ip']) !== $this->ip($address)) continue;
                if (!array_key_exists('country',$rule) && !array_key_exists('state',$rule)) return $target;
            }
            if (!is_string($rule['country'] ?? null) || !preg_match('/^[A-Z]{2}$/D',$rule['country'])) continue;
            $data ??= $this->locate($address);
            if (($data['country_code2'] ?? '') !== $rule['country']) continue;
            if (array_key_exists('state',$rule)) {
                if (!is_string($rule['state']) || trim($rule['state']) === '') continue;
                $state = strtoupper(trim($rule['state']));
                $code = strtoupper($data['state_code'] ?? '');
                if (!in_array($state,[$code, strtoupper($data['state_prov'] ?? '')],true)
                    && $rule['country'].'-'.$state !== $code) continue;
            }
            return $target;
        }
        return null;
    }

    public function redirect(?string $path): void
    {
        if (!$this->safePath($path) || headers_sent()) return;
        $source = explode('?',$_SERVER['REQUEST_URI'] ?? '/',2)[0];
        if (rtrim($source,'/') === rtrim($path,'/') || isset($_COOKIE['ipfly_route'])) return;
        setcookie('ipfly_route','1',['expires'=>time()+30,'path'=>'/','httponly'=>true,'samesite'=>'Lax']);
        header('Cache-Control: private, no-store');
        header('Location: '.$path,true,302);
        exit;
    }
};
