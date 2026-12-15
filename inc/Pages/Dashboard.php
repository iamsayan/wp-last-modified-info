<?php
/**
 * Dashboard actions.
 *
 * @since      1.7.0
 * @package    WP Last Modified Info
 * @subpackage Wplmi\Pages
 * @author     Sayan Datta <iamsayan@protonmail.com>
 */

namespace Wplmi\Pages;

use Wplmi\Helpers\Hooker;
use Wplmi\Api\SettingsApi;
use Wplmi\Helpers\HelperFunctions;
use Wplmi\Api\Callbacks\AdminCallbacks;
use Wplmi\Api\Callbacks\ManagerCallbacks;

defined( 'ABSPATH' ) || exit;

/**
 * Dashboard class.
 */
class Dashboard
{
	use HelperFunctions;
    use Hooker;

	/**
	 * Settings.
	 *
	 * @var object
	 */
	public $settings;

	/**
	 * Callbacks.
	 *
	 * @var AdminCallbacks
	 */
	public $callbacks;

	/**
	 * Callback Managers.
	 *
	 * @var ManagerCallbacks
	 */
	public $callbacks_manager;

	/**
	 * Settings pages.
	 *
	 * @var array
	 */
	public $pages = [];

	/**
	 * Settings sub-pages.
	 *
	 * @var array
	 */
	public $sub_pages = [];

	/**
	 * Settings screen layout, see get_layout().
	 *
	 * @var array|null
	 */
	private $layout = null;

	/**
	 * Register functions.
	 */
	public function register() {
		$this->action( 'after_setup_theme', 'load', 1 );
	}

	/**
	 * Load dashboard.
	 */
	public function load() {
		$this->settings = new SettingsApi();
		$this->callbacks = new AdminCallbacks();
		$this->callbacks_manager = new ManagerCallbacks();

		$this->setSubPages();

		$this->setSettings();
		$this->setSections();
		$this->setFields();

		$this->settings->addSubPages( $this->sub_pages )->register();
	}

	/**
	 * Register plugin pages.
	 */
	public function setSubPages() {
		$this->sub_pages = [
			[
				'parent_slug' => 'options-general.php',
				'page_title'  => __( 'WP Last Modified Info', 'wp-last-modified-info' ),
				'menu_title'  => __( 'WP Last Modified Info', 'wp-last-modified-info' ),
				'capability'  => 'manage_options',
				'menu_slug'   => 'wp-last-modified-info',
				'callback'    => [ $this->callbacks, 'adminDashboard' ],
			],
		];
	}

	/**
	 * Register plugin settings.
	 */
	public function setSettings() {
		$args = [
			[
				'option_group' => 'wplmi_plugin_settings_fields',
				'option_name'  => 'lmt_plugin_global_settings',
				'callback'     => [
					'sanitize_callback' => [ $this, 'sanitizeOutput' ],
				],
			],
		];

		$this->settings->setSettings( $args );
	}

	/**
	 * Register plugin sections: one per section of each tab.
	 */
	public function setSections() {
		$args = [];
		foreach ( $this->get_layout() as $tab => $data ) {
			foreach ( $data['sections'] as $section => $section_data ) {
				$args[] = [
					'id'       => 'wplmi_plugin_' . $tab . '_' . $section . '_section',
					'title'    => $section_data['title'],
					'callback' => null,
					'page'     => 'wplmi_plugin_' . $tab . '_option',
				];
			}
		}

		$this->settings->setSections( $args );
	}

	/**
	 * Register settings fields.
	 */
	public function setFields() {
		$args = [];
		foreach ( $this->get_layout() as $tab => $data ) {
			foreach ( $data['sections'] as $section => $section_data ) {
				foreach ( $section_data['fields'] as $field => $title ) {
					$args[] = [
						'id'       => $field,
						'title'    => $title,
						'callback' => [ $this->callbacks_manager, $field ],
						'page'     => 'wplmi_plugin_' . $tab . '_option',
						'section'  => 'wplmi_plugin_' . $tab . '_' . $section . '_section',
						'args'     => [
							'label_for' => 'wplmi_' . $field,
							'class'     => 'wplmi_el_' . $field,
						],
					];
				}
			}
		}

		$this->settings->setFields( $args );

		// The settings page renders the same layout (see templates/admin.php).
		$this->callbacks->layout  = $this->get_layout();
		$this->callbacks->manager = $this->callbacks_manager;
	}

