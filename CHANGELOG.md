# Changelog
All notable changes to this project will be documented in this file.

## 1.9.9
Release Date: Unreleased

**Improvements**

* Improved: The unused background processing library (`deliciousbrains/wp-background-processing`) was removed, which makes the plugin smaller.

**Bug fixes**

* Fixed: Sites could show "503 Service Unavailable" errors for a few minutes after plugins were updated or activated. The **Plugins** screen info was fetched through a chain of background requests, one plugin at a time, each with a 2-second pause and two requests to WordPress.org, which could use up a shared host's PHP processes. It is now fetched by WP-Cron in one short request for up to 50 plugins, about a minute after the update, only one check runs at a time, and the old background queue is removed.
* Fixed: Updating another plugin from the **Plugins** screen showed "Update failed: -1" (HTTP 403 from `admin-ajax.php`) although the plugin was updated, on sites without WooCommerce. The background check that started after the update checked its own security token inside WordPress's update request and stopped it. The check no longer runs inside other requests.
* Fixed: The **Plugins** screen info was never refreshed on sites where WP-Cron does not run (few visitors, or `DISABLE_WP_CRON` without a server cron job). A check that is more than ten minutes late now runs when you open the **Plugins** screen. When WordPress.org cannot be reached, the plugins without an answer are checked again an hour later.
* Fixed: On WordPress 4.7 to 5.3 the weekly **Plugins** screen check was never scheduled, because those versions have no weekly schedule. On multisite, network-activated plugins are now included in the weekly check.

## 1.9.8
Release Date: December 15, 2026

**Security**

* Fixed: The JSON-LD schema of a password-protected post included the start of its protected text as `description`. The description is now left out for such posts.
* Fixed: The Elementor **Last Modified Author URL** tag with **Author Email** could put any editor's e-mail address on a post written by an author. It now gives the e-mail link only on posts by users who can list users, and the author archive link otherwise.
* Security: The author link in the HTML template (`%author_url%`) and in the JSON-LD schema pointed to the author archive of the last editor even when that user had never published anything, which revealed their login name (it is part of the archive address). Users without published posts now get their website, or no archive link (the template links to the post instead, the schema leaves `url` out).
* Security: `[lmt-post-modified-info author_id="…"]` could show the name and archive link of any user. It now accepts only users who have published posts, unless the post's author can list users.

**Improvements**

* Improved: Three schema filters have correctly spelled names: `wplmi/schema_datetime_format`, `wplmi/html_output` and `wplmi/schema_description`. The old names (`wplmi/schema_datetime_fotmat`, `wplmi/html_ouput`, `wplmi/wplmi_schema_description`) still work but are deprecated and show a notice in debug mode.
* Improved: Activating or updating plugins no longer waits while the **Plugins** screen info is fetched from WordPress.org for each plugin; the fetch runs in the background.
* Improved: Deactivating the plugin with WP-CLI, or network-deactivating it, now stops the weekly plugin-info check on every site. Uninstalling always removes the plugin's scheduled events, temporary dates and background queue, even when **Delete Data on Uninstall** is off.
* Improved: **Check All** and **Un-Check All** on the **Tools** tab work in chunks, so they finish on large sites instead of timing out halfway.
* Improved: The JSON-LD schema now names the post's author as `author` and the last editor as a separate `editor`. Before, `author` was whoever edited the post last.
* Improved: The last modified info is no longer added to RSS and Atom feed items; feed readers show their own dates. The new `wplmi/show_info_in_feed` filter brings it back.
* Improved: The site modified date (`[lmt-site-modified-info]`, **Site Modified Date** block) changes only when a published post is saved and its date is not locked. Saving drafts, pending and private posts no longer changes it. The new `wplmi/update_site_modified_time` filter can change this.
* Improved: In the block editor, a modified date earlier than the publish date becomes the publish date as you pick it, and the block editor's **Modified** row is translated.
* Improved: The **Post Modified Date** block shows the date of each post inside a **Query Loop** in the editor preview, and a short note in Site Editor templates, instead of the date of the page being edited.
* Improved: The **Import Settings** file field on the **Tools** tab has a label for screen readers.
* Improved: On WordPress 7.2 and newer, the **Modified** row of the block editor's **Post** sidebar sits right under **Date** and looks like it. It used to be the last row, styled differently. The new `wplmi/post_summary_field` filter brings the old row back.
* Improved: The settings screen has a new design that matches WordPress. Each tab groups its settings into titled sections, labels and help texts are shorter and clearer, switches and the clickable template tags work with the keyboard, and the documentation and support links sit in a sidebar. No setting was removed and your saved settings are kept.
* Improved: The settings are grouped by what they affect. The **Posts** tab is now **Display** and also holds **Theme's Published Date**, **Frontend Post Order**, **Custom Field Date Time Format** and **Custom CSS** (before on **Misc.**). **Misc.** is now **Editor & Admin**, with locking, the admin bar, the admin post order, the **Plugins** screen info and uninstall data. **Template Tag** and **Notification** are now **Template Tags** and **Notifications**.
* Improved: A **Preview** at the top of the **Display** and **Template Tags** tabs shows the info as visitors see it on your most recently updated post, and refreshes after you save.
* Improved: Settings are saved from a bar that stays at the bottom of the window. It shows **Changes saved.** instead of a pop-up, marks unsaved changes, and the browser warns before you leave the page with unsaved changes. Sections whose settings are all hidden (for example with **Email Notifications** off) are hidden too.
* Improved: Each settings tab has its own address, such as `options-general.php?page=wp-last-modified-info#schema`, and the browser's back button returns to the previous tab.

