<?php
/**
 * Help page template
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
		<p>車両管理プラグインの効果的な使用方法を学びます。</p>
	</div>

	<div class="car-listing-help-content">
		<div class="help-section">
			<h2>はじめに</h2>
			<ol>
				<li>車両 > メーカーに移動してメーカーを追加します</li>
				<li>車両 > 燃料タイプに移動して燃料タイプを追加します</li>
				<li>「新しい車両を追加」をクリックして最初の車両を作成します</li>
				<li>[car_listing]ショートコードを使用して任意のページに車両を表示します</li>
			</ol>
		</div>

		<div class="help-section">
			<h2>ショートコードの使用方法</h2>
			<p>基本的な使用方法:</p>
			<code>[car_listing]</code>
			
			<p>パラメータ付き:</p>
			<code>[car_listing limit="12" search="true" filters="true" brand="toyota,honda"]</code>
			
			<h3>利用可能なパラメータ</h3>
			<ul>
				<li><strong>limit</strong> - 表示する車両数（デフォルト: 12）</li>
				<li><strong>search</strong> - 検索ボックスを有効にする（true/false、デフォルト: true）</li>
				<li><strong>filters</strong> - フィルタードロップダウンを有効にする（true/false、デフォルト: true）</li>
				<li><strong>brand</strong> - 特定のメーカーでフィルター（カンマ区切りのスラッグ）</li>
				<li><strong>fuel_type</strong> - 燃料タイプでフィルター（カンマ区切りのスラッグ）</li>
				<li><strong>price_min</strong> - 最低価格フィルター</li>
				<li><strong>price_max</strong> - 最高価格フィルター</li>
			</ul>
		</div>

		<div class="help-section">
			<h2>車両情報の追加</h2>
			<p>車両を追加または編集する際に、以下の情報を含めることができます:</p>
			<ul>
				<li>タイトルと説明</li>
				<li>価格、走行距離、年式</li>
				<li>排気量とトランスミッションタイプ</li>
				<li>ボディカラーと車検日</li>
				<li>アイキャッチ画像とギャラリー画像（最大100枚）</li>
				<li>メーカーと燃料タイプのカテゴリー</li>
			</ul>
		</div>

		<div class="help-section">
			<h2>表示のカスタマイズ</h2>
			<p>以下の方法で車両の表示をカスタマイズできます:</p>
			<ul>
				<li>表示設定でHTMLテンプレートを編集</li>
				<li>カスタムCSSスタイルを追加</li>
				<li>{{title}}, {{price}}, {{mileage}}などのテンプレート変数を使用</li>
			</ul>
		</div>

		<div class="help-section">
			<h2>トラブルシューティング</h2>
			<h3>車両が表示されない場合</h3>
			<ul>
				<li>車両が下書き状態ではなく、公開されていることを確認してください</li>
				<li>テーマがプラグインのCSSと競合していないか確認してください</li>
				<li>ショートコードが正しく記述されているか確認してください</li>
			</ul>

			<h3>画像がアップロードできない場合</h3>
			<ul>
				<li>WordPressのメディアアップロード制限を確認してください</li>
				<li>画像がサポートされている形式（JPEG、PNG、WebP）であることを確認してください</li>
				<li>アップロードディレクトリのファイル権限を確認してください</li>
			</ul>
		</div>

		<div class="help-section">
			<h2>サポート</h2>
			<p>追加サポートについては:</p>
			<ul>
				<li>プラグインドキュメントを確認してください</li>
				<li>WordPressサポートフォーラムを訪問してください</li>
				<li>プラグイン開発者にお問い合わせください</li>
			</ul>
		</div>
	</div>
</div>

<style>
.car-listing-help-content {
	background: #fff;
	padding: 20px;
	border: 1px solid #ccd0d4;
	border-radius: 4px;
}

.help-section {
	margin-bottom: 30px;
	padding-bottom: 20px;
	border-bottom: 1px solid #eee;
}

.help-section:last-child {
	border-bottom: none;
}

.help-section h2 {
	color: #0073aa;
	margin-top: 0;
}

.help-section h3 {
	color: #333;
	margin-top: 20px;
}

.help-section code {
	background: #f1f1f1;
	padding: 8px 12px;
	border-radius: 4px;
	display: inline-block;
	margin: 5px 0;
	font-family: monospace;
}

.help-section ul, .help-section ol {
	margin-left: 20px;
}

.help-section li {
	margin-bottom: 5px;
}
</style>