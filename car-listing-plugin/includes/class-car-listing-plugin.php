<?php
/**
 * The core plugin class.
 *
 * @package CarListingPlugin
 * @since   1.0.0
 */

namespace CarListingPlugin;

/**
 * The core plugin class.
 *
 * This is used to define internationalization, admin-specific hooks, and
 * public-facing site hooks.
 *
 * @since 1.0.0
 */
class Car_Listing_Plugin {

	/**
	 * The loader that's responsible for maintaining and registering all hooks.
	 *
	 * @since  1.0.0
	 * @access protected
	 * @var    Loader $loader Maintains and registers all hooks for the plugin.
	 */
	protected $loader;

	/**
	 * The unique identifier of this plugin.
	 *
	 * @since  1.0.0
	 * @access protected
	 * @var    string $plugin_name The string used to uniquely identify this plugin.
	 */
	protected $plugin_name;

	/**
	 * The current version of the plugin.
	 *
	 * @since  1.0.0
	 * @access protected
	 * @var    string $version The current version of the plugin.
	 */
	protected $version;

	/**
	 * Define the core functionality of the plugin.
	 *
	 * @since 1.0.0
	 */
	public function __construct() {
		if ( defined( 'CAR_LISTING_PLUGIN_VERSION' ) ) {
			$this->version = CAR_LISTING_PLUGIN_VERSION;
		} else {
			$this->version = '1.0.0';
		}
		$this->plugin_name = 'car-listing-plugin';

		$this->load_dependencies();
		$this->set_locale();
		$this->define_admin_hooks();
		$this->define_public_hooks();
	}

	/**
	 * Load the required dependencies for this plugin.
	 *
	 * @since  1.0.0
	 * @access private
	 */
	private function load_dependencies() {
		/**
		 * The class responsible for orchestrating the actions and filters of the
		 * core plugin.
		 */
		require_once CAR_LISTING_PLUGIN_PATH . 'includes/class-loader.php';

		/**
		 * The class responsible for defining internationalization functionality
		 * of the plugin.
		 */
		require_once CAR_LISTING_PLUGIN_PATH . 'includes/class-i18n.php';

		/**
		 * The class responsible for defining all actions that occur in the admin area.
		 */
		require_once CAR_LISTING_PLUGIN_PATH . 'admin/class-admin.php';

		/**
		 * The class responsible for defining all actions that occur in the public-facing
		 * side of the site.
		 */
		require_once CAR_LISTING_PLUGIN_PATH . 'public/class-public.php';

		$this->loader = new Loader();
	}

	/**
	 * Define the locale for this plugin for internationalization.
	 *
	 * @since  1.0.0
	 * @access private
	 */
	private function set_locale() {
		$plugin_i18n = new I18n();

		$this->loader->add_action( 'plugins_loaded', $plugin_i18n, 'load_plugin_textdomain' );
	}

	/**
	 * Register all of the hooks related to the admin area functionality
	 * of the plugin.
	 *
	 * @since  1.0.0
	 * @access private
	 */
	private function define_admin_hooks() {
		$plugin_admin = new Admin( $this->get_plugin_name(), $this->get_version() );

		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_styles' );
		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts' );
		$this->loader->add_action( 'admin_menu', $plugin_admin, 'add_admin_menu' );
		$this->loader->add_action( 'init', $plugin_admin, 'register_post_types_and_taxonomies' );
		$this->loader->add_action( 'init', $plugin_admin, 'maybe_flush_rewrite_rules' );
		$this->loader->add_action( 'after_setup_theme', $plugin_admin, 'register_image_sizes' );
		$this->loader->add_filter( 'image_size_names_choose', $plugin_admin, 'add_custom_image_sizes' );
		$this->loader->add_action( 'add_meta_boxes', $plugin_admin, 'add_car_meta_boxes' );
		$this->loader->add_action( 'save_post', $plugin_admin, 'save_car_meta_data' );
		$this->loader->add_action( 'wp_ajax_car_listing_upload_images', $plugin_admin, 'handle_image_upload' );
	}

	/**
	 * Register all of the hooks related to the public-facing functionality
	 * of the plugin.
	 *
	 * @since  1.0.0
	 * @access private
	 */
	private function define_public_hooks() {
		$plugin_public = new Car_Public( $this->get_plugin_name(), $this->get_version() );

		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_styles' );
		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_scripts' );
		$this->loader->add_action( 'init', $plugin_public, 'register_shortcodes' );
		$this->loader->add_filter( 'template_include', $plugin_public, 'load_single_car_template' );
		$this->loader->add_action( 'wp_ajax_car_listing_search', $plugin_public, 'handle_car_search' );
		$this->loader->add_action( 'wp_ajax_nopriv_car_listing_search', $plugin_public, 'handle_car_search' );
		$this->loader->add_action( 'wp_ajax_car_listing_advanced_search', $plugin_public, 'handle_advanced_car_search' );
		$this->loader->add_action( 'wp_ajax_nopriv_car_listing_advanced_search', $plugin_public, 'handle_advanced_car_search' );
		$this->loader->add_action( 'wp_ajax_truck_search', $plugin_public, 'handle_truck_search' );
		$this->loader->add_action( 'wp_ajax_nopriv_truck_search', $plugin_public, 'handle_truck_search' );
	}

	/**
	 * Run the loader to execute all of the hooks with WordPress.
	 *
	 * @since 1.0.0
	 */
	public function run() {
		$this->loader->run();
	}

	/**
	 * The name of the plugin used to uniquely identify it within the context of
	 * WordPress and to define internationalization functionality.
	 *
	 * @since  1.0.0
	 * @return string The name of the plugin.
	 */
	public function get_plugin_name() {
		return $this->plugin_name;
	}

	/**
	 * The reference to the class that orchestrates the hooks with the plugin.
	 *
	 * @since  1.0.0
	 * @return Loader Orchestrates the hooks of the plugin.
	 */
	public function get_loader() {
		return $this->loader;
	}

	/**
	 * Retrieve the version number of the plugin.
	 *
	 * @since  1.0.0
	 * @return string The version number of the plugin.
	 */
	public function get_version() {
		return $this->version;
	}
}