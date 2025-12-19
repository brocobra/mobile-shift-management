# -*- coding: utf-8 -*-
"""
ユーザーモデルと認証関連機能

Flask-Loginと連携したユーザー管理機能
- ユーザー認証
- パスワードハッシュ化
- 権限管理
"""

from flask_login import UserMixin
import bcrypt
import sqlite3
import logging
from typing import Optional, Dict, List
from database import get_db_connection

# ログ設定
logger = logging.getLogger(__name__)

class User(UserMixin):
    """
    ユーザーモデルクラス
    Flask-Login UserMixin を継承してセッション管理機能を提供
    """
    
    def __init__(self, id: int, username: str, email: str, password_hash: str, 
                 full_name: str = None, phone_number: str = None, 
                 role: str = 'staff', is_active: bool = True, 
                 created_at: str = None, last_login: str = None):
        self.id = id
        self.username = username
        self.email = email
        self.password_hash = password_hash
        self.full_name = full_name
        self.phone_number = phone_number
        self.role = role
        self.is_active = is_active
        self.created_at = created_at
        self.last_login = last_login
    
    def check_password(self, password: str) -> bool:
        """
        パスワードを検証する
        
        Args:
            password (str): 検証するパスワード
            
        Returns:
            bool: パスワードが正しい場合True
        """
        try:
            return bcrypt.checkpw(password.encode('utf-8'), self.password_hash.encode('utf-8'))
        except Exception as e:
            logger.error(f"パスワード検証エラー: {e}")
            return False
    
    def is_manager(self) -> bool:
        """
        管理者権限を持つかチェック
        
        Returns:
            bool: 管理者の場合True
        """
        return self.role == 'manager'
    
    def is_staff(self) -> bool:
        """
        スタッフ権限を持つかチェック
        
        Returns:
            bool: スタッフの場合True
        """
        return self.role == 'staff'
    
    def get_id(self) -> str:
        """
        Flask-Login用のユーザーID取得
        
        Returns:
            str: ユーザーID（文字列）
        """
        return str(self.id)
    
    @property
    def is_authenticated(self) -> bool:
        """認証済みかどうか"""
        return True
    
    @property
    def is_anonymous(self) -> bool:
        """匿名ユーザーかどうか"""
        return False
    
    def get_active(self) -> bool:
        """アクティブなユーザーかどうか"""
        return self.is_active

def hash_password(password: str) -> str:
    """
    パスワードをハッシュ化する
    
    Args:
        password (str): ハッシュ化するパスワード
        
    Returns:
        str: ハッシュ化されたパスワード
    """
    salt = bcrypt.gensalt(rounds=12)
    hashed = bcrypt.hashpw(password.encode('utf-8'), salt)
    return hashed.decode('utf-8')

def create_user(username: str, email: str, password: str, full_name: str = None, 
                phone_number: str = None, role: str = 'staff') -> Optional[int]:
    """
    新しいユーザーを作成する
    
    Args:
        username (str): ユーザー名
        email (str): メールアドレス
        password (str): パスワード
        full_name (str): フルネーム
        phone_number (str): 電話番号
        role (str): 役割（staff/manager）
        
    Returns:
        Optional[int]: 作成されたユーザーのID、失敗時はNone
    """
    # 入力データの検証
    if not username or len(username.strip()) == 0:
        raise ValueError("ユーザー名は必須です")
    
    if not email or len(email.strip()) == 0:
        raise ValueError("メールアドレスは必須です")
    
    if not password or len(password) < 6:
        raise ValueError("パスワードは6文字以上で入力してください")
    
    if role not in ['staff', 'manager']:
        raise ValueError("役割はstaffまたはmanagerを指定してください")
    
    try:
        # パスワードハッシュ化
        password_hash = hash_password(password)
        
        with get_db_connection() as conn:
            cursor = conn.execute('''
                INSERT INTO users (username, email, password_hash, full_name, phone_number, role)
                VALUES (?, ?, ?, ?, ?, ?)
            ''', (username.strip(), email.strip(), password_hash, 
                  full_name.strip() if full_name else None,
                  phone_number.strip() if phone_number else None, role))
            
            conn.commit()
            user_id = cursor.lastrowid
            
            logger.info(f"ユーザー作成成功: ID={user_id}, ユーザー名={username}")
            return user_id
            
    except sqlite3.IntegrityError as e:
        if 'username' in str(e):
            raise ValueError("このユーザー名は既に使用されています")
        elif 'email' in str(e):
            raise ValueError("このメールアドレスは既に使用されています")
        else:
            raise ValueError("データベース制約違反が発生しました")
    except Exception as e:
        logger.error(f"ユーザー作成エラー: {e}")
        raise

