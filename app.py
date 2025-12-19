# -*- coding: utf-8 -*-
"""
Flask シフト管理システム - メインアプリケーション

モバイル対応のシフト管理Webアプリケーション
スタッフがシフトの登録、表示、削除を行うことができる
"""

from flask import Flask, render_template, request, redirect, url_for, flash, jsonify
import os
from datetime import datetime
import logging

# データベース操作モジュールをインポート
from database import init_db, add_shift, get_all_shifts, delete_shift, get_shift_by_id

# Flaskアプリケーションの初期化
app = Flask(__name__)

# セキュリティのためのシークレットキー設定
# 本番環境では環境変数から取得することを推奨
app.secret_key = os.environ.get('SECRET_KEY', 'dev-secret-key-change-in-production')

# ログ設定
logging.basicConfig(level=logging.INFO)
logger = logging.getLogger(__name__)

# アプリケーション設定
app.config['DATABASE'] = 'shifts.db'

@app.route('/')
def index():
    """
    メインページ - シフト入力フォームとシフト一覧を表示
    
    Returns:
        str: レンダリングされたHTMLテンプレート
    """
    try:
        # データベースから全シフトを取得
        shifts = get_all_shifts()
        
        return render_template('index.html', shifts=shifts)
    except Exception as e:
        logger.error(f"メインページ表示エラー: {e}")
        flash('データの読み込み中にエラーが発生しました', 'error')
        return render_template('index.html', shifts=[])

@app.route('/add_shift', methods=['POST'])
def add_shift_route():
    """
    シフト追加処理
    
    Returns:
        Response: リダイレクトレスポンス
    """
    try:
        # フォームデータの取得
        staff_name = request.form.get('staff_name', '').strip()
        shift_date = request.form.get('shift_date', '')
        time_slot = request.form.get('time_slot', '')
        
        # 基本的なバリデーション
        if not staff_name or not shift_date or not time_slot:
            flash('すべての項目を入力してください', 'error')
            return redirect(url_for('index'))
        
        # 名前の長さチェック
        if len(staff_name) > 100:
            flash('名前は100文字以内で入力してください', 'error')
            return redirect(url_for('index'))
        
        # 時間スロットの妥当性チェック
        valid_time_slots = ['早番 9-14', '中番 12-17', '遅番 17-22']
        if time_slot not in valid_time_slots:
            flash('有効な時間帯を選択してください', 'error')
            return redirect(url_for('index'))
        
        # データベースに保存
        add_shift(staff_name, shift_date, time_slot)
        
        flash('シフトが正常に登録されました', 'success')
        logger.info(f"シフト登録: {staff_name}, {shift_date}, {time_slot}")
        
    except Exception as e:
        logger.error(f"シフト追加エラー: {e}")
        flash('シフトの登録中にエラーが発生しました', 'error')
    
    return redirect(url_for('index'))

@app.route('/delete_shift/<int:shift_id>', methods=['POST'])
def delete_shift_route(shift_id):
    """
    シフト削除処理
    
    Args:
        shift_id (int): 削除するシフトのID
        
    Returns:
        Response: リダイレクトレスポンス
    """
    try:
        # データベースから削除
        result = delete_shift(shift_id)
        if not result:
            flash('削除対象のシフトが見つかりませんでした', 'warning')
            return redirect(url_for('index'))
        
        flash('シフトが削除されました', 'success')
        logger.info(f"シフト削除: ID {shift_id}")
        
    except Exception as e:
        logger.error(f"シフト削除エラー: {e}")
        flash('シフトの削除中にエラーが発生しました', 'error')
    
    return redirect(url_for('index'))

@app.route('/api/shifts')
def api_shifts():
    """
    シフトデータのJSON API（AJAX用）
    
    Returns:
        Response: JSON形式のシフトデータ
    """
    try:
        # データベースから全シフトを取得
        shifts = get_all_shifts()
        
        return jsonify({
            'status': 'success',
            'shifts': shifts
        })
    except Exception as e:
        logger.error(f"API エラー: {e}")
        return jsonify({
            'status': 'error',
            'message': 'データの取得に失敗しました'
        }), 500

@app.errorhandler(404)
def not_found_error(error):
    """404エラーハンドラー"""
    return redirect(url_for('index'))

@app.errorhandler(500)
def internal_error(error):
    """500エラーハンドラー"""
    logger.error(f"内部サーバーエラー: {error}")
    flash('システムエラーが発生しました', 'error')
    return redirect(url_for('index'))

if __name__ == '__main__':
    # データベース初期化
    init_db()
    
    # サーバーの起動
    # Render.com対応: 環境変数PORTを使用
    port = int(os.environ.get('PORT', 5000))
    debug_mode = os.environ.get('FLASK_ENV') != 'production'
    
    app.run(
        host='0.0.0.0',
        port=port,
        debug=debug_mode
    )