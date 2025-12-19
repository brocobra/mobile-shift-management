<?php
/**
 * Fired during plugin activation.
 *
 * @package CarListingPlugin
 * @since   1.0.0
 */

namespace CarListingPlugin;

/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @since 1.0.0
 */
class Activator {

	/**
	 * Activate the plugin.
	 *
	 * Creates database tables, sets default options, and flushes rewrite rules.
	 *
	 * @since 1.0.0
	 */
	public static function activate() {
		// Register post types and taxonomies first
		self::register_post_types_and_taxonomies();
		
		self::create_database_tables();
		self::set_default_options();
		self::create_upload_directory();
		
		// Flush rewrite rules to ensure custom post type URLs work
		flush_rewrite_rules();
		
		// Set a flag to flush rewrite rules on next init
		update_option( 'car_listing_flush_rewrite_rules', true );
	}

	/**
	 * Create custom database tables.
	 *
	 * @since 1.0.0
	 */
	private static function create_database_tables() {
		global $wpdb;

		$charset_collate = $wpdb->get_charset_collate();

		// Display settings table
		$table_name = $wpdb->prefix . 'car_display_settings';

		$sql = "CREATE TABLE $table_name (
			id int(11) NOT NULL AUTO_INCREMENT,
			setting_name varchar(255) NOT NULL,
			setting_value longtext,
			updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
			PRIMARY KEY (id),
			UNIQUE KEY setting_name (setting_name)
		) $charset_collate;";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta( $sql );
	}

	/**
	 * Set default plugin options.
	 *
	 * @since 1.0.0
	 */
	private static function set_default_options() {
		global $wpdb;

		$table_name = $wpdb->prefix . 'car_display_settings';

		// Default display fields
		$default_fields = array(
			'title',
			'price',
			'mileage',
			'year',
			'brand',
			'fuel_type',
			'featured_image'
		);

		// Default HTML template
		$default_template = '<div class="car-listing-grid">
	{{#cars}}
	<div class="car-item">
		<div class="car-image">
			{{#featured_image}}
			<img src="{{featured_image}}" alt="{{title}}" loading="lazy">
			{{/featured_image}}
			{{^featured_image}}
			<div class="no-image">画像なし</div>
			{{/featured_image}}
		</div>
		<div class="car-details">
			<h3 class="car-title">{{title}}</h3>
			<div class="car-meta">
				<span class="price">¥{{price}}</span>
				<span class="year">{{year}}年</span>
				<span class="mileage">{{mileage}}km</span>
			</div>
			<div class="car-taxonomy">
				<span class="brand">{{brand}}</span>
				<span class="fuel-type">{{fuel_type}}</span>
			</div>
		</div>
	</div>
	{{/cars}}
</div>';

		// Default CSS
		$default_css = '.car-listing-grid {
	display: grid;
	grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
	gap: 20px;
	margin: 20px 0;
}

.car-item {
	border: 1px solid #ddd;
	border-radius: 8px;
	overflow: hidden;
	box-shadow: 0 2px 4px rgba(0,0,0,0.1);
	transition: transform 0.2s ease;
}

.car-item:hover {
	transform: translateY(-2px);
	box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}

.car-image {
	position: relative;
	height: 200px;
	overflow: hidden;
}

.car-image img {
	width: 100%;
	height: 100%;
	object-fit: cover;
}

.no-image {
	display: flex;
	align-items: center;
	justify-content: center;
	height: 100%;
	background: #f5f5f5;
	color: #666;
}

.car-details {
	padding: 15px;
}

.car-title {
	margin: 0 0 10px 0;
	font-size: 18px;
	font-weight: bold;
}

.car-meta {
	display: flex;
	gap: 10px;
	margin-bottom: 8px;
	flex-wrap: wrap;
}

.car-meta span {
	background: #f0f0f0;
	padding: 4px 8px;
	border-radius: 4px;
	font-size: 14px;
}

.price {
	background: #e8f5e8 !important;
	color: #2d5a2d;
	font-weight: bold;
}

.car-taxonomy {
	display: flex;
	gap: 8px;
	flex-wrap: wrap;
}

.car-taxonomy span {
	background: #e3f2fd;
	color: #1565c0;
	padding: 3px 6px;
	border-radius: 3px;
	font-size: 12px;
}

@media (max-width: 768px) {
	.car-listing-grid {
		grid-template-columns: 1fr;
	}
}';

		// Insert default settings
		$settings = array(
			array(
				'setting_name'  => 'display_fields',
				'setting_value' => wp_json_encode( $default_fields )
			),
			array(
				'setting_name'  => 'html_template',
				'setting_value' => $default_template
			),
			array(
				'setting_name'  => 'css_styles',
				'setting_value' => $default_css
			),
			array(
				'setting_name'  => 'items_per_page',
				'setting_value' => '12'
			),
			array(
				'setting_name'  => 'enable_search',
				'setting_value' => '1'
			),
			array(
				'setting_name'  => 'enable_filters',
				'setting_value' => '1'
			)
		);

		foreach ( $settings as $setting ) {
			$wpdb->replace(
				$table_name,
				$setting,
				array( '%s', '%s' )
			);
		}

		// Set plugin version
		update_option( 'car_listing_plugin_version', CAR_LISTING_PLUGIN_VERSION );
	}

	/**
	 * Register post types and taxonomies for activation.
	 *
	 * @since 1.0.0
	 */
	private static function register_post_types_and_taxonomies() {
		// Register car post type
		$labels = array(
			'name'                  => _x( 'Cars', 'Post type general name', 'car-listing-plugin' ),
			'singular_name'         => _x( 'Car', 'Post type singular name', 'car-listing-plugin' ),
			'menu_name'             => _x( 'Cars', 'Admin Menu text', 'car-listing-plugin' ),
			'name_admin_bar'        => _x( 'Car', 'Add New on Toolbar', 'car-listing-plugin' ),
			'add_new'               => __( 'Add New', 'car-listing-plugin' ),
			'add_new_item'          => __( 'Add New Car', 'car-listing-plugin' ),
			'new_item'              => __( 'New Car', 'car-listing-plugin' ),
			'edit_item'             => __( 'Edit Car', 'car-listing-plugin' ),
			'view_item'             => __( 'View Car', 'car-listing-plugin' ),
			'all_items'             => __( 'All Cars', 'car-listing-plugin' ),
			'search_items'          => __( 'Search Cars', 'car-listing-plugin' ),
			'parent_item_colon'     => __( 'Parent Cars:', 'car-listing-plugin' ),
			'not_found'             => __( 'No cars found.', 'car-listing-plugin' ),
			'not_found_in_trash'    => __( 'No cars found in Trash.', 'car-listing-plugin' ),
			'featured_image'        => _x( 'Car Featured Image', 'Overrides the "Featured Image" phrase', 'car-listing-plugin' ),
			'set_featured_image'    => _x( 'Set featured image', 'Overrides the "Set featured image" phrase', 'car-listing-plugin' ),
			'remove_featured_image' => _x( 'Remove featured image', 'Overrides the "Remove featured image" phrase', 'car-listing-plugin' ),
			'use_featured_image'    => _x( 'Use as featured image', 'Overrides the "Use as featured image" phrase', 'car-listing-plugin' ),
			'archives'              => _x( 'Car archives', 'The post type archive label', 'car-listing-plugin' ),
			'insert_into_item'      => _x( 'Insert into car', 'Overrides the "Insert into post" phrase', 'car-listing-plugin' ),
			'uploaded_to_this_item' => _x( 'Uploaded to this car', 'Overrides the "Uploaded to this post" phrase', 'car-listing-plugin' ),
			'filter_items_list'     => _x( 'Filter cars list', 'Screen reader text for the filter links', 'car-listing-plugin' ),
			'items_list_navigation' => _x( 'Cars list navigation', 'Screen reader text for the pagination', 'car-listing-plugin' ),
			'items_list'            => _x( 'Cars list', 'Screen reader text for the items list', 'car-listing-plugin' ),
		);

		$args = array(
			'labels'             => $labels,
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => false,
			'query_var'          => true,
			'rewrite'            => array( 'slug' => 'cars' ),
			'capability_type'    => 'post',
			'has_archive'        => true,
			'hierarchical'       => false,
			'menu_position'      => null,
			'show_in_rest'       => true,
			'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
		);

		register_post_type( 'car', $args );

		// Register car brand taxonomy
		$brand_labels = array(
			'name'              => _x( 'Car Brands', 'taxonomy general name', 'car-listing-plugin' ),
			'singular_name'     => _x( 'Car Brand', 'taxonomy singular name', 'car-listing-plugin' ),
			'search_items'      => __( 'Search Car Brands', 'car-listing-plugin' ),
			'all_items'         => __( 'All Car Brands', 'car-listing-plugin' ),
			'parent_item'       => __( 'Parent Car Brand', 'car-listing-plugin' ),
			'parent_item_colon' => __( 'Parent Car Brand:', 'car-listing-plugin' ),
			'edit_item'         => __( 'Edit Car Brand', 'car-listing-plugin' ),
			'update_item'       => __( 'Update Car Brand', 'car-listing-plugin' ),
			'add_new_item'      => __( 'Add New Car Brand', 'car-listing-plugin' ),
			'new_item_name'     => __( 'New Car Brand Name', 'car-listing-plugin' ),
			'menu_name'         => __( 'Car Brands', 'car-listing-plugin' ),
		);

		register_taxonomy(
			'car_brand',
			array( 'car' ),
			array(
				'hierarchical'      => true,
				'labels'            => $brand_labels,
				'show_ui'           => true,
				'show_admin_column' => true,
				'query_var'         => true,
				'show_in_rest'      => true,
				'rewrite'           => array( 'slug' => 'car-brand' ),
			)
		);

		// Register fuel type taxonomy
		$fuel_labels = array(
			'name'                       => _x( 'Fuel Types', 'taxonomy general name', 'car-listing-plugin' ),
			'singular_name'              => _x( 'Fuel Type', 'taxonomy singular name', 'car-listing-plugin' ),
			'search_items'               => __( 'Search Fuel Types', 'car-listing-plugin' ),
			'popular_items'              => __( 'Popular Fuel Types', 'car-listing-plugin' ),
			'all_items'                  => __( 'All Fuel Types', 'car-listing-plugin' ),
			'edit_item'                  => __( 'Edit Fuel Type', 'car-listing-plugin' ),
			'update_item'                => __( 'Update Fuel Type', 'car-listing-plugin' ),
			'add_new_item'               => __( 'Add New Fuel Type', 'car-listing-plugin' ),
			'new_item_name'              => __( 'New Fuel Type Name', 'car-listing-plugin' ),
			'separate_items_with_commas' => __( 'Separate fuel types with commas', 'car-listing-plugin' ),
			'add_or_remove_items'        => __( 'Add or remove fuel types', 'car-listing-plugin' ),
			'choose_from_most_used'      => __( 'Choose from the most used fuel types', 'car-listing-plugin' ),
			'not_found'                  => __( 'No fuel types found.', 'car-listing-plugin' ),
			'menu_name'                  => __( 'Fuel Types', 'car-listing-plugin' ),
		);

		register_taxonomy(
			'fuel_type',
			array( 'car' ),
			array(
				'hierarchical'          => false,
				'labels'                => $fuel_labels,
				'show_ui'               => true,
				'show_admin_column'     => true,
				'update_count_callback' => '_update_post_term_count',
				'query_var'             => true,
				'show_in_rest'          => true,
				'rewrite'               => array( 'slug' => 'fuel-type' ),
			)
		);
	}

	/**
	 * Create upload directory for car images.
	 *
	 * @since 1.0.0
	 */
	private static function create_upload_directory() {
		$upload_dir = wp_upload_dir();
		$car_upload_dir = $upload_dir['basedir'] . '/car-listings';

		if ( ! file_exists( $car_upload_dir ) ) {
			wp_mkdir_p( $car_upload_dir );
		}

		// Create .htaccess file for security
		$htaccess_file = $car_upload_dir . '/.htaccess';
		if ( ! file_exists( $htaccess_file ) ) {
			$htaccess_content = "Options -Indexes\n";
			$htaccess_content .= "<Files *.php>\n";
			$htaccess_content .= "deny from all\n";
			$htaccess_content .= "</Files>\n";
			
			file_put_contents( $htaccess_file, $htaccess_content );
		}
	}
}