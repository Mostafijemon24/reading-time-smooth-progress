<?php
/**
 * Uninstall handler.
 *
 * Removes plugin options. Runs only when the plugin is deleted from the admin.
 *
 * @package ReadingTimeSmoothProgress
 */

// If uninstall is not called from WordPress, exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'rtsp_settings' );

// Clean up for multisite installations.
if ( is_multisite() ) {
	global $wpdb;

	$blog_ids = $wpdb->get_col( "SELECT blog_id FROM {$wpdb->blogs}" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery

	foreach ( (array) $blog_ids as $blog_id ) {
		switch_to_blog( (int) $blog_id );
		delete_option( 'rtsp_settings' );
		restore_current_blog();
	}
}
