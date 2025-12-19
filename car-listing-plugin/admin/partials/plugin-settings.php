<?php
/**
 * Plugin settings page template
 *
 * @package CarListingPlugin
 * @since   1.0.0
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

// Handle form submission
if ( isset( $_POST['submit'] ) && wp_verify_nonce( $_POST['_wpnonce'], 'car_listing_plugin_settings' ) ) {
	// Update settings
	update_option( 'car_listing_items_per_page', intval( $_POST['items_per_page'] ) );
	update_option( 'car_listing_enable_search', isset( $_POST['enable_search'] ) ? 1 : 0 );
	update_option( 'car_listing_enable_filters', isset( $_POST['enable_filters'] ) ? 1 : 0 );
	update_option( 'car_listing_delete_data_on_uninstall', isset( $_POST['delete_data_on_uninstall'] ) ? 1 : 0 );
	
	echo '<div class="notice notice-success"><p>設定が正常に保存されました！</p></div>';
}

// Get current settings
$items_per_page = get_option( 'car_listing_items_per_page', 12 );
$enable_search = get_option( 'car_listing_enable_search', 1 );
$enable_filters = get_option( 'car_listing_enable_filters', 1 );
$delete_data_on_uninstall = get_option( 'car_listing_delete_data_on_uninstall', 0 );
?>

<div class="car-listing-admin-wrap">
	<div class="car-listing-admin-header">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
		<p>プラグインの一般設定を構成します。</p>
	</div>

	<form method="post" action="">
		<?php wp_nonce_field( 'car_listing_plugin_settings' ); ?>
		
		<table class="form-table car-listing-form-table">
			<tr>
				<th scope="row">
					<label for="items_per_page">1ページあたりの表示数</label>
				</th>
				<td>
					<input type="number" id="items_per_page" name="items_per_page" value="<?php echo esc_attr( $items_per_page ); ?>" min="1" max="100" class="small-text">
					<p class="description">
						リスト表示で1ページに表示する車両数を設定します。
					</p>
				</td>
			</tr>
			<tr>
				<th scope="row">
					フロントエンド機能
				</th>
				<td>
					<fieldset>
						<label for="enable_search">
							<input type="checkbox" id="enable_search" name="enable_search" value="1" <?php checked( $enable_search, 1 ); ?>>
							検索機能を有効にする
						</label>
						<br>
						<label for="enable_filters">
							<input type="checkbox" id="enable_filters" name="enable_filters" value="1" <?php checked( $enable_filters, 1 ); ?>>
							フィルター機能を有効にする
						</label>
					</fieldset>
				</td>
			</tr>
			<tr>
				<th scope="row">
					データ管理
				</th>
				<td>
					<fieldset>
						<label for="delete_data_on_uninstall">
							<input type="checkbox" id="delete_data_on_uninstall" name="delete_data_on_uninstall" value="1" <?php checked( $delete_data_on_uninstall, 1 ); ?>>
							アンインストール時にすべてのプラグインデータを削除する
						</label>
						<p class="description">
							警告：プラグインをアンインストールする際に、すべての車両、設定、アップロードされた画像が完全に削除されます。
						</p>
					</fieldset>
				</td>
			</tr>
		</table>

		<?php submit_button( '設定を保存' ); ?>
	</form>

	<div class="car-listing-system-info">
		<h2>システム情報</h2>
		<table class="widefat">
			<tr>
				<td><strong>プラグインバージョン</strong></td>
				<td><?php echo esc_html( CAR_LISTING_PLUGIN_VERSION ); ?></td>
			</tr>
			<tr>
				<td><strong>WordPressバージョン</strong></td>
				<td><?php echo esc_html( get_bloginfo( 'version' ) ); ?></td>
			</tr>
			<tr>
				<td><strong>PHPバージョン</strong></td>
				<td><?php echo esc_html( PHP_VERSION ); ?></td>
			</tr>
			<tr>
				<td><strong>総車両数</strong></td>
				<td><?php echo esc_html( wp_count_posts( 'car' )->publish ); ?></td>
			</tr>
			<tr>
				<td><strong>データベーステーブル</strong></td>
				<td>
					<?php
					global $wpdb;
					$table_name = $wpdb->prefix . 'car_display_settings';
					$table_exists = $wpdb->get_var( "SHOW TABLES LIKE '$table_name'" ) === $table_name;
					echo $table_exists ? '<span style="color: green;">✓ 存在</span>' : '<span style="color: red;">✗ 不足</span>';
					?>
				</td>
			</tr>
		</table>
	</div>
</div>

<style>
.car-listing-system-info {
	background: #fff;
	padding: 20px;
	border: 1px solid #ccd0d4;
	border-radius: 4px;
	margin-top: 20px;
}
.car-listing-system-info table {
	margin-top: 10px;
}
.car-listing-system-info td {
	padding: 8px 12px;
}
</style>