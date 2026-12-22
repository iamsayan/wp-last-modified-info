<?php
/**
 * Plugin Tools.
 *
 * @since      1.7.0
 * @package    WP Last Modified Info
 * @subpackage Wplmi\Base
 * @author     Sayan Datta <iamsayan@protonmail.com>
 */

namespace Wplmi\Base;

use Wplmi\Helpers\Ajax;
use Wplmi\Helpers\Hooker;
use Wplmi\Helpers\HelperFunctions;

defined( 'ABSPATH' ) || exit;

/**
 * Plugin tools: settings import, export and reset, and bulk post meta actions.
 */
class PluginTools
{
	use Ajax;
    use Hooker;
    use HelperFunctions;

	/**
	 * Register functions.
	 */
	public function register() {
		$this->action( 'admin_init', 'export_settings' );
		$this->action( 'admin_init', 'import_settings' );
		$this->action( 'admin_notices', 'admin_notice' );
		$this->ajax( 'process_set_meta', 'set_meta' );
		$this->ajax( 'process_copy_data', 'copy_data' );
		$this->ajax( 'process_import_plugin_data', 'import_data' );
		$this->ajax( 'process_delete_plugin_data', 'remove_settings' );
		$this->ajax( 'process_preview', 'preview' );
	}

	/**
     * Process a settings export that generates a .json file
     */
	public function export_settings() {
		if ( empty( $_POST['wplmi_export_action'] ) || 'wplmi_export_settings' !== $_POST['wplmi_export_action'] ) {
			return;
		}

		if ( ! isset( $_POST['wplmi_export_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['wplmi_export_nonce'] ) ), 'wplmi_export_nonce' ) ) {
			return;
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$settings = get_option( 'lmt_plugin_global_settings' );
		$url = get_home_url();
		$find = [ 'http://', 'https://' ];
		$replace = '';
		$output = str_replace( $find, $replace, $url );

		ignore_user_abort( true );
		nocache_headers();
		header( 'Content-Type: application/json; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=' . sanitize_file_name( str_replace( [ '/', ':' ], '-', $output ) . '-wplmi-export-' . current_time( 'm-d-Y' ) . '.json' ) );
		header( "Expires: 0" );

		echo wp_json_encode( $settings );
		exit;
	}

	/**
     * Process a settings import from a json file
     */
	public function import_settings() {
		if ( empty( $_POST['wplmi_import_action'] ) || 'wplmi_import_settings' !== $_POST['wplmi_import_action'] ) {
			return;
		}

		if ( ! isset( $_POST['wplmi_import_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['wplmi_import_nonce'] ) ), 'wplmi_import_nonce' ) ) {
			return;
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$invalid_file = sprintf( '<strong>%s</strong>: %s',
			esc_html__( 'Settings import failed', 'wp-last-modified-info' ),
			esc_html__( 'Please upload a valid .json file to import settings in this website.', 'wp-last-modified-info' )
		);

		$extension      = explode( '.', sanitize_text_field( $_FILES['import_file']['name'] ?? '' ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotValidated
		$file_extension = strtolower( (string) end( $extension ) );
		if ( 'json' !== $file_extension ) {
			wp_die( $invalid_file ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}

		$import_file = sanitize_text_field( $_FILES['import_file']['tmp_name'] ?? '' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotValidated
		if ( empty( $import_file ) || ! is_uploaded_file( $import_file ) ) {
			wp_die( sprintf( '<strong>%s</strong>: %s', // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				esc_html__( 'Settings import failed', 'wp-last-modified-info' ),
				esc_html__( 'Please upload a file to import.', 'wp-last-modified-info' )
			) );
		}

		// Retrieve the settings from the file as an associative array (nested
		// objects must become arrays too, which a plain `(array)` cast does not do).
		if ( ! $this->save_imported_settings( (string) file_get_contents( $import_file ) ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
			wp_die( $invalid_file ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}

		wp_safe_redirect( add_query_arg( 'page', 'wp-last-modified-info', admin_url( 'options-general.php' ) ) );
		exit;
	}

	/**
     * Process post meta data update
     */
	public function set_meta() {
		// security check
		$this->verify_nonce();
		$this->check_capability();

		if ( ! isset( $_POST['action_type'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$this->error();
		}

		$action = sanitize_text_field( wp_unslash( $_POST['action_type'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$value = ( $action == 'check' ) ? 'yes' : 'no';

		// Large sites: a query per post timed out halfway and left some posts locked
		// and others not. Work in chunks with two queries each instead.
		$page = 1;
		do {
			$ids = get_posts( [
				// Every type that shows the lock, also private ones and variations.
				'post_type'        => $this->lockable_post_types(),
				'post_status'      => [ 'publish', 'draft', 'pending', 'future', 'private' ],
				'fields'           => 'ids',
				'posts_per_page'   => 500,
				'orderby'          => 'ID',
				'order'            => 'ASC',
				'paged'            => $page++,
				'no_found_rows'    => true,
			] );

			if ( ! empty( $ids ) ) {
				$this->set_lock( array_map( 'intval', $ids ), $value );
			}
		} while ( count( $ids ) === 500 );

		$this->success( [
			'reload' => false,
		] );
	}

	/**
	 * Set "Lock Modified Date" on many posts with two queries.
	 *
	 * @since 1.9.8
	 * @param int[]  $ids   Post IDs.
	 * @param string $value 'yes' or 'no'.
	 */
	private function set_lock( array $ids, $value ) {
		global $wpdb;

		$in = implode( ',', $ids ); // integers only

		// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery
		$wpdb->query( $wpdb->prepare( "UPDATE {$wpdb->postmeta} SET meta_value = %s WHERE meta_key = '_lmt_disableupdate' AND post_id IN ($in)", $value ) );
		$wpdb->query( $wpdb->prepare(
			"INSERT INTO {$wpdb->postmeta} (post_id, meta_key, meta_value)
			SELECT p.ID, '_lmt_disableupdate', %s FROM {$wpdb->posts} p
			WHERE p.ID IN ($in) AND NOT EXISTS (
				SELECT 1 FROM {$wpdb->postmeta} m WHERE m.post_id = p.ID AND m.meta_key = '_lmt_disableupdate'
			)",
			$value
		) );
		// phpcs:enable

		foreach ( $ids as $id ) {
			wp_cache_delete( $id, 'post_meta' );
		}
	}

	/**
     * Process a settings export from ajax request
     */
	public function copy_data() {
		// security check
		$this->verify_nonce();
		$this->check_capability();

		$option = get_option( 'lmt_plugin_global_settings' );

		$this->success( [
			'elements' => wp_json_encode( $option ),
		] );
	}

	/**
	 * The settings screen preview, refreshed after the settings are saved.
	 *
	 * @since 1.9.8
	 */
	public function preview() {
		$this->verify_nonce();
		$this->check_capability();

		$preview = new \Wplmi\Pages\Preview();
		$data    = $preview->data();

		$this->success( [
			'display'  => $preview->stage( 'display', $data ),
			'template' => $preview->stage( 'template', $data ),
			'source'   => $preview->source( $data ),
		] );
	}

	/**
     * Process a settings import from ajax request
     */
	public function import_data() {
		// security check
		$this->verify_nonce();
		$this->check_capability();

		$data = isset( $_REQUEST['settings_data'] ) ? wp_unslash( $_REQUEST['settings_data'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

		// Report invalid data instead of answering "success" without importing anything.
		if ( ! is_string( $data ) || ! $this->save_imported_settings( $data ) ) {
			$this->error( __( 'Settings import failed: the data is not valid plugin settings.', 'wp-last-modified-info' ) );
		}

		$this->success();
	}

	/**
	 * Decode, sanitize and save imported settings (shared by the file upload and
	 * the paste box). Imported values go through the same sanitizer as the
	 * settings form, which the file import used to skip because it runs on
	 * `admin_init` before the setting is registered.
	 *
	 * @since 1.9.7
	 * @param string $json Settings exported by this plugin.
	 * @return bool Whether the settings were saved.
	 */
	private function save_imported_settings( $json ) {
		$settings = json_decode( $json, true );
		if ( ! is_array( $settings ) || empty( $settings ) ) {
			return false;
		}

		$settings = ( new \Wplmi\Pages\Dashboard() )->sanitizeOutput( $settings );
		if ( empty( $settings ) ) {
			return false;
		}

		update_option( 'lmt_plugin_global_settings', $settings, false );

		// set temporary transient for admin notice
		set_transient( 'wplmi_import_db_done', true );

		return true;
	}

	/**
     * Process reset plugin settings
     */
	public function remove_settings() {
    	// security check
		$this->verify_nonce();
		$this->check_capability();

		// Reset the settings only. Each post's "Lock Modified Date" and "Hide on
		// Frontend" choices are content decisions, not settings: they used to be
		// deleted here too, which the warning on the Tools tab did not say and
		// which could not be undone. Uninstall still removes them when the
		// "Delete Data on Uninstall" setting is on.
		delete_option( 'lmt_plugin_global_settings' );
		delete_option( 'lmt_dashboard_widget_options' );
		delete_option( 'wplmi_plugin_api_data' ); // cached wordpress.org data, fetched again

		// Leftovers of older versions and the one-shot bulk edit flag.
		delete_post_meta_by_key( 'wplmi_shortcode' );
		delete_post_meta_by_key( 'wplmi_temp_date' );
		delete_post_meta_by_key( 'wplmi_bulk_update_datetime' );

		$this->success( [
			'reload' => true,
		] );
	}

	/**
	 * Stop the request unless the current user can manage the plugin settings.
	 */
	private function check_capability() {
		if ( ! current_user_can( 'manage_options' ) ) {
			$this->error( __( 'Error: You are not allowed to perform this action.', 'wp-last-modified-info' ) );
		}
	}

	/**
     * Show the settings import notice.
     */
	public function admin_notice() {
    	if ( get_transient( 'wplmi_import_db_done' ) !== false ) { ?>
			<div class="notice notice-success is-dismissible"><p><strong><?php esc_html_e( 'Success! Plugin Settings has been imported successfully.', 'wp-last-modified-info' ); ?></strong></p></div><?php
		    delete_transient( 'wplmi_import_db_done' );
	    }
	}
}
