<?php
/**
 * Standalone sanity check for the reading-time calculator.
 *
 * Runs WITHOUT the full WordPress test suite by stubbing the handful of WP
 * functions the calculator relies on. This is a developer convenience to
 * verify the core math quickly: `php tests/verify-calculator.php`.
 *
 * @package ReadingTimeSmoothProgress
 */

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}
if ( ! function_exists( 'wp_strip_all_tags' ) ) {
	function wp_strip_all_tags( $string ) {
		$string = preg_replace( '@<(script|style)[^>]*?>.*?</\\1>@si', '', (string) $string );
		return trim( strip_tags( (string) $string ) );
	}
}
if ( ! function_exists( 'absint' ) ) {
	function absint( $n ) {
		return abs( (int) $n );
	}
}

require __DIR__ . '/../includes/class-reading-time-calculator.php';

$calc   = new RTSP\Reading_Time_Calculator();
$passed = 0;
$failed = 0;

/**
 * Minimal assertion helper.
 *
 * @param string $label    Description.
 * @param mixed  $expected Expected value.
 * @param mixed  $actual   Actual value.
 */
function rtsp_assert( $label, $expected, $actual ) {
	global $passed, $failed;
	if ( $expected === $actual ) {
		++$passed;
		echo "  PASS: {$label}\n";
	} else {
		++$failed;
		echo "  FAIL: {$label} (expected " . var_export( $expected, true ) . ', got ' . var_export( $actual, true ) . ")\n";
	}
}

echo "Reading-time calculator checks\n";
rtsp_assert( 'empty string -> 0 words', 0, $calc->count_words( '' ) );
rtsp_assert( 'whitespace -> 0 words', 0, $calc->count_words( "   \n  " ) );
rtsp_assert( 'empty -> 0 minutes', 0, $calc->calculate_minutes( '', 200 ) );
rtsp_assert( 'short -> min 1 minute', 1, $calc->calculate_minutes( 'Just a few words here.', 200 ) );
rtsp_assert( 'html stripped -> 2 words', 2, $calc->count_words( '<p>Hello <strong>world</strong></p><script>var a=1;</script><style>.x{}</style>' ) );
rtsp_assert( '600 words @200 -> 3 min', 3, $calc->calculate_minutes( implode( ' ', array_fill( 0, 600, 'word' ) ), 200 ) );
rtsp_assert( '600 words @300 -> 2 min', 2, $calc->calculate_minutes( implode( ' ', array_fill( 0, 600, 'word' ) ), 300 ) );
rtsp_assert( 'wpm 0 normalized -> 200', 200, $calc->normalize_wpm( 0 ) );
rtsp_assert( 'wpm huge clamped -> 1500', 1500, $calc->normalize_wpm( 99999 ) );
rtsp_assert( 'cjk 10 chars -> 10 words', 10, $calc->count_words( '你好世界你好世界你好' ) );
rtsp_assert( 'lone ampersand ignored -> 3 words', 3, $calc->count_words( 'one &amp; two three' ) );
rtsp_assert( 'block comments stripped n/a -> 2 words', 2, $calc->count_words( 'hello world' ) );

echo "\nResult: {$passed} passed, {$failed} failed\n";
exit( $failed > 0 ? 1 : 0 );