**Bug fixes**

* Fixed: The last modified info appeared at the start of automatic excerpts (archive pages, search results, embeds). It is no longer added to excerpts.
* Fixed: The `wp_last_modified_info` custom field was never actually saved to the database, so page builders and queries that read the database directly found nothing. It is stored again on every save.
* Fixed: A bulk edit date left behind on a post (for example after an error) was applied on a later normal save of that post. It is now used only by the bulk edit that set it.
* Fixed: Moving a post to the trash or restoring it sent an e-mail notification.
* Fixed: Saving a menu, Customizer changes and WordPress's embed cache changed the site modified date shown by `[lmt-site-modified-info]` and the **Site Modified Date** block. Only content visitors can view counts now.
* Fixed: Autosaves and revisions could change the stored modified date and lock settings of the post they belong to, and post types the plugin does not handle went through its date logic.
* Fixed: `[lmt-post-modified-info id="…"]` stopped with a fatal error on WordPress older than 5.7.
* Fixed: On WordPress older than 5.3, the `datetime` of the inline schema `<time>` tag and the JSON-LD `dateModified` showed the site's local time marked as UTC. These dates are now written in UTC.
* Fixed: With Elementor active, `<time>` tags in post content lost attributes such as `class` and `id`.
* Fixed: **Replace Published Date** used no CSS selector when **Post Date CSS Selectors** had never been saved; it now uses the default `ul li.meta-date`.
* Fixed: The weekly **Plugins** screen info check could delete its own new queue right after starting, so the info was never refreshed.
* Fixed: The **Lock Modified** count on the post list included other users' private posts that the current user cannot see.
* Fixed: On WordPress 5.8 to 6.5 the blocks did not appear in the editor and the **Modified** row was missing from the block editor sidebar, because they needed a script that WordPress has only from 6.6. The plugin now provides it, and the **Modified** row works from WordPress 5.8.
* Fixed: On WordPress 4.7 and 4.8 the background check for the **Plugins** screen info stopped with a fatal error, so the info never appeared.
* Fixed: Before WordPress 6.9 the admin bar tooltip could name the editor of a different post when a theme or widget left another post active on the page.
* Fixed: Custom post types without the "custom-fields" feature lost their other features (such as title, editor and excerpt support) in the block editor, because the plugin replaced their whole feature list.
* Fixed: **Lock Modified Date** and the modified date picker did nothing on post types that have an admin screen but are not public (for example private custom post types), and the **Modified** row did not appear for them. WooCommerce variations are handled too.
* Fixed: WooCommerce product variations kept an old modified date after their price or stock changed, and products saved by WooCommerce itself (not in the editor) kept their old date even when unlocked. Only products with **Lock Modified Date** keep their date now.
* Fixed: A locked product's date could still change when WooCommerce saved it, because WooCommerce passes the current time with the save.
* Fixed: With **Default Mode** schema, the plugin renamed the theme's `datePublished` labels to `dateModified` on every page, so search engines read the published date as the modified date. Labels are now renamed only in **Compatibility Mode** or when **Theme's Published Date** is set to **Convert to Modified Date**, and only on the post types chosen for the schema.
* Fixed: **Theme's Published Date** and the schema label change could use the wrong post when a theme or widget loop left another post active at the end of the page.
* Fixed: Publishing a draft, or moving the publish date forward, could leave a modified date earlier than the publish date (bulk edit, block editor and classic editor). A picked date earlier than the publish date was also silently replaced with the current time in the block editor; it now becomes the publish date.
* Fixed: A modified date picked in the block editor was reused by any other save of that post in the next minute, for example a second save or another user's save.
* Fixed: A bulk edit that WordPress skipped for a post (someone else was editing it) still stored the new date, which WooCommerce could restore later.
* Fixed: Activating several plugins at once queued the first plugins again in every batch of the background **Plugins** screen check. On multisite, sites no longer share one queue.
* Fixed: Publishing a draft sent an "updated" notification e-mail even when draft notifications were off.
* Fixed: When a post was given to another author, the author notification e-mail went to the previous author.

