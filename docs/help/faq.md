# Frequently asked questions

> [!TIP]
> **In short:** Short answers to the questions site owners ask most, with a
> link to the page that explains each topic in full. If something does not
> work as expected, see [Troubleshooting](troubleshooting.md).

## Showing the date

<details>
<summary>How do I show the date only, without the time?</summary>

The info added to your posts already shows the date only by default. It uses
your site's date format from **Settings → General**.

- **Posts:** set **Modified Info Date Time Format** on the **Posts** tab, for
  example `F j, Y`.
- **Template tags:** set **Last Modified Info Date Time Format** on the
  **Template Tag** tab.
- **Site modified date:** the shortcode shows date and time by default. Add a
  format: `[lmt-site-modified-info format="F j, Y"]`.
- **Page builders (custom field):** set **Custom Field Date Time Format** on
  the **Misc.** tab, for example `F j, Y`.

See [HTML template](../show-the-date/html-template.md) and
[Shortcodes](../show-the-date/shortcodes.md).

</details>

<details>
<summary>How do I show the time too?</summary>

Add time codes to **Modified Info Date Time Format** on the **Posts** tab, for
example `F j, Y \a\t g:i a`. This gives "December 14, 2026 at 3:05 pm".

</details>

<details>
<summary>How do I show "Updated 3 days ago"?</summary>

1. On the **Posts** tab, set **Modified Info Format for Posts** to **Human
   Readable Format**.
2. Write "ago" in the template yourself, for example
   `<p>Updated %post_modified% ago</p>`.
3. Click **Save Settings**.

The plugin prints only "3 days". It does not add "ago", so the same template
works everywhere. See [HTML template](../show-the-date/html-template.md).

</details>

<details>
<summary>Can I change the "Last Updated on" text?</summary>

Yes. Edit **HTML Template to Display** on the **Posts** tab. You can write any
text and HTML and use placeholders such as `%post_modified%` and
`%author_name%`. See [HTML template](../show-the-date/html-template.md).

</details>

<details>
<summary>How do I show the info only on posts that were really updated?</summary>

Set **Published & Modified Time Gap** on the **Posts** tab. With **1 day (24
hours)**, the info shows only on posts modified at least one day after they
were published. The choices go from **No Gap** to **30 days (720 hours)**.
The `[lmt-post-modified-info]` shortcode has a `gap` attribute (in seconds) for
the same purpose. See
[Automatic display](../show-the-date/automatic-display.md).

</details>

<details>
<summary>Can I show the info on pages and custom post types?</summary>

Yes. Add them to **Enable for Post Type(s)** on the **Posts** tab and click
**Save Settings**. By default only **Posts** is selected.

</details>

<details>
<summary>My theme still shows the published date. How do I show the modified date there?</summary>

You have two options:

- **Post Date Time Change or Removal** on the **Misc.** tab, set to **Convert
  to Modified Date**. Wherever your theme asks WordPress for the post date, it
  gets the modified date instead. No selectors needed.
- **Modified Info Display Method** on the **Posts** tab, set to **Replace
  Published Date**. The plugin finds your theme's date with a CSS selector and
  swaps in your template. It works on single posts only.

See [Replace the published date](../show-the-date/replace-published-date.md).

</details>

<details>
<summary>Can I put the info somewhere else, such as a sidebar or the post header?</summary>

Yes. Set **Modified Info Display Method** to **Manual (use shortcode)** and
place the info yourself with:

- a [shortcode](../show-the-date/shortcodes.md) in a post, page or widget,
- a [block](../show-the-date/blocks.md) in the block editor or a block theme,
- a [template tag](../show-the-date/template-tags.md) in a theme file.

</details>

<details>
<summary>Can I list my recently updated posts?</summary>

Yes. Use the **Recently Updated Posts** block, the **Recently Updated Posts**
widget or the `[lmt-recently-updated-posts]` shortcode. Only posts edited
after they were published are listed. See
[Recently updated posts](../show-the-date/recently-updated-posts.md).

</details>

<details>
<summary>What does the site modified date show?</summary>

`[lmt-site-modified-info]` and the **Site Modified Date** block show when any
content on the site was last saved. Every save counts: posts, pages, drafts and
other content, even locked posts. It is not the date of the page being read.
For that, use `[lmt-post-modified-info]` or the **Modified Date** block.

</details>

## The modified date itself

<details>
<summary>Why does the modified date change every time I save?</summary>

That is how WordPress works: any save updates the modified date, even a typo
fix or a new tag. To keep the date, lock the post. Check **Lock Modified
Date** in the editor, or turn on **Lock Modified Date of New Posts** on the
**Misc.** tab for all new posts. See
[Lock the modified date](../editor/lock-modified-date.md).

</details>

<details>
<summary>Can I change the modified date by hand?</summary>

Yes, in the classic editor (**Updated on:** → **Edit**), in the block editor
(the **Modified** row) and in Quick Edit. The new date cannot be earlier than
the published date. See
[Change the modified date](../editor/change-modified-date.md).

