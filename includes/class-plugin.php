<?php
/**
 * Main plugin orchestrator.
 *
 * @package ReadingTimeSmoothProgress
 */

namespace RTSP;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Plugin
 *
 * Wires together the component classes and shared WordPress hooks.
 */
class Plugin {

	/**
	 * Singleton instance.
	 *
	 * @var Plugin|null
	 */
	private static $instance = null;

	/**
	 * Block registration component.
	 *
	 * @var Block_Registration
	 */
	public $blocks;

	/**
	 * Settings component.
	 *
	 * @var Settings
	 */
	public $settings;

	/**
	 * Asset manager component.
	 *
	 * @var Asset_Manager
	 */
	public $assets;

	/**
	 * Get the singleton instance.
	 *
	 * @return Plugin
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Private constructor (singleton).
	 */
	private function __construct() {}

	/**
	 * Initialize the plugin components and hooks.
	 *
	 * @return void
	 */
	public function init() {
		$this->settings = new Settings();
		$this->assets   = new Asset_Manager( $this->settings );
		$this->blocks   = new Block_Registration( $this->settings, $this->assets );

		$this->settings->init();
		$this->assets->init();
		$this->blocks->init();

		add_action( 'init', array( $this, 'load_textdomain' ) );
	}

	/**
	 * Load the plugin text domain for translations.
	 *
	 * @return void
	 */
	public function load_textdomain() {
		load_plugin_textdomain(
			'reading-time-smooth-progress',
			false,
			dirname( plugin_basename( RTSP_PLUGIN_FILE ) ) . '/languages'
		);
	}
}
