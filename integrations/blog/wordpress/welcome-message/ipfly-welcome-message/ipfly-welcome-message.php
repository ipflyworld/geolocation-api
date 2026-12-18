<?php
/**
 * Plugin Name: IPFly Welcome Message
 * Description: Write a personal introduction using city, region and country placeholders. Choose what to show when a field is missing.
 * Plugin URI: https://ipfly.world/extensions/blog#welcome-message
 * Update URI: https://ipfly.world/extensions/blog#welcome-message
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

Suite::add('welcome-message','Welcome Message','Use [ipfly_welcome text="Welcome, readers in {country}!" fallback="Welcome!"] with {city}, {region} or {country}.');
add_shortcode('ipfly_welcome', static function ($atts) {
    Suite::personalized();
    $data = Suite::locate();
    $text = $atts['text'] ?? 'Welcome, readers in {country}!';
    $values = [];
    foreach (['{city}'=>'city','{region}'=>'state_prov','{country}'=>'country_name'] as $tag=>$field) {
        if (str_contains($text,$tag) && empty($data[$field])) return esc_html($atts['fallback'] ?? 'Welcome!');
        $values[$tag] = $data[$field] ?? '';
    }
    return esc_html(strtr($text,$values));
});
