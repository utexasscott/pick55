---
name: pick-games
description: Choose a Pick55 week's 14 lines (NFL 4 spreads + 3 totals, NCAA 4 spreads + 3 totals) from the newest VegasInsider scrape using the pool's selection rules, show the slate and its exact football_games INSERTs, and create them on the owner's go. Use when the owner says "pick the games", "select this week's games", "set up week N", "make the slate", "do the games from scrape", or links admin/weeks/week/bulk-games.php. Replaces ticking boxes on that page.
---

# Pick the week's games

**Shape: VERTICAL (skill).** The owner used to open `admin/weeks/week/bulk-games.php?week_id=N`, eyeball the scraped NFL and NCAA lines, and tick 14 of them. This skill makes the same choice the way the owner makes it and creates the same rows the page would have. The mechanical parts (team matching, time slots, eligibility, SQL) live in `scrape/slate.php`; the judgment ("which are the biggest games") is yours, guided by the rules below and calibrated against the hand-picked weeks in `football_games`.

## Rules the slate must satisfy

The pool's rules, from the owner (2026-09-25) and measured against seasons 17–18. Inputs each week: the newest scrape, the AP Top 25, and ESPN FPI for both leagues.

**Shape.** 14 rows per week: NFL 7 (4 spreads, 3 over-unders) and NCAA 7 (4 spreads, 3 over-unders). Every hand-entered week since 2025 has exactly this shape (one 2025 week went 3+4 on NCAA; treat 4+3 as the rule).

**Never before Saturday**, except Thanksgiving week, when the Thursday and Friday games are fair game. `slate.php` marks Thursday/Friday games ineligible and detects the Thanksgiving window itself.

**Thanksgiving week** (owner, 2026-11-25):
- The week usually starts on Thursday, with 2 or 3 NFL games and maybe one NCAA game on Thanksgiving Day. The 2012–2023 Thanksgiving weeks had 2–3 NFL and 0–2 NCAA games that Thursday, plus Friday games. 2024 and 2025 had no Thanksgiving week in the pool.
- Picks lock for the whole week at the first kickoff (`Week::canPick()` against `getFirstGameAt()`), so the earliest game chosen is everyone's deadline.
- In 2026 the slate was made on the Wednesday night, and the owner started the week at the Friday-night Texas game. Nothing earlier went in, so the three Thursday NFL games (the board's No. 1 and No. 3 among them), the Friday-afternoon NFL game, and Friday's 11:00 and 2:30 college games were all left out.

**NFL, always:**
- Every Monday night game is in (one line each; if there are two MNF games both are in).
- The Sunday night game is in (it is usually the biggest game anyway).
- At least one game in each slot: noon (12:00 CT), 3 pm (15:05/15:25), Sunday night, Monday night. A Sunday 8:30 am London game may be used (2025 used four of them) but does not cover the noon slot.

**NCAA, always:** spread across the day. Every 2025–26 week has at least one 11:00 am game, one mid-afternoon game (14:30–16:00) and one evening game (18:00–19:00). Late-night games (20:00+) appear rarely.

**Which games.** Spreads go on the **4 biggest games** of each league; over-unders on the **next best 3**, or on games that are only there to fill a slot. Size beats the line: a top-4 game keeps the spread at 8 or 10 points, and only a spread of about 13 or more sends it to the total (owner, 2026-10-14: "in general, biggest games of the week should be spreads, and that trumps the spread, unless the spread is 13+ or so"). The owner said it while moving 2026 week 6's #2 Notre Dame @ #8 BYU (-10.5) and #6 Alabama @ #14 Tennessee (-8.5, "a big rivalry game") from totals to spreads, and the 5th and 7th games from spreads to totals. Before that, Claude had read 2026 week 3 (Chargers @ Bills +7.5 and Texas A&M @ LSU +8.5 as totals) as "a wide spread reads better as a total"; read those as the owner sizing those games below the top 4, not as a line cutoff. The owner left week 6's NFL half alone, where the board's 3rd and 4th games (MNF Commanders @ 49ers +7.5, and Bills @ Raiders with the week's highest total) stayed totals. In 2026 week 8 the owner was shown two versions of the NFL half:
- No. 1 Bears @ Seahawks (MNF) as a spread and the board's last game, Eagles @ Commanders (SNF), as a total.
- The habit: MNF as a total and SNF as a spread.

They chose the habit. In the NFL the habits outrank size:
- Monday night gets the total.
- Sunday night gets the spread.
- The week's highest total gets an over-under.

All three held in every week from 3 to 9. In week 9 the week's highest total (Cowboys @ Colts, 51.5) was only 9th on the board and was left out; the owner kept the slate without commenting on that. Read the habit as deciding the bet type of a game already in, not whether a game gets in.

