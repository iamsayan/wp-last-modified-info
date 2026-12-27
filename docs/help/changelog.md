# Changelog

> [!TIP]
> **In short:** The main changes in each version of WP Last Modified Info.
> Read the notes for 1.9.8 if you show the info in feeds or read the schema
> `author`, and for 1.9.7 if you use human-readable dates. In 1.9.8 the
> settings moved to new tabs; see the [settings overview](../settings/overview.md).

The full history is in [`changelog.txt`](https://github.com/iamsayan/wp-last-modified-info/blob/master/changelog.txt) (1.8.9 and
earlier) and in the `CHANGELOG.md` file of the plugin.

## 1.9.10

Release date: December 27, 2026. Tested with WordPress 7.2. See [Change the modified date](../editor/change-modified-date.md).

### Improvements

- The sidebar of the settings screen links to more plugins by the author, and
  all of it can be reached in small windows.
- The **Documentation** box on the settings screen also links to the settings
  reference.
- The **Preview** box on the settings screen stays in view while you scroll.
- The **Save Changes** button on the settings screen has the same size as other
  WordPress buttons.
- The **Help** tab of the settings screen answers more questions, and no longer
  lists the author's other plugins.
- The items in the multi-select boxes on the settings screen, such as **Post
  Types**, have even spacing.

### Bug fixes

- The **Modified** row, with **Hide on Frontend** and **Lock Modified Date**,
  was missing from the block editor sidebar when the Gutenberg plugin is
  active, as on WordPress.com.
- A critical error ("Too few arguments to function … replace_date()") when a
  theme, such as The7, reads the post date with fewer details than WordPress
  does.
- A critical error when another plugin or theme runs a WordPress action, such as
  `save_post`, with fewer details than WordPress does.
- Backslashes were removed from **Custom CSS**, the date templates and the
  e-mail message, so CSS like `content: "\2014"` or icon font codes stopped
  working.
- WooCommerce replaced a modified date picked for an unlocked product with the
  current time.
- An order brought back an old modified date on unlocked WooCommerce products
  changed through the REST API since their last edit.
- **Theme's Published Date** did not apply to posts a theme loads with "Load
  more" or infinite scroll.
- `%author_archive%`, `%author_posts_url%` and the Elementor **Last Modified
  Author URL** tag no longer link the archive of a user who has not published
  posts, since its address contains their login name.
- **Email Notifications** sent one e-mail to all recipients, so each one saw
  the other addresses. Each recipient now gets their own e-mail.
- The **Custom Author** lists loaded every user, which made the settings
  screen very slow on shops with many customer accounts.
- Apps that send a whole post back through the REST API, with its old
  `modified` value, kept the modified date from changing.
- `[lmt-post-modified-info id="…"]` showed nothing where there is no current
  post, such as a footer widget on a 404 page.
- **Inline Mode** schema left out the `dateModified` markup on a static front
  page.
- The **Modified Date Template** block showed nothing in the editor; it now
  previews each post, also inside a **Query Loop**.
- The settings screen stayed empty when its address ended with an unexpected
  part such as `#tab=1`.
- On the settings screen, the WordPress admin menu scrolled out of view with
  the page when it was taller than the window.
- The tab bar of the settings screen moved up and down when you scrolled over
  it.
- **Lock Modified Date of New Posts**, **Check All** and **Un-Check All**
  skipped private post types with an admin screen and WooCommerce variations.
- A locked or picked modified date on a draft was replaced with the current
  time on every save.
- The **Updated:** date on the **Plugins** screen could be a day off, or show
  January 1, 1970 on old WordPress versions.

## 1.9.9

Release date: December 19, 2026. Tested with WordPress 7.2. See [Plugins screen info](../more-features/plugins-screen-info.md).

### Improvements

- Removed the unused background processing library, so the plugin is smaller.

### Bug fixes

- "503 Service Unavailable" errors after updating or activating plugins. The
  **Plugins** screen info is now fetched by WP-Cron in one short request, one
  check at a time.
- "Update failed: -1" when updating other plugins on sites without
  WooCommerce.
- The **Plugins** screen info was never refreshed on sites where WP-Cron does
  not run. Late checks now run when you open the **Plugins** screen, and
  failed ones are tried again.
