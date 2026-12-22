<?php
/**
 * Settings callbacks.
 *
 * @since      1.7.0
 * @package    WP Last Modified Info
 * @subpackage Wplmi\Api\Callbacks
 * @author     Sayan Datta <iamsayan@protonmail.com>
 */

namespace Wplmi\Api\Callbacks;

use Wplmi\Helpers\Fields;
use Wplmi\Helpers\Hooker;
use Wplmi\Helpers\HelperFunctions;

defined( 'ABSPATH' ) || exit;

class ManagerCallbacks
{
	use Fields;
    use HelperFunctions;
    use Hooker;

	/* ==============================================================================================
                                            Post Options
    ============================================================================================== */

	public function enable_plugin( $args ) {
		$this->do_field( [
			'type'        => 'checkbox',
			'id'          => $args['label_for'],
			'name'        => 'lmt_enable_last_modified_cb',
			'checked'     => 1 == $this->get_data( 'lmt_enable_last_modified_cb' ),
			'description' => __( 'Main switch for the info on your posts and for the [lmt-post-modified-info] shortcode.', 'wp-last-modified-info' ),
		] );
	}

	public function display_method( $args ) {
		$this->do_field( [
			'type'        => 'select',
			'id'          => $args['label_for'],
			'name'        => 'lmt_show_last_modified_time_date_post',
			'value'       => $this->get_data( 'lmt_show_last_modified_time_date_post', 'before_content' ),
			'description' => __( 'Where the info appears on single posts. You can turn it off on one post with Hide on Frontend in the editor. With Manual, add the [lmt-post-modified-info] shortcode where you want it.', 'wp-last-modified-info' ),
			'options'     => [
				'before_content'   => __( 'Before Content', 'wp-last-modified-info' ),
				'after_content'    => __( 'After Content', 'wp-last-modified-info' ),
				'replace_original' => __( 'Replace Published Date', 'wp-last-modified-info' ),
				'manual'           => __( 'Manual (use shortcode)', 'wp-last-modified-info' ),
			],
			'show_if'     => 'wplmi_enable_plugin',
		] );
	}

	public function date_type( $args ) {
		$this->do_field( [
			'type'        => 'select',
			'id'          => $args['label_for'],
			'name'        => 'lmt_last_modified_format_post',
			'value'       => $this->get_data( 'lmt_last_modified_format_post', 'default' ),
			'description' => __( 'Traditional shows a date, such as "December 14, 2026". Human readable shows the time since the change, such as "3 days".', 'wp-last-modified-info' ),
			'options'     => [
				'default'        => __( 'Traditional Format', 'wp-last-modified-info' ),
				'human_readable' => __( 'Human Readable Format', 'wp-last-modified-info' ),
			],
			'show_if'     => 'wplmi_enable_plugin',
		] );
	}

	public function date_format( $args ) {
		$this->do_field( [
			'id'          => $args['label_for'],
			'name'        => 'lmt_date_time_format',
			'value'       => $this->get_data( 'lmt_date_time_format', get_option( 'date_format' ) ),
			/* translators: %s: Link to the date format documentation. */
			'description' => sprintf( __( 'Date format of the info and of the [lmt-post-modified-info] shortcode. The Template Tags tab has its own. %s', 'wp-last-modified-info' ), '<a href="https://wordpress.org/documentation/article/customize-date-and-time-format/" target="_blank" rel="noopener">' . __( 'Learn more', 'wp-last-modified-info' ) . '</a>' ),
			'condition'   => [ 'wplmi_date_type', '=', 'default' ],
			'show_if'     => 'wplmi_enable_plugin',
		] );
	}

	public function time_gap( $args ) {
		$this->do_field( [
			'type'        => 'select',
			'id'          => $args['label_for'],
			'name'        => 'lmt_gap_on_post',
			'value'       => $this->get_data( 'lmt_gap_on_post', '0' ),
			'description' => __( 'Show the info only when the post was modified at least this long after it was published.', 'wp-last-modified-info' ),
			'options'     => [
				'0'       => __( 'No Gap', 'wp-last-modified-info' ),
				'86400'   => __( '1 day (24 hours)', 'wp-last-modified-info' ),
				'172800'  => __( '2 days (48 hours)', 'wp-last-modified-info' ),
				'259200'  => __( '3 days (72 hours)', 'wp-last-modified-info' ),
				'432000'  => __( '5 days (120 hours)', 'wp-last-modified-info' ),
				'604800'  => __( '7 days (168 hours)', 'wp-last-modified-info' ),
				'1296000' => __( '15 days (360 hours)', 'wp-last-modified-info' ),
				'2592000' => __( '30 days (720 hours)', 'wp-last-modified-info' ),
			],
			'show_if'     => 'wplmi_enable_plugin',
		] );
	}

