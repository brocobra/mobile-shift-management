# モバイル対応シフト管理システム

Flask を使用したモバイルファーストのシフト管理Webアプリケーションです。スマートフォンやタブレットで簡単にシフトの登録、表示、削除ができます。

## 特徴

- 📱 **モバイルファースト設計**: スマートフォンでの操作に最適化
- 🎨 **レスポンシブUI**: Bootstrap 5を使用した美しいインターフェース
- 🔒 **セキュア**: SQLインジェクション対策済み
- 💾 **軽量データベース**: SQLiteを使用した簡単セットアップ
- ⚡ **高速**: シンプルな構成で高速動作
- 🌐 **GitHub Codespaces対応**: クラウド環境ですぐに実行可能

## 機能

### シフト管理機能
- ✅ シフト登録（スタッフ名、日付、時間帯）
- 📋 シフト一覧表示（日付昇順ソート）
- 🗑️ シフト削除
- 🔍 直感的な検索・フィルタリング

### 時間帯オプション
- 🌅 **早番**: 9:00-14:00
- 🌞 **中番**: 12:00-17:00  
- 🌙 **遅番**: 17:00-22:00

## 技術スタック

- **バックエンド**: Python 3.10+, Flask 2.3+
- **フロントエンド**: HTML5, CSS3, Bootstrap 5, JavaScript
- **データベース**: SQLite
- **テスト**: pytest, Hypothesis (Property-Based Testing)

## セットアップ手順

### 1. リポジトリのクローン
```bash
git clone <repository-url>
cd mobile-shift-management
```

### 2. 依存関係のインストール
```bash
pip install -r requirements.txt
```

### 3. アプリケーションの起動
```bash
python app.py
```

### 4. ブラウザでアクセス
```
http://localhost:5000
```

## クラウドデプロイ

### Render.com での自動デプロイ (推奨)

