<?php
/**
 * Block editor integration.
 *
 * @since      1.8.0
 * @package    WP Last Modified Info
 * @subpackage Wplmi\Core\Backend
 * @author     Sayan Datta <iamsayan@protonmail.com>
 */

namespace Wplmi\Core\Backend;

use Wplmi\Helpers\Hooker;
use Wplmi\Base\BaseController;
use Wplmi\Helpers\HelperFunctions;

defined( 'ABSPATH' ) || exit;

/**
 * Block Editor class.
 */
class BlockEditor extends BaseController
{
	use Hooker;
    use HelperFunctions;

	/**
	 * Register functions.
	 */
	public function register() {
		$this->filter( 'register_post_type_args', 'post_type_args', 9999, 2 );
		$this->action( 'init', 'register_meta' );
		$this->action( 'rest_api_init', 'init_rest_api' );
		$this->action( 'enqueue_block_editor_assets', 'assets' );

		// WordPress 7.2+: the Modified row of the post summary, under the publish date.
		$this->action( 'init', 'register_entity_field_module' );
		$this->action( 'init', 'add_view_config_filters', 9999 );
		$this->action( 'wp_entity_fields_api_init', 'register_entity_field' );

		// AIOSEO Integration
		$this->action( 'init', 'filter_aioseo' );

		// Rank Math Integration
		$this->filter( 'rank_math/lock_modified_date', 'filter_rank_math' );
	}

	/**
	 * Add `custom-fields` support to REST-enabled post types that lack it.
	 *
	 * @param array  $args      Post type data
	 * @param string $post_type Post type name
	 *
	 * @return array $args Post type data
	 */
	public function post_type_args( $args, $post_type = '' ) {
		if ( ! $this->do_filter( 'enable_custom_fields_support', true, $post_type ) ) {
			return $args;
		}

		// `supports => false` means no features at all: leave it.
		if ( empty( $args['show_in_rest'] ) || ( isset( $args['supports'] ) && false === $args['supports'] ) ) {
			return $this->do_filter( 'post_type_args', $args, $post_type );
		}

		$supports = isset( $args['supports'] ) ? (array) $args['supports'] : [];

		// WordPress adds its default features (title, editor) only when `supports`
		// is empty. Adding custom-fields to an empty list removed them, so the post
		// type lost its title, its content box and the block editor.
		if ( empty( $supports ) ) {
			$supports = [ 'title', 'editor' ];
		}

		// Features can be listed as values or as keys with arguments.
		if ( ! in_array( 'custom-fields', $supports, true ) && ! array_key_exists( 'custom-fields', $supports ) ) {
			$supports[] = 'custom-fields';
		}

		$args['supports'] = $supports;

		return $this->do_filter( 'post_type_args', $args, $post_type );
	}

	/**
	 * Register meta fields.
	 */
	public function register_meta() {
		$meta_keys = [ '_lmt_disableupdate', '_lmt_disable' ];

		foreach ( $meta_keys as $key ) {
			register_meta( 'post', $key, [
				'show_in_rest'      => true,
				'type'              => 'string',
				'single'            => true,
				'sanitize_callback' => function ( $value ) {
					return 'yes' === $value ? 'yes' : 'no';
				},
				'auth_callback'     => function ( $allowed, $meta_key, $object_id ) {
					// Only users who can edit this particular post may change its flags.
					return $object_id ? current_user_can( 'edit_post', $object_id ) : current_user_can( 'edit_posts' );
				},
			] );
		}
	}

	/**
	 * Register rest api.
	 */
	public function init_rest_api() {
		foreach ( get_post_types( [ 'show_in_rest' => true ] ) as $post_type ) {
			$this->filter( "rest_pre_insert_$post_type", 'modified_params', 99, 2 );
			$this->action( "rest_after_insert_$post_type", 'update_modified_author', 10, 3 );
		}
	}

