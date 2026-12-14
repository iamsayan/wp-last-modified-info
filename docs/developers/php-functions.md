# PHP functions, shortcodes and blocks

> [!TIP]
> **In short:** this page is the technical reference for showing the
> modified info from PHP: the two template tag functions, every shortcode
> attribute (for `do_shortcode()`), and the attributes of each block.

For a non-technical guide, read [Template tags](../show-the-date/template-tags.md),
[Shortcodes](../show-the-date/shortcodes.md) and
[Blocks](../show-the-date/blocks.md).

## Template tag functions

Both functions are defined in `functions.php` of the plugin and wrapped in
`function_exists()`, so a must-use plugin or a plugin that loads earlier
could replace them. Always check that they exist before you call them, so your theme does
not break when the plugin is inactive.

### `get_the_last_modified_info()`

```php
get_the_last_modified_info( bool $escape = false, bool $only_date = false ): string
```

Returns the modified info of the current post (`get_post()`), built from the
**Template Tag** tab settings.

| Parameter | Default | Effect |
|---|---|---|
| `$escape` | `false` | `true` strips all HTML tags from the result (`wp_strip_all_tags()`). |
| `$only_date` | `false` | `true` returns only the date (or time since the change), HTML-escaped, without the template. |

**Returns** an empty string when:

- there is no current post, or
- **HTML Template for Template Tags** is empty, which is the case until the
  settings are saved once (unless `$only_date` is `true`).

**Uses:** **Last Modified Info Format for Posts**, **Last Modified Info Date
Time Format**, **Display Last Modified Author Name**, **Custom Post Author
for All Posts** and **HTML Template for Template Tags**. With
**Inline Mode (MicroData)** on the Schema tab, the date in the template is
wrapped in `<time itemprop="dateModified">`, except on archive views.

It does **not** check **Show Info on Frontend**, the time gap, the post type
list or the post's **Hide on Frontend** flag.

