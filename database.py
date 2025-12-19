# -*- coding: utf-8 -*-
"""
データベース操作モジュール

SQLiteデータベースを使用したシフト管理システムのデータ操作
- データベース接続管理
- スキーマ初期化
- シフトデータのCRUD操作
- セキュリティ対策（SQLインジェクション防止）
"""

import sqlite3
import logging
from datetime import datetime, date
from typing import List, Dict, Optional, Tuple
import os

# ログ設定
logger = logging.getLogger(__name__)

# データベースファイルのパス
DATABASE_PATH = 'shifts.db'

def get_db_connection() -> sqlite3.Connection:
    """
    データベース接続を取得する
    
    Returns:
        sqlite3.Connection: データベース接続オブジェクト
        
    Raises:
        sqlite3.Error: データベース接続エラー
    """
    try:
        conn = sqlite3.connect(DATABASE_PATH)
        # Row factoryを設定して辞書形式でデータを取得できるようにする
        conn.row_factory = sqlite3.Row
        # 外部キー制約を有効にする
        conn.execute('PRAGMA foreign_keys = ON')
        return conn
    except sqlite3.Error as e:
        logger.error(f"データベース接続エラー: {e}")
        raise

def init_db() -> None:
    """
    データベースとテーブルを初期化する
    
    ユーザー認証システム対応版:
    - usersテーブル: ユーザー情報とログイン認証
    - shiftsテーブル: ユーザーIDと関連付けられたシフト情報
    
    Raises:
        sqlite3.Error: データベース操作エラー
    """
    try:
        with get_db_connection() as conn:
            # usersテーブルの作成
            conn.execute('''
                CREATE TABLE IF NOT EXISTS users (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    username TEXT UNIQUE NOT NULL CHECK(length(username) <= 50 AND length(username) > 0),
                    email TEXT UNIQUE NOT NULL CHECK(length(email) <= 100 AND length(email) > 0),
                    password_hash TEXT NOT NULL,
                    full_name TEXT CHECK(length(full_name) <= 100),
                    phone_number TEXT CHECK(length(phone_number) <= 20),
                    role TEXT NOT NULL DEFAULT 'staff' CHECK(role IN ('staff', 'manager')),
                    is_active BOOLEAN DEFAULT 1,
                    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                    last_login DATETIME
                )
            ''')
            
            # 既存のshiftsテーブルをチェックして、必要に応じて更新
            cursor = conn.execute("PRAGMA table_info(shifts)")
            columns = [column[1] for column in cursor.fetchall()]
            
            if 'user_id' not in columns:
                # 既存のshiftsテーブルがある場合は、新しいスキーマで再作成
                logger.info("既存のshiftsテーブルをユーザー認証対応版に更新中...")
                
                # 既存データのバックアップ
                conn.execute('''
                    CREATE TABLE IF NOT EXISTS shifts_backup AS 
                    SELECT * FROM shifts
                ''')
                
                # 新しいshiftsテーブルの作成
                conn.execute('DROP TABLE IF EXISTS shifts')
                
            # 新しいshiftsテーブルの作成
            conn.execute('''
                CREATE TABLE IF NOT EXISTS shifts (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    user_id INTEGER NOT NULL,
                    shift_date DATE NOT NULL,
                    time_slot TEXT NOT NULL CHECK(time_slot IN ('早番 9-14', '中番 12-17', '遅番 17-22')),
                    status TEXT DEFAULT 'pending' CHECK(status IN ('pending', 'approved', 'rejected')),
                    notes TEXT CHECK(length(notes) <= 500),
                    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                    FOREIGN KEY (user_id) REFERENCES users (id)
                )
            ''')
            
            # インデックスの作成
            conn.execute('''
                CREATE INDEX IF NOT EXISTS idx_shift_date ON shifts(shift_date)
            ''')
            conn.execute('''
                CREATE INDEX IF NOT EXISTS idx_shift_user ON shifts(user_id)
            ''')
            conn.execute('''
                CREATE INDEX IF NOT EXISTS idx_user_username ON users(username)
            ''')
            conn.execute('''
                CREATE INDEX IF NOT EXISTS idx_user_email ON users(email)
            ''')
            
            # デフォルト管理者アカウントの作成（存在しない場合）
            cursor = conn.execute('SELECT COUNT(*) FROM users WHERE role = "manager"')
            manager_count = cursor.fetchone()[0]
            
            if manager_count == 0:
                # 循環インポートを避けるため、ここでbcryptを直接使用
                import bcrypt
                salt = bcrypt.gensalt(rounds=12)
                admin_password_hash = bcrypt.hashpw('admin123'.encode('utf-8'), salt).decode('utf-8')
                conn.execute('''
                    INSERT INTO users (username, email, password_hash, full_name, role)
                    VALUES (?, ?, ?, ?, ?)
                ''', ('admin', 'admin@example.com', admin_password_hash, '管理者', 'manager'))
                logger.info("デフォルト管理者アカウントを作成しました (username: admin, password: admin123)")
            
            conn.commit()
            logger.info("データベースが正常に初期化されました（ユーザー認証対応版）")
            
    except sqlite3.Error as e:
        logger.error(f"データベース初期化エラー: {e}")
        raise

