<?php
/**
 * Car listing shortcode display template
 *
 * @package CarListingPlugin
 * @since   1.0.0
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

// Get cars based on shortcode attributes
$query_args = array(
	'post_type'      => 'car',
	'post_status'    => 'publish',
	'posts_per_page' => intval( $atts['limit'] ),
	'meta_query'     => array(),
	'tax_query'      => array(),
);

// Add brand filter if specified
if ( ! empty( $atts['brand'] ) ) {
	$brands = explode( ',', $atts['brand'] );
	$query_args['tax_query'][] = array(
		'taxonomy' => 'car_brand',
		'field'    => 'slug',
		'terms'    => array_map( 'trim', $brands ),
	);
}

// Add fuel type filter if specified
if ( ! empty( $atts['fuel_type'] ) ) {
	$fuel_types = explode( ',', $atts['fuel_type'] );
	$query_args['tax_query'][] = array(
		'taxonomy' => 'fuel_type',
		'field'    => 'slug',
		'terms'    => array_map( 'trim', $fuel_types ),
	);
}

// Add price filters if specified
if ( ! empty( $atts['price_min'] ) || ! empty( $atts['price_max'] ) ) {
	$price_query = array(
		'key'     => '_car_price',
		'type'    => 'NUMERIC',
		'compare' => 'BETWEEN',
	);
	
	$price_min = ! empty( $atts['price_min'] ) ? intval( $atts['price_min'] ) : 0;
	$price_max = ! empty( $atts['price_max'] ) ? intval( $atts['price_max'] ) : 999999999;
	
	$price_query['value'] = array( $price_min, $price_max );
	$query_args['meta_query'][] = $price_query;
}

$cars_query = new WP_Query( $query_args );
?>

<div class="car-listing-container">
	<?php if ( $atts['search'] === 'true' || $atts['filters'] === 'true' ) : ?>
	<div class="car-listing-filters">
		<h3 class="search-title">車両を絞り込む</h3>
		
		<form class="car-search-form" id="car-search-form">
			<div class="search-form-row">
				<!-- 左列：基本情報 -->
				<div class="search-form-column">
					<div class="form-group">
						<label for="car-class-filter" class="form-label">クラス</label>
						<select id="car-class-filter" class="form-control car-class-filter">
							<option value="">すべて</option>
							<option value="kei">軽自動車</option>
							<option value="compact">コンパクトカー</option>
							<option value="standard">普通車</option>
							<option value="luxury">高級車</option>
							<option value="commercial">商用車</option>
						</select>
					</div>
					
					<div class="form-group">
						<label for="car-management-number" class="form-label">管理番号</label>
						<input type="text" id="car-management-number" class="form-control car-management-number" placeholder="管理番号を入力">
						<span class="form-helper">を含む</span>
					</div>
					
					<div class="form-group">
						<label for="car-model-type" class="form-label">車両型式</label>
						<input type="text" id="car-model-type" class="form-control car-model-type" placeholder="車両型式を入力">
						<span class="form-helper">を含む</span>
					</div>
					
					<div class="form-group">
						<label for="car-brand-filter" class="form-label">メーカー</label>
						<select id="car-brand-filter" class="form-control car-brand-filter">
							<option value="">すべて</option>
							<?php
							$brands = get_terms( array(
								'taxonomy'   => 'car_brand',
								'hide_empty' => true,
							) );
							foreach ( $brands as $brand ) :
							?>
							<option value="<?php echo esc_attr( $brand->slug ); ?>"><?php echo esc_html( $brand->name ); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
				</div>
				
				<!-- 右列：詳細条件 -->
				<div class="search-form-column">
					<div class="form-group">
						<label for="car-body-shape-filter" class="form-label">ボディ形状</label>
						<select id="car-body-shape-filter" class="form-control car-body-shape-filter">
							<option value="">すべて</option>
							<option value="sedan">セダン</option>
							<option value="hatchback">ハッチバック</option>
							<option value="suv">SUV</option>
							<option value="wagon">ワゴン</option>
							<option value="coupe">クーペ</option>
							<option value="convertible">コンバーチブル</option>
							<option value="van">バン</option>
							<option value="truck">トラック</option>
						</select>
					</div>
					
					<div class="form-group">
						<label for="car-transmission-filter" class="form-label">MT／AT</label>
						<select id="car-transmission-filter" class="form-control car-transmission-filter">
							<option value="">すべて</option>
							<option value="MT">MT（マニュアル）</option>
							<option value="AT">AT（オートマ）</option>
						</select>
					</div>
					
					<div class="form-group">
						<label for="car-displacement-min" class="form-label">排気量</label>
						<div class="displacement-range-inputs">
							<input type="number" id="car-displacement-min" class="form-control car-displacement-min" placeholder="最小" min="0" step="100">
							<span class="range-separator">〜</span>
							<input type="number" id="car-displacement-max" class="form-control car-displacement-max" placeholder="最大" min="0" step="100">
							<span class="unit-label">cc</span>
						</div>
					</div>
					
					<div class="form-group">
						<label for="car-year-from" class="form-label">年式</label>
						<div class="year-range-inputs">
							<select id="car-year-from" class="form-control car-year-from">
								<option value="">選択してください</option>
								<?php
								// Get unique years from car posts
								global $wpdb;
								$years = $wpdb->get_col( "
									SELECT DISTINCT meta_value 
									FROM {$wpdb->postmeta} pm
									INNER JOIN {$wpdb->posts} p ON pm.post_id = p.ID
									WHERE pm.meta_key = '_car_year' 
									AND p.post_type = 'car' 
									AND p.post_status = 'publish'
									AND meta_value != ''
									ORDER BY meta_value ASC
								" );
								foreach ( $years as $year ) :
								?>
								<option value="<?php echo esc_attr( $year ); ?>"><?php echo esc_html( $year ); ?></option>
								<?php endforeach; ?>
							</select>
							<span class="range-separator">〜</span>
							<select id="car-year-to" class="form-control car-year-to">
								<option value="">選択してください</option>
								<?php
								foreach ( array_reverse( $years ) as $year ) :
								?>
								<option value="<?php echo esc_attr( $year ); ?>"><?php echo esc_html( $year ); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>
					
					<div class="form-group">
						<label for="car-keyword-search" class="form-label">ワード検索</label>
						<input type="text" id="car-keyword-search" class="form-control car-keyword-search" placeholder="キーワードを入力">
						<span class="form-helper">を含む</span>
					</div>
				</div>
			</div>
			
			<div class="search-form-actions">
				<button type="button" class="btn btn-primary car-listing-search-button">
					絞り込む
				</button>
				<button type="button" class="btn btn-secondary car-listing-clear-button">
					クリア
				</button>
			</div>
		</form>
	</div>
	<?php endif; ?>

	<div class="car-listing-results">
		<?php if ( $cars_query->have_posts() ) : ?>
		<div class="car-listing-results-header">
			<div class="car-listing-count">
				<?php echo esc_html( $cars_query->found_posts ); ?>件の車両が見つかりました
			</div>
		</div>

		<div class="car-listing-table-container">
			<table class="car-listing-table">
				<thead>
					<tr>
						<th class="col-image">車両画像</th>
						<th class="col-manufacturer">メーカー<br>車両名</th>
						<th class="col-class">クラス<br>ボディ形状</th>
						<th class="col-year">年式<br>走行距離</th>
						<th class="col-location">車検<br>地域</th>
					</tr>
				</thead>
				<tbody>
					<?php while ( $cars_query->have_posts() ) : $cars_query->the_post(); ?>
					<?php
					// Get all meta data
					$price = get_post_meta( get_the_ID(), '_car_price', true );
					$mileage = get_post_meta( get_the_ID(), '_car_mileage', true );
					$year = get_post_meta( get_the_ID(), '_car_year', true );
					$manufacturer = get_post_meta( get_the_ID(), '_car_manufacturer', true );
					$car_class = get_post_meta( get_the_ID(), '_car_class', true );
					$body_shape = get_post_meta( get_the_ID(), '_car_body_shape', true );
					$inspection_date = get_post_meta( get_the_ID(), '_car_inspection_date', true );
					$management_number = get_post_meta( get_the_ID(), '_car_management_number', true );
					$engine_power = get_post_meta( get_the_ID(), '_car_engine_power', true );
					$displacement = get_post_meta( get_the_ID(), '_car_displacement', true );
					
					// Truck specific fields
					$truck_class = get_post_meta( get_the_ID(), '_truck_class', true );
					$truck_manufacturer = get_post_meta( get_the_ID(), '_truck_manufacturer', true );
					$truck_body_type = get_post_meta( get_the_ID(), '_truck_body_type', true );
					
					// Use truck data if available, otherwise use car data
					$display_manufacturer = $truck_manufacturer ? $truck_manufacturer : $manufacturer;
					$display_class = $truck_class ? $truck_class : $car_class;
					$display_body = $truck_body_type ? $truck_body_type : $body_shape;
					?>
					<tr class="car-row">
						<td class="col-image">
							<div class="car-image-cell">
								<?php if ( $management_number ) : ?>
								<div class="management-number"><?php echo esc_html( $management_number ); ?></div>
								<?php endif; ?>
								
								<div class="car-image-wrapper">
									<a href="<?php the_permalink(); ?>">
										<?php if ( has_post_thumbnail() ) : ?>
											<?php 
											the_post_thumbnail( 'car-listing-thumb', array( 
												'loading' => 'lazy',
												'alt' => get_the_title()
											) ); 
											?>
										<?php else : ?>
											<?php
											// Try to get first gallery image if no featured image
											$gallery_images = get_post_meta( get_the_ID(), '_car_gallery_images', true );
											$gallery_images = $gallery_images ? explode( ',', $gallery_images ) : array();
											$gallery_images = array_filter( $gallery_images );
											
											if ( ! empty( $gallery_images ) ) :
												echo wp_get_attachment_image( $gallery_images[0], 'car-listing-thumb', false, array(
													'loading' => 'lazy',
													'alt' => get_the_title()
												) );
											else :
											?>
											<div class="no-image">画像なし</div>
											<?php endif; ?>
										<?php endif; ?>
									</a>
								</div>
							</div>
						</td>
						
						<td class="col-manufacturer">
							<div class="manufacturer-cell">
								<?php if ( $display_manufacturer ) : ?>
								<div class="manufacturer"><?php echo esc_html( $display_manufacturer ); ?></div>
								<?php endif; ?>
								<div class="vehicle-name">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</div>
								<?php if ( $price ) : ?>
								<div class="price-info">
									<?php if ( strpos( get_the_title(), 'お買得' ) !== false ) : ?>
									<span class="deal-badge">お買得！</span>
									<?php endif; ?>
									<?php if ( strpos( get_the_title(), '売約' ) !== false ) : ?>
									<span class="sold-badge">売約！</span>
									<?php endif; ?>
									<?php if ( strpos( get_the_title(), '格安' ) !== false ) : ?>
									<span class="cheap-badge">格安！</span>
									<?php endif; ?>
									<span class="price">¥<?php echo esc_html( number_format( $price ) ); ?></span>
								</div>
								<?php endif; ?>
								<?php if ( $engine_power || $displacement ) : ?>
								<div class="engine-info">
									<?php if ( $engine_power ) : ?>
									<span class="power"><?php echo esc_html( $engine_power ); ?>馬力</span>
									<?php endif; ?>
									<?php if ( $displacement ) : ?>
									<span class="displacement">第<?php echo esc_html( $displacement ); ?>軸</span>
									<?php endif; ?>
								</div>
								<?php endif; ?>
							</div>
						</td>
						
						<td class="col-class">
							<div class="class-cell">
								<?php if ( $display_class ) : ?>
								<div class="vehicle-class"><?php echo esc_html( $display_class ); ?></div>
								<?php endif; ?>
								<?php if ( $display_body ) : ?>
								<div class="body-shape"><?php echo esc_html( $display_body ); ?></div>
								<?php endif; ?>
							</div>
						</td>
						
						<td class="col-year">
							<div class="year-cell">
								<?php if ( $year ) : ?>
								<div class="year"><?php echo esc_html( $year ); ?>年</div>
								<?php endif; ?>
								<?php if ( $mileage ) : ?>
								<div class="mileage"><?php echo esc_html( number_format( $mileage ) ); ?>km</div>
								<?php endif; ?>
							</div>
						</td>
						
						<td class="col-location">
							<div class="location-cell">
								<?php if ( $inspection_date ) : ?>
								<div class="inspection">
									<?php
									$inspection_status = '';
									$current_date = date( 'Y-m-d' );
									if ( $inspection_date < $current_date ) {
										$inspection_status = '抹消';
									} else {
										$inspection_status = '車検付';
									}
									?>
									<span class="inspection-status"><?php echo esc_html( $inspection_status ); ?></span>
								</div>
								<?php endif; ?>
								<div class="location">兵庫県神戸市西区</div>
							</div>
						</td>
					</tr>
					<?php endwhile; ?>
				</tbody>
			</table>
		</div>
		
		<?php if ( $cars_query->max_num_pages > 1 ) : ?>
		<div class="car-listing-pagination">
			<?php
			echo paginate_links( array(
				'total'   => $cars_query->max_num_pages,
				'current' => max( 1, get_query_var( 'paged' ) ),
			) );
			?>
		</div>
		<?php endif; ?>
		
		<?php else : ?>
		<div class="car-listing-no-results">
			<h3>車両が見つかりません</h3>
			<p>検索条件に一致する車両がありませんでした。</p>
		</div>
		<?php endif; ?>
	</div>
</div>

<?php
wp_reset_postdata();
?>