![WP Last Modified Info](.github/banner.png "WP Last Modified Info")

# WP Last Modified Info

Show visitors and search engines when your WordPress posts were **last
updated**. You can also change, lock or hide that date, list your recently
updated posts, and get an e-mail when a post changes.

[![WordPress plugin version](https://img.shields.io/wordpress/plugin/v/wp-last-modified-info?label=wordpress.org)](https://wordpress.org/plugins/wp-last-modified-info/)
[![Active installs](https://img.shields.io/wordpress/plugin/installs/wp-last-modified-info)](https://wordpress.org/plugins/wp-last-modified-info/)
[![Rating](https://img.shields.io/wordpress/plugin/stars/wp-last-modified-info)](https://wordpress.org/support/plugin/wp-last-modified-info/reviews/)
![WordPress](https://img.shields.io/badge/WordPress-4.7%2B-blue)
![PHP](https://img.shields.io/badge/PHP-7.0%2B-blue)
[![GitHub release](https://img.shields.io/github/v/release/iamsayan/wp-last-modified-info)](https://github.com/iamsayan/wp-last-modified-info/releases)
[![License: GPL v3](https://img.shields.io/badge/license-GPLv3-green)](license.txt)

**[📖 Documentation](docs/README.md)** ·
[Download on wordpress.org](https://wordpress.org/plugins/wp-last-modified-info/) ·
[Support forum](https://wordpress.org/support/plugin/wp-last-modified-info) ·
[Changelog](CHANGELOG.md)

## Why the modified date matters

Most themes only show the date a post was **published**. If you keep older
posts up to date, readers can't tell that a 2019 article was rewritten last
week. Search engines also read a `dateModified` value to judge how fresh a
page is.

WP Last Modified Info adds a line like this to your posts and pages, and tells
search engines the same date:

> Last Updated on December 14, 2026 by Jane Doe

## Features

**Show the date**

- Add the modified date and author **before or after the content**, or in
  place of your theme's published date, with no code.
- Write the text yourself with an **HTML template** and placeholders such as
  `%post_modified%`, `%author_name%` and `%post_link%`.
- Show a normal date or the **time since the change** ("3 days").
- Show it only on posts that really changed, with a **gap** between publishing
  and updating (for example one day).
- **Shortcodes**, **template tags** for theme files, and **blocks** for the
  block editor and block themes.
- A **Recently Updated Posts** block, widget and shortcode for a sidebar or
  footer.

**Control the date in the editor**

- **Change the modified date** by hand in the block editor, the classic editor
  and Quick Edit.
- **Lock the modified date** so small fixes don't make a post look updated.
  Lock one post, all posts at once, or every new post automatically.
- **Hide** the info on a single post.
- **Bulk edit** the date or the lock of many posts.
- A sortable **Last Modified** column on post lists, a **Lock Modified** view,
  a **Last Updated** column on the Users screen, an admin bar item and a
  dashboard widget.

**Search engines**

- `dateModified` **schema markup** as JSON-LD or microdata, or a mode that
  converts the dates your theme or SEO plugin already prints.
- Works with Yoast SEO, Rank Math, All in One SEO and other plugins that read
  the post's modified date, so they use the date you set or locked.
- **Sort posts by modified date** on the home, category and tag pages, and in
  the admin.

**More**

- **E-mail notifications** with what changed (title, content, excerpt, author,
  link, comment and ping status).
- **WooCommerce:** a locked product keeps its date when orders change its
  stock.
- **Elementor:** works on Elementor pages; with Elementor Pro, adds dynamic
  tags for the modified date, time, author and author URL.
- **Divi and other page builders:** use the `wp_last_modified_info` custom
  field, with its own date format.
- A `modified_by` field in the **REST API**.

The [feature tour](docs/getting-started/introduction.md) links to a page about
each one.

## Requirements

- WordPress 4.7 or later. The blocks need WordPress 5.8 or later.
- PHP 7.0 or later.
- The Elementor dynamic tags need Elementor Pro.

## Installation

**From your WordPress dashboard**

1. Go to **Plugins → Add New** and search for "WP Last Modified Info".
2. Click **Install Now**, then **Activate**.

**Manually**

1. Download the zip from
   [wordpress.org](https://wordpress.org/plugins/wp-last-modified-info/).
2. Go to **Plugins → Add New → Upload Plugin**, choose the zip, install and
   activate it.

The settings are under **Settings → WP Last Modified Info**. Nothing is added
to your site until you turn it on. See
[Installation](docs/getting-started/installation.md).

## Quick start

1. Go to **Settings → WP Last Modified Info**.
2. On the **Posts** tab, turn on **Show Info on Frontend**.
3. Check **Enable for Post Type(s)** (it lists **Posts** by default) and click
   **Save Settings**.
4. Open a post on your site. The "Last Updated on …" line is above the
   content.

Next: [change the wording](docs/show-the-date/html-template.md),
[lock the date of a post](docs/editor/lock-modified-date.md) or
[add schema markup](docs/seo/schema.md). The full walkthrough is in the
[quick start guide](docs/getting-started/quick-start.md).

## Shortcodes

| Shortcode | Shows |
| --- | --- |
| `[lmt-post-modified-info]` | The modified info of the current post, from the **Posts** tab settings. `[lmt-page-modified-info]` does the same. |
| `[lmt-template-tags]` | The modified info from the **Template Tag** tab settings. |
| `[lmt-site-modified-info]` | The last time any content on the site was saved. |
| `[lmt-recently-updated-posts]` | A list of recently updated posts. |

Examples:

```text
[lmt-post-modified-info date_type="human_readable" template="Updated %post_modified% ago"]
[lmt-site-modified-info format="F j, Y"]
[lmt-recently-updated-posts number="5" show_date="true"]
```

Every attribute is explained in [Shortcodes](docs/show-the-date/shortcodes.md)
and [Recently updated posts](docs/show-the-date/recently-updated-posts.md).

## Template tags

Add the info to your theme files, for example `single.php`:

```php
<?php
// Print it:
if ( function_exists( 'the_last_modified_info' ) ) {
	the_last_modified_info();
}

// Or get it as a string:
$info = function_exists( 'get_the_last_modified_info' ) ? get_the_last_modified_info() : '';
```

The output uses the **Template Tag** tab settings. See
[Template tags](docs/show-the-date/template-tags.md) and
[PHP functions](docs/developers/php-functions.md).

## Documentation

The [documentation](docs/README.md) explains every feature and every setting
step by step:

- [Getting started](docs/getting-started/introduction.md)
- [Show the modified date](docs/show-the-date/automatic-display.md)
- [Editing posts](docs/editor/change-modified-date.md)
- [Search engines](docs/seo/schema.md)
- [Settings reference](docs/settings/overview.md)
- [FAQ](docs/help/faq.md) and [Troubleshooting](docs/help/troubleshooting.md)

## For developers

- [Hooks](docs/developers/hooks.md): every action and filter (all start with
  `wplmi/`).
- [REST API](docs/developers/rest-api.md) and
  [data reference](docs/developers/data-reference.md): options, post meta and
  what uninstall removes.
- [AGENTS.md](AGENTS.md): project layout, how the plugin works, coding rules
  and the release steps.

Build from source:

```bash
npm ci && npm run build      # the blocks and the block editor sidebar
composer dump-autoload       # after adding or renaming a class under inc/
```

## Contributing

Bug reports and pull requests are welcome.

1. Open an [issue](https://github.com/iamsayan/wp-last-modified-info/issues)
   for a bug or an idea.
2. For code, fork the repository and create a branch from `master`.
3. Follow [AGENTS.md](AGENTS.md). A change users can notice also updates the
   changelogs and the docs in the same pull request.
4. Test your change in both the block editor and the classic editor.

## Support

- [Support forum](https://wordpress.org/support/plugin/wp-last-modified-info)
  on wordpress.org.
- Like the plugin? A
  [5-star review](https://wordpress.org/support/plugin/wp-last-modified-info/reviews/?rate=5#new-post)
  helps a lot.

## License

WP Last Modified Info is free software, released under the
[GNU General Public License v3](license.txt).
