<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * Deletes the plugin's options, post meta, user meta and cron events, but only
 * when "Delete Data on Uninstall" is on (checked on every site of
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
	wplmi_remove_temporary_data();
	$options = get_option( $option_name );
	if ( isset( $options['lmt_del_plugin_data_cb'] ) && $options['lmt_del_plugin_data_cb'] == 1 ) {
		wplmi_remove_plugin_data();
	}
} else {
	global $wpdb;

	$blog_ids = $wpdb->get_col( "SELECT blog_id FROM $wpdb->blogs" );
	foreach ( $blog_ids as $wp_blog_id ) {
		switch_to_blog( $wp_blog_id );
		wplmi_remove_temporary_data();
		$options = get_option( $option_name );
		if ( isset( $options['lmt_del_plugin_data_cb'] ) && $options['lmt_del_plugin_data_cb'] == 1 ) {
			wplmi_remove_plugin_data();
		}
		// Pop each switch off the stack instead of switching again.
		restore_current_blog();
	}
}

// The plugin-info background queue (stored network-wide on multisite).
wplmi_remove_queue();

/**
 * Removes what only works while the plugin is installed, whatever the
 * "Delete Data on Uninstall" setting: scheduled events and
 * temporary values. Runs once per site.
 *
 * @since 1.9.8
 */
function wplmi_remove_temporary_data() {
	global $wpdb;

	// The plugin-info background queue used until 1.9.8: each site of a network
	// had its own (main site: no suffix).
	$queue = 'wp_wplmi_fetch_plugin_data' . ( ( is_multisite() && get_current_blog_id() > 1 ) ? '_' . get_current_blog_id() : '' );
	wp_clear_scheduled_hook( 'wplmi/fetch_plugin_data' );
	// One-off fetches have arguments; wp_unschedule_hook() is WordPress 4.9+.
	if ( function_exists( 'wp_unschedule_hook' ) ) {
		wp_unschedule_hook( 'wplmi/fetch_queued_plugin_data' );
	} else {
		foreach ( (array) _get_cron_array() as $timestamp => $hooks ) {
			if ( ! empty( $hooks['wplmi/fetch_queued_plugin_data'] ) ) {
				foreach ( $hooks['wplmi/fetch_queued_plugin_data'] as $event ) {
					wp_unschedule_event( $timestamp, 'wplmi/fetch_queued_plugin_data', $event['args'] );
				}
			}
		}
	}
	delete_option( 'wplmi_plugin_api_lock' );
	delete_transient( 'wplmi_plugin_api_backoff' );
	wp_clear_scheduled_hook( $queue . '_cron' );
	delete_site_option( $queue . '_status' );
	delete_site_transient( $queue . '_process_lock' );

	// One-minute dates chosen in the block editor (wplmi_temp_date_{post ID}).
	$wpdb->query(
		$wpdb->prepare(
			"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
			$wpdb->esc_like( '_transient_wplmi_temp_date_' ) . '%',
			$wpdb->esc_like( '_transient_timeout_wplmi_temp_date_' ) . '%'
		)
	);
}

/**
 * Removes the batches, status and lock of the plugin-info background queue.
 *
 * @since 1.9.8
 */
function wplmi_remove_queue() {
	global $wpdb;

	// Batches of every site's queue: wp_wplmi_fetch_plugin_data[_{site ID}]_batch_….
	$like = $wpdb->esc_like( 'wp_wplmi_fetch_plugin_data' ) . '%' . $wpdb->esc_like( '_batch_' ) . '%';

	if ( is_multisite() ) {
		$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->sitemeta} WHERE meta_key LIKE %s", $like ) );
	} else {
		$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s", $like ) );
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
