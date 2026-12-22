<?php
/**
 * Register Gutenberg Blocks for WP >= 5.8, and the JSX runtime they need there
 *
 * @since      1.8.0
 * @package    WP Last Modified Info
 * @subpackage Wplmi\Core
 * @author     Sayan Datta <iamsayan@protonmail.com>
 */

namespace Wplmi\Core;

use Wplmi\Helpers\Hooker;
use Wplmi\Base\BaseController;
use Wplmi\Helpers\HelperFunctions;

defined( 'ABSPATH' ) || exit;

/**
 * Blocks class.
 */
class Blocks extends BaseController
{
	use HelperFunctions;
    use Hooker;

	/**
	 * Register functions.
	 */
	public function register() {
		$this->action( 'init', 'register_jsx_runtime', 1 );
		$this->action( 'init', 'register_blocks' );
	}

	/**
	 * Register a stand-in "react-jsx-runtime" script on WordPress 5.8 to 6.5.
	 *
	 * The block and block editor scripts are built with the new JSX transform and
	 * depend on that script, which WordPress has only from 6.6. A script with a
	 * missing dependency is never printed, so the blocks and the editor control
	 * were missing on older versions.
	 *
	 * @since 1.9.8
	 */
	public function register_jsx_runtime() {
		global $wp_version;
		if ( version_compare( $wp_version, '5.8', '<' ) || wp_script_is( 'react-jsx-runtime', 'registered' ) ) {
			return;
		}

		wp_register_script( 'react-jsx-runtime', $this->plugin_url . 'assets/js/react-jsx-runtime.min.js', [ 'react' ], $this->version, false );
	}

	/**
	 * Register blocks script, translations for it and register blocks.
	 */
	public function register_blocks() {
		global $pagenow, $wp_version;
		if ( version_compare( $wp_version, '5.8', '<' ) ) {
			return;
		}

		/**
		 * Blocks to register: name => [ render callback, visible in the inserter ].
		 */
		$blocks = [
			'post-modified-date' => [
				'callback' => 'post_modified',
				'visible'  => ( 'widgets.php' !== $pagenow ),
			],
			'post-template-tag'  => [
				'callback' => 'post_template_tag',
				'visible'  => ( 'widgets.php' !== $pagenow ),
			],
			'site-modified-date' => [
				'callback' => 'site_modified',
				'visible'  => true,
			],
			'recently-updated-posts' => [
				'callback' => 'recently_updated',
				'visible'  => true,
			],
		];

		foreach ( $blocks as $name => $params ) {
			if ( $params['visible'] ) {
				register_block_type( $this->plugin_path . 'blocks/build/' . $name, [
					'render_callback' => [ $this, $params['callback'] ],
				] );
			}
		}
	}

	/**
	 * Callback method for the 'post-modified-date' block.
	 *
	 * @param array    $attributes Block attributes.
	 * @param string   $content    Block default content.
	 * @param \WP_Block $block      Block instance.
	 *
	 * @return string Post modified date markup, or an empty string when there is no postId.
	 */
	public function post_modified( $attributes, $content, $block ) {
		if ( ! isset( $block->context['postId'] ) ) {
			return '';
		}

		$post_id      = absint( $block->context['postId'] );
		$attributes   = $this->normalize_attributes( $attributes );
		$attributes   = $this->do_filter( 'post_modified_block_attributes', $attributes, $post_id );

		// The format is free text from the block settings, so escape the result.
		$format = (string) ( $attributes['format'] ?? '' );
		if ( '' !== $format ) {
			$format = $this->validate_date_format( $format, get_option( 'date_format' ) );
		}
		$date_content = esc_html( (string) $this->get_modified_date( $format, $post_id ) );

		return $this->render_date_block( 'wplmi-post-modified', $date_content, $attributes );
	}