	/**
	 * Record the user who saved the post through the REST API (the block editor).
	 *
	 * WordPress updates `_edit_last` ("last modified by") only for classic saves:
	 * edit_post(), quick and bulk edit, and revision restores. Block editor saves
	 * go through REST and keep the previous editor, unless a legacy meta box
	 * happens to trigger a second, classic request. That made the modified
	 * author wrong on some posts and right on others.
	 *
	 * @since 1.9.7
	 * @param \WP_Post         $post     Saved post.
	 * @param \WP_REST_Request $request  Request.
	 * @param bool             $creating Whether the post was just created.
	 */
	public function update_modified_author( $post, $request, $creating ) {
		$user_id = get_current_user_id();
		if ( ! $user_id || ! $post instanceof \WP_Post || ! current_user_can( 'edit_post', $post->ID ) ) {
			return;
		}

		if ( ! $this->do_filter( 'update_modified_author', true, $post, $request, $creating ) ) {
			return;
		}

		if ( (int) $this->get_meta( $post->ID, '_edit_last' ) !== $user_id ) {
			$this->update_meta( $post->ID, '_edit_last', $user_id );
		}
	}

	/**
	 * Append required parameters to REST call.
	 *
	 * @param \stdClass        $prepared_post An object representing a single post prepared for inserting or updating the database.
	 * @param \WP_REST_Request $request Request object.
	 * @return \stdClass $prepared_post Resulting post object.
	 */
	public function modified_params( $prepared_post, $request ) {
		// Only for updates of an existing post (PUT, PATCH or POST to /posts/<id>).
		if ( empty( $prepared_post->ID ) || ! in_array( $request->get_method(), [ 'PUT', 'PATCH', 'POST' ], true ) ) {
			return $prepared_post;
		}

		$params = $request->get_params();

		if ( isset( $params['modified'] ) && is_string( $params['modified'] ) ) {
			// Clients that send the whole post back (wp.api, sync tools) include the
			// `modified` they read: the same date is not a chosen one, or the date
			// would never move again. The block editor sends it only when changed.
			$modified = sanitize_text_field( $params['modified'] );
			$dates    = rest_get_date_with_gmt( $modified );
			if ( empty( $dates[0] ) || get_post_field( 'post_modified', $prepared_post->ID, 'raw' ) !== $dates[0] ) {
				$prepared_post->wplmi_modified_rest = $modified;
			}
		}

		if ( isset( $params['meta']['_lmt_disableupdate'] ) ) {
			$prepared_post->wplmi_lockmodifiedupdate = 'yes' === $params['meta']['_lmt_disableupdate'] ? 'yes' : 'no';
		}

		return $prepared_post;
	}

	/**
	 * Enqueue Block Editor assets.
	 */
	public function assets() {
		global $post, $wp_version;

		// The control is built for WordPress 5.8 and newer (with fallbacks up to 6.6).
		if ( version_compare( $wp_version, '5.8', '<' ) ) {
			return;
		}

		if ( ! $post instanceof \WP_Post ) {
			return; // load assets only in post edit screen.
		}

		// Only where the date is saved (not on orders, for example).
		if ( ! $this->manages_post_type( $post->post_type ) ) {
			return;
		}

		$asset_path = $this->plugin_path . 'assets/block-editor/build/index.asset.php';
		if ( ! file_exists( $asset_path ) ) {
			return; // assets are not built (e.g. a development checkout).
		}

		$asset_file = include $asset_path;

		wp_enqueue_style( 'wplmi-block-editor', $this->plugin_url . 'assets/block-editor/build/style-index.css', [], $asset_file['version'] );
		$dependencies = $asset_file['dependencies'];
		if ( version_compare( $wp_version, '6.6', '<' ) ) {
			// Before 6.6 the control's slot comes from wp-edit-post; load it first.
			$dependencies[] = 'wp-edit-post';
		}

		wp_enqueue_script( 'wplmi-block-editor', $this->plugin_url . 'assets/block-editor/build/index.js', $dependencies, $asset_file['version'], true );
		wp_localize_script( 'wplmi-block-editor', 'wplmiBlockEditor', [
			'postTypes'     => $this->get_list( 'lmt_custom_post_types_list', [ 'post' ] ),
			'isEnabled'     => $this->is_enabled( 'enable_last_modified_cb' ),
			// The lock and hide checkboxes are post meta, saved through the REST API
			// only when the post type supports custom fields.
			'metaSupported' => post_type_supports( $post->post_type, 'custom-fields' ),
			// The post summary shows the `modified` field (WordPress 7.2+), so the
			// script does not add its own row at the end of the panel.
			'entityField'   => $this->shows_entity_field( $post->post_type ),
		] );

		// The blocks get their translations from block.json; this script needs it done here.
		if ( function_exists( 'wp_set_script_translations' ) ) {
			wp_set_script_translations( 'wplmi-block-editor', 'wp-last-modified-info' );
		}
	}

