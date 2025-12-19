<?php
/**
 * Define the internationalization functionality.
 *
 * @package CarListingPlugin
 * @since   1.0.0
 */

namespace CarListingPlugin;

/**
 * Define the internationalization functionality.
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @since 1.0.0
 */
class I18n {

	/**
	 * Load the plugin text domain for translation.
	 *
	 * @since 1.0.0
	 */
	public function load_plugin_textdomain() {
		load_plugin_textdomain(
			'car-listing-plugin',
			false,
			dirname( CAR_LISTING_PLUGIN_BASENAME ) . '/languages/'
		);
	}
}