<?php
/**
 * The public-facing functionality of the plugin.
 *
 * @package CarListingPlugin
 * @since   1.0.0
 */

namespace CarListingPlugin;

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and hooks for how to
 * enqueue the public-facing stylesheet and JavaScript.
 *
 * @since 1.0.0
 */
class Car_Public {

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
	 * @param string $plugin_name The name of the plugin.
	 * @param string $version     The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {
		$this->plugin_name = $plugin_name;
		$this->version     = $version;
	}

	/**
	 * Register the stylesheets for the public-facing side of the site.
	 *
	 * @since 1.0.0
	 */
	public function enqueue_styles() {
		// Only enqueue on pages that have the shortcode
		if ( $this->has_car_listing_shortcode() ) {
			wp_enqueue_style(
				$this->plugin_name,
				CAR_LISTING_PLUGIN_URL . 'public/css/public-style.css',
				array(),
				$this->version,
				'all'
			);

			// Add custom CSS from settings
			$custom_css = $this->get_custom_css();
			if ( ! empty( $custom_css ) ) {
				wp_add_inline_style( $this->plugin_name, $custom_css );
			}
		}
	}

	/**
	 * Register the JavaScript for the public-facing side of the site.
	 *
	 * @since 1.0.0
	 */
	public function enqueue_scripts() {
		// Only enqueue on pages that have the shortcode
		if ( $this->has_car_listing_shortcode() ) {
			wp_enqueue_script(
				$this->plugin_name,
				CAR_LISTING_PLUGIN_URL . 'public/js/public-script.js',
				array( 'jquery' ),
				$this->version,
				false
			);

			// Localize script for AJAX
			wp_localize_script(
				$this->plugin_name,
				'carListingPublic',
				array(
					'ajaxUrl' => admin_url( 'admin-ajax.php' ),
					'nonce'   => wp_create_nonce( 'car_listing_public_nonce' ),
					'strings' => array(
						'loading'    => '読み込み中...',
						'noResults'  => '検索条件に一致する車両がありませんでした。',
						'loadMore'   => 'さらに読み込む',
						'searchCars' => '車両を検索...',
					)
				)
			);
		}
	}

	/**
	 * Register shortcodes.
	 *
	 * @since 1.0.0
	 */
	public function register_shortcodes() {
		add_shortcode( 'car_listing', array( $this, 'car_listing_shortcode' ) );
		add_shortcode( 'truck_search', array( $this, 'truck_search_shortcode' ) );
	}

	/**
	 * Car listing shortcode callback.
	 *
	 * @since 1.0.0
	 * @param array $atts Shortcode attributes.
	 * @return string
	 */
	public function car_listing_shortcode( $atts ) {
		// Parse shortcode attributes
		$atts = shortcode_atts(
			array(
				'fields'    => '',
				'limit'     => 12,
				'brand'     => '',
				'fuel_type' => '',
				'price_min' => '',
				'price_max' => '',
				'search'    => 'true',
				'filters'   => 'true',
				'template'  => 'grid',
			),
			$atts,
			'car_listing'
		);

		// Start output buffering
		ob_start();

		// Include the shortcode template
		include CAR_LISTING_PLUGIN_PATH . 'public/partials/car-listing-display.php';

		return ob_get_clean();
	}

	/**
	 * Truck search shortcode callback.
	 *
	 * @since 1.0.0
	 * @param array $atts Shortcode attributes.
	 * @return string
	 */
	public function truck_search_shortcode( $atts ) {
		// Parse shortcode attributes
		$atts = shortcode_atts(
			array(
				'show_results' => 'true',
				'results_per_page' => 12,
				'default_class' => '',
				'default_manufacturer' => ''
			),
			$atts,
			'truck_search'
		);

		// Start output buffering
		ob_start();

		// Include the truck search template
		include CAR_LISTING_PLUGIN_PATH . 'public/partials/truck-search-form.php';

		return ob_get_clean();
	}

