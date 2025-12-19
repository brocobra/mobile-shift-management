# Design Document

## Overview

ユーザー認証システムは、既存のシフト管理システムにセキュアなログイン機能とロールベースアクセス制御を追加します。Flask-Loginを使用してセッション管理を行い、bcryptでパスワードハッシュ化を実装し、スタッフと管理者の2つの役割に基づいて異なる機能へのアクセスを制御します。

## Architecture

### 拡張されたシステム構成

```
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   Mobile Client │    │   Flask App     │    │   SQLite DB     │
│   (Browser)     │◄──►│   + Auth        │◄──►│   + Users       │
└─────────────────┘    └─────────────────┘    └─────────────────┘
                              │
                              ▼
                       ┌─────────────────┐
                       │   Templates     │
                       │   + Auth Pages  │
                       └─────────────────┘
```

### 認証フロー

```
Login Request → Credential Validation → Session Creation → Role-based Redirect
     ↓                    ↓                    ↓                    ↓
User Input → Password Hash Check → Flask-Login → Staff/Manager Dashboard
```

## Components and Interfaces

### 新規コンポーネント

1. **Authentication Module (auth.py)**
   - ユーザー登録・ログイン・ログアウト処理
   - パスワードハッシュ化・検証
   - セッション管理

2. **User Management Module (user_models.py)**
   - ユーザーデータモデル
   - プロフィール管理
   - 権限チェック

3. **Dashboard Templates**
   - スタッフ用ダッシュボード
   - 管理者用ダッシュボード
   - プロフィール編集ページ

### 新しいAPI Endpoints

- `GET /login` - ログインページ表示
- `POST /login` - ログイン処理
- `GET /register` - 登録ページ表示
- `POST /register` - ユーザー登録処理
- `GET /logout` - ログアウト処理
- `GET /dashboard` - ダッシュボード（ロール別リダイレクト）
- `GET /profile` - プロフィール表示・編集
- `POST /profile` - プロフィール更新
- `GET /admin/users` - ユーザー管理（管理者のみ）
- `GET /admin/shifts` - 全シフト管理（管理者のみ）

## Data Models

### User Entity

```python
class User:
    id: int (Primary Key, Auto-increment)
    username: str (Unique, Max 50 characters, Not Null)
    email: str (Unique, Max 100 characters, Not Null)
    password_hash: str (Not Null)
    full_name: str (Max 100 characters)
    phone_number: str (Max 20 characters)
    role: str (Enum: "staff", "manager", Default: "staff")
    is_active: bool (Default: True)
    created_at: datetime (Auto-generated)
    last_login: datetime (Nullable)
```

### Updated Shift Entity

```python
class Shift:
    id: int (Primary Key, Auto-increment)
    user_id: int (Foreign Key to User.id, Not Null)
    shift_date: date (Not Null)
    time_slot: str (Enum: "早番 9-14", "中番 12-17", "遅番 17-22")
    status: str (Enum: "pending", "approved", "rejected", Default: "pending")
    notes: str (Max 500 characters, Nullable)
    created_at: datetime (Auto-generated)
    updated_at: datetime (Auto-updated)
```

### Database Schema

```sql
-- Users table
CREATE TABLE users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT UNIQUE NOT NULL CHECK(length(username) <= 50),
    email TEXT UNIQUE NOT NULL CHECK(length(email) <= 100),
    password_hash TEXT NOT NULL,
    full_name TEXT CHECK(length(full_name) <= 100),
    phone_number TEXT CHECK(length(phone_number) <= 20),
    role TEXT NOT NULL DEFAULT 'staff' CHECK(role IN ('staff', 'manager')),
    is_active BOOLEAN DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    last_login DATETIME
);

-- Updated shifts table
CREATE TABLE shifts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    shift_date DATE NOT NULL,
    time_slot TEXT NOT NULL CHECK(time_slot IN ('早番 9-14', '中番 12-17', '遅番 17-22')),
    status TEXT DEFAULT 'pending' CHECK(status IN ('pending', 'approved', 'rejected')),
    notes TEXT CHECK(length(notes) <= 500),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users (id)
);
```

## Security Features

### Password Security
- bcrypt ハッシュ化（コスト係数12）
- ソルト自動生成
- レインボーテーブル攻撃対策

### Session Security
- Flask-Login セッション管理
- セッションタイムアウト（24時間）
- CSRF トークン保護
- セキュアクッキー設定

### Access Control
- ロールベースアクセス制御（RBAC）
- 認証必須ページの保護
- 管理者権限チェック
- 不正アクセス試行のログ記録

## User Interface Design

### Staff Dashboard Features
- 📊 **個人シフト概要**: 今月のシフト統計
- 📅 **シフト登録**: 新しいシフトの追加
- 📋 **シフト履歴**: 過去のシフト一覧
- 👤 **プロフィール管理**: 個人情報編集
- 🔔 **通知**: シフト承認状況

### Manager Dashboard Features
- 📈 **全体統計**: 店舗全体のシフト状況
- 👥 **スタッフ管理**: 全スタッフ一覧・管理
- 📅 **シフト承認**: 申請されたシフトの承認・却下
- 📊 **レポート**: 勤務時間・統計レポート
- ⚙️ **システム設定**: ユーザー権限・システム設定
- 📤 **データエクスポート**: CSV/PDF出力

## Error Handling

### Authentication Errors
- **Invalid Credentials**: ログイン失敗時の適切なエラーメッセージ
- **Account Locked**: 複数回失敗時のアカウントロック
- **Session Expired**: セッション期限切れ時の再ログイン促進

### Authorization Errors
- **Access Denied**: 権限不足時の403エラー
- **Role Mismatch**: 不正な権限アクセス試行の記録

## Testing Strategy

### Authentication Testing
- ログイン・ログアウト機能テスト
- パスワードハッシュ化検証
- セッション管理テスト
- 権限チェックテスト

### Integration Testing
- 既存シフト機能との統合テスト
- データベース移行テスト
- UI/UX テスト