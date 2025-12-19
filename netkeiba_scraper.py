import requests
from bs4 import BeautifulSoup
import re
from datetime import datetime
from typing import List, Dict, Optional

class NetkeibaScraper:
    def __init__(self):
        self.session = requests.Session()
        self.session.headers.update({
            'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
        })
    
    def get_race_entries(self, date: str, race_course: str, race_number: int) -> Optional[List[str]]:
        """
        netkeibaから出馬表を取得
        
        Args:
            date: 日付 (YYYYMMDD形式)
            race_course: 競馬場コード
            race_number: レース番号
            
        Returns:
            馬名のリスト
        """
        try:
            # netkeibaのURL構築
            url = f"https://race.netkeiba.com/race/shutuba.html"
            params = {
                'race_id': f"{date}{race_course}{race_number:02d}"
            }
            
            response = self.session.get(url, params=params)
            response.raise_for_status()
            
            soup = BeautifulSoup(response.content, 'html.parser')
            
            # 馬名を抽出
            horse_names = []
            horse_links = soup.find_all('a', href=re.compile(r'/horse/'))
            
            for link in horse_links:
                horse_name = link.get_text(strip=True)
                if horse_name and horse_name not in horse_names:
                    horse_names.append(horse_name)
            
            return horse_names[:18]  # 最大18頭
            
        except Exception as e:
            print(f"エラーが発生しました: {e}")
            return None
    
    def format_race_info(self, date: str, race_course_name: str, race_number: int, horses: List[str]) -> str:
        """
        出馬表を整形して返す
        """
        formatted_date = f"{date[:4]}年{date[4:6]}月{date[6:8]}日"
        
        result = f"📅 {formatted_date} {race_course_name} {race_number}R\n"
        result += "🐎 出走馬一覧\n"
        result += "=" * 30 + "\n"
        
        for i, horse in enumerate(horses, 1):
            result += f"{i:2d}. {horse}\n"
        
        return result

# 競馬場コードマッピング
RACE_COURSES = {
    '札幌': '01',
    '函館': '02', 
    '福島': '03',
    '新潟': '04',
    '東京': '05',
    '中山': '06',
    '中京': '07',
    '京都': '08',
    '阪神': '09',
    '小倉': '10'
}