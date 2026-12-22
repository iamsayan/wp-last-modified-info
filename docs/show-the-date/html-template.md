# The HTML template

> [!TIP]
> **In short:** the HTML template is the sentence the plugin shows, such as
> "Last Updated on %post_modified% by %author_name%". Words like
> `%post_modified%` are placeholders that the plugin swaps for the real date,
> name or link. Edit the template to change the wording, drop the author, or
> add a link or icon.

A [template](../getting-started/glossary.md#template) is a piece of text with
gaps. A [placeholder](../getting-started/glossary.md#placeholder) is a word
between `%` signs that marks a gap. When a visitor opens a post, the plugin
fills each gap with that post's data.

## Where the templates are

There are two template boxes. They work the same way and accept the same
placeholders.

| Box | Where | Used by |
|---|---|---|
| **HTML Template** | **Settings → WP Last Modified Info**, **Display** tab | The [automatic display](automatic-display.md) and the `[lmt-post-modified-info]` / `[lmt-page-modified-info]` [shortcodes](shortcodes.md) |
| **HTML Template** | **Settings → WP Last Modified Info**, **Template Tags** tab | The [template tags](template-tags.md) `the_last_modified_info()` and `get_the_last_modified_info()`, the `[lmt-template-tags]` shortcode and the **Post Template Tag** [block](blocks.md) |

The **HTML Template** box is shown only while
**Show Info on Frontend** is checked.

## Edit the template

1. Go to **Settings → WP Last Modified Info**.
2. Open the **Display** tab (or the **Template Tags** tab).
3. Change the text in the template box. Click a placeholder below the box to
   copy it, then paste it where you want it.
4. Click **Save Changes**.
5. Open a post on your site to check the result.

## The default template

Both boxes start with this template:

```html
<p class="post-modified-info">Last Updated on %post_modified% by <a href="%author_url%" target="_blank" class="last-modified-author">%author_name%</a></p>
```

On a post it looks like this:

> Last Updated on March 3, 2026 by <ins>Jane Doe</ins>

The name is a link to the author's website, or to their post archive if the
profile has no website.

The sentence "Last Updated on … by …" is translated when your site uses
another language and a translation of the plugin is available.

## Placeholders

Below each template box, the settings screen lists these placeholders:
`%author_name%`, `%author_url%`, `%author_email%`, `%author_archive%`,
`%post_published%`, `%post_link%` and `%post_modified%`. The plugin also
understands a few more, listed below. Several have two names that do the same
thing.

| Placeholder | Also works as | What it prints |
|---|---|---|
| `%post_modified%` | `%modified_date%` | The modified date, in the format you chose. With the human readable format, the time since the change, such as "3 days". |
| `%author_name%` | `%post_author%` | The display name of the author chosen by the "author" setting (by default the user who last edited the post). |
| `%author_url%` | | The website address from that author's profile. If the profile has no website, the address of the author's post archive when they have published posts, otherwise the link of the post itself. |
| `%author_website%` | | The website address from that author's profile. Empty if there is none. |
| `%author_email%` | | That author's e-mail address. |
| `%author_archive%` | `%author_posts_url%` | The address of the page that lists that author's posts, when they have published posts. Otherwise the link of the post itself, because the archive address contains the user's login name. |
| `%original_author_name%` | `%post_original_author%` | The display name of the person who wrote the post (the post author), whoever edited it last. |
| `%post_published%` | `%published_date%` | The published date, in the date format from **Settings → General**. |
| `%post_link%` | | The address (permalink) of the post. |
| `%post_categories%` | | The post's categories as links, separated by commas. Empty for post types without categories. |
| `%comment_count%` | | The number of comments on the post. |

### Which author is shown

`%author_name%`, `%author_url%`, `%author_website%`, `%author_email%` and
`%author_archive%` all describe the same person. Who that is depends on the
tab:

- **Display** tab: **Author to Show** and
  **Custom Author**.
- **Template Tags** tab: **Author to Show** and
  **Custom Author**.

With **Last Modified Author**, it is the user who last edited the post. If
WordPress has no record of who that was, it is the post author. The
`author_id` attribute of the [shortcode](shortcodes.md#author_id) can pick a
different user.

> [!CAUTION]
> `%author_email%` shows the e-mail address to every visitor of your site,
> where spammers can collect it. Use it only if the address is meant to be
> public.

### The modified date

What `%post_modified%` prints depends on two settings on the same tab:

- **Traditional Format** prints the date in your chosen date format, for
  example "March 3, 2026". The date is translated to your site's language.
- **Human Readable Format** prints the time since the change, for example
  "5 mins", "3 hours" or "2 days".

> [!IMPORTANT]
> The human readable format does not add the word "ago". Write it in the
> template: `Updated %post_modified% ago`.

## What HTML you can use

You can use the HTML that WordPress allows in post content, for example:

- text formatting such as `<strong>`, `<em>` and `<span>`;
- links: `<a href="…">`;
- paragraphs and line breaks: `<p>`, `<br>`;
- images: `<img src="…" alt="…">`;
- `class` and `id` attributes, so you can [style](styling.md) the output;
- `<time>` with `class`, `itemprop` and `datetime` attributes.

Anything else, such as `<script>`, `<style>` or `<iframe>`, is removed.

Good to know:

- **Line breaks are removed.** The plugin joins all lines of the template
  into one. If you split a sentence over two lines, put a space at the end of
  the first line, or the words will run together.
- **Names and e-mail addresses are made safe** before they go into the
  template. So a name with quotes cannot break an attribute such as
  `title="%author_name%"`.
- **Addresses are checked** (`%author_url%`, `%author_website%`,
  `%author_archive%`, `%post_link%`) before they are inserted.

## Search engine markup in the template

If you set **Schema Markup Mode** on the **Schema** tab to
**Inline Mode (MicroData)**, the plugin wraps the `%post_modified%` date in a
`<time itemprop="dateModified" datetime="…">` tag. Search engines read this
tag. It is not added on archive pages, the home page, the front page, search
results or 404 pages. See [Schema](../seo/schema.md).

## Examples

**Date only**

```html
<p class="post-modified-info">Last updated: %post_modified%</p>
```

**Time since the change** (choose **Human Readable Format**)

```html
<p class="post-modified-info">Updated %post_modified% ago</p>
```

**Author linked to their post archive**

```html
<p class="post-modified-info">Updated on %post_modified% by <a href="%author_archive%">%author_name%</a></p>
```

**Both dates**

```html
<p class="post-modified-info">Published on %post_published%. Last updated on %post_modified%.</p>
```

**Original author and last editor**

```html
<p class="post-modified-info">Written by %original_author_name%, updated by %author_name% on %post_modified%</p>
```

**With an icon added by a CSS class**

```html
<p class="post-modified-info"><span class="wplmi-icon"></span> Updated %post_modified%</p>
```

Then add CSS such as this in **Custom CSS** on the
**Display** tab:

```css
.post-modified-info .wplmi-icon::before {
	content: "\21BB";
	margin-right: 4px;
}
```

See [Styling](styling.md) for more.

## Common questions

<details>
<summary>What happens if I empty the template?</summary>

If you save an HTML template box empty, the plugin uses the default template
again. The settings screen shows the default template in the box. To show
less, write a shorter template instead.

</details>

<details>
<summary>Can I use a shortcode inside the template?</summary>

No. The plugin does not run shortcodes in the template. Use placeholders and
HTML.

</details>

<details>
<summary>The shortcode output has no paragraph around it.</summary>

The `[lmt-post-modified-info]` shortcode removes the outer `<p>` tag of the
template so it fits inside a sentence. The `class` on that `<p>` goes with it.
See [Shortcodes](shortcodes.md#what-the-output-looks-like).

</details>

<details>
<summary>Why does my author link go to the author archive instead of their website?</summary>

`%author_url%` uses the website from the author's profile. When the profile
has no website, it uses the author archive instead, so the link is never
empty. A user who has never published a post (for example an editor who only
fixes other people's posts) has no public archive, and its address would show
their login name, so the link goes to the post itself. Use `%author_website%`
if you want only the website.

</details>

## Technical details

- Templates are stored in the `lmt_plugin_global_settings` option, keys
  `lmt_last_modified_info_template` (Display tab) and
  `lmt_last_modified_info_template_tt` (Template Tags tab). They are cleaned
  with `wp_kses_post()` when saved.
- On output, the plugin decodes HTML entities, replaces the placeholders,
  runs the `wplmi/post_tags` filter, removes line breaks and runs `wp_kses()`
  with the post rules plus the `<time>` tag.
- Filters for the values: `wplmi/post_published_date_format` (format of
  `%post_published%`) and `wplmi/post_categories_separator` (separator of
  `%post_categories%`). See [Hooks](../developers/hooks.md).

---

**Related:** [Show the date automatically](automatic-display.md) ·
[Shortcodes](shortcodes.md) · [Template tags](template-tags.md) ·
[Styling](styling.md)