- The weekly **Plugins** screen check was never scheduled on WordPress 4.7 to
  5.3, and left out network-activated plugins.

## 1.9.8

Release date: December 15, 2026. Tested with WordPress 7.2. See the [settings overview](../settings/overview.md) and [Schema markup](../seo/schema.md).

### Security

- The schema of a password-protected post showed the start of its text as
  `description`.
- The Elementor **Last Modified Author URL** tag could show other editors'
  e-mail addresses.
- Author links (`%author_url%`, schema `url`) revealed the login name of users
  who never published a post.
- `[lmt-post-modified-info author_id="…"]` now accepts only users who have
  published posts.

### Improvements

- New settings screen with titled sections, a live **Preview**, a save bar at
  the bottom, keyboard-friendly switches and a docs sidebar. Your settings are
  kept.
- Settings regrouped: **Posts** is now **Display**, **Misc.** is now **Editor
  & Admin**, and each tab has its own address.
- The schema names the post's author as `author` and the last editor as
  `editor`.
- The info is no longer added to RSS feeds (filter `wplmi/show_info_in_feed`).
- The site modified date changes only when a published, unlocked post is saved
  (filter `wplmi/update_site_modified_time`).
- On WordPress 7.2 and newer, the block editor's **Modified** row sits under
  **Date** (filter `wplmi/post_summary_field`).
- The **Post Modified Date** block shows the right date in a **Query Loop**
  and in Site Editor templates.
- **Check All** and **Un-Check All** on the **Tools** tab work on large sites.
- Activating or updating plugins no longer waits for the **Plugins** screen
  info.
- Deactivating and uninstalling remove the scheduled events on every site.
- Three misspelled schema filters have new names; the old names still work.

### Bug fixes

- The info appeared in automatic excerpts.
- The `wp_last_modified_info` custom field was never saved to the database.
- **Default Mode** schema turned the theme's `datePublished` into
  `dateModified` on every page.
- The modified date could end up earlier than the publish date, or be reused
  by a later save.
- WooCommerce variations and unlocked products kept old dates, and locked
  products could still change.
- **Lock Modified Date** did nothing on private post types, and autosaves
  could change the post's date.
- Custom post types without custom fields lost their other features in the
  block editor.
- The blocks and the **Modified** row were missing on WordPress 5.8 to 6.5,
  and some features failed on WordPress before 5.7.
- Schema dates were wrong before WordPress 5.3, and some output used the wrong
  post when a loop was left open.
- Menus, Customizer changes and the embed cache changed the site modified
  date.
- Notification e-mails were sent on trash and restore, on publishing drafts,
  and to the previous author.
- The **Plugins** screen info check could delete its own queue or repeat
  plugins.
- Smaller issues with Elementor `<time>` tags, the default **Post Date CSS
  Selectors** and the **Lock Modified** count.

## 1.9.7

Release date: December 14, 2026. Tested with WordPress 7.2. See [Recently updated posts](../show-the-date/recently-updated-posts.md) and [Lock the modified date](../editor/lock-modified-date.md).

### New

- **Lock Modified Date of New Posts** setting (filter `wplmi/lock_new_post`).
- **Custom Field Date Time Format** setting for the `wp_last_modified_info`
  custom field, applied to all posts at once.
- **Recently Updated Posts** block, widget and `[lmt-recently-updated-posts]`
  shortcode.

### Security

- `[lmt-post-modified-info]` could reveal private posts, drafts and e-mail
  addresses.
- Author names in templates are escaped, and date formats can no longer print
  HTML.
- Settings actions require `manage_options`, and imported settings are
  sanitized.
- Block output, block editor flags, notification e-mails and submitted dates
  are escaped or validated.

### Improvements

- New documentation for every feature, linked from the **Plugins** screen, the
  settings screen and the **Help** tab.

### Bug fixes

- Templates showed nothing until the settings were saved once.
- **Reset All Settings** also deleted every post's lock and hide choices.
- Human-readable dates said "ago ago" or were off by the UTC offset. Add "ago"
  to your template if you want it.
- Block editor saves did not update the last editor, the custom field or the
  site modified date.
- Classic editor, quick edit and bulk edit could drop dates, pick the wrong
  month or set the year to 1970.
- Elementor pages missed the info, and some Elementor tags returned nothing.
- **Replace Published Date** changed every matching date on the page (filter
  `wplmi/replace_all_matches`).
