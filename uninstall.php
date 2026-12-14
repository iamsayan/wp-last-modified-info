<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * Deletes the plugin's options, post meta, user meta and cron events, but only
 * when "Delete Plugin Data upon Uninstallation" is on (checked on every site of
 * a multisite network).
 *
 * @since    1.8.8
 * @package  WP Last Modified Info
 */

// If uninstall not called from WordPress, then exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

$option_name = 'lmt_plugin_global_settings';
if ( ! is_multisite() ) {
	$options = get_option( $option_name );
	if ( isset( $options['lmt_del_plugin_data_cb'] ) && $options['lmt_del_plugin_data_cb'] == 1 ) {
		wplmi_remove_plugin_data();
	}
} else {
	global $wpdb;

	$blog_ids = $wpdb->get_col( "SELECT blog_id FROM $wpdb->blogs" );
	foreach ( $blog_ids as $wp_blog_id ) {
		switch_to_blog( $wp_blog_id );
		$options = get_option( $option_name );
		if ( isset( $options['lmt_del_plugin_data_cb'] ) && $options['lmt_del_plugin_data_cb'] == 1 ) {
			wplmi_remove_plugin_data();
		}
		// Pop each switch off the stack instead of switching again.
		restore_current_blog();
	}
}

/**
 * Removes ALL plugin data
 *
 * @since 1.8.8
 */
function wplmi_remove_plugin_data() {
	// Remove options.
	delete_option( 'lmt_plugin_global_settings' );
	delete_option( 'wplmi_site_global_update_info' );
	delete_option( 'lmt_dashboard_widget_options' );
	delete_option( 'wplmi_plugin_api_data' );
	delete_option( 'wplmi_plugin_dismiss_rating_notice' );
	delete_option( 'wplmi_plugin_dismiss_donate_notice' );
	delete_option( 'wplmi_plugin_no_thanks_rating_notice' );
	delete_option( 'wplmi_plugin_no_thanks_donate_notice' );
	delete_option( 'wplmi_plugin_installed_time' );
	delete_option( 'wplmi_plugin_dismissed_time' );
	delete_option( 'wplmi_plugin_dismissed_time_donate' );

	// Remove scheduled events.
	wp_clear_scheduled_hook( 'wplmi/fetch_plugin_data' );
	wp_clear_scheduled_hook( 'wp_wplmi_fetch_plugin_data_cron' );

	// Remove post meta.
	delete_post_meta_by_key( '_lmt_disable' );
	delete_post_meta_by_key( '_lmt_disableupdate' );
	delete_post_meta_by_key( '_wplmi_last_modified' );
	delete_post_meta_by_key( 'wp_last_modified_info' );
	delete_post_meta_by_key( 'wplmi_shortcode' );
	delete_post_meta_by_key( 'wplmi_temp_date' );
	delete_post_meta_by_key( 'wplmi_bulk_update_datetime' );

	// Remove user meta (shared by all sites on a network, so single sites only).
	if ( ! is_multisite() ) {
		delete_metadata( 'user', 0, 'profile_last_modified', '', true );
	}
}
