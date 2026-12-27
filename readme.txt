=== WP Last Modified Info ===
Contributors: infosatech
Tags: last modified, timestamp, modified time, post modified, sort by modified
Requires at least: 4.7
Tested up to: 7.2
Stable tag: 1.9.10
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

= 1.9.10 =
Release Date: December 27, 2026

**Improvements**

* Improved: The sidebar of the settings screen links to more plugins by the author, and all of it can be reached in small windows.
* Improved: The **Documentation** box on the settings screen also links to the settings reference.
* Improved: The **Preview** box on the settings screen stays in view while you scroll.
* Improved: The **Save Changes** button on the settings screen has the same size as other WordPress buttons.
* Improved: The **Help** tab of the settings screen answers more questions, and no longer lists the author's other plugins.
* Improved: The items in the multi-select boxes on the settings screen, such as **Post Types**, have even spacing.

**Bug fixes**

* Fixed: The **Modified** row, with **Hide on Frontend** and **Lock Modified Date**, was missing from the block editor sidebar when the Gutenberg plugin is active, as on WordPress.com.
* Fixed: A critical error ("Too few arguments to function … replace_date()") when a theme, such as The7, reads the post date with fewer details than WordPress does.
* Fixed: A critical error when another plugin or theme runs a WordPress action, such as `save_post`, with fewer details than WordPress does (old importers and page builders often do).
* Fixed: Backslashes were removed from **Custom CSS**, the date templates and the e-mail message, so CSS like `content: "\2014"` or icon font codes stopped working, and the next save removed them for good.
* Fixed: WooCommerce replaced a modified date picked for an unlocked product in the product editor, **Quick Edit** or **Bulk Edit** with the current time.
* Fixed: An order brought back an old modified date on unlocked WooCommerce products whose price or stock had changed through the REST API or a sync tool since their last edit; they now keep the date they had before the order.
* Fixed: **Theme's Published Date** (**Convert to Modified Date** and **Hide from Search Engines**) did not apply to posts a theme loads with "Load more" or infinite scroll.
* Fixed: `%author_archive%`, `%author_posts_url%` and the Elementor **Last Modified Author URL** tag linked the archive of users who never published a post, whose address contains their login name; they now link the post instead.
* Fixed: **Email Notifications** sent one e-mail to all recipients, so each recipient (including the post author) saw the other addresses; each recipient now gets their own e-mail.
* Fixed: The **Custom Author** lists loaded every user, which made the settings screen very slow on shops with many customer accounts; they now list users who can write posts.
* Fixed: Apps and sync tools that send a whole post back through the REST API, including its old `modified` value, kept the modified date from ever changing.
* Fixed: `[lmt-post-modified-info id="…"]` showed nothing where there is no current post, such as a footer widget on a 404 or an empty search page.
* Fixed: **Inline Mode** schema left out the `dateModified` markup on a static front page.
* Fixed: The **Modified Date Template** block showed nothing in the block editor and Site Editor; it now previews the post, also inside a **Query Loop**.
* Fixed: The settings screen stayed empty when its address ended with an unexpected part such as `#tab=1`.
* Fixed: On the settings screen, the WordPress admin menu scrolled out of view with the page when it was taller than the window.
* Fixed: The tab bar of the settings screen moved up and down when you scrolled over it.
* Fixed: **Lock Modified Date of New Posts**, **Check All** and **Un-Check All** skipped private post types that have an admin screen, and WooCommerce variations.
* Fixed: A locked or picked modified date on a draft was replaced with the current time on every save.
* Fixed: The **Updated:** date on the **Plugins** screen could be a day off, and showed January 1, 1970 on WordPress before 5.3 with a UTC offset time zone.

= 1.9.9 =
Release Date: December 19, 2026

**Improvements**

* Improved: Removed the unused background processing library, so the plugin is smaller.

**Bug fixes**

* Fixed: "503 Service Unavailable" errors after updating or activating plugins. The **Plugins** screen info is now fetched by WP-Cron in one short request, one check at a time.
* Fixed: "Update failed: -1" when updating other plugins on sites without WooCommerce.
* Fixed: The **Plugins** screen info was never refreshed on sites where WP-Cron does not run. Late checks now run when you open the **Plugins** screen, and failed ones are tried again.
* Fixed: The weekly **Plugins** screen check was never scheduled on WordPress 4.7 to 5.3, and left out network-activated plugins.

= 1.9.8 =
Release Date: December 15, 2026

**Security**

* Security: The schema of a password-protected post showed the start of its text as `description`.
* Security: The Elementor **Last Modified Author URL** tag could show other editors' e-mail addresses.
* Security: Author links (`%author_url%`, schema `url`) revealed the login name of users who never published a post.
* Security: `[lmt-post-modified-info author_id="…"]` now accepts only users who have published posts.

**Improvements**

