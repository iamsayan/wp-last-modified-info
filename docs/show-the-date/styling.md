# Styling

> [!TIP]
> **In short:** change how the modified info looks (color, size, spacing, an
> icon) by adding CSS in the **Custom CSS Code (if required)** box on the
> **Misc.** tab. This page lists the CSS classes the plugin prints, with
> copy-and-paste examples.

CSS is the language that controls how a web page looks. You do not need to
edit theme files: the plugin adds your CSS to every page of your site for you.

## Add your own CSS

1. Go to **Settings → WP Last Modified Info**.
2. Open the **Misc.** tab.
3. Find **Custom CSS Code (if required)**.
4. Type or paste your CSS.
5. Click **Save Settings**.
6. Clear your cache if you use a caching plugin, then reload a post.

> [!IMPORTANT]
> Do not add `<style>` and `</style>` tags. The screen says: "This tag is not
> required, as it is already added." Type only the CSS rules. Any HTML tags
> you type are removed when you save.

The box is empty by default. The plugin prints your CSS in the `<head>` of
every front-end page, in a `<style id="wplmi-inline-css">` element. It does
not load any other stylesheet on the front of your site, so the info looks
like normal text from your theme until you style it.

## Find the right class

A class is a name attached to a piece of HTML, so CSS can target it. The
classes depend on how you show the info.

### Automatic display and template tags

The info added before or after the content, and the output of the
[template tags](template-tags.md), come from your
[HTML template](html-template.md). The classes are the ones in the template.

The default template is:

```html
<p class="post-modified-info">Last Updated on %post_modified% by <a href="%author_url%" target="_blank" class="last-modified-author">%author_name%</a></p>
```

So by default you can style:

| Class | What it is |
|---|---|
| `post-modified-info` | The whole line (a paragraph). |
| `last-modified-author` | The author link. |

You can add your own classes to the template. For example, wrap the date in
`<span class="my-date">%post_modified%</span>` and style `.my-date`.

### Shortcode

The `[lmt-post-modified-info]` [shortcode](shortcodes.md) uses the same
template, but it removes the outer `<p>` paragraph so the text can sit inside
your own sentence. With the default template, the `post-modified-info` class
is therefore **not** in the shortcode output. The author link keeps
`last-modified-author`.

To style shortcode output, wrap the shortcode in your own element (for
example a Group block with an **Additional CSS class**), or put a `<span>`
with a class around the text in the shortcode's `template` attribute.

The `[lmt-site-modified-info]` shortcode prints only the date text, with no
HTML around it.

### Inline schema mode

When **JSON-LD Schema Markup Mode** on the **Schema** tab is set to **Inline
Mode (MicroData)**, the date inside your template is wrapped in
`<time itemprop="dateModified">` on single posts. You can style it with:

```css
.post-modified-info time[itemprop="dateModified"] {
	font-weight: bold;
}
```

### Blocks

| Class | Where |
|---|---|
| `wplmi-post-modified` | The **Modified Date** block. |
| `wplmi-site-modified` | The **Site Modified Date** block. |
| `wplmi-site-modified-prefix` | The **Text Before** part, in both date blocks. |
| `wplmi-site-modified-suffix` | The **Text After** part, in both date blocks. |

Both date blocks also carry the class `wp-block`, and any **Additional CSS
class(es)** you set in the block's **Advanced** panel. Font size, line
height, colors and alignment set in the block sidebar are written on the
block itself, so they win over most CSS rules. Change them in the sidebar
first. See [Blocks](blocks.md).

The **Modified Date Template** block prints your template-tag template with no
extra wrapper of its own.

### Recently updated posts

| Class | Where |
|---|---|
| `wplmi-recently-updated` | The list (`<ul>`). |
| `wplmi-recently-updated-date` | The date after each title (`<time>`). |
| `wplmi-recently-updated-widget` | The widget's wrapper. |
| `wplmi-recently-updated-block` | The block's wrapper. |

See [Recently updated posts](recently-updated-posts.md).

### Replace Published Date display method