**Interesting lines** (owner, 2026-10-27 and 2026-11-02). A line can earn a game its bet type apart from the game's size:
- **A surprisingly close spread** makes a game interesting enough for a spread over a slightly bigger game. The owner's example: had #6 Utah @ Cincinnati (-6.5) been an even closer spread, they would have put the spread on it instead of #22 Arizona @ #13 Texas Tech (+3.5). A top-10 team favored by only a little on the road is the kind of game meant. In 2026 week 9, #5 UCLA favored by only 5.5 at unranked Minnesota was "very interesting" and would have been "a cool pick" for a spread in a week with fewer good games. That week had well over four spread-worthy games.
- **The biggest games are not always the best spreads.** A top-10 team favored by 10 at home over a ranked team outside the top 10 is "far less interesting" as a spread, even when both teams rank higher by FPI (owner, 2026-11-02). This qualifies "size beats the line" above. Both games week 6 kept as spreads at 8.5 and 10.5 had the road team favored, and one was a rivalry. In 2026 week 10 the owner accepted it at 7.5 without comment: the board's No. 1, #15 USC @ #6 Indiana (-7.5), went to the total, and #9 Tennessee favored by 2.5 at unranked Texas A&M took the spread.
- **A spread that disagrees with the poll** is worth noting. In week 9, #16 Tennessee was favored by almost a touchdown (-6.5) at home against #8 Kentucky. The owner found that interesting but is "not sure how to value" it and would not change a pick for it. Mention such a game in the reasoning; do not move it on that basis alone.
- **An unusual total** makes a great over-under. Wisconsin @ Iowa at 36.5 was "a great pick because that total is extremely low for a NCAA game" (college totals usually sit from the mid-40s to around 60), and UCLA @ Minnesota at 39.5 was interesting enough to make that game a virtual tie with a bigger one (2026 week 9). Whether an unusually high total counts the same way is not confirmed.

When choosing between games of similar size, look for these, and name them in the reasoning when they decide a pick. Spreading the NCAA seven across the day is a fair tiebreak. In week 9 the owner called Oregon @ Ohio State and UCLA @ Minnesota a virtual tie and kept Oregon @ Ohio State because it gave two 11 am and two midday games.

**NCAA "good game" test:** at least one team is AP-ranked **and** the spread is under 14. Ranked-vs-ranked games are the pool's bread and butter; ranked-vs-unranked with a spread of 10–13.5 is the fallback, and the owner passes on those when a better option exists.

**The double.** When there are not 7 good NCAA games, put **both** the spread and the over-under on the biggest game of the week (or on two of the top games) rather than reaching for a ranked-vs-unranked blowout. This is common: it happened in 5 of the first 5 weeks of 2025 and in all 3 weeks of 2026 so far, always on the No. 1 or No. 2 game of the slate. NFL doubles are rare (once in 2025, week 12) and only when the slate is thin.

**"Biggest" is measured by ESPN's FPI**, not by record (owner, 2026-09-25: "record is only a decent measuring stick late in the season"). A game is big when both teams' FPI ranks are low, and it gets bigger as the spread gets closer. The board's NFL score is exactly that (100 minus the two FPI ranks minus the spread, plus 6 for SNF/MNF), so read the NFL candidate list top-down and only override it for a reason you can name: a division rivalry, a first-place matchup, a quarterback storyline. A great team laying 10 to a bad one is not a big game, whatever the brand: 2026 week 3, Chiefs (FPI 4) @ Dolphins (FPI 32) at -10.5 scored 13th of 15 and the owner left it out, while Patriots (10) @ Jaguars (8) at +3.5 scored 3rd and got a spread. For NCAA the AP poll stays the eligibility test and the main ordering (that is how the owner talks about the games); FPI is a tiebreak between similar games.

## Procedure

Everything below is PowerShell with absolute paths (CLAUDE.md). Nothing writes to production until step 9, and only on the owner's go in a later turn (`LIVE_WRITE_GATE`).

1. **Find the target week.** The owner usually names it (the `week_id` in a `bulk-games.php` link). Otherwise it is the first week of the active season with no games:

   ```powershell
   "SELECT w.id, w.week_num, w.picks_due_date, (SELECT COUNT(*) FROM football_games g WHERE g.football_week_id=w.id) games FROM football_weeks w JOIN football_seasons s ON s.id=w.football_season_id WHERE s.is_active=1 ORDER BY w.week_num" | ssh pick55 "mysql pick"
   ```

   (The SQL goes in on stdin because Windows PowerShell 5.1 mangles `\"` inside an ssh argument; the `ssh pick55 "mysql pick -e \"...\""` form fails on `COUNT(*)`.)

   If the week already has rows, stop and say so; adding to a populated week is a different job (the owner may want a replacement, which means a `DELETE` under the gate first). `picks_due_date` is when the week **opens** for picks (`Week::getPicksAvailableAt()`), and `admin/weeks/week/bulk-games.php` stops creating games after it (`canCreateGames()`). If it is close, tell the owner the go should come before then.

2. **Scrape fresh, locally.** Lines move; do not pick from a stale file. This writes `scrape/raw/vegas-insider/<league>/<stamp>.json` on this machine:

   ```powershell
   C:\php\php7.4.33\php.exe C:\wamp\www\pick55\scrape\run.php --force
   ```

   Call PHP 7.4 by its full path in every step. Since 2026-11 the `php` on PATH is PHP 8.5, and its deprecation notices from `vendor/` print to stdout, which would put them inside the SQL file in step 8. `run.php` needs the local MySQL. When WampServer is not running, run `scrape\get-raw.php nfl`, then `scrape\get-raw.php ncaa`, then `scrape\parse-raw.php` instead. `slate.php board` and `slate.php sql` both work without the local database (`sql` since 2026-11-25; its header then says the week is "not in the local database", and the rows are unaffected).

