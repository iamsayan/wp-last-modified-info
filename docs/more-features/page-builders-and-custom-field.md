# Page builders and the custom field

> [!TIP]
> **In short:** the plugin gives every post a
> [custom field](../getting-started/glossary.md#custom-field) named
> `wp_last_modified_info` that holds the formatted modified date. Page
> builders such as Divi, and many themes, can show a custom field anywhere in
> a layout. Set how the date looks with **Custom Field Date Time Format** on
> the **Display** tab.

A custom field is an extra piece of information stored with a post. Page
builders often let you insert a custom field into a text module, which makes
it the easiest way to show the modified date in a builder that has no special
support for this plugin.

## Show the date in Divi

1. Open a post, page or Theme Builder template in the Divi Builder.
2. Add or edit a **Text** module (or any module with a text field).
3. Open Divi's **Dynamic Content** options for the text field.
4. Choose **Custom Field**.
5. Select or enter `wp_last_modified_info` as the field.
6. Optionally add text before it, such as "Last updated: ".
7. Save.

The exact labels can differ between Divi versions; see Divi's own help for
Dynamic Content if a step looks different.

The module now shows the post's modified date, for example
"March 3, 2026 @ 10:15 am".

## Show the date in other builders and themes

Any tool that can display a post's custom field can show
`wp_last_modified_info`. Look for an option such as "custom field",
"post meta" or "dynamic data" and enter the name `wp_last_modified_info`.

- **Elementor Pro:** you can use its custom field dynamic tag, but the
  plugin's own dynamic tags give you more control. See
  [Elementor](elementor.md).
- **Block editor and block themes:** use the [blocks](../show-the-date/blocks.md)
  instead.
- **Theme files (PHP):** a developer can print the field with
  `get_post_meta()`:

  ```php
  <?php echo esc_html( get_post_meta( get_the_ID(), 'wp_last_modified_info', true ) ); ?>
  ```

  The [template tags](../show-the-date/template-tags.md) are usually a better
  fit for themes.

## Change the date format

1. Go to **Settings → WP Last Modified Info**.
2. Open the **Display** tab.
3. Find **Custom Field Date Time Format** in the **Theme and Page Builders**
   section.
4. Type a format. Use the letters from
   [Customize date and time format](https://wordpress.org/documentation/article/customize-date-and-time-format/)
   on WordPress.org (the **Learn more** link next to the field).
5. Click **Save Changes**.

The screen describes the field like this: "Format of the
wp_last_modified_info custom field, which page builders and themes can show
(for example with Divi Dynamic Content or Elementor). Use [your date format]
to show the date only. Applies to all posts at once."

- **Default:** your site's **Date Format** and **Time Format** from
  **Settings → General**, joined with `@`. With the WordPress defaults, that is
  `F j, Y @ g:i a`, which prints "March 3, 2026 @ 10:15 am".
- The change applies to **all posts at once**, including old ones. You do not
  need to re-save your posts.
- If the format contains characters that are not allowed in a date format,
  the default is used.

### Format examples

| Format | Example output |
|---|---|
| `F j, Y` | March 3, 2026 (date only) |
| `j M Y` | 3 Mar 2026 |
| `d/m/Y` | 03/03/2026 |
| `F j, Y \a\t g:i a` | March 3, 2026 at 10:15 am |
| `Y-m-d H:i` | 2026-03-03 10:15 |

`\a\t` prints the word "at". A backslash before a letter prints that letter as
it is.

## How it works

- The field always shows the post's current modified date. When the
  [modified date is locked](../editor/lock-modified-date.md), the field shows
  the locked date.
- The plugin formats the date whenever the field is read, with the current
  **Custom Field Date Time Format**. That is why a format change applies to
  every post at once.
- It works for every post type, including pages and products. WooCommerce
  orders, refunds and subscriptions are left out.
- **Show Info on Frontend** and **Hide Modified Info on Frontend** do not
  affect the field. If a builder shows it, it is shown.

> [!NOTE]
> Because its name does not start with an underscore, the field can appear in
> the editor's **Custom Fields** panel. Editing it there has no effect: the
> plugin always returns the formatted modified date.

## Common questions

<details>
<summary>How do I show only the date, without the time?</summary>

Set **Custom Field Date Time Format** to a date-only format, such as `F j, Y`,
and save. All posts change at once.

</details>

<details>
<summary>I changed the format but the page still shows the old one. Why?</summary>

Clear your page cache and your page builder's cache, if it has one. If a tool
reads the database directly instead of asking WordPress for the field, it
sees the value stored the last time the post was saved. Update the post once
to refresh that stored value.

</details>

<details>
<summary>Divi doesn't list wp_last_modified_info. What can I do?</summary>

Update the post once. Saving stores the field in the database, which helps
builders that list only the fields they find there. If your Divi version lets
you enter a field name by hand, type `wp_last_modified_info`.

</details>

<details>
<summary>Can the field show "3 days ago"?</summary>

No. The field always holds a calendar date in the format you set. For
"3 days ago" text, use the [shortcode](../show-the-date/shortcodes.md) or the
Elementor **Last Modified Time** tag with **Human Readable**.

</details>

## Technical details

- Meta key: `wp_last_modified_info`. The plugin stores it on `save_post` and
  formats it on read through the `get_post_metadata` filter.
- Option key of the format: `lmt_custom_field_format`. Developers can change
  the format with the `wplmi/custom_field_date_time_format` filter and the
  left-out post types with `wplmi/exclude_post_types`. See
  [Hooks](../developers/hooks.md).
- **Reset All Settings** on the **Tools** tab keeps the stored values.
  Uninstalling with **Delete Data on Uninstall** checked
  deletes them.

---

**Related:** [Elementor](elementor.md) · [Display tab](../settings/display-tab.md) ·
[Template tags](../show-the-date/template-tags.md)
