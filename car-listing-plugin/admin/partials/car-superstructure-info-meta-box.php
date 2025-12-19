<?php
/**
 * Superstructure information meta box template
 *
 * @package CarListingPlugin
 * @since   1.0.0
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

// Get current values
$vehicle_length = get_post_meta( $post->ID, '_vehicle_length', true );
$vehicle_width = get_post_meta( $post->ID, '_vehicle_width', true );
$vehicle_height = get_post_meta( $post->ID, '_vehicle_height', true );
$interior_length = get_post_meta( $post->ID, '_interior_length', true );
$interior_width = get_post_meta( $post->ID, '_interior_width', true );
$interior_height = get_post_meta( $post->ID, '_interior_height', true );
$superstructure_manufacturer = get_post_meta( $post->ID, '_superstructure_manufacturer', true );
$superstructure_model = get_post_meta( $post->ID, '_superstructure_model', true );
?>

<div class="superstructure-info-meta-box">
	<div id="superstructure-validation-messages" class="notice notice-error" style="display: none;">
		<p id="superstructure-validation-text"></p>
	</div>
	
	<table class="form-table">
		<tr>
			<th colspan="2" class="section-header">車両寸法</th>
		</tr>
		<tr>
			<th scope="row"><label for="vehicle_length">車両全長</label></th>
			<td>
				<input type="number" id="vehicle_length" name="_vehicle_length" value="<?php echo esc_attr( $vehicle_length ); ?>" class="regular-text" step="1" min="0" placeholder="例: 4990">
				<span class="unit">mm</span>
				<p class="description">車両の全長をミリメートル単位で入力してください。</p>
			</td>
		</tr>
		<tr>
			<th scope="row"><label for="vehicle_width">車両全幅</label></th>
			<td>
				<input type="number" id="vehicle_width" name="_vehicle_width" value="<?php echo esc_attr( $vehicle_width ); ?>" class="regular-text" step="1" min="0" placeholder="例: 1690">
				<span class="unit">mm</span>
				<p class="description">車両の全幅をミリメートル単位で入力してください。</p>
			</td>
		</tr>
		<tr>
			<th scope="row"><label for="vehicle_height">車両全高</label></th>
			<td>
				<input type="number" id="vehicle_height" name="_vehicle_height" value="<?php echo esc_attr( $vehicle_height ); ?>" class="regular-text" step="1" min="0" placeholder="例: 1980">
				<span class="unit">mm</span>
				<p class="description">車両の全高をミリメートル単位で入力してください。</p>
			</td>
		</tr>
		
		<tr>
			<th colspan="2" class="section-header">内寸</th>
		</tr>
		<tr>
			<th scope="row"><label for="interior_length">内寸全長</label></th>
			<td>
				<input type="number" id="interior_length" name="_interior_length" value="<?php echo esc_attr( $interior_length ); ?>" class="regular-text" step="1" min="0" placeholder="例: 2040">
				<span class="unit">mm</span>
				<p class="description">荷台・荷室の内寸全長をミリメートル単位で入力してください。</p>
			</td>
		</tr>
		<tr>
			<th scope="row"><label for="interior_width">内寸全幅</label></th>
			<td>
				<input type="number" id="interior_width" name="_interior_width" value="<?php echo esc_attr( $interior_width ); ?>" class="regular-text" step="1" min="0" placeholder="例: 1615">
				<span class="unit">mm</span>
				<p class="description">荷台・荷室の内寸全幅をミリメートル単位で入力してください。</p>
			</td>
		</tr>
		<tr>
			<th scope="row"><label for="interior_height">内寸全高</label></th>
			<td>
				<input type="number" id="interior_height" name="_interior_height" value="<?php echo esc_attr( $interior_height ); ?>" class="regular-text" step="1" min="0" placeholder="例: 380">
				<span class="unit">mm</span>
				<p class="description">荷台・荷室の内寸全高をミリメートル単位で入力してください。</p>
			</td>
		</tr>
		
		<tr>
			<th colspan="2" class="section-header">上物情報</th>
		</tr>
		<tr>
			<th scope="row"><label for="superstructure_manufacturer">上物メーカー</label></th>
			<td>
				<input type="text" id="superstructure_manufacturer" name="_superstructure_manufacturer" value="<?php echo esc_attr( $superstructure_manufacturer ); ?>" class="regular-text" placeholder="例: 新明和工業">
				<p class="description">上物（ボディ）のメーカー名を入力してください。</p>
			</td>
		</tr>
		<tr>
			<th scope="row"><label for="superstructure_model">上物型式</label></th>
			<td>
				<input type="text" id="superstructure_model" name="_superstructure_model" value="<?php echo esc_attr( $superstructure_model ); ?>" class="regular-text" placeholder="例: G-PX10A">
				<p class="description">上物（ボディ）の型式を入力してください。</p>
			</td>
		</tr>
	</table>
</div>

<style>
.superstructure-info-meta-box .form-table th {
	width: 200px;
	padding: 15px 10px 15px 0;
}

.superstructure-info-meta-box .form-table td {
	padding: 15px 10px;
}

.superstructure-info-meta-box .regular-text {
	width: 200px;
}

.superstructure-info-meta-box .unit {
	margin-left: 5px;
	color: #666;
	font-weight: normal;
}

.superstructure-info-meta-box .description {
	margin-top: 5px;
	font-style: italic;
	color: #666;
}

.superstructure-info-meta-box .section-header {
	background-color: #f1f1f1;
	font-weight: bold;
	text-align: center;
	padding: 10px;
	border-bottom: 1px solid #ddd;
}

.superstructure-info-meta-box .field-error {
	border-color: #dc3232 !important;
	box-shadow: 0 0 2px rgba(220, 50, 50, 0.8);
}

.superstructure-info-meta-box .field-warning {
	border-color: #ffb900 !important;
	box-shadow: 0 0 2px rgba(255, 185, 0, 0.8);
}

.superstructure-info-meta-box .notice {
	margin: 10px 0;
	padding: 10px;
}
</style>

<script>
jQuery(document).ready(function($) {
	// 数値入力のバリデーション
	function validateNumericInput(input) {
		var value = input.val();
		var isValid = true;
		
		// 空値は許可
		if (value === '') {
			return true;
		}
		
		// 数値チェック
		if (isNaN(value) || value < 0) {
			isValid = false;
		}
		
		// 整数チェック（小数点は不許可）
		if (value.indexOf('.') !== -1) {
			isValid = false;
		}
		
		return isValid;
	}
	
	// リアルタイムバリデーション
	$('.superstructure-info-meta-box input[type="number"]').on('input blur', function() {
		var $input = $(this);
		$input.removeClass('field-error field-warning');
		
		if (!validateNumericInput($input)) {
			$input.addClass('field-error');
		}
	});
	
	// フォーム送信時のバリデーション
	$('#post').on('submit', function(e) {
		var hasError = false;
		var errorMessages = [];
		
		// 数値フィールドのバリデーション
		$('.superstructure-info-meta-box input[type="number"]').each(function() {
			var $input = $(this);
			var fieldLabel = $input.closest('tr').find('label').text();
			
			$input.removeClass('field-error');
			
			if (!validateNumericInput($input)) {
				$input.addClass('field-error');
				errorMessages.push(fieldLabel + 'には正の整数を入力してください。');
				hasError = true;
			}
		});
		
		// エラーがある場合は送信を阻止
		if (hasError) {
			e.preventDefault();
			$('#superstructure-validation-text').html(errorMessages.join('<br>'));
			$('#superstructure-validation-messages').show();
			
			// エラー箇所にスクロール
			$('html, body').animate({
				scrollTop: $('.superstructure-info-meta-box').offset().top - 100
			}, 500);
			
			return false;
		} else {
			$('#superstructure-validation-messages').hide();
		}
	});
	
	// 入力時にエラーメッセージを非表示
	$('.superstructure-info-meta-box input').on('input', function() {
		$('#superstructure-validation-messages').hide();
	});
});
</script>