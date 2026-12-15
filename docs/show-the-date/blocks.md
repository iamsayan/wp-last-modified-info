# Blocks

> [!TIP]
> **In short:** the plugin adds blocks to the block editor. Drop the
> **Modified Date** block into a post or a block theme template to show when
> that post was last updated, or the **Site Modified Date** block to show when
> anything on your site last changed. No settings screen is needed; each block
> has its own options in the sidebar.

A [block](../getting-started/glossary.md#block) is a piece of content you add
in the WordPress block editor, such as a paragraph or an image. WP Last
Modified Info adds four blocks:

| Block name in the inserter | What it shows |
|---|---|
| **Modified Date** | The [modified date](../getting-started/glossary.md#modified-date) of the current post. |
| **Modified Date Template** | The same text as the [template tags](template-tags.md), built from the **Template Tag** tab settings. |
| **Site Modified Date** | The last time any content on your site was saved. |
| **Recently Updated Posts** | A list of your most recently updated posts. See [Recently updated posts](recently-updated-posts.md). |

This page covers the first three. The **Recently Updated Posts** block has
its own page.

## What you need first

- WordPress 5.8 or later. On older versions the blocks are not registered.
- Nothing else. The blocks work even when **Show Info on Frontend** on the
  **Posts** tab is off.

## Add a block

1. Open a post, a page, or a template in the Site Editor
   (**Appearance → Editor** in block themes).
2. Click the **+** (block inserter) button.
3. Search for "modified" or "updated", or open the category:
   - **Modified Date** and **Modified Date Template** are in the **Theme**
     category.
   - **Site Modified Date** is in the **Widgets** category.
4. Click the block to add it.
5. Select the block and open the **Settings** sidebar (the gear icon at the
   top right) to change its options.
6. Save or update the post or template.

The editor shows a live preview of the block, rendered by your site. Inside a
**Query Loop**, the **Modified Date** block previews the date of each post in
the loop. In a Site Editor template, where there is no post yet, it shows a
short note instead; the real date appears on the site.

> [!NOTE]
> **Modified Date** and **Modified Date Template** are not offered on the
> **Appearance → Widgets** screen, because a widget area has no post of its
> own. **Site Modified Date** and **Recently Updated Posts** are available
> there.

## Modified Date block

Shows the modified date of a post, for example "March 3, 2026".

### Which post it uses

The block reads the post it is placed in:

- In a post or page, it shows that post's modified date.
- In a block theme's single post template, it shows the date of the post
  being viewed.
- Inside a **Query Loop** block (for example on a blog index or archive
  template), each post in the loop shows its own date.

If the block is placed where there is no post at all, it prints nothing.

### Options

The options sit in four panels in the sidebar. **Options** and **Content**
start closed; click a panel title to open it.

**Options panel**

| Option | What it does | Default |
|---|---|---|
| **Format** | The date format, for example `F j, Y` or `j M Y @ H:i`. The help text says "Date Time format. Leave blank for default." | Blank: uses the **Date Format** from **Settings → General** (date only, no time). |
| **Display** | **Block** puts the date on its own line. **Inline** lets it sit next to other text. | **Block** |
| **Text Align** | **Left**, **Center** or **Right**. | **Left** |

**Content panel**

| Option | What it does | Default |
|---|---|---|
| **Text Before** | Text to show before the date ("Text to show before the timestamp"), for example `Updated: `. | Empty |
| **Text After** | Text to show after the date ("Text to show after the timestamp"). | Empty |

Add a space at the end of **Text Before** (or the start of **Text After**) if
you want a gap between the words and the date.

If the **Format** contains characters that are not allowed in a date format,
the block uses your site's date format instead.

**Typography panel**

| Option | What it does | Default |
|---|---|---|
| **Font Size** | Preset sizes **Tiny** (10 px), **Small** (14 px), **Normal** (16 px) and **Big** (20 px), or any size with the slider. | 16 px |
| **Line Height** | The space between lines. | Not set |

**Colors panel**

| Option | What it does | Default |
|---|---|---|
| **Background** | Background color behind the date. | None |
| **Text** | Color of the date text. | Your theme's text color |

> [!NOTE]
> The block always sets its own font size and text alignment (16 px and left
> unless you change them). If the date looks different from the text around
> it, adjust **Font Size** and **Text Align** to match your theme.

### Date format examples

The **Format** box uses the same letters as WordPress date settings. See
[Customize date and time format](https://wordpress.org/documentation/article/customize-date-and-time-format/)
on WordPress.org for the full list.

| Format | Example output |
|---|---|
| `F j, Y` | March 3, 2026 |
| `j M Y` | 3 Mar 2026 |
| `Y-m-d` | 2026-03-03 |
| `F j, Y \a\t g:i a` | March 3, 2026 at 10:15 am |

The block always shows a calendar date. To show "3 days ago" style text,
use the [shortcode](shortcodes.md) or the [automatic display](automatic-display.md)
with **Human Readable Format**.

## Modified Date Template block

Shows the same output as the PHP function `the_last_modified_info()` and the
`[lmt-template-tags]` shortcode, for the current post. It is the easiest way to
use the template tag without editing theme files.

The block has no options of its own. Everything comes from the **Template
Tag** tab:

1. Go to **Settings → WP Last Modified Info** and open the **Template Tag**
   tab.
2. Set **Last Modified Info Format for Posts**, **Last Modified Info Date Time
   Format**, the author options and the **HTML Template for Template Tags**.
3. Click **Save Settings**.

The block then shows your template, for example "Last Updated on March 3,
2026 by Jane Doe". See [Template tags](template-tags.md) for every option and
[HTML template](html-template.md) for the placeholders.

If you have never saved the plugin settings, the block uses the default
template and options shown on the **Template Tag** tab.

The **Hide on Frontend** option of a post does not hide this block. It only
stops the automatic display. See [Hide on frontend](../editor/hide-on-frontend.md).

## Site Modified Date block

Shows the last time anything on your site was saved, for example
"March 3, 2026 @ 10:15 am". Visitors can use it to see that the site is kept
up to date. A common place is the site footer.

### What date it shows

The plugin records the time whenever a published post, page or other content
item that visitors can view is saved, unless its modified date is locked.
Saving drafts, pending and private posts does not count. WooCommerce orders and refunds,
menus, Customizer changes and WordPress's own cache of embeds do not count. The
block shows that recorded time.

- It is the time of the save, not the modified date of any one post. Saving
  a post whose modified date is [locked](../editor/lock-modified-date.md)
  still updates the site date.
- Until something is saved after you install the plugin, the block prints
  nothing.

### Options

The **Site Modified Date** block has the same panels and options as the
**Modified Date** block: **Format**, **Display**, **Text Align**, **Text
Before**, **Text After**, **Font Size**, **Line Height**, **Background** and
**Text** color. See [the options above](#options).

The one difference is the default format. When **Format** is blank, the block
uses your site's date format and time format from **Settings → General**,
joined with `@`, for example "March 3, 2026 @ 10:15 am".

If the **Format** contains characters that are not allowed in a date format,
the block uses that default instead.

The `[lmt-site-modified-info]` [shortcode](shortcodes.md) shows the same date.

## Use the blocks in a block theme

Block themes (such as Twenty Twenty-Four) build every page from blocks, so
the blocks are the main way to place the date there.

**Show "Updated" on every single post**

1. Go to **Appearance → Editor → Templates** and open **Single Posts**.
2. Find the place where the post date is shown (often a **Date** block next
   to the title).
3. Add the **Modified Date** block next to it.
4. In **Text Before**, type `Updated: `. Set **Display** to **Inline** if it
   should sit on the same line as other text.
5. Click **Save**.

**Show the date for each post in a list**

1. Open a template with a **Query Loop** block, such as **Blog Home** or
   **Archives**.
2. Inside the **Post Template** of the Query Loop, add the **Modified Date**
   block.
3. Save. Each post in the list now shows its own modified date.

**Show the site date in the footer**

1. Open the **Footer** template part.
2. Add the **Site Modified Date** block.
3. In **Text Before**, type `Site last updated: `.
4. Save.

## Style the blocks

Besides the sidebar options, you can style the blocks with CSS. The
**Modified Date** block has the class `wplmi-post-modified` and the **Site
Modified Date** block has `wplmi-site-modified`. Both also accept an
**Additional CSS class(es)** in the block's **Advanced** panel. See
[Styling](styling.md) for the full list of classes and examples.

## Common questions

<details>
<summary>The Modified Date block shows nothing. Why?</summary>

The block prints nothing when it has no post to read, for example in a
template part that is not tied to a post. Place it in a post, in a single
post template, or inside a **Query Loop**.

</details>

<details>
<summary>The Modified Date Template block is empty. Why?</summary>

The block prints nothing when it has no post to read, for example in a
template part that is not tied to a post. Place it in a post, in a single
post template, or inside a **Query Loop**.

The block uses the **HTML Template for Template Tags** from the **Template
Tag** tab. If you never saved that template, or saved it empty, the block
uses the default template.

</details>

<details>
<summary>Can the block show the time as well as the date?</summary>

Yes. Type a format with time letters in **Format**, for example
`F j, Y \a\t g:i a`. The `\a\t` prints the word "at".

</details>

<details>
<summary>Do the blocks respect "Hide on Frontend" or the post types on the Posts tab?</summary>

No. Those settings only control the automatic display. A block shows the date
wherever you place it.

</details>

<details>
<summary>Does the Site Modified Date change when I only edit a widget or the settings?</summary>

No. It changes when a post, page or other content item is saved.

</details>

## Technical details

- Block names: `wplmi/post-modified-date` (**Modified Date**),
  `wplmi/post-template-tag` (**Modified Date Template**),
  `wplmi/site-modified-date` (**Site Modified Date**) and
  `wplmi/recently-updated-posts` (**Recently Updated Posts**).
- All blocks are rendered on the server, so the output is always current.
- The date blocks print a `<div>` (**Display: Block**) or a `<span>`
  (**Display: Inline**). **Text Before** and **Text After** are wrapped in
  `<span class="wplmi-site-modified-prefix">` and
  `<span class="wplmi-site-modified-suffix">` in both blocks.
- The site date is stored in the `wplmi_site_global_update_info` option.
- Developers can change the attributes before rendering with the
  `wplmi/post_modified_block_attributes` and
  `wplmi/site_modified_block_attributes` filters. See
  [Hooks](../developers/hooks.md) and [PHP functions](../developers/php-functions.md).

---

**Related:** [Recently updated posts](recently-updated-posts.md) ·
[Template tags](template-tags.md) · [Shortcodes](shortcodes.md) ·
[Styling](styling.md)
