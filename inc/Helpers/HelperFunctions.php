<?php
/**
 * Helper functions.
 *
 * @since      1.7.0
 * @package    WP Last Modified Info
 * @subpackage Wplmi\Helpers
 * @author     Sayan Datta <iamsayan@protonmail.com>
 */

namespace Wplmi\Helpers;

defined( 'ABSPATH' ) || exit;

/**
 * Meta & Option class.
 */
trait HelperFunctions
{
	use SettingsData;

	/**
	 * Get all registered public post types.
	 *
	 * @param bool $post_type_public Public type True or False.
	 * @return array
	 */
	protected function get_post_types( bool $post_type_public = true ): array {
		$post_types = get_post_types( [ 'public' => $post_type_public ], 'objects' );
		$data = [];
		foreach ( $post_types as $post_type ) {
			if ( ! is_object( $post_type ) ) {
			    continue;
			}

			if ( isset( $post_type->labels ) ) {
				$label = $post_type->labels->name ? $post_type->labels->name : $post_type->name;
			} else {
				$label = $post_type->name;
			}

			// Skip media and Elementor templates by name: labels are translated (e.g. "Medien").
			if ( in_array( $post_type->name, [ 'attachment', 'elementor_library' ], true ) ) {
				continue;
			}

			$data[ $post_type->name ] = $label;
		}

		return $data;
	}

	/**
	 * Post Modified time wrapper function.
	 *
	 * @param string     $format Date Format.
	 * @param object|int $post
	 *
	 * @return string|false Formatted modified date, or false if the post does not exist.
	 */
	protected function get_modified_date( $format = '', $post = null ) {
		$post = get_post( $post );

        if ( ! $post ) {
            $the_time = false;
        } else {
            $_format = ! empty( $format ) ? $format : get_option( 'date_format' );

            $the_time = get_post_modified_time( $_format, false, $post, true );
		}

		return $the_time;
	}

	/**
	 * Whether the plugin saves and locks the modified date of a post type.
	 *
	 * Every post type with an admin screen (where the plugin shows its date and
	 * lock controls) plus WooCommerce variations, whose date the plugin restores
	 * after stock changes. Not revisions, menus, the oEmbed cache, Customizer
	 * changesets or orders.
	 *
	 * @since 1.9.8
	 * @param string $post_type Post type name.
	 * @return bool
	 */
	protected function manages_post_type( $post_type ) {
		$object = get_post_type_object( (string) $post_type );
		if ( ! $object || 'revision' === $object->name ) {
			return false;
		}

		if ( in_array( $object->name, [ 'shop_order', 'shop_order_refund', 'shop_order_placehold', 'shop_subscription' ], true ) ) {
			return false;
		}

		$managed = ! empty( $object->show_ui ) || 'product_variation' === $object->name;

		return (bool) $this->do_filter( 'manages_post_type', $managed, $object->name );
	}

	/**
	 * Post types whose posts can be locked: managed types (manages_post_type()),
	 * which include private types with an admin screen and WooCommerce
	 * variations, but not WordPress's own types other than posts and pages
	 * (media, patterns, navigation menus, templates).
	 *
	 * @since 1.9.10
	 * @return string[]
	 */
	protected function lockable_post_types() {
		$types = [];
		foreach ( get_post_types( [], 'objects' ) as $name => $object ) {
			if ( ! empty( $object->_builtin ) && ! in_array( $name, [ 'post', 'page' ], true ) ) {
				continue;
			}

			if ( $this->manages_post_type( $name ) ) {
				$types[] = $name;
			}
		}

		return $types;
	}

	/**
	 * Whether a user has published posts, so their author archive is public anyway.
	 *
	 * @since 1.9.8
	 * @param int $user_id User ID.
	 * @return bool
	 */
	protected function has_public_posts( $user_id ) {
		$user_id = (int) $user_id;
		if ( $user_id <= 0 ) {
			return false;
		}

		return count_user_posts( $user_id, array_keys( $this->get_post_types() ), true ) > 0;
	}

	/**
	 * Link for a user: their website, else their author archive if they have
	 * published posts, else an empty string.
	 *
	 * The archive address contains the user's "nicename", which is usually their
	 * login name. An editor who never published would otherwise reveal it.
	 *
	 * @since 1.9.8
	 * @param int $user_id User ID.
	 * @return string URL, not escaped.
	 */
	protected function public_author_url( $user_id ) {
		$website = (string) get_the_author_meta( 'url', $user_id );
		if ( '' !== $website ) {
			return $website;
		}

		return $this->has_public_posts( $user_id ) ? get_author_posts_url( $user_id ) : '';
	}

