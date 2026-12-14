# Recently updated posts

> [!TIP]
> **In short:** show visitors a list of the posts you updated most recently,
> with links and their update dates. Use the **Recently Updated Posts** block,
> the **Recently Updated Posts** widget or the `[lmt-recently-updated-posts]`
> shortcode. All three make the same list.

A "recently updated" list tells returning visitors what has changed since
their last visit. It is often placed in a sidebar or footer.

The list only includes posts that were edited **after** they were published.
A post that was published and never changed is not "updated", so it is left
out.

## Pick a method

| Method | Best for |
|---|---|
| **Recently Updated Posts** block | Block themes, the Site Editor, and any post or page built with the block editor. |
| **Recently Updated Posts** widget | Classic themes with widget areas (**Appearance → Widgets**). |
| `[lmt-recently-updated-posts]` shortcode | Anywhere that accepts a [shortcode](../getting-started/glossary.md#shortcode): the classic editor, a Shortcode block, a text widget, or a page builder. |

All three use the same options and the same rules for which posts appear.

## Add the block

The block needs WordPress 5.8 or later.

1. Open a post, a page, or a template in the Site Editor
   (**Appearance → Editor**).
2. Click the **+** button and search for "Recently Updated Posts". It is in
   the **Widgets** category.
3. Add the block. The editor shows a preview of the list.
4. Select the block and open the **Settings** sidebar (gear icon).
5. Change the options in the **Settings** panel (see below).
6. Save.

If no post qualifies yet, the editor shows the message: "No updated posts
yet. Posts appear here after they are edited following publication." On the
live site the block then prints nothing.

### Block options

| Option | What it does | Default |
|---|---|---|
| **Number of posts** | How many posts to list, from 1 to 50. | 5 |
| **Post type** | Which kind of content to list, for example **Posts** or **Pages**. | **Posts** |
| **Show modified date** | Shows the update date after each title. | On |
| **Date type** | **Date** shows a calendar date. **Time since update (e.g. "3 days ago")** shows how long ago the post changed. Shown only when **Show modified date** is on. | **Date** |
| **Date format** | A PHP date format such as `F j, Y`. The help text says "PHP date format, for example F j, Y. Leave blank for the site date format." Shown only when **Date type** is **Date**. | Blank (site date format) |

The block also has the usual WordPress design tools in the sidebar:

- **Color:** text, background and link color.
- **Typography:** font size and line height.
- **Dimensions:** margin and padding.
- **Align** (in the block toolbar): wide width and full width, if your
  theme supports them.

## Add the widget

1. Go to **Appearance → Widgets**.
2. Add the **Recently Updated Posts** widget to a widget area, such as the
   sidebar. Its description reads "Your most recently updated posts, with
   their last modified date."
3. Fill in the options (see below).
4. Click **Save** or **Update**.

If your site uses the block-based widgets screen, you can also add the
**Recently Updated Posts** block there instead.

### Widget options

| Option | What it does | Default |
|---|---|---|
| **Title:** | The heading above the list. Leave it empty for no heading. | Recently Updated |
| **Number of posts to show:** | 1 to 50. Higher numbers are lowered to 50. | 5 |
| **Post type:** | Which kind of content to list. | Posts |
| **Display the modified date** | Shows the update date after each title. | Checked |
| **Date display:** | **Date** or **Time ago (e.g. "3 days ago")**. | **Date** |
| **Date format (empty for the site default):** | A PHP date format such as `F j, Y`. Used only with **Date**. | Empty (site date format) |

> [!NOTE]
> When no post qualifies, the widget prints nothing at all, not even its
> title. Your sidebar does not show an empty box.

If you type a date format with characters that are not allowed, the widget
saves an empty format and uses the site date format instead.

## Use the shortcode

Type the shortcode where you want the list:

```text
[lmt-recently-updated-posts]
```

With no attributes, it lists the five most recently updated posts with their
dates in the site date format.

### Shortcode attributes

| Attribute | What it does | Values | Default |
|---|---|---|---|
| `number` | How many posts to list. | 1 to 50. Numbers above 50 are treated as 50. | `5` |
| `post_type` | Which kind of content to list. | A post type name, such as `post`, `page` or `product`. | `post` |
| `show_date` | Shows the update date after each title. | `true` or `false` | `true` |
| `date_type` | How the date looks. | `default` (calendar date) or `human_readable` ("3 days ago") | `default` |
| `date_format` | The date format, used with `date_type="default"`. | A PHP date format, such as `F j, Y`. | Site date format |

### Examples

The ten most recently updated pages:

```text
[lmt-recently-updated-posts number="10" post_type="page"]
```

Titles only, no dates:

```text
[lmt-recently-updated-posts show_date="false"]
```

"Updated 3 days ago" style:

```text
[lmt-recently-updated-posts date_type="human_readable"]
```

A short date such as "3 Mar 2026":

```text
[lmt-recently-updated-posts date_format="j M Y"]
```

> [!NOTE]
> If `post_type` names a post type that does not exist or is not public, the
> shortcode prints nothing. If `date_format` contains characters that are
> not allowed, the site date format is used.

## Which posts are listed

A post appears in the list only when all of these are true:

- It is **published**. Drafts, scheduled, pending and private posts are left
  out.
- It has **no password**.
- Its modified date is **later than its published date**. In other words, it
  was changed at least once after publishing.
- It belongs to the chosen **post type**. Only public post types can be
  listed. Media (attachments) and Elementor templates cannot.

The list is sorted by modified date, newest first. Sticky posts get no special
place.

On a single post or page, the post being read is left out of the list, so
visitors are not sent to the page they are already on.

> [!TIP]
> Posts with a [locked modified date](../editor/lock-modified-date.md) keep
> their old date, so small fixes do not push them to the top of the list.
> Lock a post when a change is too small to count as an "update".

## How the date looks

- **Date** uses your chosen format, or the **Date Format** from
  **Settings → General** when the format is empty.
- **Time since update** (block), **Time ago** (widget) and
  `date_type="human_readable"` (shortcode) print text like "3 days ago". The
  word "ago" is added for you here. (This is different from the
  [HTML template](html-template.md), where you write "ago" yourself.)

## Style the list

The list is plain HTML that your theme styles like any other list. You can
add your own CSS in the **Custom CSS Code (if required)** setting on the
**Misc.** tab. The classes are:

| Class | Where |
|---|---|
| `wplmi-recently-updated` | The list (`<ul>`) in all three methods. |
| `wplmi-recently-updated-date` | The date after each title (a `<time>` element). |
| `wplmi-recently-updated-widget` | The widget's outer wrapper. |
| `wplmi-recently-updated-block` | The block's outer wrapper. |

For example, to show each date on its own line in a smaller, grey font:

```css
.wplmi-recently-updated-date {
	display: block;
	font-size: 0.85em;
	color: #666;
}
```

See [Styling](styling.md) for more examples.

## Common questions

<details>
<summary>The list is empty, or a new post is missing. Why?</summary>

The list only shows posts that were edited after they were published. Edit
and update a published post, and it appears. Also check the post type, and
remember that the post you are reading is never listed on its own page.

</details>

<details>
<summary>Can I list products or another custom post type?</summary>

Yes, if the post type is public. Choose it in **Post type** (block or widget),
or use `post_type="product"` (or the post type's name) in the shortcode.

</details>

<details>
<summary>Can I show more than 50 posts?</summary>

No. The list is limited to 50 posts.

</details>

<details>
<summary>Does the list follow the settings on the Posts tab?</summary>

No. The list has its own options. **Show Info on Frontend**, the post types on
the **Posts** tab and **Hide on Frontend** on a post do not affect it.

</details>

<details>
<summary>My theme has no Widgets screen. How do I add the list to the footer?</summary>

Block themes have no **Appearance → Widgets** screen. Go to
**Appearance → Editor**, open the **Footer** template part and add the
**Recently Updated Posts** block.

</details>

## Technical details

- Block name: `wplmi/recently-updated-posts`. Widget ID base:
  `wplmi_recently_updated`. Shortcode: `[lmt-recently-updated-posts]`.
- The `datetime` attribute of each `<time>` element holds the modified date in
  ISO 8601 format (UTC).
- The query sets `wplmi_updated_only`, which the plugin turns into the
  condition "modified date later than published date".
- Developers can change the query with `wplmi/recently_updated_query_args` and
  each list item with `wplmi/recently_updated_item`. See
  [Hooks](../developers/hooks.md).

---

**Related:** [Blocks](blocks.md) · [Shortcodes](shortcodes.md) ·
[Lock the modified date](../editor/lock-modified-date.md) ·
[Styling](styling.md)