	public function author_display( $args ) {
		$this->do_field( [
			'type'        => 'select',
			'id'          => $args['label_for'],
			'name'        => 'lmt_show_author_cb',
			'value'       => $this->get_data( 'lmt_show_author_cb', 'default' ),
			'description' => __( 'Show the user who last edited each post, or the same author on every post.', 'wp-last-modified-info' ),
			'options'     => [
				'default' => __( 'Last Modified Author', 'wp-last-modified-info' ),
				'custom'  => __( 'Custom Author', 'wp-last-modified-info' ),
			],
			'show_if'     => 'wplmi_enable_plugin',
		] );
	}

	/**
	 * Users for the Custom Author lists, read once for both.
	 *
	 * By default only users who can write posts: all users meant one huge list
	 * (and two full user queries) on shops with many customer accounts. The
	 * saved user is always in the list.
	 *
	 * @since 1.9.10
	 * @param mixed $selected Saved user ID.
	 * @return array ID => display name.
	 */
	private function author_options( $selected ) {
		static $users = null;
		if ( null === $users ) {
			$args = $this->do_filter( 'custom_author_list_selection', [] );
			if ( empty( $args ) ) {
				// The `capability` argument exists from WordPress 5.9; `who` before.
				$args = version_compare( get_bloginfo( 'version' ), '5.9', '>=' ) ? [ 'capability' => 'edit_posts' ] : [ 'who' => 'authors' ];
				$args['orderby'] = 'display_name';
			}
			$users = $this->get_users( $args );
		}

		$options = $users;
		$user    = $selected ? get_userdata( (int) $selected ) : false;
		if ( $user && ! isset( $options[ $user->ID ] ) ) {
			$options[ $user->ID ] = $user->display_name;
		}

		return $options;
	}

	public function author_list( $args ) {
		$this->do_field( [
			'type'        => 'select',
			'id'          => $args['label_for'],
			'name'        => 'lmt_show_author_list',
			'value'       => $this->get_data( 'lmt_show_author_list' ),
			'description' => __( 'The author shown on every post.', 'wp-last-modified-info' ),
			'options'     => $this->author_options( $this->get_data( 'lmt_show_author_list' ) ),
			'condition'   => [ 'wplmi_author_display', '=', 'custom' ],
			'show_if'     => 'wplmi_enable_plugin',
		] );
	}

	public function archives( $args ) {
		$this->do_field( [
			'type'        => 'multiple',
			'id'          => $args['label_for'],
			'name'        => 'lmt_archives',
			'value'       => $this->get_list( 'lmt_archives', \Wplmi\Core\Frontend\PostView::DEFAULT_ARCHIVES ),
			'description' => __( 'Archive pages where the info is not added.', 'wp-last-modified-info' ),
			'options'     => [
				'is_home'       => __( 'Home Page', 'wp-last-modified-info' ),
				'is_front_page' => __( 'Front Page', 'wp-last-modified-info' ),
				'is_author'     => __( 'Author Archive', 'wp-last-modified-info' ),
				'is_category'   => __( 'Post Category Archive', 'wp-last-modified-info' ),
				'is_tag'        => __( 'Post Tag Archive', 'wp-last-modified-info' ),
				'is_search'     => __( 'Search Page', 'wp-last-modified-info' ),
				'is_archive'    => __( 'All Post Archives', 'wp-last-modified-info' ),
				'is_tax'        => __( 'All Post Type Archives', 'wp-last-modified-info' ),
			],
			'condition'   => [ 'wplmi_display_method', '=', [ 'before_content', 'after_content' ] ],
			'show_if'     => 'wplmi_enable_plugin',
		] );
	}

	public function selectors( $args ) {
		$this->do_field( [
			'id'          => $args['label_for'],
			'name'        => 'lmt_css_selectors',
			'value'       => $this->get_data( 'lmt_css_selectors', 'ul li.meta-date' ),
			'description' => __( 'CSS selector of the published date your theme prints; the info replaces it. It does not work with every theme, so check your posts after saving, and clear your cache.', 'wp-last-modified-info' ),
			'condition'   => [ 'wplmi_display_method', '=', 'replace_original' ],
			'show_if'     => 'wplmi_enable_plugin',
		] );
	}

