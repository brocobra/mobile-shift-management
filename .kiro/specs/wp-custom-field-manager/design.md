# Design Document

## Overview

WordPressプラグイン「Custom Field Manager」は、管理者がダッシュボード上でカスタムフィールドを定義し、そのフィールドに基づいてレコードを管理できるシステムです。フロントエンドではショートコードを使用してレコード一覧を表示し、検索・フィルタリング機能を提供します。

### 主要機能
- カスタムフィールド定義の管理（CRUD操作）
- レコードデータの管理（CRUD操作）
- フロントエンド表示のカスタマイズ（HTML/CSS編集）
- ショートコードによる一覧表示
- リアルタイム検索・フィルタリング

## Architecture

### プラグイン構造
```
wp-custom-field-manager/
├── wp-custom-field-manager.php          # メインプラグインファイル
├── includes/
│   ├── class-activator.php              # プラグイン有効化処理
│   ├── class-deactivator.php            # プラグイン無効化処理
│   ├── class-field-manager.php          # カスタムフィールド管理クラス
│   ├── class-record-manager.php         # レコード管理クラス
│   ├── class-display-manager.php        # 表示管理クラス
│   ├── class-shortcode-handler.php      # ショートコード処理クラス
│   └── class-ajax-handler.php           # AJAX処理クラス
├── admin/
│   ├── class-admin.php                  # 管理画面メインクラス
│   ├── partials/
│   │   ├── field-management.php         # フィールド管理画面
│   │   ├── record-management.php        # レコード管理画面
│   │   ├── display-settings.php         # 表示設定画面
│   │   └── plugin-settings.php          # プラグイン設定画面
│   ├── css/
│   │   └── admin-style.css              # 管理画面スタイル
│   └── js/
│       └── admin-script.js              # 管理画面JavaScript
├── public/
│   ├── class-public.php                 # フロントエンドクラス
│   ├── css/
│   │   └── public-style.css             # フロントエンドデフォルトスタイル
│   └── js/
│       └── public-script.js             # フロントエンドJavaScript
└── languages/
    └── wp-custom-field-manager.pot      # 翻訳ファイル
```

### データベース設計

#### テーブル構造

**wp_cfm_fields** - カスタムフィールド定義
```sql
CREATE TABLE wp_cfm_fields (
    id INT AUTO_INCREMENT PRIMARY KEY,
    field_name VARCHAR(255) NOT NULL,
    field_label VARCHAR(255) NOT NULL,
    field_type ENUM('text', 'textarea', 'number', 'date', 'select', 'checkbox', 'radio') NOT NULL,
    field_options TEXT NULL,
    is_required BOOLEAN DEFAULT FALSE,
    display_order INT DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

**wp_cfm_records** - レコードデータ
```sql
CREATE TABLE wp_cfm_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

**wp_cfm_record_values** - レコードの値
```sql
CREATE TABLE wp_cfm_record_values (
    id INT AUTO_INCREMENT PRIMARY KEY,
    record_id INT NOT NULL,
    field_id INT NOT NULL,
    field_value TEXT,
    FOREIGN KEY (record_id) REFERENCES wp_cfm_records(id) ON DELETE CASCADE,
    FOREIGN KEY (field_id) REFERENCES wp_cfm_fields(id) ON DELETE CASCADE,
    UNIQUE KEY unique_record_field (record_id, field_id)
);
```

**wp_cfm_display_settings** - 表示設定
```sql
CREATE TABLE wp_cfm_display_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_name VARCHAR(255) NOT NULL UNIQUE,
    setting_value LONGTEXT,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

## Components and Interfaces

### 1. Field Manager Component
カスタムフィールドの定義を管理するコンポーネント

**主要メソッド:**
- `create_field($field_data)` - フィールド作成
- `update_field($field_id, $field_data)` - フィールド更新
- `delete_field($field_id)` - フィールド削除
- `get_fields()` - フィールド一覧取得
- `validate_field_data($field_data)` - フィールドデータ検証

### 2. Record Manager Component
レコードデータを管理するコンポーネント

**主要メソッド:**
- `create_record($record_data)` - レコード作成
- `update_record($record_id, $record_data)` - レコード更新
- `delete_record($record_id)` - レコード削除
- `get_records($filters = [])` - レコード一覧取得
- `search_records($search_term)` - レコード検索

### 3. Display Manager Component
フロントエンド表示を管理するコンポーネント

**主要メソッド:**
- `get_display_template()` - HTMLテンプレート取得
- `update_display_template($template)` - HTMLテンプレート更新
- `get_display_css()` - CSSスタイル取得
- `update_display_css($css)` - CSSスタイル更新
- `get_display_fields()` - 表示フィールド設定取得

### 4. Shortcode Handler Component
ショートコード処理を管理するコンポーネント

**ショートコード仕様:**
```
[cfm_records fields="field1,field2" limit="10" search="true"]
```

**パラメータ:**
- `fields` - 表示するフィールド名（カンマ区切り）
- `limit` - 表示件数制限
- `search` - 検索機能の有効/無効

## Data Models

### Field Model
```php
class CFM_Field {
    public $id;
    public $field_name;
    public $field_label;
    public $field_type;
    public $field_options;
    public $is_required;
    public $display_order;
    public $created_at;
    public $updated_at;
}
```

### Record Model
```php
class CFM_Record {
    public $id;
    public $title;
    public $status;
    public $field_values; // array of field_id => value
    public $created_at;
    public $updated_at;
}
```

### Display Settings Model
```php
class CFM_Display_Settings {
    public $html_template;
    public $css_styles;
    public $display_fields; // array of field IDs
    public $records_per_page;
}
```

## Error Handling

### 1. データベースエラー
- データベース接続エラーの処理
- SQL実行エラーのログ記録
- ユーザーフレンドリーなエラーメッセージの表示

### 2. バリデーションエラー
- 必須フィールドの検証
- データ型の検証
- 文字数制限の検証
- 重複データの検証

### 3. 権限エラー
- 管理者権限の確認
- nonce検証によるCSRF対策
- 不正アクセスの防止

### 4. フロントエンドエラー
- ショートコードパラメータの検証
- データが存在しない場合の処理
- JavaScript実行エラーの処理

## Testing Strategy

### 1. Unit Testing
- PHPUnitを使用した各クラスのテスト
- データベース操作のモックテスト
- バリデーション機能のテスト

### 2. Integration Testing
- WordPressフックとの統合テスト
- データベーステーブル作成のテスト
- 管理画面表示のテスト

### 3. Frontend Testing
- ショートコード出力のテスト
- JavaScript機能のテスト
- レスポンシブデザインのテスト

### 4. Security Testing
- SQL インジェクション対策のテスト
- XSS対策のテスト
- CSRF対策のテスト
- 権限チェックのテスト

### 5. Performance Testing
- 大量データでの表示速度テスト
- データベースクエリの最適化テスト
- フロントエンド読み込み速度のテスト