3. **Dump production's teams** so ids and slugs match what the rows will reference (the local database can lag production's team edits):

   ```powershell
   "SELECT id, type, team, nickname, vegas_insider_url FROM football_teams WHERE vegas_insider_url IS NOT NULL AND vegas_insider_url<>'' ORDER BY type, id" | ssh pick55 "mysql pick" 2>$null | Out-File -Encoding utf8 C:\Users\utexa\AppData\Local\Temp\pick55-teams.tsv
   ```

   (`2>$null` drops the ssh banner; `slate.php` also skips any `**` lines that leak through, and strips the BOM `Out-File -Encoding utf8` writes. Before that fix, on 2026-09-29, the BOM renamed the `id` column and every team id in the SQL came out as 0.)

4. **Get the AP Top 25.** Fetch `https://www.ncaa.com/rankings/football/fbs/associated-press` (WebFetch works on it; apnews.com is blocked) and write a JSON object of VegasInsider slug → rank to `C:\Users\utexa\AppData\Local\Temp\pick55-rankings.json`, for example `{"texas": 1, "georgia": 2, ...}`. Slugs are the `away_team`/`home_team` values in the scrape JSON: lowercase, spaces to hyphens, punctuation dropped. Ones that are not obvious: Southern Cal → `usc`, Miami (FL) → `miami-fl`, Texas A&M → `texas-am`, Ole Miss → `ole-miss`, Mississippi State → `mississippi-state`, NC State → `nc-state`, Pitt → `pittsburgh`, Hawaii → `hawaii`. Confirm every slug you write appears in the scrape (grep the JSON) so a typo does not silently unrank a team. A ranked team missing from the scrape is usually on a bye or playing an FCS team with no line; ESPN's schedule page (`https://www.espn.com/college-football/schedule/_/week/N/year/YYYY/seasontype/2`) settles which. The `football_teams.ranking` column is a 2013-era leftover; ignore it. On 2026-09-29 ncaa.com came back empty to WebFetch twice; `https://www.espn.com/college-football/rankings` and `https://www.cbssports.com/college-football/rankings/ap/` both worked and agreed. Their "previous" column reads as movement, not last week's rank; only the rank matters here.

   **When the new AP poll is not out yet** (Monday 2026-11-16 at 11:00, the AP poll of Nov 15 was in no reachable source; ncaa.com and CBS still showed the Nov 8 poll):
   - ESPN's site rankings API (`/apis/site/v2/sports/football/college-football/rankings`) then returns only the Coaches poll. Its `availableRankings` shows the AP poll a week behind the Coaches poll.
   - Use the Coaches poll from that API (the entry with `type` `usa`). It is through the same Saturday's games.
   - Check whether last week's AP poll would change any pick's eligibility, and tell the owner which poll the ranks came from.
   - Once the committee's rankings are out, the ranks on ESPN's scoreboard API (`curatedRank`) are the CFP committee's, not AP. They are dated the Tuesday before, so do not read them as this week's poll.

5. **Get ESPN FPI for both leagues.** Fetch `https://www.espn.com/nfl/fpi` (all 32 teams) and `https://www.espn.com/college-football/fpi` (the top 40 is enough) and write `C:\Users\utexa\AppData\Local\Temp\pick55-fpi.json` as `{"NFL": {"49ers": 1, "bills": 2, ...}, "NCAA": {"ohio-state": 1, "texas": 2, ...}}`, FPI **rank** per VegasInsider slug. NFL slugs are the nickname in lowercase (`49ers`, `commanders`, `chiefs`); NCAA slugs as in step 4. Both pages fetched fine on 2026-09-25 (NFL updated daily, college weekly). WebFetch's summary of these tables can swap rows (2026-09-29: two runs disagreed on the Dolphins and Buccaneers at 30 and 32), so take exact ranks from ESPN's JSON API, which lists teams in FPI order with `team.nickname`:

   ```powershell
   curl.exe -s "https://site.web.api.espn.com/apis/fitt/v3/sports/football/nfl/powerindex?region=us&lang=en&season=2026&limit=40" -o C:\Users\utexa\AppData\Local\Temp\pick55-nfl-fpi.json
   ```

   The college one is the same URL with `college-football` for `nfl` and `limit=60`. Note anything else that makes a game big this week (a rivalry, a first-place matchup, a returning quarterback) if you know it; do not invent storylines. Do not use won-lost records; they say little before November.

6. **Print the board.**

   ```powershell
   C:\php\php7.4.33\php.exe C:\wamp\www\pick55\scrape\slate.php board --rankings=C:\Users\utexa\AppData\Local\Temp\pick55-rankings.json --fpi=C:\Users\utexa\AppData\Local\Temp\pick55-fpi.json --teams=C:\Users\utexa\AppData\Local\Temp\pick55-teams.tsv
   ```

   Per league it lists every scraped game with kickoff (Central), slot, key (`away@home` slugs), AP rank (`#4`) and FPI rank (`(F13)`) per team, spread (against the away team, negative = away favored), total, and why a game is ineligible (before Saturday, no team row, started, nobody ranked, spread ≥ 14). Then the eligible games sorted by the big-game score (NFL: FPI-rank sum and spread closeness, SNF/MNF bonus; NCAA: both AP-ranked beats one, then lower AP sum, closer spread, FPI as tiebreak) and the count of eligible games per slot. The score orders the list; it does not pick.

   A team shown as `[NO TEAM ROW]` in a game you want has no `football_teams` row for that slug. Create the team first (`admin/teams/create.php` by the owner, or an `INSERT` under the gate), re-dump the teams file, and rerun the board.

