<?php
/**
 * Plugin Name: IPFly Country Blocker
 * Description: Restrict blog pages or the WordPress admin area by country. Administrators keep access, and a failed lookup leaves the page open.
 * Plugin URI: https://ipfly.world/extensions/blog#country-blocker
 * Update URI: https://ipfly.world/extensions/blog#country-blocker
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

Suite::add('country-blocker', 'Country Blocker', 'Administrators are exempt. Unknown locations remain allowed.', [
    'blocked'=>['text','Blocked countries','Comma-separated two-letter codes, for example CA,US'],
    'front'=>['check','Block blog pages','Applies to normal page views'],
    'admin'=>['check','Block admin screens','Applies to signed-in users without manage_options. Login and background requests remain available.'],
]);
$ipflyCheck = static function () {
    if (current_user_can('manage_options') || wp_doing_ajax() || wp_doing_cron() || defined('REST_REQUEST')) return;
    $codes = Suite::countries(Suite::get('blocked'));
    if (!$codes) return;
    Suite::personalized();
    if (in_array(Suite::locate()['country_code2'] ?? '', $codes, true)) {
        wp_die('This page is unavailable in your region.', 'Access restricted', ['response'=>403]);
    }
};
add_action('template_redirect', static function () use ($ipflyCheck) {
    if (Suite::get('front') && Suite::normalPage()) $ipflyCheck();
}, 1);
add_action('admin_init', static function () use ($ipflyCheck) {
    if (Suite::get('admin') && is_user_logged_in() && !in_array($GLOBALS['pagenow'] ?? '', ['admin-post.php','async-upload.php'], true)) $ipflyCheck();
});
unset($ipflyCheck);
