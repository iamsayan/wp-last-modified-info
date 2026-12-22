<?php
/**
 * Show the last modified info on the frontend.
 *
 * @since      1.7.0
 * @package    WP Last Modified Info
 * @subpackage Wplmi\Core\Frontend
 * @author     Sayan Datta <iamsayan@protonmail.com>
 */

namespace Wplmi\Core\Frontend;

use Wplmi\Helpers\Hooker;
use Wplmi\Helpers\HelperFunctions;

defined( 'ABSPATH' ) || exit;

/**
 * Display last-modified information on the frontend.
 *
 * @since 1.7.0
 */
class PostView
{
	use HelperFunctions;
	use Hooker;

	/**
	 * Archives where the auto insert is hidden until the settings are saved.
	 *
	 * @since 1.9.7
	 * @var array
	 */
	const DEFAULT_ARCHIVES = [ 'is_home', 'is_author', 'is_category', 'is_tag', 'is_search' ];

	/**
	 * List of conditional tags to check.
	 *
	 * @since 1.8.5
	 * @var array
	 */
	protected $functions = [
		'is_archive',
		'is_tax',
		'is_home',
		'is_front_page',
		'is_search',
		'is_404',
		'is_author',
		'is_category',
		'is_tag',
	];

	/**
	 * Register hooks.
	 */
	public function register() {
		$this->filter( 'the_content', 'show_info', $this->do_filter( 'display_priority', 5 ) );
		// Elementor replaces the content of its pages at priority 9, which would
		// drop the info added at priority 5; those pages get it afterwards.
		$this->filter( 'the_content', 'show_info_elementor', $this->do_filter( 'elementor_display_priority', 20 ) );
		$this->action( 'wp_footer', 'run_replace', 99 );
	}

	/**
	 * Append / prepend last-modified block to post content.
	 *
	 * @param string $content Original post content.
	 * @return string
	 */
	public function show_info( $content ) {
		if ( $this->is_elementor_page( get_the_ID() ) ) {
			return $content;
		}

		return $this->insert_info( $content );
	}

	/**
	 * Add the info to pages built with Elementor, after Elementor rendered them.
	 *
	 * @since 1.9.7
	 * @param string $content Post content.
	 * @return string
	 */
	public function show_info_elementor( $content ) {
		if ( ! $this->is_elementor_page( get_the_ID() ) ) {
			return $content;
		}

		// Not inside the Elementor editor preview.
		if ( \Elementor\Plugin::$instance->preview && \Elementor\Plugin::$instance->preview->is_preview_mode() ) {
			return $content;
		}

		return $this->insert_info( $content );
	}

	/**
	 * Whether a post is built with Elementor.
	 *
	 * @param int|false $post_id Post ID.
	 * @return bool
	 */
	private function is_elementor_page( $post_id ) {
		if ( ! $post_id || ! did_action( 'elementor/loaded' ) || ! class_exists( '\Elementor\Plugin' ) || empty( \Elementor\Plugin::$instance->documents ) ) {
			return false;
		}

		$document = \Elementor\Plugin::$instance->documents->get( $post_id );

		return $document && $document->is_built_with_elementor();
	}

	/**
	 * Append / prepend the info to the content.
	 *
	 * @param string $content Post content.
	 * @return string
	 */
	private function insert_info( $content ) {
		$position = $this->get_data( 'lmt_show_last_modified_time_date_post', 'before_content' );
		if ( ! in_array( $position, [ 'before_content', 'after_content' ], true ) ) {
			return $content;
		}

		$post_id = get_the_ID();
		if ( ! $post_id || ! $this->can_display( $post_id ) ) {
			return $content;
		}

		// Feeds: the main feed matched none of the archive choices, so every item
		// started with the info (category feeds did not, as category archives are
		// excluded by default). Feed readers show their own dates.
		if ( is_feed() && ! $this->do_filter( 'show_info_in_feed', false, $post_id ) ) {
			return $content;
		}

		if ( ! in_the_loop() && $this->do_filter( 'disable_post_loop', true ) ) {
			return $content;
		}

		// WordPress builds an automatic excerpt by running the_content, so the info
		// would become the start of every excerpt (archives, embeds, search).
		if ( doing_filter( 'get_the_excerpt' ) ) {
			return $content;
		}

		// Skip on archive-like pages when configured
		foreach ( $this->get_list( 'lmt_archives', self::DEFAULT_ARCHIVES ) as $archive ) {
			if ( $this->is_archive_page( $archive ) ) {
				return $content;
			}
		}

		$markup = $this->build_markup( $post_id );
		if ( '' === $markup ) {
			return $content;
		}

		$markup  = $this->wrapper( $markup, $post_id );
		$content = ( $position === 'before_content' )
			? $markup . $content
			: $content . $markup;

		return $this->do_filter( 'post_content_output', $content, $position, $markup, $post_id );
	}

