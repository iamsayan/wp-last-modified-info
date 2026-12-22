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

### Display tab

| Key | Field | Values | Default |
|---|---|---|---|
| `lmt_enable_last_modified_cb` | **Show Info on Frontend** | `1` | off |
| `lmt_show_last_modified_time_date_post` | **Display Method** | `before_content`, `after_content`, `replace_original`, `manual` | `before_content` |
| `lmt_custom_post_types_list` | **Post Types** | array of post type names | `post` |
| `lmt_archives` | **Hide on Archives** | array of `is_home`, `is_front_page`, `is_author`, `is_category`, `is_tag`, `is_search`, `is_archive`, `is_tax` | `is_home`, `is_author`, `is_category`, `is_tag`, `is_search` |
| `lmt_css_selectors` | **Post Date CSS Selectors** | CSS selector | `ul li.meta-date` |
| `lmt_last_modified_format_post` | **Date Style** | `default`, `human_readable` | `default` |
| `lmt_date_time_format` | **Date Time Format** | date format | site date format |
| `lmt_gap_on_post` | **Published & Modified Time Gap** | seconds: `0`, `86400`, `172800`, `259200`, `432000`, `604800`, `1296000`, `2592000` | `0` |
| `lmt_show_author_cb` | **Author to Show** | `default`, `custom` | `default` |
| `lmt_show_author_list` | **Custom Author** | user ID | none |
| `lmt_last_modified_info_template` | **HTML Template** | HTML | the default template shown on the screen (`default_info_template()`); also used when saved empty |
| `lmt_replace_published_date` | **Theme's Published Date** | `none`, `replace`, `remove` | `none` |
| `lmt_default_sort_order` | **Frontend Post Order** | `default`, `modified`, `published` | `default` |
| `lmt_custom_field_format` | **Custom Field Date Time Format** | date format | site date format + ` @ ` + site time format |
| `lmt_custom_style_box` | **Custom CSS** | CSS (HTML tags stripped) | empty |

### Template Tags tab

| Key | Field | Values | Default |
|---|---|---|---|
| `lmt_last_modified_format_tt` | **Date Style** | `default`, `human_readable` | `default` |
| `lmt_tt_set_format_box` | **Date Time Format** | date format | site date format |
| `lmt_show_author_tt_cb` | **Author to Show** | `default`, `custom` | `default` |
| `lmt_show_author_list_tt` | **Custom Author** | user ID | none |
| `lmt_last_modified_info_template_tt` | **HTML Template** | HTML | the default template shown on the screen (`default_info_template()`); also used when saved empty |

### Schema tab

| Key | Field | Values | Default |
|---|---|---|---|
| `lmt_enable_jsonld_markup_cb` | **Schema Markup Mode** | `enable`, `inline`, `comp_mode`, `disable` | `disable` |
| `lmt_enable_jsonld_markup_post_types` | **Post Types** | array of post type names | `post` |
| `lmt_enable_schema_support_cb` | **Enhanced Schema Support** | `1` | off |

### Notifications tab

| Key | Field | Values | Default |
|---|---|---|---|
| `lmt_enable_notification_cb` | **Email Notifications** | `1` | off |
| `lmt_email_recipient` | **Recipients** | comma-separated e-mail addresses | site admin e-mail |
| `lmt_enable_noti_post_types` | **Post Types** | array of post type names | `post` |
| `lmt_enable_author_noti_cb` | **Notify Post Author** | `1` | off |
| `lmt_enable_draft_noti_cb` | **Notify on Draft Changes** | `1` | off |
| `lmt_email_subject` | **Email Subject** | text | the default subject shown on the screen (`default_email_subject()`); also used when saved empty |
| `lmt_email_message` | **Email Message** | HTML | the default body shown on the screen (`default_email_message()`); also used when saved empty |

### Editor & Admin tab

| Key | Field | Values | Default |
|---|---|---|---|
| `lmt_lock_new_posts` | **Lock Modified Date of New Posts** | `1` | off |
| `lmt_enable_on_admin_bar_cb` | **Show on Admin Bar** | `1` | off |
| `lmt_admin_default_sort_order` | **Admin Post Order** | `default`, `modified`, `published` | `default` |
| `lmt_disable_plugin_info` | **Hide Info on Plugins Screen** | `1` | off |
| `lmt_del_plugin_data_cb` | **Delete Data on Uninstall** | `1` | off |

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
| `wplmi_plugin_api_data` | WordPress.org details per plugin slug (`version`, `requires`, `tested`, `last_updated`, `rating`, `num_ratings`, `active_installs`, `svn_exists`). | By the weekly fetch (which also removes plugins that are no longer active), and about a minute after a plugin is activated or updated. A plugin's entry is removed when it is deactivated. |
| `wplmi_plugin_api_lock` | Time a plugin-info check started. Only one check runs while it exists; a lock older than five minutes is taken over. | While a check runs (not autoloaded); deleted when it ends, on deactivation and on uninstall. |
| `wplmi_plugin_installed_time` | Time the plugin first showed an admin notice; used to time the notices. | First admin page view by an administrator. |
| `wplmi_plugin_dismiss_rating_notice`, `wplmi_plugin_dismiss_donate_notice` | `"1"` when a notice was dismissed. | When you dismiss a notice. |
| `wplmi_plugin_no_thanks_rating_notice`, `wplmi_plugin_no_thanks_donate_notice` | `"1"` after "Nope, maybe later". | When you pick that link. |
| `wplmi_plugin_dismissed_time`, `wplmi_plugin_dismissed_time_donate` | Time of "Nope, maybe later"; the notice returns after 14 or 15 days. | When you pick that link. |

