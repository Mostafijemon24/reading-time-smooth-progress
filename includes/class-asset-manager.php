<?php
/**
 * Asset management: editor data, script translations and the frontend engine.
 *
 * Editor scripts and block styles are registered by WordPress from each
 * block.json. This class handles the extra wiring that block.json cannot: JS
 * translations, passing the site-wide defaults to the editor, and loading the
 * frontend progress engine only where it is needed.
 *
 * @package ReadingTimeSmoothProgress
 */

namespace RTSP;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Asset_Manager
 */
class Asset_Manager {

	/**
	 * Settings instance.
	 *
	 * @var Settings
	 */
	private $settings;

	/**
	 * Script handles that need JS translations loaded.
	 *
	 * These match the auto-generated handles for block.json editorScripts,
	 * which follow the pattern {namespace}-{block-name}-editor-script.
	 *
	 * @var array<int,string>
	 */
	private $editor_script_handles = array();

	/**
	 * Constructor.
	 *
	 * @param Settings $settings Settings instance.
	 */
	public function __construct( Settings $settings ) {
		$this->settings = $settings;
	}

	/**
	 * Frontend view script handle.
	 */
	const VIEW_HANDLE = 'rtsp-progress-view';

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public function init() {
		add_action( 'wp_enqueue_scripts', array( $this, 'register_frontend' ), 1 );
		add_action( 'wp_enqueue_scripts', array( $this, 'maybe_enqueue_always' ) );
		add_action( 'enqueue_block_editor_assets', array( $this, 'add_editor_defaults' ) );
	}

	/**
	 * Register (but do not enqueue) the frontend progress engine.
	 *
	 * The script is enqueued on demand by the block render callbacks, so it
	 * only loads on pages that actually contain a progress/summary block.
	 *
	 * @return void
	 */
	public function register_frontend() {
		$handle = self::VIEW_HANDLE;

		wp_register_script(
			$handle,
			RTSP_PLUGIN_URL . 'assets/progress-view.js',
			array(),
			RTSP_VERSION,
			true
		);

		// Register the frontend stylesheet for the progress bar too.
		wp_register_style(
			$handle,
			RTSP_PLUGIN_URL . 'assets/progress-view.css',
			array(),
			RTSP_VERSION
		);
	}

	/**
	 * Load the engine on every singular view when the site owner asked for it.
	 *
	 * @return void
	 */
	public function maybe_enqueue_always() {
		if ( 'always' === $this->settings->get( 'asset_loading' ) && is_singular() ) {
			$this->enqueue_view();
		}
	}

	/**
	 * Expose the site-wide defaults to the block editor, so previews match the
	 * published output for every attribute the author has not set explicitly.
	 *
	 * @return void
	 */
	public function add_editor_defaults() {
		$data = 'window.rtspDefaults = ' . wp_json_encode( $this->settings->all() ) . ';';

		foreach ( $this->editor_script_handles as $handle ) {
			wp_add_inline_script( $handle, $data, 'before' );
		}
	}

	/**
	 * Enqueue the frontend progress engine (idempotent).
	 *
	 * @return void
	 */
	public function enqueue_view() {
		if ( ! wp_script_is( self::VIEW_HANDLE, 'registered' ) ) {
			$this->register_frontend();
		}
		wp_enqueue_script( self::VIEW_HANDLE );
		wp_enqueue_style( self::VIEW_HANDLE );
	}

	/**
	 * Register an editor script handle so its translations can be loaded.
	 *
	 * @param string $handle Script handle.
	 * @return void
	 */
	public function register_editor_script_handle( $handle ) {
		if ( $handle && ! in_array( $handle, $this->editor_script_handles, true ) ) {
			$this->editor_script_handles[] = $handle;
			wp_set_script_translations( $handle, 'nexcode-reading-time-smooth-progress-bar', RTSP_PLUGIN_DIR . 'languages' );
		}
	}
}