With the **Replace Published Date** display method, the element that matches
your CSS selector is replaced by your template. The theme's own classes on
that element are gone, so style the classes in your template (by default
`post-modified-info`). See [Automatic display](automatic-display.md).

### Elementor dynamic tags

With Elementor Pro, the **Last Modified Author** tag with **Show Avatar** on
prints these classes:

| Class | What it is |
|---|---|
| `wplmi-author-tag` | The whole tag output. |
| `wplmi-user-avatar` | The box around the avatar picture. |
| `wplmi-elementor-avatar` | The avatar image. |
| `wplmi-author` | The author name. |

The plugin adds a few rules for these automatically when Elementor Pro is
active: the avatar is 16 px wide and round. See
[Elementor](../more-features/elementor.md).

## Examples

All examples go in **Custom CSS Code (if required)**.

### Make the line smaller and grey

```css
.post-modified-info {
	font-size: 0.9em;
	color: #666;
}
```

### Add a box around the info

```css
.post-modified-info {
	padding: 8px 12px;
	border-left: 4px solid #2271b1;
	background: #f6f7f7;
}
```

### Show the info inline

Make the paragraph sit on the same line as the text around it:

```css
.post-modified-info {
	display: inline;
}
```

### Add an icon before the date

This adds a "↻" symbol before the line. You can use any character.

```css
.post-modified-info::before {
	content: "\21BB";
	margin-right: 6px;
}
```

### Hide the author

The cleanest way is to remove "by" and the author placeholder from your
[HTML template](html-template.md). If you want to keep the template, you can
hide the link with CSS. The word "by" then stays visible.

```css
.post-modified-info .last-modified-author {
	display: none;
}
```

### Remove the link color from the author name

```css
.post-modified-info .last-modified-author {
	color: inherit;
	text-decoration: none;
}
```

### Hide an empty date label left by your theme

If you use **Hide from Search Engines** in
[Post Date Time Change or Removal](replace-published-date.md), your theme may
leave an empty "Posted on" label. Find its class with your browser's
**Inspect** tool and hide it, for example:

```css
.entry-meta .posted-on {
	display: none;
}
```

The class `.posted-on` is only an example. Your theme's class may differ.

### Style the recently updated list

```css
.wplmi-recently-updated li {
	margin-bottom: 6px;
}

.wplmi-recently-updated-date {
	display: block;
	font-size: 0.85em;
	color: #666;
}
```

## Common questions

<details>
<summary>My CSS has no effect. What should I check?</summary>

- Click **Save Settings** after you add the CSS.
- Clear your page cache and your browser cache.
- Make sure the class exists: open the page, right-click the info and choose
  **Inspect** to see its classes.
- Your theme's rules may be more specific. Make your selector more specific,
  for example `.entry-content .post-modified-info` instead of
  `.post-modified-info`.

</details>

<details>
<summary>Can I use the child combinator `>` in my CSS?</summary>

Yes. The plugin removes only HTML tags from the CSS, so selectors such as
`.post-modified-info > a` work.

</details>

<details>
<summary>Where can I add a CSS class to the automatic info?</summary>

In the HTML template on the **Posts** tab. Edit the `class="…"` of the
`<p>` or add your own `<span>` elements. See [HTML template](html-template.md).

</details>

## Technical details

- Option key: `lmt_custom_style_box`. HTML tags are stripped on save and again
  on output.
- The CSS is printed on the `wp_head` action, so themes that do not call
  `wp_head()` do not get it.
- Developers can wrap the automatic info and the shortcode output in an extra
  element (`<p class="wplmi-post post-last-modified">` or
  `<p class="wplmi-sc post-last-modified">`) with the `wplmi/post_wrapper` and
  `wplmi/sc_wrapper` filters, and keep the shortcode's paragraph with
  `wplmi/sc_remove_auto_p`. See [Hooks](../developers/hooks.md).

---

**Related:** [HTML template](html-template.md) · [Blocks](blocks.md) ·
[Replace or remove the published date](replace-published-date.md) ·
[Misc. tab](../settings/misc-tab.md)
