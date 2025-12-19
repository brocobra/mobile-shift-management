from netkeiba_scraper import NetkeibaScraper, RACE_COURSES
from datetime import datetime
import re

class HorseRacingBot:
    def __init__(self):
        self.scraper = NetkeibaScraper()
    
    def process_request(self, user_input: str) -> str:
        """
        ユーザー入力を処理して出馬表を取得
        
        例: "2024年1月6日 東京 1R" または "20240106 東京 1"
        """
        try:
            # 日付、競馬場、レース番号を抽出
            date, race_course, race_number = self._parse_input(user_input)
            
            if not all([date, race_course, race_number]):
                return "❌ 入力形式が正しくありません。\n例: '2024年1月6日 東京 1R' または '20240106 東京 1'"
            
            # 競馬場コードを取得
            race_course_code = RACE_COURSES.get(race_course)
            if not race_course_code:
                available_courses = ', '.join(RACE_COURSES.keys())
                return f"❌ 対応していない競馬場です。\n対応競馬場: {available_courses}"
            
            # 出馬表を取得
            horses = self.scraper.get_race_entries(date, race_course_code, race_number)
            
            if not horses:
                return "❌ 出馬表を取得できませんでした。日付、競馬場、レース番号を確認してください。"
            
            # 結果を整形
            return self.scraper.format_race_info(date, race_course, race_number, horses)
            
        except Exception as e:
            return f"❌ エラーが発生しました: {str(e)}"
    
    def _parse_input(self, user_input: str) -> tuple:
        """
        ユーザー入力から日付、競馬場、レース番号を抽出
        """
        # パターン1: "2024年1月6日 東京 1R"
        pattern1 = r'(\d{4})年(\d{1,2})月(\d{1,2})日\s*([^\s]+)\s*(\d{1,2})[Rr]?'
        match1 = re.search(pattern1, user_input)
        
        if match1:
            year, month, day, course, race_num = match1.groups()
            date = f"{year}{month.zfill(2)}{day.zfill(2)}"
            return date, course, int(race_num)
        
        # パターン2: "20240106 東京 1"
        pattern2 = r'(\d{8})\s*([^\s]+)\s*(\d{1,2})[Rr]?'
        match2 = re.search(pattern2, user_input)
        
        if match2:
            date, course, race_num = match2.groups()
            return date, course, int(race_num)
        
        return None, None, None

def main():
    """
    コマンドライン版のボット
    """
    bot = HorseRacingBot()
    
    print("🐎 競馬出馬表取得ボット")
    print("=" * 30)
    print("使用例:")
    print("  2024年1月6日 東京 1R")
    print("  20240106 東京 1")
    print("  終了するには 'quit' を入力")
    print("=" * 30)
    
    while True:
        try:
            user_input = input("\n📝 日付、競馬場、レース番号を入力: ").strip()
            
            if user_input.lower() in ['quit', 'exit', '終了']:
                print("👋 ボットを終了します")
                break
            
            if not user_input:
                continue
            
            result = bot.process_request(user_input)
            print(f"\n{result}")
            
        except KeyboardInterrupt:
            print("\n👋 ボットを終了します")
            break
        except Exception as e:
            print(f"❌ エラー: {e}")

if __name__ == "__main__":
    main()