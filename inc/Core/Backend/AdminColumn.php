<?php
/**
 * Shows last modified infos on admin columns.
 *
 * @since      1.7.0
 * @package    WP Last Modified Info
 * @subpackage Wplmi\Core\Backend
 * @author     Sayan Datta <iamsayan@protonmail.com>
 */

namespace Wplmi\Core\Backend;

use Wplmi\Helpers\Hooker;
use Wplmi\Helpers\SettingsData;
use Wplmi\Helpers\HelperFunctions;

defined( 'ABSPATH' ) || exit;

/**
 * Admin Column class.
 */
class AdminColumn
{
	use Hooker;
	use SettingsData;
	use HelperFunctions;

	/**
	 * Register hooks.
	 */
	public function register() {
		$this->action( 'admin_init', 'generate_column' );
		$this->action( 'admin_head-edit.php', 'style' );
	}

	/**
	 * Register column hooks for supported post types.
	 */
	public function generate_column() {
		$post_types = get_post_types( $this->do_filter( 'admin_column_post_types', [] ), 'names' );
		foreach ( $post_types as $post_type ) {
			// Add column (one hook is enough; the column was added twice before).
			$this->filter( "manage_{$post_type}_posts_columns", 'column_title' );

			// Make sortable (the screen ID is `edit-{$post_type}`).
			$this->filter( "manage_edit-{$post_type}_sortable_columns", 'column_sortable' );

			// Populate data
			$this->action( "manage_{$post_type}_posts_custom_column", 'column_data', 10, 2 );
		}
	}

	/**
	 * Render column content.
	 *
	 * @param string $column  Column name.
	 * @param int    $post_id Post ID.
	 */
	public function column_data( $column, $post_id = 0 ) {
		if ( 'lastmodified' !== $column || ! $post_id ) {
			return;
		}

		$post = get_post( $post_id );
		if ( ! $post ) {
			return;
		}

		$disabled = $this->get_meta( $post->ID, '_lmt_disableupdate' );
		if ( empty( $disabled ) ) {
			$disabled = 'no';
		}
		$modified = wp_kses_post( $this->format_modified_date( $post ) ); // the placeholder filter may add simple markup

		$html  = $modified;
		$author = $this->get_modified_author_name( $post );

		if ( $author ) {
			$html .= '<br>' . esc_html__( 'by', 'wp-last-modified-info' ) . ' <strong>' . esc_html( $author ) . '</strong>';
		}

		if ( ! in_array( $post->post_status, [ 'auto-draft', 'future' ], true ) ) {
			if ( 'yes' === $disabled ) {
				$html .= sprintf(
					' <span class="wplmi-lock dashicons dashicons-lock" title="%s" style="font-size:16px; padding-top: 3px;"></span>',
					esc_attr__( 'Modified date time update is disabled.', 'wp-last-modified-info' )
				);
			}

			$hidden = [
				'date-format'   => mysql2date( 'M d, Y H:i:s', $post->post_modified, false ),
				'post-modified' => $post->post_modified,
				'disabled'      => $disabled,
				'post-type'     => $post->post_type,
			];

			foreach ( $hidden as $key => $value ) {
				$html .= sprintf(
					'<span class="wplmi-hidden-%1$s" style="display:none;">%2$s</span>',
					esc_attr( $key ),
					esc_html( $value )
				);
			}
		}

		$html .= sprintf(
			'<span class="wplmi-hidden-status" style="display:none;">%s</span>',
			esc_html( $post->post_status )
		);

		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	/**
	 * Format modified date for display.
	 *
	 * @param \WP_Post $post Post object.
	 * @return string
	 */
	private function format_modified_date( $post ) {
		if ( has_filter( 'wplmi/admin_column_datetime_format' ) ) {
			$date_format = get_option( 'date_format' );
			$time_format = get_option( 'time_format' );
			return mysql2date(
				$this->do_filter( 'admin_column_datetime_format', $date_format . ' \a\t ' . $time_format, $post->ID ),
				$post->post_modified
			);
		}

		return sprintf(
			/* translators: 1: Post modified date, 2: Post modified time. */
			$this->do_filter( 'admin_column_text_placeholder', __( '%1$s at %2$s', 'wp-last-modified-info' ), $post ),
			/* translators: Post modified date format. See https://www.php.net/manual/datetime.format.php */
			get_the_modified_time( $this->do_filter( 'admin_column_date_format', __( 'Y/m/d', 'wp-last-modified-info' ) ), $post ),
			/* translators: Post modified time format. See https://www.php.net/manual/datetime.format.php */
			get_the_modified_time( $this->do_filter( 'admin_column_time_format', __( 'g:i a', 'wp-last-modified-info' ) ), $post )
		);
	}

	/**
	 * Add "Last Modified" column header.
	 *
	 * @param array $columns Registered columns.
	 * @return array
	 */
	public function column_title( $columns ) {
		$columns['lastmodified'] = __( 'Last Modified', 'wp-last-modified-info' );
		return $columns;
	}

	/**
	 * Register column as sortable.
	 *
	 * @param array $columns Sortable columns.
	 * @return array
	 */
	public function column_sortable( $columns ) {
		$columns['lastmodified'] = 'modified';
		return $columns;
	}

	/**
	 * Output column width CSS.
	 *
	 * List tables use `table-layout: fixed`, so the title column only gets the
	 * space the other columns leave. On the Posts screen core already takes about
	 * 54% (author, categories, tags, date, comments); a 14% column plus the
	 * columns of SEO plugins left the title almost no width, and its letters
	 * wrapped one per line. The column is now as narrow as core's author column.
	 * Change the width with the `wplmi/admin_column_width` filter, or hide the
	 * column in Screen Options.
	 */
	public function style() {
		$width = (string) $this->do_filter( 'admin_column_width', '10%' );
		if ( ! preg_match( '/^\d+(\.\d+)?(%|px|em|rem|ch)$/', $width ) ) {
			$width = '10%';
		}

		printf(
			'<style>.fixed th.column-lastmodified{width:%s}.fixed .column-lastmodified{overflow-wrap:anywhere}</style>' . "\n",
			esc_attr( $width )
		);
	}
}
