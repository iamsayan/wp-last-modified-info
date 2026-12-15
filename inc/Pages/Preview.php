<?php
/**
 * Settings screen preview.
 *
 * @since      1.9.8
 * @package    WP Last Modified Info
 * @subpackage Wplmi\Pages
 * @author     Sayan Datta <iamsayan@protonmail.com>
 */

namespace Wplmi\Pages;

use Wplmi\Helpers\HelperFunctions;
use Wplmi\Helpers\Hooker;

defined( 'ABSPATH' ) || exit;

/**
 * Renders the info as visitors see it, for the settings screen preview.
 */
class Preview
{
	use HelperFunctions;
	use Hooker;

	/**
	 * The info and the template tag output of the most recently updated post,
	 * with the saved settings.
	 *
	 * @return array {
	 *     @type string $title     Title of the post shown, empty when there is none.
	 *     @type string $link      Its edit link.
	 *     @type string $display   Output of the Display tab settings ([lmt-post-modified-info]).
	 *     @type string $template  Output of the Template Tags tab settings ([lmt-template-tags]).
	 *     @type bool   $enabled   Whether "Show Info on Frontend" is on.
	 * }
	 */
	public function data() {
		$data = [
			'title'    => '',
			'link'     => '',
			'display'  => '',
			'template' => '',
			'enabled'  => $this->is_enabled( 'enable_last_modified_cb' ),
		];

		$post_types = array_values( array_intersect( $this->get_list( 'lmt_custom_post_types_list', [ 'post' ] ), array_keys( $this->get_post_types() ) ) );
		$posts      = get_posts( [
			'post_type'      => $post_types ? $post_types : 'post',
			'post_status'    => 'publish',
			'orderby'        => 'modified',
			'order'          => 'DESC',
			'posts_per_page' => 1,
			'has_password'   => false,
		] );

		if ( empty( $posts ) ) {
			return $data;
		}

		global $post;
		$previous = $post;
		$post     = $posts[0]; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
		setup_postdata( $post );

		$data['title']    = get_the_title( $post );
		$data['link']     = (string) get_edit_post_link( $post->ID, 'raw' );
		$data['display']  = (string) do_shortcode( '[lmt-post-modified-info]' );
		$data['template'] = (string) do_shortcode( '[lmt-template-tags]' );

		$post = $previous; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
		if ( $previous instanceof \WP_Post ) {
			setup_postdata( $previous );
		}

		return $data;
	}

	/**
	 * The preview box content: the output, or why there is none.
	 *
	 * @param string $type Which output: `display` or `template`.
	 * @param array  $data Result of data().
	 * @return string HTML.
	 */
	public function stage( $type, array $data ) {
		if ( '' === $data['title'] && '' === $data['link'] ) {
			return '<p class="wplmi-preview__empty">' . esc_html__( 'Publish a post to see a preview here.', 'wp-last-modified-info' ) . '</p>';
		}

		if ( 'display' === $type && ! $data['enabled'] ) {
			return '<p class="wplmi-preview__empty">' . esc_html__( 'Show Info on Frontend is off, so nothing is added to your posts.', 'wp-last-modified-info' ) . '</p>';
		}

		$output = trim( (string) $data[ 'display' === $type ? 'display' : 'template' ] );
		if ( '' === $output ) {
			return '<p class="wplmi-preview__empty">' . esc_html__( 'Nothing is shown on this post, for example because it was not modified after the time gap.', 'wp-last-modified-info' ) . '</p>';
		}

		return '<div class="wplmi-preview__output">' . wp_kses_post( $output ) . '</div>';
	}

	/**
	 * The "on post X" line of the preview.
	 *
	 * @param array $data Result of data().
	 * @return string HTML.
	 */
	public function source( array $data ) {
		if ( '' === $data['title'] && '' === $data['link'] ) {
			return '';
		}

		$title = '' !== $data['title'] ? $data['title'] : __( '(no title)', 'wp-last-modified-info' );
		$title = '' !== $data['link'] ? '<a href="' . esc_url( $data['link'] ) . '">' . esc_html( $title ) . '</a>' : esc_html( $title );

		/* translators: %s: Post title, linked to its edit screen. */
		return sprintf( esc_html__( 'As shown on %s, your most recently updated post.', 'wp-last-modified-info' ), $title );
	}
}
