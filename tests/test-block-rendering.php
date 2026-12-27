<?php
/**
 * Tests for server-side block rendering.
 *
 * @package ReadingTimeSmoothProgress
 */

/**
 * Class Test_Block_Rendering
 */
class Test_Block_Rendering extends WP_UnitTestCase {

	/**
	 * Post ID used for rendering context.
	 *
	 * @var int
	 */
	private $post_id;

	/**
	 * Set up a post with known content.
	 */
	public function set_up() {
		parent::set_up();

		$this->post_id = self::factory()->post->create(
			array(
				'post_content' => implode( ' ', array_fill( 0, 400, 'word' ) ),
			)
		);

		$GLOBALS['post'] = get_post( $this->post_id );
		setup_postdata( $GLOBALS['post'] );
	}

	/**
	 * Tear down.
	 */
	public function tear_down() {
		wp_reset_postdata();
		parent::tear_down();
	}

	/**
	 * Reading-time block outputs a minute estimate.
	 */
	public function test_reading_time_renders() {
		$html = do_blocks( '<!-- wp:rtsp/reading-time {"wordsPerMinute":200} /-->' );

		$this->assertStringContainsString( 'rtsp-reading-time', $html );
		$this->assertStringContainsString( '2 min read', $html );
	}

	/**
	 * Reading-time respects a custom words-per-minute value.
	 */
	public function test_reading_time_respects_wpm() {
		$html = do_blocks( '<!-- wp:rtsp/reading-time {"wordsPerMinute":100} /-->' );
		$this->assertStringContainsString( '4 min read', $html );
	}

	/**
	 * Reading-time does not count its own block markup.
	 */
	public function test_reading_time_excludes_self() {
		$html = do_blocks( '<!-- wp:rtsp/reading-time {"wordsPerMinute":200} /-->' );
		// 400 words at 200 wpm = 2 minutes exactly; block markup must not bump it.
		$this->assertStringContainsString( '2 min read', $html );
		$this->assertStringNotContainsString( '3 min read', $html );
	}

	/**
	 * Progress block renders accessible progressbar markup and data attributes.
	 */
	public function test_progress_renders() {
		$html = do_blocks( '<!-- wp:rtsp/reading-progress {"progressMode":"page","placement":"top"} /-->' );

		$this->assertStringContainsString( 'data-rtsp-progress', $html );
		$this->assertStringContainsString( 'role="progressbar"', $html );
		$this->assertStringContainsString( 'data-mode="page"', $html );
		$this->assertStringContainsString( 'rtsp-progress--top', $html );
	}

	/**
	 * Summary block renders both time and progress when enabled.
	 */
	public function test_summary_renders_both() {
		$html = do_blocks( '<!-- wp:rtsp/reading-summary {"showReadingTime":true,"showProgress":true,"wordsPerMinute":200} /-->' );

		$this->assertStringContainsString( 'rtsp-summary', $html );
		$this->assertStringContainsString( '2 min read', $html );
		$this->assertStringContainsString( 'data-rtsp-progress', $html );
	}

	/**
	 * Blocks without explicit values follow the site-wide defaults.
	 */
	public function test_site_defaults_apply() {
		update_option(
			'rtsp_settings',
			array(
				'words_per_minute'   => 100,
				'reading_time_label' => 'minutes to read',
				'progress_color'     => '#ff0000',
				'track_color'        => '#00ff00',
				'bar_height'         => 12,
				'progress_mode'      => 'article',
				'placement'          => 'bottom',
			)
		);

		$this->assertStringContainsString( '4 minutes to read', do_blocks( '<!-- wp:rtsp/reading-time /-->' ) );

		$html = do_blocks( '<!-- wp:rtsp/reading-progress /-->' );
		$this->assertStringContainsString( '--rtsp-height:12px', $html );
		$this->assertStringContainsString( '--rtsp-fill:#ff0000', $html );
		$this->assertStringContainsString( '--rtsp-track:#00ff00', $html );
		$this->assertStringContainsString( 'data-mode="article"', $html );
		$this->assertStringContainsString( 'data-placement="bottom"', $html );

		// Block-level values still win.
		$html = do_blocks( '<!-- wp:rtsp/reading-progress {"height":7,"placement":"top"} /-->' );
		$this->assertStringContainsString( '--rtsp-height:7px', $html );
		$this->assertStringContainsString( 'data-placement="top"', $html );
	}

	/**
	 * Summary block prints the reading time once.
	 */
	public function test_summary_shows_time_once() {
		$html = do_blocks( '<!-- wp:rtsp/reading-summary /-->' );

		$this->assertSame( 1, substr_count( $html, '2 min' ) );
	}
}
