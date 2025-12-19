# -*- coding: utf-8 -*-
"""
Flask シフト管理システム - メインアプリケーション

モバイル対応のシフト管理Webアプリケーション
スタッフがシフトの登録、表示、削除を行うことができる
"""

from flask import Flask, render_template, request, redirect, url_for, flash, jsonify, session
from flask_login import LoginManager, login_user, logout_user, login_required, current_user
from flask_wtf.csrf import CSRFProtect
import os
from datetime import datetime, timedelta
import logging

# データベース操作モジュールをインポート
from database import init_db, add_shift, get_all_shifts, delete_shift, get_shift_by_id

# Flaskアプリケーションの初期化
app = Flask(__name__)

# セキュリティのためのシークレットキー設定
# 本番環境では環境変数から取得することを推奨
app.secret_key = os.environ.get('SECRET_KEY', 'dev-secret-key-change-in-production')

# セッション設定
app.config['PERMANENT_SESSION_LIFETIME'] = timedelta(hours=24)
app.config['SESSION_COOKIE_SECURE'] = os.environ.get('FLASK_ENV') == 'production'
app.config['SESSION_COOKIE_HTTPONLY'] = True
app.config['SESSION_COOKIE_SAMESITE'] = 'Lax'

# CSRF保護の初期化
csrf = CSRFProtect(app)

# Flask-Login の初期化
login_manager = LoginManager()
login_manager.init_app(app)
login_manager.login_view = 'login'
login_manager.login_message = 'このページにアクセスするにはログインが必要です。'
login_manager.login_message_category = 'info'

# ログ設定
logging.basicConfig(level=logging.INFO)
logger = logging.getLogger(__name__)

# アプリケーション設定
app.config['DATABASE'] = 'shifts.db'

# Flask-Login ユーザーローダー
@login_manager.user_loader
def load_user(user_id):
    """Flask-Login用のユーザーローダー"""
    from user_models import get_user_by_id
    return get_user_by_id(int(user_id))

@app.route('/register', methods=['GET', 'POST'])
def register():
    """
    ユーザー登録処理
    
    Returns:
        Response: 登録フォームまたはリダイレクト
    """
    if request.method == 'POST':
        try:
            # フォームデータの取得
            username = request.form.get('username', '').strip()
            email = request.form.get('email', '').strip()
            password = request.form.get('password', '')
            confirm_password = request.form.get('confirm_password', '')
            full_name = request.form.get('full_name', '').strip()
            phone_number = request.form.get('phone_number', '').strip()
            role = request.form.get('role', 'staff')
            
            # 基本的なバリデーション
            if not username or not email or not password:
                flash('ユーザー名、メールアドレス、パスワードは必須です', 'error')
                return render_template('register.html')
            
            if password != confirm_password:
                flash('パスワードが一致しません', 'error')
                return render_template('register.html')
            
            if len(password) < 6:
                flash('パスワードは6文字以上で入力してください', 'error')
                return render_template('register.html')
            
            # ユーザー作成
            from user_models import create_user
            user_id = create_user(
                username=username,
                email=email,
                password=password,
                full_name=full_name if full_name else None,
                phone_number=phone_number if phone_number else None,
                role=role
            )
            
            flash('アカウントが正常に作成されました。ログインしてください。', 'success')
            logger.info(f"新規ユーザー登録: ID={user_id}, ユーザー名={username}")
            return redirect(url_for('login'))
            
        except ValueError as e:
            flash(str(e), 'error')
            return render_template('register.html')
        except Exception as e:
            logger.error(f"ユーザー登録エラー: {e}")
            flash('登録中にエラーが発生しました', 'error')
            return render_template('register.html')
    
    return render_template('register.html')

@app.route('/login', methods=['GET', 'POST'])
def login():
    """
    ログイン処理
    
    Returns:
        Response: ログインフォームまたはダッシュボードへのリダイレクト
    """
    if request.method == 'POST':
        try:
            username = request.form.get('username', '').strip()
            password = request.form.get('password', '')
            remember = bool(request.form.get('remember'))
            
            if not username or not password:
                flash('ユーザー名とパスワードを入力してください', 'error')
                return render_template('login.html')
            
            # ユーザー認証
            from user_models import get_user_by_username, update_last_login
            user = get_user_by_username(username)
            
            if user and user.is_active and user.check_password(password):
                login_user(user, remember=remember)
                update_last_login(user.id)
                
                flash(f'ようこそ、{user.full_name or user.username}さん！', 'success')
                logger.info(f"ログイン成功: ユーザー={username}")
                
                # 次のページまたはダッシュボードにリダイレクト
                next_page = request.args.get('next')
                if next_page:
                    return redirect(next_page)
                else:
                    return redirect(url_for('dashboard'))
            else:
                flash('ユーザー名またはパスワードが正しくありません', 'error')
                logger.warning(f"ログイン失敗: ユーザー={username}")
                
        except Exception as e:
            logger.error(f"ログインエラー: {e}")
            flash('ログイン中にエラーが発生しました', 'error')
    
    return render_template('login.html')

@app.route('/logout')
@login_required
def logout():
    """
    ログアウト処理
    
    Returns:
        Response: ログインページへのリダイレクト
    """
    username = current_user.username if current_user.is_authenticated else 'Unknown'
    logout_user()
    flash('ログアウトしました', 'info')
    logger.info(f"ログアウト: ユーザー={username}")
    return redirect(url_for('login'))

@app.route('/dashboard')
@login_required
def dashboard():
    """
    ダッシュボード - ロールに応じてリダイレクト
    
    Returns:
        Response: 適切なダッシュボードへのリダイレクト
    """
    if current_user.is_manager():
        return redirect(url_for('manager_dashboard'))
    else:
        return redirect(url_for('staff_dashboard'))