**Filters:** `wplmi/template_tags_datetime_type`,
`wplmi/template_tags_datetime_format`, `wplmi/template_tags_formatted_date`
(not with `$only_date`), and the template filters `wplmi/post_tags`,
`wplmi/post_published_date_format`, `wplmi/post_categories_separator`. See
[Hooks](hooks.md#template-tags).

```php
<?php
if ( function_exists( 'get_the_last_modified_info' ) ) {
	$info = get_the_last_modified_info();
	if ( '' !== $info ) {
		echo '<div class="entry-updated">' . $info . '</div>'; // Already filtered with wp_kses().
	}
}
```

### `the_last_modified_info()`

```php
the_last_modified_info( bool $escape = false, bool $date = false ): void
```

Prints `get_the_last_modified_info( $escape, $date )`. The second parameter
is named `$date` here, but it is the same "only the date" switch.

```php
<?php if ( function_exists( 'the_last_modified_info' ) ) : ?>
	<span class="updated-date"><?php the_last_modified_info( false, true ); ?></span>
<?php endif; ?>
```

## Shortcodes from PHP

Every shortcode can run from a template with `do_shortcode()`:

```php
<?php echo do_shortcode( '[lmt-post-modified-info date_format="F j, Y"]' ); ?>
```

### `[lmt-post-modified-info]` and `[lmt-page-modified-info]`

The two names do the same thing. Both use the `shortcode_atts` tag
`lmt-post-modified-info`, so the core filter
`shortcode_atts_lmt-post-modified-info` applies to both.

The shortcode prints nothing when **Show Info on Frontend** is off, or when
there is no current post.

| Attribute | Default | Notes |
|---|---|---|
| `id` | The current post | Show another post. A post the visitor cannot read (private, someone else's draft) prints nothing. |
| `template` | **HTML Template to Display** | Your own HTML template. Empty prints nothing. |
| `date_format` | **Modified Info Date Time Format** | Validated; an invalid format falls back to the site's date format. |
| `date_type` | **Modified Info Format for Posts** | `default` for a date; any other value (for example `human_readable`) for the time since the change. |
| `schema` | **JSON-LD Schema Markup Mode** | `enable`, `inline`, `comp_mode` or `disable`. Only `inline` changes the output (adds `<time itemprop="dateModified">`). |
| `author_id` | `0` | A user ID to show as the author. `0` uses the **Posts** tab author setting for the shown post. |
| `hide_archive` | Empty | Comma-separated conditional tags; prints nothing when one is true. Allowed: `is_archive`, `is_tax`, `is_home`, `is_front_page`, `is_search`, `is_404`, `is_author`, `is_category`, `is_tag`. |
| `filter_ids` | Empty | Comma-separated post IDs. On the single view of one of them, prints nothing. |
| `gap` | **Published & Modified Time Gap** | Seconds. Prints nothing unless the post was modified at least this long after publishing. |

Security limits:

- `%author_email%` is removed from the output when the `template` or
  `author_id` attribute is used and the author of the post containing the
  shortcode cannot list users (`list_users`).
- The shortcode ignores the post's **Hide on Frontend** flag and the
  **Enable for Post Type(s)** list.

The output goes through the `sc` wrapper filters: by default an outer
`<p>…</p>` is removed, so the result prints inline. See
[Wrapper filters](hooks.md#wrapper-filters).

### `[lmt-template-tags]`

Runs `get_the_last_modified_info()`.

| Attribute | Default | Notes |
|---|---|---|
| `escape` | `false` | `true` strips HTML tags. |
| `only_date` | `false` | `true` prints only the date. |

Values are read with `wp_validate_boolean()`, so `"false"` counts as false.

### `[lmt-site-modified-info]`

Prints the date and time of the last saved post on the site (any post type
except the excluded order types). It prints nothing until a post has been
saved with the plugin active.

| Attribute | Default | Notes |
|---|---|---|
| `format` | Site date format + ` @ ` + site time format | Validated; an invalid format falls back to the default. |

### `[lmt-recently-updated-posts]`

A list of posts that were changed after they were published, newest change
first. The post being viewed is left out.

| Attribute | Default | Notes |
|---|---|---|
| `number` | `5` | 1 to 50. |
| `post_type` | `post` | A public post type (not media or Elementor templates). Any other value prints nothing. |
| `show_date` | `true` | Read with `wp_validate_boolean()`. |
| `date_type` | `default` | `default` for a date; any other value prints "… ago". |
| `date_format` | Empty | Empty uses the site's date format. Validated. |

Only published posts without a password are listed. See
[Recently updated posts](../show-the-date/recently-updated-posts.md).

## Blocks

The blocks are registered from `blocks/build/<name>/block.json` on `init`,
on WordPress 5.8 and later. Each has a PHP render callback, so its output is
built on the server.

### `wplmi/post-modified-date` ("Modified Date")

Category `theme`. Uses the context `postId`, `postType` and `queryId`, so it
works in single templates and inside a Query Loop. Without a `postId` context
it renders nothing. Not registered on the classic **Widgets** screen.

| Attribute | Type | Default | Output |
|---|---|---|---|
| `format` | string | `""` | PHP date format; empty uses the site's date format. |
| `display` | string | `"block"` | `block` renders a `<div>`; any other value a `<span>`. |
| `textAlign` | string | `"left"` | `text-align` |
| `textBefore` | string | — | `<span class="wplmi-site-modified-prefix">` before the date. |
| `textAfter` | string | — | `<span class="wplmi-site-modified-suffix">` after the date. |
| `varFontSize` | integer | `16` | `font-size` in `px`. |
| `varLineHeight` | string | — | `line-height` |
| `varColorBackground` | string | — | `background-color` |
| `varColorText` | string | — | `color` |
| `varColorBorder` | string | — | Declared, but not used in the front-end output. |

The wrapper has the classes `wp-block wplmi-post-modified` plus any custom
`className`. Styles go through `safecss_filter_attr()`. Filter:
`wplmi/post_modified_block_attributes`.

### `wplmi/site-modified-date` ("Site Modified Date")

Category `widgets`. Same attributes as above, except `format` has no default;
empty uses the site's date format + ` @ ` + time format. The wrapper class is
`wplmi-site-modified`. Renders nothing until a post has been saved. Filter:
`wplmi/site_modified_block_attributes`.

### `wplmi/post-template-tag` ("Modified Date Template")

Category `theme`. No attributes; custom class names are not supported. It
renders `get_the_last_modified_info()`. Not registered on the classic
**Widgets** screen.

### `wplmi/recently-updated-posts` ("Recently Updated Posts")

Category `widgets`. Supports `align` (`wide`, `full`), text, background and
link colors, margin, padding, font size and line height.

| Attribute | Type | Default | Notes |
|---|---|---|---|
| `number` | integer | `5` | 1 to 50. |
| `postType` | string | `"post"` | |
| `showDate` | boolean | `true` | |
| `dateType` | string | `"default"` | `default` or `human_readable`. |
| `dateFormat` | string | `""` | Empty uses the site's date format. |

The list is wrapped in a `<div>` with the class
`wplmi-recently-updated-block` and the block's support classes.

### Render a block from PHP

```php
<?php
echo do_blocks( '<!-- wp:wplmi/site-modified-date {"format":"F j, Y","display":"inline"} /-->' );
```

`wplmi/post-modified-date` needs a `postId` context, which `do_blocks()` does
not provide; use the template tag in PHP templates instead.

---

**Related:** [Template tags](../show-the-date/template-tags.md) ·
[Shortcodes](../show-the-date/shortcodes.md) ·
[Blocks](../show-the-date/blocks.md) · [Hooks](hooks.md)