	/**
	 * Callback method for the 'post-template-tag' block.
	 *
	 * @param array    $attributes Block attributes.
	 * @param string   $content    Block default content.
	 * @param \WP_Block $block      Block instance.
	 *
	 * @return string  Returns the last modified info.
	 */
	public function post_template_tag( $attributes, $content, $block ) {
		// Inside a Query Loop, use the loop item's post when the global post is
		// another one.
		$post_id = isset( $block->context['postId'] ) ? absint( $block->context['postId'] ) : 0;
		if ( ! $post_id || get_the_ID() === $post_id || ! get_post( $post_id ) ) {
			return (string) get_the_last_modified_info();
		}

		global $post;
		$previous = $post;
		$post     = get_post( $post_id ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
		setup_postdata( $post );

		$output = (string) get_the_last_modified_info();

		$post = $previous; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
		if ( $previous instanceof \WP_Post ) {
			setup_postdata( $previous );
		}

		return $output;
	}

	/**
	 * Callback method for the 'site-modified-date' block.
	 *
	 * @param array $attributes Block attributes.
	 *
	 * @return string  Returns the site modified date markup.
	 */
	public function site_modified( $attributes ) {
		$attributes = $this->normalize_attributes( $attributes );
		$attributes = $this->do_filter( 'site_modified_block_attributes', $attributes );

		// Render directly instead of building a shortcode string from user input.
		$content = ( new \Wplmi\Core\Frontend\Shortcode() )->render_global( [
			'format' => ! empty( $attributes['format'] ) ? (string) $attributes['format'] : get_option( 'date_format' ) . ' @ ' . get_option( 'time_format' ),
		] );

		return $this->render_date_block( 'wplmi-site-modified', $content, $attributes );
	}

	/**
	 * Callback method for the 'recently-updated-posts' block.
	 *
	 * Uses the same list as the widget and the [lmt-recently-updated-posts]
	 * shortcode, so block themes (which have no widgets screen) get it too.
	 *
	 * @since 1.9.7
	 * @param array $attributes Block attributes.
	 *
	 * @return string
	 */
	public function recently_updated( $attributes ) {
		$attributes = (array) $attributes;

		$list = ( new \Wplmi\Core\Frontend\RecentlyUpdated() )->render( [
			'number'      => $attributes['number'] ?? 5,
			'post_type'   => $attributes['postType'] ?? 'post',
			'show_date'   => ! empty( $attributes['showDate'] ),
			'date_type'   => ( 'human_readable' === ( $attributes['dateType'] ?? '' ) ) ? 'human_readable' : 'default',
			'date_format' => (string) ( $attributes['dateFormat'] ?? '' ),
		] );

		if ( '' === $list ) {
			return '';
		}

		return sprintf( '<div %1$s>%2$s</div>', get_block_wrapper_attributes( [ 'class' => 'wplmi-recently-updated-block' ] ), $list );
	}

	/**
	 * Wrap the escaped date of a block with its prefix, suffix, classes and styles.
	 *
	 * @since 1.9.7
	 * @param string $class_name Block class name.
	 * @param string $content    Escaped date markup.
	 * @param array  $attributes Normalized block attributes.
	 *
	 * @return string
	 */
	private function render_date_block( $class_name, $content, $attributes ) {
		if ( '' === $content ) {
			return '';
		}

		$classes = [ 'wp-block', $class_name ];
		if ( ! empty( $attributes['className'] ) ) {
			$classes[] = $attributes['className'];
		}

		// The prefix/suffix classes are shared by both blocks (kept for back compat).
		if ( ! empty( $attributes['textBefore'] ) ) {
			$content = '<span class="wplmi-site-modified-prefix">' . esc_html( $attributes['textBefore'] ) . '</span>' . $content;
		}

		if ( ! empty( $attributes['textAfter'] ) ) {
			$content .= '<span class="wplmi-site-modified-suffix">' . esc_html( $attributes['textAfter'] ) . '</span>';
		}

		$styles = $this->convert_styles( $attributes['styles'] ?? [] );
		$tag    = ( ! empty( $attributes['display'] ) && $attributes['display'] === 'block' ) ? 'div' : 'span';

		return sprintf(
			'<%1$s class="%2$s"%3$s>%4$s</%1$s>',
			$tag,
			esc_attr( implode( ' ', $classes ) ),
			'' !== $styles ? ' style="' . esc_attr( $styles ) . '"' : '',
			$content
		);
	}

	/**
	 * Convert array items to CSS rules.
	 *
	 * @param array $args
	 *
	 * @return string
	 */
	private function convert_styles( $args ) {
		if ( ! is_array( $args ) ) {
			return '';
		}

		$rules = [];
		foreach ( $args as $key => $value ) {
			if ( is_string( $key ) && is_scalar( $value ) && '' !== (string) $value ) {
				$rules[] = sanitize_key( $key ) . ': ' . $value;
			}
		}

		// Let core drop any unsafe or unknown CSS declarations.
		return safecss_filter_attr( implode( '; ', $rules ) );
	}

	/**
	 * Map the block's style attributes to CSS properties (in 'styles') and keep the original attributes.
	 *
	 * Also appends 'px' to font-size when numeric.
	 *
	 * @param array $attributes
	 *
	 * @return array
	 */
	private function normalize_attributes( $attributes ) {
		$map = [
			'varLineHeight'      => 'line-height',
			'varFontSize'        => 'font-size',
			'varColorBackground' => 'background-color',
			'varColorText'       => 'color',
			'textAlign'          => 'text-align',
		];

		$output = [];
		foreach ( $attributes as $key => $value ) {
			if ( isset( $map[ $key ] ) ) {
				$output[ $map[ $key ] ] = $value;
			}
		}

		if ( isset( $output['font-size'] ) && is_numeric( $output['font-size'] ) ) {
			$output['font-size'] .= 'px';
		}

		return [
			'styles' => $output,
		] + $attributes;
	}
}
