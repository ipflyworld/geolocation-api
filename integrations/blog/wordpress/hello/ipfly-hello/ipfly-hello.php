<?php
/**
 * Plugin Name: IPFly Local Hello
 * Description: Greet readers with Bonjour, Hallo or a phrase you choose for each country. Use a neutral greeting elsewhere.
 * Plugin URI: https://ipfly.world/extensions/blog#hello
 * Update URI: https://ipfly.world/extensions/blog#hello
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

Suite::add('hello','Local Hello','Use [ipfly_hello fallback="Hello"]. Country is only a language hint.', [
    'greetings'=>['lines','Custom greetings','One per line, for example CA=Hello / Bonjour'],
]);
add_shortcode('ipfly_hello', static function ($atts) {
    Suite::personalized();
    $greetings = ['FR'=>'Bonjour','CA'=>'Hello / Bonjour','DE'=>'Hallo','ES'=>'Hola','IN'=>'नमस्ते','JP'=>'こんにちは','IT'=>'Ciao','BR'=>'Olá','NL'=>'Hallo','UA'=>'Привіт','PL'=>'Cześć','KR'=>'안녕하세요','PT'=>'Olá','MX'=>'Hola','US'=>'Hello'];
    foreach (explode("\n",Suite::get('greetings')) as $line) {
        if (preg_match('/^([a-z]{2})\s*=\s*(.+)$/i',trim($line),$m)) $greetings[strtoupper($m[1])] = $m[2];
    }
    return esc_html($greetings[Suite::locate()['country_code2'] ?? ''] ?? $atts['fallback'] ?? 'Hello');
});