Until 1.9.8 the fetch ran as a background queue. Its leftovers (site options
and site transients whose names start with `wp_wplmi_fetch_plugin_data`:
queue batches, status, process lock; `wp_wplmi_fetch_plugin_data_{site ID}`
on multisite sites other than the main site) are removed on the first page
load after updating, and on uninstall.

## Post meta

| Meta key | Values | Purpose |
|---|---|---|
| `_lmt_disableupdate` | `yes`, `no` | **Lock Modified Date**. Set by the editors, quick edit, bulk edit, **Check All** / **Un-Check All**, **Lock Modified Date of New Posts** and the REST API. |
| `_lmt_disable` | `yes`, `no` | **Hide on Frontend**. Set by the classic editor's **Modified Info** box, the block editor and the REST API. |
| `_wplmi_last_modified` | `Y-m-d H:i:s` (site-local) | Copy of `post_modified`, written on every save of a post that is not an auto-draft or scheduled. Bulk edit also writes it. Used to restore the date of locked WooCommerce products after WooCommerce saves them. |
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
| `wplmi_plugin_api_backoff` | 1 hour | Set when WordPress.org could not be reached; the **Plugins** screen does not run late plugin-info checks meanwhile. |

## Scheduled events (WP-Cron)

| Hook | Schedule | Purpose |
|---|---|---|
| `wplmi/fetch_plugin_data` | Weekly (the plugin adds the `weekly` schedule on WordPress before 5.4); scheduled on `init` when missing | Fetches the WordPress.org details of the active plugins, unless **Hide Info on Plugins Screen** is on. |
| `wplmi/fetch_queued_plugin_data` | Once: a minute after plugins are activated or updated (one event per request), an hour after a failed check (three tries at most), or two minutes later when another check was running | Fetches the details of the plugins given as first argument; the second argument is the try number. |

When one of these events is more than ten minutes overdue (WP-Cron did not
run), opening the **Plugins** screen runs it instead.

Until 1.9.8 a `wp_wplmi_fetch_plugin_data_cron` health check
(`wp_wplmi_fetch_plugin_data_{site ID}_cron` on multisite sites other than
the main one) ran while the background queue had work; it is removed after
updating.

Both are cleared on deactivation (also with WP-CLI, and on every site when the
plugin is network-deactivated) and on uninstall, whatever the
**Delete Data on Uninstall** setting.

## Requests to other sites

The Plugins screen feature calls the WordPress.org plugin information API
(`https://api.wordpress.org/plugins/info/1.2/`), with up to 50 plugin slugs
per request and a 10-second timeout. If a request fails, the fetch stops and
the saved details are kept.

- The weekly fetch covers every active plugin that lives in its own folder.
- Activating or updating plugins fetches those plugins a minute later, in one
  request.
- A late check run by the **Plugins** screen uses a 5-second timeout.
- When **Hide Info on Plugins Screen** is on, no new fetch is started.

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
removes the post meta when **Delete Data on Uninstall** is on.

## What deactivation deletes

Deactivating the plugin deletes the notice options
(`wplmi_plugin_dismiss_*`, `wplmi_plugin_no_thanks_*`,
`wplmi_plugin_installed_time`, `wplmi_plugin_installed_time_donate`,
`wplmi_plugin_dismissed_time`, `wplmi_plugin_dismissed_time_donate`), the
`wplmi_plugin_api_lock` option and the `wplmi_plugin_api_backoff` transient,
and clears both scheduled events. When the plugin is network-deactivated, this is
done on every site. Settings and post data stay.

## What uninstall deletes

Deleting the plugin from the **Plugins** screen runs `uninstall.php`. It
deletes data **only** when **Delete Data on Uninstall** is on.
On multisite, each site is checked and cleaned on its own.

Whatever that setting, uninstall always removes what only works while the
plugin is installed: the scheduled events `wplmi/fetch_plugin_data` and
`wplmi/fetch_queued_plugin_data`, the `wplmi_plugin_api_lock` option and
`wplmi_plugin_api_backoff` transient, the
`wplmi_temp_date_{post ID}` transients, and anything left by the background
queue used until 1.9.8 (`wp_wplmi_fetch_plugin_data_cron`, and the
`wp_wplmi_fetch_plugin_data` batches, status and lock).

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
[The Editor & Admin tab](../settings/editor-admin-tab.md) · [Hooks](hooks.md) ·
[REST API](rest-api.md)
