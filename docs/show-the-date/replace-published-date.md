# Replace or remove the published date

> [!TIP]
> **In short:** many themes show only the date a post was first published.
> The **Theme's Published Date** setting can make those theme dates
> show the modified date instead, or remove them from your pages. Use it when
> you want readers to see "fresh" dates without editing your theme.

The [published date](../getting-started/glossary.md#published-date) is the
date a post first went live. The
[modified date](../getting-started/glossary.md#modified-date) is the date it
was last changed. Your theme decides which one it prints, and most themes
print the published date.

This setting changes the dates your theme prints, on every post and page of
the site.

## Change the setting

1. Go to **Settings → WP Last Modified Info**.
2. Open the **Display** tab.
3. Find **Theme's Published Date** in the **Theme and Page Builders**
   section.
4. Choose one of the options below.
5. Click **Save Changes**.
6. If you use a caching plugin or a host with page caching, clear the cache.
7. Open a few posts and your blog page to check the result.

## The options

| Option | What it does |
|---|---|
| **Disable** | The plugin does not touch your theme's dates. This is the default. |
| **Convert to Modified Date** | Wherever your theme prints the published date or time, it prints the modified date or time instead. |
| **Hide from Search Engines** | Your theme's published dates and times, and its modified dates, are removed from the page. |

The screen describes the setting like this: "Change the published dates your
theme prints." It also recommends hiding any empty icon or label left behind
with **Custom CSS**, and turning off schema markup while you use this
setting.

### Convert to Modified Date

Your theme keeps its own layout and wording. Only the date changes.

**Example:** your theme shows "Posted on January 10, 2026" under each title.
You updated the post on March 3, 2026. With **Convert to Modified Date**, the
theme shows "Posted on March 3, 2026".

Good to know:

- The date keeps the format your theme asked for. If the theme prints only
  the date, you see only the modified date. If it prints the time, you see
  the modified time.
- It applies everywhere on the front of your site: single posts, the blog
  page, archives, search results and lists from other plugins, as long as
  they use the standard WordPress date functions.
- It applies to every post type. The post types, **Hide on Frontend** and
  **Show Info on Frontend** settings do not limit it.
- The admin area is not affected. Post lists and the editor still show the
  real published date.
- The theme's wording does not change. If "Posted on" sounds wrong next to
  a modified date, you may prefer the **Replace Published Date** display
  method described below, which uses your own wording.

### Hide from Search Engines

This option removes the dates that WordPress date functions give your theme.
Despite its name, it removes them for **visitors too**, not only for search
engines.

What is removed on the front of your site:

- the published date and time printed by your theme;
- the modified date printed by your theme through the standard WordPress
  functions.

What is not removed:

- The modified info added by this plugin (the
  [automatic display](automatic-display.md), the
  [shortcodes](shortcodes.md), the [template tags](template-tags.md) and the
  [blocks](blocks.md)). So you can hide your theme's dates and still show
  your own "Last Updated on …" line.
- Dates your theme or another plugin prints in other ways. For example,
  [structured data](../getting-started/glossary.md) from SEO plugins is
  usually built from the raw post data, which this option does not touch.
- Anything in the admin area.

> [!WARNING]
> Some themes leave an empty "Posted on" label, a calendar icon or a lone
> separator where the date used to be. Hide those with CSS in **Custom CSS**
> on the same tab. Use your browser's "Inspect" tool to
> find the element's class. See [Styling](styling.md).

> [!NOTE]
> With **Hide from Search Engines** on, the Elementor **Last Modified Date**
> and **Last Modified Time** dynamic tags still show the date. See
> [Elementor](../more-features/elementor.md).

### About schema

The setting description asks you to disable schema while you use this
option. Go to the **Schema** tab and set **Schema Markup Mode** to
**Disable Schema Markup** if search tools report conflicting dates. See
[Schema markup](../seo/schema.md).

## How this differs from the "Replace Published Date" display method

The **Display** tab has a **Display Method** called **Replace
Published Date**. It sounds similar, but it works differently.

| | **Theme's Published Date** (Display tab) | **Replace Published Date** display method (Display tab) |
|---|---|---|
| What appears | Your theme's own date text, with the modified date in it (or nothing). | Your [HTML template](html-template.md), for example "Last Updated on March 3, 2026 by Jane Doe". |
| Where | Every place the theme or a plugin prints a date with the WordPress date functions: single posts, lists, archives. | Single posts and pages only, in the first element that matches your CSS selector. |
| How | On the server, before the page is sent. | In the visitor's browser, with a small script that swaps the element. |
| Needs a CSS selector | No | Yes |
| Follows the Display tab (post types, gap, Hide on Frontend) | No | Yes |

Choose **Convert to Modified Date** when you want a quick, site-wide change
that keeps your theme's look. Choose the **Replace Published Date** display
method when you want your own wording on single posts. See
[Automatic display](automatic-display.md) for the display method.

## Theme compatibility

The plugin's help text notes that this option "may not be compatible with
some theme. Please check before using this option."

- It works with themes that print dates with the standard WordPress
  functions, which most themes do.
- A theme that reads the date in its own way keeps showing the published
  date. In that case, use the **Replace Published Date** display method with
  a CSS selector, or ask the theme author.
- After you change the setting, check a single post, your blog page and an
  archive page.

## Common questions

<details>
<summary>I chose Convert to Modified Date but my theme still shows the old date. Why?</summary>

First clear your cache. If the date still does not change, your theme reads
the date in a way this option cannot reach. Use the **Replace Published
Date** display method on the **Display** tab instead. See
[Troubleshooting](../help/troubleshooting.md).

</details>

<details>
<summary>Does this change the real published date of my posts?</summary>

No. Nothing in the database changes. The option only changes what is printed
on the front of your site. Switch back to **Disable** and the original dates
return.

</details>

<details>
<summary>Will search engines stop seeing my dates?</summary>

They stop seeing the dates that this option removes from the page. Dates in
structured data, sitemaps and feeds are usually built in other ways, so they
can remain. Check your pages with a tool such as Google's Rich Results Test.
See [Schema markup](../seo/schema.md).

</details>

<details>
<summary>Does it affect my RSS feed or the admin area?</summary>

The admin area is never affected. Feeds use their own date output, which this
option does not change.

</details>

## Technical details

- Option key: `lmt_replace_published_date`, with the values `none`
  (**Disable**), `replace` (**Convert to Modified Date**) and `remove`
  (**Hide from Search Engines**).
- **Convert to Modified Date** filters `get_the_date` and `get_the_time` and
  returns `get_the_modified_date()` / `get_the_modified_time()` with the same
  format.
- **Hide from Search Engines** makes `the_date`, `the_time`,
  `the_modified_date`, `get_the_date`, `get_the_time` and
  `get_the_modified_date` return nothing. `get_the_modified_time` and
  `get_post_time()` are not filtered.
- Neither option runs in the admin area. An `admin-ajax.php` request sent from
  a site page (themes that load more posts that way) counts as the site; one
  from an admin screen, or without a referer, does not.

---

**Related:** [Automatic display](automatic-display.md) ·
[Styling](styling.md) · [Display tab](../settings/display-tab.md) ·
[Schema markup](../seo/schema.md)
