<?php
/**
 * Plugin Name: IPFly Location Fields
 * Description: Insert a visitor’s city, region, country, country code or time zone into a post. Theme authors can read the same values in PHP.
 * Plugin URI: https://ipfly.world/extensions/blog#location-fields
 * Update URI: https://ipfly.world/extensions/blog#location-fields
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

Suite::add('location-fields','Location Fields','Use [ipfly_field name="city" fallback="your area"]. Available fields are city, region, country, code and timezone.');
if (!function_exists('ipfly_location_field')) {
    function ipfly_location_field($name, $fallback = '') {
        $fields = ['city'=>'city','region'=>'state_prov','country'=>'country_name','code'=>'country_code2','timezone'=>'time_zone.name'];
        Suite::personalized();
        if (!isset($fields[$name])) return $fallback;
        return (Suite::locate()[$fields[$name]] ?? '') ?: $fallback;
    }
}
add_shortcode('ipfly_field', static function ($atts) {
    return esc_html(ipfly_location_field($atts['name'] ?? 'country',$atts['fallback'] ?? ''));
});
