<?php
/**
 * Standalone render smoke test.
 *
 * Stubs the handful of WordPress functions used by the render layer so the
 * server-side HTML output can be verified without a full WordPress install:
 *   php tests/verify-render.php
 *
 * This is a developer convenience, not the shipped integration suite.
 *
 * @package ReadingTimeSmoothProgress
 */

error_reporting( E_ALL & ~E_DEPRECATED );

define( 'ABSPATH', __DIR__ . '/' );
define( 'RTSP_VERSION', '1.0.0' );
define( 'RTSP_PLUGIN_DIR', dirname( __DIR__ ) . '/' );
define( 'RTSP_PLUGIN_URL', 'http://example.test/wp-content/plugins/rtsp/' );

$GLOBALS['__rtsp_post'] = (object) array(
	'ID'           => 1,
	'post_content' => implode( ' ', array_fill( 0, 400, 'word' ) ),
	'post_excerpt' => 'Short excerpt with five words.',
);

// --- WordPress function stubs -------------------------------------------------
function wp_strip_all_tags( $s ) {
	$s = preg_replace( '@<(script|style)[^>]*?>.*?</\\1>@si', '', (string) $s );
	return trim( strip_tags( (string) $s ) );
}
function absint( $n ) {
	return abs( (int) $n ); }
function esc_html( $s ) {
	return htmlspecialchars( (string) $s, ENT_QUOTES ); }
function esc_attr( $s ) {
	return htmlspecialchars( (string) $s, ENT_QUOTES ); }
function esc_html__( $s, $d = null ) {
	return esc_html( $s ); }
function esc_attr__( $s, $d = null ) {
	return esc_attr( $s ); }
function __( $s, $d = null ) {
	return $s; }
function _n( $single, $plural, $number, $d = null ) {
	return 1 === (int) $number ? $single : $plural; }
function number_format_i18n( $n ) {
	return (string) $n; }
function sanitize_hex_color( $c ) {
	$c = (string) $c;
	return preg_match( '/^#([A-Fa-f0-9]{3}|[A-Fa-f0-9]{6})$/', $c ) ? $c : null;
}
function get_option( $k, $d = false ) {
	return $d; }
function wp_parse_args( $args, $defaults ) {
	return array_merge( $defaults, is_array( $args ) ? $args : array() );
}
function get_post( $id = null ) {
	return $GLOBALS['__rtsp_post']; }
function get_the_ID() {
	return 1; }
function get_block_wrapper_attributes( $extra = array() ) {
	$class = isset( $extra['class'] ) ? $extra['class'] : '';
	return 'class="' . esc_attr( trim( 'wp-block ' . $class ) ) . '"';
}
function wp_register_script( ...$a ) {
	return true; }
function wp_register_style( ...$a ) {
	return true; }
function wp_localize_script( ...$a ) {
	return true; }
function wp_enqueue_script( ...$a ) {
	$GLOBALS['__rtsp_enqueued'][] = $a[0];
	return true; }
function wp_enqueue_style( ...$a ) {
	return true; }
function wp_script_is( $h, $s = 'enqueued' ) {
	return true; }
function is_admin_bar_showing() {
	return false; }
function add_action( ...$a ) {}
function add_filter( ...$a ) {}

require RTSP_PLUGIN_DIR . 'includes/class-reading-time-calculator.php';
require RTSP_PLUGIN_DIR . 'includes/class-settings.php';
require RTSP_PLUGIN_DIR . 'includes/class-asset-manager.php';
require RTSP_PLUGIN_DIR . 'includes/class-rendered-blocks.php';

$settings = new RTSP\Settings();
$assets   = new RTSP\Asset_Manager( $settings );
$renderer = new RTSP\Rendered_Blocks( $settings, new RTSP\Reading_Time_Calculator(), $assets );

$passed = 0;
$failed = 0;
function rtsp_contains( $label, $needle, $haystack ) {
	global $passed, $failed;
	if ( false !== strpos( $haystack, $needle ) ) {
		++$passed;
		echo "  PASS: {$label}\n";
	} else {
		++$failed;
		echo "  FAIL: {$label} (missing '{$needle}')\n    got: " . substr( $haystack, 0, 200 ) . "\n";
	}
}

echo "Render smoke test\n";

$rt = $renderer->render_reading_time( array( 'wordsPerMinute' => 200, 'showIcon' => true ), '', null );
rtsp_contains( 'reading-time wrapper', 'rtsp-reading-time', $rt );
rtsp_contains( 'reading-time value (400/200=2)', '2 min read', $rt );
rtsp_contains( 'reading-time icon', 'rtsp-reading-time__icon', $rt );

$rt100 = $renderer->render_reading_time( array( 'wordsPerMinute' => 100 ), '', null );
rtsp_contains( 'reading-time respects wpm (400/100=4)', '4 min read', $rt100 );

$rt_sentence = $renderer->render_reading_time( array( 'wordsPerMinute' => 200, 'displayFormat' => 'sentence' ), '', null );
rtsp_contains( 'reading-time sentence format', 'Estimated reading time: 2 minutes', $rt_sentence );

$prog = $renderer->render_reading_progress( array( 'progressMode' => 'page', 'placement' => 'top' ), '', null );
rtsp_contains( 'progress data attr', 'data-rtsp-progress', $prog );
rtsp_contains( 'progress role', 'role="progressbar"', $prog );
rtsp_contains( 'progress mode', 'data-mode="page"', $prog );
rtsp_contains( 'progress placement class', 'rtsp-progress--top', $prog );
rtsp_contains( 'progress css var height', '--rtsp-height:4px', $prog );

$prog_inline = $renderer->render_reading_progress( array( 'placement' => 'inline', 'showPercentage' => true ), '', null );
rtsp_contains( 'inline progress wrapper', 'wp-block', $prog_inline );
rtsp_contains( 'percentage label', 'data-rtsp-percentage', $prog_inline );

$summary = $renderer->render_reading_summary( array( 'showReadingTime' => true, 'showProgress' => true, 'wordsPerMinute' => 200 ), '', null );
rtsp_contains( 'summary wrapper', 'rtsp-summary', $summary );
rtsp_contains( 'summary time', '2 min read', $summary );
rtsp_contains( 'summary progress', 'data-rtsp-progress', $summary );

// Empty content → reading time renders nothing. Use a fresh renderer so the
// per-request memoization from earlier calls does not mask the change.
$GLOBALS['__rtsp_post']->post_content = '';
$renderer_empty = new RTSP\Rendered_Blocks( $settings, new RTSP\Reading_Time_Calculator(), $assets );
$empty          = $renderer_empty->render_reading_time( array( 'wordsPerMinute' => 200 ), '', null );
global $passed, $failed;
if ( '' === $empty ) {
	++$passed;
	echo "  PASS: empty content renders nothing\n";
} else {
	++$failed;
	echo "  FAIL: empty content should render nothing, got: {$empty}\n";
}

echo "\nResult: {$passed} passed, {$failed} failed\n";
exit( $failed > 0 ? 1 : 0 );
