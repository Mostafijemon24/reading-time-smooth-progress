<?php
/**
 * Asset management: script translations and conditional frontend data.
 *
 * Block view scripts and styles are enqueued automatically by WordPress from
 * each block.json (so they load only where the block is used). This class
 * handles the extra wiring that block.json cannot: JS translations for the
 * editor and a small, shared config object for the frontend progress engine.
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

		wp_localize_script(
			$handle,
			'RTSPConfig',
			array(
				'adminBarOffset' => is_admin_bar_showing() ? 32 : 0,
			)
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
			wp_set_script_translations( $handle, 'reading-time-smooth-progress', RTSP_PLUGIN_DIR . 'languages' );
		}
	}

}
