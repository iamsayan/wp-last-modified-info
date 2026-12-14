# Template tags

> [!TIP]
> **In short:** template tags are two small PHP functions,
> `the_last_modified_info()` and `get_the_last_modified_info()`, that you add
> to your theme's files to show the modified date in an exact spot, such as
> next to the published date. Their look is set on the **Template Tag** tab.
> If you don't edit theme files, use the [automatic display](automatic-display.md),
> a [shortcode](shortcodes.md) or a [block](blocks.md) instead.

A [template tag](../getting-started/glossary.md#template-tag) is a PHP
function that a WordPress theme calls to print something, like
`the_title()` prints the post title. This plugin adds two of its own.

The same output is also available without editing PHP:

- the `[lmt-template-tags]` [shortcode](shortcodes.md#lmt-template-tags);
- the **Post Template Tag** [block](blocks.md).

All of them use the settings on the **Template Tag** tab.

## The Template Tag tab

Go to **Settings → WP Last Modified Info** and open the **Template Tag** tab.
The screen describes it as: "Use the template tag in your theme template
files or Gutenberg Block on your posts to display last modified info."

The options, in screen order:

### Last Modified Info Format for Posts

How the date is written.

| Choice | Example output |
|---|---|
| **Traditional Format** (default) | March 3, 2026 |
| **Human Readable Format** | 3 days |

The human readable format does not include "ago". Add it to the template, for
example `Updated %post_modified% ago`.

### Last Modified Info Date Time Format

The date format for **Traditional Format**, using the WordPress date format
letters.

- **Shown when:** **Last Modified Info Format for Posts** is
  **Traditional Format**.
- **Default:** the date format in **Settings → General**.
- **Applies to:** "the_last_modified_info(), [lmt-template-tags] and the
  Template Tag block", as the screen says. The info added to the post content
  uses the format on the **Posts** tab.

If the format contains characters the plugin does not accept, your site's
date format is used instead. The rules are the same as for
[Modified Info Date Time Format](automatic-display.md#modified-info-date-time-format).

### Display Last Modified Author Name

Despite its name, this is not an on/off switch. It chooses whose name the
author [placeholders](html-template.md#placeholders) show.

| Choice | Who is shown |
|---|---|
| **Last Modified Author** (default) | The user who last edited the post, or the post author if WordPress has no record of the editor. |
| **Custom Author** | The user chosen in **Custom Post Author for All Posts**, on every post. |

To show no author at all, remove the author placeholders from the template.

### Custom Post Author for All Posts

The user to show on every post.

- **Shown when:** **Display Last Modified Author Name** is **Custom Author**.
- If no user is saved here, the last editor is shown.

### HTML Template for Template Tags

The text and HTML that the template tags print, with
[placeholders](html-template.md#placeholders). The default is the same as on
the **Posts** tab:

```html
<p class="post-modified-info">Last Updated on %post_modified% by <a href="%author_url%" target="_blank" class="last-modified-author">%author_name%</a></p>
```

See [The HTML template](html-template.md) for every placeholder and example.

Click **Save Settings** after you change any of these options.

> [!IMPORTANT]
> Save the settings at least once before you use a template tag. Until you
> do, the template tag template is empty and the functions print nothing.

## What the template tags ignore

The template tags have no on/off switch of their own. They show the info for
the current post whenever your theme calls them. They do not check:

- **Show Info on Frontend** on the **Posts** tab;
- **Enable for Post Type(s)**;
- **Published & Modified Time Gap**;
- **Hide on Frontend** on the post.

So if you want the template tag output only on posts that were really
updated, or only on some post types, add that check in your theme.

## The functions

### `the_last_modified_info()`

Prints the info.

```php
the_last_modified_info( $escape = false, $date = false );
```

### `get_the_last_modified_info()`

Returns the info as text, so you can store it or use it inside other code.

```php
get_the_last_modified_info( $escape = false, $only_date = false );
```

### Parameters

Both functions take the same two parameters, in this order:

| Parameter | What it does | Default |
|---|---|---|
| 1st: `$escape` | `true` removes all HTML from the output, leaving plain text. | `false` |
| 2nd: `$only_date` (`$date` in `the_last_modified_info()`) | `true` returns only the date, without the template. | `false` |

Notes:

- With `$only_date`, you get the date in the **Template Tag** tab's format
  (or the human readable time), as plain text. The author setting, the
  template and the search engine markup are not used.
- With `$escape`, the template is filled in first, then the HTML is removed.
  Use it where HTML is not allowed, for example inside a `title="…"`
  attribute.
- Both functions work on the current post. Call them inside the WordPress
  loop or on a single post or page. Outside a post they return an empty
  string.

### Examples

Print the full info:

```php
<?php if ( function_exists( 'the_last_modified_info' ) ) { the_last_modified_info(); } ?>
```

Print only the date:

```php
<?php if ( function_exists( 'the_last_modified_info' ) ) { the_last_modified_info( false, true ); } ?>
```

Print plain text, without links or tags:

```php
<?php if ( function_exists( 'the_last_modified_info' ) ) { the_last_modified_info( true ); } ?>
```

Use the date inside your own markup:

```php
<?php
if ( function_exists( 'get_the_last_modified_info' ) ) {
	$updated = get_the_last_modified_info( false, true );
	if ( '' !== $updated ) {
		echo '<span class="my-updated">Updated ' . $updated . '</span>';
	}
}
?>
```

The `function_exists()` check keeps your site working if the plugin is ever
deactivated. Without it, your theme would stop with an error.

## Where to put them in a theme

Classic themes build pages from PHP files. Common places for the modified
date:

| File | Shows on |
|---|---|
| `single.php` | Single posts |
| `page.php` | Pages |
| `template-parts/content-single.php` or `template-parts/content.php` | Many themes print the post header here |
| `archive.php`, `index.php` | Lists of posts |

The file names differ between themes. Look for the code that prints the
published date, such as `the_date()`, `the_time()`, `get_the_date()` or a
function named like `themename_posted_on()`. Add the template tag next to it,
or replace it.

Example, replacing the published date in a post header:

```php
<div class="entry-meta">
	<?php if ( function_exists( 'the_last_modified_info' ) ) { the_last_modified_info(); } ?>
</div>
```

> [!NOTE]
> Block themes (themes that you edit in **Appearance → Editor**) don't use
> these PHP files. Add the **Post Template Tag** block to your templates
> instead. See [Blocks](blocks.md).

### Use a child theme

> [!WARNING]
> Don't edit your theme's files directly. A theme update replaces them and
> your changes are lost.

Make the change in a child theme instead:

1. Create a child theme for your theme. Many themes offer one for download;
   the WordPress handbook explains how to make one.
2. Copy the file you want to change (for example `single.php`) from the
   parent theme into the child theme, in the same folder.
3. Add the template tag to the copy.
4. Activate the child theme under **Appearance → Themes**.

Keep a backup of your site before you edit theme files.

## Common questions

<details>
<summary>The template tag prints nothing.</summary>

Check that you saved the plugin settings at least once and that
**HTML Template for Template Tags** is not empty. Also check that the code
runs on a post (inside the loop or on a single post or page). The
**Show Info on Frontend** switch does not matter here.

</details>

<details>
<summary>Why does the template tag use a different date format than my posts?</summary>

The **Template Tag** tab has its own **Last Modified Info Date Time Format**.
Set it to the same format as the **Posts** tab if you want them to match.

</details>

<details>
<summary>The template tag shows the info on posts I hid with "Hide on Frontend".</summary>

That is expected. **Hide on Frontend** only stops the automatic display.
Shortcodes, blocks and template tags still show the info.

</details>

<details>
<summary>Can I use the template tag in a widget or a post?</summary>

Use the `[lmt-template-tags]` [shortcode](shortcodes.md#lmt-template-tags)
or the **Post Template Tag** [block](blocks.md). They give the same output
without PHP.

</details>

## Technical details

- Settings keys in the `lmt_plugin_global_settings` option:
  `lmt_last_modified_format_tt`, `lmt_tt_set_format_box`,
  `lmt_show_author_tt_cb`, `lmt_show_author_list_tt` and
  `lmt_last_modified_info_template_tt`.
- Filters: `wplmi/template_tags_datetime_type`,
  `wplmi/template_tags_datetime_format` and
  `wplmi/template_tags_formatted_date` (not applied when only the date is
  requested). See [Hooks](../developers/hooks.md).
- Both functions are wrapped in `function_exists()` in the plugin, so a theme
  or another plugin can define its own versions first. See
  [PHP functions](../developers/php-functions.md).

---

**Related:** [HTML template](html-template.md) ·
[Template Tag tab](../settings/template-tag-tab.md) ·
[Shortcodes](shortcodes.md) · [Blocks](blocks.md)
