<?php
/**
 * Register miscellaneous actions.
 *
 * @since      1.7.0
 * @package    WP Last Modified Info
 * @subpackage Wplmi\Core\Backend
 * @author     Sayan Datta <iamsayan@protonmail.com>
 */

namespace Wplmi\Core\Backend;

use Wplmi\Helpers\Hooker;
use Wplmi\Helpers\HelperFunctions;

defined( 'ABSPATH' ) || exit;

/**
 * Misc Actions class.
 */
class MiscActions
{
	use HelperFunctions;
    use Hooker;

	/**
	 * Register functions.
	 */
	public function register() {
		$this->action( 'admin_init', 'actions' );
		// Registered globally (not on admin_init) so block editor saves, which go
		// through the REST API, also update the custom field and site modified time.
		$this->action( 'save_post', 'save_post', 10, 2 );
		// Format the custom field when it is read, so a new format applies to all posts.
		$this->filter( 'get_post_metadata', 'custom_field_value', 10, 4 );
		$this->action( 'wp_head', 'custom_css' );
		$this->action( 'pre_get_posts', 'sorting_order' );
		$this->action( 'pre_get_posts', 'frontend_sorting_order' );
		$this->action( 'init', 'disable_date_time', 1 );
		$this->filter( 'get_the_time', 'replace_time', 10, 3 );
        $this->filter( 'get_the_date', 'replace_date', 10, 3 );
	}

	/**
	 * WP Actions added to admin_init.
	 */
	public function actions() {
		$this->filter( 'post_updated_messages', 'messages' );
	}

	/**
	 * Show the modified date in the "post updated" admin notice.
	 *
	 * @param array $messages Post updated messages, keyed by post type.
	 *
	 * @return array
	 */
	public function messages( $messages ) {
		global $post;

		$wp_post = $post;

		if ( ! $wp_post instanceof \WP_Post ) {
			if ( empty( $_REQUEST['post'] ) ) {
				return $messages;
			}
			$post_id = absint( $_REQUEST['post'] );
			$wp_post = get_post( $post_id );
		}

		if ( ! $wp_post instanceof \WP_Post ) {
			return $messages;
		}

		$post_types = get_post_type_object( $wp_post->post_type );
		if ( ! $post_types ) {
			return $messages;
		}

		// get WordPress date time format
		$get_df = get_option( 'date_format' );
		$get_tf = get_option( 'time_format' );

		$m_orig = get_post_field( 'post_modified', $wp_post->ID, 'raw' );
		$post_modified = '&nbsp;<strong>' . esc_html( date_i18n( $this->do_filter( 'post_updated_datetime_format', $get_df . ' @ ' . $get_tf, $wp_post->ID ), strtotime( $m_orig ) ) ) . '</strong>.&nbsp;';

		if ( is_post_type_viewable( $wp_post->post_type ) ) {
			$post_modified .= sprintf( '<a href="%1$s" target="_blank">%2$s %3$s</a>', esc_url( get_permalink( $wp_post->ID ) ), esc_html__( 'View', 'wp-last-modified-info' ), esc_html( strtolower( $post_types->labels->singular_name ) ) );
		}

		if ( isset( $messages[ $wp_post->post_type ] ) ) {
			$messages[ $wp_post->post_type ][1] = esc_html( $post_types->labels->singular_name ) . '&nbsp;' . sprintf( 
				/* translators: %s: Post modified date */
				esc_html__( 'updated on %s', 'wp-last-modified-info' ), $post_modified 
			);
		}

		return $messages;
	}

	/**
	 * Runs after post save.
	 *
	 * @param int      $post_id  Post ID
	 * @param \WP_Post $post     Post object
	 */
	public function save_post( $post_id, $post = null ) {
		if ( ! $post instanceof \WP_Post || wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) || 'auto-draft' === $post->post_status ) {
			return;
		}

		// skip excluded post types (orders and similar) and types that are not
		// content visitors can see (menus, Customizer changesets, oEmbed cache…),
		// so they do not change the site modified date.
		if ( $this->is_excluded( $post ) || ! is_post_type_viewable( $post->post_type ) ) {
			return;
		}

		// Stored for code that reads the database directly; get_post_meta() goes
		// through custom_field_value() and always uses the current format.
		// update_post_meta() compares with the old value read through that same
		// filter, which already returns the new value, so it would never write.
		$this->remove_filter( 'get_post_metadata', 'custom_field_value', 10 );
		$this->update_meta( $post_id, 'wp_last_modified_info', $this->format_custom_field( $post_id ) );
		$this->filter( 'get_post_metadata', 'custom_field_value', 10, 4 );

