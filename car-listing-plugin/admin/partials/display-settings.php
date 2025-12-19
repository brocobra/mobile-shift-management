<?php
/**
 * Display settings page template
 *
 * @package CarListingPlugin
 * @since   1.0.0
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

// Handle form submission
if ( isset( $_POST['submit'] ) && wp_verify_nonce( $_POST['_wpnonce'], 'car_listing_display_settings' ) ) {
	global $wpdb;
	$table_name = $wpdb->prefix . 'car_display_settings';
	
	// Update HTML template
	if ( isset( $_POST['html_template'] ) ) {
		$wpdb->replace(
			$table_name,
			array(
				'setting_name'  => 'html_template',
				'setting_value' => wp_kses_post( $_POST['html_template'] )
			),
			array( '%s', '%s' )
		);
	}
	
	// Update CSS styles
	if ( isset( $_POST['css_styles'] ) ) {
		$wpdb->replace(
			$table_name,
			array(
				'setting_name'  => 'css_styles',
				'setting_value' => sanitize_textarea_field( $_POST['css_styles'] )
			),
			array( '%s', '%s' )
		);
	}
	
	echo '<div class="notice notice-success"><p>設定が正常に保存されました！</p></div>';
}

// Get current settings
global $wpdb;
$table_name = $wpdb->prefix . 'car_display_settings';
$html_template = $wpdb->get_var( $wpdb->prepare( "SELECT setting_value FROM $table_name WHERE setting_name = %s", 'html_template' ) );
$css_styles = $wpdb->get_var( $wpdb->prepare( "SELECT setting_value FROM $table_name WHERE setting_name = %s", 'css_styles' ) );
?>

<div class="car-listing-admin-wrap">
	<div class="car-listing-admin-header">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
		<p>フロントエンドでの車両リスト表示をカスタマイズします。</p>
	</div>

	<form method="post" action="">
		<?php wp_nonce_field( 'car_listing_display_settings' ); ?>
		
		<table class="form-table car-listing-form-table">
			<tr>
				<th scope="row">
					<label for="html_template">HTMLテンプレート</label>
				</th>
				<td>
					<textarea id="html_template" name="html_template" class="car-listing-code-editor" data-mode="html" rows="15" cols="80"><?php echo esc_textarea( $html_template ); ?></textarea>
					<p class="description">
						利用可能な変数: {{title}}, {{price}}, {{mileage}}, {{year}}, {{brand}}, {{fuel_type}}, {{featured_image}}
					</p>
				</td>
			</tr>
			<tr>
				<th scope="row">
					<label for="css_styles">CSSスタイル</label>
				</th>
				<td>
					<textarea id="css_styles" name="css_styles" class="car-listing-code-editor" data-mode="css" rows="15" cols="80"><?php echo esc_textarea( $css_styles ); ?></textarea>
					<p class="description">
						車両リスト用のカスタムCSSスタイル。フロントエンドに追加されます。
					</p>
				</td>
			</tr>
		</table>

		<?php submit_button( '設定を保存' ); ?>
	</form>

	<div class="car-listing-template-help">
		<h2>テンプレート変数</h2>
		<ul>
			<li><code>{{#cars}}</code> - 車両ループ開始</li>
			<li><code>{{/cars}}</code> - 車両ループ終了</li>
			<li><code>{{title}}</code> - 車両タイトル</li>
			<li><code>{{price}}</code> - 車両価格</li>
			<li><code>{{mileage}}</code> - 走行距離</li>
			<li><code>{{year}}</code> - 年式</li>
			<li><code>{{brand}}</code> - メーカー</li>
			<li><code>{{fuel_type}}</code> - 燃料タイプ</li>
			<li><code>{{featured_image}}</code> - アイキャッチ画像URL</li>
		</ul>
	</div>
</div>

<style>
.car-listing-template-help {
	background: #fff;
	padding: 20px;
	border: 1px solid #ccd0d4;
	border-radius: 4px;
	margin-top: 20px;
}
.car-listing-template-help ul {
	list-style-type: disc;
	margin-left: 20px;
}
.car-listing-template-help code {
	background: #f1f1f1;
	padding: 2px 4px;
	border-radius: 3px;
	font-family: monospace;
}
</style>