<?php
/**
 * Executable contract for pure theme setting sanitizers.
 *
 * @package Flztagore
 */

declare(strict_types=1);

define('ABSPATH', __DIR__ . '/');

function add_action(): void {}

function absint($value): int {
	return abs((int) $value);
}

require dirname(__DIR__) . '/functions.php';

function flztagore_coverage_assert(bool $condition, string $message): void {
	if (! $condition) {
		throw new RuntimeException($message);
	}
}

$content_width = (object) array('id' => 'flztagore_content_width');
flztagore_coverage_assert(40 === flztagore_sanitize_measure(-1, $content_width), 'Content width must clamp to its lower bound.');
flztagore_coverage_assert(100 === flztagore_sanitize_measure(101, $content_width), 'Content width must clamp to its upper bound.');

$logo = (object) array('id' => 'flztagore_header_logo_max');
flztagore_coverage_assert(3.0 === flztagore_sanitize_layout_measure(1, $logo), 'Logo size must clamp to its lower bound.');
flztagore_coverage_assert(18.0 === flztagore_sanitize_layout_measure(99, $logo), 'Logo size must clamp to its upper bound.');
flztagore_coverage_assert(10.0 === flztagore_sanitize_layout_measure('invalid', $logo), 'Invalid logo input must use the documented default.');

flztagore_coverage_assert(0.25 === flztagore_sanitize_space_unit(0), 'Space unit must clamp to its lower bound.');
flztagore_coverage_assert(3.0 === flztagore_sanitize_space_unit(9), 'Space unit must clamp to its upper bound.');
flztagore_coverage_assert(true === flztagore_sanitize_checkbox('1'), 'Truthy checkbox values must remain enabled.');
flztagore_coverage_assert(false === flztagore_sanitize_checkbox(''), 'Empty checkbox values must remain disabled.');

echo "Theme PHP coverage smoke: OK\n";
