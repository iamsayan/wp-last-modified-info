<?php
/**
 * Shared code for the modified date and time dynamic tags.
 *
 * @since      1.9.7
 * @package    WP Last Modified Info
 * @subpackage Wplmi\Core\Elementor\Modules
 * @author     Sayan Datta <iamsayan@protonmail.com>
 */

namespace Wplmi\Core\Elementor\Modules;

defined( 'ABSPATH' ) || exit;

/**
 * Date tag helpers.
 */
trait DateTagTrait
{
	/**
	 * Resolve the "format" control: "default" gives an empty format, "custom" the
	 * custom format field, anything else is a format string.
	 *
	 * @return string
	 */
	protected function get_selected_format() {
		$format = (string) $this->get_settings( 'format' );

		if ( 'default' === $format ) {
			return '';
		}

		if ( 'custom' === $format ) {
			return (string) $this->get_settings( 'custom_format' );
		}

		return $format;
	}

	/**
	 * Print the value, wrapped in a `<time>` element when schema markup is on.
	 *
	 * @param string $value Formatted date or time.
	 */
	protected function print_value( $value ) {
		$value = esc_html( $value );

		if ( 'yes' === $this->get_settings( 'schema' ) ) {
			$value = sprintf(
				'<time itemprop="dateModified" datetime="%1$s">%2$s</time>',
				esc_attr( get_post_modified_time( 'Y-m-d\TH:i:sP', true ) ),
				$value
			);
		}

		echo $value; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	/**
	 * Description of the custom format control.
	 *
	 * @return string
	 */
	protected function format_help() {
		return sprintf( '<a href="https://wordpress.org/documentation/article/customize-date-and-time-format/" target="_blank" rel="noopener">%s</a>', esc_html__( 'Documentation on date and time formatting', 'wp-last-modified-info' ) );
	}
}
