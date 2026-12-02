<?php
/**
 * Uninstall Backdrop Post Type Manager.
 *
 * @package Backdrop_Post_Type_Manager
 */

// If uninstall is not called from ClassicPress, exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'backdrop_post_type_manager_types' );
delete_option( 'backdrop_post_type_manager_flush_rewrite_rules' );