## 1.9.7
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
* Improved: **Documentation** links now open the docs from the **Plugins** screen (next to **Support**), from the top of the settings screen, and from the **Help** tab, which also links to the quick start guide, the FAQ and troubleshooting.
* Shared code instead of copies: the post content, shortcode and template tags use the same date, gap and author helpers; the two date blocks share one renderer and one editor component; the Elementor date and time tags share a trait; the edit screens share one month list; settings imports share one save path; and the settings page script uses one helper for its dialogs.
* The "Modified Date" and "Site Modified Date" blocks no longer print an empty `style` attribute, and print nothing when there is no date.

## 1.9.6
Release Date: January 30, 2026

* Fixed: Missing permission check on bulk edit.
* Tested with WordPress v6.9.

## 1.9.5
Release Date: November 11, 2025

* Fixed: Arbitrary function input as callback in shortcode's hide_archive parameter. From now on, only WordPress's default functions are allowed.
* Fixed: If the modified date is changed and “Lock modified date” is checked at the same time, the modified date was not being set properly and was reverting to the current date.

## 1.9.4
Release Date: November 9, 2025

* Improved: Added validation in the datetime format for shortcodes.
* Fixed: Error while publishing post.

## 1.9.3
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

## 1.9.2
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

## 1.9.1
Release Date: August 9, 2024

* Added changes according to WPCS.
* Tested with WordPress v6.6.

## 1.9.0
Release Date: March 17, 2024

* Optimize WP Options Auto Loading.
* Updated Composer Libraries.
* Tested with WordPress v6.5.

## 1.8.9
Release Date: February 9, 2024

* Added: Lock Modified Date Block Editor Support for Custom Post type which has `show_in_rest` set to `true`. This behavior can be changed by `wplmi/post_type_args` filter.
* Updated: @wordpress/scripts to the latest version.
* Updated: Background Process PHP Library.
* Tweak: Replaced deprecated `__experimentalGetSettings()` with `getSettings()`.
* Tweak: Use of `wp_kses_allowed_html` filter to allow custom HTML tag instead of using placeholders.
* Added support for PHP v8.3.
* Minimum required PHP Version is now 7.0.
* Tested with WordPress v6.4.

## 1.8.8
Release Date: June 26, 2023

* Added: Integration with AIOSEO Plugin last modified update checkbox.
* Updated: @wordpress/scripts to the latest version.
* Updated: Selectize JS Library.
* Updated: Background Process PHP Library.
* Tweak: Changed Toogle to Checkbox Control.
* Fixed: Deprecated Button Component parameter.
* Fixed: PHP Errors on Plugins page.
* Fixed: Properly support the id attribute in the shortcode. Props to @yoren.
* Tested with WordPress v6.2.

## 1.8.7
Release Date: January 25, 2023

* Fixed: Modified date is not showing on some cases.
* Fixed: Bulk Edit save delay.
* Fixed: Some Dashboard CSS.
* Added: Wiki Link to Dynamic Tags Section.

## 1.8.6
Release Date: January 24, 2023

* Fixed: Modified date is not showing if "Post Date Time Change or Removal" is set to "Convert to Modified Date" after last update.

## 1.8.5
Release Date: January 5, 2023

* Fixed: PHP Error if the the global post object is undefined.
* Fixed: WooCommerce product modified date updated even if the option is disabled.
* Fixed: Update Locked posts was showing all posts in post list page.
* Fixed: Lock the Modified Date option was not working properly.
* Fixed: Bulk Editing was not working.
* Tweak: Allow Toogle Disable Update Option for all post types and posts with future date.
* Imporved: Optimize codebase.
* Tested with WordPress v6.1.

## 1.8.4
Release Date: July 29, 2022

