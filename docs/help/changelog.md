# Changelog

> [!TIP]
> **In short:** What changed in each version of WP Last Modified Info. The
> 1.9.x versions are listed in detail; older versions are summarized. Read the
> notes for 1.9.8 if you show the info in feeds or read the schema `author`,
> and for 1.9.7 if you use human-readable dates or custom code. In 1.9.8 the
> settings moved to new tabs; see the [settings overview](../settings/overview.md).

The full history is in [`changelog.txt`](https://github.com/iamsayan/wp-last-modified-info/blob/master/changelog.txt) (1.8.9 and
earlier) and in the `CHANGELOG.md` file of the plugin.

## 1.9.9

Not released yet.

### Improvements

- The unused background processing library was removed, which makes the
  plugin smaller.

### Bug fixes

- After plugins were updated or activated, sites could show "503 Service
  Unavailable" errors for a few minutes, because the **Plugins** screen info
  was fetched through a chain of background requests, one plugin at a time.
  It is now fetched by WP-Cron in one short request for up to 50 plugins,
  about a minute later, and only one check runs at a time. See
  [Plugins screen info](../more-features/plugins-screen-info.md).
- Updating another plugin from the **Plugins** screen no longer shows "Update
  failed: -1" (HTTP 403) although the plugin was updated. The background check
  started after the update stopped WordPress's update request.
- On sites where WP-Cron does not run (few visitors, or `DISABLE_WP_CRON`
  without a server cron job), the **Plugins** screen info was never
  refreshed. A check that is more than ten minutes late now runs when you
  open the **Plugins** screen. Plugins that got no answer from WordPress.org
  are checked again an hour later.
- On WordPress 4.7 to 5.3 the weekly **Plugins** screen check was never
  scheduled. On multisite, network-activated plugins are now included.

## 1.9.8

Release date: December 15, 2026. Tested with WordPress 7.2.

### Security

- The schema of a password-protected post no longer includes the start of its
  protected text. See [Schema markup](../seo/schema.md).
- The Elementor **Last Modified Author URL** tag gives the **Author Email** link only
  on posts by users who can list users. See [Elementor](../more-features/elementor.md).
- The author link (`%author_url%` and the schema `url`) no longer points to the
  archive of a user who never published anything, which showed their login
  name. `[lmt-post-modified-info author_id="…"]` accepts only users who have
  published posts, unless the post's author can list users.

### Improvements

- Developers: correctly spelled names for three schema filters:
  `wplmi/schema_datetime_format`, `wplmi/html_output` and
  `wplmi/schema_description`. The old names still work but are deprecated.
  See [Hooks](../developers/hooks.md).
- Activating or updating plugins no longer waits for the **Plugins** screen
  info; it is fetched in the background.
- Deactivating with WP-CLI or for a whole network stops the weekly check on
  every site, and uninstalling always removes scheduled events, temporary
  dates and the background queue. See [Data reference](../developers/data-reference.md).
- **Check All** and **Un-Check All** on the **Tools** tab finish on large sites.
- Schema: the JSON-LD `author` is the post's author and the last editor is a
  separate `editor`. See [Schema markup](../seo/schema.md).
- Feeds: the info is no longer added to RSS and Atom items. The
  `wplmi/show_info_in_feed` filter brings it back. See [Hooks](../developers/hooks.md).
- Site modified date: only saving a published, unlocked post changes it;
  drafts, pending and private posts do not.
- Block editor: a modified date before the publish date becomes the publish
  date as you pick it; the **Modified** row is translated. The **Post Modified
  Date** block previews each Query Loop post's own date.
- Tools tab: the **Import Settings** file field has a screen reader label.
- Block editor on WordPress 7.2 and newer: the **Modified** row sits right
  under **Date** and looks like it. See
  [Change the modified date](../editor/change-modified-date.md).
- Settings screen: a new design that matches WordPress, with titled sections,
  shorter labels and help texts, keyboard-friendly switches and template tags,
  and a sidebar of documentation links. No setting was removed and saved settings are kept.