	/**
	 * Post types that get the `modified` field in the post summary.
	 *
	 * The Entity Fields API of WordPress 7.2 lets plugins add rows to the post
	 * summary, drawn like the core ones. Earlier versions get the row added
	 * through PluginPostStatusInfo, at the end of the panel.
	 *
	 * @since 1.9.8
	 * @return string[]
	 */
	private function entity_field_post_types() {
		if ( ! function_exists( 'wp_register_entity_fields' ) ) {
			return [];
		}

		// Media and the design post types have forms of their own.
		$skip = [ 'attachment', 'wp_block', 'wp_template', 'wp_template_part', 'wp_navigation', 'wp_global_styles', 'wp_font_family', 'wp_font_face' ];

		$post_types = [];
		foreach ( get_post_types( [ 'show_in_rest' => true ] ) as $post_type ) {
			if ( in_array( $post_type, $skip, true ) || ! $this->manages_post_type( $post_type ) ) {
				continue;
			}
			if ( $this->do_filter( 'post_summary_field', true, $post_type ) ) {
				$post_types[] = $post_type;
			}
		}

		return $post_types;
	}

	/**
	 * Register the script module with the JavaScript parts of the field.
	 *
	 * @since 1.9.8
	 */
	public function register_entity_field_module() {
		if ( ! function_exists( 'wp_register_entity_fields' ) || ! function_exists( 'wp_register_script_module' ) ) {
			return;
		}

		wp_register_script_module( '@wplmi/entity-fields', $this->plugin_url . 'assets/block-editor/entity-fields.js', [], $this->version );
	}

	/**
	 * Register the `modified` field for the post types the plugin manages.
	 *
	 * Runs on `wp_entity_fields_api_init` (WordPress 7.2+). The field edits the
	 * post's `modified` value, which the REST API passes to update_data().
	 *
	 * @since 1.9.8
	 */
	public function register_entity_field() {
		$field = [
			'id'            => 'modified',
			'type'          => 'datetime',
			'label'         => __( 'Modified', 'wp-last-modified-info' ),
			'enableSorting' => false,
			'filterBy'      => false,
		];

		foreach ( $this->entity_field_post_types() as $post_type ) {
			wp_register_entity_fields( 'wp-last-modified-info', 'postType', $post_type, [ $field ], '@wplmi/entity-fields' );
		}
	}

	/**
	 * Hook the form layout of each post type that gets the field.
	 *
	 * @since 1.9.8
	 */
	public function add_view_config_filters() {
		// The Gutenberg plugin brings the same API to WordPress versions without it.
		if ( function_exists( 'wp_get_entity_view_config_hook_name' ) ) {
			$hook_name = 'wp_get_entity_view_config_hook_name';
		} elseif ( function_exists( 'gutenberg_get_entity_view_config_hook_name' ) ) {
			$hook_name = 'gutenberg_get_entity_view_config_hook_name';
		} else {
			return;
		}

		foreach ( $this->entity_field_post_types() as $post_type ) {
			// Priority 1: before core (5) and other plugins (10), which then
			// change the layout this callback gives them.
			add_filter( $hook_name( 'postType', $post_type ), [ $this, 'view_config' ], 1 );
		}
	}

