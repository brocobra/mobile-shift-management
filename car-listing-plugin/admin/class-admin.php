<?php
/**
 * The admin-specific functionality of the plugin.
 *
 * @package CarListingPlugin
 * @since   1.0.0
 */

namespace CarListingPlugin;

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @since 1.0.0
 */
class Admin {

	/**
	 * The ID of this plugin.
	 *
	 * @since  1.0.0
	 * @access private
	 * @var    string $plugin_name The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since  1.0.0
	 * @access private
	 * @var    string $version The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since 1.0.0
	 * @param string $plugin_name The name of this plugin.
	 * @param string $version     The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {
		$this->plugin_name = $plugin_name;
		$this->version     = $version;
	}

	/**
	 * Register the stylesheets for the admin area.
	 *
	 * @since 1.0.0
	 * @param string $hook_suffix The current admin page.
	 */
	public function enqueue_styles( $hook_suffix ) {
		// Only load on our plugin pages
		if ( $this->is_plugin_page( $hook_suffix ) ) {
			wp_enqueue_style(
				$this->plugin_name,
				CAR_LISTING_PLUGIN_URL . 'admin/css/admin-style.css',
				array(),
				$this->version,
				'all'
			);
		}
	}

	/**
	 * Register the JavaScript for the admin area.
	 *
	 * @since 1.0.0
	 * @param string $hook_suffix The current admin page.
	 */
	public function enqueue_scripts( $hook_suffix ) {
		// Only load on our plugin pages
		if ( $this->is_plugin_page( $hook_suffix ) ) {
			wp_enqueue_script(
				$this->plugin_name,
				CAR_LISTING_PLUGIN_URL . 'admin/js/admin-script.js',
				array( 'jquery', 'wp-util' ),
				$this->version,
				false
			);

			// Localize script for AJAX
			wp_localize_script(
				$this->plugin_name,
				'carListingAdmin',
				array(
					'ajaxUrl' => admin_url( 'admin-ajax.php' ),
					'nonce'   => wp_create_nonce( 'car_listing_admin_nonce' ),
					'strings' => array(
						'confirmDelete' => __( 'Are you sure you want to delete this item?', 'car-listing-plugin' ),
						'saving'        => __( 'Saving...', 'car-listing-plugin' ),
						'saved'         => __( 'Saved!', 'car-listing-plugin' ),
						'error'         => __( 'An error occurred. Please try again.', 'car-listing-plugin' ),
					)
				)
			);
		}
	}

	/**
	 * Add admin menu pages.
	 *
	 * @since 1.0.0
	 */
	public function add_admin_menu() {
		// Main menu page
		add_menu_page(
			__( 'Car Listings', 'car-listing-plugin' ),
			__( 'Car Listings', 'car-listing-plugin' ),
			'manage_options',
			'car-listings',
			array( $this, 'display_main_page' ),
			'dashicons-car',
			30
		);

		// Display settings submenu
		add_submenu_page(
			'car-listings',
			__( 'Display Settings', 'car-listing-plugin' ),
			__( 'Display Settings', 'car-listing-plugin' ),
			'manage_options',
			'car-listings-display',
			array( $this, 'display_settings_page' )
		);

		// Plugin settings submenu
		add_submenu_page(
			'car-listings',
			__( 'Plugin Settings', 'car-listing-plugin' ),
			__( 'Plugin Settings', 'car-listing-plugin' ),
			'manage_options',
			'car-listings-settings',
			array( $this, 'plugin_settings_page' )
		);

		// Help submenu
		add_submenu_page(
			'car-listings',
			__( 'Help', 'car-listing-plugin' ),
			__( 'Help', 'car-listing-plugin' ),
			'manage_options',
			'car-listings-help',
			array( $this, 'help_page' )
		);
	}

