<?php
/**
 * Plugin Name:       Car Listing Plugin
 * Plugin URI:        https://example.com/car-listing-plugin
 * Description:       A comprehensive car inventory management system for WordPress with advanced image management, customizable display, and search functionality.
 * Version:           1.0.0
 * Requires at least: 6.6
 * Requires PHP:      8.1
 * Author:            Your Name
 * Author URI:        https://example.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       car-listing-plugin
 * Domain Path:       /languages
 * Network:           false
 *
 * @package CarListingPlugin
 * @since   1.0.0
 */

namespace CarListingPlugin;

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Plugin version.
 */
define( 'CAR_LISTING_PLUGIN_VERSION', '1.0.0' );

/**
 * Plugin directory path.
 */
define( 'CAR_LISTING_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );

/**
 * Plugin directory URL.
 */
define( 'CAR_LISTING_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Plugin basename.
 */
define( 'CAR_LISTING_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

/**
 * The code that runs during plugin activation.
 */
function activate_car_listing_plugin() {
	require_once CAR_LISTING_PLUGIN_PATH . 'includes/class-activator.php';
	Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 */
function deactivate_car_listing_plugin() {
	require_once CAR_LISTING_PLUGIN_PATH . 'includes/class-deactivator.php';
	Deactivator::deactivate();
}

register_activation_hook( __FILE__, __NAMESPACE__ . '\activate_car_listing_plugin' );
register_deactivation_hook( __FILE__, __NAMESPACE__ . '\deactivate_car_listing_plugin' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require CAR_LISTING_PLUGIN_PATH . 'includes/class-car-listing-plugin.php';

/**
 * Begins execution of the plugin.
 *
 * @since 1.0.0
 */
function run_car_listing_plugin() {
	$plugin = new Car_Listing_Plugin();
	$plugin->run();
}

run_car_listing_plugin();