* Added: User Column Sorting.
* Fixed: Quick Edit HTML issue.
* Fixed: Default Post Type ordering was not working.
* Fixed: JS issue if Syntax Highlighting is disabled from User Profile.
* Fixed: PHP Warning: Undefined property.

## 1.8.3
Release Date: May 30, 2022

* Fixed: Bulk Editing is not working.
* Fixed: Dashbaord Widget Posts List Order was wrong on some cases.

## 1.8.2
Release Date: May 24, 2022

* Fixed: Block Editor JS Errors on some cases.
* Fixed: Dashboard Widget showing wrong timestamp.
* Fixed: Widget Editor is not loading some cases if this plugin is active.
* Fixed: Block Rendering issue if custom colors are specified in theme.json.
* Added: Nonce checking on Dashbaord Widget.

## 1.8.1
Release Date: May 22, 2022

* Fixed: Notice can't be dismissed and causing a error.

## 1.8.0
Release Date: May 21, 2022

* NEW: New Plugin UI.
* NEW: Block Editor Controls.
* NEW: Added 3 New Blocks for WordPress 5.8 and beyond.
* Improvement: Enhanced Escaping.
* Improvement: Plugin Rating is now calcualted out of 5.
* Improvement: Use of Vanilla JS instead of jQuery to Replace Post Date.
* Improvement: Remove Plugin Update data on Deactivation.
* Improvement: Uses Post ID instead on WP Post Object to reduce memory usage.
* Fixed: Dashboard Widget Issue.
* Fixed: Elementor Deprecated issue.
* Fixed: The issue where plugin returns true even if there is no value in settings.
* Fixed: Rest API Output error if `get_userdata()` function returns false.
* Removed: Astra and GeneratePress Theme support.
* Removed: jQuery Cookie Library.
* Added filter `wplmi/plugin_links` for plugin links output.
* Tested with WPML.
* Development is now done in GitHub.
* Compatibility with WordPress v6.0 and PHP v8.0.

## 1.7.7
Release Date: June 13, 2021