	/**
	 * Register custom post types and taxonomies.
	 *
	 * @since 1.0.0
	 */
	public function register_post_types_and_taxonomies() {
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
			'show_in_menu'       => false, // We'll add it to our custom menu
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
	 * Maybe flush rewrite rules if needed.
	 *
	 * @since 1.0.0
	 */
	public function maybe_flush_rewrite_rules() {
		if ( get_option( 'car_listing_flush_rewrite_rules' ) ) {
			flush_rewrite_rules();
			delete_option( 'car_listing_flush_rewrite_rules' );
		}
	}

	/**
	 * Display main admin page.
	 *
	 * @since 1.0.0
	 */
	public function display_main_page() {
		include_once CAR_LISTING_PLUGIN_PATH . 'admin/partials/main-page.php';
	}

	/**
	 * Display settings page.
	 *
	 * @since 1.0.0
	 */
	public function display_settings_page() {
		include_once CAR_LISTING_PLUGIN_PATH . 'admin/partials/display-settings.php';
	}

	/**
	 * Display plugin settings page.
	 *
	 * @since 1.0.0
	 */
	public function plugin_settings_page() {
		include_once CAR_LISTING_PLUGIN_PATH . 'admin/partials/plugin-settings.php';
	}

	/**
	 * Display help page.
	 *
	 * @since 1.0.0
	 */
	public function help_page() {
		include_once CAR_LISTING_PLUGIN_PATH . 'admin/partials/help-page.php';
	}

	/**
	 * Add meta boxes for car post type.
	 *
	 * @since 1.0.0
	 */
	public function add_car_meta_boxes() {
		add_meta_box(
			'car_vehicle_info',
			__( 'Vehicle Information', 'car-listing-plugin' ),
			array( $this, 'render_vehicle_info_meta_box' ),
			'car',
			'normal',
			'high'
		);

		add_meta_box(
			'car_engine_info',
			__( 'Engine Information', 'car-listing-plugin' ),
			array( $this, 'render_engine_info_meta_box' ),
			'car',
			'normal',
			'high'
		);

		add_meta_box(
			'car_superstructure_info',
			'上物詳細情報',
			array( $this, 'render_superstructure_info_meta_box' ),
			'car',
			'normal',
			'high'
		);

		add_meta_box(
			'car_body_info',
			__( 'Body Information', 'car-listing-plugin' ),
			array( $this, 'render_body_info_meta_box' ),
			'car',
			'normal',
			'high'
		);

		add_meta_box(
			'car_warranty_info',
			__( 'Warranty Information', 'car-listing-plugin' ),
			array( $this, 'render_warranty_info_meta_box' ),
			'car',
			'normal',
			'high'
		);

		add_meta_box(
			'car_image_gallery',
			__( 'Image Gallery (Max 100 images)', 'car-listing-plugin' ),
			array( $this, 'render_image_gallery_meta_box' ),
			'car',
			'side',
			'high'
		);

		// Add truck-specific meta box
		add_meta_box(
			'truck_specific_info',
			'トラック専用情報',
			array( $this, 'render_truck_info_meta_box' ),
			'car',
			'normal',
			'high'
		);
	}

	/**
	 * Render vehicle information meta box.
	 *
	 * @since 1.0.0
	 * @param WP_Post $post The post object.
	 */
	public function render_vehicle_info_meta_box( $post ) {
		wp_nonce_field( 'car_meta_box_nonce', 'car_meta_box_nonce' );
		include CAR_LISTING_PLUGIN_PATH . 'admin/partials/car-vehicle-info-meta-box.php';
	}

	/**
	 * Render engine information meta box.
	 *
	 * @since 1.0.0
	 * @param WP_Post $post The post object.
	 */
	public function render_engine_info_meta_box( $post ) {
		include CAR_LISTING_PLUGIN_PATH . 'admin/partials/car-engine-info-meta-box.php';
	}

	/**
	 * Render superstructure information meta box.
	 *
	 * @since 1.0.0
	 * @param WP_Post $post The post object.
	 */
	public function render_superstructure_info_meta_box( $post ) {
		include CAR_LISTING_PLUGIN_PATH . 'admin/partials/car-superstructure-info-meta-box.php';
	}

	/**
	 * Render body information meta box.
	 *
	 * @since 1.0.0
	 * @param WP_Post $post The post object.
	 */
	public function render_body_info_meta_box( $post ) {
		include CAR_LISTING_PLUGIN_PATH . 'admin/partials/car-body-info-meta-box.php';
	}

	/**
	 * Render warranty information meta box.
	 *
	 * @since 1.0.0
	 * @param WP_Post $post The post object.
	 */
	public function render_warranty_info_meta_box( $post ) {
		include CAR_LISTING_PLUGIN_PATH . 'admin/partials/car-warranty-info-meta-box.php';
	}

	/**
	 * Render image gallery meta box.
	 *
	 * @since 1.0.0
	 * @param WP_Post $post The post object.
	 */
	public function render_image_gallery_meta_box( $post ) {
		include CAR_LISTING_PLUGIN_PATH . 'admin/partials/car-image-gallery-meta-box.php';
	}

	/**
	 * Render truck-specific information meta box.
	 *
	 * @since 1.0.0
	 * @param WP_Post $post The post object.
	 */
	public function render_truck_info_meta_box( $post ) {
		include CAR_LISTING_PLUGIN_PATH . 'admin/partials/truck-info-meta-box.php';
	}

	/**
	 * Save car meta data.
	 *
	 * @since 1.0.0
	 * @param int $post_id The post ID.
	 */
	public function save_car_meta_data( $post_id ) {
		// Check if this is an autosave
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		// Check if this is a car post type
		if ( get_post_type( $post_id ) !== 'car' ) {
			return;
		}

		// Check nonce
		if ( ! isset( $_POST['car_meta_box_nonce'] ) || ! wp_verify_nonce( $_POST['car_meta_box_nonce'], 'car_meta_box_nonce' ) ) {
			return;
		}

		// Check user permissions
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		// Define all car meta fields
		$meta_fields = $this->get_car_meta_fields();

		// Save each field
		foreach ( $meta_fields as $field_key => $field_config ) {
			if ( isset( $_POST[ $field_key ] ) ) {
				$value = $_POST[ $field_key ];
				
				// Sanitize based on field type
				switch ( $field_config['type'] ) {
					case 'number':
						$value = floatval( $value );
						break;
					case 'email':
						$value = sanitize_email( $value );
						break;
					case 'url':
						$value = esc_url_raw( $value );
						break;
					case 'textarea':
						$value = sanitize_textarea_field( $value );
						break;
					default:
						$value = sanitize_text_field( $value );
						break;
				}
				
				update_post_meta( $post_id, $field_key, $value );
			}
		}

		// Save gallery images
		if ( isset( $_POST['car_gallery_images_data'] ) ) {
			$gallery_images = sanitize_text_field( $_POST['car_gallery_images_data'] );
			update_post_meta( $post_id, '_car_gallery_images', $gallery_images );
		}
	}

	/**
	 * Get car meta fields configuration.
	 *
	 * @since 1.0.0
	 * @return array
	 */
	public function get_car_meta_fields() {
		return array(
			// Vehicle Information
			'_car_management_number' => array(
				'label' => '管理番号',
				'type' => 'text',
				'section' => 'vehicle'
			),
			'_car_manufacturer' => array(
				'label' => 'メーカー',
				'type' => 'text',
				'section' => 'vehicle'
			),
			'_car_year' => array(
				'label' => '年式',
				'type' => 'number',
				'section' => 'vehicle'
			),
			'_car_model_type' => array(
				'label' => '車両型式',
				'type' => 'text',
				'section' => 'vehicle'
			),
			'_car_chassis_number' => array(
				'label' => '車体番号',
				'type' => 'text',
				'section' => 'vehicle'
			),
			'_car_mileage' => array(
				'label' => '走行距離 (km)',
				'type' => 'number',
				'section' => 'vehicle'
			),
			'_car_inspection_date' => array(
				'label' => '車検日',
				'type' => 'date',
				'section' => 'vehicle'
			),
			'_car_gross_weight' => array(
				'label' => '車両総重量 (kg)',
				'type' => 'number',
				'section' => 'vehicle'
			),
			'_car_payload' => array(
				'label' => '積載量 (kg)',
				'type' => 'number',
				'section' => 'vehicle'
			),
			'_drive_type' => array(
				'label' => '駆動方式',
				'type' => 'select',
				'options' => array(
					'' => '選択してください...',
					'2WD' => '2WD',
					'4WD' => '4WD',
					'AWD' => 'AWD',
					'その他' => 'その他'
				),
				'section' => 'vehicle'
			),
			'_car_recycling_deposit' => array(
				'label' => 'リサイクル預託金',
				'type' => 'text',
				'section' => 'vehicle'
			),
			'_car_nox_pm_regulation' => array(
				'label' => 'NOx・PM規制',
				'type' => 'select',
				'options' => array(
					'' => '選択してください...',
					'compliant' => '適合',
					'non_compliant' => '非適合',
					'exempt' => '対象外'
				),
				'section' => 'vehicle'
			),

			// Engine Information
			'_car_engine_model' => array(
				'label' => 'エンジン型式',
				'type' => 'text',
				'section' => 'engine'
			),
			'_car_engine_power' => array(
				'label' => 'エンジン出力 (HP)',
				'type' => 'number',
				'section' => 'engine'
			),
			'_car_fuel_type' => array(
				'label' => '燃料タイプ',
				'type' => 'select',
				'options' => array(
					'' => '選択してください...',
					'gasoline' => 'ガソリン',
					'diesel' => 'ディーゼル',
					'hybrid' => 'ハイブリッド',
					'electric' => '電気',
					'lpg' => 'LPG'
				),
				'section' => 'engine'
			),
			'_car_displacement' => array(
				'label' => '排気量 (cc)',
				'type' => 'number',
				'section' => 'engine'
			),
			'_car_turbo' => array(
				'label' => 'ターボ',
				'type' => 'select',
				'options' => array(
					'' => '選択してください...',
					'yes' => 'はい',
					'no' => 'いいえ'
				),
				'section' => 'engine'
			),
			'_car_dpr' => array(
				'label' => 'DPR',
				'type' => 'select',
				'options' => array(
					'' => '選択してください...',
					'yes' => 'はい',
					'no' => 'いいえ'
				),
				'section' => 'engine'
			),
			'_car_muffler' => array(
				'label' => 'マフラー',
				'type' => 'text',
				'section' => 'engine'
			),

			// Transmission Information
			'_car_transmission' => array(
				'label' => 'トランスミッション',
				'type' => 'select',
				'options' => array(
					'' => __( 'Select...', 'car-listing-plugin' ),
					'manual' => __( 'Manual', 'car-listing-plugin' ),
					'automatic' => __( 'Automatic', 'car-listing-plugin' ),
					'cvt' => __( 'CVT', 'car-listing-plugin' ),
					'amt' => __( 'AMT', 'car-listing-plugin' )
				),
				'section' => 'transmission'
			),
			'_car_drive_system' => array(
				'label' => '駆動方式',
				'type' => 'select',
				'options' => array(
					'' => __( 'Select...', 'car-listing-plugin' ),
					'2wd' => __( '2WD', 'car-listing-plugin' ),
					'4wd' => __( '4WD', 'car-listing-plugin' ),
					'awd' => __( 'AWD', 'car-listing-plugin' )
				),
				'section' => 'transmission'
			),

			// Body Information (fields removed as requested)

			// Warranty Information
			'_car_warranty_available' => array(
				'label' => '保証有無',
				'type' => 'select',
				'options' => array(
					'' => __( 'Select...', 'car-listing-plugin' ),
					'yes' => __( 'Yes', 'car-listing-plugin' ),
					'no' => __( 'No', 'car-listing-plugin' )
				),
				'section' => 'warranty'
			),
			'_car_warranty_content' => array(
				'label' => '保証内容',
				'type' => 'textarea',
				'section' => 'warranty'
			),
			'_car_warranty_period' => array(
				'label' => '保証期間',
				'type' => 'text',
				'section' => 'warranty'
			),
			'_car_warranty_other' => array(
				'label' => __( 'Other Warranty Information', 'car-listing-plugin' ),
				'type' => 'textarea',
				'section' => 'warranty'
			),

			// Price (existing field)
			'_car_price' => array(
				'label' => '価格',
				'type' => 'number',
				'section' => 'vehicle'
			),

			// Truck-specific fields
			'_truck_class' => array(
				'label' => 'トラッククラス',
				'type' => 'select',
				'options' => array(
					'' => '選択してください...',
					'小型' => '小型',
					'中型' => '中型',
					'大型' => '大型',
					'その他' => 'その他'
				),
				'section' => 'truck'
			),
			'_truck_manufacturer' => array(
				'label' => 'トラックメーカー',
				'type' => 'select',
				'options' => array(
					'' => '選択してください...',
					'日野' => '日野',
					'いすゞ' => 'いすゞ',
					'三菱ふそう' => '三菱ふそう',
					'UDトラックス' => 'UDトラックス',
					'トヨタ' => 'トヨタ',
					'その他' => 'その他'
				),
				'section' => 'truck'
			),
			'_truck_body_type' => array(
				'label' => 'ボディ形状',
				'type' => 'select',
				'options' => array(
					'' => '選択してください...',
					'ウイング' => 'ウイング',
					'バン' => 'バン',
					'冷凍・保冷車' => '冷凍・保冷車',
					'平ボデ' => '平ボデ',
					'クレーン車' => 'クレーン車',
					'ダンプ・ミキサー' => 'ダンプ・ミキサー',
					'タンクローリー' => 'タンクローリー',
					'トラクタ・トレーラー' => 'トラクタ・トレーラー',
					'重機運搬車' => '重機運搬車',
					'その他' => 'その他'
				),
				'section' => 'truck'
			),
			'_truck_payload_capacity' => array(
				'label' => '積載量',
				'type' => 'select',
				'options' => array(
					'' => '選択してください...',
					'～3.5トン未満' => '～3.5トン未満',
					'3.5～5トン未満' => '3.5～5トン未満',
					'その他' => 'その他'
				),
				'section' => 'truck'
			),
			'_vehicle_model' => array(
				'label' => '車両形式',
				'type' => 'text',
				'section' => 'truck'
			),

			// Superstructure Information
			'_vehicle_length' => array(
				'label' => '車両全長 (mm)',
				'type' => 'number',
				'section' => 'superstructure'
			),
			'_vehicle_width' => array(
				'label' => '車両全幅 (mm)',
				'type' => 'number',
				'section' => 'superstructure'
			),
			'_vehicle_height' => array(
				'label' => '車両全高 (mm)',
				'type' => 'number',
				'section' => 'superstructure'
			),
			'_interior_length' => array(
				'label' => '内寸全長 (mm)',
				'type' => 'number',
				'section' => 'superstructure'
			),
			'_interior_width' => array(
				'label' => '内寸全幅 (mm)',
				'type' => 'number',
				'section' => 'superstructure'
			),
			'_interior_height' => array(
				'label' => '内寸全高 (mm)',
				'type' => 'number',
				'section' => 'superstructure'
			),
			'_superstructure_manufacturer' => array(
				'label' => '上物メーカー',
				'type' => 'text',
				'section' => 'superstructure'
			),
			'_superstructure_model' => array(
				'label' => '上物型式',
				'type' => 'text',
				'section' => 'superstructure'
			),
		);
	}

	/**
	 * Check if current page is a plugin page.
	 *
	 * @since  1.0.0
	 * @param  string $hook_suffix The current admin page.
	 * @return bool
	 */
	private function is_plugin_page( $hook_suffix ) {
		$plugin_pages = array(
			'toplevel_page_car-listings',
			'car-listings_page_car-listings-display',
			'car-listings_page_car-listings-settings',
			'car-listings_page_car-listings-help',
			'post.php',
			'post-new.php'
		);

		if ( in_array( $hook_suffix, $plugin_pages, true ) ) {
			// For post edit pages, check if it's a car post type
			if ( in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) ) {
				global $post_type;
				return 'car' === $post_type;
			}
			return true;
		}

		return false;
	}