def add_shift(staff_name: str, shift_date: str, time_slot: str) -> int:
    """
    新しいシフトをデータベースに追加する
    
    Args:
        staff_name (str): スタッフ名（1-100文字）
        shift_date (str): シフト日付（YYYY-MM-DD形式）
        time_slot (str): 時間帯（早番 9-14, 中番 12-17, 遅番 17-22のいずれか）
        
    Returns:
        int: 追加されたシフトのID
        
    Raises:
        ValueError: 入力データが無効な場合
        sqlite3.Error: データベース操作エラー
    """
    # 入力データの検証
    if not staff_name or len(staff_name.strip()) == 0:
        raise ValueError("スタッフ名は必須です")
    
    if len(staff_name) > 100:
        raise ValueError("スタッフ名は100文字以内で入力してください")
    
    # 有効な時間スロットの確認
    valid_time_slots = ['早番 9-14', '中番 12-17', '遅番 17-22']
    if time_slot not in valid_time_slots:
        raise ValueError(f"無効な時間帯です。有効な選択肢: {', '.join(valid_time_slots)}")
    
    # 日付形式の検証
    try:
        datetime.strptime(shift_date, '%Y-%m-%d')
    except ValueError:
        raise ValueError("日付はYYYY-MM-DD形式で入力してください")
    
    try:
        with get_db_connection() as conn:
            # パラメータ化クエリを使用してSQLインジェクションを防止
            cursor = conn.execute('''
                INSERT INTO shifts (staff_name, shift_date, time_slot)
                VALUES (?, ?, ?)
            ''', (staff_name.strip(), shift_date, time_slot))
            
            conn.commit()
            shift_id = cursor.lastrowid
            
            logger.info(f"シフト追加成功: ID={shift_id}, スタッフ={staff_name}, 日付={shift_date}, 時間={time_slot}")
            return shift_id
            
    except sqlite3.IntegrityError as e:
        logger.error(f"データ整合性エラー: {e}")
        raise ValueError("データベース制約違反: 入力データを確認してください")
    except sqlite3.Error as e:
        logger.error(f"シフト追加エラー: {e}")
        raise

def get_all_shifts() -> List[Dict]:
    """
    すべてのシフトを日付の昇順で取得する
    
    Returns:
        List[Dict]: シフトデータのリスト
                   各辞書には id, staff_name, shift_date, time_slot, created_at が含まれる
                   
    Raises:
        sqlite3.Error: データベース操作エラー
    """
    try:
        with get_db_connection() as conn:
            cursor = conn.execute('''
                SELECT id, staff_name, shift_date, time_slot, created_at
                FROM shifts
                ORDER BY shift_date ASC, time_slot ASC
            ''')
            
            # sqlite3.Rowオブジェクトを辞書に変換
            shifts = [dict(row) for row in cursor.fetchall()]
            
            logger.info(f"シフト取得成功: {len(shifts)}件")
            return shifts
            
    except sqlite3.Error as e:
        logger.error(f"シフト取得エラー: {e}")
        raise

