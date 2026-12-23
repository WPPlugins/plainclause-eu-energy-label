<?php
/**
 * Removes the plugin's options when it is deleted, if the shop opted in.
 *
 * @package PCEL
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

if ( 'yes' === get_option( 'pcel_delete_data', 'no' ) ) {
	global $wpdb;
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery -- One-off cleanup of this plugin's own options.
	$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s", $wpdb->esc_like( 'pcel_' ) . '%' ) );
}
