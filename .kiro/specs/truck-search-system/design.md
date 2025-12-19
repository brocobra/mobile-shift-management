# トラック検索システム 設計書

## 概要

トラック専用の検索システムを既存の車両管理プラグインに統合する。新しいカスタムフィールド、検索フォーム、AJAX検索機能を実装し、トラック業界のニーズに特化した検索体験を提供する。

## アーキテクチャ

### システム構成

```
WordPress Plugin (Car Listing Plugin)
├── Admin Panel
│   ├── Truck Custom Fields (Meta Boxes)
│   └── Truck Taxonomy Management
├── Frontend
│   ├── Truck Search Form ([truck_search] shortcode)
│   ├── Search Results Display
│   └── AJAX Search Handler
└── Database
    ├── Custom Post Type: 'car' (既存)
    ├── Custom Meta Fields (新規)
    └── Custom Taxonomies (拡張)
```

## コンポーネント設計

### 1. データベース設計

#### カスタムメタフィールド
```php
// トラック専用メタフィールド
$truck_meta_fields = [
    'truck_class' => [
        'type' => 'select',
        'options' => ['小型', '中型', '大型', 'その他'],
        'label' => 'トラッククラス'
    ],
    'truck_manufacturer' => [
        'type' => 'select', 
        'options' => ['日野', 'いすゞ', '三菱ふそう', 'UDトラックス', 'トヨタ', 'その他'],
        'label' => 'メーカー'
    ],
    'body_type' => [
        'type' => 'select',
        'options' => ['ウイング', 'バン', '冷凍・保冷車', '平ボデ', 'クレーン車', 'ダンプ・ミキサー', 'タンクローリー', 'トラクタ・トレーラー', '重機運搬車', 'その他'],
        'label' => 'ボディ形状'
    ],
    'payload_capacity' => [
        'type' => 'select',
        'options' => ['～3.5トン未満', '3.5～5トン未満', 'その他'],
        'label' => '積載量'
    ]
];
```

#### データベーステーブル構造
```sql
-- 既存のwp_postsテーブルを使用
-- wp_postmetaテーブルに新しいメタフィールドを追加

-- 例：
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES
(1, 'truck_class', '中型'),
(1, 'truck_manufacturer', '日野'),
(1, 'body_type', 'ウイング'),
(1, 'payload_capacity', '3.5～5トン未満');
```

### 2. 管理画面設計

#### トラック専用メタボックス
```php
// 新しいメタボックス: truck-specific-info
add_meta_box(
    'truck-specific-info',
    'トラック専用情報',
    'display_truck_info_meta_box',
    'car',
    'normal',
    'high'
);
```

#### メタボックスレイアウト
```html
<div class="truck-info-meta-box">
    <table class="form-table">
        <tr>
            <th><label for="truck_class">トラッククラス</label></th>
            <td>
                <select id="truck_class" name="truck_class">
                    <option value="">選択してください</option>
                    <option value="小型">小型</option>
                    <option value="中型">中型</option>
                    <option value="大型">大型</option>
                    <option value="その他">その他</option>
                </select>
            </td>
        </tr>
        <!-- 他のフィールドも同様 -->
    </table>
</div>
```

### 3. フロントエンド設計

#### 検索フォームコンポーネント
```html
<div class="truck-search-form">
    <form id="truck-search-form" method="GET">
        <div class="search-field">
            <label for="truck-class">クラス</label>
            <select id="truck-class" name="truck_class">
                <option value="">すべて</option>
                <option value="小型">小型</option>
                <option value="中型">中型</option>
                <option value="大型">大型</option>
                <option value="その他">その他</option>
            </select>
        </div>
        
        <div class="search-field">
            <label for="truck-manufacturer">メーカー</label>
            <select id="truck-manufacturer" name="truck_manufacturer">
                <option value="">すべて</option>
                <option value="日野">日野</option>
                <option value="いすゞ">いすゞ</option>
                <option value="三菱ふそう">三菱ふそう</option>
                <option value="UDトラックス">UDトラックス</option>
                <option value="トヨタ">トヨタ</option>
                <option value="その他">その他</option>
            </select>
        </div>
        
        <div class="search-field">
            <label for="body-type">ボディ形状</label>
            <select id="body-type" name="body_type">
                <option value="">すべて</option>
                <option value="ウイング">ウイング</option>
                <option value="バン">バン</option>
                <option value="冷凍・保冷車">冷凍・保冷車</option>
                <option value="平ボデ">平ボデ</option>
                <option value="クレーン車">クレーン車</option>
                <option value="ダンプ・ミキサー">ダンプ・ミキサー</option>
                <option value="タンクローリー">タンクローリー</option>
                <option value="トラクタ・トレーラー">トラクタ・トレーラー</option>
                <option value="重機運搬車">重機運搬車</option>
                <option value="その他">その他</option>
            </select>
        </div>
        
        <div class="search-field">
            <label for="payload-capacity">積載量</label>
            <select id="payload-capacity" name="payload_capacity">
                <option value="">すべて</option>
                <option value="～3.5トン未満">～3.5トン未満</option>
                <option value="3.5～5トン未満">3.5～5トン未満</option>
                <option value="その他">その他</option>
            </select>
        </div>
        
        <div class="search-field">
            <label for="keyword-search">ワード検索</label>
            <input type="text" id="keyword-search" name="keyword" placeholder="キーワードを入力">
        </div>
        
        <div class="search-actions">
            <button type="submit" class="search-btn">検索</button>
            <button type="button" class="clear-btn">条件をクリア</button>
        </div>
    </form>
    
    <div id="search-results-count" class="results-count"></div>
</div>
```

