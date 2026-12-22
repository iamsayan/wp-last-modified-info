# The Template Tags tab

> [!TIP]
> **In short:** the **Template Tags** tab sets the date format, author and
> HTML template for the theme function `the_last_modified_info()`, the
> `[lmt-template-tags]` shortcode and the **Modified Date Template** block.
> It does not change the info the **Display** tab adds to your posts.

A [template tag](../getting-started/glossary.md#template-tag) is a small PHP
function you place in your theme's files. This tab decides what it prints.
For how to add it to a theme, read
[Template tags](../show-the-date/template-tags.md).

## Open the tab

1. Go to **Settings → WP Last Modified Info**.
2. Open the **Template Tags** tab.
3. Change the fields you need, then click **Save Changes** in the save bar
   at the bottom of the window.

At the top of the tab, the **Preview** box shows what the template tags
print on your most recently updated post, with your saved settings. See
[The preview](overview.md#the-preview).

> [!NOTE]
> You don't have to save the settings first. Until you save them, the
> template tag, the `[lmt-template-tags]` shortcode and the
> **Modified Date Template** block use the default template and options shown
> on this tab.

## All fields at a glance

| Section | Field | Choices | Default |
|---|---|---|---|
| **Date and Author** | **Date Style** | **Traditional Format**, **Human Readable Format** | **Traditional Format** |
| | **Date Time Format** | Any date format | Your site's date format |
| | **Author to Show** | **Last Modified Author**, **Custom Author** | **Last Modified Author** |
| | **Custom Author** | Users who can write posts | None chosen |
| **HTML Template** | **HTML Template** | HTML | "Last Updated on … by …" |

## Date and Author

Used by `the_last_modified_info()`, the `[lmt-template-tags]` shortcode and
the **Modified Date Template** block. The **Display** tab has its own
settings.

### Date Style

- **Traditional Format** shows a date, such as "December 14, 2026".
- **Human Readable Format** shows the time since the change, such as
  "3 days". It does not add "ago"; put that word in the template.

**Default:** **Traditional Format**.

### Date Time Format

The date format of the template tags only. The info added to your posts uses
**Date Time Format** on the [Display tab](display-tab.md#date-time-format).

It uses the
[WordPress date format letters](https://wordpress.org/documentation/article/customize-date-and-time-format/),
for example `F j, Y`. Only shows when **Date Style** is
**Traditional Format**. If the format contains characters that are not
allowed, your site's date format is used.

**Default:** your site's date format from **Settings → General**.

### Author to Show

Which name `%author_name%` prints: the user who last edited each post, or
the same author on every post.

- **Last Modified Author** shows the user who last saved the post, or the
  post's author if none is recorded.
- **Custom Author** shows the same user on every post.

**Default:** **Last Modified Author**.

### Custom Author

The author shown on every post. Only shows when **Author to Show** is
**Custom Author**. The list contains the users who can write posts (authors, editors, administrators and similar roles), plus the user already chosen.

**Default:** none chosen. Until you save one, the last modified author is
shown.

## HTML Template

The markup the template tags print.

### HTML Template

The text and HTML the template tag prints, with
[placeholders](../getting-started/glossary.md#placeholder) such as
`%post_modified%`. The screen lists `%author_name%`, `%author_url%`,
`%author_email%`, `%author_archive%`, `%post_published%`, `%post_link%` and
`%post_modified%`. Click one to insert it at the cursor. See
[The HTML template](../show-the-date/html-template.md) for all of them.

The default template is the same as on the **Display** tab:

```html
<p class="post-modified-info">Last Updated on %post_modified% by <a href="%author_url%" target="_blank" class="last-modified-author">%author_name%</a></p>
```

If you save this box empty, the template tag uses the default template again.

## How it differs from the Display tab

The template tag only uses the settings on this tab. It ignores these
**Display** tab settings:

- **Show Info on Frontend**
- **Published & Modified Time Gap**
- **Post Types**
- The per-post **Hide on Frontend** option

So the template tag shows the info wherever your theme calls it.

## Common questions

<details>
<summary>Can I print only the date with the template tag?</summary>

Yes. Use `the_last_modified_info( false, true )` in your theme, or
`[lmt-template-tags only_date="true"]`. See
[Template tags](../show-the-date/template-tags.md).

</details>

<details>
<summary>Does the Schema tab affect the template tag?</summary>

Yes, in one case. With **Inline Mode (MicroData)**, the date in the template
tag's output is marked up for search engines, except on archive pages.
See [the Schema tab](schema-tab.md).

</details>

---

**Related:** [Template tags](../show-the-date/template-tags.md) ·
[Blocks](../show-the-date/blocks.md) ·
[PHP functions](../developers/php-functions.md) ·
[The Display tab](display-tab.md)
