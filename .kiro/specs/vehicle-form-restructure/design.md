# 車両フォーム構造変更 - 設計書

## 概要

車両登録フォームの構造を変更し、駆動方式の移動、トランスミッション情報の削除、新しい上物詳細情報セクションの追加を実装する。

## アーキテクチャ

### 影響を受けるファイル

1. **管理画面メタボックス**
   - `car-listing-plugin/admin/partials/car-vehicle-info-meta-box.php` - 駆動方式追加
   - `car-listing-plugin/admin/partials/car-transmission-info-meta-box.php` - 削除対象
   - `car-listing-plugin/admin/partials/car-superstructure-info-meta-box.php` - 新規作成

2. **管理画面クラス**
   - `car-listing-plugin/admin/class-admin.php` - メタボックス登録の変更

3. **フロントエンド表示**
   - `car-listing-plugin/public/partials/single-car.php` - 表示ロジックの更新

## コンポーネントと インターフェース

### 1. 車両基本情報メタボックス（更新）

**追加フィールド:**
- 駆動方式 (`_drive_type`)
  - 選択肢: 2WD, 4WD, AWD, その他
  - HTMLタイプ: select

### 2. 上物詳細情報メタボックス（新規）

**ファイル名:** `car-superstructure-info-meta-box.php`

**フィールド構成:**
```php
// 車両寸法
$vehicle_length = get_post_meta($post->ID, '_vehicle_length', true);
$vehicle_width = get_post_meta($post->ID, '_vehicle_width', true);
$vehicle_height = get_post_meta($post->ID, '_vehicle_height', true);

// 内寸
$interior_length = get_post_meta($post->ID, '_interior_length', true);
$interior_width = get_post_meta($post->ID, '_interior_width', true);
$interior_height = get_post_meta($post->ID, '_interior_height', true);

// 上物情報
$superstructure_manufacturer = get_post_meta($post->ID, '_superstructure_manufacturer', true);
$superstructure_model = get_post_meta($post->ID, '_superstructure_model', true);
```

### 3. 管理画面クラス更新

**メタボックス登録の変更:**
```php
// 削除
// add_meta_box('car-transmission-info', ...);

// 追加
add_meta_box(
    'car-superstructure-info',
    '上物詳細情報',
    array($this, 'display_superstructure_info_meta_box'),
    'car',
    'normal',
    'default'
);
```

**メタフィールド保存の更新:**
```php
// 駆動方式を車両基本情報に追加
if (isset($_POST['_drive_type'])) {
    update_post_meta($post_id, '_drive_type', sanitize_text_field($_POST['_drive_type']));
}

// 上物詳細情報の保存
$superstructure_fields = [
    '_vehicle_length', '_vehicle_width', '_vehicle_height',
    '_interior_length', '_interior_width', '_interior_height',
    '_superstructure_manufacturer', '_superstructure_model'
];

foreach ($superstructure_fields as $field) {
    if (isset($_POST[$field])) {
        update_post_meta($post_id, $field, sanitize_text_field($_POST[$field]));
    }
}
```

## データモデル

### 新規メタフィールド

| フィールド名 | データ型 | 説明 |
|-------------|---------|------|
| `_drive_type` | string | 駆動方式 |
| `_vehicle_length` | string | 車両全長（mm） |
| `_vehicle_width` | string | 車両全幅（mm） |
| `_vehicle_height` | string | 車両全高（mm） |
| `_interior_length` | string | 内寸全長（mm） |
| `_interior_width` | string | 内寸全幅（mm） |
| `_interior_height` | string | 内寸全高（mm） |
| `_superstructure_manufacturer` | string | 上物メーカー |
| `_superstructure_model` | string | 上物型式 |

### 削除対象メタフィールド

トランスミッション関連のメタフィールドは削除対象だが、既存データとの互換性のため物理削除は行わない。

## エラーハンドリング

### バリデーション

1. **数値フィールド**
   - 車両寸法、内寸フィールドは数値のみ許可
   - 空値は許可（任意入力）

2. **テキストフィールド**
   - 上物メーカー、型式は文字列として保存
   - HTMLエスケープ処理を実施

### エラー表示

- 既存のバリデーション仕組みを活用
- 数値以外が入力された場合の警告表示

## テスト戦略

### 単体テスト

1. **メタボックス表示テスト**
   - 新しい上物詳細情報メタボックスの表示確認
   - 駆動方式フィールドの車両基本情報への追加確認

2. **データ保存テスト**
   - 新規フィールドの保存確認
   - 既存データの保持確認

3. **フロントエンド表示テスト**
   - 車両詳細ページでの新フィールド表示確認
   - トランスミッション情報の非表示確認

### 統合テスト

1. **管理画面フロー**
   - 車両作成→編集→保存の一連の流れ
   - 既存車両データの編集確認

2. **フロントエンド表示**
   - 新規作成車両の表示確認
   - 既存車両データの表示確認

## 実装順序

1. 上物詳細情報メタボックスの作成
2. 車両基本情報メタボックスに駆動方式追加
3. 管理画面クラスの更新（メタボックス登録・保存処理）
4. トランスミッション情報メタボックスの削除
5. フロントエンド表示の更新
6. テスト・検証