	public function display_info( $args ) {
		$default = $this->default_info_template();
		$this->do_field( [
			'type'        => 'textarea',
			'id'          => $args['label_for'],
			'name'        => 'lmt_last_modified_info_template',
			'value'       => $this->get_data( 'lmt_last_modified_info_template', $default ),
			'description' => $this->generate_template_tags( [ 'author_name', 'author_url', 'author_email', 'author_archive', 'post_published', 'post_link', 'post_modified' ] ),
			'show_if'     => 'wplmi_enable_plugin',
		] );
	}

	public function post_types( $args ) {
		$this->do_field( [
			'type'        => 'multiple',
			'id'          => $args['label_for'],
			'name'        => 'lmt_custom_post_types_list',
			'value'       => $this->get_list( 'lmt_custom_post_types_list', [ 'post' ] ),
			'description' => __( 'Post types that get the info.', 'wp-last-modified-info' ),
			'class'       => 'wplmi-post-types',
			'options'     => $this->get_post_types(),
			'condition'   => [ 'wplmi_display_method', '!=', 'manual' ],
			'show_if'     => 'wplmi_enable_plugin',
		] );
	}

	/* ==============================================================================================
                                            Template Tags
	============================================================================================== */

	public function template_date_type( $args ) {
		$this->do_field( [
			'type'        => 'select',
			'id'          => $args['label_for'],
			'name'        => 'lmt_last_modified_format_tt',
			'value'       => $this->get_data( 'lmt_last_modified_format_tt', 'default' ),
			'description' => __( 'Traditional shows a date, such as "December 14, 2026". Human readable shows the time since the change, such as "3 days".', 'wp-last-modified-info' ),
			'options'     => [
				'default'        => __( 'Traditional Format', 'wp-last-modified-info' ),
				'human_readable' => __( 'Human Readable Format', 'wp-last-modified-info' ),
			],
		] );
	}

	public function template_date_format( $args ) {
		$this->do_field( [
			'id'          => $args['label_for'],
			'name'        => 'lmt_tt_set_format_box',
			'value'       => $this->get_data( 'lmt_tt_set_format_box', get_option( 'date_format' ) ),
			/* translators: %s: Link to the date format documentation. */
			'description' => sprintf( __( 'Date format of the template tags only. The Display tab has its own. %s', 'wp-last-modified-info' ), '<a href="https://wordpress.org/documentation/article/customize-date-and-time-format/" target="_blank" rel="noopener">' . __( 'Learn more', 'wp-last-modified-info' ) . '</a>' ),
			'condition'   => [ 'wplmi_template_date_type', '=', 'default' ],
		] );
	}

	public function template_author_display( $args ) {
		$this->do_field( [
			'type'        => 'select',
			'id'          => $args['label_for'],
			'name'        => 'lmt_show_author_tt_cb',
			'value'       => $this->get_data( 'lmt_show_author_tt_cb', 'default' ),
			'description' => __( 'Show the user who last edited each post, or the same author on every post.', 'wp-last-modified-info' ),
			'options'     => [
				'default' => __( 'Last Modified Author', 'wp-last-modified-info' ),
				'custom'  => __( 'Custom Author', 'wp-last-modified-info' ),
			],
		] );
	}

	public function template_author_list( $args ) {
		$this->do_field( [
			'type'        => 'select',
			'id'          => $args['label_for'],
			'name'        => 'lmt_show_author_list_tt',
			'value'       => $this->get_data( 'lmt_show_author_list_tt' ),
			'description' => __( 'The author shown on every post.', 'wp-last-modified-info' ),
			'options'     => $this->author_options( $this->get_data( 'lmt_show_author_list_tt' ) ),
			'condition'   => [ 'wplmi_template_author_display', '=', 'custom' ],
		] );
	}

	public function template_display_info( $args ) {
		$default = $this->default_info_template();
		$this->do_field( [
			'type'        => 'textarea',
			'id'          => $args['label_for'],
			'name'        => 'lmt_last_modified_info_template_tt',
			'value'       => $this->get_data( 'lmt_last_modified_info_template_tt', $default ),
			'description' => $this->generate_template_tags( [ 'author_name', 'author_url', 'author_email', 'author_archive', 'post_published', 'post_link', 'post_modified' ] ),
		] );
	}

	/* ==============================================================================================
                                            Schema Options
    ============================================================================================== */

