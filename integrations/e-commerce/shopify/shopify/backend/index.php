<?php
// Endpoint for a single installed Shopify shop. Keep app credentials in the environment.
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: private, no-store');
function ipflyReply(?string $path, int $status = 200): never {
    http_response_code($status);
    echo json_encode(['path'=>$path]);
    exit;
}
$secret = trim((string)getenv('SHOPIFY_API_SECRET'));
$shop = trim((string)getenv('IPFLY_SHOP'));
if (!$secret || !$shop || ($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') ipflyReply(null,403);
$params = [];
foreach (explode('&',$_SERVER['QUERY_STRING'] ?? '') as $part) {
    [$key,$value] = array_pad(explode('=',$part,2),2,'');
    $key = urldecode($key);
    if (!in_array($key,['shop','logged_in_customer_id','path_prefix','timestamp','signature'],true) || isset($params[$key])) ipflyReply(null,403);
    $params[$key] = urldecode($value);
}
$signature = $params['signature'] ?? '';
unset($params['signature']);
if (($params['shop'] ?? '') !== $shop || ($params['path_prefix'] ?? '') !== '/apps/ipfly'
    || !ctype_digit($params['timestamp'] ?? '') || abs(time()-(int)$params['timestamp'])>120) ipflyReply(null,403);
ksort($params,SORT_STRING);
$message = '';
foreach ($params as $key=>$value) $message .= $key.'='.$value;
if (!hash_equals(hash_hmac('sha256',$message,$secret),$signature)) ipflyReply(null,403);
// Accept only a single forwarded address from the verified proxy. Reject ambiguous chains.
$store = require __DIR__.'/store.php';
$ip = $store->ip($_SERVER['HTTP_X_FORWARDED_FOR'] ?? '');
ipflyReply($ip === '' ? null : $store->destination(null,$ip));
