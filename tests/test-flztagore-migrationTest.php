<?php
/**
 * Tests for the legacy prefix migration in functions.php.
 *
 * @package Flztagore
 */

declare(strict_types=1);

final class FlztagoreMigrationTest extends PHPUnit\Framework\TestCase {

	/**
	 * Ohne aktive Shared-Bibliothek (kein FlzlibPrefixMigration, kein
	 * get_option) muss der Migrations-Hook schadfrei abbrechen.
	 *
	 * @runInSeparateProcess
	 * @preserveGlobalState disabled
	 */
	public function test_migration_is_safe_noop_without_shared_library(): void {
		$this->assertFalse(class_exists('FlzlibPrefixMigration'));
		$this->assertFalse(function_exists('get_option'));

		flztagore_migrate_legacy_prefix();

		$this->addToAssertionCount(1); // kein Fatal, keine Seiteneffekte
	}

	/**
	 * Mit aktiver Shared-Bibliothek delegiert der Hook Optionen und
	 * Theme-Mods an FlzlibPrefixMigration mit dem korrekten Präfixpaar.
	 *
	 * @runInSeparateProcess
	 * @preserveGlobalState disabled
	 */
	public function test_migration_delegates_options_and_theme_mods_to_shared_library(): void {
		if (! function_exists('get_option')) {
			/** Minimal get_option() stub. */
			function get_option(...$args) {
				return false;
			}
		}
		if (! class_exists('FlzlibPrefixMigration')) {
			// phpcs:ignore Squiz.PHP.Eval -- Test-Double, damit der Hook die Delegation ausfuehrt.
			eval('final class FlzlibPrefixMigration {
				public const SECTION_OPTIONS = "options";
				public const SECTION_THEME_MODS = "theme_mods";
				public static array $log = array();
				public function __construct(string $old, string $new, string $flag) {
					self::$log[] = array("construct", $old, $new, $flag);
				}
				public function run(array $sections = array()): void {
					self::$log[] = array("run", $sections);
				}
			}');
		}

		flztagore_migrate_legacy_prefix();

		$this->assertSame(
			array(
				array('construct', 'flz_tagore_', 'flztagore_', 'flztagore_legacy_prefix_migrated'),
				array('run', array('options', 'theme_mods')),
			),
			FlzlibPrefixMigration::$log
		);
	}
}