- Settings are grouped by what they affect: **Posts** is now **Display** (with
  the theme date, frontend post order, custom field format and custom CSS that
  were on **Misc.**), **Misc.** is now **Editor & Admin**, and **Template Tag**
  and **Notification** are **Template Tags** and **Notifications**. See the
  [settings overview](../settings/overview.md).
- A **Preview** on the **Display** and **Template Tags** tabs shows the info
  as visitors see it, and refreshes after you save.
- A save bar stays at the bottom of the window, shows **Changes saved.**
  without a pop-up and warns before you leave with unsaved changes. Each tab
  has its own address, such as `#schema`.

### Bug fixes

- Display: the info is no longer added to automatic excerpts; **Replace
  Published Date** uses the default CSS selector until you save one.
- Custom field: `wp_last_modified_info` is saved to the database again.
- Editing: a left-over bulk edit date is no longer applied on a later save;
  autosaves and revisions no longer change the post's stored date or lock.
- Notifications: trashing or restoring a post sends no e-mail.
- Site modified date: menus, Customizer changes and the embed cache no longer
  change it.
- Compatibility: `[lmt-post-modified-info id="…"]` works on WordPress before
  5.7; schema dates are correct UTC on WordPress before 5.3; Elementor no
  longer strips `class` and `id` from `<time>` tags.
- Plugins screen: the weekly check no longer deletes its own new queue.
- Post list: the **Lock Modified** count leaves out private posts you cannot see.
- Older WordPress: the blocks and the **Modified** row in the block editor work
  again on WordPress 5.8 to 6.5; the **Plugins** screen info works on 4.7 and
  4.8; before 6.9 the admin bar names the right editor.
- Custom post types: those without "custom-fields" support keep their other
  features in the block editor; locking and the date picker work on private
  post types with an admin screen.
- WooCommerce: variations get a new date when their price or stock changes;
  only locked products keep their date when WooCommerce saves them. See
  [WooCommerce](../more-features/woocommerce.md).
