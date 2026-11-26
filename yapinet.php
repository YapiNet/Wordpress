<?php
/**
 * Plugin Name: Yapi.net - Real Estate Portfolio
 * Plugin URI: https://yapi.net/tr/landing
 * Description: Automatically publish and synchronize your office's public Yapi.net real estate listings and requests as WordPress posts, with property details, gallery and original listing attribution.
 * Version: 1.0.0
 * Requires at least: 6.3
 * Requires PHP: 8.1
 * Author: YapiNet
 * Author URI: https://yapi.net
 * Text Domain: yapinet
 * Domain Path: /languages
 */
defined('ABSPATH') || exit;
define('YAPINET_VERSION', '1.0.0');
define('YAPINET_PATH', plugin_dir_path(__FILE__));
define('YAPINET_URL', plugin_dir_url(__FILE__));
require_once YAPINET_PATH . 'includes/localization.php';
require_once YAPINET_PATH . 'includes/api.php';
require_once YAPINET_PATH . 'includes/renderer.php';
require_once YAPINET_PATH . 'includes/sync.php';
require_once YAPINET_PATH . 'includes/plugin.php';
Yapinet_Plugin::boot();
register_activation_hook(__FILE__, [Yapinet_Plugin::class, 'activate']);
register_deactivation_hook(__FILE__, [Yapinet_Plugin::class, 'deactivate']);
