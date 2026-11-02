<?php

namespace Pick55\Snippets;

class DateTimeDisplay extends Snippet
{
	/**
	 * @param array $params  'local' => true for the viewer's zone (see DateDisplay)
	 * @return string
	 */
	public static function build(array $params = [])
	{
		$params = array_merge([
			'datetime' => null,
			'connector' => ' @ ',
			'local' => false,
		], $params);
		if (!$params['datetime']) return '';
		$ts = strtotime($params['datetime']);
		if (!$ts) return '';
		$date = DateDisplay::build(['date' => $params['datetime'], 'local' => $params['local']]);
		$time = TimeDisplay::build(['time' => $params['datetime'], 'local' => $params['local']]);
		if ($date && $time) return $date . $params['connector'] . $time;
		if ($date) return $date;
		if ($time) return $time;
		return '';
	}

	/**
	 * @param string $datetime  Central
	 * @return string  Central, for admin pages
	 */
	public static function b($datetime)
	{
		return self::build(['datetime' => $datetime]);
	}

	/**
	 * @param string $datetime  Central
	 * @return string  in the viewer's zone, for player pages
	 */
	public static function local($datetime)
	{
		return self::build(['datetime' => $datetime, 'local' => true]);
	}
}
