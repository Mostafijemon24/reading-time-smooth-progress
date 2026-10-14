<?php
/**
 * Tests that the blocks register correctly.
 *
 * @package ReadingTimeSmoothProgress
 */

/**
 * Class Test_Block_Registration
 */
class Test_Block_Registration extends WP_UnitTestCase {

	/**
	 * All three blocks should be registered after init.
	 */
	public function test_blocks_are_registered() {
		$registry = WP_Block_Type_Registry::get_instance();

		$this->assertTrue( $registry->is_registered( 'rtsp/reading-time' ) );
		$this->assertTrue( $registry->is_registered( 'rtsp/reading-progress' ) );
		$this->assertTrue( $registry->is_registered( 'rtsp/reading-summary' ) );
	}

	/**
	 * Blocks should be dynamic (have a render callback).
	 */
	public function test_blocks_are_dynamic() {
		$registry = WP_Block_Type_Registry::get_instance();

		foreach ( array( 'rtsp/reading-time', 'rtsp/reading-progress', 'rtsp/reading-summary' ) as $name ) {
			$type = $registry->get_registered( $name );
			$this->assertNotNull( $type );
			$this->assertTrue( is_callable( $type->render_callback ), "{$name} should have a render callback" );
		}
	}

	/**
	 * The custom block category should be registered.
	 */
	public function test_category_registered() {
		$categories = get_block_categories( get_post() );
		$slugs      = wp_list_pluck( $categories, 'slug' );

		$this->assertContains( 'reading-experience', $slugs );
	}
}