	/**
	 * The settings screen: tabs, their sections and the fields of each section.
	 *
	 * Each field key is a ManagerCallbacks method; the option key it saves is set
	 * there and never changes when a field moves to another tab or section.
	 *
	 * @since 1.9.8 Grouped by what each setting affects: what visitors see
	 *              (Display), template tags, search engines, e-mails, and the
	 *              editor and admin screens. Labels are consistent across tabs.
	 * @return array
	 */
	public function get_layout() {
		if ( null !== $this->layout ) {
			return $this->layout;
		}

		$this->layout = [
			'display'      => [
				'label'    => __( 'Display', 'wp-last-modified-info' ),
				'icon'     => 'visibility',
				'sections' => [
					'automatic' => [
						'title'       => __( 'Automatic Display', 'wp-last-modified-info' ),
						'description' => __( 'Add the last modified info to your posts without editing your theme.', 'wp-last-modified-info' ),
						'fields'      => [
							'enable_plugin'  => __( 'Show Info on Frontend', 'wp-last-modified-info' ),
							'display_method' => __( 'Display Method', 'wp-last-modified-info' ),
							'post_types'     => __( 'Post Types', 'wp-last-modified-info' ),
							'archives'       => __( 'Hide on Archives', 'wp-last-modified-info' ),
							'selectors'      => __( 'Post Date CSS Selectors', 'wp-last-modified-info' ),
						],
					],
					'format'    => [
						'title'       => __( 'Date and Author', 'wp-last-modified-info' ),
						'description' => __( 'How the date and the author name appear in the info and in the [lmt-post-modified-info] shortcode.', 'wp-last-modified-info' ),
						'fields'      => [
							'date_type'      => __( 'Date Style', 'wp-last-modified-info' ),
							'date_format'    => __( 'Date Time Format', 'wp-last-modified-info' ),
							'time_gap'       => __( 'Published & Modified Time Gap', 'wp-last-modified-info' ),
							'author_display' => __( 'Author to Show', 'wp-last-modified-info' ),
							'author_list'    => __( 'Custom Author', 'wp-last-modified-info' ),
						],
					],
					'template'  => [
						'title'       => __( 'HTML Template', 'wp-last-modified-info' ),
						'description' => __( 'The markup added to your posts. Click a tag to insert it at the cursor.', 'wp-last-modified-info' ),
						'fields'      => [
							'display_info' => __( 'HTML Template', 'wp-last-modified-info' ),
						],
					],
					'theme'     => [
						'title'       => __( 'Theme and Page Builders', 'wp-last-modified-info' ),
						'description' => __( 'Change the dates your theme prints, the order of posts on your site and the date page builders show.', 'wp-last-modified-info' ),
						'fields'      => [
							'replace_date'        => __( 'Theme\'s Published Date', 'wp-last-modified-info' ),
							'sort_order'          => __( 'Frontend Post Order', 'wp-last-modified-info' ),
							'custom_field_format' => __( 'Custom Field Date Time Format', 'wp-last-modified-info' ),
						],
					],
					'style'     => [
						'title'       => __( 'Custom CSS', 'wp-last-modified-info' ),
						'description' => __( 'Style the info the plugin adds to your site.', 'wp-last-modified-info' ),
						'fields'      => [
							'custom_css' => __( 'Custom CSS', 'wp-last-modified-info' ),
						],
					],
				],
			],
			'template'     => [
				'label'    => __( 'Template Tags', 'wp-last-modified-info' ),
				'icon'     => 'editor-code',
				'sections' => [
					'format'   => [
						'title'       => __( 'Date and Author', 'wp-last-modified-info' ),
						'description' => __( 'Used by the_last_modified_info(), the [lmt-template-tags] shortcode and the Modified Date Template block. The Display tab has its own settings.', 'wp-last-modified-info' ),
						'fields'      => [
							'template_date_type'      => __( 'Date Style', 'wp-last-modified-info' ),
							'template_date_format'    => __( 'Date Time Format', 'wp-last-modified-info' ),
							'template_author_display' => __( 'Author to Show', 'wp-last-modified-info' ),
							'template_author_list'    => __( 'Custom Author', 'wp-last-modified-info' ),
						],
					],
					'template' => [
						'title'       => __( 'HTML Template', 'wp-last-modified-info' ),
						'description' => __( 'The markup the template tags print. Click a tag to insert it at the cursor.', 'wp-last-modified-info' ),
						'fields'      => [
							'template_display_info' => __( 'HTML Template', 'wp-last-modified-info' ),
						],
					],
				],
			],
			'schema'       => [
				'label'    => __( 'Schema', 'wp-last-modified-info' ),
				'icon'     => 'search',
				'sections' => [
					'markup' => [
						'title'       => __( 'Structured Data', 'wp-last-modified-info' ),
						'description' => __( 'Tell search engines when your posts were last updated.', 'wp-last-modified-info' ),
						'fields'      => [
							'enable_schema'     => __( 'Schema Markup Mode', 'wp-last-modified-info' ),
							'schema_post_types' => __( 'Post Types', 'wp-last-modified-info' ),
							'enhanced_schema'   => __( 'Enhanced Schema Support', 'wp-last-modified-info' ),
						],
					],
				],
			],
			'notification' => [
				'label'    => __( 'Notifications', 'wp-last-modified-info' ),
				'icon'     => 'email-alt',
				'sections' => [
					'sending' => [
						'title'       => __( 'Email Notifications', 'wp-last-modified-info' ),
						'description' => __( 'Get an e-mail with the changes whenever someone edits a post.', 'wp-last-modified-info' ),
						'fields'      => [
							'enable_notification'     => __( 'Email Notifications', 'wp-last-modified-info' ),
							'recipients_list'         => __( 'Recipients', 'wp-last-modified-info' ),
							'notification_post_types' => __( 'Post Types', 'wp-last-modified-info' ),
							'author_notification'     => __( 'Notify Post Author', 'wp-last-modified-info' ),
							'draft_notification'      => __( 'Notify on Draft Changes', 'wp-last-modified-info' ),
						],
					],
					'content' => [
						'title'       => __( 'Email Content', 'wp-last-modified-info' ),
						'description' => __( 'The subject and message of the e-mail. Click a tag to insert it.', 'wp-last-modified-info' ),
						'fields'      => [
							'email_notification_subject' => __( 'Email Subject', 'wp-last-modified-info' ),
							'email_notification_message' => __( 'Email Message', 'wp-last-modified-info' ),
						],
					],
				],
			],
			'editor'       => [
				'label'    => __( 'Editor & Admin', 'wp-last-modified-info' ),
				'icon'     => 'admin-generic',
				'sections' => [
					'editing' => [
						'title'       => __( 'Editing', 'wp-last-modified-info' ),
						'description' => __( 'How the modified date behaves when posts are edited.', 'wp-last-modified-info' ),
						'fields'      => [
							'lock_new_posts' => __( 'Lock Modified Date of New Posts', 'wp-last-modified-info' ),
						],
					],
					'admin'   => [
						'title'       => __( 'Admin Screens', 'wp-last-modified-info' ),
						'description' => __( 'Where the modified date appears in the WordPress admin.', 'wp-last-modified-info' ),
						'fields'      => [
							'admin_bar'           => __( 'Show on Admin Bar', 'wp-last-modified-info' ),
							'admin_sort_order'    => __( 'Admin Post Order', 'wp-last-modified-info' ),
							'disable_plugin_info' => __( 'Hide Info on Plugins Screen', 'wp-last-modified-info' ),
						],
					],
					'data'    => [
						'title'       => __( 'Plugin Data', 'wp-last-modified-info' ),
						'description' => __( 'What happens to the plugin\'s data when you delete the plugin.', 'wp-last-modified-info' ),
						'fields'      => [
							'delete_data' => __( 'Delete Data on Uninstall', 'wp-last-modified-info' ),
						],
					],
				],
			],
		];

		return $this->layout;
	}

