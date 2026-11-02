# Times in the player's own zone

**Shape: VERTICAL (one process).** How the site shows every time in the visitor's own time zone while the app keeps running in Central.

## The rule

Owner's request (2026-11-02): "Let's make it use the user's local time." Before that, every time on the site was Central, the app's zone (`date_default_timezone_set('America/Chicago')` in `inc/_inc.php`), with no label.

Now a time a player reads is written in their browser's zone. Everything else stays Central: `football_games.date`/`time` and `picks_due_date` are stored as Central wall-clock, every `strtotime()` of them and every deadline comparison runs in Central, the scrapers and crons run in Central, and the **admin pages show and take Central** (their date and time inputs are Central, so their displays match them).

## Pieces

| Piece | Where | Does |
|---|---|---|
| The cookie | `tz` = an IANA zone name, URL-encoded (`America%2FNew_York`), path `/`, one year (`LocalTime::LIFETIME`), not HttpOnly | Holds the browser's zone. Written only by the head script, on every full page load, so it slides. A value PHP does not know as a zone (`DateTimeZone::listIdentifiers(ALL_WITH_BC)`) is ignored. |
| `Pick55\LocalTime` | `inc/Pick55/LocalTime.php` | `zone()` (the cookie's zone, else the app's), `name()`, `date($format, $ts)` (`date()` in the viewer's zone, for a Unix timestamp), `abbr()` ("CST", "EDT"; "UTC+03" where the zone has none), `isValid($name)`, `script()`. |
| The head script | `LocalTime::script()`, printed in `<head>` by `Page::render()` and `Shell::renderDocument()` | Reads `Intl.DateTimeFormat().resolvedOptions().timeZone`, writes the cookie, and reloads the page once when the cookie was missing or different **and** the page was drawn in another zone. No reload after a POST (it would resubmit) or when the page carried a flash alert (the reload would lose it); the next page is right instead. A Central visitor never reloads. The reload cannot loop: the second load finds the cookie already equal to the browser's zone. |
| `Fmt` (r/) | `inc/Pick55/R/Fmt.php` | `time()`, `ago()`'s date fallback, `kickoff()` (its Today/Tomorrow/Yesterday are the viewer's calendar days) and `dateLong()` write through `LocalTime::date()`. `iso()` stays Central with its offset; `app.js` reads it as an instant. |
| Classic snippets | `DateDisplay`, `TimeDisplay`, `DateTimeDisplay` (`inc/Pick55/Snippets/`) | Central by default, which is what admin pages use. `'local' => true`, or `DateTimeDisplay::local($datetime)`, writes the viewer's zone; the classic player pages (`season/index.php`, `season/week/pick.php`, `season/week/results.php`) use it. A bare time cannot be converted, so `TimeDisplay` needs a full datetime when local. |
| Footers | `Page::renderFooter()`, `Shell::renderDocument()` | "Times in EST", titled with the zone name, so a player can see which zone the page used. Admin pages say the Central abbreviation. |

Also converted: the rules pages' week-1 deadline (`rules.php`, `r/rules.php`), the Today greeting's hour and date (`r/index.php`), the day headings on `r/season/week/results.php` (games are grouped by the viewer's calendar day, which a late Central kickoff can cross), and the expected-winnings chart labels (below). The `r/` JavaScript (`P55.relTime()`'s date fallback, the picks page's "saved at") already used the browser's own clock.

## Caches

Nothing written in the viewer's zone may go into a shared cache. `WeekResults::timeline()` caches each slot's kickoff timestamp (`kickoffs`) and writes the labels after reading the cache; its key segment became `-timeline2-` so entries holding Central labels are never read again (they stay on disk as orphans until their fingerprint changes; for a finished week, never). `WeekResults::get()`, `SeasonStandings` and `AllTimeStats` cache no formatted times.

## Consequences worth knowing

- The zone is per browser, not per player, and follows the device: a laptop on a trip shows the trip's zone after one reload.
- With cookies blocked, or JavaScript off, times stay Central, and the footer says so.
- The first page a non-Central browser loads after this shipped is requested twice (the reload), so the traffic page counts one extra hit per such browser ([site-traffic.md](site-traffic.md)).
- Emails carry no times (verify and reset only), so nothing there changed.

## Verified 2026-11-02 (local Apache)

- CLI, fixed now Mon 2026-11-02 10:00 Central: a Mon 7:15 PM Central kickoff is "Today 7:15 PM" with no cookie, "Today 5:15 PM" for `America/Los_Angeles`, "Tomorrow 1:15 AM" for `Europe/London`; admin `DateTimeDisplay::b()` stays 7:15 PM; `date()` and `date_default_timezone_get()` are unchanged; a cookie of `Bogus/Zone<script>` falls back to Central.
- curl as the local test player (docs/redesign.md section 10), no cookie against `tz=Asia/Tokyo`: Today's date moves to the next day and its greeting from "Good afternoon" to "Good morning"; `r/season/week/results.php?id=230` heads "Thursday, Sep 24" / 7:15 PM become "Friday, Sep 25" / 9:15 AM; My Season's "Picks open Tomorrow 12:00 PM" becomes "Tomorrow 3:00 AM" (CST to JST is +15 in November, +14 in October); the classic results, season and rules pages convert the same way; week 209's chart labels "Sat 11:00 AM … Mon 7:15 PM" become "Sun 1:00 AM … Tue 9:15 AM" on both sites from one `-timeline2-` cache file.
- Chrome (zone `America/Chicago`) with a planted `tz=America/New_York`: `r/rules.php` was requested twice, the second load a `reload`, and ended in CST; the next page was requested once.