	public function enable_schema( $args ) {
		$this->do_field( [
			'type'        => 'select',
			'id'          => $args['label_for'],
			'name'        => 'lmt_enable_jsonld_markup_cb',
			'value'       => $this->get_data( 'lmt_enable_jsonld_markup_cb', 'disable' ),
			'description' => __( 'Default Mode adds a JSON-LD block with the modified date. Inline Mode marks the date in the info as the modified date. Compatibility Mode replaces the published date that your SEO plugin or theme prints with the modified date (tested with Yoast SEO, Rank Math, All in One SEO, SEOPress and others). Your stored content is never changed.', 'wp-last-modified-info' ),
			'options'     => [
				'enable'    => __( 'Default Mode (CreativeWork)', 'wp-last-modified-info' ),
				'inline'    => __( 'Inline Mode (MicroData)', 'wp-last-modified-info' ),
				'comp_mode' => __( 'Compatibility Mode (Advanced)', 'wp-last-modified-info' ),
				'disable'   => __( 'Disable Schema Markup', 'wp-last-modified-info' ),
			],
		] );
	}

	public function schema_post_types( $args ) {
		$this->do_field( [
			'type'        => 'multiple',
			'id'          => $args['label_for'],
			'name'        => 'lmt_enable_jsonld_markup_post_types',
			'value'       => $this->get_list( 'lmt_enable_jsonld_markup_post_types', [ 'post' ] ),
			'description' => __( 'Post types that get the JSON-LD block.', 'wp-last-modified-info' ),
			'class'       => 'wplmi-post-types',
			'options'     => $this->get_post_types(),
			'condition'   => [ 'wplmi_enable_schema', '=', 'enable' ],
		] );
	}

	public function enhanced_schema( $args ) {
		$this->do_field( [
			'type'        => 'checkbox',
			'id'          => $args['label_for'],
			'name'        => 'lmt_enable_schema_support_cb',
			'checked'     => 1 == $this->get_data( 'lmt_enable_schema_support_cb' ),
			'description' => __( 'Adds the WebPage schema type to the page\'s html tag. Turn it on only if your theme has no schema markup at all; test your page with a structured data tool first.', 'wp-last-modified-info' ),
			'condition'   => [ 'wplmi_enable_schema', '=', 'inline' ],
		] );
	}

	/* ==============================================================================================
                                            Notification Options
	============================================================================================== */

	public function enable_notification( $args ) {
		$this->do_field( [
			'type'        => 'checkbox',
			'id'          => $args['label_for'],
			'name'        => 'lmt_enable_notification_cb',
			'checked'     => 1 == $this->get_data( 'lmt_enable_notification_cb' ),
			'description' => __( 'E-mail the changes whenever someone edits a post.', 'wp-last-modified-info' ),
		] );
	}

	public function author_notification( $args ) {
		$this->do_field( [
			'type'        => 'checkbox',
			'id'          => $args['label_for'],
			'name'        => 'lmt_enable_author_noti_cb',
			'checked'     => 1 == $this->get_data( 'lmt_enable_author_noti_cb' ),
			'description' => __( 'Also e-mail the post\'s author.', 'wp-last-modified-info' ),
			'show_if'     => 'wplmi_enable_notification',
		] );
	}

	public function draft_notification( $args ) {
		$this->do_field( [
			'type'        => 'checkbox',
			'id'          => $args['label_for'],
			'name'        => 'lmt_enable_draft_noti_cb',
			'checked'     => 1 == $this->get_data( 'lmt_enable_draft_noti_cb' ),
			'description' => __( 'Also e-mail changes to drafts, including when a draft is published.', 'wp-last-modified-info' ),
			'show_if'     => 'wplmi_enable_notification',
		] );
	}

	public function recipients_list( $args ) {
		$this->do_field( [
			'id'         => $args['label_for'],
			'name'        => 'lmt_email_recipient',
			'value'       => $this->get_data( 'lmt_email_recipient', get_bloginfo( 'admin_email' ) ),
			'description' => __( 'E-mail addresses that get the notifications. Press Enter after each one.', 'wp-last-modified-info' ),
			'attributes' => [
				'placeholder' => get_bloginfo( 'admin_email' ),
			],
			'show_if'    => 'wplmi_enable_notification',
		] );
	}

	public function notification_post_types( $args ) {
		$this->do_field( [
			'type'        => 'multiple',
			'id'          => $args['label_for'],
			'name'        => 'lmt_enable_noti_post_types',
			'value'       => $this->get_list( 'lmt_enable_noti_post_types', [ 'post' ] ),
			'description' => __( 'Post types whose changes are e-mailed.', 'wp-last-modified-info' ),
			'class'       => 'wplmi-post-types',
			'options'     => $this->get_post_types(),
			'show_if'     => 'wplmi_enable_notification',
		] );
	}

