<?php
/**
 * Truck-specific information meta box template
 *
 * @package CarListingPlugin
 * @since   1.0.0
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

// Get current values
$truck_class = get_post_meta( $post->ID, '_truck_class', true );
$truck_manufacturer = get_post_meta( $post->ID, '_truck_manufacturer', true );
$truck_body_type = get_post_meta( $post->ID, '_truck_body_type', true );
$truck_payload_capacity = get_post_meta( $post->ID, '_truck_payload_capacity', true );
$vehicle_model = get_post_meta( $post->ID, '_vehicle_model', true );
?>

<div class="truck-info-meta-box">
	<div id="truck-validation-messages" class="notice notice-error" style="display: none;">
		<p id="truck-validation-text"></p>
	</div>
	<table class="form-table">
		<tr>
			<th scope="row"><label for="truck_class">トラッククラス</label></th>
			<td>
				<select id="truck_class" name="_truck_class" class="regular-text">
					<option value="">選択してください...</option>
					<option value="小型" <?php selected( $truck_class, '小型' ); ?>>小型</option>
					<option value="中型" <?php selected( $truck_class, '中型' ); ?>>中型</option>
					<option value="大型" <?php selected( $truck_class, '大型' ); ?>>大型</option>
					<option value="その他" <?php selected( $truck_class, 'その他' ); ?>>その他</option>
				</select>
				<p class="description">トラックのサイズクラスを選択してください。</p>
			</td>
		</tr>
		<tr>
			<th scope="row"><label for="truck_manufacturer">トラックメーカー</label></th>
			<td>
				<select id="truck_manufacturer" name="_truck_manufacturer" class="regular-text">
					<option value="">選択してください...</option>
					<option value="日野" <?php selected( $truck_manufacturer, '日野' ); ?>>日野</option>
					<option value="いすゞ" <?php selected( $truck_manufacturer, 'いすゞ' ); ?>>いすゞ</option>
					<option value="三菱ふそう" <?php selected( $truck_manufacturer, '三菱ふそう' ); ?>>三菱ふそう</option>
					<option value="トヨタ" <?php selected( $truck_manufacturer, 'トヨタ' ); ?>>トヨタ</option>
					<option value="UDトラックス" <?php selected( $truck_manufacturer, 'UDトラックス' ); ?>>UDトラックス</option>
					<option value="その他" <?php selected( $truck_manufacturer, 'その他' ); ?>>その他</option>
				</select>
				<p class="description">トラックのメーカーを選択してください。</p>
			</td>
		</tr>
		<tr>
			<th scope="row"><label for="truck_body_type">ボディ形状</label></th>
			<td>
				<select id="truck_body_type" name="_truck_body_type" class="regular-text">
					<option value="">選択してください...</option>
					<option value="ウイング" <?php selected( $truck_body_type, 'ウイング' ); ?>>ウイング</option>
					<option value="バン" <?php selected( $truck_body_type, 'バン' ); ?>>バン</option>
					<option value="冷凍・保冷車" <?php selected( $truck_body_type, '冷凍・保冷車' ); ?>>冷凍・保冷車</option>
					<option value="平ボデ" <?php selected( $truck_body_type, '平ボデ' ); ?>>平ボデ</option>
					<option value="クレーン車" <?php selected( $truck_body_type, 'クレーン車' ); ?>>クレーン車</option>
					<option value="ダンプ・ミキサー" <?php selected( $truck_body_type, 'ダンプ・ミキサー' ); ?>>ダンプ・ミキサー</option>
					<option value="タンクローリー" <?php selected( $truck_body_type, 'タンクローリー' ); ?>>タンクローリー</option>
					<option value="トラクタ・トレーラー" <?php selected( $truck_body_type, 'トラクタ・トレーラー' ); ?>>トラクタ・トレーラー</option>
					<option value="重機運搬車" <?php selected( $truck_body_type, '重機運搬車' ); ?>>重機運搬車</option>
					<option value="その他" <?php selected( $truck_body_type, 'その他' ); ?>>その他</option>
				</select>
				<p class="description">トラックのボディ形状を選択してください。</p>
			</td>
		</tr>
		<tr>
			<th scope="row"><label for="truck_payload_capacity">積載量</label></th>
			<td>
				<select id="truck_payload_capacity" name="_truck_payload_capacity" class="regular-text">
					<option value="">選択してください...</option>
					<option value="～3.5トン未満" <?php selected( $truck_payload_capacity, '～3.5トン未満' ); ?>>～3.5トン未満</option>
					<option value="3.5～5トン未満" <?php selected( $truck_payload_capacity, '3.5～5トン未満' ); ?>>3.5～5トン未満</option>
					<option value="その他" <?php selected( $truck_payload_capacity, 'その他' ); ?>>その他</option>
				</select>
				<p class="description">トラックの積載量範囲を選択してください。</p>
			</td>
		</tr>
		<tr>
			<th scope="row"><label for="vehicle_model">車両形式</label></th>
			<td>
				<input type="text" id="vehicle_model" name="_vehicle_model" value="<?php echo esc_attr( $vehicle_model ); ?>" class="regular-text" placeholder="例: KC-FH1JXBA">
				<p class="description">トラックの車両形式（型式）を入力してください。</p>
			</td>
		</tr>
	</table>
</div>

<style>
.truck-info-meta-box .form-table th {
	width: 200px;
	padding: 15px 10px 15px 0;
}

.truck-info-meta-box .form-table td {
	padding: 15px 10px;
}

.truck-info-meta-box .regular-text {
	width: 100%;
	max-width: 300px;
}

.truck-info-meta-box .description {
	margin-top: 5px;
	font-style: italic;
	color: #666;
}

.truck-info-meta-box .field-error {
	border-color: #dc3232 !important;
	box-shadow: 0 0 2px rgba(220, 50, 50, 0.8);
}

.truck-info-meta-box .field-warning {
	border-color: #ffb900 !important;
	box-shadow: 0 0 2px rgba(255, 185, 0, 0.8);
}

.truck-info-meta-box .notice {
	margin: 10px 0;
	padding: 10px;
}
</style>

<script>
jQuery(document).ready(function($) {
	// トラック情報のバリデーション
	function validateTruckInfo() {
		var isValid = true;
		var errorMessages = [];
		
		// 必須フィールドのチェック
		var requiredFields = {
			'_truck_class': 'トラッククラス',
			'_truck_manufacturer': 'トラックメーカー',
			'_truck_body_type': 'ボディ形状',
			'_truck_payload_capacity': '積載量'
		};
		
		// 推奨フィールドのチェック（必須ではないが入力を推奨）
		var recommendedFields = {
			'_vehicle_model': '車両形式'
		};
		
		$.each(requiredFields, function(fieldName, fieldLabel) {
			var field = $('select[name="' + fieldName + '"]');
			var value = field.val();
			
			// エラースタイルをリセット
			field.removeClass('field-error');
			
			if (!value || value === '') {
				field.addClass('field-error');
				errorMessages.push(fieldLabel + 'を選択してください。');
				isValid = false;
			}
		});
		
		// 推奨フィールドのチェック（警告のみ）
		$.each(recommendedFields, function(fieldName, fieldLabel) {
			var field = $('input[name="' + fieldName + '"]');
			var value = field.val();
			
			// エラースタイルをリセット
			field.removeClass('field-warning');
			
			if (!value || value.trim() === '') {
				field.addClass('field-warning');
				// 警告メッセージは表示するが、送信は阻止しない
			}
		});
		
		// エラーメッセージの表示
		if (!isValid) {
			$('#truck-validation-text').html(errorMessages.join('<br>'));
			$('#truck-validation-messages').show();
		} else {
			$('#truck-validation-messages').hide();
		}
		
		return isValid;
	}
	
	// フォーム送信時のバリデーション
	$('#post').on('submit', function(e) {
		// トラック投稿タイプの場合のみバリデーション実行
		if ($('#post_type').val() === 'car' && $('.truck-info-meta-box').length > 0) {
			if (!validateTruckInfo()) {
				e.preventDefault();
				$('html, body').animate({
					scrollTop: $('.truck-info-meta-box').offset().top - 100
				}, 500);
				return false;
			}
		}
	});
	
	// リアルタイムバリデーション
	$('.truck-info-meta-box select, .truck-info-meta-box input[type="text"]').on('change input', function() {
		$(this).removeClass('field-error field-warning');
		
		// 全必須フィールドが入力されている場合はエラーメッセージを非表示
		var allFilled = true;
		$('.truck-info-meta-box select').each(function() {
			if (!$(this).val()) {
				allFilled = false;
				return false;
			}
		});
		
		if (allFilled) {
			$('#truck-validation-messages').hide();
		}
	});
});
</script>