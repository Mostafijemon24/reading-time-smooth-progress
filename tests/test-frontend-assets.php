<?php
/**
 * Tests that frontend assets load only when a progress block is present.
 *
 * @package ReadingTimeSmoothProgress
 */

/**
 * Class Test_Frontend_Assets
 */
class Test_Frontend_Assets extends WP_UnitTestCase {

	/**
	 * Register the frontend script (mirrors wp_enqueue_scripts).
	 */
	public function set_up() {
		parent::set_up();
		wp_dequeue_script( 'rtsp-progress-view' );
		\RTSP\Plugin::instance()->assets->register_frontend();
	}

	/**
	 * The view script is registered but not enqueued by default.
	 */
	public function test_view_script_registered_not_enqueued() {
		$this->assertTrue( wp_script_is( 'rtsp-progress-view', 'registered' ) );
		$this->assertFalse( wp_script_is( 'rtsp-progress-view', 'enqueued' ) );
	}

	/**
	 * Rendering a progress block enqueues the frontend engine.
	 */
	public function test_progress_render_enqueues_view() {
		$post_id         = self::factory()->post->create( array( 'post_content' => 'Some words here for context.' ) );
		$GLOBALS['post'] = get_post( $post_id );
		setup_postdata( $GLOBALS['post'] );

		do_blocks( '<!-- wp:rtsp/reading-progress /-->' );

		$this->assertTrue( wp_script_is( 'rtsp-progress-view', 'enqueued' ) );

		wp_reset_postdata();
	}

	/**
	 * Rendering only a reading-time block does NOT enqueue the view engine.
	 */
	public function test_reading_time_does_not_enqueue_view() {
		$post_id         = self::factory()->post->create( array( 'post_content' => 'Some words here for context.' ) );
		$GLOBALS['post'] = get_post( $post_id );
		setup_postdata( $GLOBALS['post'] );

		do_blocks( '<!-- wp:rtsp/reading-time /-->' );

		$this->assertFalse( wp_script_is( 'rtsp-progress-view', 'enqueued' ) );

		wp_reset_postdata();
	}

	/**
	 * The "always" setting loads the engine on singular views only.
	 */
	public function test_always_setting_enqueues_view_on_singular() {
		$post_id = self::factory()->post->create();
		$assets  = \RTSP\Plugin::instance()->assets;

		$this->go_to( get_permalink( $post_id ) );
		$assets->maybe_enqueue_always();
		$this->assertFalse( wp_script_is( 'rtsp-progress-view', 'enqueued' ) );

		update_option( 'rtsp_settings', array( 'asset_loading' => 'always' ) );
		$this->go_to( home_url( '/' ) );
		$assets->maybe_enqueue_always();
		$this->assertFalse( wp_script_is( 'rtsp-progress-view', 'enqueued' ) );

		$this->go_to( get_permalink( $post_id ) );
		$assets->maybe_enqueue_always();
		$this->assertTrue( wp_script_is( 'rtsp-progress-view', 'enqueued' ) );
	}
}
