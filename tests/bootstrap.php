<?php
/**
 * PHPUnit bootstrap for the WordPress integration test suite.
 *
 * Expects the WordPress test library. Point WP_TESTS_DIR at your checkout of
 * the develop repo's tests, or install via wp-env / the install script.
 *
 * @package ReadingTimeSmoothProgress
 */

$rtsp_tests_dir = getenv( 'WP_TESTS_DIR' );

if ( ! $rtsp_tests_dir ) {
	$rtsp_tests_dir = rtrim( sys_get_temp_dir(), '/\\' ) . '/wordpress-tests-lib';
}

// Yoast polyfills (loaded via Composer) are required by modern WP test libs.
$rtsp_autoload = dirname( __DIR__ ) . '/vendor/autoload.php';
if ( file_exists( $rtsp_autoload ) ) {
	require_once $rtsp_autoload;
}

if ( ! file_exists( $rtsp_tests_dir . '/includes/functions.php' ) ) {
	echo "Could not find the WordPress test suite at {$rtsp_tests_dir}.\n"; // phpcs:ignore
	echo "Set WP_TESTS_DIR or run bin/install-wp-tests.sh.\n"; // phpcs:ignore
	exit( 1 );
}

require_once $rtsp_tests_dir . '/includes/functions.php';

/**
 * Load the plugin under test.
 *
 * @return void
 */
function _rtsp_manually_load_plugin() {
	require dirname( __DIR__ ) . '/nexcode-reading-time-smooth-progress-bar.php';
}
tests_add_filter( 'muplugins_loaded', '_rtsp_manually_load_plugin' );

require $rtsp_tests_dir . '/includes/bootstrap.php';
