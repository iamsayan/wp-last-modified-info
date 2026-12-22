# The Display tab

> [!TIP]
> **In short:** the **Display** tab controls what visitors see: the "Last
> Updated on …" line the plugin adds to your posts by itself, how its date
> and author look, the published date your theme prints, the order of posts
> on your site and your own CSS.

This page lists every field on the tab, section by section, in the order you
see them. For a step-by-step guide, read
[Show the date automatically](../show-the-date/automatic-display.md).

## Open the tab

1. Go to **Settings → WP Last Modified Info**.
2. Open the **Display** tab.
3. Change the fields you need, then click **Save Changes** in the save bar
   at the bottom of the window.

At the top of the tab, the **Preview** box shows the info as visitors see it
on your most recently updated post, with your saved settings. See
[The preview](overview.md#the-preview).

When **Show Info on Frontend** is off, the **Automatic Display** section
shows only that switch, and the **Date and Author** and **HTML Template**
sections are hidden. They appear when you turn it on.

## All fields at a glance

| Section | Field | Choices | Default |
|---|---|---|---|
| **Automatic Display** | **Show Info on Frontend** | On / off | Off |
| | **Display Method** | **Before Content**, **After Content**, **Replace Published Date**, **Manual (use shortcode)** | **Before Content** |
| | **Post Types** | Your public post types | **Posts** |
| | **Hide on Archives** | Eight page types | Five page types (see below) |
| | **Post Date CSS Selectors** | Text | `ul li.meta-date` |
| **Date and Author** | **Date Style** | **Traditional Format**, **Human Readable Format** | **Traditional Format** |
| | **Date Time Format** | Any date format | Your site's date format |
| | **Published & Modified Time Gap** | **No Gap** to **30 days (720 hours)** | **No Gap** |
| | **Author to Show** | **Last Modified Author**, **Custom Author** | **Last Modified Author** |
| | **Custom Author** | Users who can write posts | None chosen |
| **HTML Template** | **HTML Template** | HTML | "Last Updated on … by …" |
| **Theme and Page Builders** | **Theme's Published Date** | **Disable**, **Convert to Modified Date**, **Hide from Search Engines** | **Disable** |
| | **Frontend Post Order** | **Default Order**, **Modified Post First**, **Modified Post Last** | **Default Order** |
| | **Custom Field Date Time Format** | Any date format | Your site's date and time format |
| **Custom CSS** | **Custom CSS** | CSS | Empty |

## Automatic Display

Add the last modified info to your posts without editing your theme.

### Show Info on Frontend

The main switch for the info on your posts and for the
`[lmt-post-modified-info]` [shortcode](../show-the-date/shortcodes.md).

When it is off:

- Nothing is added to your posts automatically.
- The `[lmt-post-modified-info]` and `[lmt-page-modified-info]` shortcodes
  print nothing.
- The **Modified Info** box with **Hide Modified Info on Frontend** is not
  shown in the classic editor.

It does not affect the [template tag](../show-the-date/template-tags.md),
the [blocks](../show-the-date/blocks.md) or the site-wide
`[lmt-site-modified-info]` shortcode.

**Default:** off.

### Display Method

Where the info goes on a single post.

| Choice | What happens |
|---|---|
| **Before Content** | The info is added above the post text. |
| **After Content** | The info is added below the post text. |
| **Replace Published Date** | The plugin looks for your theme's published date with the CSS selector in **Post Date CSS Selectors**, and puts the info in its place. See [Show the date automatically](../show-the-date/automatic-display.md). |
| **Manual (use shortcode)** | Nothing is added by itself. You place the `[lmt-post-modified-info]` [shortcode](../show-the-date/shortcodes.md) where you want it. |

**Default:** **Before Content**.

You can still turn the info off on one post with **Hide on Frontend** in the
editor. See [Hide on frontend](../editor/hide-on-frontend.md).

### Post Types

The [post types](../getting-started/glossary.md#post-type) that get the
info, such as **Posts**, **Pages** or **Products**. The list shows your
public post types, except media and Elementor templates. Hidden when
**Display Method** is **Manual (use shortcode)**.

The same list decides where the editor shows the **Hide on Frontend**
option, and which posts the **Preview** box can use.

**Default:** **Posts**. Once you save, the plugin uses exactly what you
selected. If you remove every type, no post gets the info.

### Hide on Archives

Pages that list several posts, where the info is **not** added. Only shows
with **Before Content** or **After Content**.

| Choice | Hides the info on |
|---|---|
| **Home Page** | Your blog's latest posts page. |
| **Front Page** | Your site's front page. |
| **Author Archive** | Author pages. |
| **Post Category Archive** | Category pages. |
| **Post Tag Archive** | Tag pages. |
| **Search Page** | Search results. |
| **All Post Archives** | Every [archive](../getting-started/glossary.md#archive) page. |
| **All Post Type Archives** | Archive pages of post types (for example the main page of a custom post type, such as a shop or portfolio) and of custom taxonomies (for example product categories). |

**Default:** before you first save the settings, **Home Page**,
**Author Archive**, **Post Category Archive**, **Post Tag Archive** and
**Search Page** are selected. After that, the plugin uses exactly what you
selected. An empty list means the info can appear on all of these pages.

### Post Date CSS Selectors

The [CSS selector](../getting-started/glossary.md#css-selector) of the
published date your theme prints, for example `ul li.meta-date` or
`.entry-meta .posted-on`. Only shows with **Replace Published Date**.

On single posts, the plugin replaces the first element that matches with
the info. Separate several selectors with commas.

The screen warns that this does not work with every theme. Check your posts
after you save. If you use a caching plugin, clear its cache.

**Default:** `ul li.meta-date`.

## Date and Author

How the date and the author name appear in the info and in the
`[lmt-post-modified-info]` shortcode. The **Template Tags** tab has its own
settings for the template tags.

### Date Style

How the date is written.

- **Traditional Format** shows a date, such as "December 14, 2026". You
  choose its look in **Date Time Format**.
- **Human Readable Format** shows the time since the change, such as
  "3 days".

> [!NOTE]
> The human readable format does not add the word "ago". Write it into your
> template yourself, for example `Updated %post_modified% ago`.

**Default:** **Traditional Format**.

### Date Time Format

The date format of the info and of the `[lmt-post-modified-info]`
shortcode. It uses the
[WordPress date format letters](https://wordpress.org/documentation/article/customize-date-and-time-format/).
For example, `F j, Y` gives "March 4, 2026" and `F j, Y \a\t g:i a` gives
"March 4, 2026 at 9:30 am".

This field only shows when **Date Style** is **Traditional Format**. The
**Template Tags** tab has its own format.

If the format contains characters that are not allowed, the plugin uses
your site's date format instead.

**Default:** your site's date format from **Settings → General**.

### Published & Modified Time Gap

Show the info only when the post was modified at least this long after it
was published.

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

### Author to Show

Which name the `%author_name%` placeholder prints: the user who last edited
each post, or the same author on every post.

- **Last Modified Author** shows the user who last saved the post. If none
  is recorded, it shows the post's author.
- **Custom Author** shows the same user on every post. You choose that user
  in the next field.

**Default:** **Last Modified Author**.

### Custom Author

The author shown on every post. Only shows when **Author to Show** is
**Custom Author**. The list contains the users who can write posts (authors, editors, administrators and similar roles), plus the user already chosen.

**Default:** none chosen. Until you save one, the last modified author is
shown.

## HTML Template

The markup added to your posts.

### HTML Template

The text and HTML of the info. Use
[placeholders](../getting-started/glossary.md#placeholder) such as
`%post_modified%`; the plugin replaces them with the post's data. The
screen lists `%author_name%`, `%author_url%`, `%author_email%`,
`%author_archive%`, `%post_published%`, `%post_link%` and
`%post_modified%`. Click one to insert it at the cursor.

The default template is:

```html
<p class="post-modified-info">Last Updated on %post_modified% by <a href="%author_url%" target="_blank" class="last-modified-author">%author_name%</a></p>
```

If you save this box empty, the default template is used again. Every
placeholder, with examples, is explained in
[The HTML template](../show-the-date/html-template.md).

## Theme and Page Builders

Change the dates your theme prints, the order of posts on your site and the
date page builders show. These fields always show, whether
**Show Info on Frontend** is on or off.

### Theme's Published Date

Changes the published dates your theme prints.

| Choice | What happens on your site |
|---|---|
| **Disable** | Nothing changes. |
| **Convert to Modified Date** | Where your theme prints the published date or time, visitors see the modified date or time instead. |
| **Hide from Search Engines** | The dates your theme prints with the standard WordPress date functions are removed from the page, both published and modified. If a schema mode is active on the [Schema tab](schema-tab.md), the `datePublished` markup in the page is removed too. |

The dashboard is not affected.

The screen gives this advice: if an empty icon or label is left where the
date was, hide it with **Custom CSS**. Turn off schema markup while you use
this option.

**Default:** **Disable**. See
[Replace the published date](../show-the-date/replace-published-date.md).

### Frontend Post Order

The order of posts on your blog page and on category and tag archives.

| Choice | Order |
|---|---|
| **Default Order** | WordPress's normal order. |
| **Modified Post First** | By modified date, most recently changed first. |
| **Modified Post Last** | By modified date, least recently changed first. |

**Example:** with **Modified Post First**, a post you rewrote today moves to
the top of your blog page, even if you first published it a year ago.

**Default:** **Default Order**. See [Post sorting](../seo/post-sorting.md).

### Custom Field Date Time Format

The format of the `wp_last_modified_info`
[custom field](../getting-started/glossary.md#custom-field). Page builders
and themes can show this field, for example with Divi Dynamic Content or
Elementor.

Use the [WordPress date format letters](https://wordpress.org/documentation/article/customize-date-and-time-format/).
Use your site's date format alone (for example `F j, Y`) to show the date
without the time. The format applies to all posts at once, including older
ones. If it contains characters that are not allowed, the default is used.

**Default:** your site's date format, `@`, then your site's time format, for
example "March 4, 2026 @ 9:30 am". See
[Page builders and the custom field](../more-features/page-builders-and-custom-field.md).

## Custom CSS

Style the info the plugin adds to your site. This section always shows.

### Custom CSS

CSS rules for the info. Do not add a `<style>` tag; the plugin adds it. Any
HTML tags you type are removed when you save.

**Example:** make the info smaller and grey.

```css
.post-modified-info {
	font-size: 14px;
	color: #666;
}
```

**Default:** empty. See [Styling](../show-the-date/styling.md).

## Common questions

<details>
<summary>I turned it on, but I see nothing on my post. Why?</summary>

Check that the post's type is in **Post Types**, that the post is not set to
**Hide on Frontend**, and that the **Published & Modified Time Gap** has
passed. The **Preview** box at the top of the tab often tells you why.
Also clear your cache. See [Troubleshooting](../help/troubleshooting.md).

</details>

<details>
<summary>How do I show only the date, without "by …"?</summary>

Change the template, for example to
`<p class="post-modified-info">Last Updated on %post_modified%</p>`.

</details>

<details>
<summary>What is the difference between "Convert to Modified Date" and the "Replace Published Date" display method?</summary>

**Convert to Modified Date** in **Theme's Published Date** changes the date
your theme prints, and keeps the theme's own wording. The
**Replace Published Date** choice of **Display Method** swaps the theme's
date element for the plugin's HTML template. See
[Replace the published date](../show-the-date/replace-published-date.md).

</details>

---

**Related:** [Show the date automatically](../show-the-date/automatic-display.md) ·
[The HTML template](../show-the-date/html-template.md) ·
[Replace the published date](../show-the-date/replace-published-date.md) ·
[Settings overview](overview.md)
