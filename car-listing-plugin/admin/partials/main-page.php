<?php
/**
 * Main admin page template
 *
 * @package CarListingPlugin
 * @since   1.0.0
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}
?>

<div class="car-listing-admin-wrap">
	<div class="car-listing-admin-header">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
		<p>高度な機能で車両在庫を管理します。</p>
	</div>

	<div class="car-listing-dashboard">
		<div class="car-listing-stats">
			<div class="stat-box">
				<h3><?php echo esc_html( wp_count_posts( 'car' )->publish ); ?></h3>
				<p>総車両数</p>
			</div>
			<div class="stat-box">
				<h3><?php echo esc_html( wp_count_terms( 'car_brand' ) ); ?></h3>
				<p>ブランド数</p>
			</div>
			<div class="stat-box">
				<h3><?php echo esc_html( wp_count_terms( 'fuel_type' ) ); ?></h3>
				<p>燃料タイプ数</p>
			</div>
		</div>

		<div class="car-listing-quick-actions">
			<h2>クイックアクション</h2>
			<p>
				<a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=car' ) ); ?>" class="button button-primary">
					新しい車両を追加
				</a>
				<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=car' ) ); ?>" class="button">
					すべての車両を表示
				</a>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=car-listings-display' ) ); ?>" class="button">
					表示設定
				</a>
			</p>
		</div>

		<div class="car-listing-shortcode-info">
			<h2>ショートコードの使用方法</h2>
			<p>任意のページや投稿で車両を表示するには、以下のショートコードを使用してください：</p>
			<code>[car_listing]</code>
			<p>パラメータ付き：</p>
			<code>[car_listing limit="12" search="true" filters="true"]</code>
		</div>
	</div>
</div>

<style>
.car-listing-stats {
	display: flex;
	gap: 20px;
	margin: 20px 0;
}
.stat-box {
	background: #fff;
	padding: 20px;
	border: 1px solid #ccd0d4;
	border-radius: 4px;
	text-align: center;
	min-width: 120px;
}
.stat-box h3 {
	font-size: 32px;
	margin: 0;
	color: #0073aa;
}
.stat-box p {
	margin: 5px 0 0 0;
	color: #666;
}
.car-listing-quick-actions,
.car-listing-shortcode-info {
	background: #fff;
	padding: 20px;
	border: 1px solid #ccd0d4;
	border-radius: 4px;
	margin: 20px 0;
}
</style>