</details>

<details>
<summary>Can I lock or change many posts at once?</summary>

Yes. Use **Bulk Edit** on the post list to set a date or the lock for the
selected posts. Use **Check All** / **Un-Check All** on the **Tools** tab to
lock or unlock every post. See [Bulk edit](../editor/bulk-edit.md) and
[Tools tab](../settings/tools-tab.md).

</details>

<details>
<summary>Does locking a post stop everything?</summary>

No. Locking keeps the modified date only. The post is still saved, and:

- the "last modified" author becomes the user who saved it,
- e-mail notifications are still sent,
- the site modified date still updates.

See [Lock the modified date](../editor/lock-modified-date.md).

</details>

<details>
<summary>Does the plugin change the published date?</summary>

No. The stored published date never changes. **Convert to Modified Date** and
**Replace Published Date** change only what visitors see.

</details>

## Visitors and search engines

<details>
<summary>Can I show the date to search engines but hide it from visitors?</summary>

Yes. Leave **Show Info on Frontend** off on the **Posts** tab. On the
**Schema** tab, set **JSON-LD Schema Markup Mode** to **Default Mode
(CreativeWork)** and choose the post types in **Select Post Types for JSON-LD
Markup**. The plugin then adds the `dateModified` data to the page's code
only. See [Schema](../seo/schema.md).

</details>

<details>
<summary>I already use Yoast SEO, Rank Math or All in One SEO. Do I need the schema option?</summary>

These plugins already output structured data. To make their published date
read as the modified date, use **Compatibility Mode (Advanced)** on the
**Schema** tab instead of adding a second schema block. See
[SEO plugins](../seo/seo-plugins.md).

</details>

<details>
<summary>Can I list posts by their modified date?</summary>

Yes. On the **Misc.** tab, set **Default Frontend Post Sorting Order** (blog
home, category and tag pages) or **Default Admin Post Sorting Order** (post
lists in the admin) to **Modified Post First**. See
[Post sorting](../seo/post-sorting.md).

</details>

## Site setup

<details>
<summary>I use a caching plugin. Do I need to do anything?</summary>

Clear the cache after you change the plugin settings, the CSS selectors or a
post's date. Cached pages keep showing the old info until the cache is
cleared or expires.

</details>

<details>
<summary>Does the plugin work with page builders such as Divi or Elementor?</summary>

Yes.

- **Elementor:** the automatic info appears on Elementor pages. With
  Elementor Pro you also get dynamic tags. See
  [Elementor](../more-features/elementor.md).
- **Divi and other builders:** show the `wp_last_modified_info` custom field
  (in Divi: **Dynamic Content → Custom Field**). See
  [Page builders and custom field](../more-features/page-builders-and-custom-field.md).

</details>

<details>
<summary>Is the plugin translated? Can I translate it?</summary>

Yes. Translations come from translate.wordpress.org and download with your
other WordPress translations. The settings screen footer has a **Translate**
link. The default templates and e-mail texts are translatable as whole
sentences.

Your own templates are not translated. They show exactly the text you type.

</details>

<details>
<summary>Does it work on multisite?</summary>

Yes. Each site of the network has its own settings. Network-activated sites
behave like new installs until their settings are saved: the display stays
off and the post order stays unchanged. When the plugin is deleted, each site's
own **Delete Plugin Data upon Uninstallation** setting decides whether that
site's data is removed.

</details>

<details>
<summary>Who can change the settings?</summary>

Only users who can manage options, which means administrators by default. Any
user who can edit a post can change that post's date, lock and **Hide on
Frontend** choice.

</details>

<details>
<summary>Does the plugin contact other servers?</summary>

Only for the plugin info on the **Plugins** screen. Once a week, and when you
activate or update a plugin, it asks WordPress.org about your active plugins.
These requests include your site's address. Turn on **Hide Plugins Last
Modified Info** on the **Misc.** tab to stop them. See
[Plugins screen info](../more-features/plugins-screen-info.md).

</details>

<details>
<summary>What happens to my data if I delete the plugin?</summary>

It stays unless **Delete Plugin Data upon Uninstallation** is on, on the
**Misc.** tab. With that option on, deleting the plugin removes its settings,
the lock and hide choices of every post, and its custom field. The modified
dates of your posts stay; they belong to WordPress.

</details>

<details>
<summary>What does Reset All Settings remove?</summary>

All plugin settings, the dashboard widget setting and the stored plugin
info. It keeps the **Lock Modified Date** and **Hide on Frontend** choices of
every post, the site modified date and your posts' modified dates. Export
your settings first if you may want them back. See
[Tools tab](../settings/tools-tab.md#reset-settings).

</details>

---

**Related:** [Troubleshooting](troubleshooting.md) ·
[Quick start](../getting-started/quick-start.md) ·
[Glossary](../getting-started/glossary.md) · [Changelog](changelog.md)