	/**
	 * Check if current page/post has car listing shortcode.
	 *
	 * @since  1.0.0
	 * @return bool
	 */
	private function has_car_listing_shortcode() {
		global $post;

		if ( is_a( $post, 'WP_Post' ) ) {
			if ( has_shortcode( $post->post_content, 'car_listing' ) || has_shortcode( $post->post_content, 'truck_search' ) ) {
				return true;
			}
		}

		// Check if we're on a car archive or single car page
		if ( is_post_type_archive( 'car' ) || is_singular( 'car' ) ) {
			return true;
		}

		return false;
	}

	/**
	 * Load single car template.
	 *
	 * @since 1.0.0
	 * @param string $template The template path.
	 * @return string
	 */
	public function load_single_car_template( $template ) {
		global $post;

		// Check if this is a single car post
		if ( is_singular( 'car' ) && $post->post_type === 'car' ) {
			// Check if theme has a single-car.php template
			$theme_template = locate_template( array( 'single-car.php' ) );
			
			if ( $theme_template ) {
				return $theme_template;
			}
			
			// Use plugin template if theme doesn't have one
			$plugin_template = CAR_LISTING_PLUGIN_PATH . 'public/partials/single-car.php';
			if ( file_exists( $plugin_template ) ) {
				return $plugin_template;
			}
		}

		return $template;
	}

	/**
	 * Get custom CSS from settings.
	 *
	 * @since  1.0.0
	 * @return string
	 */
	private function get_custom_css() {
		global $wpdb;

		$table_name = $wpdb->prefix . 'car_display_settings';
		$css = $wpdb->get_var(
			$wpdb->prepare(
				"SELECT setting_value FROM $table_name WHERE setting_name = %s",
				'css_styles'
			)
		);

		return $css ? $css : '';
	}

	/**
	 * Handle AJAX advanced car search.
	 *
	 * @since 1.0.0
	 */
	public function handle_advanced_car_search() {
		// Debug: Log received data
		error_log( 'Advanced search called with data: ' . print_r( $_POST, true ) );
		
		// Check nonce
		if ( ! wp_verify_nonce( $_POST['nonce'], 'car_listing_public_nonce' ) ) {
			error_log( 'Nonce verification failed' );
			wp_die( 'Security check failed' );
		}

		// Get search parameters
		$car_class = sanitize_text_field( $_POST['car_class'] ?? '' );
		$management_number = sanitize_text_field( $_POST['management_number'] ?? '' );
		$model_type = sanitize_text_field( $_POST['model_type'] ?? '' );
		$manufacturer = sanitize_text_field( $_POST['manufacturer'] ?? '' );
		$body_shape = sanitize_text_field( $_POST['body_shape'] ?? '' );
		$transmission_type = sanitize_text_field( $_POST['transmission_type'] ?? '' );
		$displacement_min = intval( $_POST['displacement_min'] ?? 0 );
		$displacement_max = intval( $_POST['displacement_max'] ?? 0 );
		$year_from = intval( $_POST['year_from'] ?? 0 );
		$year_to = intval( $_POST['year_to'] ?? 0 );
		$keyword = sanitize_text_field( $_POST['keyword'] ?? '' );

		// Build query arguments
		$query_args = array(
			'post_type'      => 'car',
			'post_status'    => 'publish',
			'posts_per_page' => 12,
			'meta_query'     => array(),
			'tax_query'      => array(),
		);

		// Add keyword search
		if ( ! empty( $keyword ) ) {
			$query_args['s'] = $keyword;
		}

		// Add manufacturer filter
		if ( ! empty( $manufacturer ) ) {
			$query_args['tax_query'][] = array(
				'taxonomy' => 'car_brand',
				'field'    => 'slug',
				'terms'    => $manufacturer,
			);
		}

		// Add car class filter
		if ( ! empty( $car_class ) ) {
			$query_args['meta_query'][] = array(
				'key'     => '_car_class',
				'value'   => $car_class,
				'compare' => '=',
			);
		}

		// Add management number filter (partial match)
		if ( ! empty( $management_number ) ) {
			$query_args['meta_query'][] = array(
				'key'     => '_car_management_number',
				'value'   => $management_number,
				'compare' => 'LIKE',
			);
		}

		// Add model type filter (partial match)
		if ( ! empty( $model_type ) ) {
			$query_args['meta_query'][] = array(
				'key'     => '_car_model_type',
				'value'   => $model_type,
				'compare' => 'LIKE',
			);
		}

		// Add body shape filter
		if ( ! empty( $body_shape ) ) {
			$query_args['meta_query'][] = array(
				'key'     => '_car_body_shape',
				'value'   => $body_shape,
				'compare' => '=',
			);
		}

		// Add transmission type filter
		if ( ! empty( $transmission_type ) ) {
			$query_args['meta_query'][] = array(
				'key'     => '_car_transmission_type',
				'value'   => $transmission_type,
				'compare' => '=',
			);
		}

		// Add displacement filters
		if ( $displacement_min > 0 || $displacement_max > 0 ) {
			$displacement_query = array(
				'key'     => '_car_displacement',
				'type'    => 'NUMERIC',
			);

			if ( $displacement_min > 0 && $displacement_max > 0 ) {
				$displacement_query['value'] = array( $displacement_min, $displacement_max );
				$displacement_query['compare'] = 'BETWEEN';
			} elseif ( $displacement_min > 0 ) {
				$displacement_query['value'] = $displacement_min;
				$displacement_query['compare'] = '>=';
			} elseif ( $displacement_max > 0 ) {
				$displacement_query['value'] = $displacement_max;
				$displacement_query['compare'] = '<=';
			}

			$query_args['meta_query'][] = $displacement_query;
		}

		// Add year filters
		if ( $year_from > 0 || $year_to > 0 ) {
			$year_query = array(
				'key'     => '_car_year',
				'type'    => 'NUMERIC',
			);

			if ( $year_from > 0 && $year_to > 0 ) {
				$year_query['value'] = array( $year_from, $year_to );
				$year_query['compare'] = 'BETWEEN';
			} elseif ( $year_from > 0 ) {
				$year_query['value'] = $year_from;
				$year_query['compare'] = '>=';
			} elseif ( $year_to > 0 ) {
				$year_query['value'] = $year_to;
				$year_query['compare'] = '<=';
			}

			$query_args['meta_query'][] = $year_query;
		}

		// Debug: Log query args
		error_log( 'Query args: ' . print_r( $query_args, true ) );
		
		// Execute query
		$cars_query = new \WP_Query( $query_args );
		
		// Debug: Log query results
		error_log( 'Found posts: ' . $cars_query->found_posts );
		error_log( 'SQL Query: ' . $cars_query->request );

		// Generate HTML output
		ob_start();
		$this->render_search_results( $cars_query );
		$html = ob_get_clean();

		wp_send_json_success( array( 'html' => $html ) );
	}

