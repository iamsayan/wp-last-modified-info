<?php
/**
 * The Metadata and Options.
 *
 * @since      1.7.0
 * @package    WP Last Modified Info
 * @subpackage Wplmi\Helpers
 * @author     Sayan Datta <iamsayan@protonmail.com>
 */

namespace Wplmi\Helpers;

defined( 'ABSPATH' ) || exit;

/**
 * Meta & Options class.
 */
trait SettingsData
{
	/**
	 * Get meta by post id.
	 *
	 * @param int    $post_id     Post ID.
	 * @param string $key         The meta key to retrieve. If no key is provided, fetches all metadata.
	 * @param bool   $single      Whether to return a single value.
	 *
	 * @return mixed
	 */
    public function get_meta( $post_id, $key, $single = true ) {
		return \get_post_meta( $post_id, $key, $single );
	}

	/**
	 * Add new meta by post id.
	 *
	 * @param int    $post_id     Post ID.
	 * @param string $key         Metadata key.
	 * @param mixed  $value       Metadata value.
	 *
	 * @return mixed
	 */
	protected function add_meta( $post_id, $key, $value ) {
		return \add_post_meta( $post_id, $key, $value );
	}

	/**
	 * Update meta by post id.
	 *
	 * @param int    $post_id     Post ID.
	 * @param string $key         Metadata key.
	 * @param mixed  $value       Metadata value.
	 *
	 * @return mixed
	 */
	protected function update_meta( $post_id, $key, $value ) {
		return \update_post_meta( $post_id, $key, $value );
	}

	/**
	 * delete meta by post id.
	 *
	 * @param int    $post_id     Post ID.
	 * @param string $key         Metadata key.
	 * @param mixed  $value       Metadata value.
	 *
	 * @return mixed
	 */
	protected function delete_meta( $post_id, $key, $value = '' ) {
		return \delete_post_meta( $post_id, $key, $value );
	}

	/**
	 * Retrieve plugin data.
	 *
	 * @param string $key             Option key.
	 * @param mixed  $default_value   Default value
	 *
	 * @return mixed
	 */
	protected function get_data( $key, $default_value = false ) {
		$settings = get_option( 'lmt_plugin_global_settings' );

		return ( ! empty( $settings[ $key ] )) ? $settings[ $key ] : $default_value;
	}

	/**
	 * Retrieve a multi-select setting (a list of post types or archives).
	 *
	 * An empty multi-select is not sent with the form, so `get_data()` would
	 * return the default again and the user could never clear the list. The
	 * default is used only while the settings have never been saved.
	 *
	 * @since 1.9.7
	 * @param string $key           Option key.
	 * @param array  $default_value Value used before the settings are first saved.
	 *
	 * @return array
	 */
	protected function get_list( $key, array $default_value = [] ): array {
		$settings = get_option( 'lmt_plugin_global_settings' );
		if ( ! is_array( $settings ) ) {
			return $default_value;
		}

		return ! empty( $settings[ $key ] ) ? array_values( array_filter( (array) $settings[ $key ], 'is_string' ) ) : [];
	}

	/**
	 * Retrieve post meta, or a default when it is empty.
	 *
	 * @param int    $post_id       Post ID.
	 * @param string $meta_key      Meta key.
	 * @param mixed  $default_value Value returned when the meta is empty.
	 * @param bool   $unserialize   Whether to run maybe_unserialize() on the value.
	 * @param bool   $single        Whether to return a single value.
	 *
	 * @return mixed
	 */
	protected function build_meta( $post_id, $meta_key, $default_value = false, $unserialize = false, $single = true ) {
		$meta = $this->get_meta( $post_id, $meta_key, $single );
		if ( $unserialize ) {
			$meta = maybe_unserialize( $meta );
		}

		return ( ! empty( $meta ) ) ? $meta : $default_value;
	}
}
