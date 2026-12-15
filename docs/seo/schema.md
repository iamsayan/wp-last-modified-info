# Schema markup

> [!TIP]
> **In short:** Schema markup is hidden data that tells search engines such as
> Google when a page was last modified. The **Schema** tab lets you add that data
> yourself, or make the data from your theme and SEO plugin use the modified date
> instead of the published date.

**Schema** (also called **structured data**) is extra information in your page's
code. Visitors don't see it, but search engines read it. One piece of that
information is `dateModified`: the date the content was last changed. See the
[glossary](../getting-started/glossary.md) for more.

Schema comes in a few formats:

- **JSON-LD:** a separate block of data in the page's `<head>`. This is what
  Google recommends and what most SEO plugins use.
- **Microdata:** small labels (`itemprop="…"`) added to the visible HTML of
  your theme, for example around the post date.

## Before you start

- Find out if your SEO plugin already outputs schema. Yoast SEO, Rank Math, All
  in One SEO and SEOPress do. In that case, read
  [Which mode should I use?](#which-mode-should-i-use) first.
- Schema markup is off by default.

## Turn on schema markup

1. Go to **Settings → WP Last Modified Info**.
2. Open the **Schema** tab.
3. In **JSON-LD Schema Markup Mode**, choose a mode (see below).
4. If you chose **Default Mode (CreativeWork)**, select the post types in
   **Select Post Types for JSON-LD Markup**.
5. If you chose **Inline Mode (MicroData)**, decide on
   **Enable Enhanced Schema Support**.
6. Click **Save Settings**.
7. Clear your cache plugin's cache, if you use one.

## The modes

The schema markup works only on single posts, pages and other single items. It
does nothing on the home page list, archives or search results.

### Default Mode (CreativeWork)

The plugin adds its own JSON-LD block to the `<head>` of each single post of the
selected post types. It contains:

| Field | What it holds |
| --- | --- |
| `@type` | `CreativeWork` for posts and custom post types, `WebPage` for pages |
| `dateModified` | The modified date and time, with your site's time zone |
| `headline` | The post title |
| `description` | The excerpt, or the first 60 words of the content when there is no excerpt (shortcodes and HTML removed) |
| `mainEntityOfPage` | The post's address (not included for pages) |
| `author` | Name, link and biography of the post's author |
| `editor` | Name, link and biography of the user who last modified the post, only when that is someone other than the author |

It does not contain the published date.

The link (`url`) is the user's website, or their author archive if they have
published posts. It is left out for a user with neither, because the archive
address contains the user's login name.

Your theme's `datePublished` labels are left alone in this mode, because the
date next to them is still the published date. They are changed to
`dateModified` only when **Post Date Time Change or Removal** on the
**Misc.** tab converts the published date to the modified date, and only on
the post types selected for this mode.

The date is written in UTC (`+00:00`), which search engines read correctly
whatever your site's time zone. For a
[password-protected](https://wordpress.org/documentation/article/using-password-protection/)
post, `description` is left out, so the protected text is not in the page.

Example of what the plugin adds:

```json
{
  "@context": "https://schema.org/",
  "@type": "CreativeWork",
  "dateModified": "2024-03-18T15:05:00+00:00",
  "headline": "How to repot a cactus",
  "description": "Repotting a cactus is easier than it looks…",
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "https://example.com/how-to-repot-a-cactus/"
  },
  "author": {
    "@type": "Person",
    "name": "Jane Doe",
    "url": "https://example.com/author/jane/",
    "description": ""
  },
  "editor": {
    "@type": "Person",
    "name": "Sam Lee",
    "url": "https://example.com/author/sam/",
    "description": ""
  }
}
```

The block is preceded by the comment
`<!-- Last Modified Schema is inserted by the WP Last Modified Info plugin v1.9.7 … -->`,
so you can find it in the page source.

### Inline Mode (MicroData)

The plugin doesn't add a new block. Instead, on every single post or page it
looks through the finished page for the microdata label
`itemprop="datePublished"` and changes it to `itemprop="dateModified"`.

Use this mode when your theme marks up its dates with microdata, and you want
search engines to read the date next to it as the modified date.

This affects every single post, page and custom post, not only the post types
selected elsewhere.

#### Enable Enhanced Schema Support

This option appears only in **Inline Mode (MicroData)**. When checked, the
plugin adds `itemscope itemtype="https://schema.org/WebPage"` to your page's
`<html>` tag. This tells search engines that the page is a `WebPage`.

Turn it on only if your theme has no schema markup at all. Test your page first
(see [Test your markup](#test-your-markup)). If a test tool already finds schema
markup, you don't need it.

Default: off.

### Compatibility Mode (Advanced)

This mode is for sites that already have schema from an SEO plugin, a schema
plugin or the theme. The plugin doesn't add a new block. On every single post or
page it:

1. changes `itemprop="datePublished"` to `itemprop="dateModified"`, as in
   Inline Mode;
2. looks through the finished page for the post's **published date** written in
   the standard formats used by SEO plugins (for example
   `2024-01-10T09:00:00+00:00`);
3. replaces each one with the post's **modified date**.

The change happens while the page is being sent to the visitor. Your posts and
the SEO plugin's settings are not changed.

> [!WARNING]
> This replaces **every** copy of the published date in those formats, not only
> the one in the schema. For example, the `article:published_time` tag of an SEO
> plugin and the `datePublished` value in its JSON-LD then show the modified
> date. Search engines no longer see the original publish date. Use this mode
> only if that is what you want.

### Disable Schema Markup

The plugin adds and changes no schema markup. This is the default.

## Which mode should I use?

| Your site | Suggested mode |
| --- | --- |
| No SEO plugin, theme without schema | **Default Mode (CreativeWork)** |
| Theme uses microdata dates, no JSON-LD from other plugins | **Inline Mode (MicroData)** |
| An SEO plugin already outputs JSON-LD and you want its dates to be the modified date | **Compatibility Mode (Advanced)** |
| An SEO plugin already outputs `dateModified` correctly | **Disable Schema Markup** |

Most SEO plugins already include `dateModified` in their own schema, and they
read the same WordPress modified date that this plugin manages. So often the
right choice is **Disable Schema Markup**: your changes and locks still reach
search engines through the SEO plugin. See [SEO plugins](seo-plugins.md).

> [!NOTE]
> **Default Mode (CreativeWork)** adds a block next to any block your SEO plugin
> already adds. Check the result with a test tool (see below).

## Test your markup

1. Open a post on your site that should have the markup.
2. Copy its address from the browser's address bar.
3. Paste it into one of these free tools:
   - Google's **Rich Results Test** at `https://search.google.com/test/rich-results`
   - the **Schema Markup Validator** at `https://validator.schema.org/`
4. Run the test and look for `dateModified`.

The Rich Results Test lists only the types Google uses for rich results, so it
may not list the plugin's `CreativeWork` block. The Schema Markup Validator
lists all schema on the page.

You can also open the page, view its source (right-click → **View Page Source**)
and search for `dateModified`.

> [!TIP]
> If you use a cache plugin, clear its cache after you change the mode.
> Otherwise the test tools may still see the old page.

## How it works with "Post Date Time Change or Removal"

The **Misc.** tab has a setting called **Post Date Time Change or Removal**
(see [Replace the published date](../show-the-date/replace-published-date.md)).
If you choose **Hide from Search Engines** there, and a schema mode other than
**Disable Schema Markup** is on, the plugin removes `itemprop="datePublished"`
from the page instead of changing it to `dateModified`.

The setting's own help text recommends disabling schema while you use it.

## Common questions

<details>
<summary>Can I show the date to search engines but not to visitors?</summary>

Yes. Turn on a schema mode, and turn off **Show Info on Frontend** on the
**Posts** tab (or hide the info on single posts). The schema doesn't depend on
the visible info.

</details>

<details>
<summary>Does Hide on Frontend remove the schema?</summary>

No. [Hide on Frontend](../editor/hide-on-frontend.md) only stops the visible
info. The schema stays.

</details>

<details>
<summary>Why is my page type WebPage and not CreativeWork?</summary>

In **Default Mode (CreativeWork)**, pages (the **Pages** post type) get the type
`WebPage`. Posts and custom post types get `CreativeWork`.

</details>

<details>
<summary>Which author appears in the schema?</summary>

The post's author, as `author`. When someone else edited the post last, they
appear as `editor`.

</details>

<details>
<summary>The test tool doesn't find dateModified. What can I check?</summary>

- Is the mode saved, and is the post type selected (Default Mode only)?
- Are you testing a single post, not the home page or an archive?
- Clear your cache plugin's cache and test again.
- In Inline Mode, does your theme use `itemprop="datePublished"` at all? If not,
  there is nothing to change.

See also [Troubleshooting](../help/troubleshooting.md).

</details>

## Technical details

- Settings: `lmt_enable_jsonld_markup_cb` (`enable`, `inline`, `comp_mode`,
  `disable`; default `disable`), `lmt_enable_jsonld_markup_post_types`
  (default `post`), `lmt_enable_schema_support_cb`.
- The JSON-LD is printed on `wp_head` (priority 5). The replacements use an
  output buffer started on `template_redirect`.
- Filters: `wplmi/schema_items` (the whole JSON-LD array; return an empty value
  to print nothing), `wplmi/schema_content`, `wplmi/schema_description_word_count`
  (default 60), `wplmi/schema_description`, `wplmi/published_schema_replace`
  (return `false` to stop the `itemprop` change), `wplmi/schema_datetime_format`
  and `wplmi/html_output`. Before 1.9.8 three of them had misspelled names
  (`wplmi/wplmi_schema_description`, `wplmi/schema_datetime_fotmat`,
  `wplmi/html_ouput`); those still work but are deprecated.

See [Hooks](../developers/hooks.md).

---

**Related:** [SEO plugins](seo-plugins.md) ·
[Schema tab](../settings/schema-tab.md) ·
[Replace the published date](../show-the-date/replace-published-date.md)