1. [Render.com](https://render.com) でアカウント作成
2. 「New Web Service」をクリック
3. GitHubリポジトリを接続
4. 以下の設定で自動デプロイ：
   - **Build Command**: `pip install -r requirements.txt`
   - **Start Command**: `python app.py`
   - **Environment**: `Python 3`
5. デプロイ完了後、`https://your-app-name.onrender.com` でアクセス可能

### GitHub Codespaces での開発・テスト

1. GitHubリポジトリで「Code」→「Codespaces」→「Create codespace」をクリック
2. Codespacesが起動したら、ターミナルで以下を実行：
```bash
pip install -r requirements.txt
python app.py
```
3. ポート5000が自動的に転送され、ブラウザでアクセス可能になります

## ディレクトリ構成

```
mobile-shift-management/
├── app.py                 # メインFlaskアプリケーション
├── database.py           # データベース操作モジュール
├── requirements.txt      # Python依存関係
├── README.md            # このファイル
├── shifts.db            # SQLiteデータベース（自動生成）
├── templates/           # HTMLテンプレート
│   └── index.html      # メインページテンプレート
└── static/             # 静的ファイル（CSS、JS）
    ├── css/
    └── js/
```

## 使用方法

### シフトの登録
1. メインページの「新しいシフトを登録」フォームに入力
2. スタッフ名（最大100文字）を入力
3. 日付をカレンダーから選択
4. 時間帯を3つの選択肢から選択
5. 「シフトを登録」ボタンをクリック

### シフトの確認
- 登録済みシフトは日付の昇順で自動表示
- カード形式で見やすく表示
- 各シフトには削除ボタンが付属

### シフトの削除
- 各シフトカードの削除ボタン（ゴミ箱アイコン）をクリック
- 確認ダイアログで「OK」を選択

## API エンドポイント

| メソッド | エンドポイント | 説明 |
|---------|---------------|------|
| GET | `/` | メインページ表示 |
| POST | `/add_shift` | シフト追加 |
| POST | `/delete_shift/<id>` | シフト削除 |
| GET | `/api/shifts` | シフトデータJSON取得 |

## データベーススキーマ

```sql
CREATE TABLE shifts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    staff_name TEXT NOT NULL CHECK(length(staff_name) <= 100),
    shift_date DATE NOT NULL,
    time_slot TEXT NOT NULL CHECK(time_slot IN ('早番 9-14', '中番 12-17', '遅番 17-22')),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
```

## セキュリティ機能

- ✅ SQLインジェクション対策（パラメータ化クエリ）
- ✅ 入力データバリデーション
- ✅ XSS対策（Flaskの自動エスケープ）
- ✅ CSRF保護対応
- ✅ エラーハンドリング

## テスト

### 基本テストの実行
```bash
pytest
```

### プロパティベーステストの実行
```bash
pytest -v tests/
```

## トラブルシューティング

### よくある問題

**Q: アプリケーションが起動しない**
A: 以下を確認してください：
- Python 3.10以上がインストールされているか
- 依存関係が正しくインストールされているか
- ポート5000が他のプロセスで使用されていないか

**Q: データベースエラーが発生する**
A: `shifts.db`ファイルを削除して再起動してください。データベースが自動で再作成されます。

**Q: モバイルで表示が崩れる**
A: ブラウザのキャッシュをクリアしてください。Bootstrap 5のCDNが正しく読み込まれているか確認してください。

### ログの確認
アプリケーションのログは標準出力に表示されます：
```bash
python app.py
```

## 開発者向け情報

### コードの構成
- `app.py`: Flaskルーティングとビジネスロジック
- `database.py`: データベース操作とバリデーション
- `templates/index.html`: フロントエンドUI

### 拡張可能な機能
- ユーザー認証システム
- シフトの編集機能
- CSV エクスポート/インポート
- メール通知機能
- カレンダー表示

## ライセンス

このプロジェクトはMITライセンスの下で公開されています。

## 貢献

プルリクエストやイシューの報告を歓迎します。

---

**作成者**: Kiro AI Assistant  
**バージョン**: 1.0.0  
**最終更新**: 2024年12月

## 📱 モバイルアクセス

デプロイ後は、iPhone/AndroidのブラウザからURLにアクセスするだけで使用できます：

```
https://your-shift-app.onrender.com
```

### モバイル最適化機能
- ✅ レスポンシブデザイン（Bootstrap 5）
- ✅ タッチ操作対応
- ✅ モバイルブラウザ最適化
- ✅ PWA対応準備済み

### 使用方法
1. スマートフォンのブラウザでURLを開く
2. ホーム画面に追加（ブラウザメニューから）
3. アプリのように使用可能

## 🚀 Render.com デプロイ手順

### 1. GitHubリポジトリの準備
```bash
git add .
git commit -m "Add Render.com deployment configuration"
git push origin main
```

### 2. Render.com でのデプロイ
1. [Render.com](https://render.com) にアクセス
2. GitHubアカウントでサインアップ/ログイン
3. 「New +」→「Web Service」をクリック
4. GitHubリポジトリを選択
5. 以下の設定を確認：
   - **Name**: `mobile-shift-management`（任意の名前）
   - **Environment**: `Python 3`
   - **Build Command**: `pip install -r requirements.txt`
   - **Start Command**: `python app.py`
   - **Plan**: `Free`（無料プラン）
6. 「Create Web Service」をクリック
7. 自動デプロイが開始されます（5-10分程度）

### 3. デプロイ完了
- デプロイが完了すると、`https://your-app-name.onrender.com` のようなURLが生成されます
- このURLをiPhone/Androidでアクセス可能です

### 4. 環境変数の設定（オプション）
Render.comのダッシュボードで以下の環境変数を設定できます：
- `SECRET_KEY`: セキュリティキー（自動生成）
- `FLASK_ENV`: `production`

## 💡 デプロイ後の注意点

### データベースについて
- 無料プランでは、アプリが非アクティブになるとデータが消える可能性があります
- 本格運用の場合は、PostgreSQLなどの永続化データベースの使用を推奨します

### スリープモード
- 無料プランでは、15分間アクセスがないとアプリがスリープします
- 初回アクセス時に起動に30秒程度かかる場合があります

### カスタムドメイン
- 有料プランでは独自ドメインの設定が可能です