	/**
	 * Replace original publish date via inline JS (footer).
	 */
	public function run_replace() {
		if ( ! is_singular() ) {
			return;
		}

		// The post of this page: by the footer, a theme or widget loop that did not
		// reset the global post may have left another one there.
		$post = get_post( get_queried_object_id() );
		if ( ! $post instanceof \WP_Post ) {
			return;
		}

		if ( 'replace_original' !== $this->get_data( 'lmt_show_last_modified_time_date_post', 'before_content' ) ) {
			return;
		}

		$selectors = trim( (string) $this->get_data( 'lmt_css_selectors', 'ul li.meta-date' ) );
		if ( '' === $selectors || ! $this->can_display( $post->ID ) ) {
			return;
		}

		$markup = $this->build_markup( $post->ID );
		if ( '' === $markup ) {
			return;
		}

		// Selectors are admin-controlled; encode them as a JS string literal so quotes
		// or line breaks cannot break out of the script.
		$selectors = wp_json_encode( str_replace( [ "\r", "\n" ], ' ', wp_strip_all_tags( $selectors ) ) );

		// Only the first match is the date of this post: later ones usually belong
		// to related or latest post lists, which must keep their own dates.
		$replace_all = (bool) $this->do_filter( 'replace_all_matches', false, $post->ID );

		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '<div class="wplmi-frontend-template" style="display:none;">' . $markup . '</div>';
		?>
		<script>
		( function() {
			var tpl = document.querySelector( '.wplmi-frontend-template' );
			if ( ! tpl ) { return; }
			var nodes;
			try {
				nodes = document.querySelectorAll( <?php echo $selectors; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> );
			} catch ( e ) {
				return;
			}
			Array.prototype.forEach.call( nodes, function( el, i ) {
				if ( i > 0 && ! <?php echo $replace_all ? 'true' : 'false'; ?> ) { return; }
				el.outerHTML = tpl.innerHTML;
			} );
		} )();
		</script>
		<?php
	}

	/**
	 * Checks shared by the auto insert and the "Replace Published Date" method.
	 *
	 * @since 1.9.7
	 * @param int $post_id Post ID.
	 * @return bool
	 */
	private function can_display( $post_id ) {
		if ( ! $this->is_enabled( 'enable_last_modified_cb' ) ) {
			return false;
		}

		if ( ! in_array( get_post_type( $post_id ), $this->get_list( 'lmt_custom_post_types_list', [ 'post' ] ), true ) ) {
			return false;
		}

		return 'yes' !== $this->get_meta( $post_id, '_lmt_disable' );
	}

	/**
	 * Build the auto-insert markup for a post, or an empty string when there is
	 * nothing to show (no template, or the post was not modified after the gap).
	 *
	 * @since 1.9.7
	 * @param int $post_id Post ID.
	 * @return string
	 */
	private function build_markup( $post_id ) {
		$template = trim( (string) $this->get_data( 'lmt_last_modified_info_template', $this->default_info_template() ) );
		if ( '' === $template || ! $this->is_past_gap( $post_id, (int) $this->get_data( 'lmt_gap_on_post', 0 ) ) ) {
			return '';
		}

		$type   = $this->do_filter( 'post_datetime_type', $this->get_data( 'lmt_last_modified_format_post', 'default' ), $post_id );
		$format = '';
		if ( 'default' === $type ) {
			$format = $this->do_filter( 'post_datetime_format', $this->validate_date_format( (string) $this->get_data( 'lmt_date_time_format', get_option( 'date_format' ) ), get_option( 'date_format' ) ), $post_id );
		}

		$date = $this->do_filter( 'post_formatted_date', $this->format_modified( $post_id, $type, $format ), $post_id );

		return $this->generate( $template, $post_id, $date, $this->get_author_id( $post_id, 'show_author_cb', 'lmt_show_author_list' ) );
	}