@app.route('/staff')
@login_required
def staff_dashboard():
    """
    スタッフ用ダッシュボード
    
    Returns:
        str: レンダリングされたHTMLテンプレート
    """
    try:
        # 自分のシフトのみを取得
        user_shifts = get_shifts_by_user(current_user.id)
        
        return render_template('staff_dashboard.html', 
                             user=current_user, 
                             shifts=user_shifts)
    except Exception as e:
        logger.error(f"スタッフダッシュボードエラー: {e}")
        flash('ダッシュボードの読み込み中にエラーが発生しました', 'error')
        return render_template('staff_dashboard.html', 
                             user=current_user, 
                             shifts=[])

@app.route('/manager')
@login_required
def manager_dashboard():
    """
    管理者用ダッシュボード
    
    Returns:
        str: レンダリングされたHTMLテンプレート
    """
    if not current_user.is_manager():
        flash('管理者権限が必要です', 'error')
        return redirect(url_for('staff_dashboard'))
    
    try:
        # 全シフトと全ユーザーを取得
        all_shifts = get_all_shifts()
        from user_models import get_all_users
        all_users = get_all_users()
        
        return render_template('manager_dashboard.html',
                             user=current_user,
                             shifts=all_shifts,
                             users=all_users)
    except Exception as e:
        logger.error(f"管理者ダッシュボードエラー: {e}")
        flash('ダッシュボードの読み込み中にエラーが発生しました', 'error')
        return render_template('manager_dashboard.html',
                             user=current_user,
                             shifts=[],
                             users=[])

@app.route('/approve_shift/<int:shift_id>', methods=['POST'])
@login_required
def approve_shift(shift_id):
    """
    シフト承認処理（管理者のみ）
    """
    if not current_user.is_manager():
        flash('管理者権限が必要です', 'error')
        return redirect(url_for('staff_dashboard'))
    
    try:
        update_shift_status(shift_id, 'approved')
        flash('シフトを承認しました', 'success')
        logger.info(f"シフト承認: ID={shift_id}, 管理者={current_user.username}")
    except Exception as e:
        logger.error(f"シフト承認エラー: {e}")
        flash('承認処理中にエラーが発生しました', 'error')
    
    return redirect(url_for('manager_dashboard'))

@app.route('/reject_shift/<int:shift_id>', methods=['POST'])
@login_required
def reject_shift(shift_id):
    """
    シフト却下処理（管理者のみ）
    """
    if not current_user.is_manager():
        flash('管理者権限が必要です', 'error')
        return redirect(url_for('staff_dashboard'))
    
    try:
        update_shift_status(shift_id, 'rejected')
        flash('シフトを却下しました', 'info')
        logger.info(f"シフト却下: ID={shift_id}, 管理者={current_user.username}")
    except Exception as e:
        logger.error(f"シフト却下エラー: {e}")
        flash('却下処理中にエラーが発生しました', 'error')
    
    return redirect(url_for('manager_dashboard'))

@app.route('/profile', methods=['GET', 'POST'])
@login_required
def profile():
    """
    プロフィール表示・編集
    """
    if request.method == 'POST':
        try:
            full_name = request.form.get('full_name', '').strip()
            phone_number = request.form.get('phone_number', '').strip()
            email = request.form.get('email', '').strip()
            
            from user_models import update_user_profile
            success = update_user_profile(
                user_id=current_user.id,
                full_name=full_name if full_name else None,
                phone_number=phone_number if phone_number else None,
                email=email if email else None
            )
            
            if success:
                flash('プロフィールを更新しました', 'success')
                logger.info(f"プロフィール更新: ユーザー={current_user.username}")
                return redirect(url_for('profile'))
            else:
                flash('プロフィールの更新に失敗しました', 'error')
                
        except ValueError as e:
            flash(str(e), 'error')
        except Exception as e:
            logger.error(f"プロフィール更新エラー: {e}")
            flash('更新中にエラーが発生しました', 'error')
    
    return render_template('profile.html', user=current_user)

@app.route('/')
def index():
    """
    メインページ - 認証状態に応じてリダイレクト
    
    Returns:
        Response: 適切なページへのリダイレクト
    """
    if current_user.is_authenticated:
        return redirect(url_for('dashboard'))
    else:
        return redirect(url_for('login'))

@app.route('/add_shift', methods=['POST'])
@login_required
def add_shift_route():
    """
    シフト追加処理（認証済みユーザー用）
    
    Returns:
        Response: リダイレクトレスポンス
    """
    try:
        # フォームデータの取得
        shift_date = request.form.get('shift_date', '')
        time_slot = request.form.get('time_slot', '')
        notes = request.form.get('notes', '').strip()
        
        # 基本的なバリデーション
        if not shift_date or not time_slot:
            flash('日付と時間帯は必須です', 'error')
            return redirect(url_for('dashboard'))
        
        # 時間スロットの妥当性チェック
        valid_time_slots = ['早番 9-14', '中番 12-17', '遅番 17-22']
        if time_slot not in valid_time_slots:
            flash('有効な時間帯を選択してください', 'error')
            return redirect(url_for('dashboard'))
        
        # ユーザー用シフト追加機能を使用
        add_shift_for_user(current_user.id, shift_date, time_slot, notes if notes else None)
        
        flash('シフトが正常に登録されました', 'success')
        logger.info(f"シフト登録: ユーザー={current_user.username}, 日付={shift_date}, 時間={time_slot}")
        
    except Exception as e:
        logger.error(f"シフト追加エラー: {e}")
        flash('シフトの登録中にエラーが発生しました', 'error')
    
    return redirect(url_for('dashboard'))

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