<?php
/**
 * Plugin Name:       Reading Time & Smooth Progress Bar
 * Plugin URI:        https://github.com/your-org/reading-time-smooth-progress
 * Description:       Lightweight, native Gutenberg blocks for estimated reading time and a smooth, accessible reading progress bar. No frontend framework, no jQuery.
 * Version:           1.0.0
 * Requires at least: 6.4
 * Requires PHP:      7.4
 * Author:            Reading Time & Smooth Progress Bar Contributors
 * Author URI:        https://github.com/your-org
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       reading-time-smooth-progress
 * Domain Path:       /languages
 *
 * @package ReadingTimeSmoothProgress
 */

namespace RTSP;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Plugin version. Also used to bust asset caches.
 */
define( 'RTSP_VERSION', '1.0.0' );

/**
 * Absolute path to the plugin directory, with trailing slash.
 */
define( 'RTSP_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );

/**
 * URL to the plugin directory, with trailing slash.
 */
define( 'RTSP_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Absolute path to the main plugin file.
 */
define( 'RTSP_PLUGIN_FILE', __FILE__ );

/**
 * Simple PSR-4-ish autoloader for the plugin's own classes in /includes.
 *
 * Classes are named RTSP\Something and map to includes/class-something.php.
 *
 * @param string $class_name Fully-qualified class name.
 * @return void
 */
spl_autoload_register(
	function ( $class_name ) {
		if ( 0 !== strpos( $class_name, 'RTSP\\' ) ) {
			return;
		}

		$relative = substr( $class_name, strlen( 'RTSP\\' ) );
		$relative = strtolower( str_replace( '_', '-', $relative ) );
		$file     = RTSP_PLUGIN_DIR . 'includes/class-' . $relative . '.php';

		if ( is_readable( $file ) ) {
			require_once $file;
		}
	}
);

/**
 * Boot the plugin once all plugins are loaded.
 *
 * @return void
 */
function bootstrap() {
	Plugin::instance()->init();
}
add_action( 'plugins_loaded', __NAMESPACE__ . '\\bootstrap' );

/**
 * Activation handler: set sensible default options.
 *
 * @return void
 */
function activate() {
	require_once RTSP_PLUGIN_DIR . 'includes/class-settings.php';
	Settings::maybe_set_defaults();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, __NAMESPACE__ . '\\activate' );

/**
 * Deactivation handler.
 *
 * @return void
 */
function deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, __NAMESPACE__ . '\\deactivate' );
