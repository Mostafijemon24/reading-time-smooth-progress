<?php
/**
 * Tests for settings sanitization and defaults.
 *
 * @package ReadingTimeSmoothProgress
 */

use RTSP\Settings;

/**
 * Class Test_Settings
 */
class Test_Settings extends WP_UnitTestCase {

	/**
	 * Settings instance.
	 *
	 * @var Settings
	 */
	private $settings;

	/**
	 * Set up.
	 */
	public function set_up() {
		parent::set_up();
		$this->settings = new Settings();
	}

	/**
	 * Defaults are returned when nothing is stored.
	 */
	public function test_defaults() {
		delete_option( Settings::OPTION_KEY );
		$all = $this->settings->all();

		$this->assertSame( 200, $all['words_per_minute'] );
		$this->assertSame( 'page', $all['progress_mode'] );
		$this->assertSame( 'top', $all['placement'] );
	}

	/**
	 * Sanitization clamps numeric values and rejects bad enums.
	 */
	public function test_sanitize_clamps_and_validates() {
		$clean = $this->settings->sanitize(
			array(
				'words_per_minute' => 5,       // Below min -> default 200.
				'bar_height'       => 999,     // Above max -> 40.
				'progress_mode'    => 'bogus', // Invalid -> default page.
				'placement'        => 'bottom',
				'progress_color'   => '#123abc',
				'track_color'      => 'not-a-color',
			)
		);

		$this->assertSame( 200, $clean['words_per_minute'] );
		$this->assertSame( 40, $clean['bar_height'] );
		$this->assertSame( 'page', $clean['progress_mode'] );
		$this->assertSame( 'bottom', $clean['placement'] );
		$this->assertSame( '#123abc', $clean['progress_color'] );
		// Invalid color falls back to default.
		$this->assertSame( '#e8e8ec', $clean['track_color'] );
	}

	/**
	 * Non-array input returns defaults.
	 */
	public function test_sanitize_non_array() {
		$clean = $this->settings->sanitize( 'nonsense' );
		$this->assertSame( Settings::defaults(), $clean );
	}
}
