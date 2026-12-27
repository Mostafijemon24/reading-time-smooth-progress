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

if ( is_multisite() ) {
	$rtsp_site_ids = get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	);

	foreach ( $rtsp_site_ids as $rtsp_site_id ) {
		switch_to_blog( $rtsp_site_id );
		delete_option( 'rtsp_settings' );
		restore_current_blog();
	}
} else {
	delete_option( 'rtsp_settings' );
}