	/**
	 * Whether the post was modified at least `$gap` seconds after it was published.
	 *
	 * @since 1.9.7
	 * @param int|\WP_Post $post Post ID or object.
	 * @param int          $gap  Gap in seconds.
	 * @return bool
	 */
	protected function is_past_gap( $post, $gap ) {
		$published = (int) get_post_time( 'U', false, $post );
		$modified  = (int) get_post_modified_time( 'U', false, $post );

		return ( $modified - $published ) >= (int) $gap;
	}

	/**
	 * Format the modified date, or the time since the last change when `$type`
	 * is not "default". Human readable dates do not include the word "ago":
	 * that belongs to the HTML template (e.g. "Updated %post_modified% ago").
	 *
	 * @since 1.9.7
	 * @param int|\WP_Post $post   Post ID or object.
	 * @param string       $type   "default" or "human_readable".
	 * @param string       $format Date format, for the "default" type.
	 * @return string
	 */
	protected function format_modified( $post, $type, $format = '' ) {
		if ( 'default' === $type ) {
			return (string) $this->get_modified_date( $format, $post );
		}

		// Both values are in the site's local time.
		return human_time_diff( (int) get_post_modified_time( 'U', false, $post ), current_time( 'U' ) );
	}

	/**
	 * Author shown for the post: the last editor, or the custom author chosen in
	 * the settings. Falls back to the post author when no editor is recorded.
	 *
	 * @since 1.9.7
	 * @param int    $post_id     Post ID.
	 * @param string $display_key Setting (without the `lmt_` prefix) that holds "default" or "custom".
	 * @param string $custom_key  Setting that holds the custom author ID.
	 * @return int
	 */
	protected function get_author_id( $post_id, $display_key, $custom_key ) {
		if ( $this->is_equal( $display_key, 'custom' ) ) {
			$custom = absint( $this->get_data( $custom_key ) );
			if ( $custom ) {
				return $custom;
			}
		}

		$author_id = absint( $this->get_meta( $post_id, '_edit_last' ) );

		return $author_id ? $author_id : absint( get_post_field( 'post_author', $post_id ) );
	}