	/**
	 * Handle AJAX car search (legacy).
	 *
	 * @since 1.0.0
	 */
	public function handle_car_search() {
		// Check nonce
		if ( ! wp_verify_nonce( $_POST['nonce'], 'car_listing_public_nonce' ) ) {
			wp_die( 'Security check failed' );
		}

		// Get search parameters
		$search_term = sanitize_text_field( $_POST['search_term'] ?? '' );
		$brand = sanitize_text_field( $_POST['brand'] ?? '' );
		$fuel_type = sanitize_text_field( $_POST['fuel_type'] ?? '' );
		$year = intval( $_POST['year'] ?? 0 );
		$price_min = intval( $_POST['price_min'] ?? 0 );
		$price_max = intval( $_POST['price_max'] ?? 0 );
		$mileage = sanitize_text_field( $_POST['mileage'] ?? '' );
		$transmission = sanitize_text_field( $_POST['transmission'] ?? '' );
		$drive_system = sanitize_text_field( $_POST['drive_system'] ?? '' );

		// Build query arguments
		$query_args = array(
			'post_type'      => 'car',
			'post_status'    => 'publish',
			'posts_per_page' => 12,
			'meta_query'     => array(),
			'tax_query'      => array(),
		);

		// Add search term
		if ( ! empty( $search_term ) ) {
			$query_args['s'] = $search_term;
		}

		// Add brand filter
		if ( ! empty( $brand ) ) {
			$query_args['tax_query'][] = array(
				'taxonomy' => 'car_brand',
				'field'    => 'slug',
				'terms'    => $brand,
			);
		}

		// Add fuel type filter
		if ( ! empty( $fuel_type ) ) {
			$query_args['tax_query'][] = array(
				'taxonomy' => 'fuel_type',
				'field'    => 'slug',
				'terms'    => $fuel_type,
			);
		}

		// Add year filter
		if ( $year > 0 ) {
			$query_args['meta_query'][] = array(
				'key'     => '_car_year',
				'value'   => $year,
				'compare' => '=',
			);
		}

		// Add price filters
		if ( $price_min > 0 || $price_max > 0 ) {
			$price_query = array(
				'key'     => '_car_price',
				'type'    => 'NUMERIC',
			);

			if ( $price_min > 0 && $price_max > 0 ) {
				$price_query['value'] = array( $price_min, $price_max );
				$price_query['compare'] = 'BETWEEN';
			} elseif ( $price_min > 0 ) {
				$price_query['value'] = $price_min;
				$price_query['compare'] = '>=';
			} elseif ( $price_max > 0 ) {
				$price_query['value'] = $price_max;
				$price_query['compare'] = '<=';
			}

			$query_args['meta_query'][] = $price_query;
		}

		// Add mileage filter
		if ( ! empty( $mileage ) ) {
			$mileage_parts = explode( '-', $mileage );
			if ( count( $mileage_parts ) === 2 ) {
				$query_args['meta_query'][] = array(
					'key'     => '_car_mileage',
					'value'   => array( intval( $mileage_parts[0] ), intval( $mileage_parts[1] ) ),
					'type'    => 'NUMERIC',
					'compare' => 'BETWEEN',
				);
			}
		}

		// Add transmission filter
		if ( ! empty( $transmission ) ) {
			$query_args['meta_query'][] = array(
				'key'     => '_car_transmission',
				'value'   => $transmission,
				'compare' => '=',
			);
		}

		// Add drive system filter
		if ( ! empty( $drive_system ) ) {
			$query_args['meta_query'][] = array(
				'key'     => '_car_drive_system',
				'value'   => $drive_system,
				'compare' => '=',
			);
		}

		// Execute query
		$cars_query = new \WP_Query( $query_args );

		// Generate HTML output
		ob_start();
		$this->render_search_results( $cars_query );
		$html = ob_get_clean();

		wp_send_json_success( array( 'html' => $html ) );
	}

