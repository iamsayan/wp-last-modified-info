# The Posts tab

> [!TIP]
> **In short:** the **Posts** tab controls the "Last Updated on …" line the
> plugin adds to your posts by itself. Turn it on, choose where it goes, how
> the date looks and which post types get it.

This page lists every field on the tab, in the order you see them. For a
step-by-step guide, read [Show the date automatically](../show-the-date/automatic-display.md).

## Open the tab

1. Go to **Settings → WP Last Modified Info**.
2. Open the **Posts** tab. The box is titled **Post Settings**.
3. Change the fields you need, then click **Save Settings**.

Only **Show Info on Frontend** is visible at first. The other fields appear
when you turn it on.

## All fields at a glance

| Field | Choices | Default |
|---|---|---|
| **Show Info on Frontend** | On / off | Off |
| **Modified Info Display Method** | **Before Content**, **After Content**, **Replace Published Date**, **Manual (use shortcode)** | **Before Content** |
| **Modified Info Format for Posts** | **Traditional Format**, **Human Readable Format** | **Traditional Format** |
| **Modified Info Date Time Format** | Any date format | Your site's date format |
| **Published & Modified Time Gap** | **No Gap** to **30 days (720 hours)** | **No Gap** |
| **Show Last Modified Author as** | **Last Modified Author**, **Custom Author** | **Last Modified Author** |
| **Set Custom Post Author** | Any user | None chosen |
| **Disable Output on Archive(s)** | Eight page types | Five page types (see below) |
| **Enter the Post Date CSS Selector(s)** | Text | `ul li.meta-date` |
| **HTML Template to Display** | HTML | "Last Updated on … by …" |
| **Enable for Post Type(s)** | Your public post types | **Posts** |

## Field details

### Show Info on Frontend

The main switch. When it is on, the plugin can show the modified info to
visitors. The screen says: "Enable this Global Switch if you want to show
last modified info on your posts."

When it is off:

- Nothing is added to your posts automatically.
- The `[lmt-post-modified-info]` and `[lmt-page-modified-info]`
  [shortcodes](../show-the-date/shortcodes.md) print nothing.
- The **Modified Info** box with **Hide Modified Info on Frontend** is not
  shown in the classic editor.

It does not affect the [template tag](../show-the-date/template-tags.md),
the [blocks](../show-the-date/blocks.md) or the site-wide
`[lmt-site-modified-info]` shortcode.

**Default:** off.

### Modified Info Display Method

Where the info goes on a single post.

| Choice | What happens |
|---|---|
| **Before Content** | The info is added above the post text. |
| **After Content** | The info is added below the post text. |
| **Replace Published Date** | The plugin looks for your theme's published date with the CSS selector you enter below, and puts the info in its place. See [Show the date automatically](../show-the-date/automatic-display.md). |
| **Manual (use shortcode)** | Nothing is added by itself. You place the [shortcode](../show-the-date/shortcodes.md) where you want it. |

**Default:** **Before Content**.

With the first three methods, you can still hide the info on one post. See
[Hide on frontend](../editor/hide-on-frontend.md).

### Modified Info Format for Posts

How the date is written.

- **Traditional Format** prints a date, such as "March 4, 2026". You choose
  its look in the next field.
- **Human Readable Format** prints the time since the last change, such as
  "3 days".

> [!NOTE]
> The human readable format does not add the word "ago". Write it into your
> template yourself, for example `Updated %post_modified% ago`.

**Default:** **Traditional Format**.

### Modified Info Date Time Format

