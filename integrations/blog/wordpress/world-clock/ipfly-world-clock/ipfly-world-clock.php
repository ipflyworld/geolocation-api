<?php
/**
 * Plugin Name: IPFly World Clock
 * Description: Add an analog or digital clock for the reader’s device, your WordPress time zone or a city you choose. Runs locally without a key.
 * Plugin URI: https://ipfly.world/extensions/blog#world-clock
 * Update URI: https://ipfly.world/extensions/blog#world-clock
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

Suite::add('world-clock','World Clock','Use [ipfly_clock zone="visitor" style="analog"]. Choose visitor, site or an IANA zone such as Europe/Berlin. The default style is digital.');
add_shortcode('ipfly_clock', static function ($atts) {
    $zone = $atts['zone'] ?? 'visitor';
    if ($zone === 'site') $zone = wp_timezone_string();
    if ($zone !== 'visitor' && !in_array($zone,timezone_identifiers_list(),true) && !preg_match('/^[+-](?:0\d|1[0-4]):[0-5]\d$/D',$zone)) return '';
    wp_enqueue_script('ipfly-clock',plugins_url('clock.js',__FILE__),[], '1.0.0',true);
    $analog = ($atts['style'] ?? '') === 'analog' ? '1' : '0';
    return '<span data-ipfly-clock="'.esc_attr($zone).'" data-analog="'.$analog.'" style="display:inline-grid;justify-items:center;font-variant-numeric:tabular-nums"><time></time><small>'.esc_html($zone === 'visitor' ? 'Local time' : $zone).'</small></span>';
});