* Improved: New settings screen with titled sections, a live **Preview**, a save bar at the bottom, keyboard-friendly switches and a docs sidebar. Your settings are kept.
* Improved: Settings regrouped: **Posts** is now **Display**, **Misc.** is now **Editor & Admin**, and each tab has its own address.
* Improved: The schema names the post's author as `author` and the last editor as `editor`.
* Improved: The info is no longer added to RSS feeds (filter `wplmi/show_info_in_feed`).
* Improved: The site modified date changes only when a published, unlocked post is saved (filter `wplmi/update_site_modified_time`).
* Improved: On WordPress 7.2 and newer, the block editor's **Modified** row sits under **Date** (filter `wplmi/post_summary_field`).
* Improved: The **Post Modified Date** block shows the right date in a **Query Loop** and in Site Editor templates.
* Improved: **Check All** and **Un-Check All** on the **Tools** tab work on large sites.
* Improved: Activating or updating plugins no longer waits for the **Plugins** screen info.
* Improved: Deactivating and uninstalling remove the scheduled events on every site.
* Improved: Three misspelled schema filters have new names; the old names still work.

**Bug fixes**

* Fixed: The info appeared in automatic excerpts.
* Fixed: The `wp_last_modified_info` custom field was never saved to the database.
* Fixed: **Default Mode** schema turned the theme's `datePublished` into `dateModified` on every page.
* Fixed: The modified date could end up earlier than the publish date, or be reused by a later save.
* Fixed: WooCommerce variations and unlocked products kept old dates, and locked products could still change.
* Fixed: **Lock Modified Date** did nothing on private post types, and autosaves could change the post's date.
* Fixed: Custom post types without custom fields lost their other features in the block editor.
* Fixed: The blocks and the **Modified** row were missing on WordPress 5.8 to 6.5, and some features failed on WordPress before 5.7.
* Fixed: Schema dates were wrong before WordPress 5.3, and some output used the wrong post when a loop was left open.
* Fixed: Menus, Customizer changes and the embed cache changed the site modified date.
* Fixed: Notification e-mails were sent on trash and restore, on publishing drafts, and to the previous author.
* Fixed: The **Plugins** screen info check could delete its own queue or repeat plugins.
* Fixed: Smaller issues with Elementor `<time>` tags, the default **Post Date CSS Selectors** and the **Lock Modified** count.

= 1.9.7 =
Release Date: December 14, 2026

**New**

* Added: **Lock Modified Date of New Posts** setting (filter `wplmi/lock_new_post`).
* Added: **Custom Field Date Time Format** setting for the `wp_last_modified_info` custom field, applied to all posts at once.
* Added: **Recently Updated Posts** block, widget and `[lmt-recently-updated-posts]` shortcode.

**Security**

* Security: `[lmt-post-modified-info]` could reveal private posts, drafts and e-mail addresses.
* Security: Author names in templates are escaped, and date formats can no longer print HTML.
* Security: Settings actions require `manage_options`, and imported settings are sanitized.
* Security: Block output, block editor flags, notification e-mails and submitted dates are escaped or validated.

**Improvements**

* Improved: New documentation for every feature, linked from the **Plugins** screen, the settings screen and the **Help** tab.
* Improved: Tested with WordPress 7.2.

**Bug fixes**

* Fixed: Templates showed nothing until the settings were saved once.
* Fixed: **Reset All Settings** also deleted every post's lock and hide choices.
* Fixed: Human-readable dates said "ago ago" or were off by the UTC offset. Add "ago" to your template if you want it.
* Fixed: Block editor saves did not update the last editor, the custom field or the site modified date.
* Fixed: Classic editor, quick edit and bulk edit could drop dates, pick the wrong month or set the year to 1970.
* Fixed: Elementor pages missed the info, and some Elementor tags returned nothing.
* Fixed: **Replace Published Date** changed every matching date on the page (filter `wplmi/replace_all_matches`).
* Fixed: **Lock Modified Date** did not work when WooCommerce changed stock or ratings.
* Fixed: Notification e-mails showed the old title, ignored the draft option and could have no recipient.
* Fixed: Posts were sorted by modified date until the settings were saved once.
* Fixed: Several `[lmt-post-modified-info]` attributes did not work as documented.
* Fixed: Settings screen dialogs that never closed, broken tabs and untranslatable strings.
* Fixed: The **Last Modified** column was too wide (filter `wplmi/admin_column_width`), and the Users column sorted wrongly.
* Fixed: Smaller issues in the admin bar, dashboard widget, schema, Custom CSS and on PHP 8.
* Fixed: Deactivating and uninstalling left scheduled events and data behind.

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

= 1.9.10 =
Brings back the Modified row in the block editor on sites with the Gutenberg plugin, fixes critical errors with some themes and plugins, and keeps backslashes in Custom CSS. Notification e-mails now go to each recipient separately, and the Custom Author lists show only users who can write posts.

= 1.9.9 =
Fixes "503 Service Unavailable" errors and "Update failed: -1" after updating plugins.

= 1.9.8 =
Security release with a new settings screen (Posts is now Display, Misc. is now Editor & Admin). The info is no longer added to RSS feeds, and the schema `author` is now the post's author.

= 1.9.7 =
Security release with a Recently Updated Posts block and widget. Human-readable dates no longer add "ago"; add it to your template if needed.