	/**
     * A custom sanitization function that will take the incoming input, and sanitize
     * the input before handing it back to WordPress to save to the database.
     *
     * @since 1.7.0
     *
     * @param   mixed  $input   Submitted or imported settings.
     * @return  array  Sanitized lmt_* settings, filtered by 'wplmi/validate_input'.
     */
    public function sanitizeOutput( $input ) {
    	$output = [];
		if ( ! is_array( $input ) ) {
			return $this->do_filter( 'validate_input', $output, $input );
		}

		$fields = [ 'lmt_last_modified_info_template', 'lmt_last_modified_info_template_tt', 'lmt_email_subject', 'lmt_email_message' ];

		foreach ( $input as $key => $value ) {
			// Only plugin settings belong in this option (imports may contain anything).
			if ( ! is_string( $key ) || 0 !== strpos( $key, 'lmt_' ) ) {
				continue;
			}

			if ( in_array( $key, $fields, true ) ) {
				$output[ $key ] = is_string( $value ) ? wp_kses_post( $value ) : '';
			} elseif ( 'lmt_custom_style_box' === $key ) {
				$output[ $key ] = is_string( $value ) ? wp_strip_all_tags( $value ) : '';
			} elseif ( is_array( $value ) ) {
				// Multi-selects: post types, archives.
				$output[ $key ] = array_values( array_map( 'sanitize_text_field', array_filter( $value, 'is_scalar' ) ) );
			} elseif ( is_scalar( $value ) ) {
				// Checkboxes, selects, date formats, CSS selectors, email recipients.
				$output[ $key ] = sanitize_text_field( (string) $value );
			}
		}

		return $this->do_filter( 'validate_input', $output, $input );
    }
}
