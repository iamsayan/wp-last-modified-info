# Data reference

> [!TIP]
> **In short:** a list of everything WP Last Modified Info stores in your
> database: options, post meta, user meta, transients and scheduled events,
> and what the **Reset Settings** tool and uninstalling delete.

All names below are public. They keep their spelling between versions.

## Settings option: `lmt_plugin_global_settings`

All settings screen values are stored in one option, as an array. Every key
starts with `lmt_`. Keys of unchecked checkboxes and empty multi-selects are
not stored.

- Checkboxes store `"1"` when on.
- Multi-selects store an array of strings.
- Everything else is a string.

Before the settings are saved for the first time, the option does not exist
and the code uses the defaults below. Multi-selects use their default only
until the first save; after that, a missing key means "nothing selected".

### Posts tab

| Key | Field | Values | Default |
|---|---|---|---|
| `lmt_enable_last_modified_cb` | **Show Info on Frontend** | `1` | off |
| `lmt_show_last_modified_time_date_post` | **Modified Info Display Method** | `before_content`, `after_content`, `replace_original`, `manual` | `before_content` |
| `lmt_last_modified_format_post` | **Modified Info Format for Posts** | `default`, `human_readable` | `default` |
| `lmt_date_time_format` | **Modified Info Date Time Format** | date format | site date format |
| `lmt_gap_on_post` | **Published & Modified Time Gap** | seconds: `0`, `86400`, `172800`, `259200`, `432000`, `604800`, `1296000`, `2592000` | `0` |
| `lmt_show_author_cb` | **Show Last Modified Author as** | `default`, `custom` | `default` |
| `lmt_show_author_list` | **Set Custom Post Author** | user ID | none |
| `lmt_archives` | **Disable Output on Archive(s)** | array of `is_home`, `is_front_page`, `is_author`, `is_category`, `is_tag`, `is_search`, `is_archive`, `is_tax` | `is_home`, `is_author`, `is_category`, `is_tag`, `is_search` |
| `lmt_css_selectors` | **Enter the Post Date CSS Selector(s)** | CSS selector | `ul li.meta-date` |
| `lmt_last_modified_info_template` | **HTML Template to Display** | HTML | the default template shown on the screen (`default_info_template()`); also used when saved empty |
| `lmt_custom_post_types_list` | **Enable for Post Type(s)** | array of post type names | `post` |

### Template Tag tab

| Key | Field | Values | Default |
|---|---|---|---|
| `lmt_last_modified_format_tt` | **Last Modified Info Format for Posts** | `default`, `human_readable` | `default` |
| `lmt_tt_set_format_box` | **Last Modified Info Date Time Format** | date format | site date format |
| `lmt_show_author_tt_cb` | **Display Last Modified Author Name** | `default`, `custom` | `default` |
| `lmt_show_author_list_tt` | **Custom Post Author for All Posts** | user ID | none |
| `lmt_last_modified_info_template_tt` | **HTML Template for Template Tags** | HTML | the default template shown on the screen (`default_info_template()`); also used when saved empty |

### Schema tab

| Key | Field | Values | Default |
|---|---|---|---|
| `lmt_enable_jsonld_markup_cb` | **JSON-LD Schema Markup Mode** | `enable`, `inline`, `comp_mode`, `disable` | `disable` |
| `lmt_enable_jsonld_markup_post_types` | **Select Post Types for JSON-LD Markup** | array of post type names | `post` |
| `lmt_enable_schema_support_cb` | **Enable Enhanced Schema Support** | `1` | off |

### Notification tab

| Key | Field | Values | Default |
|---|---|---|---|
| `lmt_enable_notification_cb` | **Enable Notification on Post Update?** | `1` | off |
| `lmt_enable_author_noti_cb` | **Send Notification to Post Author?** | `1` | off |
| `lmt_enable_draft_noti_cb` | **Send Notification when Draft Changes?** | `1` | off |
| `lmt_email_recipient` | **Send Email to these Email Recipient(s)** | comma-separated e-mail addresses | site admin e-mail |
| `lmt_enable_noti_post_types` | **Select Post Types for Diff Detection** | array of post type names | `post` |
| `lmt_email_subject` | **Enter Email Notification Subject** | text | the default subject shown on the screen (`default_email_subject()`); also used when saved empty |
| `lmt_email_message` | **Enter Email Notification Message Body** | HTML | the default body shown on the screen (`default_email_message()`); also used when saved empty |

### Misc. tab

| Key | Field | Values | Default |
|---|---|---|---|
| `lmt_enable_on_admin_bar_cb` | **Show Modified Info on Admin Bar** | `1` | off |
| `lmt_disable_plugin_info` | **Hide Plugins Last Modified Info** | `1` | off |
| `lmt_admin_default_sort_order` | **Default Admin Post Sorting Order** | `default`, `modified`, `published` | `default` |
| `lmt_default_sort_order` | **Default Frontend Post Sorting Order** | `default`, `modified`, `published` | `default` |
| `lmt_lock_new_posts` | **Lock Modified Date of New Posts** | `1` | off |
| `lmt_replace_published_date` | **Post Date Time Change or Removal** | `none`, `replace`, `remove` | `none` |
| `lmt_custom_field_format` | **Custom Field Date Time Format** | date format | site date format + ` @ ` + site time format |
| `lmt_custom_style_box` | **Custom CSS Code (if required)** | CSS (HTML tags stripped) | empty |
| `lmt_del_plugin_data_cb` | **Delete Plugin Data upon Uninstallation** | `1` | off |