		// Site modified time: only changes visitors can see. Drafts, pending and
		// private posts used to count, which also told visitors when private work
		// happened; a post whose date is locked counts as unchanged too.
		$counts = 'publish' === $post->post_status && 'yes' !== $this->get_meta( $post_id, '_lmt_disableupdate' );
		if ( $this->do_filter( 'update_site_modified_time', $counts, $post ) ) {
			update_option( 'wplmi_site_global_update_info', current_time( 'timestamp', 0 ) );
		}
	}

	/**
	 * Return the `wp_last_modified_info` custom field in the current format.
	 *
	 * The value used to be formatted only when a post was saved, so changing the
	 * format (or the site's date format) left every older post unchanged.
	 *
	 * @since 1.9.7
	 * @param mixed  $value     Value from other filters, null by default.
	 * @param int    $object_id Post ID.
	 * @param string $meta_key  Requested key.
	 * @param bool   $single    Whether one value is requested.
	 * @return mixed
	 */
	public function custom_field_value( $value, $object_id = 0, $meta_key = '', $single = false ) {
		if ( 'wp_last_modified_info' !== $meta_key || null !== $value ) {
			return $value;
		}

		$post = get_post( $object_id );
		if ( ! $post instanceof \WP_Post || 'auto-draft' === $post->post_status || $this->is_excluded( $post ) ) {
			return $value;
		}

		$formatted = $this->format_custom_field( $post->ID );

		return $single ? $formatted : [ $formatted ];
	}

	/**
	 * Format the modified date for the custom field.
	 *
	 * @since 1.9.7
	 * @param int $post_id Post ID.
	 * @return string
	 */
	private function format_custom_field( $post_id ) {
		$default = get_option( 'date_format' ) . ' @ ' . get_option( 'time_format' );
		$format  = $this->validate_date_format( (string) $this->get_data( 'lmt_custom_field_format', $default ), $default );

		return (string) get_post_modified_time( $this->do_filter( 'custom_field_date_time_format', $format ), false, $post_id, true );
	}

	/**
	 * Post types that never get the custom field (orders and similar).
	 *
	 * @param \WP_Post $post Post.
	 * @return bool
	 */
	private function is_excluded( $post ) {
		$exclude_post_types = $this->do_filter( 'exclude_post_types', [
			'shop_order_placehold',
			'shop_order',
			'shop_order_refund',
			'shop_subscription',
		], $post->ID, $post );

		return in_array( $post->post_type, (array) $exclude_post_types, true );
	}

	/**
	 * Replace published time.
	 *
	 * @param string   $time     Post published time
	 * @param string   $format   Post date format
	 * @param int|\WP_Post|null $post Post ID or object. Themes that run the filter
	 *                                themselves may leave it (and the format) out.
	 *
	 * @return string
	 */
	public function replace_time( $time, $format = '', $post = null ) {
		if ( ! $this->is_equal( 'replace_published_date', 'replace' ) || ! $this->is_frontend_request() ) {
            return $time;
		}

		$modified = get_the_modified_time( $format, $post );

		// No post to read (a theme called the filter outside the loop): keep the original.
		return false === $modified ? $time : $modified;
	}

	/**
	 * Replace published date.
	 *
	 * @param string   $date     Post published date
	 * @param string   $format   Post date format
	 * @param int|\WP_Post|null $post Post ID or object. Themes that run the filter
	 *                                themselves may leave it (and the format) out.
	 *
	 * @return string
	 */
	public function replace_date( $date, $format = '', $post = null ) {
		if ( ! $this->is_equal( 'replace_published_date', 'replace' ) || ! $this->is_frontend_request() ) {
            return $date;
		}

		$modified = get_the_modified_date( $format, $post );

		// No post to read (a theme called the filter outside the loop): keep the original.
		return false === $modified ? $date : $modified;
	}

	/**
	 * Disable Date Time output completely.
	 */
	public function disable_date_time() {
		if ( ! $this->is_equal( 'replace_published_date', 'remove' ) || ! $this->is_frontend_request() ) {
            return;
		}

		add_filter( 'the_date', '__return_false', 1 );
		add_filter( 'the_time', '__return_false', 1 );
		add_filter( 'the_modified_date', '__return_false', 1 );
		add_filter( 'get_the_date', '__return_false', 1 );
		add_filter( 'get_the_time', '__return_false', 1 );
		add_filter( 'get_the_modified_date', '__return_false', 1 );
	}

	/**
	 * Filter query.
	 *
	 * @param object $query WP Query
	 */
	public function sorting_order( $query ) {
		global $pagenow;

		// An unsaved setting means "default": do not change the order on new installs.
		$setting = $this->get_data( 'lmt_admin_default_sort_order', 'default' );
		if ( ! in_array( $setting, [ 'modified', 'published' ], true ) ) {
			return;
		}

		// Only the main list query, and only when the user did not pick a column to sort by.
		if ( ! is_admin() || 'edit.php' !== $pagenow || ! $query->is_main_query() || isset( $_GET['orderby'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return;
		}

		$query->set( 'orderby', 'modified' );
		$query->set( 'order', ( 'published' === $setting ) ? 'asc' : 'desc' );
	}

	/**
	 * Filter query.
	 *
	 * @param object $query WP Query
	 */
	public function frontend_sorting_order( $query ) {
		// An unsaved setting means "default": do not change the order on new installs.
		$setting = $this->get_data( 'lmt_default_sort_order', 'default' );
		if ( ! in_array( $setting, [ 'modified', 'published' ], true ) ) {
			return;
		}

		if ( is_admin() || ! $query->is_main_query() ) {
			return;
		}

		if ( $query->is_home() || $query->is_category() || $query->is_tag() ) {
			$query->set( 'orderby', 'modified' );
			$query->set( 'order', ( 'published' === $setting ) ? 'asc' : 'desc' );
		}
	}

	/**
	 * Custom CSS output.
	 */
	public function custom_css() {
		$css = (string) $this->get_data( 'lmt_custom_style_box', '' );
		if ( function_exists( '_is_elementor_installed' ) && defined( 'ELEMENTOR_PRO_VERSION' ) ) {
			$css .= ' span.wplmi-user-avatar { width: 16px;display: inline-block !important;flex-shrink: 0; } img.wplmi-elementor-avatar { border-radius: 100%;margin-right: 3px; }';
		}

		if ( ! empty( $css ) ) {
			// Strip tags only: wp_kses_post() would turn the child combinator `>` into `&gt;` and break the CSS.
			// No wp_unslash(): the option is stored without slashes, and it removed the
			// backslashes CSS needs (content: "\2014", icon fonts, escaped selectors).
			$css = wp_strip_all_tags( $css );
			echo '<style id="wplmi-inline-css">' . "\n" . $css . "\n" . '</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
	}
}