The date format used by the automatic info and by the
`[lmt-post-modified-info]` shortcode. It uses the
[WordPress date format letters](https://wordpress.org/documentation/article/customize-date-and-time-format/).
For example, `F j, Y` gives "March 4, 2026" and `F j, Y \a\t g:i a` gives
"March 4, 2026 at 9:30 am".

This field only shows when **Traditional Format** is selected. The
**Template Tag** tab has its own format.

If the format contains characters that are not allowed, the plugin uses
your site's date format instead.

**Default:** your site's date format from **Settings → General**.

### Published & Modified Time Gap

Show the info only when the post was changed some time after it was
published. The info appears when the modified date is at least the chosen
gap later than the published date.

Choices: **No Gap**, **1 day (24 hours)**, **2 days (48 hours)**,
**3 days (72 hours)**, **5 days (120 hours)**, **7 days (168 hours)**,
**15 days (360 hours)**, **30 days (720 hours)**.

**Example:** with **1 day (24 hours)**, a typo fixed an hour after
publishing does not make the post look "updated". A change made a week
later does.

With **No Gap**, every post shows the info, even one that was never edited.

The `[lmt-post-modified-info]` shortcode uses this gap too, unless you set
its `gap` attribute.

**Default:** **No Gap**.

### Show Last Modified Author as

Which name the `%author_name%` placeholder prints.

- **Last Modified Author** shows the user who last saved the post. If none
  is recorded, it shows the post's author.
- **Custom Author** shows the same user on every post. You choose that user
  in the next field.

**Default:** **Last Modified Author**.

### Set Custom Post Author

The user whose name appears on all posts. Only shows when
**Show Last Modified Author as** is **Custom Author**. The list contains all
users of your site.

**Default:** none chosen. Until you save one, the last modified author is
shown.

### Disable Output on Archive(s)

Pages that list several posts, where you do **not** want the info. Only
shows with **Before Content** or **After Content**.

| Choice | Hides the info on |
|---|---|
| **Home Page** | Your blog's latest posts page. |
| **Front Page** | Your site's front page. |
| **Author Archive** | Author pages. |
| **Post Category Archive** | Category pages. |
| **Post Tag Archive** | Tag pages. |
| **Search Page** | Search results. |
| **All Post Archives** | Every [archive](../getting-started/glossary.md#archive) page. |
| **All Post Type Archives** | Archive pages of custom taxonomies (for example product categories). |

**Default:** before you first save the settings, **Home Page**,
**Author Archive**, **Post Category Archive**, **Post Tag Archive** and
**Search Page** are selected. After that, the plugin uses exactly what you
selected. An empty list means the info can appear on all of these pages.

> [!NOTE]
> Despite its name, **All Post Type Archives** checks custom taxonomy pages,
> not post type archives. Use **All Post Archives** to cover post type
> archives too.

### Enter the Post Date CSS Selector(s)

The [CSS selector](../getting-started/glossary.md#css-selector) of the
published date in your theme, for example `ul li.meta-date` or
`.entry-meta .posted-on`. Only shows with **Replace Published Date**.

On single posts, the plugin replaces the first element that matches with
the modified info. Separate several selectors with commas.

The screen warns that this "may not work for all themes". Check a post after
you save. If you use a caching plugin, clear its cache after changing this
field.

**Default:** `ul li.meta-date`.

### HTML Template to Display

The text and HTML of the info. Use
[placeholders](../getting-started/glossary.md#placeholder) such as
`%post_modified%`; the plugin replaces them with the post's data. The
screen lists `%author_name%`, `%author_url%`, `%author_email%`,
`%author_archive%`, `%post_published%`, `%post_link%` and
`%post_modified%`. Click one to insert it.

The default template is:

```html
<p class="post-modified-info">Last Updated on %post_modified% by <a href="%author_url%" target="_blank" class="last-modified-author">%author_name%</a></p>
```

If this box is empty, no info is shown. Every placeholder, with examples,
is explained in [The HTML template](../show-the-date/html-template.md).

### Enable for Post Type(s)

The [post types](../getting-started/glossary.md#post-type) that get the
info, such as **Posts**, **Pages** or **Products**. The list shows your
public post types, except media and Elementor templates. Hidden when the
display method is **Manual (use shortcode)**.

The same list decides where the editor shows the **Hide on Frontend**
option.

**Default:** **Posts**. Once you save, the plugin uses exactly what you
selected. If you remove every type, no post gets the info.

## Common questions

<details>
<summary>I turned it on, but I see nothing on my post. Why?</summary>

Check that the post's type is in **Enable for Post Type(s)**, that the
post is not set to **Hide on Frontend**, and that the
**Published & Modified Time Gap** has passed. Also clear your cache. See
[Troubleshooting](../help/troubleshooting.md).

</details>

<details>
<summary>How do I show only the date, without "by …"?</summary>

Change the template, for example to
`<p class="post-modified-info">Last Updated on %post_modified%</p>`.

</details>

---

**Related:** [Show the date automatically](../show-the-date/automatic-display.md) ·
[The HTML template](../show-the-date/html-template.md) ·
[Hide on frontend](../editor/hide-on-frontend.md) ·
[Settings overview](overview.md)