	/**
	 * Display name of the user who last edited a post.
	 *
	 * get_the_modified_author() accepts a post only from WordPress 6.9; before,
	 * it ignores the argument and reads the global post.
	 *
	 * @since 1.9.8
	 * @param \WP_Post|int|null $post Post.
	 * @return string Display name, or an empty string if unknown.
	 */
	protected function get_modified_author_name( $post = null ) {
		$post = get_post( $post );
		if ( ! $post ) {
			return '';
		}

		$last_id = (int) get_post_meta( $post->ID, '_edit_last', true );
		if ( ! $last_id ) {
			return '';
		}

		$last_user = get_userdata( $last_id );

		/** This filter is documented in wp-includes/author-template.php */
		return (string) apply_filters( 'the_modified_author', $last_user ? $last_user->display_name : '' );
	}

	/**
	 * Insert the plugins settings in proper place.
	 *
	 * @param array $fields    Default setting fields.
	 * @param integer $position  Insertion position.
	 * @param array $insert    Field.
	 * @return array
	 */
	protected function insert_settings( array $fields, int $position, array $insert ): array {
		return array_merge( array_slice( $fields, 0, $position ), $insert, array_slice( $fields, $position ) );
	}

	/**
	 * Check plugin settings if enabled
	 *
	 * @param string $name  Settings field name.
	 *
	 * @return bool
	 */
	protected function is_enabled( string $name ): bool {
		$data = $this->get_data( 'lmt_' . $name );

		return $data == 1;
	}

	/**
	 * Check plugin settings has a particular value
	 *
	 * @param string $name   Settings field name.
	 * @param mixed  $value  Value to compare (loosely).
	 *
	 * @return bool
	 */
	protected function is_equal( string $name, $value ): bool {
		$data = $this->get_data( 'lmt_' . $name );
		if ( $data && $data == $value ) {
            return true;
		}

		return false;
	}

	/**
	 * Whether the request shows the site to a visitor: any request outside
	 * wp-admin, and an admin-ajax.php request sent from a site page (themes load
	 * more posts that way). An AJAX request from an admin screen (quick edit
	 * redraws the list's Date column) or without a referer is not.
	 *
	 * @since 1.9.10
	 * @return bool
	 */
	protected function is_frontend_request() {
		if ( ! \is_admin() ) {
			return true;
		}

		if ( ! wp_doing_ajax() ) {
			return false;
		}

		$referer = wp_parse_url( (string) wp_get_raw_referer() );
		if ( empty( $referer['host'] ) ) {
			return false;
		}

		$admin = wp_parse_url( admin_url() );

		return ! ( ( $admin['host'] ?? '' ) === $referer['host'] && 0 === strpos( $referer['path'] ?? '', $admin['path'] ?? '/wp-admin/' ) );
	}

	/**
	 * Get users as an ID => display name list.
	 *
	 * @param array $args Optional. get_users() arguments.
	 * @return array
	 * @since  1.8.0
	 */
	protected function get_users( $args = [] ) {
		$options = [];
		$users = \get_users( wp_parse_args( $args, [
			'fields' => [ 'ID', 'display_name' ],
		] ) );
		foreach ( $users as $user ) {
			$options[ $user->ID ] = $user->display_name;
		}

		return $options;
    }

	/**
	 * Determines whether the current screen is an edit post screen.
	 *
	 * @since 1.8.0
	 * @return bool Whether or not the current screen is editing an existing post.
	 */
	protected function is_edit_post_screen(): bool {
		if ( ! \is_admin() ) {
			return false;
		}

		$current_screen = \get_current_screen();
		if ( ! $current_screen ) {
			return false;
		}

		return $current_screen->base === 'post' && $current_screen->action !== 'add';
	}

	/**
	 * Determines whether the current screen is a new post screen.
	 *
	 * @since 1.8.0
	 * @return bool Whether the current screen is editing a new post.
	 */
	protected function is_new_post_screen(): bool {
		if ( ! \is_admin() ) {
			return false;
		}

		$current_screen = \get_current_screen();
		if ( ! $current_screen ) {
			return false;
		}

		return $current_screen->base === 'post' && $current_screen->action === 'add';
	}

	/**
	 * Determines if we are currently editing a post with Classic editor.
	 *
	 * @since 1.8.0
	 * @return bool Whether we are currently editing a post with Classic editor.
	 */
	protected function is_classic_editor(): bool {
		if ( ! $this->is_edit_post_screen() && ! $this->is_new_post_screen() ) {
			return false;
		}

		// is_block_editor() checks that WP_Screen has the method (WordPress 5.0+).
		return ! $this->is_block_editor();
	}

