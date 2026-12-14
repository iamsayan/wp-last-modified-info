# The Misc. tab

> [!TIP]
> **In short:** the **Misc.** tab holds options that do not fit elsewhere:
> the admin bar, extra info on the Plugins screen, post sorting, locking new
> posts, replacing the theme's published date, the custom field format,
> custom CSS and what happens to your data when you delete the plugin.

## Open the tab

1. Go to **Settings → WP Last Modified Info**.
2. Open the **Misc.** tab. The box is titled **Miscellaneous Options**.
3. Change the fields you need, then click **Save Settings**.

## All fields at a glance

| Field | Choices | Default |
|---|---|---|
| **Show Modified Info on Admin Bar** | On / off | Off |
| **Hide Plugins Last Modified Info** | On / off | Off (the info is shown) |
| **Default Admin Post Sorting Order** | **Default Order**, **Modified Post First**, **Modified Post Last** | **Default Order** |
| **Default Frontend Post Sorting Order** | **Default Order**, **Modified Post First**, **Modified Post Last** | **Default Order** |
| **Lock Modified Date of New Posts** | On / off | Off |
| **Post Date Time Change or Removal** | **Disable**, **Convert to Modified Date**, **Hide from Search Engines** | **Disable** |
| **Custom Field Date Time Format** | Any date format | Your site's date and time format |
| **Custom CSS Code (if required)** | CSS | Empty |
| **Delete Plugin Data upon Uninstallation** | On / off | Off |

## Field details

### Show Modified Info on Admin Bar

Shows when the post was last updated in the black admin bar at the top of
your site, for example "Updated 3 days ago". Hover over it to see the full
date, time and the user who changed it.

- It appears on single posts and pages on your site, not in the dashboard.
- Only users who can publish posts see it.
- If you can edit the post and it has revisions, it links to the latest
  revision.

**Default:** off. See
[Admin bar and dashboard](../editor/admin-bar-and-dashboard.md).

### Hide Plugins Last Modified Info

On the **Plugins** screen, the plugin adds details from WordPress.org under
each plugin: when it was last updated, its rating, the number of reviews,
the WordPress version it requires and the version it was tested up to.

Turn this option on to hide those details and stop fetching them.

**Default:** off, so the details are shown. See
[Plugins screen info](../more-features/plugins-screen-info.md).

### Default Admin Post Sorting Order

The order of the post lists in the dashboard (**Posts → All Posts** and
similar screens), when you have not clicked a column to sort.

| Choice | Order |
|---|---|
| **Default Order** | WordPress's normal order. |
| **Modified Post First** | By modified date, most recently changed first. |
| **Modified Post Last** | By modified date, least recently changed first. |

**Default:** **Default Order**.

### Default Frontend Post Sorting Order

The same choices, for your site. It applies to your blog's latest posts page
and to category and tag pages.

**Example:** with **Modified Post First**, a post you rewrote today moves to
the top of your blog page, even if you first published it a year ago.

**Default:** **Default Order**. See [Post sorting](../seo/post-sorting.md).

### Lock Modified Date of New Posts

Checks **Lock Modified Date** on every new post, page and custom post when it
is created. Small changes after publishing, such as a new tag or a typo fix,
then do not change the modified date.

- The modified date is set when the post is published.
- You can uncheck the lock on each post.
- Existing posts are not changed. To lock them, use **Check All** on the
  [Tools tab](tools-tab.md).

**Default:** off. See [Lock the modified date](../editor/lock-modified-date.md).

### Post Date Time Change or Removal

Changes the published date your theme shows to visitors.

| Choice | What happens on your site |
|---|---|
| **Disable** | Nothing changes. |
| **Convert to Modified Date** | Where your theme prints the published date or time, visitors see the modified date or time instead. |
| **Hide from Search Engines** | The dates your theme prints with the standard WordPress date functions are removed, both published and modified. If a schema mode is active on the [Schema tab](schema-tab.md), the `datePublished` markup in the page is removed too. |

The dashboard is not affected.

The screen gives this advice: if you see an empty icon or label where the
date was, hide it with **Custom CSS Code (if required)**. It also says:
"Please disable schema if you are using this option."

**Default:** **Disable**. See
[Replace the published date](../show-the-date/replace-published-date.md).

### Custom Field Date Time Format

The format of the `wp_last_modified_info`
[custom field](../getting-started/glossary.md#custom-field). Page builders
and themes can show this field, for example with Divi Dynamic Content or
Elementor.

Use the [WordPress date format letters](https://wordpress.org/documentation/article/customize-date-and-time-format/).
Use your site's date format alone (for example `F j, Y`) to show the date
without the time. The format applies to all posts at once, including older
ones. If it contains characters that are not allowed, the default is used.

**Default:** your site's date format, `@`, then your site's time format, for
example "March 4, 2026 @ 9:30 am". See
[Page builders and the custom field](../more-features/page-builders-and-custom-field.md).

### Custom CSS Code (if required)

CSS rules to style the plugin's output on your site. Do not add
`<style></style>` tags; the plugin adds them. Any HTML tags you type are
removed when you save.

**Example:** make the info smaller and grey.

```css
.post-modified-info {
	font-size: 14px;
	color: #666;
}
```

**Default:** empty. See [Styling](../show-the-date/styling.md).

### Delete Plugin Data upon Uninstallation

When on, deleting the plugin from the **Plugins** screen also deletes its
settings and the data it stored on your posts and users.

> [!CAUTION]
> With this on, deleting the plugin removes every setting and the
> **Lock Modified Date** and **Hide on Frontend** choices of all your posts.
> This cannot be undone. Your posts' modified dates themselves stay as they
> are. Deactivating the plugin does not delete this data.

**Default:** off, so your data is kept if you delete the plugin. The full
list of what is deleted is in the
[data reference](../developers/data-reference.md#what-uninstall-deletes).

## Common questions

<details>
<summary>What is the difference between "Convert to Modified Date" and the "Replace Published Date" display method?</summary>

**Convert to Modified Date** changes the date your theme prints, and keeps
the theme's own wording. The **Replace Published Date** method on the
[Posts tab](posts-tab.md) swaps the theme's date element for the plugin's
HTML template. See
[Replace the published date](../show-the-date/replace-published-date.md).

</details>

---

**Related:** [Lock the modified date](../editor/lock-modified-date.md) ·
[Replace the published date](../show-the-date/replace-published-date.md) ·
[Post sorting](../seo/post-sorting.md) · [Settings overview](overview.md)
