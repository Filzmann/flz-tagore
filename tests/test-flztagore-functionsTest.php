<?php
/**
 * Tests for the FLZ Tagore sanitize callbacks in functions.php.
 *
 * @package Flztagore
 */

declare(strict_types=1);

final class FlztagoreFunctionsTest extends PHPUnit\Framework\TestCase {
	private function setting(string $id): object {
		return (object) array('id' => $id);
	}

	public function test_sanitize_measure_clamps_to_range(): void {
		$this->assertSame(40, flztagore_sanitize_measure(10, $this->setting('x')));
		$this->assertSame(100, flztagore_sanitize_measure(250, $this->setting('x')));
		$this->assertSame(70, flztagore_sanitize_measure(70, $this->setting('x')));
	}

	public function test_sanitize_measure_handles_non_numeric_and_negative(): void {
		$this->assertSame(40, flztagore_sanitize_measure('abc', $this->setting('x')));
		$this->assertSame(55, flztagore_sanitize_measure(-55, $this->setting('x')));
	}

	public function test_sanitize_layout_measure_uses_per_setting_definition(): void {
		$this->assertSame(60.0, flztagore_sanitize_layout_measure(10.0, $this->setting('flztagore_wide_content_width')));
		$this->assertSame(140.0, flztagore_sanitize_layout_measure(999.0, $this->setting('flztagore_wide_content_width')));
		$this->assertSame(100.0, flztagore_sanitize_layout_measure(100.0, $this->setting('flztagore_wide_content_width')));
		$this->assertSame(3.0, flztagore_sanitize_layout_measure(0.1, $this->setting('flztagore_header_logo_max')));
		$this->assertSame(18.0, flztagore_sanitize_layout_measure(50.0, $this->setting('flztagore_header_logo_max')));
	}

	public function test_sanitize_layout_measure_falls_back_for_unknown_setting(): void {
		$this->assertSame(0.25, flztagore_sanitize_layout_measure(-5.0, $this->setting('flztagore_unknown')));
		$this->assertSame(100.0, flztagore_sanitize_layout_measure(500.0, $this->setting('flztagore_unknown')));
		$this->assertSame(1.0, flztagore_sanitize_layout_measure('not-a-number', $this->setting('flztagore_unknown')));
		$this->assertSame(100.0, flztagore_sanitize_layout_measure(null, $this->setting('flztagore_wide_content_width')));
	}

	public function test_sanitize_space_unit_clamps(): void {
		$this->assertSame(0.25, flztagore_sanitize_space_unit(0.0));
		$this->assertSame(3.0, flztagore_sanitize_space_unit(9.9));
		$this->assertSame(1.5, flztagore_sanitize_space_unit('1.5'));
		$this->assertSame(1.0, flztagore_sanitize_space_unit('kaputt'));
	}

	public function test_sanitize_checkbox_casts(): void {
		$this->assertTrue(flztagore_sanitize_checkbox('1'));
		$this->assertTrue(flztagore_sanitize_checkbox(1));
		$this->assertFalse(flztagore_sanitize_checkbox(''));
		$this->assertFalse(flztagore_sanitize_checkbox(0));
		$this->assertFalse(flztagore_sanitize_checkbox(null));
	}

	public function test_sanitize_page_css_strips_tags_and_null_bytes(): void {
		$dirty  = "body { color: red; }\0<script>alert('xss')</script>";
		$clean  = flztagore_sanitize_page_css($dirty);
		$this->assertStringNotContainsString('<script>', $clean);
		$this->assertStringNotContainsString("\0", $clean);
		$this->assertStringContainsString('color: red', $clean);
	}

	public function test_sanitize_page_css_strips_percent_encoded_null(): void {
		$this->assertStringNotContainsString('%00', flztagore_sanitize_page_css('a%00b'));
	}

	public function test_sanitize_page_css_trims_whitespace(): void {
		$this->assertSame('body{}', flztagore_sanitize_page_css("  body{} \n"));
	}
}
