<?php
/**
 * Plugin Name: IPFly Visitor Map
 * Description: Plot up to 100 recent locations on a world map and review visit times in a table. The map loads directly from your WordPress site.
 * Plugin URI: https://ipfly.world/extensions/blog#visitor-map
 * Update URI: https://ipfly.world/extensions/blog#visitor-map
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
\IPFly\WP1\Traffic::add('visitor-map','Visitor Map','ipfly_map',__FILE__);
