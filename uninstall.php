<?php
/**
 * Uninstall handler: remove plugin options (on every site of a multisite network).
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

if ( is_multisite() ) {
	foreach ( get_sites( array( 'fields' => 'ids', 'number' => 0 ) ) as $acwppm_site_id ) {
		switch_to_blog( $acwppm_site_id );
		delete_option( 'acwppm_settings' );
		restore_current_blog();
	}
} else {
	delete_option( 'acwppm_settings' );
}
