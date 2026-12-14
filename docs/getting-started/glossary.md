# Glossary

> [!TIP]
> **In short:** Plain explanations of the words used in these docs. Each term
> has its own heading, so other pages can link straight to it.

## Modified date

The date and time a post was last saved with a change. WordPress stores it for
every post, page and product, and updates it on each save. This plugin shows
it to visitors, lets you change it, and can stop it from changing (see
[Lock](#lock)).

Example: you publish a recipe on March 1 and fix the oven temperature on
June 10. The modified date is June 10.

## Published date

The date and time a post first went live. It does not change when you edit
the post. Most themes show this date. The plugin never changes the stored
published date.

## Human-readable date

A date written as a time span, such as "3 days" or "2 months", instead of a
calendar date. Choose **Human Readable Format** on the **Posts** or
**Template Tag** tab. The plugin prints only the span; write "ago" in your
[template](#template) if you want it ("Updated %post_modified% ago").

## Date format

A short code that tells WordPress how to write a date. `F j, Y` gives
"December 14, 2026". `Y-m-d` gives "2026-12-14". A backslash prints the next
letter as it is, so `\a\t` gives "at". The plugin uses your site's format from
**Settings → General** until you set another one.

## Time gap

The minimum time between the published date and the modified date before the
plugin shows the info. Set it in **Published & Modified Time Gap** on the
**Posts** tab. With **1 day (24 hours)**, a post edited an hour after
publishing shows no "Last Updated" line.

## Site modified date

The date and time any content on the site was last saved. The
`[lmt-site-modified-info]` shortcode and the **Site Modified Date** block show
it. It is not the date of the page the visitor is reading.

## Lock

Short for **Lock Modified Date**. A locked post keeps its modified date when
you save it again. Use it for small fixes that readers do not need to know
about. See [Lock the modified date](../editor/lock-modified-date.md).

## Last modified author

The last user who saved the post. The plugin shows this person by default,
which may not be the person who wrote the post.

## Template

The text and HTML the plugin prints, written by you in the **HTML Template to
Display** box (Posts tab) or **HTML Template for Template Tags** box (Template
Tag tab). It contains [placeholders](#placeholder). See
[HTML template](../show-the-date/html-template.md).

## Placeholder

A word between percent signs in a [template](#template), such as
`%post_modified%` or `%author_name%`. When the page is shown, the plugin
replaces it with the real value: the date, the name, a link.

## Shortcode

A short code in square brackets that you type into a post, page or widget,
such as `[lmt-post-modified-info]`. WordPress replaces it with content when the
page is shown. See [Shortcodes](../show-the-date/shortcodes.md).

## Template tag

A PHP function that you put in a theme file to print something. This plugin's
template tags are `the_last_modified_info()` and
`get_the_last_modified_info()`. You need to edit theme files to use them. See
[Template tags](../show-the-date/template-tags.md).

## Block

A piece of content in the WordPress block editor, such as a paragraph or an
image. The plugin adds the **Modified Date**, **Modified Date Template**,
**Site Modified Date** and **Recently Updated Posts** blocks. See
[Blocks](../show-the-date/blocks.md).

## Widget

A box of content in a sidebar or footer, managed under
**Appearance → Widgets** in classic themes. The plugin adds the **Recently
Updated Posts** widget. "Dashboard widget" means a box on the admin
**Dashboard** instead, such as the plugin's **Last Updated** box.

## CSS selector

A short pattern that points to an element on a web page, such as
`ul li.meta-date` ("the list item with the class `meta-date` inside a list").
The **Replace Published Date** display method uses selectors to find the date
your theme prints. Your browser's "Inspect" tool shows the classes of any
element.

## Classic editor and block editor

The two WordPress editing screens. The **block editor** (also called
Gutenberg) builds posts from [blocks](#block) and has a sidebar on the right.
The **classic editor** has one big text box and a **Publish** box. The plugin
works in both.

## Quick Edit and Bulk Edit

Small edit forms on the post list (**Posts → All Posts**). **Quick Edit**
changes one post without opening the editor. **Bulk Edit** changes many
selected posts at once.

## Post type

A kind of content. WordPress has **Posts** and **Pages**. Plugins add more,
such as WooCommerce **Products**. Many plugin options ask which post types
they apply to.

## Archive

A page that lists many posts: the blog home page, a category page, a tag page,
an author page, search results. The plugin hides the automatic info on most
archives by default, because it is meant for single posts.

## Meta box

A box on the post edit screen, usually in the sidebar of the classic editor.
The plugin adds a **Modified Info** meta box with the **Hide Modified Info on
Frontend** option.

## Custom field

Extra data stored with a post, also called post meta. The plugin keeps the
formatted modified date in a custom field named `wp_last_modified_info`, which
page builders such as Divi can show. See
[Page builders and custom field](../more-features/page-builders-and-custom-field.md).

## Schema

A shared vocabulary (from schema.org) for describing a page to search
engines: "this is an article, written by Jane Doe, modified on December 14,
2026". The plugin can add schema with the modified date. See
[Schema](../seo/schema.md).

## Structured data

Information about a page written in a format machines can read, usually
using the [schema](#schema) vocabulary. It is not visible to visitors. Search
engines read it, for example the `dateModified` value.

## JSON-LD

A way to write [structured data](#structured-data) as a small block of code
in the page's `<head>`. Google recommends it. The plugin's **Default Mode
(CreativeWork)** outputs JSON-LD.

## Microdata

Another way to write structured data, as attributes on the visible HTML, such
as `itemprop="dateModified"`. The plugin's **Inline Mode (MicroData)** uses
it.

## REST API

A way for other programs, apps and the block editor to read and change your
site's content over the web. The plugin adds a `modified_by` field to it. See
[REST API](../more-features/rest-api.md).

## Hook

A point in the WordPress code where a plugin or theme can run its own code.
There are two kinds: actions (do something) and [filters](#filter) (change a
value). The plugin's hooks start with `wplmi/`. See
[Hooks](../developers/hooks.md).

## Filter

A kind of [hook](#hook) that receives a value and returns it, changed or not.
Developers use filters to adjust the plugin, for example to change a date
format, without editing its files.

## Caching

Saving a copy of a page so it loads faster. A caching plugin or your host may
show an old copy after you change a setting. Clear the cache when a change
does not appear.

---

**Related:** [Introduction](introduction.md) · [Quick start](quick-start.md) ·
[FAQ](../help/faq.md)
