<?php
/**
 * Json-ld Schema.
 *
 * @since      1.7.0
 * @package    WP Last Modified Info
 * @subpackage Wplmi\Core\Frontend
 * @author     Sayan Datta <iamsayan@protonmail.com>
 */

namespace Wplmi\Core\Frontend;

use Wplmi\Helpers\Hooker;
use Wplmi\Base\BaseController;
use Wplmi\Helpers\HelperFunctions;

defined( 'ABSPATH' ) || exit;

/**
 * Schema class.
 */
class Schema extends BaseController
{
	use HelperFunctions;
	use Hooker;

	/**
	 * Register functions.
	 */
	public function register() {
		$this->action( 'wp_head', 'schema_markup', 5 );
		$this->filter( 'language_attributes', 'schema_attribute' );
		$this->action( 'template_redirect', 'run_replace' );
	}

	/**
	 * Echo Json-ld Schema codes.
	 */
	public function schema_markup() {
		// Ensure we are on a singular post/page and have a valid post object.
		if ( ! is_singular() ) {
			return;
		}

		$post = get_post();
		if ( ! $post instanceof \WP_Post ) {
			return;
		}

		// Bail early if JSON-LD markup is not enabled.
		if ( ! $this->is_equal( 'enable_jsonld_markup_cb', 'enable' ) ) {
			return;
		}

		if ( ! in_array( get_post_type( $post->ID ), $this->get_list( 'lmt_enable_jsonld_markup_post_types', [ 'post' ] ), true ) ) {
			return;
		}

		// Prepare description (left out below when the post needs a password).
		$full_content = post_password_required( $post ) ? '' : $post->post_content;
		$excerpt      = $post->post_excerpt;

		// Strip shortcodes and tags.
		$full_content = preg_replace( '#\[[^\]]+\]#', '', $full_content );
		$full_content = wp_strip_all_tags( $full_content );
		$full_content = $this->do_filter( 'schema_content', $full_content, $post->ID );

		$desc_word_count = (int) $this->do_filter( 'schema_description_word_count', 60 );
		$short_content   = wp_trim_words( $full_content, $desc_word_count, '' );
		$short_content   = ( ! empty( $excerpt ) && ! post_password_required( $post ) ) ? $excerpt : $short_content;

		// schema.org "author" is who wrote the post; the last editor is "editor".
		$author_id = (int) $post->post_author;
		$editor_id = (int) $this->get_meta( $post->ID, '_edit_last' );

		// Build JSON-LD array.
		$json = [
			'@context'         => 'https://schema.org/',
			'@type'            => 'CreativeWork',
			// GMT: before WordPress 5.3 the local time was printed with "+00:00".
			'dateModified'     => get_post_modified_time( 'Y-m-d\TH:i:sP', true, $post ),
			'headline'         => $this->plain_text( get_the_title( $post ) ),
			'description'      => $this->plain_text( wptexturize( $this->do_filter_renamed( 'wplmi_schema_description', 'schema_description', '1.9.8', $short_content, $post->ID ) ) ),
			'mainEntityOfPage' => [
				'@type' => 'WebPage',
				'@id'   => esc_url_raw( get_permalink( $post ) ),
			],
			'author'           => $this->person( $author_id ),
		];

		if ( $editor_id > 0 && $editor_id !== $author_id && get_userdata( $editor_id ) ) {
			$json['editor'] = $this->person( $editor_id );
		}

		// A password-protected post must not reveal its text to visitors who
		// have not entered the password.
		if ( post_password_required( $post ) ) {
			unset( $json['description'] );
		}

		// Adjust schema for pages.
		if ( is_page() ) {
			$json['@type'] = 'WebPage';
			unset( $json['mainEntityOfPage'] );
		}

		// Allow filtering of final schema.
		$json = $this->do_filter( 'schema_items', $json, $post->ID );

		// Output if valid.
		if ( ! empty( $json ) ) {
			echo "\n\n";
			echo '<!-- Last Modified Schema is inserted by the WP Last Modified Info plugin v' . esc_html( $this->version ) . ' - https://wordpress.org/plugins/wp-last-modified-info/ -->';
			echo "\n";
			echo '<script type="application/ld+json">' . wp_json_encode( $json, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE ) . '</script>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo "\n\n";
		}
	}

	/**
	 * Whether to rename the theme's datePublished label to dateModified.
	 *
	 * Inline and Compatibility Mode exist to do this. Default Mode adds its own
	 * JSON-LD, and used to rename the label on every page although the theme
	 * still printed the published date there. It now does so only on its post
	 * types, and only when "Convert to Modified Date" prints the modified date.
	 *
	 * @since 1.9.8
	 * @param \WP_Post $post The post of the page.
	 * @return bool
	 */
	private function renames_published_label( $post ) {
		if ( ! $this->is_equal( 'enable_jsonld_markup_cb', 'enable' ) ) {
			return true;
		}

		return $this->is_equal( 'replace_published_date', 'replace' )
			&& in_array( $post->post_type, $this->get_list( 'lmt_enable_jsonld_markup_post_types', [ 'post' ] ), true );
	}

