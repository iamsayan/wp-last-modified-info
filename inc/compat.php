<?php
/**
 * Fallbacks for WordPress functions newer than the oldest supported version.
 *
 * Global functions, each defined only when WordPress does not have it.
 *
 * @since   1.9.8
 * @package WP Last Modified Info
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'wp_is_uuid' ) ) {
	/**
	 * Validate a UUID (WordPress 4.9). The bundled background processing library
	 * calls it on every background run; without it WordPress 4.7 and 4.8 stop
	 * there with a fatal error.
	 *
	 * @param mixed $uuid    UUID to check.
	 * @param int   $version Optional. Specify which version of UUID to check against. Only 4 is supported.
	 * @return bool Whether the value is a valid UUID.
	 */
	function wp_is_uuid( $uuid, $version = null ) {
		if ( ! is_string( $uuid ) ) {
			return false;
		}

		if ( is_numeric( $version ) ) {
			if ( 4 !== (int) $version ) {
				return false;
			}
			$regex = '/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/';
		} else {
			$regex = '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/';
		}

		return (bool) preg_match( $regex, $uuid );
	}
}