def get_shift_by_id(shift_id: int) -> Optional[Dict]:
    """
    指定されたIDのシフトを取得する
    
    Args:
        shift_id (int): シフトID
        
    Returns:
        Optional[Dict]: シフトデータ（存在しない場合はNone）
        
    Raises:
        sqlite3.Error: データベース操作エラー
    """
    try:
        with get_db_connection() as conn:
            cursor = conn.execute('''
                SELECT id, staff_name, shift_date, time_slot, created_at
                FROM shifts
                WHERE id = ?
            ''', (shift_id,))
            
            row = cursor.fetchone()
            if row:
                return dict(row)
            return None
            
    except sqlite3.Error as e:
        logger.error(f"シフト取得エラー (ID: {shift_id}): {e}")
        raise

def delete_shift(shift_id: int) -> bool:
    """
    指定されたIDのシフトを削除する
    
    Args:
        shift_id (int): 削除するシフトのID
        
    Returns:
        bool: 削除が成功した場合True、対象が存在しなかった場合False
        
    Raises:
        sqlite3.Error: データベース操作エラー
    """
    try:
        with get_db_connection() as conn:
            cursor = conn.execute('''
                DELETE FROM shifts WHERE id = ?
            ''', (shift_id,))
            
            conn.commit()
            deleted_count = cursor.rowcount
            
            if deleted_count > 0:
                logger.info(f"シフト削除成功: ID={shift_id}")
                return True
            else:
                logger.warning(f"削除対象のシフトが見つかりません: ID={shift_id}")
                return False
                
    except sqlite3.Error as e:
        logger.error(f"シフト削除エラー (ID: {shift_id}): {e}")
        raise

def get_shifts_by_date_range(start_date: str, end_date: str) -> List[Dict]:
    """
    指定された日付範囲のシフトを取得する
    
    Args:
        start_date (str): 開始日（YYYY-MM-DD形式）
        end_date (str): 終了日（YYYY-MM-DD形式）
        
    Returns:
        List[Dict]: 指定期間のシフトデータのリスト
        
    Raises:
        ValueError: 日付形式が無効な場合
        sqlite3.Error: データベース操作エラー
    """
    # 日付形式の検証
    try:
        datetime.strptime(start_date, '%Y-%m-%d')
        datetime.strptime(end_date, '%Y-%m-%d')
    except ValueError:
        raise ValueError("日付はYYYY-MM-DD形式で入力してください")
    
    try:
        with get_db_connection() as conn:
            cursor = conn.execute('''
                SELECT id, staff_name, shift_date, time_slot, created_at
                FROM shifts
                WHERE shift_date BETWEEN ? AND ?
                ORDER BY shift_date ASC, time_slot ASC
            ''', (start_date, end_date))
            
            shifts = [dict(row) for row in cursor.fetchall()]
            
            logger.info(f"期間指定シフト取得成功: {start_date}～{end_date}, {len(shifts)}件")
            return shifts
            
    except sqlite3.Error as e:
        logger.error(f"期間指定シフト取得エラー: {e}")
        raise

def get_database_stats() -> Dict[str, int]:
    """
    データベースの統計情報を取得する
    
    Returns:
        Dict[str, int]: 統計情報（総シフト数、スタッフ数など）
        
    Raises:
        sqlite3.Error: データベース操作エラー
    """
    try:
        with get_db_connection() as conn:
            # 総シフト数
            total_shifts = conn.execute('SELECT COUNT(*) FROM shifts').fetchone()[0]
            
            # ユニークなスタッフ数
            unique_staff = conn.execute('SELECT COUNT(DISTINCT staff_name) FROM shifts').fetchone()[0]
            
            # 時間帯別の統計
            time_slot_stats = {}
            for time_slot in ['早番 9-14', '中番 12-17', '遅番 17-22']:
                count = conn.execute(
                    'SELECT COUNT(*) FROM shifts WHERE time_slot = ?', 
                    (time_slot,)
                ).fetchone()[0]
                time_slot_stats[time_slot] = count
            
            stats = {
                'total_shifts': total_shifts,
                'unique_staff': unique_staff,
                **time_slot_stats
            }
            
            logger.info(f"データベース統計取得成功: {stats}")
            return stats
            
    except sqlite3.Error as e:
        logger.error(f"統計情報取得エラー: {e}")
        raise

