<?php
/**
 * List of recently updated posts for visitors.
 *
 * Shared by the "Recently Updated Posts" widget, the block and the
 * [lmt-recently-updated-posts] shortcode.
 *
 * @since      1.9.7
 * @package    WP Last Modified Info
 * @subpackage Wplmi\Core\Frontend
 * @author     Sayan Datta <iamsayan@protonmail.com>
 */

namespace Wplmi\Core\Frontend;

use Wplmi\Helpers\Hooker;
use Wplmi\Helpers\HelperFunctions;

defined( 'ABSPATH' ) || exit;

/**
 * Recently updated posts class.
 */
class RecentlyUpdated
{
	use HelperFunctions;
	use Hooker;

	/**
	 * Largest number of posts the list shows.
	 */
	const MAX_POSTS = 50;

	/**
	 * Register hooks.
	 */
	public function register() {
		add_shortcode( 'lmt-recently-updated-posts', [ $this, 'shortcode' ] );
		$this->action( 'widgets_init', 'register_widget' );
		$this->filter( 'posts_where', 'updated_only', 10, 2 );
	}

	/**
	 * Register the widget.
	 */
	public function register_widget() {
		register_widget( RecentlyUpdatedWidget::class );
	}

	/**
	 * Default list options.
	 *
	 * @return array
	 */
	public static function defaults() {
		return [
			'number'      => 5,
			'post_type'   => 'post',
			'show_date'   => true,
			'date_type'   => 'default',
			'date_format' => '',
		];
	}

	/**
	 * Shortcode callback.
	 *
	 * @param array $atts Shortcode attributes.
	 * @return string
	 */
	public function shortcode( $atts ) {
		$atts = shortcode_atts( self::defaults(), $atts, 'lmt-recently-updated-posts' );

		// Shortcode attributes are strings: "false" must not count as true.
		$atts['show_date'] = wp_validate_boolean( $atts['show_date'] );

		return $this->render( $atts );
	}

	/**
	 * Build the list markup.
	 *
	 * @param array $args See defaults().
	 * @return string
	 */
	public function render( array $args ) {
		$args = wp_parse_args( $args, self::defaults() );

		$number    = max( 1, min( self::MAX_POSTS, absint( $args['number'] ) ) );
		$post_type = sanitize_key( $args['post_type'] );
		if ( ! array_key_exists( $post_type, $this->get_post_types() ) ) {
			return '';
		}

		$exclude = [];
		if ( is_singular() ) {
			$exclude[] = get_queried_object_id(); // do not list the post being read
		}

		$query = new \WP_Query( $this->do_filter( 'recently_updated_query_args', [
			'post_type'              => $post_type,
			'post_status'            => 'publish',
			'has_password'           => false,
			'posts_per_page'         => $number,
			'post__not_in'           => $exclude,
			'orderby'                => 'modified',
			'order'                  => 'DESC',
			'ignore_sticky_posts'    => true,
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
			'wplmi_updated_only'     => true,
		], $args ) );

		if ( ! $query->have_posts() ) {
			return '';
		}

		$format = '';
		if ( 'default' === $args['date_type'] ) {
			$fallback = get_option( 'date_format' );
			$format   = '' !== (string) $args['date_format'] ? $this->validate_date_format( (string) $args['date_format'], $fallback ) : $fallback;
		}

		$items = [];
		foreach ( $query->posts as $post ) {
			$item = sprintf(
				'<a href="%1$s">%2$s</a>',
				esc_url( get_permalink( $post ) ),
				esc_html( get_the_title( $post ) )
			);

			if ( ! empty( $args['show_date'] ) ) {
				if ( 'default' === $args['date_type'] ) {
					$date = get_post_modified_time( $format, false, $post, true );
				} else {
					/* translators: %s: Time since the post was updated, e.g. "3 days". */
					$date = sprintf( __( '%s ago', 'wp-last-modified-info' ), human_time_diff( (int) get_post_modified_time( 'U', false, $post ), current_time( 'U' ) ) );
				}

				$item .= sprintf(
					' <time class="wplmi-recently-updated-date" datetime="%1$s">%2$s</time>',
					esc_attr( get_post_modified_time( 'c', true, $post ) ),
					esc_html( $date )
				);
			}

			$items[] = '<li>' . $this->do_filter( 'recently_updated_item', $item, $post, $args ) . '</li>';
		}

		return '<ul class="wplmi-recently-updated">' . implode( '', $items ) . '</ul>';
	}

	/**
	 * List only posts changed after they were published.
	 *
	 * Ordering by modified date alone would also list posts that were never
	 * edited, so a new post would look "updated".
	 *
	 * @param string    $where WHERE clause.
	 * @param \WP_Query $query Query.
	 * @return string
	 */
	public function updated_only( $where, $query = null ) {
		if ( $query instanceof \WP_Query && $query->get( 'wplmi_updated_only' ) ) {
			global $wpdb;
			$where .= " AND {$wpdb->posts}.post_modified > {$wpdb->posts}.post_date";
		}

		return $where;
	}
}
