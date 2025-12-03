<?php
/**
 * Plugin Name: Auto Post Excerpt Generator
 * Description: Automatically generate excerpts for posts when none is provided by the user.
 * Version: 1.0.0
 * Requires at least: 5.0
 * Requires PHP: 7.2
 * Author: Kashif Watto
 * Author URI: https://kashifwatto.com/
 * License: GPLv2 or later
 * Text Domain: auto-post-excerpt-generator
 */

if (!defined('ABSPATH')) exit;

define('APEG_PATH', plugin_dir_path(__FILE__));

require_once APEG_PATH . 'includes/class-excerpt-generator.php';

add_action('plugins_loaded', function() {
    new APEG_Excerpt_Generator();
});
