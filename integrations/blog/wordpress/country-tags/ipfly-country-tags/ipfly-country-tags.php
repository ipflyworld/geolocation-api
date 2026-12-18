<?php
/**
 * Plugin Name: IPFly Country Tags
 * Description: Show a regional offer or a local event inside a post. Give everyone else a short fallback message.
 * Plugin URI: https://ipfly.world/extensions/blog#country-tags
 * Update URI: https://ipfly.world/extensions/blog#country-tags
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

Suite::add('country-tags','Country Tags','[ipfly_country codes="CA,US" fallback="Global edition"]North American edition[/ipfly_country]');
add_shortcode('ipfly_country', static function ($atts,$content = '') {
    $codes = Suite::countries($atts['codes'] ?? '');
    Suite::personalized();
    if ($codes && in_array(Suite::locate()['country_code2'] ?? '', $codes, true)) {
        return do_shortcode(wp_kses_post((string)$content));
    }
    return esc_html($atts['fallback'] ?? '');
});