- Schema: with **Default Mode**, the theme's `datePublished` labels are no
  longer renamed to `dateModified` (only in **Compatibility Mode** or when
  **Theme's Published Date** is set to **Convert to Modified Date**).
- Dates: the modified date is never earlier than the publish date after
  publishing a draft or a bulk edit; a date picked in the block editor is no
  longer reused by other saves in the next minute; a skipped bulk edit stores
  no date.
- Plugins screen: activating many plugins no longer queues the same plugins
  again; multisite sites have their own queue.
- Notifications: publishing a draft sends no "updated" e-mail when draft
  notifications are off; the author e-mail goes to the new author.

## 1.9.7

Release date: December 14, 2026. Tested with WordPress 7.2.

> [!IMPORTANT]
> **Before you update:**
>
> - Human-readable dates no longer add the word "ago" on their own. If you use
>   **Human Readable Format**, write "ago" in your HTML template, for example
>   `Updated %post_modified% ago`. Templates that already said "ago" no longer
>   show "ago ago".
> - Developers: the `[lmt-post-modified-info]` shortcode now passes its
>   formatted date to the `wplmi/post_formatted_date` filter instead of
>   `wplmi/post_datetime_format`. See [Hooks](../developers/hooks.md).

### New

- **Lock Modified Date of New Posts** (Misc. tab). New posts, pages and custom
  posts start with **Lock Modified Date** checked, so small changes after
  publishing do not change the date. You can uncheck it on each post. See
  [Lock the modified date](../editor/lock-modified-date.md).
- **Custom Field Date Time Format** (Misc. tab). Sets the format of the
  `wp_last_modified_info` custom field that page builders such as Divi show.
  It used to be fixed to "date @ time". A change now applies to every post at
  once. See
  [Page builders and custom field](../more-features/page-builders-and-custom-field.md).
- **Recently Updated Posts** block, widget and `[lmt-recently-updated-posts]`
  shortcode. They list your most recently updated posts (up to 50), with the
  post type, date style and date format you choose. The block also has color,
  spacing, alignment and font size options. See
  [Recently updated posts](../show-the-date/recently-updated-posts.md).
- These docs: step-by-step pages for every feature and setting. The "Use
  these tags" and "Available Dynamic Tags" links on the settings screen now
  open them.
- **Documentation** links that open these docs: on the **Plugins** screen
  (next to **Support**), at the top of the settings screen, and on the
  **Help** tab, which also links to the quick start, the FAQ and
  troubleshooting.

### Security

- The `[lmt-post-modified-info]` shortcode could reveal private posts, other
  users' drafts and other users' e-mail addresses through its `id`,
  `template` and `author_id` attributes. It now shows only posts the visitor
  can read. `%author_email%` in a shortcode template works only in posts
  written by users who can list users.
- Author names in templates are now escaped, so a display name cannot add
  HTML attributes.
- Date formats can no longer print `<`, `>`, quotes or `&`. Such a format
  falls back to the default. All date formats are now checked the same way.
- **Reset All Settings**, **Check All / Un-Check All** and **Copy** now
  require an administrator, not only a valid form token.
- The admin notice dismiss link now requires an administrator and only hides
  the plugin's own notices.
- The **Modified Date** block now escapes the date, and its styles are
  filtered.
- The CSS selectors of **Replace Published Date** are now safely written into
  the page script.
- In the block editor, the **Hide on Frontend** and **Lock Modified Date**
  choices can be changed only by users who can edit that post.
- Notification e-mails no longer turn the content diff back into live HTML.
- A malformed modified date sent with a request is rejected.
- Imported and pasted settings now go through the same checks as the settings
  form, and only the plugin's own settings are kept.

### Bug fixes

**Showing the date**

- On Elementor pages the automatic info was missing. It is now added after
  Elementor renders the page (not inside the Elementor editor).
- **Replace Published Date** replaced every matching element, so related post
  lists all showed the same date. Only the first match is replaced now.
- `%author_url%` gave an empty link for users without a website. It now links
  to the author's archive page.
- The post content added "ago" to human-readable dates by itself since 1.9.3,
  unlike the shortcode and template tags. All outputs now behave the same.
- The human-readable date of the template tags was off by the site's time
  zone offset.
- The `filter_ids` shortcode attribute never matched.
- With the `id` attribute, the shortcode showed the last editor of the wrong
  post. `%original_author_name%` now always uses the displayed post's author.
- The shortcode ignored its `schema` attribute.
- `[lmt-template-tags escape="false"]` and `only_date="false"` were treated as
  true.
- Posts without a recorded last editor showed the author of another post.
  They now show their own author.
- Custom CSS that used the `>` child selector was broken on the site.
- The **Modified Date** and **Site Modified Date** blocks no longer print an
  empty style attribute, and print nothing when there is no date.
- The template tags, `[lmt-template-tags]` and the **Modified Date Template**
  block showed nothing until the settings were saved once. A template that
  was never saved, or saved empty, now uses the default template shown on the
  settings screen.
- **All Post Type Archives** under **Disable Output on Archive(s)** (and
  `hide_archive="is_tax"`) only matched custom taxonomy archives. It now also
  matches post type archives.

**Editing and locking**

- The `wplmi/default_checkbox_check` filter, which starts new posts with
  **Hide on Frontend** checked, did nothing. It now works in both editors.
- A post locked while still a draft was published with its creation time as
  the modified date. It now gets the publish date.
- The "modified by" author was not updated on block editor saves. It is now.
- Block editor saves did not update the `wp_last_modified_info` custom field
  or the site modified date.
- A date set in the block editor could be reused by a later save. It now
  expires after one minute.
- In the classic editor, a modified date changed without clicking **OK** was
  dropped on **Update**. It is now saved, like WordPress's published date.
- A modified date sent through the REST API with a time zone (for example
  `Z` or `+02:00`) was saved at the wrong time. It is now converted like
  WordPress's own `date` field.
- Bulk edit set the year to 1970 when only some date fields were filled.
  Empty fields now keep each post's value. Impossible dates and dates before
  the publish date are skipped.
- Quick edit picked the wrong month on non-English sites, and could fail with
  "inlineEditPost is not defined".
- The block editor calendar dots now mark posts modified in the month, not
  posts published in it.
- The **Modified Info** box appeared even when **Show Info on Frontend** was
  off.
- The **Modified Info** box and the block editor's **Hide on Frontend**
  option used no post types until the settings were saved.

**Admin screens**

- Until the settings were first saved (for example on network-activated
  multisite sites), post lists and the home, category and tag pages were
  sorted by modified date. Only an explicit choice changes the order now.
- The **Last Updated** column on the **Users** screen showed a long date
  instead of a line break, and sorting by it hid users who never updated their
  profile.
- The **Last Modified** column took 14% of the table and squeezed the title.
  It now takes 10% and its text can wrap.
- The **Lock Modified** view counted only some post statuses.
- The dashboard widget said "Tomorrow" instead of "Yesterday", and its post
  count is now limited to 3 to 100.
- The admin bar item also appeared on the blog posts page.
- The "post updated" message showed the post type slug instead of its name.
- The "Thanks for installing" notice appeared on the settings page itself.

**Schema and SEO**

- The JSON-LD schema contained HTML entities such as `&amp;`.
- **Compatibility Mode** and the `datePublished` replacement ran on every
  page even with schema disabled, and before the schema setting was saved.

**Notifications**

- **Send Notification when Draft Changes?** had no effect.
- E-mails were never sent for post types without revisions, and
  `%modified_author_name%` could name the previous editor.
- E-mails now go to the site admin e-mail when no recipient is saved.
- Placeholders such as `%post_title%` showed the post as it was before the
  change. They now use the post as it is after the change.
  `%modified_author_name%` (subject) and `%post_link%` (body) are now listed
  under the boxes.

**WooCommerce and Elementor**

- **Lock Modified Date** did not work for products changed by WooCommerce
  itself, such as stock changes from orders or new reviews. Variations are now
  restored too, and it works with HPOS.
- Removed code from 1.9.3 that wrote to WooCommerce's order tables.
- The Elementor **Last Modified Author URL** tag with **Author Website** gave
  an empty link for users without a website.
- The Elementor **Last Modified Time** tag printed nothing with the
  **Default** format.
- The Elementor **Last Modified Date** tag printed nothing when **Post Date
  Time Change or Removal** was set to **Hide from Search Engines**.

**Settings and tools**

- **Reset All Settings** also deleted every post's **Lock Modified Date** and
  **Hide on Frontend** choices and the site modified date. It now resets the
  settings only.
- An empty list of post types or archives could not be saved. The defaults
  now apply only until the settings are first saved.
- Importing settings kept nested values as objects. Invalid or empty files are
  now rejected.
- The exported file name lost the colon of a site address with a port.
- The settings page broke when syntax highlighting was off, the **Save
  Settings** button stayed disabled after an error, and failed **Reset**,
  **Copy** and **Paste** requests left a dialog open.
- The **Check All / Un-Check All** confirmation described the wrong option and
  skipped private posts.
- **Hide Plugins Last Modified Info** now also stops the requests made when a
  plugin is activated or updated.
- Deactivation now stops the weekly plugin info check. Uninstall removes more
  leftover data and works correctly on multisite.
- The default templates and the default e-mail subject and body are now
  translatable as whole sentences. More admin and block editor strings are
  translatable, including the admin bar date and the `%current_time%` date
  of notification e-mails.
- The donation notice now waits the two weeks it mentions.
- The two date format fields now say where each one applies.
- The "Media" post type no longer shows in post type lists on non-English
  sites.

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
