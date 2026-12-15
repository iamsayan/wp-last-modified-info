# Show the modified date automatically

> [!TIP]
> **In short:** turn on **Show Info on Frontend** and the plugin adds a line
> such as "Last Updated on March 3, 2026 by Jane Doe" to your posts for you.
> You choose where it goes, how the date looks, and on which post types and
> pages it appears. No theme editing is needed.

The [modified date](../getting-started/glossary.md#modified-date) is the date
a post was last changed. WordPress stores it for every post, but most themes
only show the published date. This page explains the **Posts** tab, which
controls the automatic display.

If you would rather place the date yourself, see
[Shortcodes](shortcodes.md), [Template tags](template-tags.md) or
[Blocks](blocks.md).

## Turn it on

1. In your WordPress dashboard, go to **Settings → WP Last Modified Info**.
2. Stay on the **Posts** tab.
3. Check **Show Info on Frontend**.
4. The other options on the tab appear. Check them, then click
   **Save Settings** at the bottom of the screen.
5. Open a post on your site to see the result.

> [!NOTE]
> **Show Info on Frontend** is off after you install the plugin. Nothing is
> added to your posts until you turn it on and save. The
> `[lmt-post-modified-info]` [shortcode](shortcodes.md) also needs this switch
> to be on.

## The options on the Posts tab

The options are listed in the order they appear on the screen. Some of them
only appear after you pick a certain choice in another option; this is noted
for each one.

### Show Info on Frontend

The main switch. The screen describes it as: "Enable this Global Switch if you
want to show last modified info on your posts."

- **Default:** off.
- While it is off, the other options on the **Posts** tab are hidden, and the
  per-post **Hide Modified Info on Frontend** box is not shown in the editor.

### Modified Info Display Method

Where the info goes on a single post.

| Choice | What it does |
|---|---|
| **Before Content** | Adds the info above the post text. This is the default. |
| **After Content** | Adds the info below the post text. |
| **Replace Published Date** | Swaps the published date that your theme shows for the modified info. You tell the plugin where that date is with a CSS selector (see [Enter the Post Date CSS Selector(s)](#enter-the-post-date-css-selectors)). |
| **Manual (use shortcode)** | Adds nothing on its own. You place the info yourself with the [shortcode](shortcodes.md) where you want it. |

**Before Content** and **After Content** add the info to the post content, the
text you write in the editor. Your theme decides what is printed around it,
such as the title and the featured image.

> [!TIP]
> **Replace Published Date** here is not the same as the **Post Date Time
> Change or Removal** option on the **Misc.** tab. That option changes the
> date WordPress gives to your theme. See
> [Replace the published date](replace-published-date.md) for the
> difference.

### Modified Info Format for Posts

How the date is written.

| Choice | Example output | Notes |
|---|---|---|
| **Traditional Format** | March 3, 2026 | A date (and time, if your format includes it). This is the default. |
| **Human Readable Format** | 3 days | The time since the last change. |

> [!IMPORTANT]
> The human readable format does **not** include the word "ago". Add it to
> your [HTML template](html-template.md) yourself, for example
> `Updated %post_modified% ago`. With the default template you would get
> "Last Updated on 3 days by Jane Doe", which reads oddly.

### Modified Info Date Time Format

The date format used with **Traditional Format**. It uses the WordPress date
format letters; the screen links to the WordPress guide "Customize date and
time format" (**Learn more**).

- **Shown when:** **Modified Info Format for Posts** is **Traditional Format**.
- **Default:** the date format set in **Settings → General** on your site.
- **Applies to:** the info added to the post content and the
  `[lmt-post-modified-info]` shortcode. The **Template Tag** tab has its own
  format.

Examples:

| Format | Output |
|---|---|
| `F j, Y` | March 3, 2026 |
| `j M Y` | 3 Mar 2026 |
| `F j, Y @ g:i a` | March 3, 2026 @ 4:05 pm |
| `d/m/Y` | 03/03/2026 |

If the format contains characters the plugin does not accept, it uses your
site's date format instead. Allowed are the date letters and these
separators: space, `-`, `_`, `:`, `.`, `,`, `/`, `(`, `)` and `@`. You can
print any other letter by putting a backslash before it, for example
`\o\n` for "on". The characters `< > " ' &` are never accepted, even with a
backslash.

### Published & Modified Time Gap

Show the info only when the post was changed some time after it was
published. The screen says: "If modified time is greater than published time +
gap, then it shows last modified info on frontend."

Choices: **No Gap** (the default), **1 day (24 hours)**, **2 days (48 hours)**,
**3 days (72 hours)**, **5 days (120 hours)**, **7 days (168 hours)**,
**15 days (360 hours)** and **30 days (720 hours)**.

Example: you choose **1 day (24 hours)**.

- A post published on May 1 at 9:00 and fixed for a typo at 11:00 the same day
  shows no modified info.
- If you update it again on May 4, the info appears.

> [!NOTE]
> With **No Gap**, the info also shows on posts that were never changed after
> publishing. On those posts the modified date is the same as the published
> date. Choose a gap if you want the info only on posts that were really
> updated.

### Show Last Modified Author as

Which person's name the `%author_name%` [placeholder](html-template.md#placeholders)
shows.

| Choice | Who is shown |
|---|---|
| **Last Modified Author** | The user who last edited the post. If WordPress has no record of that, the post author. This is the default. |
| **Custom Author** | The same user on every post, chosen in **Set Custom Post Author**. |

### Set Custom Post Author

The user to show on all posts.

- **Shown when:** **Show Last Modified Author as** is **Custom Author**.
- The list shows the display names of your site's users.
- If no user is saved here, the plugin falls back to the last editor, as with
  **Last Modified Author**.

Use this when, for example, you want every post to say "by Editorial Team"
(create a user with that display name first).

### Disable Output on Archive(s)

Pages that list many posts, called [archives](../getting-started/glossary.md#archive),
where you do **not** want the info.

- **Shown when:** **Modified Info Display Method** is **Before Content** or
  **After Content**.
- Choices: **Home Page**, **Front Page**, **Author Archive**,
  **Post Category Archive**, **Post Tag Archive**, **Search Page**,
  **All Post Archives** and **All Post Type Archives**.
- **Default:** until you first save the settings, the info is hidden on
  **Home Page**, **Author Archive**, **Post Category Archive**,
  **Post Tag Archive** and **Search Page**. After you save, only the pages
  you selected are excluded. You can clear the list completely.

What the choices mean:

- **Home Page**: the page that lists your latest posts (your blog page).
- **Front Page**: the first page of your site, whether it shows latest posts
  or a static page. If your front page is a static page, choosing this hides
  the info on that page too.
- **All Post Archives**: every archive, including category, tag, author and
  date archives.
- **All Post Type Archives**: archives of post types (for example the main
  page of a custom post type, such as a portfolio) and archives of custom
  taxonomies (for example product categories).

> [!NOTE]
> The info is added to the post content, not to excerpts. Where your theme
> shows excerpts (for example on archive pages, in search results or in
> embedded posts), the info does not appear, whatever you choose here.

### Enter the Post Date CSS Selector(s)

Tells the plugin which element on the page holds your theme's published date,
so **Replace Published Date** can swap it out. A
[CSS selector](../getting-started/glossary.md#css-selector) is a short code
that points to an element, such as `.posted-on` or `ul li.meta-date`.

- **Shown when:** **Modified Info Display Method** is **Replace Published Date**.
- **Default:** `ul li.meta-date`. This matches only some themes, so you will
  usually need to change it.
- You can enter several selectors separated by commas, for example
  `.posted-on, .entry-date`.

How to find the selector:

1. Open a post on your site in Chrome, Firefox or Edge.
2. Right-click the published date and choose **Inspect**.
3. Look at the highlighted element and the one around it. Note its class, for
   example `class="posted-on"`.
4. Enter it with a dot in front: `.posted-on`.
5. Save, clear any cache, and reload the post.

How the replacement works:

- It runs only on single posts and pages, not on archives.
- It runs in the visitor's browser with JavaScript after the page loads. The
  whole element that matches is replaced by the info from your
  [HTML template](html-template.md).
- Only the **first** element that matches is replaced. Dates further down the
  page, such as in "related posts" lists, keep their own dates.
- If nothing matches, the post shows no modified info at all.

> [!WARNING]
> The screen notes that this "may not work for all themes". If you use a
> caching plugin, clear the cache after you change this field.

### HTML Template to Display

The text and HTML that is shown, with
[placeholders](html-template.md#placeholders) such as `%post_modified%` that
the plugin fills in. The default is:

```html
<p class="post-modified-info">Last Updated on %post_modified% by <a href="%author_url%" target="_blank" class="last-modified-author">%author_name%</a></p>
```

Below the box, the screen lists the placeholders you can click to copy. All
the details, including more placeholders and examples, are on the
[HTML template](html-template.md) page.

> [!IMPORTANT]
> If you empty this box and save, nothing is shown on your posts. The
> settings screen then displays the default template again, but it is not
> saved until you click **Save Settings**.

### Enable for Post Type(s)

The [post types](../getting-started/glossary.md#post-type) that get the info.

- **Shown when:** **Modified Info Display Method** is not
  **Manual (use shortcode)**.
- The list includes your site's public post types, such as **Posts**,
  **Pages** and **Products**. Media files and Elementor templates are not
  listed.
- **Default:** **Posts** only, until you first save the settings. After you
  save, only the types you selected get the info.

This list also decides on which post types the per-post **Hide** option is
shown in the editor.

## How the plugin decides when to show the info

With **Before Content** or **After Content**, the info is added to a post
only when all of these are true:

1. **Show Info on Frontend** is checked.
2. The post's type is selected in **Enable for Post Type(s)**.
3. **Hide on Frontend** is not checked on that post.
4. The post was modified at least the **Published & Modified Time Gap** after
   it was published.
5. The content is being shown as part of the page's main list of posts (the
   WordPress "loop"). Content shown elsewhere, for example by some widgets,
   does not get the info.
7. The current page is not one of the pages chosen in
   **Disable Output on Archive(s)**.

With **Replace Published Date**, points 1 to 5 apply, the page must be a
single post or page, and a CSS selector must be entered.

With **Manual (use shortcode)**, nothing is added automatically.

## Hide the info on one post

You can switch the automatic info off for a single post. The full guide is on
[Hide on frontend](../editor/hide-on-frontend.md).

- **Block editor:** in the post sidebar, click the date next to **Modified**,
  then check **Hide on Frontend**. Update the post.
- **Classic editor:** in the **Modified Info** box in the sidebar, check
  **Hide Modified Info on Frontend**. Update the post.

This hides the info added by **Before Content**, **After Content** and
**Replace Published Date**. As the block editor explains: "Shortcodes, blocks
and template tags still show it."

> [!NOTE]
> The option appears only when **Show Info on Frontend** is on and the post's
> type is selected in **Enable for Post Type(s)**. It is not shown on
> scheduled posts or on a brand-new post before it is first saved. In the
> classic editor the box is also hidden when the display method is
> **Manual (use shortcode)**.

## Pages built with Elementor

Elementor replaces the content of the pages it builds. The plugin handles
this: on Elementor pages it adds the info after Elementor has built the page,
so the info still appears before or after the content. It is not added inside
the Elementor editor preview. See [Elementor](../more-features/elementor.md)
for Elementor's dynamic tags.

## Examples

**A short line under every post and page, only for real updates**

- **Modified Info Display Method:** **After Content**
- **Published & Modified Time Gap:** **1 day (24 hours)**
- **Enable for Post Type(s):** **Posts** and **Pages**
- **HTML Template to Display:**

  ```html
  <p class="post-modified-info">Updated on %post_modified%</p>
  ```

**"Updated 3 days ago" at the top of posts**

- **Modified Info Format for Posts:** **Human Readable Format**
- **HTML Template to Display:**

  ```html
  <p class="post-modified-info">Updated %post_modified% ago</p>
  ```

**Show the date in your theme's date spot instead of the published date**

- **Modified Info Display Method:** **Replace Published Date**
- **Enter the Post Date CSS Selector(s):** the selector of your theme's date,
  for example `.posted-on`
- **HTML Template to Display:**

  ```html
  <span class="posted-on">Updated %post_modified%</span>
  ```

## Common questions

<details>
<summary>I turned it on, but nothing shows on my post.</summary>

Check, in this order:

1. You clicked **Save Settings**.
2. The post's type is selected in **Enable for Post Type(s)**.
3. **Hide on Frontend** is not checked on that post.
4. The post was updated after the **Published & Modified Time Gap**.
5. With **Replace Published Date**, the CSS selector matches an element on
   the page.
6. Your cache is cleared.

More causes are on [Troubleshooting](../help/troubleshooting.md).

</details>

<details>
<summary>How do I show only the date, without the time?</summary>

Use a **Modified Info Date Time Format** without time letters, such as
`F j, Y`. The default (your site's date format) usually has no time.

</details>

<details>
<summary>Can I show the info on posts but not on pages?</summary>

Yes. In **Enable for Post Type(s)**, select **Posts** and leave **Pages**
unselected.

</details>

<details>
<summary>Why does the info appear on my blog page for every post?</summary>

Your theme shows full post content on that page. Select **Home Page** (or the
matching archive) in **Disable Output on Archive(s)**.

</details>

<details>
<summary>Why does "Last Updated" show on posts I never edited?</summary>

With **No Gap**, every post qualifies, because an unedited post's modified
date equals its published date. Choose a gap such as
**1 day (24 hours)**.

</details>

<details>
<summary>Does the human readable time stay current?</summary>

It is worked out each time the page is built. If a caching plugin serves a
saved copy of the page, visitors see the text from when the copy was made.

</details>

## Technical details

- Settings are stored in the `lmt_plugin_global_settings` option. Keys:
  `lmt_enable_last_modified_cb`, `lmt_show_last_modified_time_date_post`,
  `lmt_last_modified_format_post`, `lmt_date_time_format`, `lmt_gap_on_post`,
  `lmt_show_author_cb`, `lmt_show_author_list`, `lmt_archives`,
  `lmt_css_selectors`, `lmt_last_modified_info_template` and
  `lmt_custom_post_types_list`.
- The per-post hide flag is the `_lmt_disable` post meta (`yes` / `no`).
- The info is added on the `the_content` filter at priority 5
  (`wplmi/display_priority`), and at priority 20 for Elementor pages
  (`wplmi/elementor_display_priority`).
- Filters such as `wplmi/post_content_output`, `wplmi/disable_post_loop` and
  `wplmi/replace_all_matches` change this behavior. See
  [Hooks](../developers/hooks.md).

---

**Related:** [HTML template](html-template.md) ·
[Posts tab](../settings/posts-tab.md) ·
[Hide on frontend](../editor/hide-on-frontend.md) ·
[Styling](styling.md)
