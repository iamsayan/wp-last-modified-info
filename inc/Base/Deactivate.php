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
	 *
	 * WordPress runs this only for a real deactivation, so there is no
	 * capability check: WP-CLI has no current user and would skip the cleanup.
	 *
	 * @param bool $network_wide Whether the plugin is deactivated for the whole network.
	 */
	public static function deactivate( $network_wide = false ) {
		if ( is_multisite() && $network_wide ) {
			$site_ids = get_sites(
				[
					'fields' => 'ids',
					'number' => 0,
				]
			);
			foreach ( $site_ids as $site_id ) {
				switch_to_blog( $site_id );
				self::clean_site();
				restore_current_blog();
			}

			return;
		}

		self::clean_site();
	}

	/**
	 * Remove the notices state and the scheduled events of the current site.
	 */
	private static function clean_site() {
		delete_option( 'wplmi_plugin_dismiss_rating_notice' );
		delete_option( 'wplmi_plugin_dismiss_donate_notice' );
        delete_option( 'wplmi_plugin_no_thanks_rating_notice' );
        delete_option( 'wplmi_plugin_no_thanks_donate_notice' );
        delete_option( 'wplmi_plugin_installed_time' );
        delete_option( 'wplmi_plugin_installed_time_donate' );
		delete_option( 'wplmi_plugin_dismissed_time' );
		delete_option( 'wplmi_plugin_dismissed_time_donate' );

		// Stop the plugin-info fetches (and the background queue used until 1.9.8).
		\Wplmi\Core\Backend\PluginsData::clear_events();
		wp_clear_scheduled_hook( 'wp_' . \Wplmi\Core\Backend\PluginsData::queue_action( get_current_blog_id() ) . '_cron' );
	}
}