7. **Choose the slate.** Apply the rules above in this order: required games (all MNF, SNF), then spreads on the 4 biggest, then totals on the next 3, then check every slot is covered and swap a total to a slot-filling game if not, then confirm the NCAA seven are all "good games" and use the double if they are not. Write the picks as one key per line to `C:\Users\utexa\AppData\Local\Temp\pick55-slate.txt`, `LEAGUE:away@home:spread|over-under`, comments after `#` are fine.

8. **Generate and check the SQL.**

   ```powershell
   C:\php\php7.4.33\php.exe C:\wamp\www\pick55\scrape\slate.php sql --week=230 --teams=C:\Users\utexa\AppData\Local\Temp\pick55-teams.tsv --rankings=C:\Users\utexa\AppData\Local\Temp\pick55-rankings.json --fpi=C:\Users\utexa\AppData\Local\Temp\pick55-fpi.json --slate=C:\Users\utexa\AppData\Local\Temp\pick55-slate.txt | Out-File -Encoding utf8 C:\Users\utexa\AppData\Local\Temp\pick55-slate.sql
   ```

   Warnings on stderr (exit 3) name any rule the slate breaks: wrong 4+3 shape, an uncovered NFL or NCAA slot, a Monday game left out, a pre-Saturday game, an NCAA game with nobody ranked or a 14+ spread, or a double (that one is informational). Fix the slate and rerun until the only warning is a deliberate double. Then check every kickoff against ESPN's scoreboard API (URLs in the calibration record). VegasInsider's UTC kickoffs were an hour late for the games after the fall DST change (2026 week 8; [docs/odds-scraper.md](../../../docs/odds-scraper.md), "Parser rules"). Correct any wrong `time` in the SQL file by hand, and tell the owner which times were changed. Compare the lines with ESPN's too. If they disagree on the favorite, or by more than a point on a game getting a spread, dump every sportsbook column of the raw VegasInsider HTML. The Consensus column has matched DraftKings on every row, so one bad DraftKings number becomes the scrape's line (2026 week 10). Use the line most books agree on, correct it in the SQL by hand, and tell the owner. The SQL is one `INSERT` with the exact fields `bulk-games.php` writes (`title` "Away Name @ Home Name", options `Bengals (-3.5)` / `Steelers (+3.5)` for NFL, `Texas (-4.5)` / `Tennessee (+4.5)` for NCAA, `OVER (54.5)` / `UNDER (54.5)` for totals, `correct_option` '0') plus a verification `SELECT`.

9. **Present, then wait.** Show the owner a table of the 14 lines (league, kickoff, matchup with ranks, line, spread or total) with one line of reasoning per pick, the rule checks that passed, anything you were unsure about (a coin flip between two games, a line that moved a lot since Monday), and the full SQL in a code block. State the expected row count (14). Then stop; the go comes in a later turn.

10. **On go, create and verify:**

    ```powershell
    Get-Content C:\Users\utexa\AppData\Local\Temp\pick55-slate.sql -Raw | ssh pick55 "mysql pick"
    ```

    Then run the verification `SELECT` from the SQL file over `ssh pick55` and confirm 14 rows with the right kickoffs and options, and tell the owner the week's `bulk-games.php` page now shows them as `in week`. If the scrape changed between step 8 and the go, rerun step 8 first and show the diff.

## Reporting the slate

Keep it to one table per league, in kickoff order, with an asterisk on the game carrying both lines. Say which games were the near misses and why they lost (for instance "Oklahoma @ Georgia is ranked-vs-unranked at +13.5, so the seventh NCAA line went to the Texas @ Tennessee total instead"). If a required game has no line in the Consensus column (`no line` on the board), say so; the owner enters that one by hand on `admin/games/create.php`.

## Calibration record