* Removed: WP Backgroud Processing Library. You can use [Migrate WP Cron to Action Scheduler](https://wordpress.org/plugins/migrate-wp-cron-to-action-scheduler/) Plugin to overcome the limitation of WP Cron.
* Improved: Added a hook to fetch plugin data just after plugin upgradation.
* Corrected Template Tags wrong Tab name.
* Compatibility with WordPress v5.7.

## 1.7.6
Release Date: December 25, 2020

* Added: Modified Date Time Bulk Update Capability.
* Added: Option to view posts which are included in Disable Update list.
* Fixed: Post order displays as Modified by default on some installations.
* Fixed: Reverted back to the old method of post meta replace.
* Improved: Admin Settings Page UI.
* Compatibility with WordPress v5.6.

## 1.7.5
Release Date: September 30, 2020

* Fixed: PHP Fatal error on plugin activation.

## 1.7.4
Release Date: September 30, 2020

* Added: Ability to show plugins last modified info on plugins page.
* Fixed: HTML non-spacing issue on post ecit screen.
* Fixed: `datePublished` schema is replaced by `dateModified` automatically even if schema output is disabled from plugin settings.

## 1.7.3
Release Date: September 27, 2020

* Added: Ability to remove/hide post dates from search engines completely.
* Fixed: PHP Fatal error in WordPress version less than v4.9.0.
* Fixed: A bug where last modified info was not showing using shortcode if "Change Original Time to Modified Time" option was enabled from Misc Options.
* Tweak: Added some CSS adjustments to make it more easy.
* Tweak: Properly set HTML element's CSS Class names.
* Twaek: The minimun required WordPress version is now v4.7.0.
* Tweak: Increased rating notice auto show time interval.
* Tweak: Cache will be automatically purged the modified date is changed.
* Tweak: Custom modified date which is greater than original published date is only accepted in Products also.
* Tweak: Correct modified date was not properly reflected for products if custom modified date is being set from quick edit.
* Tweak: Increased priority of `the_content` hook to `5`.
* Tweak: `<p></p>` tag will be removed automatically from shortcode.
* Tweak: Added improved replace date mechanism to make it work properly with any caching or minification plugin.
* Tweak: From now, `itemprop="datePublished"` schema will be replaced automatically with `itemprop="dateModified"`. It can be disabled by `wplmi/published_schema_replace` filter.
* Other minor improvements and fixes.

## 1.7.2
Release Date: August 14, 2020

* Added: Ability to use Template Tag as Shortcode.
* Tweak: From now custom modified date which is greater than original published date is only accepted.
* Tweak: Make Global Site modified info Date translable.
* Fixed: Variable not found PHP warning on user list page.
* Fixed: A bug where Actual post published date is not translating.
* Fixed: A bug where Plugin shows error on dev console if Syntax Highlighting is disabled from Profile settings.
* Other minor improvements.

## 1.7.1
Release Date: August 12, 2020

* Added: Some PostView template tags.
* Added: An option to Copy and Paste plugin settings to Export and Import respectively.
* Fixed: Astra & GeneratePress Schema Output.
* Fixed: Elemetor Schema Output.
* Other minor improvements.

## 1.7.0
Release Date: August 11, 2020

* Improvement: Rewrite the plugin from scratch.
* Added: Templateting system to customize the output as you want.
* Added: A method to replace post published date with post modified date. It will only work on Single Post Page.
* Added: Some validations to check if the custom modified date is a valid past date.
* Added: An option to hide last modified info on various archives from plugin settings.
* Added: Dedicated CSS editor to enable syntax highlighting.
* Added: Option to show Last Modified Author Avatar using Elementor.
* Added: Lots of filters and hooks to make the plugin customizable.
* Tweak: Traditional Date Format and Time Format field is merged into one field.
* Tweak: Better theme (Astra & GeneratePress) compatibility.
* Tweak: Notification Email will only add an only valid email and this field is now not mandatory.
* Tweak: Modified Date Update is disabled for Scheduled and Draft Posts.
* Tweak: Modified info will be shown only if the Published date is not equal to the modified date.
* Tweak: CTRL+S will save the plugin settings automatically.
* Fixed: A bug where WooCommerce Product Modified Date is changed automatically even the Disabled option is checked.
* Fixed: Some CSS and JS issues.
* Various improvements introduced.
* Compatibility with WordPress v5.5.
* Plugin now strictly requires PHP v5.6 or higher.

## 1.6.6
Release Date: April 2, 2020

* NEW: Added Shortcode `[lmt-site-modified-info]` to display website modified time. It will trigger when a post is saved.
* NEW: Added a method to directly replace the post published date with post modified date. This feature may not work with some themes.
* Added: `%post_link%` variable to PHP Output Buffer replace process.
* Added: Ablity to sort posts on frontend by post modified date.
* Tweak: Removed the required from Noti Post Types fields as sometime it prevents plugin from save the data.
* Tweak: Form now "Text before Last Modified Info" fields do not support and HTML tags. You can use `post-last-modified-text` CSS class for posts, `page-last-modified-text` CSS class for pages and `tt-last-modified-text` CSS class for template tags to apply styles.
* Fixed: Properly sanitizes input and escapes the output to prevent a XSS vulnerability. Thanks to @Jeroen Mulder.
* Fixed: Some CSS and JS issues.
* Compatibilty with WordPress v5.4.

## 1.6.5
Release Date: December 21, 2019

* Fixed: Post Link is showing when post is updated for non-public posts.
* Fixed: Incorrect HTML tag output in post edit page.
* Fixed: Some Browser JS warnings.
* Fixed: Some CSS issues with WordPress v5.3.2.

## 1.6.4
Release Date: November 27, 2019

* Fixed: Compatibility with Rank Math and Yoast SEO for their recent changes.
* Fixed: Fixed an error of `dateModified` showing an incorrect time when timezone was not set to UTC.

## 1.6.3
Release Date: November 24, 2019

* NEW: Added a new filter hook `wplmi_post_disable_update_default_check` to auto lock modified info in post edit page.
* Improved: Check/uncheck "Disable Update" option is separated from now.
* Fixed: Check/uncheck "Disable Update" option is not working on draft posts.
* Fixed: A minor CSS issue.
* Other minor improvemnts and fixes.

## 1.6.2
Release Date: November 14, 2019

* Compatibility with WordPress 5.3.
* Improved: Now it is possible to check/uncheck "Disable Update" option globally.
* Fixed: Some broken links.
* Fixed: Minor CSS issue.
* Removed: Some unnessary files.
* Other minor improvemnts and fixes.

## 1.6.1
Release Date: August 26, 2019

* Added: An option to set author link target.
* Fixed: Unclosed HTML tags.
* Fixed: Tooltip display issue.
* Removed: Some duplicate codes.

## 1.6.0
Release Date: August 9, 2019

* Added: A filter `wplmi_custom_schema_post_date_fotmat` to compatible any theme with Compatibility Schema Mode.
* Added: A filter `wplmi_switch_global_replace_hook` to switvh the Global Replace action hook.
* Added: Post Shortcode attribute to enable output on search pages.
* Improved: Last Modified Posts Dashboard Widget.
* Improved: Compatibility between the Newspaper theme and Advanced Schema Mode.
* Fixed: An issue which prevents plugin settings from saving.
* Fixed: JS error in Browser Console.
* Fixed: Unclosed HTML tag.

## 1.5.9
Release Date: June 8, 2019

* Fixed: GeneratePress missing function error.

## 1.5.8
Release Date: June 8, 2019

* Improved: Output Buffering Mechanism.
* Fixed: Some Typo.
* Removed: Some duplicate codes.

## 1.5.7
Release Date: June 7, 2019

* NEW: Schema Markup Compatibility with other SEO and Schema Plugins. Please resave schema option in plugin settings after upgrading your plugin.
* Fixed: `ob_start` warning.

## 1.5.6
Release Date: May 8, 2019

* Added: A link to hide the notice permanently.

## 1.5.5
Release Date: May 4, 2019

* Added: Option to sort posts by post modified date on edit.php page.
* Added: A filter `wplmi_post_edit_default_check` to auto check Disable Update Option in Post meta box when creating a new post.
* Added: A Option in Tools tab to auto check Disable Update Option.

## 1.5.4
Release Date: May 2, 2019

* Fixed: Missing Generatepress Option.

## 1.5.3
Release Date: April 25, 2019

* Added: Post Modified by field in Rest API Output.
* Fixed: Elementor Deprecated Hooks.
* Fixed: Conflict with Bootstrap CSS Class.
* Fixed: Check Box Slider CSS issue.
* Fixed: Plugin version number.
* Fixed: Unclosed HTML Tags in Admin Notices.

## 1.5.2
Release Date: March 29, 2019

* Added: A filter `wplmi_elementor_widget_query_filter` to sort Elementor Pro Posts and Portfolio widgets by last modified date.
* Added: A filter `wplmi_custom_author_list_selection` to set the custom author role for plugin settings.

## 1.5.1
Release Date: March 26, 2019

* Fixed: Some Error Notices

## 1.5.0
Release Date: March 26, 2019

* Added: Email Notification feature if someone made any change to any post which supports revision.
* Fixed: Wrong Settings Label.
* Fixed: Post Updated Message not showing last modified time.
* Fixed: Some Typo.
* Removed: Some unused CSS files.

## 1.4.9
Release Date: March 17, 2019

* Added: A new tab to Enable JSON-LD Schema Markup seperately.
* Improved: Schema Markup Mechanism.
* Fixed: Wrong Last Modified User was showing for WooCommerce Products.
* Fixed: Quick Edit option was hidden for some users.
* Fixed: Some Typo.
* Fixed: Code Clenup.

## 1.4.8
Release Date: February 11, 2019

* Added: Option to set gap between post published date and modified date.
* Added: WPML Compatibility.
* Fixed: Multisite Broken Login.

## 1.4.7
Release Date: January 30, 2019

* Tweak: Using wptexturize to fix the quoted post content in schema markup description. Props to Dirk L.
* Fixed: 'Trying to get property of non-object error' notice was showing for some users.
* Fixed: Placeholder shows wrong template tags variable i.e. `%%pub_date%%` instead of `%%published_date%%`. Now it has been fixed.

## 1.4.6
Release Date: January 27, 2019

* NEW: GeneratePress Theme Support.
* NEW: Astra Theme Support.
* NEW: Added shortcodes attributes.
* NEW: Added an option to replace post published date with post modified date without any theme file editing.
* NEW: Added filters to change post published date format if the option "Enter text or HTML to Replace" is in use.
* Improved: Genesis Theme Schema Support.
* Tweak: Now this plugin uses wordpress date/time format by default. 
* Fixed: Error Notice in 404 page.
* Fixed: Some Typo.

## 1.4.5
Release Date: January 17, 2019

* Tweak: Escape all shortcodes in JSON-LD schema markup Description.
* Fixed: Schema markup conditions on archive pages.
* Fixed: Language attributes filters.

## 1.4.4
Release Date: January 16, 2019

* Added: Option to set JSON-LD Schema Markup.
* Added: An option to show last modified info on all archives if your theme supports it.
* Fixed: A problem with unsupported schema themes.
* Fixed: Last Modified column displays nothing for some users.
* Fixed: Name change of menu item.

## 1.4.3
Release Date: January 11, 2019

* Fixed: A problem with Soliloque and Envira Gallery last modified column.
* Fixed: All incorrectly translated strings.

## 1.4.2
Release Date: December 20, 2018

* Tweak: Now all date format show as the date in localized format.
* Fixed: A bug where dateModified schema always returns in local time format instead of GMT.

## 1.4.1
Release Date: December 14, 2018

* Tweak: Now it is possible to edit last modified info from gutenburg edit screen.
* Fixed: Some minor bug fixed.

## 1.4.0
Release Date: December 11, 2018

* NEW: Elementor Dynamic Tags Support with schema markup.
* Added: Option to link author name with their Website.
* Fixed: A bug where link to author email always returns original post author's email instead of last modified author's email.
* Fixed: Some incorrectly translated strings.

## 1.3.10
Release Date: December 10, 2018

* Added: Option to replace paragraph tag with span tag.
* Added: Shortcode parameters to escape paragraph tag if required.
* Fixed: A bug where custom author seperator for template tags not working properly.
* Fixed: Some minor bugs.
* Fixed: Some incorrectly translated strings.
* New icon added.

## 1.3.9
Release Date: December 2, 2018

* Added: Option to enable/disable schema output.
* Added: Option to link author email.
* Improved: Template Tag mechanism.
* Improved: Admin UI.
* Fixed: Some minor bugs.
* Fixed: Some incorrectly translated strings.
* Tested upto WordPress Version 5.0.

Note: Please configure schema output from plugin settings after plugin update.

## 1.3.8
Release Date: October 14, 2018

* Fixed: Multiple output of last modified info on frontend if the post is not inside loop.
* Tweak: Now this plugin automatically detects modified info change if any change will be done from quick edit.
* Tweak: Sometimes modified fields are showing multiple times in quick edit mode. Now it has been fixed.

## 1.3.7
Release Date: October 4, 2018

* Added: A new filter `wplmi_disable_schema_output` to disable schema output.
* Tweak: Meta Box UI.
* Fixed: Plugin deactivation permission.

## 1.3.6
Release Date: September 24, 2018

* Added: Admin notice.
* Added: new filters `wplmi_display_priority_post` and `wplmi_display_priority_page` to set display priority.
* Code cleanup.

## 1.3.5
Release Date: September 1, 2018

* Admin UI Improved.
* Code cleanup.

## 1.3.4
Release Date: August 8, 2018

* Fixed: Some incorrectly translated strings.
* Code cleanup.

## 1.3.3
Release Date: August 5, 2018

* Added: Filters to set time difference between post published time and modified time.
* Fixed: a bug where page builder plugins overwrite the disable state of last modified info.
* Fixed: Disable modified info update checkbox shows in Bulk edit mode. Now it has been fixed.
* Improved: Last modified info output.

## 1.3.2
Release Date: July 27, 2018

* Added: Disable modified info update from Quick Edit.
* Added: A lock icon now indicates last modified info update disble status.
* Tweak: Now Dashboard Widget shows only published posts.
* Fixed: PHP 5.3 Compatibility issue.
* Fixed: Column sorting is not working properly.

## 1.3.1
Release Date: July 22, 2018

* Added: It is now possible to edit modified date and time.
* Improved: Made uninstall cleanup optional through a plugin setting and improved uninstall mechanism.
* Fixed: Admin bar returns revision link even if that post/page is not a revision.
* Fixed: Permission for custom post meta box.
* Fixed: Incorrectly translated strings.

## 1.3.0
Release Date: July 16, 2018

* Added: I18n support.
* Fix: Shortcode does not output modified info on pages. 

## 1.2.11
Release Date: July 15, 2018

* Added: Now it is possible to view last revision by clicking the admin bar item. 
* Fix: Redirection to edit.php page after login for some users. Thanks to @svayam.

## 1.2.10
Release Date: July 13, 2018

* Added: Option to set custom modified author name.
* Added: `lmt_custom_field_date_time_format` filter to set custom date/time format on custom fields. 
* Fix: Last Modified post display issue on dashboard widget with user roles except for administrator.
* Remove some plugin options to simplify plugin settings.
* Improved: Admin UI.

## 1.2.9
Release Date: June 23, 2018

* Added: You can now disable modified info update every time after the post is saved.
* Typo Fix.

## 1.2.8
Release Date: June 20, 2018

* Fix: Error notice after plugin update.
* Fix: Shortcode does not work properly if 'Using Shortcode' method is enabled.

## 1.2.7
Release Date: June 20, 2018

* Added: Now Last updated info now shows as post updated message.
* Improved: Dropdown loading using Select2.
* Improved: Custom Post Types Support. Now it is possible to select custom post types individually.
* Tweak: Now it is possible to disable auto insert for particular post/page from edit screen.
* Tweak: Remove 'Disable auto insert' fields to simplify plugin settings.
* Tweak: Active tab is now depends on url parameter also.
* Tweak: Last modified value will automatically be added into custom fields if 'Show Last Modified Info on Dashboard' option is on.
* Bug Fix.

## 1.2.6
Release Date: June 9, 2018

* Added: Option to enable/disable auto last modified info suport for custom post types.
* Added: Support to add last modified info in custom fields after post/page update.
* Tweak: Tools is now merged with plugins settings page.
* Fixed a typo in plugin description. Thanks to @buzztone.
* Bug Fix.

## 1.2.5
Release Date: May 27, 2018

* Added: Ajax loading at the time of form submission.
* Bug Fix.

## 1.2.4
Release Date: May 25, 2018

* Added: Tools page - Import/Export/Reset Plugin Settings.
* Improvement: Now it indicates which tab is active.
* Improvement: Admin UI.
* Bug Fix.

## 1.2.3
Release Date: March 17, 2018

* Added: Author name support.
* Added: Dashboard column width.
* Added: Last modified author name in Admin bar.
* Change last modified dashicons.

## 1.2.2
Release Date: March 15, 2018

* Added: Human Readable Time/Date format.
* Added: Last modified info on admin bar.
* Added: Option to set the number of posts to show on dashboard widget.
* Added: Option to customize default 'at' date/time separator.
* Tweak: 3 separate option merged into 1 option in dashboard options to simplify plugin settings.
* Tweak: If a class is not set in the template tags option, then this plugin does not return any class.
* Improved: Admin UI.
* Minor bug fixed.

## 1.2.1
Release Date: March 13, 2018

* Improved: Template Tag support.

## 2.0.0
Release Date: March 12, 2018

* Added: Template Tag support.
* Bug Fix

## 1.1.8
Release Date: March 10, 2018

* Added: Dashboard widget to show Last Modified posts.
* Improved: Schema Markup.

## 1.1.6
Release Date: March 7, 2018

* Improved: Custom Post Type Support.
* Bug Fixed.

## 1.1.5
Release Date: March 6, 2018

* Improved: Schama markup. [Test with structured data tool](https://search.google.com/structured-data/testing-tool).
* Removed 'revised' meta tag output as it is no longer required. [Learn more](https://stackoverflow.com/questions/33889445/is-html-meta-name-revised-valid-or-even-used).
* UI Improvements.
* Code Cleanup.

## 1.1.4
Release Date: March 4, 2018

* Added: Schama markup.
* Bug Fixed.

## 1.1.3
Release Date: March 4, 2018

* Added: Now you can create the exception for both posts and pages.
* Bug Fixed.
* Cover photo update. Thanks to @svayam.

## 1.1.2
Release Date: March 3, 2018

* Added: Now you can customize date/time format.
* Bug Fixed.

## 1.1.0
Release Date: March 3, 2018

* Added: All Custom Post support including WooCommerece.
* Now every last modified time in dashboard shows according to wordpress date/time format.
* Now shortcode will work only when shortcode option is enabled.
* Tweak: Custom Css Box returns empty style tag, if there is no value.
* Bug Fixed.

## 1.0.9
Release Date: April 29, 2018

* Added: Last updated info now shows on publish meta box.
* Remove some unwanted conditions.
* Fix woocommerce admin notice.
* Bug fixed.

## 1.0.8
Release Date: April 28, 2018

* Add WooCommerce Support.
* Multisite compatibility.
* Last login info added.
* Remove 304 response header as it is enable by default by many cache plugins.
* Bug fixed.

## 1.0.6
Release Date: April 28, 2018

Bug Fix: 
* Undefined Variable notice shows when debug mode is enabled.
* Weekday is not showing with revision meta tag output.

## 1.0.5
Release Date: April 27, 2018

* Added: 'post-last-modified-td' and 'page-last-modified-td' classes.
* Bug fixed.

## 1.0.4
Release Date: April 27, 2018

* If else condition change.
* Last modified headers hook change.
* Bug fixed.

## 1.0.3
Release Date: April 26, 2018

* Added last modified header output.
* Added user profile last modified info.
* Bug fixed.

## 1.0.2
Release Date: April 26, 2018

* Add revision meta output.
* Bug fixed.

## 1.0.0
Release Date: April 25, 2018

* Initial release.