	/**
	 * Replace placeholders inside template.
	 *
	 * @param string $html
	 * @param int    $post_id
	 * @param string $timestamp
	 * @param int    $author_id
	 * @param string $schema    Optional schema mode; defaults to the "Schema Markup Mode" setting.
	 * @return string
	 */
	protected function generate( $html, $post_id, $timestamp, $author_id, $schema = null ) {
		// No wp_unslash(): settings, shortcode and block values carry no added slashes,
		// so it only removed backslashes the template really contains.
		$html = htmlspecialchars_decode( (string) $html );

		if ( null === $schema ) {
			$schema = $this->get_data( 'lmt_enable_jsonld_markup_cb', 'disable' );
		}

		// Inline (microdata) schema: wrap the date in <time itemprop="dateModified">.
		if ( 'inline' === $schema && ! $this->is_archive() ) {
			// GMT: before WordPress 5.3 the local time was printed with "+00:00".
			$datetime  = get_post_modified_time( 'Y-m-d\TH:i:sP', true, $post_id );
			$timestamp = sprintf(
				'<time itemprop="dateModified" datetime="%1$s">%2$s</time>',
				esc_attr( $datetime ),
				esc_html( $timestamp )
			);
		}

		// Original author of *this* post (not the global $authordata, which can point
		// to another post when used in the footer or with the shortcode's id attribute).
		$original_author = esc_html( get_the_author_meta( 'display_name', (int) get_post_field( 'post_author', $post_id ) ) );

		// Author data
		// Escaped (quotes included), so a name cannot break out of an attribute
		// such as title="%author_name%" in a template.
		$author_name   = esc_html( get_the_author_meta( 'display_name', $author_id ) );
		$author_url    = esc_url( get_the_author_meta( 'url', $author_id ) );
		$author_email  = esc_html( sanitize_email( get_the_author_meta( 'user_email', $author_id ) ) );
		// The archive address contains the user's login-based nicename: only for
		// users with published posts (whose archive is public anyway).
		$author_posts  = $this->has_public_posts( $author_id ) ? esc_url( get_author_posts_url( $author_id ) ) : '';

		// Post data
		$date_format = $this->do_filter( 'post_published_date_format', get_option( 'date_format' ), $post_id );
		$published   = esc_html( get_post_time( $date_format, false, $post_id, true ) );
		$permalink   = esc_url( get_permalink( $post_id ) );
		$categories  = get_the_category_list( $this->do_filter( 'post_categories_separator', ', ', $post_id ), '', $post_id );
		$comments    = get_comments_number( $post_id );

		$replacements = [
			'%original_author_name%' => $original_author,
			'%post_original_author%' => $original_author,
			'%author_name%'          => $author_name,
			'%post_author%'          => $author_name,
			// The default template links the name with %author_url%: without a
			// website, use the archive of a user who has published posts (it is
			// public anyway), else the post itself, so an editor's login name
			// (part of the archive address) is not revealed.
			'%author_url%'           => '' !== $author_url ? $author_url : ( '' !== $author_posts ? $author_posts : $permalink ),
			'%author_website%'       => $author_url,
			'%author_email%'         => $author_email,
			// Without published posts: the post itself, as %author_url% does.
			'%author_archive%'       => '' !== $author_posts ? $author_posts : $permalink,
			'%author_posts_url%'     => '' !== $author_posts ? $author_posts : $permalink,
			'%post_published%'       => $published,
			'%published_date%'       => $published,
			'%post_link%'            => $permalink,
			'%post_categories%'      => $categories,
			'%comment_count%'        => (int) $comments,
			'%post_modified%'        => $timestamp,
			'%modified_date%'        => $timestamp,
		];

		$html = str_replace( array_keys( $replacements ), array_values( $replacements ), $html );
		$html = $this->do_filter( 'post_tags', $html, $post_id );
		$html = str_replace( [ "\r", "\n" ], '', $html );

		$allowed = wp_kses_allowed_html( 'post' );
		$allowed['time'] = [
			'class'    => true,
			'itemprop' => true,
			'datetime' => true,
		];

		return wp_kses( $html, $allowed );
	}

	/**
	 * Wrap generated markup.
	 *
	 * @param string $content
	 * @param int    $post_id
	 * @param bool   $remove
	 * @param bool   $wrap
	 * @param string $output_type
	 * @param string $element
	 * @return string
	 */
	protected function wrapper( $content, $post_id, $remove = false, $wrap = false, $output_type = 'post', $element = 'p' ) {
		$element = $this->do_filter( $output_type . '_wrapper_element', $element, $post_id );

		if ( $this->do_filter( $output_type . '_remove_auto_p', $remove, $post_id ) ) {
			$content = preg_replace( '/<p[^>]*>(.*)<\/p[^>]*>/i', '$1', $content );
		}

		if ( $this->do_filter( $output_type . '_wrapper', $wrap, $post_id ) ) {
			$content = sprintf(
				'<%1$s class="wplmi-%2$s post-last-modified">%3$s</%1$s>',
				tag_escape( $element ),
				esc_attr( $output_type ),
				$content
			);
		}

		return $content;
	}

	/**
	 * Check one of the archive choices (a conditional tag name) on this request.
	 *
	 * "All Post Type Archives" is stored as `is_tax`, which only matches custom
	 * taxonomy archives; it now also matches post type archives, as its label says.
	 *
	 * @since 1.9.7
	 * @param string $archive Conditional tag name from $functions.
	 * @return bool
	 */
	protected function is_archive_page( $archive ) {
		if ( ! in_array( $archive, $this->functions, true ) || ! is_callable( $archive ) ) {
			return false;
		}

		if ( 'is_tax' === $archive && is_post_type_archive() ) {
			return true;
		}

		return (bool) $archive();
	}

	/**
	 * Determine whether current request is an archive page.
	 *
	 * @return bool
	 */
	private function is_archive() {
		// A static front page is a single page (is_front_page() is true for it too),
		// so it keeps its <time itemprop="dateModified"> markup.
		return is_archive() || is_tax() || is_home() || ( is_front_page() && ! is_singular() ) || is_search() || is_404();
	}
}
