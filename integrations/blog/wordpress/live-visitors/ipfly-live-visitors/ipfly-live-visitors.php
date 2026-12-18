<?php
/**
 * Plugin Name: IPFly Live Visitors
 * Description: See recent visits by city, region and country over the last five minutes. Preview privately or enable a public widget that refreshes every 30 seconds.
 * Plugin URI: https://ipfly.world/extensions/blog#live-visitors
 * Update URI: https://ipfly.world/extensions/blog#live-visitors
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

if (!class_exists(\IPFly\WP1\Traffic::class,false)) require __DIR__.'/tracking.php';
\IPFly\WP1\Traffic::add('live-visitors','Live Visitors','ipfly_live',__FILE__);
