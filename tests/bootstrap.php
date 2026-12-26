<?php
/**
 * Bootstrap for the FLZ Tagore theme unit tests.
 *
 * @package Flztagore
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
	define('ABSPATH', '/tmp/flztagore-wp/');
}

if (! function_exists('add_action')) {
	/** Minimal add_action() stub. */
	function add_action(...$args): bool {
		return true;
	}
}

if (! function_exists('absint')) {
	/** Minimal absint() stub matching WordPress semantics. */
	function absint($maybeint): int {
		return abs((int) $maybeint);
	}
}

if (! function_exists('wp_strip_all_tags')) {
	/** Minimal wp_strip_all_tags() stub. */
	function wp_strip_all_tags($string): string {
		return trim(strip_tags((string) $string));
	}
}

if (! function_exists('wp_kses_no_null')) {
	/** Minimal wp_kses_no_null() stub: strips null bytes and percent-encoded nulls. */
	function wp_kses_no_null($string): string {
		$string = (string) $string;
		$string = str_replace(array("\0", '%00', '%00'), '', $string);

		return $string;
	}
}

require dirname(__DIR__) . '/functions.php';
