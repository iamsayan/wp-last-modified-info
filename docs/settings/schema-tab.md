# The Schema tab

> [!TIP]
> **In short:** the **Schema** tab tells search engines when a post was last
> changed, using structured data they can read. Pick one mode. If you already
> use an SEO plugin, the compatibility mode changes that plugin's dates
> instead of adding new markup.

[Structured data](../getting-started/glossary.md#json-ld) is hidden code
that describes a page to search engines. One of its fields,
`dateModified`, holds the modified date. For a full guide, read
[Schema markup](../seo/schema.md).

## Open the tab

1. Go to **Settings → WP Last Modified Info**.
2. Open the **Schema** tab. Its fields are in the **Structured Data**
   section.
3. Change the fields you need, then click **Save Changes** in the save bar
   at the bottom of the window.

## All fields at a glance

| Field | Choices | Default |
|---|---|---|
| **Schema Markup Mode** | **Default Mode (CreativeWork)**, **Inline Mode (MicroData)**, **Compatibility Mode (Advanced)**, **Disable Schema Markup** | **Disable Schema Markup** |
| **Post Types** | Your public post types | **Posts** |
| **Enhanced Schema Support** | On / off | Off |

## Structured Data

Tell search engines when your posts were last updated.

### Schema Markup Mode

Choose how the modified date reaches search engines.

| Mode | What it does |
|---|---|
| **Default Mode (CreativeWork)** | Adds a JSON-LD block to the head of single posts of the selected post types. It holds the modified date, title, a short description, the link, the post's author and the last editor. Pages get the type `WebPage`, other posts `CreativeWork`. |
| **Inline Mode (MicroData)** | Marks the date inside the plugin's own info (from the **Display** tab, the shortcode and the template tag) as `dateModified`. No separate JSON-LD block is added. |
| **Compatibility Mode (Advanced)** | Adds no markup of its own. Instead, on single posts and pages it replaces the published date that your SEO plugin or theme prints with the modified date. |
| **Disable Schema Markup** | The plugin adds and changes no structured data. |

**Default:** **Disable Schema Markup**.

The screen says the compatibility mode was tested with Yoast SEO, Rank Math,
All in One SEO, SEOPress and others. The change is made when the page is
shown; your stored content is never changed.

In **Inline Mode** and **Compatibility Mode**, the plugin also changes
`itemprop="datePublished"` to `itemprop="dateModified"` in the HTML of single
posts and pages. In **Default Mode** it does so only on the selected post
types, and only when **Theme's Published Date** on the
[Display tab](display-tab.md#themes-published-date) converts the published date to the modified date (so
the date your theme prints there really is the modified date). If that
setting is **Hide from Search Engines**, the attribute is removed instead, in
every mode.

**Which mode should I use?**

- No SEO plugin, and your theme has no schema: **Default Mode (CreativeWork)**.
- An SEO plugin that already outputs schema (Yoast SEO, Rank Math and
  similar): **Compatibility Mode (Advanced)**. See
  [SEO plugins](../seo/seo-plugins.md).
- You want the date marked up right where visitors see it:
  **Inline Mode (MicroData)**.

### Post Types

The [post types](../getting-started/glossary.md#post-type) that get the
JSON-LD block. Only shows with **Default Mode (CreativeWork)**. The list
shows your public post types, except media and Elementor templates.

**Default:** **Posts**. Once you save, the plugin uses exactly what you
selected.

### Enhanced Schema Support

Adds `itemscope itemtype="https://schema.org/WebPage"` to the `<html>` tag of
every page, unless it is already there. Only shows with
**Inline Mode (MicroData)**, and only works in that mode.

The screen advises: turn this on only if your theme has no schema markup at
all. Test your page with a structured data tool first. If Google already
detects schema markup, you don't need it.

**Default:** off.

## How it works

- **Default Mode:** on a single post of a selected type, the plugin prints a
  `<script type="application/ld+json">` block in the page head. The
  description is the post's excerpt, or else the first 60 words of the
  content.
- **Inline Mode:** the date becomes
  `<time itemprop="dateModified" datetime="…">…</time>`. This is skipped on
  archive pages, search results, the blog page and 404 pages. A static front
  page (a page set in **Settings → Reading**) keeps it.
- **Compatibility Mode:** the plugin looks for the published date in the
  formats used by All in One SEO, Yoast SEO, Rank Math and the Newspaper
  theme, and swaps it for the modified date in the page's HTML.

## Common questions

<details>
<summary>Can search engines see the date if I hide it from visitors?</summary>

Yes. Turn **Show Info on Frontend** off on the [Display tab](display-tab.md) and
choose **Default Mode (CreativeWork)** here. If an SEO plugin already
outputs schema, choose **Compatibility Mode (Advanced)** instead.

</details>

<details>
<summary>How do I check that it works?</summary>

Test a post with Google's Rich Results Test. See
[Schema markup](../seo/schema.md).

</details>

---

**Related:** [Schema markup](../seo/schema.md) ·
[SEO plugins](../seo/seo-plugins.md) ·
[Replace the published date](../show-the-date/replace-published-date.md) ·
[Settings overview](overview.md)
