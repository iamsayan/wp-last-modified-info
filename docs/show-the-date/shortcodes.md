# Shortcodes

> [!TIP]
> **In short:** a shortcode is a short code in square brackets, such as
> `[lmt-post-modified-info]`, that you type into a post, page or widget. It
> shows the modified date exactly where you put it. Use shortcodes when you
> want the date in one particular spot instead of above or below every post.

A [shortcode](../getting-started/glossary.md#shortcode) is replaced by the
plugin's output when the page is shown. The plugin has four:

| Shortcode | What it shows |
|---|---|
| `[lmt-post-modified-info]` | The modified info of a post, built from the **Posts** tab settings. |
| `[lmt-page-modified-info]` | Exactly the same as `[lmt-post-modified-info]`. It exists so the name reads well on pages. |
| `[lmt-template-tags]` | The modified info built from the **Template Tag** tab settings. |
| `[lmt-site-modified-info]` | The last time any content on your site was saved. |

There is also `[lmt-recently-updated-posts]`, which lists recently updated
posts. It has its own page:
[Recently updated posts](recently-updated-posts.md).

## Add a shortcode to a post

**Block editor**

1. Open the post or page.
2. Click the **+** button where you want the date and add a **Shortcode**
   block.
3. Type `[lmt-post-modified-info]` into the block.
4. Save or update the post, then view it.

**Classic editor**

1. Open the post or page.
2. Type `[lmt-post-modified-info]` where you want the date.
3. Update the post, then view it.

You can also use the shortcodes in a text or shortcode widget, and in page
builders that accept shortcodes.

> [!TIP]
> If you place the shortcode by hand on every post, set
> **Modified Info Display Method** on the **Posts** tab to
> **Manual (use shortcode)**. Otherwise the info is also added automatically
> and appears twice.

## `[lmt-post-modified-info]` and `[lmt-page-modified-info]`

These two shortcodes are the same. They show the info from the
**HTML Template to Display** on the **Posts** tab, filled in for the current
post.

> [!IMPORTANT]
> These shortcodes show nothing unless **Show Info on Frontend** is checked
> on the **Posts** tab. Turn it on, and choose
> **Manual (use shortcode)** if you only want the shortcode output.

They show the info even when:

- **Hide on Frontend** is checked on the post (that option only stops the
  automatic display);
- the post's type is not selected in **Enable for Post Type(s)**;
- the page is listed in **Disable Output on Archive(s)**.

### Attributes

Attributes change the output of one shortcode. Write them inside the
brackets, like `[lmt-post-modified-info date_format="j M Y"]`. Each attribute
you leave out uses the setting shown in the "Default" column.

| Attribute | What it does | Default |
|---|---|---|
| `id` | The ID of the post to show the info for. | The current post. |
| `template` | The template to use instead of the saved one. | **HTML Template to Display** on the **Posts** tab. |
| `date_format` | The date format, when `date_type` is `default`. | **Modified Info Date Time Format**, or your site's date format. |
| `date_type` | `default` for a date, `human_readable` for the time since the change. | **Modified Info Format for Posts**. |
| `schema` | `inline` wraps the date in search engine markup. Also accepts `enable`, `comp_mode` and `disable`. | **JSON-LD Schema Markup Mode** on the **Schema** tab. |
| `author_id` | The ID of the user to show as the author. | `0`, which means the **Show Last Modified Author as** setting decides. |
| `hide_archive` | Pages where the shortcode shows nothing, as a comma-separated list. | Empty (shown everywhere). |
| `filter_ids` | Post IDs where the shortcode shows nothing, as a comma-separated list. | Empty. |
| `gap` | Minimum time in seconds between publishing and the last change. | **Published & Modified Time Gap**. |

#### `id`

Shows the info of another post. To find a post's ID, open
**Posts → All Posts** and hover over the post title: the link shows
`post=123`.

```text
[lmt-post-modified-info id="123"]
```

For safety, the shortcode shows the other post's info only if the visitor
may read that post. A private post or someone else's draft shows nothing.

#### `template`

A one-off template with any [placeholders](html-template.md#placeholders).

```text
[lmt-post-modified-info template="Updated on %post_modified%"]
```

If your template contains HTML with double quotes, wrap the attribute in
single quotes:

```text
[lmt-post-modified-info template='<strong>Updated:</strong> %post_modified%']
```

If you pass an empty `template` attribute, the shortcode shows nothing.

#### `date_format`

Uses the WordPress date format letters. If the format contains characters the
plugin does not accept, your site's date format is used instead (see
[Modified Info Date Time Format](automatic-display.md#modified-info-date-time-format)).

```text
[lmt-post-modified-info date_format="F j, Y @ g:i a"]
```

#### `date_type`

```text
[lmt-post-modified-info date_type="human_readable" template="Updated %post_modified% ago"]
```

Any value other than `default` gives the human readable form. It does not
include "ago", so add it to the template.

#### `schema`

```text
[lmt-post-modified-info schema="inline"]
```

With `inline`, the date is wrapped in a
`<time itemprop="dateModified" datetime="…">` tag that search engines read.
This is not done on archive pages, the home page, the front page, search
results or 404 pages. The values `enable`, `comp_mode` and `disable` show the
date without that tag. Any other value falls back to the **Schema** tab
setting. See [Schema](../seo/schema.md).

#### `author_id`

Shows a specific user as the author, whoever edited the post. Find a user's
ID under **Users**: hover over the name and look for `user_id=` in the link.

```text
[lmt-post-modified-info author_id="5"]
```

#### `hide_archive`

Hides the output on certain kinds of pages. Use these values, separated by
commas:

| Value | Page |
|---|---|
| `is_home` | The page that lists your latest posts |
| `is_front_page` | The front page of the site |
| `is_archive` | Any archive (category, tag, author, date and others) |
| `is_tax` | Post type archives (for example a custom post type's archive page) and archives of custom taxonomies |
| `is_category` | Category archives |
| `is_tag` | Tag archives |
| `is_author` | Author archives |
| `is_search` | Search results |
| `is_404` | The "page not found" page |

Other values are ignored.

```text
[lmt-post-modified-info hide_archive="is_home,is_search"]
```

#### `filter_ids`

Hides the output when a visitor views one of the listed posts or pages. This
is useful when the shortcode sits in a widget that appears on every page.

```text
[lmt-post-modified-info filter_ids="12,45,78"]
```

It applies only on single posts and pages, not on archives.

#### `gap`

The minimum time, in seconds, between the published date and the modified
date. One day is `86400`, one week is `604800`. `0` shows the info always.

```text
[lmt-post-modified-info gap="604800"]
```

### What the output looks like

The shortcode removes the outer `<p>` tag from the template, so the result
can sit inside a sentence. With the default template you get:

```html
Last Updated on March 3, 2026 by <a href="https://example.com" target="_blank" class="last-modified-author">Jane Doe</a>
```

The `post-modified-info` class of the `<p>` is removed with it. If you want
a class to [style](styling.md), put a `<span>` in your template:

```text
[lmt-post-modified-info template='<span class="my-updated">Updated %post_modified%</span>']
```

### Limits on what authors can show

Any user who can write a post can type a shortcode. So the plugin limits
what the shortcode can reveal:

- `id` shows only posts the visitor is allowed to read.
- `%author_email%` is removed from a `template` attribute, or from the saved
  template when `author_id` is used, unless the author of the post that
  contains the shortcode can see the list of users (by default,
  administrators). This stops a contributor from printing other users'
  e-mail addresses.

## `[lmt-template-tags]`

Shows the info built from the **Template Tag** tab: its
**HTML Template for Template Tags**, date format and author setting. See
[Template tags](template-tags.md).

| Attribute | What it does | Default |
|---|---|---|
| `escape` | `true` removes all HTML and shows plain text. | `false` |
| `only_date` | `true` shows only the date, without the template. | `false` |

```text
[lmt-template-tags]
[lmt-template-tags only_date="true"]
[lmt-template-tags escape="true"]
```

Use `true` or `false` as values; `escape="false"` counts as off.

> [!NOTE]
> `[lmt-template-tags]` does not depend on **Show Info on Frontend**,
> **Hide on Frontend**, **Enable for Post Type(s)** or the time gap. It shows
> the info on any post. Until you save the settings, it uses the default
> template and options shown on the **Template Tag** tab.

## `[lmt-site-modified-info]`

Shows when your site was last updated: the last time a post, page, product or
other published content item was saved (posts with a locked modified date
do not count). Saving drafts, pending or private posts does not count. WooCommerce orders,
refunds and subscriptions do not count.

| Attribute | What it does | Default |
|---|---|---|
| `format` | The date format. | Your site's date format, then ` @ `, then your site's time format, for example "March 3, 2026 @ 4:05 pm". |

```text
Site last updated: [lmt-site-modified-info]
[lmt-site-modified-info format="F j, Y"]
```

If the format contains characters the plugin does not accept, the default
format is used.

Good to know:

- The output is plain text, so you can put it inside a sentence.
- It shows nothing until some content has been saved after you installed the
  plugin.
- It does not depend on **Show Info on Frontend**.
- **Reset All Settings** on the **Tools** tab keeps the stored date.

A common use is in a footer widget: "Site last updated:
`[lmt-site-modified-info format="F j, Y"]`".

## Use a shortcode in a theme file

To put a shortcode in a PHP theme file, use the WordPress function
`do_shortcode()`. Edit a [child theme](template-tags.md#use-a-child-theme),
not the theme itself.

```php
<?php echo do_shortcode( '[lmt-post-modified-info]' ); ?>
```

```php
<?php echo do_shortcode( '[lmt-site-modified-info format="F j, Y"]' ); ?>
```

For the post info in a theme, the [template tags](template-tags.md) are
another option.

## Common questions

<details>
<summary>The shortcode shows nothing.</summary>

For `[lmt-post-modified-info]`, check that **Show Info on Frontend** is on,
that the `template` attribute (if you use one) is not empty, and that the post was updated after the
**Published & Modified Time Gap** (or add `gap="0"`). With `id`, check that
the other post is published. For `[lmt-site-modified-info]`, save any post
once. More on [Troubleshooting](../help/troubleshooting.md).

</details>

<details>
<summary>The date appears twice.</summary>

The automatic display is also on. Set **Modified Info Display Method** to
**Manual (use shortcode)**, or hide the automatic info on that post with
[Hide on frontend](../editor/hide-on-frontend.md).

</details>

<details>
<summary>How do I show the date without the time?</summary>

For posts, use `date_format="F j, Y"` or set the format on the **Posts** tab.
For the site date, use `[lmt-site-modified-info format="F j, Y"]`.

</details>

<details>
<summary>Is there a block instead of a shortcode?</summary>

Yes. The block editor has blocks for the post date, the template tag output
and the site date. See [Blocks](blocks.md).

</details>

## Technical details

- The post shortcodes run the `wplmi/post_datetime_type`,
  `wplmi/post_datetime_format` and `wplmi/post_formatted_date` filters, and
  `wplmi/sc_remove_auto_p`, `wplmi/sc_wrapper` and
  `wplmi/sc_wrapper_element` for the wrapper. Attributes can be changed with
  WordPress's `shortcode_atts_lmt-post-modified-info` filter (used for both
  post shortcodes). See [Hooks](../developers/hooks.md) and
  [PHP functions](../developers/php-functions.md).
- The site date is stored in the `wplmi_site_global_update_info` option.

---

**Related:** [HTML template](html-template.md) ·
[Template tags](template-tags.md) · [Blocks](blocks.md) ·
[Recently updated posts](recently-updated-posts.md)
