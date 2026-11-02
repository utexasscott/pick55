<?php

namespace Pick55\Snippets;

use Pick55\LocalTime;

class DateDisplay extends Snippet
{
	/**
	 * @param array $params  'local' => true writes the viewer's date (LocalTime)
	 *   instead of the Central one; admin pages keep Central
	 * @return string
	 */
	public static function build(array $params = [])
	{
		$params = array_merge([
			'date' => null,
			'format' => "D, M jS",
			'local' => false,
		], $params);
		if (!$params['date']) return '';
		$ts = strtotime($params['date']);
		if (!$ts) return '';
		$fmt = function ($format, $ts = null) use ($params) {
			if ($params['local']) {
				return LocalTime::date($format, $ts);
			}
			return $ts === null ? date($format) : date($format, $ts);
		};
		if ($fmt("Y") != $fmt("Y", $ts)) {
			$params['format'] .= " Y";
		}
		return $fmt($params['format'], $ts);
	}

	/**
	 * @param string $date
	 * @return string
	 */
	public static function b($date)
	{
		return self::build(['date' => $date]);
	}
}
