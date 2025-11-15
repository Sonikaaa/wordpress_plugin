<?php
/**
 * Plugin Name: Resources Post Type & Shortcode
 * Description: Adds a "Resource" post type and a [latest_resources] shortcode.
 * Version:     1.0.0
 * Text Domain: resources-cpt
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'RCP_PLUGIN_VERSION', '1.0.0' );
define( 'RCP_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'RCP_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

// Core files.
require_once RCP_PLUGIN_DIR . 'includes/post-type-resource.php';
require_once RCP_PLUGIN_DIR . 'includes/assets.php';
require_once RCP_PLUGIN_DIR . 'includes/shortcode-latest-resources.php';

/**
 * Run on plugin activation.
 * Ensures the CPT is registered and rewrites are flushed.
 */
function rcp_activate_plugin() {
	// Make sure the CPT is registered before flushing.
	rcp_register_resources_cpt();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'rcp_activate_plugin' );

/**
 * Run on plugin deactivation.
 * Flush rewrites to clean up.
 */
function rcp_deactivate_plugin() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'rcp_deactivate_plugin' );