	/**
	 * Put the `modified` field right after the publish date in the post summary.
	 *
	 * The view configuration can only append a new row to the end of the form,
	 * so the default list of rows is given again with the field after `date`.
	 * This runs first, while the configuration still is the default one.
	 *
	 * With the Gutenberg plugin active, the editor reads the configuration that
	 * Gutenberg builds (Gutenberg_View_Config_Data, from its own default form)
	 * instead of the core one, so each gets its own default form.
	 *
	 * @since 1.9.8
	 * @param \WP_View_Config_Data|\Gutenberg_View_Config_Data $data The view configuration of the post type.
	 * @return \WP_View_Config_Data|\Gutenberg_View_Config_Data
	 */
	public function view_config( $data ) {
		if ( $data instanceof \WP_View_Config_Data && function_exists( '_wp_get_default_posttype_form' ) ) {
			$form = _wp_get_default_posttype_form();
		} elseif ( $data instanceof \Gutenberg_View_Config_Data && function_exists( '_gutenberg_get_default_posttype_form' ) ) {
			$form = _gutenberg_get_default_posttype_form();
		} else {
			return $data;
		}

		if ( empty( $form['fields'] ) || ! is_array( $form['fields'] ) ) {
			return $data;
		}

		$row    = [
			'id'     => 'modified',
			'layout' => [ 'type' => 'panel' ],
		];
		$fields = [];
		$added  = false;
		foreach ( $form['fields'] as $field ) {
			$fields[] = $field;
			$id       = is_array( $field ) ? ( $field['id'] ?? '' ) : $field;
			if ( ! $added && 'date' === $id ) {
				$fields[] = $row;
				$added    = true;
			}
		}
		if ( ! $added ) {
			$fields[] = $row;
		}

		return $data->replace( [ 'form' => [ 'fields' => $fields ] ], 1 );
	}

	/**
	 * Whether the post summary of a post type shows the `modified` field: it is
	 * registered and still in the form after every plugin changed it.
	 *
	 * The form is read the way the editor reads it: from the Gutenberg plugin
	 * when it is active (its REST endpoint replaces the core one), else from core.
	 *
	 * @since 1.9.8
	 * @param string $post_type Post type.
	 * @return bool
	 */
	private function shows_entity_field( $post_type ) {
		if ( function_exists( 'gutenberg_get_entity_view_config' ) ) {
			$get_config = 'gutenberg_get_entity_view_config';
		} elseif ( function_exists( 'wp_get_entity_view_config' ) ) {
			$get_config = 'wp_get_entity_view_config';
		} else {
			return false;
		}

		if ( ! function_exists( 'wp_get_registered_entity_fields' ) ) {
			return false;
		}

		if ( ! in_array( 'modified', wp_list_pluck( wp_get_registered_entity_fields( 'postType', $post_type ), 'id' ), true ) ) {
			return false;
		}

		$config = $get_config( 'postType', $post_type );

		return $this->form_has_field( $config['form']['fields'] ?? [], 'modified' );
	}

	/**
	 * Whether a form layout lists a field, at any depth.
	 *
	 * @since 1.9.8
	 * @param array  $fields Form fields: ids or arrays with `id` and `children`.
	 * @param string $id     Field id.
	 * @return bool
	 */
	private function form_has_field( $fields, $id ) {
		foreach ( (array) $fields as $field ) {
			if ( $field === $id ) {
				return true;
			}
			if ( is_array( $field ) && ( ( $field['id'] ?? '' ) === $id || $this->form_has_field( $field['children'] ?? [], $id ) ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Conditional hooking for AIOSEO Plugin integration.
	 */
	public function filter_aioseo() {
		if ( ! $this->do_filter( 'sync_aioseo_modified_date_update', true ) ) {
			return;
		}

		$this->filter( 'aioseo_get_post', 'filter_post', 10, 2 );
		add_filter( 'aioseo_last_modified_date_disable', '__return_true' );
		add_filter( 'aioseo_limit_modified_date_post_types', '__return_empty_array' );
	}

	/**
	 * Filter Rank Math's lock-modified-date flag through wplmi/rank_math_lock_modified_date.
     *
     * @param bool $enabled Whether Rank Math's modified date is enabled.
     * @return bool
	 */
	public function filter_rank_math( $enabled ) {
		return $this->do_filter( 'rank_math_lock_modified_date', false, $enabled );
	}

	/**
	 * AIOSEO Plugin integration.
     *
     * @param object $post The post object.
     * @return object
	 */
	public function filter_post( $post ) {
		$post->limit_modified_date = ( 'yes' === $this->get_meta( $post->post_id, '_lmt_disableupdate' ) ) ? 1 : 0;

		return $post;
	}
}