- 2026 week 3 (`football_weeks.id` 230, owner's hand pick, 2026-09-22): NCAA spreads Texas @ Tennessee, Ole Miss @ Florida, Iowa @ Michigan, Oregon @ USC; totals Texas @ Tennessee, Texas A&M @ LSU, Missouri @ Mississippi State. NFL spreads Bengals @ Steelers, Patriots @ Jaguars, Vikings @ Buccaneers, Rams @ Broncos (SNF); totals Chargers @ Bills, Ravens @ Cowboys, Eagles @ Bears (MNF).
- Claude's dry run against the same week (2026-09-25, this skill's first use, with the owner's picks already visible): NCAA identical, all 7 lines. NFL, first pass using won-lost records: 6 of 7 games, with Chiefs @ Dolphins in as a total instead of Patriots @ Jaguars. The owner rejected that ("the Dolphins are the worst team in the league; JAX and the Patriots are both top ten") and named ESPN FPI as the measure. Second pass with FPI: the board's top 5 plus Vikings @ Buccaneers and Bengals @ Steelers were the owner's 7 games exactly (Bengals @ Steelers chosen over the equal-scoring Texans @ Colts as a division game). Only difference left: Claude put the spread on Ravens @ Cowboys (the biggest game by FPI, -3.5) and the total on Bengals @ Steelers; the owner did the reverse, taking the week's highest total (53.5) on Ravens @ Cowboys.
- 2026 week 4 (`football_weeks.id` 229, 2026-09-29, first live use): the owner took Claude's slate unchanged ("looks good"). NCAA spreads Alabama @ Mississippi State, Florida @ Missouri, Kentucky @ South Carolina, BYU @ TCU; totals Alabama @ Mississippi State (the double: only 6 games passed the good-game test, so Texas Tech @ Colorado -13.5 and UCF @ Houston +12.5 were passed over), Auburn @ Tennessee (+7.5), Washington @ USC (+9.5). Ohio State @ Iowa (#5 @ #14) was out at -14.5. NFL was the board's top 5 plus SNF and MNF: spreads Broncos @ 49ers, Cowboys @ Texans, Rams @ Eagles, Lions @ Panthers (SNF); totals Jaguars @ Bengals (the No. 2 game with the week's highest total, 51.5, as in week 3), Chargers @ Seahawks (+7.5), Falcons @ Saints (MNF). Tiebreaks used and accepted: SNF takes the spread (it had in 11 of the previous 15 weeks); the seventh NFL game stayed Chargers @ Seahawks over two division games, Patriots @ Bills (one point behind, but it would have made four noon games) and Chiefs @ Raiders (both 3-0, but Raiders FPI 22), keeping the 3 noon + 2 3 pm split of every 2026 week. Between the 10:16 scrape and the go at 10:44 the Washington @ USC total moved from 57.5 to 58.5; the approved 57.5 went in.
- 2026 week 5 (`football_weeks.id` 228, 2026-10-06): the owner took Claude's slate unchanged ("go"), the first 2026 week with no double, because the board's top 7 NCAA games all passed the good-game test. NCAA spreads Georgia @ Alabama (+1.5), USC @ Penn State (+1.5), Texas A&M @ Missouri (+3.5), Indiana @ Nebraska (-7.5, the closest spread left among the top 7); totals Texas @ Oklahoma (-8.5), LSU @ Kentucky (-8.5), UCLA @ Oregon (#21 @ #13 at +11.5). Passed over: Houston @ Kansas State (#22, +2.5, 9th on the board), which would have given a fourth tight spread at LSU @ Kentucky's expense. NFL was the board's top 7: spreads 49ers @ Seahawks, Bears @ Packers, Broncos @ Chargers, Ravens @ Falcons (SNF); totals Bills @ Rams (MNF, the No. 1 game with the week's highest total, 54.5, as in weeks 3 and 4), Eagles @ Jaguars (London 8:30 am, +7.5), Raiders @ Patriots. That made 1 London + 2 noon + 2 3 pm, the first 2026 week without three noon games. The slate was offered at 14:30 on the day the week opened for picks at 12:00, with no bets yet; the INSERT works after `picks_due_date` even though `bulk-games.php` does not. ESPN's scoreboard API (`https://site.api.espn.com/apis/site/v2/sports/football/college-football/scoreboard?dates=YYYYMMDD&groups=80&limit=200`, `competitions[0].odds[0]`) confirmed all seven NCAA lines and kickoffs, including a Texas @ Oklahoma total of 39.5 that looked like a parse error and was not.
- 2026 week 6 (`football_weeks.id` 227, offered 2026-10-13, go 2026-10-14): the owner said "go" and the 14 rows went in, then corrected the NCAA bet types before the week opened (they moved `picks_due_date` to 13:00 to do it; one player had saved confidence numbers but no sides, so no pick changed meaning). The second week running with no double. NCAA was the board's top 7 throughout. Claude had spreads on Ohio State @ Indiana (#4 @ #5, -3.5), Missouri @ Ole Miss (+6.5), Oklahoma State @ Houston (+4.5), Wisconsin @ UCLA (@ #12, +2.5) and totals on Notre Dame @ BYU (-10.5), Alabama @ Tennessee (-8.5), Florida @ Texas. The owner's slate is the board's top 4 as spreads (Ohio State @ Indiana, Notre Dame @ BYU, Alabama @ Tennessee, Missouri @ Ole Miss) and 5–7 as totals (Oklahoma State @ Houston, Florida @ Texas, Wisconsin @ UCLA), which is where the "size beats the line" rule above comes from. Florida @ Texas (@ #7, +10.5, from the 10–13.5 fallback tier) was taken over Kentucky @ Oklahoma (#15 at +7.5) because that would have made four 6:30 games and one 11:00; the owner kept it. Mississippi State @ LSU (#16 @ #22) was out at +14.5. NFL was the board's top 6 plus Panthers @ Eagles, tied 7th with Jets @ Patriots: spreads Texans @ Jaguars (London, No. 1), Bears @ Falcons, Panthers @ Eagles (+1.5), Cowboys @ Packers (SNF); totals Bills @ Raiders (No. 4 but the week's highest total, 53.5, the fourth straight week the highest total got the over-under), Chargers @ Chiefs (+8.5), Commanders @ 49ers (MNF, +7.5). Taking Jets @ Patriots instead (division game, Patriots FPI 7) would have pushed Bills @ Raiders to the spread. That made 1 London + 2 noon + 2 3 pm, as in week 5. Iowa, USC and Boise State were on byes. For NFL, ESPN's scoreboard API returned no events for `dates=YYYYMMDD-YYYYMMDD`; `https://site.api.espn.com/apis/site/v2/sports/football/nfl/scoreboard?seasontype=2&week=N&dates=YYYY` worked and confirmed all seven lines. With the local MySQL down (WampServer not running), `scrape/run.php` and `slate.php sql` both die on the connection; `get-raw.php nfl|ncaa`, then `parse-raw.php`, then `slate.php board` work without it, and the correction's four UPDATEs were written by hand in the INSERT's option format.
- 2026 week 7 (`football_weeks.id` 226, 2026-10-22): the owner hand-picked the NCAA half on `bulk-games.php` and ticked 8 (4 spreads, 4 totals), then asked the skill to drop one and do the NFL half; both writes went in the same turn on "run it ... and insert them". Dropped: the Texas A&M @ Alabama total (unranked @ #13, spread 14.5), the only one of the eight failing the good-game test; Iowa @ Minnesota (#15 @ FPI 72) was the alternative by size. The owner's NCAA seven: spreads Indiana @ Michigan (#6, -7.5), Tennessee @ South Carolina (#11, +2.5), Ole Miss @ Texas (#7 @ #19, +3.5), Houston @ Utah (#14 @ #10, +6.5, a 21:15 kickoff, the first late game of 2026); totals LSU @ Auburn (#18, -7.5), Iowa @ Minnesota, USC @ Wisconsin (#16, -3.5). The board had put #2 BYU @ UCF (-6.5) 3rd and Texas Tech @ Cincinnati (#8, -10.5) 6th; the owner took neither, so a top-5 team at a Group of Five or unranked Big 12 road game does not read as big to them. NFL was the board's top 7: spreads Chiefs @ Seahawks (SNF, No. 1, +2.5), Bengals @ Ravens (-1.5), 49ers @ Falcons (-3.5), Rams @ Raiders (No. 5, -4.5); totals Packers @ Lions (No. 4 but the week's highest total, 53.5, the fifth straight week the highest total got the over-under), Colts @ Vikings (+6.5), Cowboys @ Eagles (MNF, -4.5; MNF has been a total in every 2026 week). 3 noon + 2 3 pm again. The week had opened for picks at 12:00 with no bets saved, so the DELETE and INSERT were clean. The scrape's NFL file was taken by `run.php` under the local database's idea of the next week (#225), which only affects the SQL's header comment. The college FPI API's team objects have no `location` field, so a slug map built from it came out empty; `displayName` minus the nickname is the way to build it.
- 2026 week 8 (`football_weeks.id` 225, offered and approved 2026-10-27, the day of the move to the new droplet): the owner took Claude's slate unchanged ("the games you chose are good"). The week had opened for picks at 12:00, and the 14 rows (ids 2470–2483) went in that afternoon with no bets saved.
  - **A second session** (pick55-13) ran the skill at the same time against the same `AppData\Local\Temp` files. It reached the same 14 games and lines, differing only on the SNF and MNF bet types (above). Each session should keep its working files in its own scratchpad, and only the session the owner names inserts, after checking the week still has 0 games.
  - **NCAA:** spreads on Florida @ Georgia (#17 @ #3, +11.5), Ohio State @ USC (#2, -6.5), Arizona @ Texas Tech (#22 @ #13, +3.5) and Northwestern @ Oregon (#20 @ FPI 11, +3.5). Totals on Wisconsin @ Iowa (36.5, praised as unusually low), Oklahoma State @ Iowa State (#24, -8.5) and Utah @ Cincinnati (#6, -6.5; the owner said a closer spread would have taken the spread from Arizona @ Texas Tech).
    - No double: exactly 7 games passed without using the 10–13.5 fallback tier.
    - Utah @ Cincinnati was kept even though in week 7 the owner passed on similar road games for top-10 teams, because every alternative was in the fallback tier.
    - Alabama, LSU, Tennessee, Kentucky and Houston were on byes.
    - Out on the 14-point limit: Miami @ North Carolina (-14.5) and Arizona State @ BYU (+16.5).
  - **NFL:** the board's top 5 plus SNF and MNF, 3 noon + 2 3 pm. Spreads on Chiefs @ Broncos, Vikings @ Lions, Chargers @ Rams and Eagles @ Commanders (SNF, last on the board). Totals on Ravens @ Bills (No. 2, the week's highest total at 54.5), Colts @ Jaguars (+9.5) and Bears @ Seahawks (MNF, No. 1). Near miss: Falcons @ Buccaneers, a division game at +2.5, 3 points behind Colts @ Jaguars.
  - **Kickoffs:** VegasInsider's UTC kickoffs for the NFL's Sunday and Monday games were an hour late across the DST change (Nov 1). The seven times were set by hand to ESPN's before the insert.
  - **AP poll:** ESPN's rankings API (`https://site.api.espn.com/apis/site/v2/sports/football/college-football/rankings`, the `AP Top 25` entry) gave the poll as JSON. Its team objects have `location`, which slugifies directly (Miami → `miami-fl`).
- 2026 week 9 (`football_weeks.id` 224, offered and approved 2026-11-02, the day before the week opened): the owner took Claude's slate unchanged ("I'm ok with just taking your selection"). The 14 rows (ids 2484–2497) went in with no bets saved. Their comments on the slate are under "Interesting lines" above.
  - **NCAA:** the strongest board of 2026, with six ranked-vs-ranked games.
    - Spreads on the top 4: Miami @ Notre Dame (#1 @ #4, +5.5), BYU @ Utah (#7 @ #3, +5.5), Georgia @ Ole Miss (#2 @ #12, -3.5) and Alabama @ LSU (#9 @ #15, +5.5).
    - Totals on Kentucky @ Tennessee (#8 @ #16, 50.5), Texas @ Missouri (#10 @ #19, 43.5) and Oregon @ Ohio State (FPI 12 @ #11, 46.5).
    - Near miss: UCLA @ Minnesota (#5, -5.5, total 39.5). The board had it a hair ahead (30.9 vs 30.1); see "Interesting lines".
    - No double. Indiana and USC were on byes.
  - **NFL:** the board's top 7. The international game was Bengals @ Falcons in Madrid at 8:30.
    - Spreads on Packers @ Patriots (No. 3), Broncos @ Panthers, Rams @ Commanders and Buccaneers @ Bears (SNF).
    - Totals on Bengals @ Falcons (the highest total of the seven, 49.5), Raiders @ 49ers (+10.5, tied 5th with Rams @ Commanders, whose closer line got the spread) and Bills @ Vikings (MNF, No. 1).
    - Slots: 1 international + 2 noon + 2 3 pm. Near misses: Texans @ Chargers (8th) and Cowboys @ Colts (9th, the week's highest total).
    - The Steelers and Titans were on byes.
  - **Kickoffs:** the Monday scrape matched ESPN to the minute for every game, so a scrape taken after the DST change is right.
  - **Lines:** ESPN's own NFL odds disagreed with the scrape on most games (Raiders @ 49ers total 51.5 vs 48.5; the Thursday Jaguars @ Ravens game was Jaguars -8.5 vs Ravens -3.5). The college odds agreed exactly. Dumping every sportsbook column of the raw VegasInsider HTML showed Consensus in line with DraftKings, FanDuel and Bet365, so ESPN was the outlier. When ESPN and the scrape disagree, check the books before doubting the scrape.
- 2026 week 10 (`football_weeks.id` 223, offered 2026-11-09, go 2026-11-10 at 00:43, before the week opened at 12:00): the owner took Claude's slate unchanged ("Looks good. Run it"). The 14 rows (ids 2498–2511) went in with the week still at 0 games.
  - **NCAA:** spreads on Wake Forest @ SMU (#11 @ #25, -1.5), Tennessee @ Texas A&M (#9 @ FPI 24, -2.5), Texas @ LSU (#8 @ #24, +3.5) and Utah @ Arizona (#2 @ #22, -2.5). Totals on USC @ Indiana (#15 @ #6, 49.5), Ole Miss @ Oklahoma (#19 @ FPI 22, 48.5) and Texas Tech @ Oklahoma State (#10 @ FPI 20, 72.5).
    - The board's top 4 were the four ranked-vs-ranked games. USC @ Indiana, No. 1, went to the total under "the biggest games are not always the best spreads", and Tennessee @ Texas A&M (5th) took the spread as a top-10 team favored by little on the road.
    - Texas Tech @ Oklahoma State had unranked Oklahoma State favored by 3.5 over #10, a line that disagrees with the poll, and the board's highest total. It was taken 6th on the board, not for either reason.
    - The third total was close. Ole Miss @ Oklahoma beat Florida @ Kentucky (#13, +3.5) on FPI. It also beat Michigan @ Oregon (#18, +11.5, fallback tier, with an unusually low total of 38.5).
    - No double: all seven passed without the fallback tier. The second 11 am game would have had to come from that tier (Duke @ Miami +13.5, Northwestern @ Ohio State +12.5), so there was one 11 am game, three midday, two 6:30 and one late.
    - #4 UCLA and #14 Houston played Friday. Out on the 14-point limit: Missouri @ #1 Georgia (+15.5), #7 Alabama @ Vanderbilt (-15.5), Purdue @ #16 Iowa, UNLV @ #23 New Mexico.
  - **NFL:** the board's top 5 plus SNF and MNF. The international game was Patriots @ Lions in Munich at 8:30.
    - Spreads on Patriots @ Lions (No. 3), Vikings @ Packers, Chiefs @ Falcons and Steelers @ Bengals (SNF, No. 1).
    - Totals on 49ers @ Cowboys (No. 2, the week's highest total at 53.5), Seahawks @ Raiders and Chargers @ Ravens (MNF, 37.5).
    - Seahawks @ Raiders was tied 6th with Bills @ Jets (a division game) and kept the 1 international + 2 noon + 2 3 pm split of weeks 5, 6 and 9.
    - The Bears, Buccaneers, Broncos and Eagles were on byes.
  - **Kickoffs and lines:** all 14 kickoffs matched ESPN to the minute, and all seven college lines matched exactly.
    - On Patriots @ Lions the Consensus spread was Patriots -1.5. Every other source favored the Lions: the opening line, Bet365, BetMGM, FanDuel and Caesars by 1 to 1.5, and ESPN by 2.5.
    - Consensus matched the DraftKings column on every NFL row, so this time the scrape was the outlier. The SQL was corrected by hand to Lions -1.5 (`value` 1.5) before the slate was offered.
    - The Chargers @ Ravens total had moved from 48.5 at the open to 37.5–39.5; Caesars' 47.5 looked stale.
- 2026 week 11 (`football_weeks.id` 222, offered 2026-11-16 at 12:00, go at 12:14, the day before the week opened): the owner took Claude's slate unchanged ("go"). The 14 rows (ids 2512–2525) went in with the week still at 0 games.
  - **Ranks:** the Nov 15 AP poll was not published in any reachable source, so the ranks came from the Coaches poll through Nov 14 (see step 4). Last week's AP poll would have let the same seven games in.
  - **NCAA:** a thin board, with one ranked-vs-ranked game.
    - Spreads on LSU @ Tennessee (#23 @ #9, LSU -1.5, No. 1), UCLA @ Michigan (#4, -3.5, a top-5 team favored by little on the road), Indiana @ Washington (#5, -7.5) and Ohio State @ Nebraska (#17 but FPI 5 @ FPI 18, -3.5).
    - Totals on Utah @ TCU (#2, -7.5, a 20:00 kickoff), BYU @ Kansas (#12) and Kentucky @ Missouri (#18, Missouri -5.5, a line that disagrees with the poll).
    - The board had Utah @ TCU 3rd and Ohio State @ Nebraska 6th. Claude swapped their bet types because a top-5 team at an unranked Big 12 team read small in weeks 7 and 8 and Ohio State @ Nebraska was the week's second-biggest game by FPI. The owner accepted it without comment.
    - The board's top 7 had no evening game, so Kentucky @ Missouri (6:30) came in. Of the two 2:30 games it could replace, Texas Tech @ Baylor (#11, -3.5, 5th) lost to BYU @ Kansas (#12, -5.5, 7th) as a virtual tie, because BYU @ Kansas gave two 11 am games: 2 at 11 am, 3 at 2:30, 1 at 6:30, 1 late.
    - UCLA @ Michigan's 38.5 total was also unusually low. It was offered as a double in place of BYU @ Kansas, and the owner did not take it.
    - No double: 11 games passed without the fallback tier. Alabama (Chattanooga) and Ole Miss (Wofford) had no line.
  - **NFL:** the board's top 5 plus SNF and MNF. 3 noon + 2 3 pm, with no international game.
    - Spreads on Buccaneers @ Lions (No. 3), Saints @ Bears (No. 5, -9.5, kept over the closer Jets @ Chargers by size), Jaguars @ Giants (No. 4) and Vikings @ 49ers (SNF, No. 1).
    - Totals on Steelers @ Eagles (tied 7th with Ravens @ Panthers; 38.5, the lowest total on the board), Jets @ Chargers (No. 6) and Bengals @ Commanders (MNF, No. 2, whose 51.5 was also the week's highest total, so both habits fell on one game).
    - Six teams were on byes: Rams, Seahawks, Packers, Browns, Falcons, Patriots.
  - **Kickoffs and lines:** all 14 kickoffs matched ESPN to the minute, and the college lines matched within half a point.
    - ESPN's NFL lines (labeled DraftKings) disagreed with the scrape again, most on Buccaneers @ Lions (Lions -6 against -3.5). Every book column on VegasInsider had the scrape's numbers, so ESPN was the outlier, as in week 9.
    - Integer Consensus lines (Jaguars -6) come out of the parser as the next half point away from zero (-6.5).
- 2026 week 12 (`football_weeks.id` 221, Thanksgiving week, offered and approved 2026-11-25 at about 23:00 CT, a day and a half after the week opened): the owner took Claude's slate unchanged ("looks good, run it"). The 14 rows (ids 2526–2539) went in with the week still at 0 games and 0 bets.
  - **Start:** the owner was late, so the week started at the Friday-night Texas game (Fri 18:30), which is also everyone's pick deadline. Left out by that: the three Thursday NFL games (Chiefs @ Bills and Bears @ Lions were the board's No. 1 and No. 3), Broncos @ Steelers (Fri 14:00), Nebraska @ #13 Iowa (Fri 11:00, +4.5, would have been 4th on the NCAA board) and #20 Florida @ Florida State (Fri 14:30).
  - **Ranks:** the AP poll of Nov 22 was in ESPN's rankings API on the Wednesday.
  - **NCAA:** spreads on Texas @ Texas A&M (#5, -10.5, the owner's opener, a top-5 road favorite at a rival), USC @ UCLA (#15 @ #10, -6.5, No. 1), Oklahoma @ Missouri (#19 @ #24, +2.5, No. 2) and Louisville @ Kentucky (#18, -3.5). Totals on Michigan @ Ohio State (@ #25, +10.5, fallback tier, total 37.5), Arizona State @ Arizona (#16, +8.5) and Baylor @ Houston (#17, +4.5).
    - Michigan @ Ohio State was the 7th game, chosen over a double on USC @ UCLA for its low total and a second 11 am game. The owner took it without comment.
    - There was no Saturday 6:30 game: the only one was #7 Tennessee @ Vanderbilt at -13.5. Friday 6:30 plus two Saturday games at 20:00/20:30 were accepted.
    - Rivalry week put most top teams in 14+ spreads: Georgia, Notre Dame, Miami, Alabama, Indiana, BYU, Wake Forest, Oregon, Utah, Texas Tech (Thursday) and Boise State.
  - **NFL:** Sunday and Monday only, so 11 games were eligible. Spreads on Seahawks @ 49ers (No. 1 eligible), Ravens @ Texans, Falcons @ Vikings and Raiders @ Browns (SNF). Totals on Saints @ Bengals (No. 2, the highest eligible total at 49.5), Patriots @ Chargers (35.5, the lowest total on the board) and Panthers @ Buccaneers (MNF).
    - Patriots @ Chargers (8th) replaced Giants @ Colts (5th, 3 points ahead) to keep 3 noon + 2 3 pm.
    - The Packers and Rams played the Wednesday night and were not in the scrape.
  - **Kickoffs and lines:** all 14 kickoffs matched ESPN to the minute, and every line matched except two integer lines pushed to the half point (Vikings -7 → -7.5, Louisville -3 → -3.5). ESPN's NFL week 13 query returned the following week's games; Thanksgiving week was `week=12`.
  - **Tooling:** the local MySQL was down and `php` on PATH had become PHP 8.5. The run used `get-raw.php` and `parse-raw.php` under PHP 7.4, and `slate.php sql` was changed to work without the local database.