	/**
	 * Handle AJAX truck search.
	 *
	 * @since 1.0.0
	 */
	public function handle_truck_search() {
		// Check nonce
		if ( ! wp_verify_nonce( $_POST['nonce'], 'car_listing_public_nonce' ) ) {
			wp_die( 'Security check failed' );
		}

		// Get search parameters
		$truck_class = sanitize_text_field( $_POST['truck_class'] ?? '' );
		$truck_manufacturer = sanitize_text_field( $_POST['truck_manufacturer'] ?? '' );
		$body_type = sanitize_text_field( $_POST['body_type'] ?? '' );
		$payload_capacity = sanitize_text_field( $_POST['payload_capacity'] ?? '' );
		$vehicle_model = sanitize_text_field( $_POST['vehicle_model'] ?? '' );
		$transmission_type = sanitize_text_field( $_POST['transmission_type'] ?? '' );
		$keyword = sanitize_text_field( $_POST['keyword'] ?? '' );

		// Build query arguments
		$query_args = array(
			'post_type'      => 'car',
			'post_status'    => 'publish',
			'posts_per_page' => 12,
			'meta_query'     => array(),
		);

		// Add keyword search
		if ( ! empty( $keyword ) ) {
			$query_args['s'] = $keyword;
		}

		// Add truck class filter
		if ( ! empty( $truck_class ) ) {
			$query_args['meta_query'][] = array(
				'key'     => '_truck_class',
				'value'   => $truck_class,
				'compare' => '=',
			);
		}

		// Add truck manufacturer filter
		if ( ! empty( $truck_manufacturer ) ) {
			$query_args['meta_query'][] = array(
				'key'     => '_truck_manufacturer',
				'value'   => $truck_manufacturer,
				'compare' => '=',
			);
		}

		// Add body type filter
		if ( ! empty( $body_type ) ) {
			$query_args['meta_query'][] = array(
				'key'     => '_truck_body_type',
				'value'   => $body_type,
				'compare' => '=',
			);
		}

		// Add payload capacity filter
		if ( ! empty( $payload_capacity ) ) {
			$query_args['meta_query'][] = array(
				'key'     => '_truck_payload_capacity',
				'value'   => $payload_capacity,
				'compare' => '=',
			);
		}

		// Add vehicle model filter (partial match)
		if ( ! empty( $vehicle_model ) ) {
			$query_args['meta_query'][] = array(
				'key'     => '_vehicle_model',
				'value'   => $vehicle_model,
				'compare' => 'LIKE',
			);
		}

		// Add transmission type filter
		if ( ! empty( $transmission_type ) ) {
			$query_args['meta_query'][] = array(
				'key'     => '_car_transmission_type',
				'value'   => $transmission_type,
				'compare' => '=',
			);
		}

		// Execute query
		$trucks_query = new \WP_Query( $query_args );

		// Generate HTML output
		ob_start();
		$this->render_truck_search_results( $trucks_query );
		$html = ob_get_clean();

		wp_send_json_success( array( 
			'html' => $html,
			'count' => $trucks_query->found_posts
		) );
	}

