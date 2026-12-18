<?php
/**
 * Plugin Name: IPFly Country Redirect
 * Description: Send readers from a specific post or landing page to a local edition with a temporary redirect. Rules stay on your site.
 * Plugin URI: https://ipfly.world/extensions/blog#country-redirect
 * Update URI: https://ipfly.world/extensions/blog#country-redirect
 * Author: IPFly
 * Author URI: https://ipfly.world/
 * Version: 1.0.0
 * Requires at least: 6.4
 * Requires PHP: 8.0
 * License: GPL-2.0-or-later
 */
defined('ABSPATH') || exit;
use IPFly\WP1\Suite;
if (!class_exists(Suite::class,false)) require __DIR__.'/common.php';

Suite::add('country-redirect','Country Redirect','Only ordinary GET page views are redirected. Enter paths relative to the WordPress home URL.', [
    'routes'=>['lines','Country codes | source | destination','One per line, for example CA,US | /blog | /north-america. Use plain paths. Chains, query strings in rules and external URLs are ignored.'],
]);
add_action('template_redirect', static function () {
    if (!Suite::normalPage() || !Suite::get('routes')) return;
    $rules = [];
    $clean = static function ($path) {
        if (!preg_match('~^/(?:[a-z0-9_.-]+/)*[a-z0-9_.-]*$~iD',$path) || preg_match('~/(?:\.|\.\.)(?:/|$)~',$path)) return null;
        return rtrim($path,'/') ?: '/';
    };
    foreach (explode("\n",Suite::get('routes')) as $line) {
        $parts = array_map('trim',explode('|',$line));
        if (count($parts) !== 3) continue;
        $codes = Suite::countries($parts[0]);
        $from = $clean($parts[1]);
        $to = $clean($parts[2]);
        if ($codes && $from && $to) $rules[$from][] = [$codes,$to];
    }
    $base = rtrim((string)wp_parse_url(home_url('/'),PHP_URL_PATH),'/');
    $path = explode('?',wp_unslash($_SERVER['REQUEST_URI'] ?? ''),2)[0];
    if (!str_starts_with($path.'/',$base.'/')) return;
    $source = $clean(substr($path,strlen($base)) ?: '/');
    if (!$source || !isset($rules[$source])) return;
    Suite::personalized();
    $cc = Suite::locate()['country_code2'] ?? '';
    foreach ($rules[$source] as [$codes,$to]) {
        if (!isset($rules[$to]) && in_array($cc,$codes,true) && wp_safe_redirect(home_url($to),302,'IPFly')) exit;
    }
},5);