- **Lock Modified Date** did not work when WooCommerce changed stock or
  ratings.
- Notification e-mails showed the old title, ignored the draft option and
  could have no recipient.
- Posts were sorted by modified date until the settings were saved once.
- Several `[lmt-post-modified-info]` attributes did not work as documented.
- Settings screen dialogs that never closed, broken tabs and untranslatable
  strings.
- The **Last Modified** column was too wide (filter
  `wplmi/admin_column_width`), and the Users column sorted wrongly.
- Smaller issues in the admin bar, dashboard widget, schema, Custom CSS and on
  PHP 8.
- Deactivating and uninstalling left scheduled events and data behind.

## 1.9.6

Release date: January 30, 2026. Tested with WordPress 6.9.

- **Security:** Added a missing permission check to bulk edit.

## 1.9.5

Release date: November 11, 2025.

- **Security:** The shortcode's `hide_archive` attribute accepted any
  function name. Only WordPress's own conditional functions are allowed now.
- **Fixed:** Changing the modified date and checking **Lock Modified Date** at
  the same time reverted the date to the current time.

## 1.9.4

Release date: November 9, 2025.

- **Improved:** Date formats in shortcodes are validated.
- **Fixed:** An error while publishing posts.

## 1.9.3

Release date: November 6, 2025.

- **Improved:** WooCommerce integration supports High-Performance Order
  Storage (HPOS).
- **Improved:** Template tags, the admin column, the schema markup and the
  `[lmt-post-modified-info]` shortcode were reworked.
- **Fixed:** Warnings when post data was read too early, a time zone edge case
  around daylight saving time changes, and console warnings in the Site
  Editor.

## 1.9.2

Release date: April 28, 2025. Tested with WordPress 6.8.

- **Improved:** The Last Modified control in the block editor.
- **Improved:** The admin column date now matches WordPress's own date column.
- **Added:** Compatibility with Rank Math's lock modified date.
- **Fixed:** Block editor console warnings and several PHP errors.

## 1.9.1

Release date: August 9, 2024. Tested with WordPress 6.6.

- Code updated to the WordPress coding standards.

## 1.9.0

Release date: March 17, 2024. Tested with WordPress 6.5.

- Fewer options loaded on every page, and updated libraries.

## Older versions

A short summary of the main milestones. See
[`changelog.txt`](https://github.com/iamsayan/wp-last-modified-info/blob/master/changelog.txt) for every change.

### 1.8.x (May 2022 to February 2024)

- **1.8.9:** The lock works in the block editor for custom post types that
  use the REST API. PHP 7.0 became the minimum.
- **1.8.8:** Integration with All in One SEO's modified date option.
- **1.8.5 to 1.8.7:** Fixes for locking, bulk editing, the "Lock Modified"
  view and WooCommerce products.
- **1.8.4:** Sorting for the Users screen column.
- **1.8.0:** A new settings screen, block editor controls and three blocks for
  WordPress 5.8 and newer.

### 1.7.x (August 2020 to June 2021)

- **1.7.6:** Bulk editing of the modified date, and a view of locked posts.
- **1.7.4:** Plugin info on the **Plugins** screen.
- **1.7.3:** Option to hide post dates from search engines; `datePublished`
  microdata is replaced with `dateModified`.
- **1.7.2:** The `[lmt-template-tags]` shortcode.
- **1.7.1:** Copy and paste for exporting and importing settings.
- **1.7.0:** The plugin was rewritten, with HTML templates, the "replace
  published date" method, archive options and a CSS editor.

### 1.6.x and earlier (April 2018 to April 2020)

- **1.6.6:** The `[lmt-site-modified-info]` shortcode and sorting by modified
  date on the site.
- **1.5.5:** Sorting by modified date in the admin.
- **1.5.0:** E-mail notifications when a post changes.
- **1.4.8:** The published and modified time gap.
- **1.4.4:** JSON-LD schema markup.
- **1.4.0:** Elementor dynamic tags.
- **1.3.1:** Editing the modified date by hand.
- **1.0.0:** First release, April 25, 2018.

---

**Related:** [FAQ](faq.md) · [Troubleshooting](troubleshooting.md) ·
[Installation](../getting-started/installation.md)
