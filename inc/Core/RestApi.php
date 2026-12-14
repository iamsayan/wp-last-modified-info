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
		// Every post type in the REST API, not only posts (pages were missing).
		$post_types = $this->do_filter( 'rest_post_types', array_values( get_post_types( [ 'show_in_rest' => true ] ) ) );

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
	 * @param object  $rest_object WP Post Object
	 * @param string  $field_name  Field Name
	 * @param string  $request     Request
	 *
	 * @return string|null
	 */
	public function rest_output( $rest_object, $field_name, $request ) {
		$author_id = $this->get_meta( $rest_object['id'], '_edit_last' );

		if ( $author_id ) {
            $last_user = get_userdata( $author_id );

			if ( $last_user && is_object( $last_user ) ) {
				return $last_user->display_name;
			}
		}
	}
}