	/**
	 * Render search results HTML.
	 *
	 * @since 1.0.0
	 * @param WP_Query $cars_query The query object.
	 */
	private function render_search_results( $cars_query ) {
		?>
		<?php if ( $cars_query->have_posts() ) : ?>
		<div class="car-listing-results-header">
			<div class="car-listing-count">
				<?php echo esc_html( $cars_query->found_posts ); ?>件の車両が見つかりました
			</div>
		</div>

		<div class="car-listing-grid">
			<?php while ( $cars_query->have_posts() ) : $cars_query->the_post(); ?>
			<div class="car-item">
				<div class="car-image">
					<?php if ( has_post_thumbnail() ) : ?>
						<?php the_post_thumbnail( 'medium', array( 'loading' => 'lazy' ) ); ?>
					<?php else : ?>
						<div class="no-image">画像なし</div>
					<?php endif; ?>
				</div>
				
				<div class="car-details">
					<h3 class="car-title">
						<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
					</h3>
					
					<div class="car-meta">
						<?php
						$price = get_post_meta( get_the_ID(), '_car_price', true );
						$mileage = get_post_meta( get_the_ID(), '_car_mileage', true );
						$year = get_post_meta( get_the_ID(), '_car_year', true );
						$manufacturer = get_post_meta( get_the_ID(), '_car_manufacturer', true );
						$fuel_type = get_post_meta( get_the_ID(), '_car_fuel_type', true );
						$transmission_type = get_post_meta( get_the_ID(), '_car_transmission_type', true );
						
						if ( $price ) :
						?>
						<span class="price">¥<?php echo esc_html( number_format( $price ) ); ?></span>
						<?php endif; ?>
						
						<?php if ( $year ) : ?>
						<span class="year"><?php echo esc_html( $year ); ?>年</span>
						<?php endif; ?>
						
						<?php if ( $mileage ) : ?>
						<span class="mileage"><?php echo esc_html( number_format( $mileage ) ); ?>km</span>
						<?php endif; ?>
						
						<?php if ( $manufacturer ) : ?>
						<span class="manufacturer"><?php echo esc_html( $manufacturer ); ?></span>
						<?php endif; ?>
						
						<?php if ( $fuel_type ) : ?>
						<span class="fuel-type"><?php echo esc_html( ucfirst( $fuel_type ) ); ?></span>
						<?php endif; ?>
						
						<?php if ( $transmission_type ) : ?>
						<span class="transmission-type"><?php echo esc_html( $transmission_type ); ?></span>
						<?php endif; ?>
					</div>
					
					<div class="car-taxonomy">
						<?php
						$brands = get_the_terms( get_the_ID(), 'car_brand' );
						if ( $brands && ! is_wp_error( $brands ) ) :
							foreach ( $brands as $brand ) :
						?>
						<span class="brand"><?php echo esc_html( $brand->name ); ?></span>
						<?php
							endforeach;
						endif;
						
						$fuel_types = get_the_terms( get_the_ID(), 'fuel_type' );
						if ( $fuel_types && ! is_wp_error( $fuel_types ) ) :
							foreach ( $fuel_types as $fuel_type ) :
						?>
						<span class="fuel-type"><?php echo esc_html( $fuel_type->name ); ?></span>
						<?php
							endforeach;
						endif;
						?>
					</div>
				</div>
			</div>
			<?php endwhile; ?>
		</div>
		
		<?php else : ?>
		<div class="car-listing-no-results">
			<h3>車両が見つかりません</h3>
			<p>検索条件に一致する車両がありませんでした。</p>
		</div>
		<?php endif; ?>
		<?php
		wp_reset_postdata();
	}

