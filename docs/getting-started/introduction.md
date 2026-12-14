# Introduction

> [!TIP]
> **In short:** WP Last Modified Info shows visitors when a post was last
> updated, tells search engines the same date, and lets you control that date
> from the editor. Use it when you update old posts and want readers to see
> that the content is fresh.

## What the plugin does

Every post in WordPress has two dates:

- The **published date** is when the post first went live.
- The **modified date** is when someone last saved a change to it.

Most themes only show the published date. A post you rewrote last week can
still say "Published in 2019". WP Last Modified Info fixes that. It adds a
line such as "Last Updated on December 14, 2026 by Jane Doe" to your posts,
and gives you tools to manage that date.

See the [glossary](glossary.md) for the words used on these pages.

## Why the modified date matters

- **Visitors trust fresh content.** A reader who sees a recent update date
  knows the information was checked. This matters for news, tutorials, prices,
  reviews and anything that goes out of date.
- **Search engines read it too.** Search engines can read the modified date
  from [structured data](glossary.md#structured-data) called `dateModified`.
  The plugin can add this data for you.
- **You stay in control.** Small fixes (a typo, a new tag) also change the
  modified date. The plugin lets you lock the date so only real updates count.

## Tour of the features

### Show the date to visitors

| Feature | What it does | Page |
| --- | --- | --- |
| Automatic display | Adds the modified info before or after the post content, with no code. | [Automatic display](../show-the-date/automatic-display.md) |
| HTML template | Lets you write the exact text and HTML that is shown, with `%placeholders%` for the date, author and more. | [HTML template](../show-the-date/html-template.md) |
| Shortcodes | `[lmt-post-modified-info]`, `[lmt-page-modified-info]`, `[lmt-site-modified-info]` and `[lmt-template-tags]` show the info anywhere you can type a shortcode. | [Shortcodes](../show-the-date/shortcodes.md) |
| Template tags | PHP functions for theme files: `the_last_modified_info()` and `get_the_last_modified_info()`. | [Template tags](../show-the-date/template-tags.md) |
| Blocks | **Modified Date**, **Modified Date Template** and **Site Modified Date** blocks for the block editor and block themes (WordPress 5.8+). | [Blocks](../show-the-date/blocks.md) |
| Recently updated posts | A **Recently Updated Posts** widget, block and `[lmt-recently-updated-posts]` shortcode that list your latest updated posts. | [Recently updated posts](../show-the-date/recently-updated-posts.md) |
| Replace the published date | Makes your theme show the modified date where it normally shows the published date, or removes the dates. | [Replace the published date](../show-the-date/replace-published-date.md) |
| Styling | A **Custom CSS Code** box and CSS classes to change how the info looks. | [Styling](../show-the-date/styling.md) |

### Control the date in the editor

| Feature | What it does | Page |
| --- | --- | --- |
| Change the modified date | Set the modified date by hand in the classic editor, the block editor or Quick Edit. | [Change the modified date](../editor/change-modified-date.md) |
| Lock the modified date | Keep the date as it is when you save small changes. Lock one post, all posts, or every new post. | [Lock the modified date](../editor/lock-modified-date.md) |
| Hide on the frontend | Stop the automatic info on a single post. | [Hide on frontend](../editor/hide-on-frontend.md) |
| Bulk edit | Change the date or the lock of many posts at once. | [Bulk edit](../editor/bulk-edit.md) |
| Admin columns | A **Last Modified** column on post lists, a **Lock Modified** view, and a **Last Updated** column on the Users screen. | [Admin columns](../editor/admin-columns.md) |
| Admin bar and dashboard | An "Updated … ago" item in the admin bar and a **Last Updated** dashboard widget. | [Admin bar and dashboard](../editor/admin-bar-and-dashboard.md) |

### Search engines and SEO

| Feature | What it does | Page |
| --- | --- | --- |
| Schema markup | Adds `dateModified` [JSON-LD](glossary.md#json-ld) or microdata, or converts the dates other SEO plugins output. | [Schema](../seo/schema.md) |
| SEO plugins | Works with Yoast SEO, Rank Math, All in One SEO and others. | [SEO plugins](../seo/seo-plugins.md) |
| Post sorting | Lists posts by modified date on the home, category and tag pages, or in the admin. | [Post sorting](../seo/post-sorting.md) |

### More features

| Feature | What it does | Page |
| --- | --- | --- |
| E-mail notifications | Sends an e-mail with the changes when someone edits a post. | [E-mail notifications](../more-features/email-notifications.md) |
| WooCommerce | Keeps a locked product's date when orders change its stock. | [WooCommerce](../more-features/woocommerce.md) |
| Elementor | Shows the info on Elementor pages and adds dynamic tags for Elementor Pro. | [Elementor](../more-features/elementor.md) |
| Page builders and custom field | Stores the formatted date in the `wp_last_modified_info` [custom field](glossary.md#custom-field) for Divi and other builders. | [Page builders and custom field](../more-features/page-builders-and-custom-field.md) |
| Plugins screen info | Shows the last update date, rating and "Tested up to" version of your other plugins. | [Plugins screen info](../more-features/plugins-screen-info.md) |
| REST API | Adds a `modified_by` field to the [REST API](glossary.md#rest-api). | [REST API](../more-features/rest-api.md) |

## Where to start

1. [Install and activate the plugin](installation.md).
2. Follow the [quick start](quick-start.md) to show "Last Updated on …" on
   your posts.
3. Browse the [settings reference](../settings/overview.md) when you want to
   fine-tune something.

> [!NOTE]
> The plugin does not show anything to visitors until you turn on
> **Show Info on Frontend** on the **Posts** tab. The admin tools, such as the
> **Last Modified** column, work right after activation.

## Common questions

<details>
<summary>Does the plugin change my published date?</summary>

No. The published date stays as it is. The plugin only shows, changes or locks
the modified date. The **Post Date Time Change or Removal** option can make
your theme *display* the modified date in place of the published date, but the
stored published date does not change. See
[Replace the published date](../show-the-date/replace-published-date.md).

</details>

<details>
<summary>Does it work with my theme?</summary>

The automatic display adds the info to the post content, so it works with
themes that show content in the usual WordPress way. If your theme does not,
use a [shortcode](../show-the-date/shortcodes.md), a
[block](../show-the-date/blocks.md) or a
[template tag](../show-the-date/template-tags.md). See
[Troubleshooting](../help/troubleshooting.md) if the info does not appear.

</details>

<details>
<summary>Is it free?</summary>

Yes. The plugin is free on WordPress.org and is developed on GitHub.

</details>

---

**Related:** [Installation](installation.md) · [Quick start](quick-start.md) ·
[Glossary](glossary.md) · [FAQ](../help/faq.md)
