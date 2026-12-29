<?php
/**
 * Remove the plugin's options when it is deleted.
 *
 * @package Brimly
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'brimly_studio' );
delete_option( 'brimly_credit' );
