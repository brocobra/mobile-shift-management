<?php
/**
 * Vehicle information meta box template
 *
 * @package CarListingPlugin
 * @since   1.0.0
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

$meta_fields = $this->get_car_meta_fields();
$vehicle_fields = array_filter( $meta_fields, function( $field ) {
	return $field['section'] === 'vehicle';
});
?>

<div class="car-meta-box-content">
	<table class="form-table">
		<?php foreach ( $vehicle_fields as $field_key => $field_config ) : ?>
		<?php $value = get_post_meta( $post->ID, $field_key, true ); ?>
		<tr>
			<th scope="row">
				<label for="<?php echo esc_attr( $field_key ); ?>">
					<?php echo esc_html( $field_config['label'] ); ?>
					<?php if ( isset( $field_config['required'] ) && $field_config['required'] ) : ?>
					<span class="required">*</span>
					<?php endif; ?>
				</label>
			</th>
			<td>
				<?php if ( $field_config['type'] === 'select' && isset( $field_config['options'] ) ) : ?>
				<select name="<?php echo esc_attr( $field_key ); ?>" id="<?php echo esc_attr( $field_key ); ?>" class="regular-text">
					<?php foreach ( $field_config['options'] as $option_value => $option_label ) : ?>
					<option value="<?php echo esc_attr( $option_value ); ?>" <?php selected( $value, $option_value ); ?>>
						<?php echo esc_html( $option_label ); ?>
					</option>
					<?php endforeach; ?>
				</select>
				<?php elseif ( $field_config['type'] === 'textarea' ) : ?>
				<textarea name="<?php echo esc_attr( $field_key ); ?>" id="<?php echo esc_attr( $field_key ); ?>" class="large-text" rows="3"><?php echo esc_textarea( $value ); ?></textarea>
				<?php elseif ( $field_config['type'] === 'number' ) : ?>
				<input type="number" name="<?php echo esc_attr( $field_key ); ?>" id="<?php echo esc_attr( $field_key ); ?>" value="<?php echo esc_attr( $value ); ?>" class="regular-text" step="0.01" min="0">
				<?php elseif ( $field_config['type'] === 'date' ) : ?>
				<input type="date" name="<?php echo esc_attr( $field_key ); ?>" id="<?php echo esc_attr( $field_key ); ?>" value="<?php echo esc_attr( $value ); ?>" class="regular-text">
				<?php else : ?>
				<input type="text" name="<?php echo esc_attr( $field_key ); ?>" id="<?php echo esc_attr( $field_key ); ?>" value="<?php echo esc_attr( $value ); ?>" class="regular-text">
				<?php endif; ?>
				
				<?php if ( isset( $field_config['description'] ) ) : ?>
				<p class="description"><?php echo esc_html( $field_config['description'] ); ?></p>
				<?php endif; ?>
			</td>
		</tr>
		<?php endforeach; ?>
	</table>
</div>