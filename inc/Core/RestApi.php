<?php
/**
 * Shows last modified author name on rest output.
 *
 * @since      1.7.0
 * @package    WP Last Modified Info
 * @subpackage Wplmi\Core
 * @author     Sayan Datta <iamsayan@protonmail.com>
 */

namespace Wplmi\Core;

use Wplmi\Helpers\Hooker;
use Wplmi\Helpers\SettingsData;

defined( 'ABSPATH' ) || exit;

/**
 * Rest Api class.
 */
class RestApi
{
	use Hooker;
    use SettingsData;

	/**
	 * Register functions.
	 */
	public function register() {
		$this->action( 'rest_api_init', 'rest_init' );
	}

	/**
	 * Register Rest field.
	 */
	public function rest_init() {
		// Public post types in the REST API, not only posts (pages were missing).
		// Internal types such as templates and navigation menus are left out.
		$rest_types = get_post_types(
			[
				'show_in_rest' => true,
				'public'       => true,
			]
		);
		$post_types = $this->do_filter( 'rest_post_types', array_values( $rest_types ) );

		register_rest_field(
			(array) $post_types,
			$this->do_filter( 'modified_rest_field_name', 'modified_by' ), // field name
			[
				'get_callback' => [ $this, 'rest_output' ], // callback
				'schema'       => [
					'description' => __( 'Display name of the user who last modified the post.', 'wp-last-modified-info' ),
					'type'        => [ 'string', 'null' ],
					'context'     => [ 'view', 'edit' ],
					'readonly'    => true,
				],
			]
		);
	}

	/**
	 * Rest Api output callback
	 *
     * @since 1.7.0
     *
	 * @param array   $rest_object Prepared post data for the response.
	 * @param string  $field_name  Field Name
	 * @param \WP_REST_Request $request Request.
	 *
	 * @return string|null
	 */
	public function rest_output( $rest_object, $field_name, $request ) {
		// A request can limit the fields (`_fields`), so the ID may be missing. The
		// posts controller sets up the global post for each item it prepares.
		$post_id = isset( $rest_object['id'] ) && is_numeric( $rest_object['id'] ) ? (int) $rest_object['id'] : (int) get_the_ID();
		if ( ! $post_id ) {
			return null;
		}

		$author_id = $this->get_meta( $post_id, '_edit_last' );

		if ( $author_id ) {
            $last_user = get_userdata( $author_id );

			if ( $last_user && is_object( $last_user ) ) {
				return $last_user->display_name;
			}
		}

		return null;
	}
}