	/**
	 * Render truck search results HTML.
	 *
	 * @since 1.0.0
	 * @param WP_Query $trucks_query The query object.
	 */
	private function render_truck_search_results( $trucks_query ) {
		?>
		<?php if ( $trucks_query->have_posts() ) : ?>
		<div class="results-header">
			<div class="results-count">
				検索結果: <?php echo esc_html( $trucks_query->found_posts ); ?>件
			</div>
		</div>

		<div class="truck-grid">
			<?php while ( $trucks_query->have_posts() ) : $trucks_query->the_post(); ?>
			<div class="truck-card">
				<div class="truck-image">
					<?php if ( has_post_thumbnail() ) : ?>
						<?php the_post_thumbnail( 'medium', array( 'loading' => 'lazy' ) ); ?>
					<?php else : ?>
						<div class="no-image">画像なし</div>
					<?php endif; ?>
				</div>
				
				<div class="truck-info">
					<h3 class="truck-title">
						<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
					</h3>
					
					<div class="truck-specs">
						<?php
						$truck_class = get_post_meta( get_the_ID(), '_truck_class', true );
						$truck_manufacturer = get_post_meta( get_the_ID(), '_truck_manufacturer', true );
						$truck_body_type = get_post_meta( get_the_ID(), '_truck_body_type', true );
						$truck_payload_capacity = get_post_meta( get_the_ID(), '_truck_payload_capacity', true );
						$vehicle_model = get_post_meta( get_the_ID(), '_vehicle_model', true );
						$transmission_type = get_post_meta( get_the_ID(), '_car_transmission_type', true );
						
						if ( $truck_class ) :
						?>
						<span class="truck-class"><?php echo esc_html( $truck_class ); ?></span>
						<?php endif; ?>
						
						<?php if ( $truck_manufacturer ) : ?>
						<span class="truck-manufacturer"><?php echo esc_html( $truck_manufacturer ); ?></span>
						<?php endif; ?>
						
						<?php if ( $truck_body_type ) : ?>
						<span class="body-type"><?php echo esc_html( $truck_body_type ); ?></span>
						<?php endif; ?>
						
						<?php if ( $truck_payload_capacity ) : ?>
						<span class="payload"><?php echo esc_html( $truck_payload_capacity ); ?></span>
						<?php endif; ?>
						
						<?php if ( $vehicle_model ) : ?>
						<span class="vehicle-model"><?php echo esc_html( $vehicle_model ); ?></span>
						<?php endif; ?>
						
						<?php if ( $transmission_type ) : ?>
						<span class="transmission-type" data-type="<?php echo esc_attr( $transmission_type ); ?>"><?php echo esc_html( $transmission_type ); ?></span>
						<?php endif; ?>
					</div>
					
					<?php
					$price = get_post_meta( get_the_ID(), '_car_price', true );
					if ( $price ) :
					?>
					<div class="truck-price">¥<?php echo esc_html( number_format( $price ) ); ?></div>
					<?php endif; ?>
					
					<a href="<?php the_permalink(); ?>" class="view-details">詳細を見る</a>
				</div>
			</div>
			<?php endwhile; ?>
		</div>
		
		<?php else : ?>
		<div class="no-results">
			<h3>該当するトラックが見つかりませんでした</h3>
			<p>検索条件を変更してもう一度お試しください。</p>
		</div>
		<?php endif; ?>
		<?php
		wp_reset_postdata();
	}
}