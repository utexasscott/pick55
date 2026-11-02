<?php

namespace Pick55;

use DateTime;
use DateTimeZone;

/**
 * Times as the visitor's own clock shows them. See docs/local-time.md.
 *
 * The app itself runs in America/Chicago (game dates and times are stored as
 * Central wall-clock); only what a player reads is converted. The browser's
 * zone reaches the server in the tz cookie, which script() writes; without
 * it, times stay Central.
 */
class LocalTime
{
	const COOKIE = 'tz';

	// How long the cookie is kept without a visit (in seconds)
	const LIFETIME = 31536000;

	/** @var DateTimeZone|null */
	private static $zone = null;

	private function __construct() {}

	/**
	 * @param mixed $name
	 * @return bool  whether PHP knows $name as a zone identifier
	 */
	public static function isValid($name)
	{
		return is_string($name)
			&& $name !== ''
			&& strlen($name) <= 64
			&& in_array($name, DateTimeZone::listIdentifiers(DateTimeZone::ALL_WITH_BC), true);
	}

	/**
	 * @return DateTimeZone  the cookie's zone, else the app's
	 */
	public static function zone()
	{
		if (self::$zone === null) {
			$name = isset($_COOKIE[self::COOKIE]) ? $_COOKIE[self::COOKIE] : null;
			self::$zone = new DateTimeZone(self::isValid($name) ? $name : date_default_timezone_get());
		}
		return self::$zone;
	}

	/**
	 * @return string  "America/New_York"
	 */
	public static function name()
	{
		return self::zone()->getName();
	}

	/**
	 * date() in the visitor's zone.
	 *
	 * @param string $format
	 * @param int|null $ts  now by default
	 * @return string
	 */
	public static function date($format, $ts = null)
	{
		$dt = new DateTime('@' . ($ts === null ? time() : (int) $ts));
		$dt->setTimezone(self::zone());
		return $dt->format($format);
	}

	/**
	 * @return string  "CST", "EDT"; "UTC+03" where the zone has no abbreviation
	 */
	public static function abbr()
	{
		$abbr = self::date('T');
		return ($abbr !== '' && ($abbr[0] === '+' || $abbr[0] === '-')) ? 'UTC' . $abbr : $abbr;
	}

	/**
	 * The inline script for a page's <head>: saves the browser's zone in the
	 * cookie, and reloads once when this page was drawn in another zone. No
	 * reload after a POST (it would resubmit) or over a flash alert (the
	 * reload would lose it); the next page is right instead. Call it before
	 * the page's alerts are rendered, since rendering clears them.
	 *
	 * @return string
	 */
	public static function script()
	{
		$method = isset($_SERVER['REQUEST_METHOD']) ? strtoupper((string) $_SERVER['REQUEST_METHOD']) : 'GET';
		$reload = $method === 'GET';
		foreach (Alert::get() as $msgs) {
			if (sizeof($msgs)) {
				$reload = false;
			}
		}
		return '<script>(function(d,drawn,reload){try{'
			. 'var z=Intl.DateTimeFormat().resolvedOptions().timeZone;if(!z){return;}'
			. 'var read=function(){var m=d.cookie.match(/(?:^|; )' . self::COOKIE . '=([^;]*)/);return m?decodeURIComponent(m[1]):null;};'
			. 'var had=read();'
			. "d.cookie='" . self::COOKIE . "='+encodeURIComponent(z)+'; path=/; max-age=" . self::LIFETIME . "; samesite=lax';"
			. 'if(reload&&had!==z&&z!==drawn&&read()===z){location.reload();}'
			. '}catch(e){}})(document,' . json_encode(self::name()) . ',' . ($reload ? 'true' : 'false') . ');</script>';
	}
}