	/**
	 * Handle AJAX image upload.
	 *
	 * @since 1.0.0
	 */
	public function handle_image_upload() {
		// Check nonce
		if ( ! wp_verify_nonce( $_POST['nonce'], 'car_listing_upload_nonce' ) ) {
			wp_die( 'Security check failed' );
		}

		// Check user permissions
		if ( ! current_user_can( 'upload_files' ) ) {
			wp_die( 'Insufficient permissions' );
		}

		$uploaded_images = array();

		if ( ! empty( $_FILES['files'] ) ) {
			require_once ABSPATH . 'wp-admin/includes/image.php';
			require_once ABSPATH . 'wp-admin/includes/file.php';
			require_once ABSPATH . 'wp-admin/includes/media.php';

			$files = $_FILES['files'];
			$file_count = count( $files['name'] );

			for ( $i = 0; $i < $file_count; $i++ ) {
				if ( $files['error'][ $i ] === UPLOAD_ERR_OK ) {
					$file = array(
						'name'     => $files['name'][ $i ],
						'type'     => $files['type'][ $i ],
						'tmp_name' => $files['tmp_name'][ $i ],
						'error'    => $files['error'][ $i ],
						'size'     => $files['size'][ $i ]
					);

					// Validate file type
					$allowed_types = array( 'image/jpeg', 'image/png', 'image/webp', 'image/gif' );
					if ( ! in_array( $file['type'], $allowed_types ) ) {
						continue;
					}

					// Upload file
					$attachment_id = media_handle_sideload( $file, 0 );

					if ( ! is_wp_error( $attachment_id ) ) {
						$uploaded_images[] = array(
							'id'        => $attachment_id,
							'thumbnail' => wp_get_attachment_image_url( $attachment_id, 'thumbnail' ),
							'alt'       => get_post_meta( $attachment_id, '_wp_attachment_image_alt', true )
						);
					}
				}
			}
		}

		if ( ! empty( $uploaded_images ) ) {
			wp_send_json_success( array( 'images' => $uploaded_images ) );
		} else {
			wp_send_json_error( 'No images were uploaded successfully.' );
		}
	}

	/**
	 * Register custom image sizes for better quality thumbnails.
	 *
	 * @since 1.0.0
	 */
	public function register_image_sizes() {
		// Car gallery thumbnail - high quality for gallery thumbnails
		add_image_size( 'car-gallery-thumb', 300, 200, true );
		
		// Car listing thumbnail - for car listing grids
		add_image_size( 'car-listing-thumb', 400, 300, true );
		
		// Car hero image - for single car main image
		add_image_size( 'car-hero', 1200, 800, true );
		
		// Car admin thumbnail - for admin gallery preview
		add_image_size( 'car-admin-thumb', 200, 150, true );
	}

	/**
	 * Add custom image sizes to media size dropdown.
	 *
	 * @since 1.0.0
	 * @param array $sizes Existing image sizes.
	 * @return array Modified image sizes.
	 */
	public function add_custom_image_sizes( $sizes ) {
		return array_merge( $sizes, array(
			'car-gallery-thumb' => '車両ギャラリー サムネイル',
			'car-listing-thumb' => '車両リスト サムネイル',
			'car-hero' => '車両メイン画像',
			'car-admin-thumb' => '管理画面サムネイル',
		) );
	}
}