	/**
	 * Determines if we are currently editing a post with Block editor.
	 *
	 * @since 1.8.0
	 * @return bool Whether we are currently editing a post with Block editor.
	 */
	protected function is_block_editor(): bool {
		if ( ! \function_exists( 'get_current_screen' ) ) {
			return false;
		}

		$screen = \get_current_screen();
		if ( $screen instanceof \WP_Screen && \method_exists( $screen, 'is_block_editor' ) && $screen->is_block_editor() ) {
			return true;
		}

		return false;
	}

	/**
	 * Determines whether the passed post type is public and shows an admin bar.
	 *
	 * @param string $post_type Post type name.
	 *
	 * @since 1.8.0
	 * @return bool Whether the post type is public and shown in the admin bar.
	 */
	protected function post_type_has_admin_bar( $post_type ): bool {
		$post_type_object = \get_post_type_object( $post_type );

		if ( empty( $post_type_object ) ) {
			return false;
		}

		return $post_type_object->public && $post_type_object->show_in_admin_bar;
	}

	/**
	 * Allow only supported PHP date() tokens + safe separators.
	 * Backslash-escaped literals are allowed (e.g. '\a\t').
	 * 
	 * @param string $format  Date format.
	 * @param string $fallback  Fallback date format.
	 * 
	 * @return string
	 */
	protected function validate_date_format( string $format, string $fallback ): string {
		// An escaped character is printed literally (`\<` gives "<"), so the format
		// could otherwise produce markup. Dates never need these characters.
		if ( preg_match( '/\\\\[<>"\'&]/', $format ) ) {
			return $fallback;
		}

		// Remove any backslash-escaped character first (treat as literal).
		$unescaped = preg_replace('/\\\\./', '', $format);

		if ( $unescaped === null ) {
			return $fallback;
		}

		$allowed_letters = 'dDjlNSwzWFmMnToYyaABgGhHisuvVeIOPTZcrLU'; 

		// Allowed separators/literals
		$allowed_seps    = ' \-_:.,/()@';

		$pattern = '/^[' . preg_quote( $allowed_letters . $allowed_seps, '/' ) . ']+$/u';

		if ( preg_match( $pattern, $unescaped ) ) {
			return $format;
		}

		return $fallback;
	}

	/**
	 * Default HTML template of the post content and the template tags.
	 *
	 * The sentence is translatable as a whole, with the dynamic tags passed in
	 * as placeholders, so translators can change the word order.
	 *
	 * @since 1.9.7
	 * @return string
	 */
	protected function default_info_template() {
		return '<p class="post-modified-info">' . sprintf(
			/* translators: 1: The %post_modified% tag (modified date), 2: Link to the author with the %author_name% tag. */
			__( 'Last Updated on %1$s by %2$s', 'wp-last-modified-info' ),
			'%post_modified%',
			'<a href="%author_url%" target="_blank" class="last-modified-author">%author_name%</a>'
		) . '</p>';
	}

	/**
	 * Link to a page of the plugin's documentation.
	 *
	 * The docs are the Markdown files in the docs/ folder of the GitHub
	 * repository. Every link the plugin shows to its docs is built here, so the
	 * address only has to change in one place.
	 *
	 * @since 1.9.7
	 * @param string $page   Docs page, relative to the docs/ folder. Empty for the home page.
	 * @param string $anchor Section of the page, without the # sign.
	 * @return string Unescaped URL.
	 */
	protected function docs_url( $page = '', $anchor = '' ) {
		$url = 'https://github.com/iamsayan/wp-last-modified-info/blob/master/docs/' . ( $page ? $page : 'README.md' );

		return $anchor ? $url . '#' . $anchor : $url;
	}

	/**
	 * Default notification e-mail subject.
	 *
	 * @since 1.9.7
	 * @return string
	 */
	protected function default_email_subject() {
		return sprintf(
			/* translators: 1: The %site_name% tag, 2: The %post_type% tag, 3: The %author_name% tag. */
			__( '[%1$s] A %2$s of %3$s has been modified on your blog.', 'wp-last-modified-info' ),
			'%site_name%',
			'%post_type%',
			'%author_name%'
		);
	}

	/**
	 * Default notification e-mail body.
	 *
	 * @since 1.9.7
	 * @return string
	 */
	protected function default_email_message() {
		return sprintf(
			/* translators: 1: The %post_type% tag, 2: The %modified_author_name% tag. */
			__( 'The following changes are made on a %1$s of your blog by %2$s', 'wp-last-modified-info' ),
			'%post_type%',
			'%modified_author_name%'
		) . "\n\n" . '<p><strong>' . sprintf(
			/* translators: %s: The %post_title% tag. */
			__( 'Post: %s', 'wp-last-modified-info' ),
			'%post_title%'
		) . '</strong></p><p>%post_diff%</p>';
	}
}
