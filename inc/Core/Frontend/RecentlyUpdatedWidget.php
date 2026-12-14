<?php
/**
 * "Recently Updated Posts" widget.
 *
 * @since      1.9.7
 * @package    WP Last Modified Info
 * @subpackage Wplmi\Core\Frontend
 * @author     Sayan Datta <iamsayan@protonmail.com>
 */

namespace Wplmi\Core\Frontend;

use Wplmi\Helpers\HelperFunctions;

defined( 'ABSPATH' ) || exit;

/**
 * Widget class. Loaded only on `widgets_init`, when WP_Widget exists.
 */
class RecentlyUpdatedWidget extends \WP_Widget
{
	use HelperFunctions;

	/**
	 * Set up the widget.
	 */
	public function __construct() {
		parent::__construct(
			'wplmi_recently_updated',
			__( 'Recently Updated Posts', 'wp-last-modified-info' ),
			[
				'classname'                   => 'wplmi-recently-updated-widget',
				'description'                 => __( 'Your most recently updated posts, with their last modified date.', 'wp-last-modified-info' ),
				'customize_selective_refresh' => true,
				'show_instance_in_rest'       => true,
			]
		);
	}

	/**
	 * Widget defaults.
	 *
	 * @return array
	 */
	private function defaults() {
		return array_merge( [ 'title' => __( 'Recently Updated', 'wp-last-modified-info' ) ], RecentlyUpdated::defaults() );
	}

	/**
	 * Front-end output.
	 *
	 * @param array $args     Sidebar arguments.
	 * @param array $instance Saved settings.
	 */
	public function widget( $args, $instance ) {
		$instance = wp_parse_args( (array) $instance, $this->defaults() );

		$list = ( new RecentlyUpdated() )->render( $instance );
		if ( '' === $list ) {
			return; // no updated posts: print no empty widget
		}

		$title = apply_filters( 'widget_title', $instance['title'], $instance, $this->id_base );

		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		if ( '' !== (string) $title ) {
			echo $args['before_title'] . esc_html( $title ) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo $list; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	/**
	 * Settings form.
	 *
	 * @param array $instance Saved settings.
	 * @return string
	 */
	public function form( $instance ) {
		$instance = wp_parse_args( (array) $instance, $this->defaults() ); ?>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title:', 'wp-last-modified-info' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $instance['title'] ); ?>" />
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'number' ) ); ?>"><?php esc_html_e( 'Number of posts to show:', 'wp-last-modified-info' ); ?></label>
			<input class="tiny-text" id="<?php echo esc_attr( $this->get_field_id( 'number' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'number' ) ); ?>" type="number" step="1" min="1" max="<?php echo esc_attr( RecentlyUpdated::MAX_POSTS ); ?>" value="<?php echo esc_attr( $instance['number'] ); ?>" size="3" />
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'post_type' ) ); ?>"><?php esc_html_e( 'Post type:', 'wp-last-modified-info' ); ?></label>
			<select class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'post_type' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'post_type' ) ); ?>">
				<?php foreach ( $this->get_post_types() as $name => $label ) : ?>
					<option value="<?php echo esc_attr( $name ); ?>" <?php selected( $instance['post_type'], $name ); ?>><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>
		</p>
		<p>
			<input class="checkbox" type="checkbox" id="<?php echo esc_attr( $this->get_field_id( 'show_date' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'show_date' ) ); ?>" <?php checked( ! empty( $instance['show_date'] ) ); ?> />
			<label for="<?php echo esc_attr( $this->get_field_id( 'show_date' ) ); ?>"><?php esc_html_e( 'Display the modified date', 'wp-last-modified-info' ); ?></label>
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'date_type' ) ); ?>"><?php esc_html_e( 'Date display:', 'wp-last-modified-info' ); ?></label>
			<select class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'date_type' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'date_type' ) ); ?>">
				<option value="default" <?php selected( $instance['date_type'], 'default' ); ?>><?php esc_html_e( 'Date', 'wp-last-modified-info' ); ?></option>
				<option value="human_readable" <?php selected( $instance['date_type'], 'human_readable' ); ?>><?php esc_html_e( 'Time ago (e.g. "3 days ago")', 'wp-last-modified-info' ); ?></option>
			</select>
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'date_format' ) ); ?>"><?php esc_html_e( 'Date format (empty for the site default):', 'wp-last-modified-info' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'date_format' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'date_format' ) ); ?>" type="text" value="<?php echo esc_attr( $instance['date_format'] ); ?>" placeholder="<?php echo esc_attr( get_option( 'date_format' ) ); ?>" />
		</p>
		<?php
		return '';
	}

	/**
	 * Sanitize settings on save.
	 *
	 * @param array $new_instance New settings.
	 * @param array $old_instance Previous settings.
	 * @return array
	 */
	public function update( $new_instance, $old_instance ) {
		$post_type   = sanitize_key( $new_instance['post_type'] ?? 'post' );
		$date_format = sanitize_text_field( $new_instance['date_format'] ?? '' );

		return [
			'title'       => sanitize_text_field( $new_instance['title'] ?? '' ),
			'number'      => max( 1, min( RecentlyUpdated::MAX_POSTS, absint( $new_instance['number'] ?? 5 ) ) ),
			'post_type'   => array_key_exists( $post_type, $this->get_post_types() ) ? $post_type : 'post',
			'show_date'   => ! empty( $new_instance['show_date'] ),
			'date_type'   => ( 'human_readable' === ( $new_instance['date_type'] ?? '' ) ) ? 'human_readable' : 'default',
			'date_format' => '' !== $date_format ? $this->validate_date_format( $date_format, '' ) : '',
		];
	}
}