	/**
	 * A user as a schema.org Person.
	 *
	 * @since 1.9.8
	 * @param int $user_id User ID.
	 * @return array
	 */
	private function person( $user_id ) {
		$person = [
			'@type'       => 'Person',
			'name'        => $this->plain_text( get_the_author_meta( 'display_name', $user_id ) ),
			'url'         => esc_url_raw( $this->public_author_url( $user_id ) ),
			'description' => $this->plain_text( get_the_author_meta( 'description', $user_id ) ),
		];

		return array_filter( $person, function ( $value ) {
			return '' !== $value;
		} );
	}

	/**
	 * Convert a string to plain text for JSON-LD output.
	 *
	 * JSON-LD is not HTML, so HTML-escaping (e.g. `&amp;`) would end up literally
	 * in the structured data. The JSON encoder handles escaping instead.
	 *
	 * @param string $text Input text.
	 * @return string
	 */
	private function plain_text( $text ) {
		return trim( html_entity_decode( wp_strip_all_tags( (string) $text ), ENT_QUOTES, get_bloginfo( 'charset' ) ) );
	}

	/**
	 * Hooks the language attributes to add Extended schema compatibility.
	 *
	 * @param string $input Original Content.
	 * @return string Filtered Content.
	 */
	public function schema_attribute( $input ) {
		if ( ! $this->is_enabled( 'enable_schema_support_cb' ) || ! $this->is_equal( 'enable_jsonld_markup_cb', 'inline' ) ) {
			return $input;
		}

		$output = trim( $input );
		$attrs  = [
			[
				'attr'  => 'itemscope itemtype',
				'value' => 'https://schema.org/WebPage',
			],
		];

		foreach ( $attrs as $info ) {
			if ( strpos( $input, $info['attr'] ) === false ) {
				$output .= ' ' . $info['attr'] . '="' . esc_attr( $info['value'] ) . '"';
			}
		}

		return $output;
	}

	/**
	 * Runs output buffering for replacement.
	 */
	public function run_replace() {
		// Buffer the page only when a replacement can happen: the callback does
		// nothing outside single views or when schema markup is disabled.
		if ( is_admin() || ! is_singular() || $this->is_equal( 'enable_jsonld_markup_cb', 'disable' ) || ! $this->get_data( 'lmt_enable_jsonld_markup_cb' ) ) {
			return;
		}

		ob_start( [ $this, 'replace' ] );
	}

	/**
	 * Replace the strings for compatibility.
	 *
	 * @param string $html Original Content.
	 * @return string Filtered Content.
	 */
	public function replace( $html ) {
		// Ensure we are on a singular post/page and have a valid post object.
		if ( ! is_singular() ) {
			return $html;
		}

		// The post of this page, not the global one: a theme or widget loop that
		// does not reset it leaves another post there by the end of the page.
		$post = get_post( get_queried_object_id() );
		if ( ! $post instanceof \WP_Post ) {
			return $html;
		}

		if ( $this->is_equal( 'enable_jsonld_markup_cb', 'disable' ) ) {
			return $html;
		}

		if ( $this->do_filter( 'published_schema_replace', true ) ) {
			if ( $this->is_equal( 'replace_published_date', 'remove' ) ) {
				// "Hide from Search Engines" removes the label in every mode.
				$html = str_replace( ' itemprop="datePublished"', '', $html );
			} elseif ( $this->renames_published_label( $post ) ) {
				$html = str_replace( ' itemprop="datePublished"', ' itemprop="dateModified"', $html );
			}
		}

		if ( $this->is_equal( 'enable_jsonld_markup_cb', 'comp_mode' ) ) {
			// All in One SEO Pack Meta Compatibility.
			$published_gmt = mysql2date( 'U', $post->post_date_gmt, false );
			$modified_gmt  = mysql2date( 'U', $post->post_modified_gmt, false );
			if ( $published_gmt && $modified_gmt ) {
				$html = str_replace( gmdate( 'Y-m-d\TH:i:s\Z', $published_gmt ), gmdate( 'Y-m-d\TH:i:s\Z', $modified_gmt ), $html );
			}

			// Yoast SEO Compatibility.
			$published_time = get_post_time( 'Y-m-d\TH:i:sP', true, $post );
			$modified_time  = get_post_modified_time( 'Y-m-d\TH:i:sP', true, $post );
			if ( $published_time && $modified_time ) {
				$html = str_replace( $published_time, $modified_time, $html );
			}

			// Rank Math, All in One SEO Pack SEO & Newspaper theme Compatibility.
			$formats = (array) $this->do_filter_renamed( 'schema_datetime_fotmat', 'schema_datetime_format', '1.9.8', [
				get_post_time( 'Y-m-d\TH:i:sP', false, $post ),
				gmdate( DATE_W3C, get_post_time( 'U', false, $post ) ),
				mysql2date( DATE_W3C, $post->post_modified_gmt, false ),
			] );
			foreach ( $formats as $format ) {
				if ( $format ) {
					$html = str_replace( $format, get_post_modified_time( 'Y-m-d\TH:i:sP', true, $post ), $html );
				}
			}
		}

		return $this->do_filter_renamed( 'html_ouput', 'html_output', '1.9.8', $html );
	}
}
