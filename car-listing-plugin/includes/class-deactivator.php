<?php
/**
 * Fired during plugin deactivation.
 *
 * @package CarListingPlugin
 * @since   1.0.0
 */

namespace CarListingPlugin;

/**
 * Fired during plugin deactivation.
 *
 * This class defines all code necessary to run during the plugin's deactivation.
 *
 * @since 1.0.0
 */
class Deactivator {

	/**
	 * Deactivate the plugin.
	 *
	 * Clears scheduled events and flushes rewrite rules.
	 *
	 * @since 1.0.0
	 */
	public static function deactivate() {
		// Clear any scheduled events
		wp_clear_scheduled_hook( 'car_listing_cleanup_temp_files' );
		
		// Flush rewrite rules
		flush_rewrite_rules();
		
		// Clear any transients
		self::clear_plugin_transients();
	}

	/**
	 * Clear plugin-specific transients.
	 *
	 * @since 1.0.0
	 */
	private static function clear_plugin_transients() {
		global $wpdb;

		// Delete all transients that start with 'car_listing_'
		$wpdb->query(
			$wpdb->prepare(
				"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
				'_transient_car_listing_%',
				'_transient_timeout_car_listing_%'
			)
		);
	}
}