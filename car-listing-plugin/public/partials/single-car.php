<?php
/**
 * Single car page template
 *
 * @package CarListingPlugin
 * @since   1.0.0
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

get_header(); ?>

<div class="car-single-container">
	<?php while ( have_posts() ) : the_post(); ?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'car-single' ); ?>>
		<header class="car-single-header">
			<h1 class="car-single-title"><?php the_title(); ?></h1>
			
			<div class="car-single-meta">
				<?php
				// Try different possible price field names
				$price = get_post_meta( get_the_ID(), '_car_price', true );
				if ( empty( $price ) ) {
					$price = get_post_meta( get_the_ID(), '_price', true );
				}
				if ( empty( $price ) ) {
					$price = get_post_meta( get_the_ID(), 'price', true );
				}
				
				// Get key vehicle info for header
				$year = get_post_meta( get_the_ID(), '_car_year', true );
				$mileage = get_post_meta( get_the_ID(), '_car_mileage', true );
				$truck_class = get_post_meta( get_the_ID(), '_truck_class', true );
				$truck_manufacturer = get_post_meta( get_the_ID(), '_truck_manufacturer', true );
				$drive_type = get_post_meta( get_the_ID(), '_drive_type', true );
				?>
				
				<table class="car-details-table-2col car-meta-table">
					<tbody>
						<?php 
						$meta_items = array();
						if ( $price ) $meta_items['price'] = array('label' => '価格', 'value' => '¥' . number_format( $price ));
						if ( $year ) $meta_items['year'] = array('label' => '年式', 'value' => $year . '年');
						if ( $mileage ) $meta_items['mileage'] = array('label' => '走行距離', 'value' => number_format( $mileage ) . ' km');
						if ( $truck_class ) $meta_items['class'] = array('label' => 'クラス', 'value' => $truck_class);
						if ( $truck_manufacturer ) $meta_items['manufacturer'] = array('label' => 'メーカー', 'value' => $truck_manufacturer);
						if ( $drive_type ) $meta_items['drive_type'] = array('label' => '駆動方式', 'value' => $drive_type);
						
						$item_count = 0;
						foreach ( $meta_items as $key => $item ) : 
							if ( $item_count % 2 === 0 ) echo '<tr>';
						?>
							<th><?php echo esc_html( $item['label'] ); ?></th>
							<td class="<?php echo $key === 'price' ? 'price-value' : ''; ?>"><?php echo esc_html( $item['value'] ); ?></td>
						<?php 
							$item_count++;
							if ( $item_count % 2 === 0 ) echo '</tr>';
						endforeach; 
						// Close row if odd number of items
						if ( $item_count % 2 !== 0 ) echo '<td></td><td></td></tr>';
						?>
					</tbody>
				</table>
			</div>
		</header>

		<div class="car-single-content">
			<?php
			// Get gallery images
			$gallery_images = get_post_meta( get_the_ID(), '_car_gallery_images', true );
			$gallery_images = $gallery_images ? explode( ',', $gallery_images ) : array();
			$gallery_images = array_filter( $gallery_images );
			?>

			<?php if ( ! empty( $gallery_images ) ) : ?>
			<div class="car-single-gallery">
				<div class="car-main-image">
					<?php 
					// Use custom hero size with responsive attributes for main image
					echo wp_get_attachment_image( $gallery_images[0], 'car-hero', false, array(
						'loading' => 'eager',
						'sizes' => '(max-width: 768px) 100vw, (max-width: 1200px) 70vw, 1200px'
					) ); 
					?>
				</div>
				<?php if ( count( $gallery_images ) > 1 ) : ?>
				<div class="car-gallery-thumbnails">
					<?php foreach ( $gallery_images as $index => $image_id ) : ?>
					<div class="gallery-thumbnail <?php echo $index === 0 ? 'active' : ''; ?>" data-image-id="<?php echo esc_attr( $image_id ); ?>">
						<?php 
						// Use custom gallery thumbnail size for better quality
						echo wp_get_attachment_image( $image_id, 'car-gallery-thumb', false, array(
							'loading' => 'lazy',
							'sizes' => '(max-width: 768px) 80px, 120px'
						) ); 
						?>
					</div>
					<?php endforeach; ?>
				</div>
				<?php endif; ?>
			</div>
			<?php elseif ( has_post_thumbnail() ) : ?>
			<div class="car-single-image">
				<?php the_post_thumbnail( 'large' ); ?>
			</div>
			<?php endif; ?>

			<div class="car-single-details">
				<h2>車両詳細</h2>
				
				<?php
				// Get all meta fields for this car
				$meta_fields = array(
					// Vehicle Information
					'_car_class' => '車両クラス',
					'_car_management_number' => '管理番号',
					'_car_manufacturer' => 'メーカー',
					'_car_year' => '年式',
					'_car_model_type' => '車両型式',
					'_car_chassis_number' => '車体番号',
					'_car_mileage' => '走行距離 (km)',
					'_car_inspection_date' => '車検日',
					'_car_gross_weight' => '車両総重量 (kg)',
					'_car_payload' => '積載量 (kg)',
					'_drive_type' => '駆動方式',
					'_car_recycling_deposit' => 'リサイクル預託金',
					'_car_nox_pm_regulation' => 'NOx・PM規制',
					
					// Engine Information
					'_car_engine_model' => 'エンジン型式',
					'_car_engine_power' => 'エンジン出力 (HP)',
					'_car_fuel_type' => '燃料タイプ',
					'_car_displacement' => '排気量 (cc)',
					'_car_turbo' => 'ターボ',
					'_car_dpr' => 'DPR',
					'_car_urea_scr' => '尿素SCR',
					'_car_intercooler' => 'インタークーラー',
					
					// Transmission Information
					'_car_transmission' => 'トランスミッション',
					'_car_drive_system' => '駆動方式',
					
					// Body Information
					'_car_body_length' => 'ボディ長 (mm)',
					'_car_body_width' => 'ボディ幅 (mm)',
					'_car_body_height' => 'ボディ高 (mm)',
					'_car_inner_length' => '内寸長 (mm)',
					'_car_inner_width' => '内寸幅 (mm)',
					'_car_inner_height' => '内寸高 (mm)',
					'_car_floor_load' => '床面積載 (kg/m²)',
					'_car_body_material' => 'ボディ材質',
					'_car_rear_door_type' => 'リアドア形式',
					'_car_side_door' => 'サイドドア',
					
					// Warranty Information
					'_car_warranty_engine' => 'エンジン保証',
					'_car_warranty_mission' => 'ミッション保証',
					'_car_warranty_period' => '保証期間',
					'_car_warranty_mileage' => '保証走行距離',
					'_car_maintenance_record' => '整備記録',
					'_car_accident_history' => '事故歴',
					
					// Truck-specific Information
					'_truck_class' => 'クラス',
					'_truck_manufacturer' => 'メーカー',
					'_truck_body_type' => 'ボディ形状',
					'_truck_payload_capacity' => '積載量',
					'_vehicle_model' => '車両形式',
					
					// Superstructure Information
					'_vehicle_length' => '車両全長 (mm)',
					'_vehicle_width' => '車両全幅 (mm)',
					'_vehicle_height' => '車両全高 (mm)',
					'_interior_length' => '内寸全長 (mm)',
					'_interior_width' => '内寸全幅 (mm)',
					'_interior_height' => '内寸全高 (mm)',
					'_superstructure_manufacturer' => '上物メーカー',
					'_superstructure_model' => '上物型式'
				);
				
				// Group fields by section
				$sections = array(
					'vehicle' => array(
						'title' => '車両基本情報',
						'fields' => array(
							'_car_management_number', '_truck_manufacturer', '_truck_class', '_truck_body_type',
							'_car_year', '_car_model_type', '_drive_type', '_car_chassis_number', '_car_mileage', '_car_inspection_date',
							'_car_gross_weight', '_car_payload', '_car_recycling_deposit', '_car_nox_pm_regulation',
							'_truck_payload_capacity'
						)
					),

					'engine' => array(
						'title' => 'エンジン情報',
						'fields' => array(
							'_car_engine_model', '_car_engine_power', '_car_fuel_type', '_car_displacement',
							'_car_turbo', '_car_dpr', '_car_urea_scr', '_car_intercooler'
						)
					),
					'superstructure' => array(
						'title' => '上物詳細情報',
						'fields' => array(
							'_vehicle_length', '_vehicle_width', '_vehicle_height',
							'_interior_length', '_interior_width', '_interior_height',
							'_superstructure_manufacturer', '_superstructure_model'
						)
					),
					'body' => array(
						'title' => 'ボディ情報',
						'fields' => array(
							'_car_body_length', '_car_body_width', '_car_body_height',
							'_car_inner_length', '_car_inner_width', '_car_inner_height',
							'_car_floor_load', '_car_body_material', '_car_rear_door_type', '_car_side_door'
						)
					),
					'warranty' => array(
						'title' => '保証・整備情報',
						'fields' => array(
							'_car_warranty_engine', '_car_warranty_mission', '_car_warranty_period',
							'_car_warranty_mileage', '_car_maintenance_record', '_car_accident_history'
						)
					)
				);
				
				foreach ( $sections as $section_key => $section ) :
					$has_data = false;
					$section_data = array();
					
					// Check if section has any data
					foreach ( $section['fields'] as $field_key ) {
						$value = get_post_meta( get_the_ID(), $field_key, true );
						if ( ! empty( $value ) ) {
							$has_data = true;
							$section_data[$field_key] = $value;
						}
					}
					
					if ( $has_data ) :
				?>
				<div class="car-details-section">
					<h3><?php echo esc_html( $section['title'] ); ?></h3>
					<?php if ( $section_key === 'superstructure' ) : ?>
					<!-- 上物詳細情報の特別な表示 -->
					<table class="car-details-table car-superstructure-table">
						<tbody>
							<?php
							// 車両寸法の行
							$vehicle_dimensions = array('_vehicle_length', '_vehicle_width', '_vehicle_height');
							$has_vehicle_data = false;
							foreach ( $vehicle_dimensions as $field ) {
								if ( isset( $section_data[$field] ) ) {
									$has_vehicle_data = true;
									break;
								}
							}
							if ( $has_vehicle_data ) :
							?>
							<tr class="dimension-row">
								<th class="dimension-label">車両寸法</th>
								<?php foreach ( $vehicle_dimensions as $field ) : ?>
								<th class="dimension-header"><?php echo str_replace(' (mm)', '', $meta_fields[$field]); ?></th>
								<td class="dimension-value">
									<?php 
									if ( isset( $section_data[$field] ) ) {
										echo esc_html( number_format( $section_data[$field] ) ) . ' mm';
									} else {
										echo '-';
									}
									?>
								</td>
								<?php endforeach; ?>
							</tr>
							<?php endif; ?>
							
							<?php
							// 内寸の行
							$interior_dimensions = array('_interior_length', '_interior_width', '_interior_height');
							$has_interior_data = false;
							foreach ( $interior_dimensions as $field ) {
								if ( isset( $section_data[$field] ) ) {
									$has_interior_data = true;
									break;
								}
							}
							if ( $has_interior_data ) :
							?>
							<tr class="dimension-row">
								<th class="dimension-label">内寸</th>
								<?php foreach ( $interior_dimensions as $field ) : ?>
								<th class="dimension-header"><?php echo str_replace(' (mm)', '', $meta_fields[$field]); ?></th>
								<td class="dimension-value">
									<?php 
									if ( isset( $section_data[$field] ) ) {
										echo esc_html( number_format( $section_data[$field] ) ) . ' mm';
									} else {
										echo '-';
									}
									?>
								</td>
								<?php endforeach; ?>
							</tr>
							<?php endif; ?>
							
							<?php
							// 上物メーカー・型式の行（通常の2列表示）
							$other_fields = array('_superstructure_manufacturer', '_superstructure_model');
							$other_data = array();
							foreach ( $other_fields as $field ) {
								if ( isset( $section_data[$field] ) ) {
									$other_data[$field] = $section_data[$field];
								}
							}
							if ( ! empty( $other_data ) ) :
								$other_fields_array = array_keys( $other_data );
								$total_other_fields = count( $other_fields_array );
								
								for ( $i = 0; $i < $total_other_fields; $i += 2 ) :
									$field1_key = $other_fields_array[$i];
									$field1_value = $other_data[$field1_key];
									$field2_key = isset( $other_fields_array[$i + 1] ) ? $other_fields_array[$i + 1] : null;
									$field2_value = $field2_key ? $other_data[$field2_key] : null;
							?>
							<tr>
								<th><?php echo esc_html( $meta_fields[$field1_key] ); ?></th>
								<td><?php echo esc_html( $field1_value ); ?></td>
								<?php if ( $field2_key ) : ?>
								<th><?php echo esc_html( $meta_fields[$field2_key] ); ?></th>
								<td><?php echo esc_html( $field2_value ); ?></td>
								<?php else : ?>
								<td></td><td></td>
								<?php endif; ?>
							</tr>
							<?php 
								endfor;
							endif;
							?>
						</tbody>
					</table>
					<?php else : ?>
					<!-- 通常のセクション表示 -->
					<table class="car-details-table">
						<tbody>
							<?php 
							$fields_array = array_keys( $section_data );
							$total_fields = count( $fields_array );
							
							for ( $i = 0; $i < $total_fields; $i += 2 ) :
								$field1_key = $fields_array[$i];
								$field1_value = $section_data[$field1_key];
								$field2_key = isset( $fields_array[$i + 1] ) ? $fields_array[$i + 1] : null;
								$field2_value = $field2_key ? $section_data[$field2_key] : null;
							?>
							<tr>
								<th><?php echo esc_html( $meta_fields[$field1_key] ); ?></th>
								<td>
									<?php
									// Format specific field types
									switch ( $field1_key ) {
										case '_car_mileage':
										case '_car_gross_weight':
										case '_car_payload':
										case '_car_engine_power':
										case '_car_displacement':
										case '_car_body_length':
										case '_car_body_width':
										case '_car_body_height':
										case '_car_inner_length':
										case '_car_inner_width':
										case '_car_inner_height':
										case '_car_floor_load':
										case '_vehicle_length':
										case '_vehicle_width':
										case '_vehicle_height':
										case '_interior_length':
										case '_interior_width':
										case '_interior_height':
											echo esc_html( number_format( $field1_value ) );
											break;
										case '_car_inspection_date':
											echo esc_html( date( 'Y年m月d日', strtotime( $field1_value ) ) );
											break;
										case '_car_year':
											echo esc_html( $field1_value ) . '年';
											break;
										default:
											echo esc_html( $field1_value );
											break;
									}
									?>
								</td>
								<?php if ( $field2_key ) : ?>
								<th><?php echo esc_html( $meta_fields[$field2_key] ); ?></th>
								<td>
									<?php
									// Format specific field types
									switch ( $field2_key ) {
										case '_car_mileage':
										case '_car_gross_weight':
										case '_car_payload':
										case '_car_engine_power':
										case '_car_displacement':
										case '_car_body_length':
										case '_car_body_width':
										case '_car_body_height':
										case '_car_inner_length':
										case '_car_inner_width':
										case '_car_inner_height':
										case '_car_floor_load':
										case '_vehicle_length':
										case '_vehicle_width':
										case '_vehicle_height':
										case '_interior_length':
										case '_interior_width':
										case '_interior_height':
											echo esc_html( number_format( $field2_value ) );
											break;
										case '_car_inspection_date':
											echo esc_html( date( 'Y年m月d日', strtotime( $field2_value ) ) );
											break;
										case '_car_year':
											echo esc_html( $field2_value ) . '年';
											break;
										default:
											echo esc_html( $field2_value );
											break;
									}
									?>
								</td>
								<?php else : ?>
								<th></th>
								<td></td>
								<?php endif; ?>
							</tr>
							<?php endfor; ?>
						</tbody>
					</table>
					<?php endif; ?>
				</div>
				<?php 
					endif;
				endforeach; 
				?>


			</div>

			<?php if ( get_the_content() ) : ?>
			<div class="car-single-description">
				<h2>説明</h2>
				<?php the_content(); ?>
			</div>
			<?php endif; ?>
		</div>
	</article>
	<?php endwhile; ?>
</div>

<style>
.car-single-container {
	max-width: 1200px;
	margin: 0 auto;
	padding: 20px;
}

.car-single-header {
	margin-bottom: 30px;
}

.car-single-title {
	font-size: 32px;
	margin-bottom: 15px;
}

.car-meta-table {
	margin: 20px 0;
}

.car-meta-table .price-value {
	font-size: 20px;
	color: #2d5a2d;
	font-weight: bold;
}

.car-single-image {
	margin-bottom: 30px;
}

.car-single-image img {
	width: 100%;
	height: auto;
	border-radius: 8px;
}

.car-single-gallery {
	margin-bottom: 30px;
}

.car-main-image {
	margin-bottom: 15px;
}

.car-main-image img {
	width: 100%;
	height: auto;
	max-height: 500px;
	object-fit: cover;
	border-radius: 8px;
}

.car-gallery-thumbnails {
	display: grid;
	grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
	gap: 10px;
	max-height: 200px;
	overflow-y: auto;
}

.gallery-thumbnail {
	cursor: pointer;
	border: 2px solid transparent;
	border-radius: 4px;
	overflow: hidden;
	transition: all 0.3s ease;
}

.gallery-thumbnail:hover,
.gallery-thumbnail.active {
	border-color: #0073aa;
}

.gallery-thumbnail img {
	width: 100%;
	height: 60px;
	object-fit: cover;
	display: block;
}

.car-details-section {
	margin: 30px 0;
	background: #fff;
	border-radius: 8px;
	box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
	overflow: hidden;
}

.car-details-section h3 {
	background: #f8f9fa;
	margin: 0;
	padding: 15px 20px;
	border-bottom: 1px solid #dee2e6;
	font-size: 18px;
	font-weight: 600;
	color: #495057;
}

.car-details-table-2col {
	width: 100%;
	border-collapse: collapse;
	margin: 0;
}

.car-details-table-2col th,
.car-details-table-2col td {
	padding: 12px 15px;
	text-align: left;
	border-bottom: 1px solid #dee2e6;
}

.car-details-table-2col th {
	background: #f8f9fa;
	font-weight: 600;
	color: #495057;
	width: 25%;
	white-space: nowrap;
}

.car-details-table-2col td {
	color: #212529;
	font-weight: 500;
	width: 25%;
}

.car-details-table-2col tr:last-child th,
.car-details-table-2col tr:last-child td {
	border-bottom: none;
}

.car-details-table-2col tr:hover {
	background: #f8f9fa;
}



.car-single-description {
	margin-top: 30px;
	padding-top: 30px;
	border-top: 1px solid #dee2e6;
}

@media (max-width: 768px) {
	.car-single-container {
		padding: 10px;
	}
	
	.car-single-title {
		font-size: 24px;
	}
	
	.car-details-table-2col th,
	.car-details-table-2col td {
		padding: 8px 12px;
		font-size: 14px;
		display: block;
		width: 100%;
	}
	
	.car-details-table-2col th {
		font-size: 13px;
		background: #e9ecef;
		border-bottom: none;
		padding-bottom: 4px;
	}
	
	.car-details-table-2col td {
		padding-top: 4px;
		padding-bottom: 12px;
		border-bottom: 1px solid #dee2e6;
		margin-bottom: 8px;
	}
	
	.car-details-section h3 {
		padding: 12px 15px;
		font-size: 16px;
	}
}
</style>

<?php get_footer(); ?>