def get_user_by_id(user_id: int) -> Optional[User]:
    """
    IDでユーザーを取得する
    
    Args:
        user_id (int): ユーザーID
        
    Returns:
        Optional[User]: ユーザーオブジェクト、存在しない場合はNone
    """
    try:
        with get_db_connection() as conn:
            cursor = conn.execute('''
                SELECT id, username, email, password_hash, full_name, phone_number, 
                       role, is_active, created_at, last_login
                FROM users WHERE id = ?
            ''', (user_id,))
            
            row = cursor.fetchone()
            if row:
                return User(
                    id=row['id'],
                    username=row['username'],
                    email=row['email'],
                    password_hash=row['password_hash'],
                    full_name=row['full_name'],
                    phone_number=row['phone_number'],
                    role=row['role'],
                    is_active=bool(row['is_active']),
                    created_at=row['created_at'],
                    last_login=row['last_login']
                )
            return None
            
    except Exception as e:
        logger.error(f"ユーザー取得エラー (ID: {user_id}): {e}")
        return None

def get_user_by_username(username: str) -> Optional[User]:
    """
    ユーザー名でユーザーを取得する
    
    Args:
        username (str): ユーザー名
        
    Returns:
        Optional[User]: ユーザーオブジェクト、存在しない場合はNone
    """
    try:
        with get_db_connection() as conn:
            cursor = conn.execute('''
                SELECT id, username, email, password_hash, full_name, phone_number, 
                       role, is_active, created_at, last_login
                FROM users WHERE username = ?
            ''', (username,))
            
            row = cursor.fetchone()
            if row:
                return User(
                    id=row['id'],
                    username=row['username'],
                    email=row['email'],
                    password_hash=row['password_hash'],
                    full_name=row['full_name'],
                    phone_number=row['phone_number'],
                    role=row['role'],
                    is_active=bool(row['is_active']),
                    created_at=row['created_at'],
                    last_login=row['last_login']
                )
            return None
            
    except Exception as e:
        logger.error(f"ユーザー取得エラー (ユーザー名: {username}): {e}")
        return None

def update_last_login(user_id: int) -> None:
    """
    最終ログイン時刻を更新する
    
    Args:
        user_id (int): ユーザーID
    """
    try:
        with get_db_connection() as conn:
            conn.execute('''
                UPDATE users SET last_login = CURRENT_TIMESTAMP WHERE id = ?
            ''', (user_id,))
            conn.commit()
            
    except Exception as e:
        logger.error(f"最終ログイン時刻更新エラー (ID: {user_id}): {e}")

def get_all_users() -> List[Dict]:
    """
    全ユーザーを取得する（管理者用）
    
    Returns:
        List[Dict]: ユーザー情報のリスト
    """
    try:
        with get_db_connection() as conn:
            cursor = conn.execute('''
                SELECT id, username, email, full_name, phone_number, role, 
                       is_active, created_at, last_login
                FROM users ORDER BY created_at DESC
            ''')
            
            users = [dict(row) for row in cursor.fetchall()]
            logger.info(f"全ユーザー取得成功: {len(users)}件")
            return users
            
    except Exception as e:
        logger.error(f"全ユーザー取得エラー: {e}")
        return []

def update_user_profile(user_id: int, full_name: str = None, 
                       phone_number: str = None, email: str = None) -> bool:
    """
    ユーザープロフィールを更新する
    
    Args:
        user_id (int): ユーザーID
        full_name (str): フルネーム
        phone_number (str): 電話番号
        email (str): メールアドレス
        
    Returns:
        bool: 更新成功時True
    """
    try:
        with get_db_connection() as conn:
            # 更新するフィールドを動的に構築
            update_fields = []
            params = []
            
            if full_name is not None:
                update_fields.append("full_name = ?")
                params.append(full_name.strip() if full_name else None)
            
            if phone_number is not None:
                update_fields.append("phone_number = ?")
                params.append(phone_number.strip() if phone_number else None)
            
            if email is not None:
                update_fields.append("email = ?")
                params.append(email.strip())
            
            if not update_fields:
                return True  # 更新するものがない場合は成功とする
            
            params.append(user_id)
            
            query = f"UPDATE users SET {', '.join(update_fields)} WHERE id = ?"
            conn.execute(query, params)
            conn.commit()
            
            logger.info(f"ユーザープロフィール更新成功: ID={user_id}")
            return True
            
    except sqlite3.IntegrityError as e:
        if 'email' in str(e):
            raise ValueError("このメールアドレスは既に使用されています")
        else:
            raise ValueError("データベース制約違反が発生しました")
    except Exception as e:
        logger.error(f"ユーザープロフィール更新エラー (ID: {user_id}): {e}")
        return False