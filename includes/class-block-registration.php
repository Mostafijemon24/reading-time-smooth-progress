<?php
/**
 * Registers the plugin's Gutenberg blocks and their render callbacks.
 *
 * @package ReadingTimeSmoothProgress
 */

namespace RTSP;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Block_Registration
 */
class Block_Registration {

	/**
	 * Settings instance.
	 *
	 * @var Settings
	 */
	private $settings;

	/**
	 * Asset manager instance.
	 *
	 * @var Asset_Manager
	 */
	private $assets;

	/**
	 * Rendered blocks helper.
	 *
	 * @var Rendered_Blocks
	 */
	private $renderer;

	/**
	 * Constructor.
	 *
	 * @param Settings      $settings Settings instance.
	 * @param Asset_Manager $assets   Asset manager instance.
	 */
	public function __construct( Settings $settings, Asset_Manager $assets ) {
		$this->settings = $settings;
		$this->assets   = $assets;
		$this->renderer = new Rendered_Blocks( $settings, new Reading_Time_Calculator(), $assets );
	}

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public function init() {
		add_action( 'init', array( $this, 'register_blocks' ) );
		add_filter( 'block_categories_all', array( $this, 'register_category' ), 10, 1 );
	}

	/**
	 * Add a dedicated block category for discoverability.
	 *
	 * @param array<int,array<string,mixed>> $categories Existing categories.
	 * @return array<int,array<string,mixed>>
	 */
	public function register_category( $categories ) {
		return array_merge(
			array(
				array(
					'slug'  => 'reading-experience',
					'title' => __( 'Reading Experience', 'nexcode-reading-time-smooth-progress-bar' ),
					'icon'  => null,
				),
			),
			$categories
		);
	}

	/**
	 * Register each block from its compiled build directory.
	 *
	 * @return void
	 */
	public function register_blocks() {
		$build_dir = RTSP_PLUGIN_DIR . 'build/blocks/';

		$blocks = array(
			'reading-time'     => array( $this->renderer, 'render_reading_time' ),
			'reading-progress' => array( $this->renderer, 'render_reading_progress' ),
			'reading-summary'  => array( $this->renderer, 'render_reading_summary' ),
		);

		foreach ( $blocks as $name => $render_callback ) {
			$metadata_dir = $build_dir . $name;

			if ( ! is_dir( $metadata_dir ) || ! is_readable( $metadata_dir . '/block.json' ) ) {
				continue;
			}

			$block_type = register_block_type(
				$metadata_dir,
				array(
					'render_callback' => $render_callback,
				)
			);

			if ( $block_type && ! empty( $block_type->editor_script_handles ) ) {
				foreach ( $block_type->editor_script_handles as $handle ) {
					$this->assets->register_editor_script_handle( $handle );
				}
			}
		}
	}
}
