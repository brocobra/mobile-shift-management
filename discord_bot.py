import discord
from discord.ext import commands
import os
from dotenv import load_dotenv
from netkeiba_scraper import NetkeibaScraper, RACE_COURSES
import re
import asyncio

# 環境変数を読み込み
load_dotenv()

class HorseRacingBot(commands.Cog):
    def __init__(self, bot):
        self.bot = bot
        self.scraper = NetkeibaScraper()
    
    @commands.command(name='出馬表', aliases=['shutuba', 'race'])
    async def get_race_entries(self, ctx, *, query: str = None):
        """
        出馬表を取得するコマンド
        使用例: !出馬表 2024年1月6日 東京 1R
        """
        if not query:
            embed = discord.Embed(
                title="🐎 出馬表取得コマンド",
                description="日付、競馬場、レース番号を指定してください",
                color=0x00ff00
            )
            embed.add_field(
                name="使用例",
                value="```\n!出馬表 2024年1月6日 東京 1R\n!出馬表 20240106 東京 1\n```",
                inline=False
            )
            embed.add_field(
                name="対応競馬場",
                value="札幌、函館、福島、新潟、東京、中山、中京、京都、阪神、小倉",
                inline=False
            )
            await ctx.send(embed=embed)
            return
        
        # 処理中メッセージを送信
        processing_msg = await ctx.send("🔄 出馬表を取得中...")
        
        try:
            # 入力を解析
            date, race_course, race_number = self._parse_input(query)
            
            if not all([date, race_course, race_number]):
                embed = discord.Embed(
                    title="❌ 入力エラー",
                    description="入力形式が正しくありません",
                    color=0xff0000
                )
                embed.add_field(
                    name="正しい形式",
                    value="```\n2024年1月6日 東京 1R\n20240106 東京 1\n```",
                    inline=False
                )
                await processing_msg.edit(content="", embed=embed)
                return
            
            # 競馬場コードを取得
            race_course_code = RACE_COURSES.get(race_course)
            if not race_course_code:
                available_courses = '、'.join(RACE_COURSES.keys())
                embed = discord.Embed(
                    title="❌ 競馬場エラー",
                    description=f"対応していない競馬場です",
                    color=0xff0000
                )
                embed.add_field(
                    name="対応競馬場",
                    value=available_courses,
                    inline=False
                )
                await processing_msg.edit(content="", embed=embed)
                return
            
            # 出馬表を取得
            horses = self.scraper.get_race_entries(date, race_course_code, race_number)
            
            if not horses:
                embed = discord.Embed(
                    title="❌ 取得エラー",
                    description="出馬表を取得できませんでした",
                    color=0xff0000
                )
                embed.add_field(
                    name="確認事項",
                    value="• 日付が正しいか\n• 競馬場名が正しいか\n• レース番号が正しいか\n• レースが開催されているか",
                    inline=False
                )
                await processing_msg.edit(content="", embed=embed)
                return
            
            # 結果を整形してEmbed作成
            formatted_date = f"{date[:4]}年{date[4:6]}月{date[6:8]}日"
            
            embed = discord.Embed(
                title=f"🐎 {formatted_date} {race_course} {race_number}R",
                description="出走馬一覧",
                color=0x0099ff
            )
            
            # 馬名を2列に分けて表示
            mid_point = len(horses) // 2
            left_horses = horses[:mid_point]
            right_horses = horses[mid_point:]
            
            left_text = "\n".join([f"{i+1:2d}. {horse}" for i, horse in enumerate(left_horses)])
            right_text = "\n".join([f"{i+mid_point+1:2d}. {horse}" for i, horse in enumerate(right_horses)])
            
            embed.add_field(name="前半", value=f"```\n{left_text}\n```", inline=True)
            if right_text:
                embed.add_field(name="後半", value=f"```\n{right_text}\n```", inline=True)
            
            embed.set_footer(text="データ提供: netkeiba.com")
            
            await processing_msg.edit(content="", embed=embed)
            
        except Exception as e:
            embed = discord.Embed(
                title="❌ システムエラー",
                description=f"エラーが発生しました: {str(e)}",
                color=0xff0000
            )
            await processing_msg.edit(content="", embed=embed)
    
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

# Botのセットアップ
intents = discord.Intents.default()
intents.message_content = True

bot = commands.Bot(command_prefix='!', intents=intents)

@bot.event
async def on_ready():
    print(f'🐎 {bot.user} がログインしました！')
    print(f'サーバー数: {len(bot.guilds)}')
    
    # ステータスを設定
    activity = discord.Game(name="競馬出馬表 | !出馬表 help")
    await bot.change_presence(activity=activity)

@bot.event
async def on_command_error(ctx, error):
    if isinstance(error, commands.CommandNotFound):
        return  # コマンドが見つからない場合は無視
    
    embed = discord.Embed(
        title="❌ エラー",
        description=f"コマンド実行中にエラーが発生しました: {str(error)}",
        color=0xff0000
    )
    await ctx.send(embed=embed)

# Cogを追加
async def main():
    await bot.add_cog(HorseRacingBot(bot))
    
    # Botを起動
    token = os.getenv('DISCORD_TOKEN')
    if not token:
        print("❌ DISCORD_TOKENが設定されていません。.envファイルを確認してください。")
        return
    
    await bot.start(token)

if __name__ == "__main__":
    asyncio.run(main())