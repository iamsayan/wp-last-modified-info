<?php
/**
 * Deactivation.
 *
 * @since      1.7.0
 * @package    WP Last Modified Info
 * @subpackage Wplmi\Base
 * @author     Sayan Datta <iamsayan@protonmail.com>
 */

namespace Wplmi\Base;

/**
 * Deactivation class.
 */
class Deactivate
{
	/**
	 * Run plugin deactivation process.
	 */
	public static function deactivate() {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}

		delete_option( 'wplmi_plugin_dismiss_rating_notice' );
		delete_option( 'wplmi_plugin_dismiss_donate_notice' );
        delete_option( 'wplmi_plugin_no_thanks_rating_notice' );
        delete_option( 'wplmi_plugin_no_thanks_donate_notice' );
        delete_option( 'wplmi_plugin_installed_time' );
        delete_option( 'wplmi_plugin_installed_time_donate' );
		delete_option( 'wplmi_plugin_dismissed_time' );
		delete_option( 'wplmi_plugin_dismissed_time_donate' );

		// Stop the weekly plugin-info fetch and its background queue.
		wp_clear_scheduled_hook( 'wplmi/fetch_plugin_data' );
		wp_clear_scheduled_hook( 'wp_wplmi_fetch_plugin_data_cron' );
	}
}