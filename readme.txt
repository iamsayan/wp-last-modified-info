=== WP Last Modified Info ===
Contributors: infosatech
Tags: last modified, timestamp, modified time, post modified, sort by modified
Requires at least: 4.7
Tested up to: 7.2
Stable tag: 1.9.8
Requires PHP: 7.0
Donate link: https://www.paypal.me/iamsayan/
License: GPLv3
License URI: http://www.gnu.org/licenses/gpl.html

Show the last updated date and author on posts and pages. Change, lock or hide it, add dateModified schema and list recently updated posts.

== Description ==

Most themes only show the date a post was **published**. If you keep older posts up to date, readers can't tell that an old article was rewritten last week. Search engines also read a `dateModified` value to judge how fresh a page is.

**WP Last Modified Info** adds a line like "Last Updated on December 14, 2026 by Jane Doe" to your posts and pages, and tells search engines the same date. You decide where it appears, what it says, and when a change counts as an update.

📖 **[Read the full documentation](https://github.com/iamsayan/wp-last-modified-info/blob/master/docs/README.md)**: every feature and setting, step by step.

= Show the date =

* Add the modified date and author **before or after the content**, or in place of your theme's published date. No code needed.
* Write the text yourself with an **HTML template** and placeholders such as `%post_modified%`, `%author_name%` and `%post_link%`.
* Show a normal date or the **time since the change** ("3 days").
* Show it only on posts that really changed, with a **gap** between publishing and updating (for example one day).
* Choose the post types, and the archive pages where it stays hidden.
* **Shortcodes**, **template tags** for theme files, and **blocks** (Modified Date, Modified Date Template, Site Modified Date) for the block editor and block themes.
* A **Recently Updated Posts** block, widget and `[lmt-recently-updated-posts]` shortcode for a sidebar or footer.

= Control the date in the editor =

* **Change the modified date** by hand in the block editor, the classic editor and Quick Edit.
* **Lock the modified date** so small fixes don't make a post look updated. Lock one post, all posts at once, or every new post automatically.
* **Hide** the info on a single post.
* **Bulk edit** the date or the lock of many posts.
* A sortable **Last Modified** column on post lists, a **Lock Modified** view, a **Last Updated** column on the Users screen, an admin bar item and a **Last Updated** dashboard widget.

= Search engines =

* `dateModified` **schema markup** as JSON-LD or microdata, or a compatibility mode that converts the dates your theme or SEO plugin already prints.
* Works with Yoast SEO, Rank Math, All in One SEO and other plugins that read the post's modified date, so their schema and sitemaps use the date you set or locked.
* **Sort posts by modified date** on the home, category and tag pages, and in the admin.

= More =

* **E-mail notifications** listing what changed: title, content, excerpt, author, link, comment and ping status.
* **WooCommerce:** a locked product keeps its date when orders change its stock.
* **Elementor:** works on Elementor pages. With Elementor Pro, dynamic tags for the modified date, time, author and author URL.
* **Divi and other page builders:** use the `wp_last_modified_info` custom field, with its own date format.
* A `modified_by` field in the **REST API**, and many filters for developers.
* Export, import and reset the settings.

= Support and development =

* Questions and bug reports: the [support forum](https://wordpress.org/support/plugin/wp-last-modified-info).
* Development happens [on GitHub](https://github.com/iamsayan/wp-last-modified-info). Pull requests are welcome.
* Like the plugin? Please leave a [5-star review](https://wordpress.org/support/plugin/wp-last-modified-info/reviews/?rate=5#new-post).

== Installation ==

1. Go to **Plugins → Add New** and search for "WP Last Modified Info". Or upload the `wp-last-modified-info` folder to `/wp-content/plugins/`.
2. Activate the plugin from the **Plugins** screen.
3. Go to **Settings → WP Last Modified Info**.
4. On the **Display** tab, turn on **Show Info on Frontend**, check **Post Types** and click **Save Changes**.
5. Open a post on your site. The "Last Updated on …" line is above the content.

Nothing is added to your site until you turn it on. The [quick start guide](https://github.com/iamsayan/wp-last-modified-info/blob/master/docs/getting-started/quick-start.md) walks through the next steps.

== Frequently Asked Questions ==

= Where are the settings? =

Under **Settings → WP Last Modified Info**. The tabs are Display, Template Tags, Schema, Notifications, Editor & Admin, Tools and Help.

= I turned it on but see nothing on my posts. =

Check that **Show Info on Frontend** is on, that the post's type is listed in **Post Types** on the **Display** tab, and that **Hide on Frontend** is not checked on that post. Then clear your caching plugin's cache. More causes are in the [troubleshooting guide](https://github.com/iamsayan/wp-last-modified-info/blob/master/docs/help/troubleshooting.md).

= Can I change the "Last Updated on" text? =

Yes. Edit **HTML Template** on the **Display** tab. For example, `<p class="post-modified-info">Updated on %post_modified%</p>` shows the date without the author.

= How do I show only the date, without the time? =

Set **Date Time Format** on the **Display** tab to a format without time, for example `F j, Y`. For a shortcode, add `date_format="F j, Y"`.

= How do I show "3 days ago"? =

Set **Modified Info Format for Posts** to **Human Readable Format** and put the word "ago" in your template, for example `Updated %post_modified% ago`. The plugin does not add "ago" by itself.

= The info shows on posts that were never edited. =

By default it shows on every post. Set **Published & Modified Time Gap** to, for example, **1 day (24 hours)** to show it only when the post changed at least a day after it was published.

= How do I stop small edits from changing the modified date? =

Check **Lock Modified Date** on the post (in the block editor sidebar, the classic editor's publish box or Quick Edit). To lock every new post, turn on **Lock Modified Date of New Posts** on the **Editor & Admin** tab.

= Can I change the modified date by hand? =

Yes, in the block editor, the classic editor ("Updated on: Edit") and Quick Edit. Bulk Edit can change it for many posts.

= Which shortcodes are available? =

* `[lmt-post-modified-info]` (or `[lmt-page-modified-info]`): the modified info of the current post. Attributes include `id`, `template`, `date_format`, `date_type`, `author_id`, `gap`, `hide_archive` and `filter_ids`.
* `[lmt-template-tags]`: the output of the Template Tag settings. Attributes: `escape` and `only_date`.
* `[lmt-site-modified-info]`: the last time any content on the site was saved. Attribute: `format`.
* `[lmt-recently-updated-posts]`: a list of recently updated posts. Attributes: `number`, `post_type`, `show_date`, `date_type` and `date_format`.

Every attribute is explained in the [shortcode guide](https://github.com/iamsayan/wp-last-modified-info/blob/master/docs/show-the-date/shortcodes.md).

= Can I use it in my theme files? =

Yes. `the_last_modified_info()` prints the info and `get_the_last_modified_info()` returns it, using the **Template Tags** tab settings:

`<?php if ( function_exists( 'the_last_modified_info' ) ) { the_last_modified_info(); } ?>`

= Can search engines see the date while visitors don't? =

Yes. On the **Schema** tab, choose **Default Mode (CreativeWork)** to add the date as JSON-LD, and leave **Show Info on Frontend** off on the **Display** tab. Test the page with Google's [Rich Results Test](https://search.google.com/test/rich-results).

= Does it work with my SEO plugin? =

Yes. Yoast SEO, Rank Math, All in One SEO and others read WordPress's own modified date, which is the date this plugin changes and locks. If your SEO plugin already adds schema, keep the plugin's schema mode off or use the compatibility mode. See [SEO plugins](https://github.com/iamsayan/wp-last-modified-info/blob/master/docs/seo/seo-plugins.md).

= How do I show only the date in Divi or another page builder? =

Page builders can show the `wp_last_modified_info` custom field (in Divi: Dynamic Content → Custom Field). Set its format in **Custom Field Date Time Format** on the **Display** tab, for example `F j, Y`. The change applies to all posts at once.

= How do I change the style? =

Add CSS to **Custom CSS** on the **Display** tab. You don't need a `<style>` tag. The default template uses the `post-modified-info` class.

= Which date and time zone does it use? =

Your site's date format, time format and time zone from **Settings → General**, unless you set your own format in the plugin.

= Does it work on multisite? =

Yes. Each site of the network has its own settings.

= Does it delete my data when I remove it? =

Only if you turn on **Delete Data on Uninstall** on the **Editor & Admin** tab before deleting the plugin.

= I found a bug. =

Please post the details in the [support forum](https://wordpress.org/support/plugin/wp-last-modified-info) or open an [issue on GitHub](https://github.com/iamsayan/wp-last-modified-info/issues).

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

= 1.9.9 =
Release Date: Unreleased

**Improvements**

* Improved: The unused background processing library (`deliciousbrains/wp-background-processing`) was removed, which makes the plugin smaller.

**Bug fixes**

* Fixed: Sites could show "503 Service Unavailable" errors for a few minutes after plugins were updated or activated. The **Plugins** screen info was fetched through a chain of background requests, one plugin at a time, each with a 2-second pause and two requests to WordPress.org, which could use up a shared host's PHP processes. It is now fetched by WP-Cron in one short request for up to 50 plugins, about a minute after the update, only one check runs at a time, and the old background queue is removed.
* Fixed: Updating another plugin from the **Plugins** screen showed "Update failed: -1" (HTTP 403 from `admin-ajax.php`) although the plugin was updated, on sites without WooCommerce. The background check that started after the update checked its own security token inside WordPress's update request and stopped it. The check no longer runs inside other requests.
* Fixed: The **Plugins** screen info was never refreshed on sites where WP-Cron does not run (few visitors, or `DISABLE_WP_CRON` without a server cron job). A check that is more than ten minutes late now runs when you open the **Plugins** screen. When WordPress.org cannot be reached, the plugins without an answer are checked again an hour later.
* Fixed: On WordPress 4.7 to 5.3 the weekly **Plugins** screen check was never scheduled, because those versions have no weekly schedule. On multisite, network-activated plugins are now included in the weekly check.

= 1.9.8 =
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
* Improved: **Documentation** links now open the docs from the **Plugins** screen (next to **Support**), from the top of the settings screen, and from the **Help** tab, which also links to the quick start guide, the FAQ and troubleshooting.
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

= 1.9.9 =
Fixes "Update failed: -1" when updating other plugins, and "503 Service Unavailable" errors that some shared hosts showed for a few minutes after plugins were updated. The Plugins screen info is now fetched in one short request.

= 1.9.8 =
Security and bug-fix release. The info is no longer added to RSS feeds (use the `wplmi/show_info_in_feed` filter to keep it). The JSON-LD `author` is now the post's author, with the last editor as `editor`. Saving drafts and private posts no longer changes the site modified date. The settings screen is redesigned and regrouped: the Posts tab is now Display and the Misc. tab is now Editor & Admin. All settings are kept.

= 1.9.7 =
Security and bug-fix release with a new Recently Updated Posts block and widget. Human-readable dates no longer add the word "ago" automatically; add it to your HTML template if you need it. Developers: the shortcode now passes its formatted date to `wplmi/post_formatted_date` instead of `wplmi/post_datetime_format`.