In the sort order keys, `modified` is **Modified Post First** (modified date,
descending) and `published` is **Modified Post Last** (modified date,
ascending).

### How values are cleaned

Every save, file import and paste import goes through
`Dashboard::sanitizeOutput()`, then the `wplmi/validate_input` filter:

- Keys that do not start with `lmt_` are dropped.
- The two HTML templates, the e-mail subject and the e-mail body go through
  `wp_kses_post()`.
- The custom CSS goes through `wp_strip_all_tags()`.
- Arrays go through `sanitize_text_field()` per item.
- Everything else goes through `sanitize_text_field()`.

Date formats are validated when they are used, not when saved. A format
with characters outside the allowed date letters and separators (or an
escaped `<`, `>`, `"`, `'` or `&`) falls back to a default.

## Other options

| Option | Contents | Written when |
|---|---|---|
| `wplmi_site_global_update_info` | Timestamp (site-local) of the last saved post, used by `[lmt-site-modified-info]` and the **Site Modified Date** block. | On `save_post` of a **published** post of a type visitors can view, unless its modified date is locked (filter `wplmi/update_site_modified_time`). Drafts, pending and private posts, revisions, autosaves, excluded order types, menus, Customizer changes and the oEmbed cache do not count. |
| `lmt_dashboard_widget_options` | `[ 'number' => int ]`, the number of posts in the **Last Updated** dashboard widget (3 to 100). | When the widget's **Configure** form is saved. |
| `wplmi_plugin_api_data` | WordPress.org details per plugin slug (`version`, `requires`, `tested`, `last_updated`, `rating`, `num_ratings`, `active_installs`, `svn_exists`). | By the weekly fetch, and when a plugin is activated or updated. A plugin's entry is removed when it is deactivated. |
| `wplmi_plugin_installed_time` | Time the plugin first showed an admin notice; used to time the notices. | First admin page view by an administrator. |
| `wplmi_plugin_dismiss_rating_notice`, `wplmi_plugin_dismiss_donate_notice` | `"1"` when a notice was dismissed. | When you dismiss a notice. |
| `wplmi_plugin_no_thanks_rating_notice`, `wplmi_plugin_no_thanks_donate_notice` | `"1"` after "Nope, maybe later". | When you pick that link. |
| `wplmi_plugin_dismissed_time`, `wplmi_plugin_dismissed_time_donate` | Time of "Nope, maybe later"; the notice returns after 14 or 15 days. | When you pick that link. |

The weekly fetch uses the bundled `deliciousbrains/wp-background-processing`
library. While it runs, it keeps temporary site options and site transients
whose names start with `wp_wplmi_fetch_plugin_data` (queue batches, status,
process lock). On multisite, sites other than the main site use their own
queue, `wp_wplmi_fetch_plugin_data_{site ID}`, because site options are shared
by the whole network.

## Post meta

| Meta key | Values | Purpose |
|---|---|---|
| `_lmt_disableupdate` | `yes`, `no` | **Lock Modified Date**. Set by the editors, quick edit, bulk edit, **Check All** / **Un-Check All**, **Lock Modified Date of New Posts** and the REST API. |
| `_lmt_disable` | `yes`, `no` | **Hide on Frontend**. Set by the classic editor's **Modified Info** box, the block editor and the REST API. |
| `_wplmi_last_modified` | `Y-m-d H:i:s` (site-local) | Copy of `post_modified`, written on every save of a post that is not an auto-draft or scheduled. Bulk edit also writes it. Used to restore the date of WooCommerce products after stock changes. |
| `wp_last_modified_info` | Formatted date | Custom field for themes and page builders. Stored on `save_post`, but `get_post_meta()` returns it freshly formatted with **Custom Field Date Time Format**. |
| `wplmi_bulk_update_datetime` | `Y-m-d H:i:s` | One-shot flag from bulk edit; used only by the bulk edit save that follows it, and deleted on the next save of that post either way. |
| `wplmi_temp_date` | — | Used by older versions. Deleted on the next save; no longer written. |
| `wplmi_shortcode` | — | Not used by this version. Only deleted by **Reset All Settings** and uninstall. |

