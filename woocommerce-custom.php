<?php
/**
 * Plugin Name: WooCommerce-Style Premium Pages
 * Description: This is a custom plugin for WooCommerce
 * Version: 1.1.0
 * Author: Ran Bahadur kc
 * Text Domain: woocommerce-custom
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Require Autoloader
if ( file_exists( dirname( __FILE__ ) . '/vendor/autoload.php' ) ) {
    require_once dirname( __FILE__ ) . '/vendor/autoload.php';
}

/**
 * The code that runs during plugin activation
 */
function activate_woocommerce_custom() {
    Inc\Base\Activate::activate();
}
register_activation_hook( __FILE__, 'activate_woocommerce_custom' );

/**
 * The code that runs during plugin deactivation
 */
function deactivate_woocommerce_custom() {
    Inc\Base\Deactivate::deactivate();
}
register_deactivation_hook( __FILE__, 'deactivate_woocommerce_custom' );

/**
 * Initialize all the core classes of the plugin
 */
if ( class_exists( 'Inc\\Init' ) ) {
    Inc\Init::register_services();
}
