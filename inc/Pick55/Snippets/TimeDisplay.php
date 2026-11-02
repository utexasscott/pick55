<?php

namespace Pick55\Snippets;

use Pick55\LocalTime;

class TimeDisplay extends Snippet
{
	/**
	 * @param array $params  'local' => true writes the viewer's time (LocalTime);
	 *   give it a full datetime then, since a bare time cannot be converted
	 * @return string
	 */
	public static function build(array $params = [])
	{
		$params = array_merge([
			'time' => null,
			'format' => "g:i A",
			'local' => false,
		], $params);
		if (!$params['time']) return '';
		$ts = strtotime($params['time']);
		if (!$ts) return '';
		return $params['local'] ? LocalTime::date($params['format'], $ts) : date($params['format'], $ts);
	}

	/**
	 * @param string $time
	 * @return string
	 */
	public static function b($time)
	{
		return self::build(['time' => $time]);
	}
}