def get_shifts_by_user(user_id: int) -> List[Dict]:
    """
    指定されたユーザーのシフトを取得する
    
    Args:
        user_id (int): ユーザーID
        
    Returns:
        List[Dict]: ユーザーのシフトデータのリスト
        
    Raises:
        sqlite3.Error: データベース操作エラー
    """
    try:
        with get_db_connection() as conn:
            cursor = conn.execute('''
                SELECT s.id, s.user_id, s.shift_date, s.time_slot, s.status, s.notes, 
                       s.created_at, s.updated_at, u.username, u.full_name
                FROM shifts s
                JOIN users u ON s.user_id = u.id
                WHERE s.user_id = ?
                ORDER BY s.shift_date ASC, s.time_slot ASC
            ''', (user_id,))
            
            shifts = [dict(row) for row in cursor.fetchall()]
            
            logger.info(f"ユーザーシフト取得成功: ユーザーID={user_id}, {len(shifts)}件")
            return shifts
            
    except sqlite3.Error as e:
        logger.error(f"ユーザーシフト取得エラー (ユーザーID: {user_id}): {e}")
        raise

def add_shift_for_user(user_id: int, shift_date: str, time_slot: str, notes: str = None) -> int:
    """
    ユーザー用のシフト追加機能
    
    Args:
        user_id (int): ユーザーID
        shift_date (str): シフト日付（YYYY-MM-DD形式）
        time_slot (str): 時間帯
        notes (str): 備考
        
    Returns:
        int: 追加されたシフトのID
        
    Raises:
        ValueError: 入力データが無効な場合
        sqlite3.Error: データベース操作エラー
    """
    # 有効な時間スロットの確認
    valid_time_slots = ['早番 9-14', '中番 12-17', '遅番 17-22']
    if time_slot not in valid_time_slots:
        raise ValueError(f"無効な時間帯です。有効な選択肢: {', '.join(valid_time_slots)}")
    
    # 日付形式の検証
    try:
        datetime.strptime(shift_date, '%Y-%m-%d')
    except ValueError:
        raise ValueError("日付はYYYY-MM-DD形式で入力してください")
    
    try:
        with get_db_connection() as conn:
            cursor = conn.execute('''
                INSERT INTO shifts (user_id, shift_date, time_slot, notes)
                VALUES (?, ?, ?, ?)
            ''', (user_id, shift_date, time_slot, notes))
            
            conn.commit()
            shift_id = cursor.lastrowid
            
            logger.info(f"ユーザーシフト追加成功: ID={shift_id}, ユーザーID={user_id}, 日付={shift_date}, 時間={time_slot}")
            return shift_id
            
    except sqlite3.Error as e:
        logger.error(f"ユーザーシフト追加エラー: {e}")
        raise

def update_shift_status(shift_id: int, status: str) -> bool:
    """
    シフトの状態を更新する（管理者用）
    
    Args:
        shift_id (int): シフトID
        status (str): 新しい状態（pending, approved, rejected）
        
    Returns:
        bool: 更新成功時True
        
    Raises:
        ValueError: 無効な状態が指定された場合
        sqlite3.Error: データベース操作エラー
    """
    valid_statuses = ['pending', 'approved', 'rejected']
    if status not in valid_statuses:
        raise ValueError(f"無効な状態です。有効な選択肢: {', '.join(valid_statuses)}")
    
    try:
        with get_db_connection() as conn:
            cursor = conn.execute('''
                UPDATE shifts 
                SET status = ?, updated_at = CURRENT_TIMESTAMP 
                WHERE id = ?
            ''', (status, shift_id))
            
            conn.commit()
            updated_count = cursor.rowcount
            
            if updated_count > 0:
                logger.info(f"シフト状態更新成功: ID={shift_id}, 状態={status}")
                return True
            else:
                logger.warning(f"更新対象のシフトが見つかりません: ID={shift_id}")
                return False
                
    except sqlite3.Error as e:
        logger.error(f"シフト状態更新エラー (ID: {shift_id}): {e}")
        raise

# データベースファイルが存在しない場合の初期化
if not os.path.exists(DATABASE_PATH):
    logger.info("データベースファイルが存在しないため、初期化を実行します")
    init_db()