	public function email_notification_subject( $args ) {
		$this->do_field( [
			'type'        => 'textarea',
			'id'          => $args['label_for'],
			'name'        => 'lmt_email_subject',
			'value'       => $this->get_data( 'lmt_email_subject', $this->default_email_subject() ),
			'description' => $this->generate_template_tags( [ 'post_title', 'post_type', 'author_name', 'modified_author_name', 'site_name', 'site_url', 'current_time' ], 'more-features/email-notifications.md', 'placeholders' ),
			'attributes'  => [
				'rows' => 2,
				'cols' => 100,
			],
			'show_if'     => 'wplmi_enable_notification',
		] );
	}

	public function email_notification_message( $args ) {
		$default = $this->default_email_message();
		$this->do_field( [
			'type'        => 'wp_editor',
			'id'          => $args['label_for'],
			'name'        => 'lmt_email_message',
			'value'       => $this->get_data( 'lmt_email_message', $default ),
			'description' => $this->generate_template_tags( [ 'post_title', 'post_type', 'author_name', 'modified_author_name', 'post_link', 'post_edit_link', 'post_diff', 'site_name', 'site_url', 'admin_email', 'current_time' ], 'more-features/email-notifications.md', 'placeholders' ),
			'show_if'     => 'wplmi_enable_notification',
		] );
	}

	/* ==============================================================================================
                                                Misc Options
	============================================================================================== */

	public function admin_bar( $args ) {
		$this->do_field( [
			'type'        => 'checkbox',
			'id'          => $args['label_for'],
			'name'        => 'lmt_enable_on_admin_bar_cb',
			'checked'     => 1 == $this->get_data( 'lmt_enable_on_admin_bar_cb' ),
			'description' => __( 'Show the last modified date on the admin bar when you view a post on your site.', 'wp-last-modified-info' ),
		] );
    }

	public function lock_new_posts( $args ) {
		$this->do_field( [
			'type'        => 'checkbox',
			'id'          => $args['label_for'],
			'name'        => 'lmt_lock_new_posts',
			'checked'     => 1 == $this->get_data( 'lmt_lock_new_posts' ),
			'description' => __( 'Check Lock Modified Date on every new post, page and custom post, so small changes after publishing (a category, a tag, a typo) do not change the modified date. You can uncheck it on each post. Existing posts are not changed; use Check All on the Tools tab for those.', 'wp-last-modified-info' ),
		] );
	}

	public function disable_plugin_info( $args ) {
		$this->do_field( [
			'type'        => 'checkbox',
			'id'          => $args['label_for'],
			'name'        => 'lmt_disable_plugin_info',
			'checked'     => 1 == $this->get_data( 'lmt_disable_plugin_info' ),
			'description' => __( 'Do not show when each plugin was last updated on the Plugins screen.', 'wp-last-modified-info' ),
		] );
	}

	public function admin_sort_order( $args ) {
		$this->do_field( [
			'type'        => 'select',
			'id'          => $args['label_for'],
			'name'        => 'lmt_admin_default_sort_order',
			'value'       => $this->get_data( 'lmt_admin_default_sort_order', 'default' ),
			'description' => __( 'Order of the post lists in the admin.', 'wp-last-modified-info' ),
			'options'     => [
				'default'   => __( 'Default Order', 'wp-last-modified-info' ),
				'modified'  => __( 'Modified Post First', 'wp-last-modified-info' ),
				'published' => __( 'Modified Post Last', 'wp-last-modified-info' ),
			],
		] );
    }

	public function sort_order( $args ) {
		$this->do_field( [
			'type'        => 'select',
			'id'          => $args['label_for'],
			'name'        => 'lmt_default_sort_order',
			'value'       => $this->get_data( 'lmt_default_sort_order', 'default' ),
			'description' => __( 'Order of posts on your blog page and on category and tag archives.', 'wp-last-modified-info' ),
			'options'     => [
				'default'   => __( 'Default Order', 'wp-last-modified-info' ),
				'modified'  => __( 'Modified Post First', 'wp-last-modified-info' ),
				'published' => __( 'Modified Post Last', 'wp-last-modified-info' ),
			],
		] );
	}

