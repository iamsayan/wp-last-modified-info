# Hide on frontend

> [!TIP]
> **In short:** **Hide on Frontend** stops the plugin from adding the "Last
> Updated" info to one post automatically. Use it on posts where the date
> doesn't make sense, such as a contact page or a landing page.

The **frontend** is your public site, the part visitors see. When
**Show Info on Frontend** is on, the plugin adds the modified info to your posts
automatically (see [Automatic display](../show-the-date/automatic-display.md)).
**Hide on Frontend** turns that off for one post at a time.

## What you need first

The option only appears when all of these are true:

- **Show Info on Frontend** is checked on the **Posts** tab of
  **Settings → WP Last Modified Info**.
- The post's type is selected in **Enable for Post Type(s)** on the same tab.
  By default this is **Posts** only.
- The post has been saved at least once and is not scheduled.

In the classic editor there is one more condition: **Modified Info Display
Method** must be **Before Content**, **After Content** or **Replace Published
Date**. With **Manual (use shortcode)** nothing is added automatically, so there
is nothing to hide.

## Hide the info in the block editor

1. Open the post in the editor.
2. In the **Post** sidebar, click the date next to **Modified**.
3. Check **Hide on Frontend**. The help text reads: "Do not add the modified
   info to this post automatically. Shortcodes, blocks and template tags still
   show it."
4. Save the post.

A crossed-out eye icon now appears next to the **Modified** label.

## Hide the info in the classic editor

1. Open the post in the classic editor.
2. Find the **Modified Info** box in the right-hand column.
3. Check **Hide Modified Info on Frontend**.
4. Click **Update**.

To show the info again, uncheck the box and save.

## What it hides

**Hide on Frontend** stops only the automatic display of the post's info:

| Output | Hidden? |
| --- | --- |
| Info added **Before Content** or **After Content** | Yes |
| Info that replaces the theme's date (**Replace Published Date** method) | Yes |
| Automatic info on pages built with Elementor | Yes |
| [Shortcodes](../show-the-date/shortcodes.md) such as `[lmt-post-modified-info]` | No |
| [Blocks](../show-the-date/blocks.md) | No |
| [Template tags](../show-the-date/template-tags.md) in your theme | No |
| [Elementor Pro dynamic tags](../more-features/elementor.md) | No |
| [Schema markup](../seo/schema.md) for search engines | No |

Real-world example: you hide the automatic info on your "About" page, but you
add a **Modified Date** block at the bottom of the page yourself. The block
still shows the date, because only the automatic info is hidden.

> [!NOTE]
> **Hide on Frontend** does not change the modified date and does not lock it.
> To keep the date from changing, use
> [Lock Modified Date](lock-modified-date.md).

## Start new posts hidden

There is no setting for this on the settings screen. A developer can make every
new post start with **Hide on Frontend** checked by using the
`wplmi/default_checkbox_check` filter. Add this to a small plugin or to your
child theme's `functions.php` file:

```php
// New posts start with "Hide on Frontend" checked.
add_filter( 'wplmi/default_checkbox_check', '__return_true' );
```

How it behaves:

- It applies to new posts of the types selected in **Enable for Post Type(s)**.
- The box is checked when the post is created, in both editors.
- Authors can still uncheck it on each post.
- Existing posts are not changed.

The filter also receives the post, so you can limit it:

```php
// Only new pages start hidden.
add_filter( 'wplmi/default_checkbox_check', function ( $hide, $post ) {
	return 'page' === $post->post_type;
}, 10, 2 );
```

## Common questions

<details>
<summary>I checked Hide on Frontend, but the date still shows. Why?</summary>

The date probably comes from somewhere else:

- a shortcode, block or template tag (these are not hidden);
- your theme's own date (the plugin can replace it; see
  [Replace the published date](../show-the-date/replace-published-date.md));
- a cached copy of the page. Clear your cache plugin's cache.

</details>

<details>
<summary>Why don't I see the Modified Info box in the classic editor?</summary>

Check that **Show Info on Frontend** is on, that the post type is selected in
**Enable for Post Type(s)**, and that the display method is not
**Manual (use shortcode)**. The box also doesn't appear on new, unsaved posts or
on scheduled posts. You can also check **Screen Options** at the top of the
editor: the box may be switched off there.

</details>

<details>
<summary>Does hiding the info affect search engines?</summary>

Not through this option. The [schema markup](../seo/schema.md) still contains
the modified date.

</details>

## Technical details

- The value is stored in the `_lmt_disable` post meta (`yes` or `no`).
- The classic editor saves it from the **Modified Info** meta box on
  `save_post`. The block editor saves it through the REST API as
  `meta._lmt_disable`. Only users who can edit the post can change it.
- `wplmi/default_checkbox_check` runs on `wp_insert_post` when a post is
  created. It receives `false` and the post. A value already set by the code
  that created the post is kept.

See [Hooks](../developers/hooks.md) and
[Data reference](../developers/data-reference.md).

---

**Related:** [Automatic display](../show-the-date/automatic-display.md) ·
[Lock the modified date](lock-modified-date.md) ·
[Shortcodes](../show-the-date/shortcodes.md)
