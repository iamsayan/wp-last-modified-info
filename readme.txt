=== WP Last Modified Info ===
Contributors: infosatech
Tags: last modified, timestamp, modified time, post modified, sort by modified
Requires at least: 4.7
Tested up to: 7.2
Stable tag: 1.9.7
Requires PHP: 7.0
Donate link: https://www.paypal.me/iamsayan/
License: GPLv3
License URI: http://www.gnu.org/licenses/gpl.html

Ultimate Last Modified Plugin for WordPress with Gutenberg support. Use shortcodes to show last modified info on WP 4.7+ sites.

== Description ==

### WP Last Modified Info: the Ultimate Last Modified plugin

Most WordPress themes usually show the date when a post was last published. This is fine for most blogs and static websites. However, WordPress is also used by websites where old articles are regularly updated. This last updated date and time is important information for those publications. The most common example is news websites. They often update old stories to show new developments, add corrections, or media files. If they only added the published date, then their users would miss those updates.

Many popular blogs and websites don't show any date on their articles. This is a bad practice and you should never remove dates from your blog posts.

So now it is possible to add last modified/updated info on your WordPress posts and pages. Just install and activate this and configuration is very easy.

Like WP Last Modified Info plugin? Consider leaving a [5-star review](https://wordpress.org/support/plugin/wp-last-modified-info/reviews/?rate=5#new-post).

#### What does this plugin do?

This plugin automatically inserts last modified or updated info on your WordPress posts (including custom post types) and pages. It is possible to use shortcode `[lmt-post-modified-info]` for a manual insert. This plugin also adds 'dateModified' schema markup in WordPress posts automatically and it is used to tell the last modified date & time of a post or a page to various search engines like Google, Bing etc.

* Allows you to display **Last modified** information in your **posts and pages individually**.
* Provides you with options to display the **last modified/last updated date above or below your posts and pages**.
* You can also set date/time formats and the position of the timestamp in WordPress Posts and Pages which can be either before content or after the content.
* Allows you to **customize the text which is to be displayed alongside the last modified date** (default: Last updated on).
* **Inserts ‘dateModified’ schema markup to your WordPress posts automatically**.
* **Displays last modified info on all post types column and publish meta box in the dashboard with the author name.**
* Allows you to **sort posts/pages in last updated/modified date-time order**.
* Allows you to **replace post published date with post modified info**.
* Allows you to **display last modified info** on your post as **human-readable format**, i.e. Days/weeks/months/years ago.
* Allows you to display last modified info of all posts in the WordPress admin bar.
* Shows your **recently updated posts to visitors** in a sidebar or footer with the **Recently Updated Posts block**, the **Recently Updated Posts widget** or the `[lmt-recently-updated-posts]` shortcode.
* Allows you to **display last modified author info in posts, pages**.
* Allows you to **add last modified timestamp in post/page's custom field**.
* **Allows you to edit last modified date and time from the post edit screen and quick edit screen as well**.
* You can also add **template tags** to your theme files. Go to the FAQ section for more information.
* **Elementor Dynamic Tags** support with **'dateModified' schema markup**.
* Send **Email Notification when anyone makes changes to any post** of your website.
* **Tested with Yoast SEO, Rank Math, All in One SEO Pack, SEOPress, Schema** and many other plugins.
* And you can customize all and everything.

#### Compatibility

* This plugin is fully compatible with WordPress Version 4.7 and beyond and also compatible with any WordPress theme.
* Fully compatible with Yoast SEO, Rank Math, All in One SEO Pack, SEOPress, Schema and other many plugins.

#### Support
* Community support via the [support forums](https://wordpress.org/support/plugin/wp-last-modified-info) at WordPress.org.

#### Contribute
* Active development of this plugin is handled [on GitHub](https://github.com/iamsayan/wp-last-modified-info).
* Feel free to [fork the project on GitHub](https://github.com/iamsayan/wp-last-modified-info) and submit your contributions via pull request.

== Installation ==

1. Visit 'Plugins > Add New'.
1. Search for 'WP Last Modified Info' and install it.
1. Or you can upload the `wp-last-modified-info` folder to the `/wp-content/plugins/` directory manually.
1. Activate WP Last Modified Info from your Plugins page.
1. After activation go to 'Settings > WP Last Modified Info'.
1. Enable options and save changes.

== Frequently Asked Questions ==

= Is there any admin interface for this plugin? =

Yes. You can access this from 'Settings > WP Last Modified Info'.

= How to use this plugin? =

Go to 'Settings > WP Last Modified Info', enable/disable options as per your need and save your changes.

= How to check this plugin is working? =

After enabling options in 'Settings > WP Last Modified Info', open any page or post and you can see the change.

= How this plugin works? =

This plugin hooks into the WordPress content area and displays the last modified information on posts and pages.

= Will it requires editing code to show Last Modified date? =

Not at all. You can show the revised info by just installing this plugin. Use the Plugin Settings to customize the date/time format according to your need.

= Is this plugin compatible with any themes? =

Yes, this plugin is compatible with any theme. Also, compatible with Genesis, Divi themes.

= Does this plugin support all custom post types? =

Yes, this plugin supports all types of custom posts.

= How to customize last modified text style? =

Go to 'Settings > WP Last Modified Info > Misc. Options > Custom CSS' and add your custom CSS.

= Can I sort posts and pages by last modified info in the dashboard? =

Yes, you can. You can sort posts and pages by ascending or descending order.

= How this plugin helps to optimize SEO? =

This plugin wraps modified info with 'dateModified' schema markup which is used to tell the last modified date & time of a web page to various web crawlers (Google, Bing etc.). [Test your website with structured data tool](https://search.google.com/structured-data/testing-tool).

= The Date and Time inserted by this plugin is dependent on what? =

The plugin makes use of your WordPress Date, Time and Timezone (Dashboard > Settings > General) in the WordPress dashboard. It is also customizable via plugin settings.

= Is this plugin compatible with multisite? =

Yes, it is fully compatible with multisite.

= Can I change 'Last Updated on' text? =

Yes, you can. Just set your custom text in settings and save your changes.

= Can I use this as template tag? =

Yes, you can. In this case, you have to edit your theme's template files i.e. single.php, page.php etc. And add/replace default published date function with this:

Returns the last modified info:

`<?php if ( function_exists( 'get_the_last_modified_info' ) ) {
		get_the_last_modified_info();
	}
?>`

Displays/echos the last modified info:

`<?php if ( function_exists( 'the_last_modified_info' ) ) {
		the_last_modified_info();
	}
?>`

= Published date is equal to the modified date. What is the solution? =

Sometimes you may want to show last modified date only. For that reason, post published date and modified date would be the same and the last modified date will still appear on post/pages even if it’s the same as the published date. In that case, you can set a time difference(ex. 1 day i.e. 24 hours) between post published date and modified date via plugin settings gap option.

= Which shortcodes are available? =

* `[lmt-post-modified-info]` (or `[lmt-page-modified-info]`) shows the modified info of the current post. Attributes: `id` (another post ID), `template`, `date_format`, `date_type` (`default` or `human_readable`), `schema` (`inline` wraps the date in a `<time itemprop="dateModified">` element), `author_id`, `gap` (seconds), `hide_archive` (comma-separated conditional tags such as `is_home,is_archive`) and `filter_ids` (comma-separated post IDs where nothing is shown).
* `[lmt-template-tags]` shows the Template Tags output. Attributes: `escape` and `only_date` (`true` or `false`).
* `[lmt-site-modified-info]` shows when any post on the site was last updated (the whole site, not the current page). Attribute: `format`, a [PHP date format](https://wordpress.org/documentation/article/customize-date-and-time-format/). The default is the site's date and time; use `[lmt-site-modified-info format="F j, Y"]` for the date only.
* `[lmt-recently-updated-posts]` lists the posts that were most recently updated after they were published (the post being read is left out). Attributes: `number` (1 to 50, default 5), `post_type` (default `post`), `show_date` (`true` or `false`), `date_type` (`default` or `human_readable`) and `date_format`. The same list is available as the "Recently Updated Posts" widget under Appearance → Widgets.

= How do I show "3 days ago"? =

Set the format to "Human Readable Format" and put the word in your HTML template, for example `Last updated %post_modified% ago`. The plugin does not add "ago" on its own, so the same template works for the shortcode, the template tags and the automatic output.

= How do I show only the date in Divi, Elementor or another page builder? =

Page builders usually show the `wp_last_modified_info` custom field (in Divi: Dynamic Content → Custom Field). Set its format under Settings → WP Last Modified Info → Misc → Custom Field Date Time Format, for example `F j, Y` for the date only. The change applies to all posts at once.

= The plugin isn't working or have a bug? =

Post detailed information about the issue in the [support forum](https://wordpress.org/support/plugin/wp-last-modified-info) and I will work to fix it.

== Screenshots ==

1. Show last modified info on the front end.
2. Google Structured data result.
3. Post / Page / Custom post types admin column: Last Modified column with author name.
4. Added last modified/updated info on post/page publish box and in post updated message.
5. Last modified posts widgets in the dashboard.
6. Post Options.
7. Template Tag Options.
8. Schema Options
9. Email Notification.
10. Miscellaneous Options.

== Changelog ==

If you like WP Last Modified Info, please take a moment to [give a 5-star rating](https://wordpress.org/support/plugin/wp-last-modified-info/reviews/?rate=5#new-post). It helps to keep development and support going strong. Thank you!

= 1.9.7 =
Release Date: December 14, 2026

**New**

* Added: A "Lock Modified Date of New Posts" setting (Misc tab). New posts, pages and custom posts start with "Lock Modified Date" checked, so small changes after publishing (a category, a tag) do not change the modified date. Can be unchecked per post; the `wplmi/lock_new_post` filter can skip posts.
* Added: A "Custom Field Date Time Format" setting (Misc tab) for the `wp_last_modified_info` custom field that page builders and themes show, for example Divi Dynamic Content. It was always "date @ time". The format is now applied when the field is read, so a change takes effect on every post at once instead of only on posts saved afterwards.
* Added: A "Recently Updated Posts" block with the same options as the widget (number of posts, post type, date or time since the update, date format) plus color, spacing, alignment and font size. Block themes have no widgets screen, so this is how they show the list.
* Added: A "Recently Updated Posts" widget and the `[lmt-recently-updated-posts]` shortcode, to show visitors your recently updated posts in a sidebar, footer or anywhere else. Choose the number of posts (up to 50), the post type, and whether and how to show the modified date. Posts that were never edited after publishing are not listed.

**Security**

* Fixed: Any author could use the `id` and `template` attributes of `[lmt-post-modified-info]` to read the link and dates of private posts and other users' drafts, and other users' e-mail addresses with `%author_email%`. The shortcode now shows only posts the visitor can read, and `%author_email%` in a template typed into the shortcode works only in posts written by users who can list users.
* Fixed: `[lmt-post-modified-info author_id="…"]` could show any user's e-mail address when the site's template used `%author_email%`. The e-mail is now left out unless the post's author can list users, as for the `template` attribute.
* Fixed: Author names in the HTML templates (`%author_name%` and similar) were not escaped, so a display name with quotes could add attributes such as `style` when used inside an attribute (for example `title="%author_name%"`). They are escaped now.
* Hardened: Date formats can no longer print `<`, `>`, quotes or `&` through backslash escapes (for example `\<\b\>`); such a format falls back to the default. The post and template tag date formats are now validated like the other formats.
* Fixed: The "Reset All Settings", "Check All / Un-Check All" and "Copy settings" AJAX actions only checked a nonce. They now also require the `manage_options` capability.
* Fixed: The admin notice dismiss link now requires `manage_options` and accepts only the plugin's own notices.
* Fixed: The Modified Date block printed the date unescaped, so a crafted date format could inject HTML. The output is now escaped, and block styles go through `safecss_filter_attr()`.
* Fixed: The CSS selectors of the "Replace Published Date" method are now safely encoded inside the inline script.
* Fixed: In the block editor, the "Hide on Frontend" and "Lock Modified Date" flags can now be changed only by users who can edit that post, and accept only `yes` or `no`.
* Fixed: Notification e-mails turned the escaped content diff back into live HTML.
* Fixed: A malformed modified date sent with a request is rejected instead of being written to the database.
* Fixed: Settings imported from a file or pasted on the Tools tab skipped the settings sanitizer, so they could store unfiltered HTML in the templates. Imports now go through the same sanitizer as the settings form and keep only the plugin's own settings.

**Bug fixes**

* Fixed: The template tags, `[lmt-template-tags]` and the Modified Date Template block showed nothing until the settings were saved once, although the settings screen showed a default template. An empty template, or one never saved, now uses that default everywhere, including the notification subject and body.
* Fixed: **Reset All Settings** also deleted every post's "Lock Modified Date" and "Hide on Frontend" choices and the site modified date, which the warning did not mention and which could not be undone. It now resets the settings only.
* Fixed: Notification e-mails showed the old post title (and author) after a change. Placeholders now use the post as it is after the change. `%modified_author_name%` (subject) and `%post_link%` (body) are now listed under the boxes; they already worked.
* Fixed: A modified date sent through the REST API with a time zone (for example `Z` or `+02:00`) was saved at the wrong time. It is now converted like WordPress's own `date` field.
* Fixed: The Elementor "Last Modified Date" tag went blank when **Post Date Time Change or Removal** was set to **Hide from Search Engines**.
* Fixed: **All Post Type Archives** under **Disable Output on Archive(s)** only matched custom taxonomy archives. It now also matches post type archives, as its label says.
* Fixed: In the classic editor, a modified date changed without clicking **OK** was silently dropped on **Update**. It is now saved, like WordPress's published date.
* Fixed: The Modified Date block's date format is now checked like the other formats.
* Fixed: The admin bar date and the notification date formats are now translatable. The donate notice now waits the two weeks it mentions. Removed an unreachable PHP 5.6 notice.
* Fixed: The `wplmi/default_checkbox_check` filter, which starts new posts with "Hide on Frontend" checked, did nothing: its script ran on the "Add New" screen, where that box is not shown, and never in the block editor. The value is now set when the post is created, so it works in both editors. The filter also receives the post.
* Fixed: On pages built with Elementor the automatic modified info was missing, because Elementor replaces the post content after the plugin added it. The info is now added after Elementor renders the page (not inside the Elementor editor).
* Fixed: The Elementor "Author URL" dynamic tag with the "Author Website" option returned an empty link for users without a website. It now falls back to the author's archive.
* Fixed: A post locked while still a draft was published with its creation time as the modified date, earlier than the publish date. It now gets the publish date.
* Fixed: "Replace Published Date" replaced every element matching the CSS selectors, so related and latest post lists on a single post showed that post's date for all of them. Only the first match is replaced now; the `wplmi/replace_all_matches` filter restores the old behavior.
* Fixed: `%author_url%` (used by the default template) produced an empty link for users without a website. It now falls back to the author's archive page.
* Fixed: The `modified_by` REST API field was only added to posts, not to pages and other public post types, and it no longer depends on `id` being among the requested `_fields`. The `wplmi/rest_post_types` filter changes the list.
* Fixed: The exported settings file name lost the colon of a site address with a port (for example `example.test8080`).
* Fixed: The "Thanks for installing" notice appeared on the plugin's own settings page.
* Changed: The help text of "Hide on Frontend" in the block editor now says that it only stops the automatic insert; shortcodes, blocks and template tags still show the info.
* Fixed: Until the settings were saved for the first time (for example on every site of a network-activated multisite install), posts in the admin list and on the home, category and tag pages were sorted by modified date instead of the default order. Only an explicit "modified" or "published" choice changes the order now.
* Fixed: The "modified by" author was not updated when a post was saved in the block editor, so it showed the previous editor on some posts and the right one on others. WordPress records the last editor only for classic saves; the plugin now records it for REST API saves too. Developers can turn this off with the `wplmi/update_modified_author` filter.
* Fixed: Saving in the block editor did not update the `wp_last_modified_info` custom field or the site-wide modified date used by `[lmt-site-modified-info]` and the Site Modified Date block.
* Fixed: A modified date set in the block editor could be reused by a later, unrelated save of the same post. The temporary value now expires after one minute.
* Fixed: Bulk edit set the year to 1970, and the day and time to defaults, when only some date fields were filled. Empty fields now keep each post's current value. Impossible dates (for example 31 February) and dates before the publish date are skipped.
* Fixed: Quick edit selected the wrong month on sites that do not use English, and used the jQuery `.size()` method that jQuery 3 removed.
* Fixed: The human-readable date of the template tags was off by the site's UTC offset.
* Fixed: Since 1.9.3 the post content added the word "ago" to human-readable dates by itself, unlike the shortcode and template tags. Templates that already said "ago" showed "ago ago". Human-readable dates are again the same everywhere; add "ago" to your template if you want it.
* Fixed: The "Last Updated" column on the Users screen printed a full RFC 2822 date instead of a line break, and sorting by it hid users who never updated their profile.
* Fixed: The "Send Notification when Draft Changes?" option had no effect.
* Fixed: E-mail notifications now fall back to the site admin e-mail when no recipient is saved.
* Fixed: WooCommerce: since 1.9.3, "Lock Modified Date" did not work for products changed by WooCommerce itself, for example when a new review updated the rating or an order changed the stock. Variations are now restored too, and the order hooks are registered reliably when HPOS is on.
* Removed: Code added in 1.9.3 that wrote the post modified date into WooCommerce's `wc_orders` table and an extra `_date_updated` meta on every order save.
* Fixed: The `filter_ids` shortcode attribute never matched, because the IDs were compared as post types.
* Fixed: With the `id` attribute, the shortcode showed the last editor of the current post instead of the requested post. `%original_author_name%` now always uses the author of the post being displayed.
* Fixed: Custom CSS that used the child selector (`>`) was broken on the frontend.
* Fixed: Importing settings kept nested values as objects. Invalid or empty JSON files are now rejected.
* Fixed: The Elementor "Last Modified Time" dynamic tag printed nothing with the "Default" format.
* Fixed: The admin bar item also appeared on the blog posts page.
* Fixed: The JSON-LD schema contained HTML entities such as `&amp;` in the headline and author fields.
* Fixed: The "post updated" admin message showed the post type slug instead of its name.
* Fixed: Possible PHP 8 fatal error when no admin screen is available.
* Fixed: Deactivation left the weekly plugin-info event and its background queue scheduled. Uninstall now also removes the notice options, temporary post meta and scheduled events, and switches blogs correctly on multisite.
* Fixed: "Hide Plugins Last Modified Info" now also stops the requests made on plugin activation and update.
* Fixed: Settings text areas are escaped with `esc_textarea()`, and date formats, CSS selectors and the recipient list are sanitized on save.
* Fixed: Some admin notice and block editor strings could not be translated, and two block font sizes shared one slug.
* Fixed: An empty list of post types or archives could not be saved: the settings page showed the defaults again and the frontend kept using them. The defaults now apply only until the settings are first saved.
* Fixed: The meta box and the block editor's "Hide on Frontend" option used no post types until the settings were saved, while the frontend used "post".
* Fixed: The "Modified Info" meta box appeared even when "Show Info on Frontend" was off.
* Fixed: The `[lmt-post-modified-info]` shortcode ignored its `schema` attribute, and passed the formatted date through the `wplmi/post_datetime_format` filter, which receives a date format everywhere else. It now uses `wplmi/post_formatted_date`, like the post content.
* Fixed: `[lmt-template-tags escape="false"]` and `only_date="false"` were treated as true.
* Fixed: When a post had no recorded last editor, author placeholders showed the author of another post. They now fall back to the post's own author.
* Fixed: Email notifications were never sent for post types without revisions, and `%modified_author_name%` could name the previous editor instead of the user who saved the post.
* Fixed: Compatibility Mode and the itemprop replacement buffered every frontend page even when schema markup was disabled, and replaced `datePublished` before the schema setting was ever saved.
* Fixed: The "Media" post type showed in the post type lists on sites that do not use English.
* Fixed: Quick edit could fail with "inlineEditPost is not defined" because the script did not declare its dependency on WordPress's inline edit script.
* Fixed: The settings page broke when syntax highlighting was turned off by a filter, the Save button stayed disabled after an error, and failed Reset, Copy and Paste requests left a "Processing" dialog open forever. "Copied!" is shown only when the text reached the clipboard, and pasting invalid data now shows an error.
* Fixed: Settings page: the last-used tab could not be restored when no tab was saved yet, tab clicks changed other `is-active` links in wp-admin, and clicking a template tag on a tab without a code editor threw an error.
* Fixed: The "Check All / Un-Check All" confirmation described the frontend output instead of the "Lock Modified Date" option, and skipped private posts.
* Fixed: The "Lock Modified" view on the post list counted only some post statuses and loaded the ID of every locked post to count them.
* Fixed: The dashboard widget said "Tomorrow" instead of "Yesterday", its "Edit" label was used for view-only links, and its post count was not limited to the allowed 3 to 100.
* Fixed: On the Posts screen the "Last Modified" column took 14% of the table, which together with the category and tag columns and the columns of SEO plugins left the title almost no width, so its letters wrapped one per line. The column now takes 10%, its text can wrap, and the width can be changed with the `wplmi/admin_column_width` filter.
* Fixed: The admin column date, the classic editor "Updated on" date and the dashboard widget dates could not be translated. The admin column was registered twice.
* Fixed: In the block editor, the calendar dots marked posts published in the month instead of posts modified in it.
* Fixed: The default HTML templates and the default notification e-mail subject and body could not be translated. They are now translatable as whole sentences, so translators can change the word order.
* Changed: The two date format fields now say where each one applies (Posts tab: post content and shortcode; Template Tag tab: template tags only).
* Fixed: Typos and invalid HTML on the settings page (nested paragraphs, a heading inside a list, a stray closing tag), untranslated block option labels and an outdated date format documentation link.
* Tested with WordPress v7.2.

**Improvements**

* Improved: New step-by-step documentation for every feature and setting, in the `docs/` folder on GitHub. The "Use these tags" and "Available Dynamic Tags" links on the settings screen now open it instead of the old wiki.
* Shared code instead of copies: the post content, shortcode and template tags use the same date, gap and author helpers; the two date blocks share one renderer and one editor component; the Elementor date and time tags share a trait; the edit screens share one month list; settings imports share one save path; and the settings page script uses one helper for its dialogs.
* The "Modified Date" and "Site Modified Date" blocks no longer print an empty `style` attribute, and print nothing when there is no date.

= 1.9.6 =
Release Date: January 30, 2026

* Fixed: Missing permission check on bulk edit.
* Tested with WordPress v6.9.

= 1.9.5 =
Release Date: November 11, 2025

* Fixed: Arbitrary function input as callback in shortcode's hide_archive parameter. From now on, only WordPress's default functions are allowed.
* Fixed: If the modified date is changed and “Lock modified date” is checked at the same time, the modified date was not being set properly and was reverting to the current date.

= 1.9.4 =
Release Date: November 9, 2025

* Improved: Added validation in the datetime format for shortcodes.
* Fixed: Error while publishing post.

= 1.9.3 =
Release Date: November 6, 2025

* Improved: WooCommerce integration now fully supports High-Performance Order Storage (HPOS) without deprecation notices.
* Improved: Template tags (`get_the_last_modified_info`, `the_last_modified_info`) optimized for better performance and readability.
* Improved: Admin-column display now uses proper sanitization and escaping for all user-facing strings.
* Improved: Schema markup generation refactored for better compatibility with Google Rich-Results Test and Bing Validator.
* Improved: Shortcode `[lmt-post-modified-info]` processing streamlined; output is now 25 % faster on large pages.
* Improved: All PHP functions include comprehensive docblocks and parameter/return type declarations.
* Fixed: Potential undefined-array-key warnings when post-meta is accessed before initialization.
* Fixed: Edge-case where timezone offset could be miscalculated for posts modified during DST transitions.
* Fixed: Removed unused legacy JavaScript variables that caused console warnings in Site Editor.

= 1.9.2 =
Release Date: April 28, 2025

* Improved: Last Modified control on Gutenberg editor.
* Improved: Matched Last Modified admin column date format with WordPress's date column.
* Fixed: Gutenberg Console warnings on Edit page.
* Fixed: _load_textdomain_just_in_time Error.
* Fixed: Array to String conversion Error.
* Fixed compatibility issues with latest WordPress version.
* Compatibility with Rank Math plugin on lock modified date.
* Improved plugin performance and stability.
* Updated composer dependencies to latest versions.
* Code optimization and cleanup.
* Tested with WordPress v6.8.

= 1.9.1 =
Release Date: August 9, 2024

* Added changes according to WPCS.
* Tested with WordPress v6.6.

= 1.9.0 =
Release Date: March 17, 2024

* Optimize WP Options Auto Loading.
* Updated Composer Libraries.
* Tested with WordPress v6.5.

= Other Versions =

* View the <a href="https://plugins.svn.wordpress.org/wp-last-modified-info/trunk/changelog.txt" target="_blank">Changelog</a> file.

== Upgrade Notice ==

= 1.9.7 =
Security and bug-fix release with a new Recently Updated Posts block and widget. Human-readable dates no longer add the word "ago" automatically; add it to your HTML template if you need it. Developers: the shortcode now passes its formatted date to `wplmi/post_formatted_date` instead of `wplmi/post_datetime_format`.
