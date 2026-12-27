<?php
/**
 * The settings screen.
 *
 * Tabs, their sections and fields come from Dashboard::get_layout(); this file
 * adds the header, the preview, the Tools and Help tabs and the sidebar.
 *
 * @since      1.7.0
 * @package    WP Last Modified Info
 * @subpackage Templates
 * @author     Sayan Datta <iamsayan@protonmail.com>
 */

defined( 'ABSPATH' ) || exit;

$wplmi_tabs = [];
foreach ( $this->layout as $wplmi_key => $wplmi_tab ) {
	$wplmi_tabs[ $wplmi_key ] = [ $wplmi_tab['label'], $wplmi_tab['icon'] ];
}
$wplmi_tabs['tools'] = [ __( 'Tools', 'wp-last-modified-info' ), 'admin-tools' ];
$wplmi_tabs['help']  = [ __( 'Help', 'wp-last-modified-info' ), 'editor-help' ];

$wplmi_preview      = new \Wplmi\Pages\Preview();
$wplmi_preview_data = $wplmi_preview->data();
$wplmi_date_docs    = 'https://wordpress.org/documentation/article/customize-date-and-time-format/';
?>

<div class="wplmi-admin">
	<div id="wplmi-nav-container" class="wplmi-header wplmi-admin-toolbar">
		<div class="wplmi-header__bar">
			<div class="wplmi-brand">
				<span class="wplmi-brand__icon dashicons dashicons-backup" aria-hidden="true"></span>
				<span class="wplmi-brand__name">WP Last Modified Info</span>
				<span class="wplmi-brand__version"><?php echo esc_html( $this->version ); ?></span>
			</div>
			<div class="wplmi-header__links">
				<a class="wplmi-header__link" href="<?php echo esc_url( $this->docs_url() ); ?>" target="_blank" rel="noopener"><span class="dashicons dashicons-book" aria-hidden="true"></span><?php esc_html_e( 'Documentation', 'wp-last-modified-info' ); ?></a>
				<a class="wplmi-header__link" href="https://wordpress.org/support/plugin/wp-last-modified-info/" target="_blank" rel="noopener"><span class="dashicons dashicons-sos" aria-hidden="true"></span><?php esc_html_e( 'Support', 'wp-last-modified-info' ); ?></a>
			</div>
		</div>
		<nav class="wplmi-tabs" aria-label="<?php esc_attr_e( 'Settings sections', 'wp-last-modified-info' ); ?>">
			<?php foreach ( $wplmi_tabs as $wplmi_key => $wplmi_tab ) : ?>
				<a href="#<?php echo esc_attr( $wplmi_key ); ?>" class="wplmi-tab" id="wplmi-tab-<?php echo esc_attr( $wplmi_key ); ?>" aria-controls="wplmi-panel-<?php echo esc_attr( $wplmi_key ); ?>"><span class="dashicons dashicons-<?php echo esc_attr( $wplmi_tab[1] ); ?>" aria-hidden="true"></span><?php echo esc_html( $wplmi_tab[0] ); ?></a>
			<?php endforeach; ?>
		</nav>
	</div>

	<div class="wrap wplmi-wrap" data-reload="no">
		<h2 class="screen-reader-text"><?php esc_html_e( 'WP Last Modified Info Settings', 'wp-last-modified-info' ); ?></h2>

		<div class="wplmi-layout">
			<div class="wplmi-main wplmi-metabox">
				<form id="wplmi-settings-form" method="post" action="options.php">
					<?php settings_fields( 'wplmi_plugin_settings_fields' ); ?>

					<?php foreach ( $this->layout as $wplmi_key => $wplmi_tab ) : ?>
						<div id="wplmi-panel-<?php echo esc_attr( $wplmi_key ); ?>" class="wplmi-panel wplmi-<?php echo esc_attr( $wplmi_key ); ?> d-none">
							<?php if ( in_array( $wplmi_key, [ 'display', 'template' ], true ) ) : ?>
								<section class="wplmi-preview" aria-live="polite">
									<div class="wplmi-preview__header">
										<h2 class="wplmi-preview__title"><?php esc_html_e( 'Preview', 'wp-last-modified-info' ); ?></h2>
										<p class="wplmi-preview__source"><?php echo wp_kses_post( $wplmi_preview->source( $wplmi_preview_data ) ); ?></p>
									</div>
									<div class="wplmi-preview__stage" data-preview="<?php echo esc_attr( $wplmi_key ); ?>">
										<?php echo wp_kses_post( $wplmi_preview->stage( $wplmi_key, $wplmi_preview_data ) ); ?>
									</div>
								</section>
							<?php endif; ?>
							<?php $this->render_tab( $wplmi_key ); ?>
						</div>
					<?php endforeach; ?>

					<div class="wplmi-savebar">
						<p class="wplmi-savebar__status" role="status" aria-live="polite"></p>
						<span class="wplmi-savebar__hint"><?php echo esc_html( sprintf(
							/* translators: %s: keyboard shortcut, Ctrl+S or ⌘S. */
							__( 'Press %s to save', 'wp-last-modified-info' ),
							'Ctrl+S'
						) ); ?></span>
						<?php submit_button( __( 'Save Changes', 'wp-last-modified-info' ), 'primary wplmi-save', 'wplmi-save', false ); ?>
					</div>
				</form>

				<div id="wplmi-panel-tools" class="wplmi-panel wplmi-tools d-none">
					<section class="wplmi-section">
						<div class="wplmi-section__header">
							<h2 class="wplmi-section__title"><?php esc_html_e( 'Lock Modified Date', 'wp-last-modified-info' ); ?></h2>
							<p class="wplmi-section__description"><?php esc_html_e( 'Check or uncheck Lock Modified Date on all posts, pages and custom posts at once. A locked post keeps its modified date when it is saved.', 'wp-last-modified-info' ); ?></p>
						</div>
						<div class="wplmi-section__body wplmi-actions">
							<input type="button" class="button wplmi-reset" data-action="wplmi_process_set_meta" data-type="check" data-notice="<?php esc_attr_e( 'It will lock the modified date of all posts, pages and custom posts, so saving them will not change it. Do you want to continue?', 'wp-last-modified-info' ); ?>" data-success="<?php esc_attr_e( 'Success! Requested Action processed successfully.', 'wp-last-modified-info' ); ?>" data-process="<?php esc_attr_e( 'Processing...', 'wp-last-modified-info' ); ?>" value="<?php esc_attr_e( 'Check All', 'wp-last-modified-info' ); ?>">
							<input type="button" class="button wplmi-reset" data-action="wplmi_process_set_meta" data-type="uncheck" data-notice="<?php esc_attr_e( 'It will unlock the modified date of all posts, pages and custom posts, so saving them updates it again. Do you want to continue?', 'wp-last-modified-info' ); ?>" data-success="<?php esc_attr_e( 'Success! Requested Action processed successfully.', 'wp-last-modified-info' ); ?>" data-process="<?php esc_attr_e( 'Processing...', 'wp-last-modified-info' ); ?>" value="<?php esc_attr_e( 'Un-Check All', 'wp-last-modified-info' ); ?>">
						</div>
					</section>

					<section class="wplmi-section">
						<div class="wplmi-section__header">
							<h2 class="wplmi-section__title"><?php esc_html_e( 'Export Settings', 'wp-last-modified-info' ); ?></h2>
							<p class="wplmi-section__description"><?php esc_html_e( 'Download the settings as a .json file, or copy them, to use them on another site.', 'wp-last-modified-info' ); ?></p>
						</div>
						<form method="post" class="wplmi-section__body wplmi-actions">
							<input type="hidden" name="wplmi_export_action" value="wplmi_export_settings" />
							<?php wp_nonce_field( 'wplmi_export_nonce', 'wplmi_export_nonce' ); ?>
							<?php submit_button( __( 'Export Settings', 'wp-last-modified-info' ), 'secondary', 'wplmi-export', false ); ?>
							<input type="button" class="button wplmi-copy" data-action="wplmi_process_copy_data" value="<?php esc_attr_e( 'Copy', 'wp-last-modified-info' ); ?>">
							<span class="wplmi-copied" role="status"><?php esc_html_e( 'Copied!', 'wp-last-modified-info' ); ?></span>
						</form>
					</section>

					<section class="wplmi-section">
						<div class="wplmi-section__header">
							<h2 class="wplmi-section__title"><?php esc_html_e( 'Import Settings', 'wp-last-modified-info' ); ?></h2>
							<p class="wplmi-section__description"><?php esc_html_e( 'Replace the settings with ones exported from this plugin: choose the .json file, or paste the copied settings.', 'wp-last-modified-info' ); ?></p>
						</div>
						<form method="post" enctype="multipart/form-data" class="wplmi-section__body wplmi-actions">
							<label for="wplmi-import-file" class="screen-reader-text"><?php esc_html_e( 'Settings file (.json)', 'wp-last-modified-info' ); ?></label>
							<input type="file" id="wplmi-import-file" name="import_file" accept=".json"/>
							<input type="hidden" name="wplmi_import_action" value="wplmi_import_settings" />
							<?php wp_nonce_field( 'wplmi_import_nonce', 'wplmi_import_nonce' ); ?>
							<?php submit_button( __( 'Import Settings', 'wp-last-modified-info' ), 'secondary', 'wplmi-import', false ); ?>
							<input type="button" class="button wplmi-paste" data-action="wplmi_process_paste_data" value="<?php esc_attr_e( 'Paste', 'wp-last-modified-info' ); ?>">
						</form>
					</section>

					<section class="wplmi-section wplmi-section--danger">
						<div class="wplmi-section__header">
							<h2 class="wplmi-section__title"><?php esc_html_e( 'Reset Settings', 'wp-last-modified-info' ); ?></h2>
							<p class="wplmi-section__description"><?php esc_html_e( 'Delete all your settings and go back to the defaults. This cannot be undone; export your settings first if you may need them.', 'wp-last-modified-info' ); ?></p>
						</div>
						<div class="wplmi-section__body wplmi-actions">
							<input type="button" class="button wplmi-button-danger wplmi-reset" data-action="wplmi_process_delete_plugin_data" data-type="delete" data-notice="<?php esc_attr_e( 'It will delete all the data relating to this plugin settings. You have to re-configure this plugin again. Do you want to continue?', 'wp-last-modified-info' ); ?>" data-success="<?php esc_attr_e( 'Success! Plugin Settings reset successfully.', 'wp-last-modified-info' ); ?>" data-process="<?php esc_attr_e( 'Deleting...', 'wp-last-modified-info' ); ?>" value="<?php esc_attr_e( 'Reset All Settings', 'wp-last-modified-info' ); ?>">
						</div>
					</section>
				</div>

				<div id="wplmi-panel-help" class="wplmi-panel wplmi-help d-none">
					<section class="wplmi-section">
						<div class="wplmi-section__header">
							<h2 class="wplmi-section__title"><?php esc_html_e( 'Frequently Asked Questions', 'wp-last-modified-info' ); ?></h2>
							<p class="wplmi-section__description"><?php printf(
								/* translators: 1: Opening link tag to the FAQ, 2: Closing link tag, 3: Opening link tag to the troubleshooting page. */
								esc_html__( 'Quick answers to common questions. See the %1$sFAQ%2$s and %3$sTroubleshooting%2$s pages for more.', 'wp-last-modified-info' ),
								'<a href="' . esc_url( $this->docs_url( 'help/faq.md' ) ) . '" target="_blank" rel="noopener">',
								'</a>',
								'<a href="' . esc_url( $this->docs_url( 'help/troubleshooting.md' ) ) . '" target="_blank" rel="noopener">'
							); ?></p>
						</div>
						<div class="wplmi-section__body wplmi-faq help-faq">
							<details>
								<summary><?php esc_html_e( 'How does this plugin work?', 'wp-last-modified-info' ); ?></summary>
								<p><?php esc_html_e( 'It adds the last modified date of your posts and pages to their content (Display tab), to your theme through template tags (Template Tags tab) and to the structured data search engines read (Schema tab).', 'wp-last-modified-info' ); ?></p>
							</details>
							<details>
								<summary><?php esc_html_e( 'Does it work with any theme?', 'wp-last-modified-info' ); ?></summary>
								<p><?php esc_html_e( 'Yes. Only the Replace Published Date display method depends on your theme: it needs a CSS selector of the date your theme prints. Check your posts after you choose it.', 'wp-last-modified-info' ); ?></p>
							</details>
							<details>
								<summary><?php esc_html_e( 'Can I show the info on pages and custom post types?', 'wp-last-modified-info' ); ?></summary>
								<p><?php esc_html_e( 'Yes. Add them to Post Types on the Display tab and save. By default only Posts is selected.', 'wp-last-modified-info' ); ?></p>
							</details>
							<details>
								<summary><?php esc_html_e( 'Can I put the info somewhere else, such as a sidebar or the post header?', 'wp-last-modified-info' ); ?></summary>
								<p><?php esc_html_e( 'Yes. Set Display Method to Manual (use shortcode) on the Display tab, then place the info yourself with a shortcode, a block or a template tag.', 'wp-last-modified-info' ); ?></p>
							</details>
							<details>
								<summary><?php esc_html_e( 'How do I hide the info on a single post?', 'wp-last-modified-info' ); ?></summary>
								<p><?php esc_html_e( 'Edit the post and check Hide on Frontend. To hide it on the home page, category pages and similar, use Hide on Archives on the Display tab.', 'wp-last-modified-info' ); ?></p>
							</details>
							<details>
								<summary><?php esc_html_e( 'How do I show the info only on posts that were really updated?', 'wp-last-modified-info' ); ?></summary>
								<p><?php esc_html_e( 'Set Published & Modified Time Gap on the Display tab. With 1 day (24 hours), the info shows only on posts modified at least one day after they were published.', 'wp-last-modified-info' ); ?></p>
							</details>
							<details>
								<summary><?php esc_html_e( 'My theme still shows the published date. How do I show the modified date there?', 'wp-last-modified-info' ); ?></summary>
								<p><?php esc_html_e( 'Set Theme\'s Published Date on the Display tab to Convert to Modified Date. Where your theme prints the published date, visitors then see the modified date. The stored published date never changes.', 'wp-last-modified-info' ); ?></p>
							</details>
							<details>
								<summary><?php esc_html_e( 'Can I change the "Last Updated on" text?', 'wp-last-modified-info' ); ?></summary>
								<p><?php printf(
									/* translators: 1: %post_modified% placeholder, 2: %author_name% placeholder. */
									esc_html__( 'Yes. Edit HTML Template on the Display tab. You can write any text and HTML, and use placeholders such as %1$s and %2$s.', 'wp-last-modified-info' ), '<code>%post_modified%</code>', '<code>%author_name%</code>' ); ?></p>
							</details>
							<details>
								<summary><?php esc_html_e( 'How do I show "Updated 3 days ago"?', 'wp-last-modified-info' ); ?></summary>
								<p><?php printf(
									/* translators: %s: Example template. */
									esc_html__( 'Set Date Style to Human Readable Format on the Display tab, and write "ago" in HTML Template yourself, for example %s.', 'wp-last-modified-info' ), '<code>&lt;p&gt;Updated %post_modified% ago&lt;/p&gt;</code>' ); ?></p>
							</details>
							<details>
								<summary><?php printf(
									/* translators: %s: code html tag */
									esc_html__( 'Do I need to add a %s tag to the custom CSS?', 'wp-last-modified-info' ), '<code>&lt;style&gt;</code>' ); ?></summary>
								<p><?php esc_html_e( 'No. The plugin adds it for you; enter only the CSS rules.', 'wp-last-modified-info' ); ?></p>
							</details>
							<details>
								<summary><?php esc_html_e( 'How do I set a custom date and time format?', 'wp-last-modified-info' ); ?></summary>
								<p><?php printf(
									/* translators: 1: Opening link tag, 2: Closing link tag. */
									esc_html__( 'Enter it in Date Time Format, using the %1$sWordPress date and time syntax%2$s.', 'wp-last-modified-info' ), '<a href="' . esc_url( $wplmi_date_docs ) . '" target="_blank" rel="noopener">', '</a>' ); ?></p>
							</details>
							<details>
								<summary><?php esc_html_e( 'How do I use the template tags?', 'wp-last-modified-info' ); ?></summary>
								<p><?php esc_html_e( 'Edit your theme\'s template files, such as single.php or page.php, and add one of these where you want the info:', 'wp-last-modified-info' ); ?></p>
								<p><em><?php esc_html_e( 'Prints the info:', 'wp-last-modified-info' ); ?></em> <code>&lt;?php if ( function_exists( 'the_last_modified_info' ) ) { the_last_modified_info(); } ?&gt;</code></p>
								<p><em><?php esc_html_e( 'Returns the info:', 'wp-last-modified-info' ); ?></em> <code>&lt;?php if ( function_exists( 'get_the_last_modified_info' ) ) { echo get_the_last_modified_info(); } ?&gt;</code></p>
							</details>
							<details>
								<summary><?php esc_html_e( 'How do I use the shortcodes?', 'wp-last-modified-info' ); ?></summary>
								<p><?php printf(
									/* translators: 1: Post shortcode, 2: PHP do_shortcode() example, 3: Site shortcode. */
									esc_html__( 'Add %1$s to a post, page or custom post to show its info. In a theme file, use %2$s. Use %3$s to show when your site was last updated.', 'wp-last-modified-info' ), '<code>[lmt-post-modified-info]</code>', '<code>echo do_shortcode( &#39;[lmt-post-modified-info]&#39; );</code>', '<code>[lmt-site-modified-info]</code>' ); ?></p>
							</details>
							<details>
								<summary><?php esc_html_e( 'How do I show only the date, without the time?', 'wp-last-modified-info' ); ?></summary>
								<p><?php printf(
									/* translators: 1: Example shortcode, 2: Name of the "Date Time Format" setting. */
									esc_html__( 'Add a format to the site shortcode, for example %1$s. For the info of a post or page, set %2$s on the Display tab, or use the date_format attribute of the post shortcode.', 'wp-last-modified-info' ), '<code>[lmt-site-modified-info format="F j, Y"]</code>', '<strong>' . esc_html__( 'Date Time Format', 'wp-last-modified-info' ) . '</strong>' ); ?></p>
							</details>
							<details>
								<summary><?php esc_html_e( 'Can I list my recently updated posts?', 'wp-last-modified-info' ); ?></summary>
								<p><?php printf(
									/* translators: %s: Shortcode. */
									esc_html__( 'Yes. Use the Recently Updated Posts block or widget, or the %s shortcode. Only posts edited after they were published are listed.', 'wp-last-modified-info' ), '<code>[lmt-recently-updated-posts]</code>' ); ?></p>
							</details>
							<details>
								<summary><?php esc_html_e( 'Why does the modified date change every time I save?', 'wp-last-modified-info' ); ?></summary>
								<p><?php esc_html_e( 'That is how WordPress works: every save updates it, even a typo fix. To keep the date, check Lock Modified Date in the editor. To lock all new posts, turn on Lock Modified Date of New Posts on the Editor & Admin tab.', 'wp-last-modified-info' ); ?></p>
							</details>
							<details>
								<summary><?php esc_html_e( 'Can I change the modified date by hand?', 'wp-last-modified-info' ); ?></summary>
								<p><?php esc_html_e( 'Yes, in the block editor (the Modified row), in the classic editor (Updated on) and in Quick Edit. The new date cannot be earlier than the published date.', 'wp-last-modified-info' ); ?></p>
							</details>
							<details>
								<summary><?php esc_html_e( 'Can I lock or change many posts at once?', 'wp-last-modified-info' ); ?></summary>
								<p><?php esc_html_e( 'Yes. Use Bulk Edit in the post list to set the date or the lock of the selected posts, or lock and unlock every post with Check All and Un-Check All on the Tools tab.', 'wp-last-modified-info' ); ?></p>
							</details>
							<details>
								<summary><?php esc_html_e( 'Can search engines see the modified date while visitors do not?', 'wp-last-modified-info' ); ?></summary>
								<p><?php esc_html_e( 'Yes. Turn off Show Info on Frontend on the Display tab, choose Default Mode on the Schema tab, and save.', 'wp-last-modified-info' ); ?></p>
							</details>
							<details>
								<summary><?php esc_html_e( 'I use Yoast SEO, Rank Math or All in One SEO. Which schema mode do I need?', 'wp-last-modified-info' ); ?></summary>
								<p><?php esc_html_e( 'These plugins already add structured data. Choose Compatibility Mode (Advanced) on the Schema tab, so the published date they print becomes the modified date, instead of adding a second schema block.', 'wp-last-modified-info' ); ?></p>
							</details>
							<details>
								<summary><?php esc_html_e( 'Does it work with Elementor, Divi and other page builders?', 'wp-last-modified-info' ); ?></summary>
								<p><?php esc_html_e( 'Yes. The info appears on Elementor pages by itself, and Elementor Pro also gets dynamic tags. In Divi and other builders, show the custom field wp_last_modified_info.', 'wp-last-modified-info' ); ?></p>
							</details>
							<details>
								<summary><?php esc_html_e( 'Do WooCommerce orders change the modified date of my products?', 'wp-last-modified-info' ); ?></summary>
								<p><?php esc_html_e( 'No. When an order changes the stock, the product keeps its date. Other changes, such as a new price or a review, update it unless the product is locked.', 'wp-last-modified-info' ); ?></p>
							</details>
							<details>
								<summary><?php esc_html_e( 'I changed a setting, but my site still shows the old info. Why?', 'wp-last-modified-info' ); ?></summary>
								<p><?php esc_html_e( 'Your site probably shows a cached page. Clear the cache of your caching plugin, host or CDN after you change the settings or the date of a post.', 'wp-last-modified-info' ); ?></p>
							</details>
							<details>
								<summary><?php esc_html_e( 'What happens to my data if I delete the plugin?', 'wp-last-modified-info' ); ?></summary>
								<p><?php esc_html_e( 'It stays, unless Delete Data on Uninstall is on (Editor & Admin tab). The modified dates of your posts always stay, because they belong to WordPress.', 'wp-last-modified-info' ); ?></p>
							</details>
						</div>
					</section>
				</div>
			</div>

			<aside class="wplmi-sidebar" aria-label="<?php esc_attr_e( 'Help and support', 'wp-last-modified-info' ); ?>">
				<div class="wplmi-card">
					<h2 class="wplmi-card__title"><?php esc_html_e( 'Documentation', 'wp-last-modified-info' ); ?></h2>
					<p><?php esc_html_e( 'Every feature and setting, explained step by step.', 'wp-last-modified-info' ); ?></p>
					<ul class="wplmi-card__links wplmi-docs-links">
						<li><a href="<?php echo esc_url( $this->docs_url( 'getting-started/quick-start.md' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Quick start', 'wp-last-modified-info' ); ?></a></li>
						<li><a href="<?php echo esc_url( $this->docs_url( 'settings/overview.md' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Settings reference', 'wp-last-modified-info' ); ?></a></li>
						<li><a href="<?php echo esc_url( $this->docs_url( 'help/faq.md' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'FAQ', 'wp-last-modified-info' ); ?></a></li>
						<li><a href="<?php echo esc_url( $this->docs_url( 'help/troubleshooting.md' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Troubleshooting', 'wp-last-modified-info' ); ?></a></li>
					</ul>
				</div>

				<div class="wplmi-card coffee-box">
					<h2 class="wplmi-card__title coffee-heading"><?php esc_html_e( 'Buy me a coffee!', 'wp-last-modified-info' ); ?></h2>
					<p><?php esc_html_e( 'This plugin is free. If it is useful to you, a donation supports its development. You can donate via PayPal.', 'wp-last-modified-info' ); ?></p>
					<div class="wplmi-coffee coffee-amt-wrap">
						<label for="wplmi-coffee-amount" class="screen-reader-text"><?php esc_html_e( 'Amount', 'wp-last-modified-info' ); ?></label>
						<select id="wplmi-coffee-amount" class="coffee-amt">
							<?php foreach ( range( 5, 15 ) as $wplmi_amount ) : ?>
								<option value="<?php echo esc_attr( $wplmi_amount . 'usd' ); ?>" <?php selected( 10, $wplmi_amount ); ?>>$<?php echo esc_html( $wplmi_amount ); ?></option>
							<?php endforeach; ?>
							<option value=""><?php esc_html_e( 'Custom', 'wp-last-modified-info' ); ?></option>
						</select>
						<a class="button button-primary buy-coffee-btn" href="https://www.paypal.me/iamsayan/10usd" rel="noopener" data-link="https://www.paypal.me/iamsayan/" target="_blank"><?php esc_html_e( 'Buy me a coffee!', 'wp-last-modified-info' ); ?></a>
					</div>
				</div>

				<div class="wplmi-card">
					<h2 class="wplmi-card__title"><?php esc_html_e( 'Spread the word', 'wp-last-modified-info' ); ?></h2>
					<p><?php esc_html_e( 'A review or a share helps others find the plugin.', 'wp-last-modified-info' ); ?></p>
					<div class="wplmi-share top-sharebar">
						<a class="button share-btn rate-btn no-popup" href="https://wordpress.org/support/plugin/wp-last-modified-info/reviews/?filter=5#new-post" target="_blank" rel="noopener" title="<?php esc_attr_e( 'Please rate 5 stars if you like WP Last Modified Info', 'wp-last-modified-info' ); ?>"><span class="dashicons dashicons-star-filled" aria-hidden="true"></span><?php esc_html_e( 'Rate 5 stars', 'wp-last-modified-info' ); ?></a>
						<a class="button share-btn wplmi-share__icon-btn twitter" href="https://twitter.com/intent/tweet?text=Checkout%20WP%20Last%20Modified%20Info%20a%20%23WordPress%20plugin%20that%20shows%20last%20update%20date%20and%20time%20on%20pages%20and%20posts%20very%20easily%20with%20%40Gutenberg%20block%20integration.&tw_p=tweetbutton&url=https://wordpress.org/plugins/wp-last-modified-info/&via=im_sayaan" target="_blank" rel="noopener" title="<?php esc_attr_e( 'Share on X', 'wp-last-modified-info' ); ?>"><svg class="wplmi-share__icon" viewBox="0 0 24 24" width="16" height="16" aria-hidden="true" focusable="false"><path fill="currentColor" d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg><span class="screen-reader-text"><?php esc_html_e( 'Share on X', 'wp-last-modified-info' ); ?></span></a>
						<a class="button share-btn wplmi-share__icon-btn facebook" href="https://www.facebook.com/sharer/sharer.php?u=https://wordpress.org/plugins/wp-last-modified-info/&quote=Checkout%20WP%20Last%20Modified%20Info%20a%20%23WordPress%20plugin%20that%20shows%20last%20update%20date%20and%20time%20on%20pages%20and%20posts%20very%20easily%20with%20%40Gutenberg%20block%20integration.%20https%3A//wordpress.org/plugins/wp-last-modified-info/" target="_blank" rel="noopener" title="<?php esc_attr_e( 'Share on Facebook', 'wp-last-modified-info' ); ?>"><svg class="wplmi-share__icon" viewBox="0 0 24 24" width="16" height="16" aria-hidden="true" focusable="false"><path fill="currentColor" d="M24 12.073C24 5.405 18.627 0 12 0S0 5.405 0 12.073C0 18.1 4.388 23.094 10.125 24v-8.437H7.078v-3.49h3.047V9.413c0-3.026 1.792-4.697 4.533-4.697 1.312 0 2.686.236 2.686.236v2.971H15.83c-1.49 0-1.955.93-1.955 1.886v2.264h3.328l-.532 3.49h-2.796V24C19.612 23.094 24 18.1 24 12.073z"/></svg><span class="screen-reader-text"><?php esc_html_e( 'Share on Facebook', 'wp-last-modified-info' ); ?></span></a>
					</div>
				</div>

				<div class="wplmi-card">
					<h2 class="wplmi-card__title"><?php esc_html_e( 'More plugins by the author', 'wp-last-modified-info' ); ?></h2>
					<ul class="wplmi-card__links">
						<li><a href="https://wordpress.org/plugins/wp-auto-republish/" target="_blank" rel="noopener">RevivePress</a></li>
						<li><a href="https://wordpress.org/plugins/remove-wp-meta-tags/" target="_blank" rel="noopener">Easy Header Footer</a></li>
						<li><a href="https://wordpress.org/plugins/simple-posts-ticker/" target="_blank" rel="noopener">Simple Posts Ticker</a></li>
						<li><a href="https://wordpress.org/plugins/migrate-wp-cron-to-action-scheduler/" target="_blank" rel="noopener">Advanced Cron Scheduler</a></li>
						<li><a href="https://wordpress.org/plugins/change-wp-page-permalinks/" target="_blank" rel="noopener">WP Page Permalink Extension</a></li>
					</ul>
				</div>

				<p class="wplmi-credits">Developed with <span class="wplmi-credits__heart">♥</span> by <a href="https://www.sayandatta.co.in" target="_blank" rel="noopener">Sayan Datta</a> · <a href="https://www.sayandatta.co.in/contact/" target="_blank" rel="noopener">Hire Me</a> · <a href="https://github.com/iamsayan/wp-last-modified-info" target="_blank" rel="noopener">GitHub</a> · <a href="https://translate.wordpress.org/projects/wp-plugins/wp-last-modified-info" target="_blank" rel="noopener">Translate</a></p>
			</aside>
		</div>
	</div>
</div>
