<?php

namespace Pick55;

use Pick55\Models\PoolsUsersLink;
use Pick55\Models\UsersSeasonsLink;
use Pick55\Models\Week;

/**
 * Fills the Money Round's two pools from the knock-out week's final standing
 * (docs/week-formats.md, "Money Round pools"; owner, 2026-11-25: "create the
 * pools and set the players as soon as the semifinals week is over").
 *
 * The knock-out week is the playoff week whose format has `advance` (the
 * Semifinals). The Money Round is the next playoff week of the season (the
 * Finals), and its format must have exactly two pools. Pool 1 ("Finalists")
 * gets every season player whose rank in the knock-out week's overall
 * standing is within `advance`; pool 2 ("Consolation") gets everyone else.
 * The order is WeekResults' (points, then number correct, then the
 * highest-value correct picks, compared exactly through WeekResults::key()),
 * and the rank is a competition rank, so a tie that straddles the cut sends
 * the whole tie group through, the same rule the results page's Adv % uses.
 */
class MoneyRoundPools
{
	const NAMES = [1 => 'Finalists', 2 => 'Consolation'];

	/** The automatic fill runs only this long after the knock-out week's last kickoff. */
	const WINDOW_DAYS = 14;

	/**
	 * The automatic fill, called by scrape/live-scores.php after it sets a
	 * result and by both results pages once a week is complete. Does nothing
	 * unless $week is a knock-out week with every game decided and its last
	 * kickoff within WINDOW_DAYS, the Money Round has not kicked off, and no
	 * player is in any of its pools yet. So a hand edit on the admin pools
	 * page is never overwritten and a past season is never touched. Cheap on
	 * every other week (the format lookup the caller already made). A file
	 * lock keeps two simultaneous calls from filling twice. Never throws.
	 *
	 * @param Week $week
	 * @return string|null  a one-line summary when this call filled the pools
	 */
	public static function sync(Week $week)
	{
		try {
			if (!$week->getNumAdvancing()) {
				return null;
			}
			$agg = DB::table('football_games')
				->where('football_week_id', '=', (int) $week->id)
				->selectRaw("COUNT(*) AS n, SUM(correct_option = '0') AS undecided, MAX(CONCAT(`date`, ' ', IFNULL(`time`, '00:00:00'))) AS last_at")
				->first();
			if (!$agg || !(int) $agg->n || (int) $agg->undecided || !$agg->last_at) {
				return null;
			}
			if (strtotime($agg->last_at) < time() - self::WINDOW_DAYS * 86400) {
				return null;
			}
			$money = self::moneyRoundWeek($week);
			if (!$money) {
				return null;
			}
			$first_at = $money->getFirstGameAt();
			if ($first_at && strtotime($first_at) <= time()) {
				return null;
			}
			if (PoolsUsersLink::where('week_id', '=', (int) $money->id)->exists()) {
				return null;
			}
			return Cache::withLock('money-round-pools-' . (int) $money->id, function () use ($week, $money) {
				// Another request may have filled them while this one waited.
				if (PoolsUsersLink::where('week_id', '=', (int) $money->id)->exists()) {
					return null;
				}
				return self::fill($week, $money);
			});
		}
		catch (\Throwable $e) {
			error_log('pick55: filling the Money Round pools from week #' . (int) $week->id . ' failed: ' . $e->getMessage());
			return null;
		}
	}

	/**
	 * The Money Round that $knockout's standing seeds: the first playoff week
	 * after it in the season, provided its format has exactly two pools.
	 *
	 * @param Week $knockout
	 * @return Week|null
	 */
	public static function moneyRoundWeek(Week $knockout)
	{
		foreach ($knockout->season->weeks as $w) {
			if ((int) $w->week_num <= (int) $knockout->week_num || !$w->isPlayoffs()) {
				continue;
			}
			return $w->getNumPools() == 2 ? $w : null;
		}
		return null;
	}

	/**
	 * The knock-out week whose standing seeds $week's pools, when $week is
	 * its season's Money Round (for the admin pools page).
	 *
	 * @param Week $week
	 * @return Week|null
	 */
	public static function knockoutWeekFor(Week $week)
	{
		$knockout = $week->season ? $week->season->getKnockoutWeek() : null;
		if (!$knockout) {
			return null;
		}
		$money = self::moneyRoundWeek($knockout);
		return $money && (int) $money->id === (int) $week->id ? $knockout : null;
	}

	/**
	 * Creates $money's two pools if needed (Week::setNumPools(); a pool still
	 * carrying the default "Pool #N" name is renamed per NAMES) and puts every
	 * season player in one from $knockout's overall standing. A player already
	 * in a pool of $money keeps it (insert-or-ignore on the user-week key), so
	 * the admin page clears the week's pool players first when it refills.
	 *
	 * @param Week $knockout
	 * @param Week $money
	 * @return string  a one-line summary
	 * @throws \Exception  when the weeks do not fit or a knock-out game is undecided
	 */
	public static function fill(Week $knockout, Week $money)
	{
		$advance = $knockout->getNumAdvancing();
		if (!$advance) {
			throw new \Exception('Week #' . $knockout->id . ' is not a knock-out week.');
		}
		if ($money->getNumPools() != 2) {
			throw new \Exception('Week #' . $money->id . "'s format does not have two pools.");
		}

		$user_ids = [];
		foreach (UsersSeasonsLink::where('football_season_id', '=', (int) $knockout->football_season_id)->pluck('er_user_id') as $id) {
			$user_ids[] = (int) $id;
		}
		$results = WeekResults::get($knockout, $user_ids);
		if ((int) $results['num_unknowns']) {
			throw new \Exception('Week #' . $knockout->id . ' still has undecided games.');
		}

		$money->setNumPools();
		$pools = [];
		foreach ($money->pools()->get() as $pool) {
			$num = (int) $pool->pool_num;
			if (isset(self::NAMES[$num]) && in_array((string) $pool->name, ['', 'Pool #' . $num], true)) {
				$pool->name = self::NAMES[$num];
				$pool->save();
			}
			$pools[$num] = $pool;
		}

		// Competition rank on the exact integer key (as the payouts and Adv %
		// use), not the stats' 'rank', which compares a float sort_score and
		// can split an exact tie.
		$keys = [];
		foreach ($user_ids as $user_id) {
			$u = 'u' . $user_id;
			$keys[$user_id] = isset($results['stats_by_user_id'][$u]) ? WeekResults::key($results['stats_by_user_id'][$u]) : -1;
		}
		$rows = [];
		$counts = [1 => 0, 2 => 0];
		foreach ($user_ids as $user_id) {
			$rank = 1;
			foreach ($keys as $other) {
				if ($other > $keys[$user_id]) {
					$rank++;
				}
			}
			$num = $keys[$user_id] >= 0 && $rank <= $advance ? 1 : 2;
			$rows[] = [
				'er_user_id' => $user_id,
				'week_id' => (int) $money->id,
				'pool_id' => (int) $pools[$num]->id,
			];
			$counts[$num]++;
		}
		if ($rows) {
			DB::table('football_pool_users')->insertOrIgnore($rows);
		}
		return 'week #' . $money->id . ' pools filled from week #' . $knockout->id . "'s standing (top " . $advance . '): '
			. $pools[1]->name . ' ' . $counts[1] . ', ' . $pools[2]->name . ' ' . $counts[2];
	}
}
