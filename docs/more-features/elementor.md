# Elementor

> [!TIP]
> **In short:** the automatic "Last Updated on …" line works on pages built
> with Elementor. If you have Elementor Pro, you also get four dynamic tags
> (modified date, modified time, last modified author and the author's link)
> to place the date anywhere in your Elementor designs.

## Automatic display on Elementor pages

You need: Elementor (the free version is enough) and **Show Info on Frontend**
turned on. See [Automatic display](../show-the-date/automatic-display.md).

Elementor replaces the content of the pages it builds. The plugin knows this
and adds its info **after** Elementor has built the page. So on a page or
post edited with Elementor:

- **Before Content** puts the info above the whole Elementor layout.
- **After Content** puts it below the whole Elementor layout.
- The other rules still apply: the post type must be selected in **Post Types**, the page must not have **Hide Modified Info on Frontend**
  checked, and so on.

The info is not shown inside the Elementor editor's preview. Check the result
on the live page.

> [!TIP]
> If you want the date at a specific place inside the layout instead of above
> or below it, set **Display Method** to **Manual (use
> shortcode)** and add a **Shortcode** widget with `[lmt-post-modified-info]`
> where you want it. Or use the dynamic tags below (Elementor Pro). See
> [Shortcodes](../show-the-date/shortcodes.md).

## Dynamic tags (Elementor Pro)

A dynamic tag fills an Elementor widget's field with live data, such as the
post title. With Elementor Pro active, the plugin adds its own group of
dynamic tags called **WP Last Modified Info**.

### Use a dynamic tag

1. Edit a page, post or Theme Builder template with Elementor.
2. Add a widget with a text field, for example **Heading** or **Text
   Editor**.
3. Click the **Dynamic Tags** icon next to the field.
4. In the list, find the **WP Last Modified Info** group and choose a tag.
5. Click the tag to open its settings.
6. Update the page.

For link fields (such as a button or heading **Link**), use **Last Modified
Author URL**.

The tags show data for the current post. In a single post template made with
the Theme Builder, that is the post being viewed.

### Last Modified Date

Prints the post's modified date.

| Setting | Choices | Default |
|---|---|---|
| **Schema Markup** | **Yes**, **No** | **Yes** |
| **Date Format** | **Default**, four ready-made formats (each shown as today's date in that format), or **Custom** | **Default** |
| **Custom Format** | Your own date format, for example `j M Y`. Shown only when **Date Format** is **Custom**. A link to the WordPress date format documentation is shown below it. | Empty |

- **Default** uses the **Date Format** from **Settings → General**. So does
  **Custom** with an empty **Custom Format**.
- The tag keeps working when **Theme's Published Date** on the
  **Display** tab is set to **Hide from Search Engines**.
- The four ready-made formats are `F j, Y`, `Y-m-d`, `m/d/Y` and `d/m/Y`.
  For March 14, 2026 they print "March 14, 2026", "2026-03-14",
  "03/14/2026" and "14/03/2026".

### Last Modified Time

Prints the post's modified time.

| Setting | Choices | Default |
|---|---|---|
| **Schema Markup** | **Yes**, **No** | **Yes** |
| **Time Format** | **Default**, three ready-made formats (`g:i a`, `g:i A`, `H:i`, shown as the current time), **Human Readable**, or **Custom** | **Default** |
| **Custom Format** | Your own format. Shown only when **Time Format** is **Custom**. | Empty |

- **Default** uses the **Time Format** from **Settings → General**. If
  **Custom** is chosen but left empty, the site time format is used too.
- **Human Readable** prints text such as "3 days ago". The word "ago" is
  added for you.
- With **Custom**, you can also print a date, for example `F j, Y g:i a`.

### What "Schema Markup" does

With **Schema Markup** set to **Yes** (the default), the date or time is
wrapped in a `<time itemprop="dateModified">` element. This marks it as the
modified date for search engines that read microdata. Set it to **No** to
print plain text. See [Schema markup](../seo/schema.md) for the plugin's other
schema options.

### Last Modified Author

Prints the display name of the person who last edited the post.

| Setting | What it does | Default |
|---|---|---|
| **Show Avatar** | Shows the person's profile picture before the name. | Off |
| **Text After** | Text placed after the avatar and before the name, for example `Edited by `. Shown only when **Show Avatar** is on. | Empty |

When **Show Avatar** is on, the plugin adds a small style so the avatar
appears as a 16 px round picture next to the name. See
[Styling](../show-the-date/styling.md#elementor-dynamic-tags) for the CSS
classes.

### Last Modified Author URL

A link tag for link fields. It points to the person who last edited the post.

| Setting | Choices | Default |
|---|---|---|
| **URL** | **Author Archive**, **Author Website**, **Author Email** | **Author Archive** |

- **Author Archive** links to the list of that person's posts on your site.
  If they have not published any post, it links to the current post instead,
  because the archive address contains their login name.
- **Author Website** links to the website in their user profile. If they have
  none, it links to their author archive instead (with the same rule).
- **Author Email** creates a `mailto:` link to their e-mail address, but
  only on posts written by a user who can see other users' e-mail addresses
  (administrators, by default). On other posts it links to the author
  archive, so an author cannot put an editor's address on their own post.

If WordPress has not recorded who last edited the post, the link is empty.

> [!WARNING]
> **Author Email** puts the editor's e-mail address in your page, where
> visitors and spam bots can read it. Use it only for addresses that are meant
> to be public.

## Sort an Elementor Posts widget by modified date

With Elementor Pro, you can make a **Posts** (or similar query-based) widget
list posts by their modified date:

1. Edit the widget and open its **Query** section.
2. In **Query ID**, enter `wplmi_elementor_widget_query_filter`.
3. Update the page.

The widget then sorts posts by modified date. Its own order setting still
decides the direction (descending shows the most recently updated first).

## Common questions

<details>
<summary>I don't see the WP Last Modified Info dynamic tags. Why?</summary>

The dynamic tags need Elementor Pro. With the free Elementor only, they are
not loaded. Also check that you opened the dynamic tags list of a text field
(for the date, time and author tags) or a link field (for the author URL
tag).

</details>

<details>
<summary>The info appears above my whole Elementor page instead of under the title. Why?</summary>

On Elementor pages, the automatic display can only go before or after the
whole layout. Use **Manual (use shortcode)** with a **Shortcode** widget, or a
dynamic tag, to place it exactly.

</details>

<details>
<summary>Can I use the wp_last_modified_info custom field in Elementor?</summary>

Yes. Elementor Pro can show any custom field, including
`wp_last_modified_info`. The dynamic tags above give you more control. See
[Page builders and the custom field](page-builders-and-custom-field.md).

</details>

## Technical details

- Auto insert: normal posts get the info on `the_content` at priority 5;
  Elementor-built posts at priority 20 (after Elementor's priority 9). The
  priorities can be changed with `wplmi/display_priority` and
  `wplmi/elementor_display_priority`.
- The dynamic tags and the query ID load only when Elementor Pro is active.
- Tag names: `wplmi-modified-date`, `wplmi-modified-time`,
  `wplmi-modified-author` and `wplmi-modified-author-url`, in the group
  `wplmi-module`.
- The author tags read the `_edit_last` post meta (the last editor recorded by
  WordPress).
- The avatar size requested from WordPress can be changed with
  `wplmi/avatar_default_size` (default 96). See
  [Hooks](../developers/hooks.md).

---

**Related:** [Automatic display](../show-the-date/automatic-display.md) ·
[Page builders and the custom field](page-builders-and-custom-field.md) ·
[Shortcodes](../show-the-date/shortcodes.md)
