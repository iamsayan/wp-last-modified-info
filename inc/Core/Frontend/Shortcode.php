<?php
/**
 * Show modified info using shortcode.
 *
 * @since      1.7.0
 * @package    WP Last Modified Info
 * @subpackage Wplmi\Core\Frontend
 * @author     Sayan Datta <iamsayan@protonmail.com>
 */

namespace Wplmi\Core\Frontend;

use Wplmi\Core\Frontend\PostView;

defined( 'ABSPATH' ) || exit;

/**
 * Shortcode class.
 */
class Shortcode extends PostView
{
	/**
	 * Register shortcodes.
	 */
	public function register() {
		add_shortcode( 'lmt-post-modified-info', [ $this, 'render' ] );
		add_shortcode( 'lmt-page-modified-info', [ $this, 'render' ] );
		add_shortcode( 'lmt-template-tags', [ $this, 'render_template_tags' ] );
		add_shortcode( 'lmt-site-modified-info', [ $this, 'render_global' ] );
	}

	/**
	 * Renders the shortcode output for post and page modified info.
     *
	 * @param array $atts Shortcode attributes.
	 * @return string Shortcode output.
	 */
	public function render( $atts ) {
		$atts_raw = (array) $atts;
		// The post the shortcode is in. There is none in a widget or a template
		// part on a 404 or empty search page: then only an `id` can name a post.
		$post = get_post();
		if ( ! $post instanceof \WP_Post ) {
			$post = null;
			if ( empty( $atts_raw['id'] ) ) {
				return '';
			}
		}

		if ( ! $this->is_enabled( 'enable_last_modified_cb' ) ) {
			return '';
		}

		$default_format = get_option( 'date_format' );
		$atts = shortcode_atts( [
			'id'           => $post ? $post->ID : 0,
			'template'     => $this->get_data( 'lmt_last_modified_info_template', $this->default_info_template() ),
			'date_format'  => $this->get_data( 'lmt_date_time_format', $default_format ),
			'date_type'    => $this->get_data( 'lmt_last_modified_format_post', 'default' ),
			'schema'       => $this->get_data( 'lmt_enable_jsonld_markup_cb', 'disable' ),
			'author_id'    => 0,
			'hide_archive' => '',
			'filter_ids'   => '',
			'gap'          => (int) $this->get_data( 'lmt_gap_on_post', 0 ),
		], $atts, 'lmt-post-modified-info' );

		$_post = get_post( absint( $atts['id'] ) );
		if ( ! $_post ) {
			return '';
		}

		// Any author can type this shortcode, so `id` must not reveal a post the
		// visitor cannot read (a private post or someone else's draft).
		if ( ( ! $post || $_post->ID !== $post->ID ) && ! $this->is_public_post( $_post ) && ! current_user_can( 'read_post', $_post->ID ) ) {
			return '';
		}

		// Resolve the author from the post being displayed (which may differ from the
		// current post when the `id` attribute is used).
		// author_id may name only a user whose details are public anyway (who has
		// published posts), unless the post's author may see all users: an author
		// could otherwise show any user's name and login-based archive address.
		$author_id = absint( $atts['author_id'] );
		if ( $author_id && ! $this->has_public_posts( $author_id ) && ! user_can( (int) $_post->post_author, 'list_users' ) ) {
			$author_id = 0;
		}
		if ( ! $author_id ) {
			$author_id = $this->get_author_id( $_post->ID, 'show_author_cb', 'lmt_show_author_list' );
		}

		if ( $atts['hide_archive'] !== '' ) {
			foreach ( array_map( 'trim', explode( ',', $atts['hide_archive'] ) ) as $callback ) {
				if ( $this->is_archive_page( $callback ) ) {
					return '';
				}
			}
		}

		// Hide the output on the listed post IDs.
		if ( $atts['filter_ids'] !== '' && is_singular() ) {
			$filter_ids = array_filter( array_map( 'absint', explode( ',', $atts['filter_ids'] ) ) );
			if ( in_array( (int) get_queried_object_id(), $filter_ids, true ) ) {
				return '';
			}
		}

		$template = (string) $atts['template'];
		if ( $template === '' ) {
			return '';
		}

		// The `template` and `author_id` attributes come from the post's author.
		// Only authors who can see every user's email may print one, so a
		// contributor cannot use %author_email% (in their own template, or in the
		// site template with `author_id`) to read other users' addresses.
		$author_input = isset( $atts_raw['template'] ) || ! empty( $atts_raw['author_id'] );
		// Without a post around the shortcode its writer is unknown: no e-mail.
		if ( $author_input && false !== strpos( $template, '%author_email%' ) && ( ! $post || ! user_can( (int) $post->post_author, 'list_users' ) ) ) {
			$template = str_replace( '%author_email%', '', $template );
		}

		if ( ! $this->is_past_gap( $_post, (int) $atts['gap'] ) ) {
			return '';
		}

		$date_type = $this->do_filter( 'post_datetime_type', $atts['date_type'], $_post->ID );

		$format = '';
		if ( 'default' === $date_type ) {
			$format = $this->do_filter( 'post_datetime_format', $this->validate_date_format( (string) $atts['date_format'], $default_format ), $_post->ID );
		}

		$timestamp = $this->do_filter( 'post_formatted_date', $this->format_modified( $_post, $date_type, $format ), $_post->ID );

		$schema = in_array( $atts['schema'], [ 'enable', 'inline', 'comp_mode', 'disable' ], true ) ? $atts['schema'] : null;
		$output = $this->generate( $template, $_post->ID, $timestamp, $author_id, $schema );

		return $this->wrapper( $output, $_post->ID, true, false, 'sc' );
	}

	/**
	 * Render the [lmt-template-tags] shortcode.
	 *
	 * @since v1.7.1
	 * @param array $atts Shortcode attributes.
	 * @return string Shortcode output.
	 */
	public function render_template_tags( $atts ) {
		$atts = shortcode_atts( [
			'escape'    => false,
			'only_date' => false,
		], $atts, 'lmt-template-tags' );

		// Shortcode attributes are strings, so escape="false" must not count as true.
		return (string) get_the_last_modified_info( wp_validate_boolean( $atts['escape'] ), wp_validate_boolean( $atts['only_date'] ) );
	}

	/**
	 * Renders the shortcode output for global site modified info.
     *
	 * @param array $atts Shortcode attributes.
	 * @return string Shortcode output.
	 */
	public function render_global( $atts ) {
		$option = get_option( 'wplmi_site_global_update_info' );
		if ( ! is_numeric( $option ) ) {
			return '';
		}

		$default_format = get_option( 'date_format' ) . ' @ ' . get_option( 'time_format' );
		$atts = shortcode_atts( [
			'format' => $default_format,
		], $atts, 'lmt-site-modified-info' );

		$format = $this->validate_date_format( (string) $atts['format'], $default_format );

		return esc_html( date_i18n( $format, (int) $option ) );
	}

	/**
	 * Whether anyone may read a post: published and of a public post type.
	 *
	 * is_post_publicly_viewable() needs WordPress 5.7; the plugin supports 4.7.
	 *
	 * @since 1.9.8
	 * @param \WP_Post $post Post.
	 * @return bool
	 */
	private function is_public_post( $post ) {
		if ( function_exists( 'is_post_publicly_viewable' ) ) {
			return is_post_publicly_viewable( $post );
		}

		return 'publish' === get_post_status( $post ) && is_post_type_viewable( get_post_type( $post ) );
	}
}
