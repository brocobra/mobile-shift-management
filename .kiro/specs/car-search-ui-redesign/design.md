# 車両検索UI再設計 設計書

## 概要

参考画像を基に、車両検索フォームを2列レイアウトで再設計し、ユーザビリティを向上させる。既存のWordPressプラグイン構造を活用しながら、モダンで使いやすい検索インターフェースを実装する。

## アーキテクチャ

### システム構成
```
Frontend (HTML/CSS/JS)
├── 検索フォーム (2列レイアウト)
├── 検索結果表示エリア
└── ローディング・エラー表示

Backend (PHP/WordPress)
├── AJAX ハンドラー
├── クエリビルダー
└── 結果レンダラー
```

### データフロー
1. ユーザー入力 → JavaScript バリデーション
2. AJAX リクエスト → PHP ハンドラー
3. データベースクエリ → 結果取得
4. HTML レンダリング → フロントエンド更新

## コンポーネント設計

### 1. 検索フォームコンポーネント

#### 左列（基本情報）
- **クラス選択** - ドロップダウン（軽自動車、普通車、大型車など）
- **メーカー選択** - ドロップダウン（既存のcar_brandタクソノミー使用）
- **車両型式** - テキスト入力（部分一致検索）
- **管理番号** - テキスト入力（部分一致検索）

#### 右列（詳細条件）
- **ボディ形状** - ドロップダウン（セダン、SUV、ハッチバックなど）
- **排気量** - 範囲入力（〜cc形式）
- **年式** - 範囲選択（開始年〜終了年）
- **ワード検索** - テキスト入力（全文検索）

#### 操作ボタン
- **絞り込む** - 検索実行ボタン（緑色、目立つデザイン）
- **クリア** - 条件リセットボタン

### 2. 検索結果コンポーネント

#### 結果ヘッダー
- 検索結果件数表示
- ソート機能（価格順、年式順、走行距離順）

#### 車両カード
- 車両画像（サムネイル）
- 基本情報（車名、価格、年式、走行距離）
- ブランド・燃料タイプタグ
- 詳細ページへのリンク

### 3. UIコンポーネント

#### フォーム要素
```css
.search-form-container {
  background: #f5f5f5;
  border-radius: 8px;
  padding: 20px;
}

.search-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 30px;
}

.form-group {
  margin-bottom: 15px;
}

.form-label {
  font-weight: 600;
  margin-bottom: 5px;
  color: #333;
}

.form-control {
  width: 100%;
  padding: 8px 12px;
  border: 1px solid #ddd;
  border-radius: 4px;
}
```

#### レスポンシブ対応
```css
@media (max-width: 768px) {
  .search-row {
    grid-template-columns: 1fr;
    gap: 15px;
  }
}
```

## データベース設計

### 既存フィールドの活用
- `_car_manufacturer` - メーカー情報
- `_car_year` - 年式
- `_car_displacement` - 排気量
- `_car_body_shape` - ボディ形状
- `_car_model_type` - 車両型式

### 新規フィールド（必要に応じて）
- `_car_class` - 車両クラス（軽自動車、普通車など）
- `_car_management_number` - 管理番号

## API設計

### AJAX エンドポイント
```php
// アクション: car_listing_advanced_search
// メソッド: POST
// パラメータ:
{
  "action": "car_listing_advanced_search",
  "nonce": "security_nonce",
  "car_class": "普通車",
  "manufacturer": "toyota",
  "model_type": "プリウス",
  "management_number": "A001",
  "body_shape": "sedan",
  "displacement_min": 1000,
  "displacement_max": 2000,
  "year_from": 2018,
  "year_to": 2023,
  "keyword": "ハイブリッド"
}
```

### レスポンス形式
```json
{
  "success": true,
  "data": {
    "html": "<div class='search-results'>...</div>",
    "count": 25,
    "pagination": "..."
  }
}
```

## セキュリティ設計

### 入力検証
- すべての入力値のサニタイゼーション
- SQLインジェクション対策
- XSS対策

### 認証・認可
- WordPress nonce による CSRF 対策
- 適切な権限チェック

## パフォーマンス設計

### クエリ最適化
- 適切なインデックスの使用
- 不要なJOINの回避
- ページネーション実装

### キャッシュ戦略
- 検索結果の一時キャッシュ
- 静的リソースのブラウザキャッシュ

### フロントエンド最適化
- CSS/JSの最小化
- 画像の遅延読み込み
- AJAX リクエストのデバウンス

## エラーハンドリング

### フロントエンド
- 入力値検証エラーの表示
- ネットワークエラーの処理
- ローディング状態の管理

### バックエンド
- データベースエラーの適切な処理
- ログ出力による問題追跡
- ユーザーフレンドリーなエラーメッセージ

## テスト戦略

### 単体テスト
- 検索クエリビルダーのテスト
- 入力値サニタイゼーションのテスト

### 統合テスト
- AJAX検索機能のテスト
- レスポンシブデザインのテスト

### ユーザビリティテスト
- 検索フローの使いやすさ
- モバイルデバイスでの操作性

## 実装計画

### Phase 1: 基本レイアウト
1. 2列レイアウトのHTML構造作成
2. CSS スタイリング実装
3. レスポンシブ対応

### Phase 2: 検索機能
1. フォーム要素の実装
2. AJAX ハンドラーの作成
3. クエリビルダーの実装

### Phase 3: UI/UX改善
1. ローディング状態の実装
2. エラーハンドリングの追加
3. アニメーション効果の実装

### Phase 4: 最適化
1. パフォーマンス最適化
2. アクセシビリティ対応
3. ブラウザ互換性確認