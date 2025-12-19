<?php
/**
 * Truck search form template
 *
 * @package CarListingPlugin
 * @since   1.0.0
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

// Get current search parameters from URL
$current_truck_class = isset( $_GET['truck_class'] ) ? sanitize_text_field( $_GET['truck_class'] ) : '';
$current_truck_manufacturer = isset( $_GET['truck_manufacturer'] ) ? sanitize_text_field( $_GET['truck_manufacturer'] ) : '';
$current_body_type = isset( $_GET['body_type'] ) ? sanitize_text_field( $_GET['body_type'] ) : '';
$current_payload_capacity = isset( $_GET['payload_capacity'] ) ? sanitize_text_field( $_GET['payload_capacity'] ) : '';
$current_vehicle_model = isset( $_GET['vehicle_model'] ) ? sanitize_text_field( $_GET['vehicle_model'] ) : '';
$current_keyword = isset( $_GET['keyword'] ) ? sanitize_text_field( $_GET['keyword'] ) : '';
?>

<div class="truck-search-container">
	<div class="truck-search-form-wrapper">
		<h2 class="search-form-title">トラック検索</h2>
		
		<form id="truck-search-form" class="truck-search-form" method="GET" action="">
			<div class="search-fields-container">
				
				<!-- 左列 -->
				<div class="search-column left-column">
					<!-- トラッククラス -->
					<div class="search-field">
						<label for="truck-class" class="search-label">クラス</label>
						<select id="truck-class" name="truck_class" class="search-select">
							<option value="">すべて</option>
							<option value="小型" <?php selected( $current_truck_class, '小型' ); ?>>小型</option>
							<option value="中型" <?php selected( $current_truck_class, '中型' ); ?>>中型</option>
							<option value="大型" <?php selected( $current_truck_class, '大型' ); ?>>大型</option>
							<option value="その他" <?php selected( $current_truck_class, 'その他' ); ?>>その他</option>
						</select>
					</div>
					
					<!-- メーカー -->
					<div class="search-field">
						<label for="truck-manufacturer" class="search-label">メーカー</label>
						<select id="truck-manufacturer" name="truck_manufacturer" class="search-select">
							<option value="">すべて</option>
							<option value="日野" <?php selected( $current_truck_manufacturer, '日野' ); ?>>日野</option>
							<option value="いすゞ" <?php selected( $current_truck_manufacturer, 'いすゞ' ); ?>>いすゞ</option>
							<option value="三菱ふそう" <?php selected( $current_truck_manufacturer, '三菱ふそう' ); ?>>三菱ふそう</option>
							<option value="UDトラックス" <?php selected( $current_truck_manufacturer, 'UDトラックス' ); ?>>UDトラックス</option>
							<option value="トヨタ" <?php selected( $current_truck_manufacturer, 'トヨタ' ); ?>>トヨタ</option>
							<option value="その他" <?php selected( $current_truck_manufacturer, 'その他' ); ?>>その他</option>
						</select>
					</div>
					
					<!-- 車両形式 -->
					<div class="search-field">
						<label for="vehicle-model" class="search-label">車両形式</label>
						<input type="text" id="vehicle-model" name="vehicle_model" class="search-input" 
							   placeholder="車両形式を入力" value="<?php echo esc_attr( $current_vehicle_model ); ?>">
					</div>
					
					<!-- ワード検索 -->
					<div class="search-field">
						<label for="keyword-search" class="search-label">ワード検索</label>
						<input type="text" id="keyword-search" name="keyword" class="search-input" 
							   placeholder="キーワードを入力" value="<?php echo esc_attr( $current_keyword ); ?>">
					</div>
				</div>
				
				<!-- 右列 -->
				<div class="search-column right-column">
					<!-- ボディ形状 -->
					<div class="search-field">
						<label for="body-type" class="search-label">ボディ形状</label>
						<select id="body-type" name="body_type" class="search-select">
							<option value="">すべて</option>
							<option value="ウイング" <?php selected( $current_body_type, 'ウイング' ); ?>>ウイング</option>
							<option value="バン" <?php selected( $current_body_type, 'バン' ); ?>>バン</option>
							<option value="冷凍・保冷車" <?php selected( $current_body_type, '冷凍・保冷車' ); ?>>冷凍・保冷車</option>
							<option value="平ボデ" <?php selected( $current_body_type, '平ボデ' ); ?>>平ボデ</option>
							<option value="クレーン車" <?php selected( $current_body_type, 'クレーン車' ); ?>>クレーン車</option>
							<option value="ダンプ・ミキサー" <?php selected( $current_body_type, 'ダンプ・ミキサー' ); ?>>ダンプ・ミキサー</option>
							<option value="タンクローリー" <?php selected( $current_body_type, 'タンクローリー' ); ?>>タンクローリー</option>
							<option value="トラクタ・トレーラー" <?php selected( $current_body_type, 'トラクタ・トレーラー' ); ?>>トラクタ・トレーラー</option>
							<option value="重機運搬車" <?php selected( $current_body_type, '重機運搬車' ); ?>>重機運搬車</option>
							<option value="その他" <?php selected( $current_body_type, 'その他' ); ?>>その他</option>
						</select>
					</div>
					
					<!-- 積載量 -->
					<div class="search-field">
						<label for="payload-capacity" class="search-label">積載量</label>
						<select id="payload-capacity" name="payload_capacity" class="search-select">
							<option value="">すべて</option>
							<option value="～3.5トン未満" <?php selected( $current_payload_capacity, '～3.5トン未満' ); ?>>～3.5トン未満</option>
							<option value="3.5～5トン未満" <?php selected( $current_payload_capacity, '3.5～5トン未満' ); ?>>3.5～5トン未満</option>
							<option value="その他" <?php selected( $current_payload_capacity, 'その他' ); ?>>その他</option>
						</select>
					</div>
					
					<!-- MT／AT -->
					<div class="search-field">
						<label for="transmission-type" class="search-label">MT／AT</label>
						<select id="transmission-type" name="transmission_type" class="search-select">
							<option value="">すべて</option>
							<option value="MT" <?php selected( isset( $_GET['transmission_type'] ) ? sanitize_text_field( $_GET['transmission_type'] ) : '', 'MT' ); ?>>MT（マニュアル）</option>
							<option value="AT" <?php selected( isset( $_GET['transmission_type'] ) ? sanitize_text_field( $_GET['transmission_type'] ) : '', 'AT' ); ?>>AT（オートマ）</option>
						</select>
					</div>
				</div>
				
			</div>
			
			<!-- 検索ボタン -->
			<div class="search-actions">
				<button type="submit" class="search-btn">
					<span class="search-btn-text">検索</span>
					<span class="search-btn-loading" style="display: none;">検索中...</span>
				</button>
				<button type="button" class="clear-btn" id="clear-search-form">条件をクリア</button>
			</div>
			
			<!-- 検索結果件数表示 -->
			<div id="search-results-count" class="results-count" style="display: none;">
				<span class="count-text"></span>
			</div>
		</form>
	</div>
	
	<!-- 検索結果表示エリア -->
	<div id="truck-search-results" class="truck-search-results">
		<!-- AJAX で検索結果がここに表示される -->
	</div>
	
	<!-- ローディング表示 -->
	<div id="search-loading" class="search-loading" style="display: none;">
		<div class="loading-spinner"></div>
		<p>検索中です...</p>
	</div>
	
	<!-- エラー表示 -->
	<div id="search-error" class="search-error" style="display: none;">
		<p class="error-message"></p>
	</div>
</div>

<script type="text/javascript">
// 検索フォームの基本的な動作を設定
document.addEventListener('DOMContentLoaded', function() {
	const clearBtn = document.getElementById('clear-search-form');
	const form = document.getElementById('truck-search-form');
	
	// 条件クリアボタンの動作
	if (clearBtn) {
		clearBtn.addEventListener('click', function(e) {
			e.preventDefault();
			
			// すべてのselect要素を空の値にリセット
			const selects = form.querySelectorAll('select');
			selects.forEach(function(select) {
				select.value = '';
			});
			
			// テキスト入力をクリア
			const textInputs = form.querySelectorAll('input[type="text"]');
			textInputs.forEach(function(input) {
				input.value = '';
			});
			
			// 結果件数表示をクリア
			const resultsCount = document.getElementById('search-results-count');
			if (resultsCount) {
				resultsCount.style.display = 'none';
			}
		});
	}
});
</script>