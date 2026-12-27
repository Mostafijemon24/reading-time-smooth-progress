<?php
/**
 * Tests for the reading-time calculation engine.
 *
 * @package ReadingTimeSmoothProgress
 */

use RTSP\Reading_Time_Calculator;

/**
 * Class Test_Reading_Time
 */
class Test_Reading_Time extends WP_UnitTestCase {

	/**
	 * Calculator under test.
	 *
	 * @var Reading_Time_Calculator
	 */
	private $calc;

	/**
	 * Set up.
	 */
	public function set_up() {
		parent::set_up();
		$this->calc = new Reading_Time_Calculator();
	}

	/**
	 * Empty content yields zero words and zero minutes.
	 */
	public function test_empty_content() {
		$this->assertSame( 0, $this->calc->count_words( '' ) );
		$this->assertSame( 0, $this->calc->count_words( '   ' ) );
		$this->assertSame( 0, $this->calc->calculate_minutes( '', 200 ) );
	}

	/**
	 * Short content rounds up to a minimum of one minute.
	 */
	public function test_minimum_one_minute() {
		$this->assertSame( 1, $this->calc->calculate_minutes( 'Just a few words here.', 200 ) );
	}

	/**
	 * Word counting ignores HTML tags and script/style blocks.
	 */
	public function test_html_is_stripped() {
		$html = '<p>Hello <strong>world</strong></p><script>var a = 1;</script><style>.x{}</style>';
		$this->assertSame( 2, $this->calc->count_words( $html ) );
	}

	/**
	 * Longer content divides correctly by words per minute.
	 */
	public function test_long_content_division() {
		$content = implode( ' ', array_fill( 0, 600, 'word' ) );
		$this->assertSame( 3, $this->calc->calculate_minutes( $content, 200 ) );
		$this->assertSame( 2, $this->calc->calculate_minutes( $content, 300 ) );
	}

	/**
	 * Words-per-minute values outside the allowed range are normalized.
	 */
	public function test_wpm_normalization() {
		$this->assertSame( 200, $this->calc->normalize_wpm( 0 ) );
		$this->assertSame( 200, $this->calc->normalize_wpm( 10 ) );
		$this->assertSame( 50, $this->calc->normalize_wpm( 50 ) );
		$this->assertSame( 1500, $this->calc->normalize_wpm( 99999 ) );
	}

	/**
	 * CJK characters are counted individually.
	 */
	public function test_cjk_counting() {
		// 10 CJK characters.
		$this->assertSame( 10, $this->calc->count_words( '你好世界你好世界你好' ) );
	}

	/**
	 * Entities are decoded before counting.
	 */
	public function test_entities_decoded() {
		// &amp; decodes to a lone "&" which is punctuation and not counted.
		$this->assertSame( 3, $this->calc->count_words( 'one &amp; two three' ) );
	}

	/**
	 * Adjacent elements without whitespace are separate words.
	 */
	public function test_adjacent_elements_are_separate_words() {
		$this->assertSame( 2, $this->calc->count_words( '<ul><li>one</li><li>two</li></ul>' ) );
	}
}
