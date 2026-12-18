<?php
declare(strict_types=1);

function finish(int $status, string $message): never {
    http_response_code($status);
    header('Cache-Control: no-store');
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['response_type'=>'ephemeral','blocks'=>[
        ['type'=>'section','text'=>['type'=>'plain_text','text'=>$message]]
    ]], JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

function verifySlack(string $body, string $secret, string $workspace): array {
    $ts = $_SERVER['HTTP_X_SLACK_REQUEST_TIMESTAMP'] ?? '';
    $sig = $_SERVER['HTTP_X_SLACK_SIGNATURE'] ?? '';
    if (!preg_match('/^[0-9]{10}$/D', $ts) || abs(time() - (int)$ts) > 300 ||
        !hash_equals('v0='.hash_hmac('sha256', 'v0:'.$ts.':'.$body, $secret), $sig)) {
        finish(403,'Unauthorized');
    }
    parse_str($body, $form);
    if (($form['team_id'] ?? '') !== $workspace || ($form['command'] ?? '') !== '/ipfly') {
        finish(403,'Unauthorized');
    }
    return $form;
}

function handle(string $body): never {
    $secret = getenv('SLACK_SIGNING_SECRET');
    $token = getenv('IPFLY_TOKEN');
    $workspace = getenv('SLACK_TEAM_ID');
    if (!$secret || !$token || !$workspace || !function_exists('curl_init')) finish(503,'Command unavailable');
    $form = verifySlack($body, $secret, $workspace);
    $ip = is_string($form['text'] ?? null) ? trim($form['text']) : '';
    if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_GLOBAL_RANGE)) finish(200,'Try /ipfly 8.8.8.8 with one public IP address');
    $ch = curl_init('https://ipfly.world/api?'.http_build_query([
        'ip'=>$ip,'token'=>$token,'fields'=>'ip,country_name,state_prov,city,time_zone.name,asn.name'
    ]));
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER=>true,CURLOPT_FOLLOWLOCATION=>false,
        CURLOPT_CONNECTTIMEOUT_MS=>750,CURLOPT_TIMEOUT_MS=>1800,CURLOPT_NOSIGNAL=>true]);
    $raw = curl_exec($ch);
    $data = is_string($raw) ? json_decode($raw, true) : null;
    if (curl_getinfo($ch, CURLINFO_HTTP_CODE) !== 200 || !is_string($data['ip'] ?? null)
        || inet_pton($data['ip']) !== inet_pton($ip) || isset($data['error'])) {
        finish(200,'Lookup unavailable. Check the key and quota or retry later');
    }
    $parts = [$ip,$data['city'] ?? null,$data['state_prov'] ?? null,$data['country_name'] ?? null,
        $data['time_zone']['name'] ?? null,$data['asn']['name'] ?? null];
    finish(200,implode(' · ',array_filter($parts,'is_string')));
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') finish(405,'POST required');
if (isset($_SERVER['HTTP_X_SLACK_RETRY_NUM'])) finish(200,'Please retry the command manually');
handle((string)file_get_contents('php://input', false, null, 0, 16384));