The plugin also writes the core meta `_edit_last` (last editor) after REST
saves. See [REST API](rest-api.md#how-_edit_last-is-kept-up-to-date).

## User meta

| Meta key | Values | Purpose |
|---|---|---|
| `profile_last_modified` | Timestamp (site-local) | Written on `profile_update`. Shown and sortable in the **Last Updated** column of the **Users** screen. |

## Transients

| Transient | Lifetime | Purpose |
|---|---|---|
| `wplmi_temp_date_{post ID}` | 60 seconds (filter `wplmi/temp_date_expiration`) | The modified date chosen in the block editor, kept for its follow-up meta box request. Only that request uses it. |
| `wplmi-show-notice-on-activation` | Until shown | Shows the "Thanks for installing" notice once after activation. |
| `wplmi_import_db_done` | Until shown | Shows the import success notice once. |

## Scheduled events (WP-Cron)

| Hook | Schedule | Purpose |
|---|---|---|
| `wplmi/fetch_plugin_data` | Weekly; scheduled on `init` when missing | Starts the WordPress.org details fetch for active plugins, unless **Hide Plugins Last Modified Info** is on. |
| `wp_wplmi_fetch_plugin_data_cron` (`wp_wplmi_fetch_plugin_data_{site ID}_cron` on multisite sites other than the main one) | Set by the background processing library while a fetch is queued | Health check that continues the queue. |

Both are cleared on deactivation (also with WP-CLI, and on every site when the
plugin is network-deactivated) and on uninstall, whatever the
**Delete Plugin Data upon Uninstallation** setting.

## Requests to other sites

The Plugins screen feature calls the WordPress.org plugin API
(`plugins_api()`) and checks `https://plugins.svn.wordpress.org/<slug>/`.

- The weekly fetch covers every active plugin that lives in its own folder,
  with a 2-second pause between plugins.
- Activating or updating a plugin fetches that plugin.
- When **Hide Plugins Last Modified Info** is on, no new fetch is started.

## AJAX actions

All require a logged-in user and a nonce.

| Action | Used by | Capability |
|---|---|---|
| `wplmi_process_set_meta` | **Check All** / **Un-Check All** | `manage_options` |
| `wplmi_process_copy_data` | **Copy** (export) | `manage_options` |
| `wplmi_process_import_plugin_data` | **Paste** (import) | `manage_options` |
| `wplmi_process_delete_plugin_data` | **Reset All Settings** | `manage_options` |
| `wplmi_process_bulk_edit` | Bulk edit on post lists | `edit_post`, checked per post |

## What Reset Settings deletes

The **Reset All Settings** button on the [Tools tab](../settings/tools-tab.md)
deletes, on the current site:

- Options: `lmt_plugin_global_settings`, `lmt_dashboard_widget_options`,
  `wplmi_plugin_api_data` (cached wordpress.org data; fetched again later).
- Post meta of all posts: `wplmi_shortcode` and `wplmi_temp_date` (left over
  from older versions) and the bulk edit flag `wplmi_bulk_update_datetime`.

It keeps each post's `_lmt_disableupdate` and `_lmt_disable` choices,
`_wplmi_last_modified`, `wp_last_modified_info`, the site modified date
(`wplmi_site_global_update_info`), user meta, the notice options, transients
and scheduled events. `post_modified` itself is not changed. Uninstall still
removes the post meta when **Delete Plugin Data upon Uninstallation** is on.

## What deactivation deletes

Deactivating the plugin deletes the notice options
(`wplmi_plugin_dismiss_*`, `wplmi_plugin_no_thanks_*`,
`wplmi_plugin_installed_time`, `wplmi_plugin_installed_time_donate`,
`wplmi_plugin_dismissed_time`, `wplmi_plugin_dismissed_time_donate`) and
clears both scheduled events. When the plugin is network-deactivated, this is
done on every site. Settings and post data stay.

## What uninstall deletes

Deleting the plugin from the **Plugins** screen runs `uninstall.php`. It
deletes data **only** when **Delete Plugin Data upon Uninstallation** is on.
On multisite, each site is checked and cleaned on its own.

Whatever that setting, uninstall always removes what only works while the
plugin is installed: the scheduled events `wplmi/fetch_plugin_data` and
`wp_wplmi_fetch_plugin_data_cron`, the `wplmi_temp_date_{post ID}`
transients, and the background queue's entries (`wp_wplmi_fetch_plugin_data`
batches, status and lock).

When it is on, uninstall deletes:

- Options: `lmt_plugin_global_settings`, `wplmi_site_global_update_info`,
  `lmt_dashboard_widget_options`, `wplmi_plugin_api_data`,
  `wplmi_plugin_dismiss_rating_notice`, `wplmi_plugin_dismiss_donate_notice`,
  `wplmi_plugin_no_thanks_rating_notice`, `wplmi_plugin_no_thanks_donate_notice`,
  `wplmi_plugin_installed_time`, `wplmi_plugin_dismissed_time`,
  `wplmi_plugin_dismissed_time_donate`.
- Post meta: `_lmt_disable`, `_lmt_disableupdate`, `_wplmi_last_modified`,
  `wp_last_modified_info`, `wplmi_shortcode`, `wplmi_temp_date`,
  `wplmi_bulk_update_datetime`.
- User meta `profile_last_modified`, on single sites only. On multisite,
  user meta is shared by all sites, so it is kept.

Uninstall does not delete `wplmi_plugin_installed_time_donate`.

---

**Related:** [The Tools tab](../settings/tools-tab.md) ·
[The Misc. tab](../settings/misc-tab.md) · [Hooks](hooks.md) ·
[REST API](rest-api.md)