	public function replace_date( $args ) {
		$this->do_field( [
			'type'        => 'select',
			'id'          => $args['label_for'],
			'name'        => 'lmt_replace_published_date',
			'value'       => $this->get_data( 'lmt_replace_published_date', 'none' ),
			'description' => __( 'Change the published dates your theme prints. Convert to Modified Date shows the modified date in their place. Hide from Search Engines removes them from the page. If an empty icon or label is left, hide it with Custom CSS. Turn off schema markup while you use this.', 'wp-last-modified-info' ),
			'options'     => [
				'none'    => __( 'Disable', 'wp-last-modified-info' ),
				'replace' => __( 'Convert to Modified Date', 'wp-last-modified-info' ),
				'remove'  => __( 'Hide from Search Engines', 'wp-last-modified-info' ),
			],
		] );
	}

	public function custom_field_format( $args ) {
		$this->do_field( [
			'id'          => $args['label_for'],
			'name'        => 'lmt_custom_field_format',
			'value'       => $this->get_data( 'lmt_custom_field_format', get_option( 'date_format' ) . ' @ ' . get_option( 'time_format' ) ),
			'description' => sprintf(
				/* translators: 1: Custom field name, 2: Example date-only format, 3: Link to the date format documentation. */
				__( 'Format of the %1$s custom field, which page builders and themes can show (for example with Divi Dynamic Content or Elementor). Use %2$s to show the date only. Applies to all posts at once. %3$s', 'wp-last-modified-info' ),
				'<code>wp_last_modified_info</code>',
				'<code>' . esc_html( get_option( 'date_format' ) ) . '</code>',
				'<a href="https://wordpress.org/documentation/article/customize-date-and-time-format/" target="_blank" rel="noopener">' . __( 'Learn more', 'wp-last-modified-info' ) . '</a>'
			),
		] );
	}

	public function custom_css( $args ) {
		$this->do_field( [
			'type'        => 'textarea',
			'id'          => $args['label_for'],
			'name'        => 'lmt_custom_style_box',
			'value'       => (string) $this->get_data( 'lmt_custom_style_box', '' ),
			/* translators: %s: Tag */
			'description' => sprintf( __( 'CSS for the info. Do not add a %s tag.', 'wp-last-modified-info' ), '<code>&lt;style&gt;</code>' ),
		] );
    }

	public function delete_data( $args ) {
		$this->do_field( [
			'type'        => 'checkbox',
			'id'          => $args['label_for'],
			'name'        => 'lmt_del_plugin_data_cb',
			'checked'     => 1 == $this->get_data( 'lmt_del_plugin_data_cb' ),
			'description' => __( 'Delete the plugin\'s settings and post data when you delete the plugin.', 'wp-last-modified-info' ),
		] );
    }

	/**
	 * Generate template tags output.
	 *
	 * @since 1.8.0
	 * @param array  $tags         Placeholder names, without the % signs.
	 * @param string $doc_page     Docs page, relative to the docs/ folder.
	 * @param string $use_anchor   Section of that page the "Use these tags" link opens.
	 * @return string
	 */
	private function generate_template_tags( $tags, $doc_page = 'show-the-date/html-template.md', $use_anchor = 'examples' ) {
		ob_start() ?>
		<div class="dynamic-tags">
			<div class="dynamic-tags-label">
				<span class="dynamic-tags-title"><?php esc_html_e( 'Click a tag to insert it at the cursor.', 'wp-last-modified-info' ); ?></span>
				<span class="dynamic-tags-links">
					<a href="<?php echo esc_url( $this->docs_url( $doc_page, 'placeholders' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'What each tag shows', 'wp-last-modified-info' ); ?></a>
					<a href="<?php echo esc_url( $this->docs_url( $doc_page, $use_anchor ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Examples', 'wp-last-modified-info' ); ?></a>
				</span>
			</div>
			<div class="dynamic-tags-content"><?= $this->get_available_tags( $tags ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
		</div>
		<?php
		return ob_get_clean();
	}

	/**
	 * Get available template tags.
	 *
	 * @param $tags
	 * @return string
	 * @since 1.8.0
	 */
	private function get_available_tags( $tags ): string {
		$content = [];
		foreach ( $tags as $tag ) {
			// A button, so the tags can be inserted with the keyboard too.
			$content[] = sprintf(
				'<button type="button" class="click-to-copy" title="%1$s">%%%2$s%%</button>',
				/* translators: %s: Template tag, such as %post_title%. */
				esc_attr( sprintf( __( 'Insert %s', 'wp-last-modified-info' ), '%' . $tag . '%' ) ),
				esc_html( $tag )
			);
		}

		return join( ' ', $content );
	}
}