#### 検索結果表示コンポーネント
```html
<div class="truck-search-results">
    <div class="results-header">
        <span class="results-count">検索結果: {{count}}件</span>
    </div>
    
    <div class="truck-grid">
        {{#trucks}}
        <div class="truck-card">
            <div class="truck-image">
                <img src="{{featured_image}}" alt="{{title}}">
            </div>
            <div class="truck-info">
                <h3 class="truck-title">{{title}}</h3>
                <div class="truck-specs">
                    <span class="truck-class">{{truck_class}}</span>
                    <span class="truck-manufacturer">{{truck_manufacturer}}</span>
                    <span class="body-type">{{body_type}}</span>
                    <span class="payload">{{payload_capacity}}</span>
                </div>
                <div class="truck-price">{{price}}</div>
                <a href="{{permalink}}" class="view-details">詳細を見る</a>
            </div>
        </div>
        {{/trucks}}
    </div>
</div>
```

### 4. AJAX検索システム

#### JavaScript検索ハンドラー
```javascript
class TruckSearchHandler {
    constructor() {
        this.form = document.getElementById('truck-search-form');
        this.resultsContainer = document.getElementById('truck-search-results');
        this.init();
    }
    
    init() {
        this.form.addEventListener('submit', this.handleSearch.bind(this));
        this.form.addEventListener('change', this.handleRealTimeSearch.bind(this));
        document.querySelector('.clear-btn').addEventListener('click', this.clearForm.bind(this));
    }
    
    async handleSearch(e) {
        e.preventDefault();
        const formData = new FormData(this.form);
        const searchParams = Object.fromEntries(formData);
        
        try {
            this.showLoading();
            const response = await this.performSearch(searchParams);
            this.displayResults(response);
        } catch (error) {
            this.showError(error);
        }
    }
    
    async performSearch(params) {
        const response = await fetch(truck_search_ajax.ajax_url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({
                action: 'truck_search',
                nonce: truck_search_ajax.nonce,
                ...params
            })
        });
        
        return await response.json();
    }
}
```

#### PHP AJAX ハンドラー
```php
class TruckSearchAjax {
    public function __construct() {
        add_action('wp_ajax_truck_search', array($this, 'handle_search'));
        add_action('wp_ajax_nopriv_truck_search', array($this, 'handle_search'));
    }
    
    public function handle_search() {
        // Nonce verification
        if (!wp_verify_nonce($_POST['nonce'], 'truck_search_nonce')) {
            wp_die('Security check failed');
        }
        
        $search_params = $this->sanitize_search_params($_POST);
        $results = $this->perform_search($search_params);
        
        wp_send_json_success($results);
    }
    
    private function perform_search($params) {
        $args = array(
            'post_type' => 'car',
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'meta_query' => array()
        );
        
        // Build meta query based on search parameters
        if (!empty($params['truck_class'])) {
            $args['meta_query'][] = array(
                'key' => 'truck_class',
                'value' => $params['truck_class'],
                'compare' => '='
            );
        }
        
        // Add other meta queries...
        
        $query = new WP_Query($args);
        return $this->format_results($query);
    }
}
```

### 5. ショートコード設計

#### [truck_search] ショートコード
```php
class TruckSearchShortcode {
    public function __construct() {
        add_shortcode('truck_search', array($this, 'render_search_form'));
    }
    
    public function render_search_form($atts) {
        $atts = shortcode_atts(array(
            'show_results' => 'true',
            'results_per_page' => 12,
            'default_class' => '',
            'default_manufacturer' => ''
        ), $atts);
        
        ob_start();
        include plugin_dir_path(__FILE__) . 'partials/truck-search-form.php';
        return ob_get_clean();
    }
}
```

## CSS設計

### レスポンシブレイアウト
```css
.truck-search-form {
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
}

.search-field {
    margin-bottom: 15px;
}

.search-field label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
}

.search-field select,
.search-field input {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
}

.search-actions {
    display: flex;
    gap: 10px;
    margin-top: 20px;
}

.search-btn, .clear-btn {
    padding: 12px 24px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

.search-btn {
    background-color: #0073aa;
    color: white;
}

.clear-btn {
    background-color: #666;
    color: white;
}

/* Mobile responsive */
@media (max-width: 768px) {
    .search-actions {
        flex-direction: column;
    }
    
    .search-btn, .clear-btn {
        width: 100%;
    }
}
```

## エラーハンドリング

### フロントエンド
- AJAX リクエスト失敗時のエラー表示
- ネットワークエラーの処理
- 検索結果0件時のメッセージ表示

### バックエンド
- 不正なパラメータのサニタイゼーション
- データベースエラーの処理
- セキュリティチェック（nonce検証）

## パフォーマンス最適化

### データベース最適化
- メタクエリのインデックス作成
- 検索結果のキャッシュ機能
- ページネーション実装

### フロントエンド最適化
- 検索結果の遅延読み込み
- 画像の最適化
- CSS/JSの最小化

## セキュリティ対策

- nonce による CSRF 対策
- 入力値のサニタイゼーション
- SQLインジェクション対策
- XSS対策

## テスト戦略

### 単体テスト
- 検索クエリ生成のテスト
- データサニタイゼーションのテスト
- AJAX レスポンスのテスト

### 統合テスト
- 検索フォームから結果表示までの流れ
- 複数条件での検索テスト
- モバイルでの動作テスト

### ユーザビリティテスト
- 検索の使いやすさ
- レスポンシブデザインの確認
- アクセシビリティの確認