# Admin columns

> [!TIP]
> **In short:** The plugin adds a **Last Modified** column to your post lists in
> the dashboard and a **Last Updated** column to the Users screen. You can see at
> a glance what changed, who changed it, which posts are locked, and sort by it.

These columns are only visible to logged-in users in the WordPress dashboard.
Visitors never see them.

## The Last Modified column

Go to **Posts → All Posts**, **Pages → All Pages** or the list of any other post
type. The **Last Modified** column shows for each post:

- **The modified date and time**, for example `2024/03/18 at 4:05 pm`.
- **by** and the name of the user who last modified the post, in bold.
- **A lock icon** when [Lock Modified Date](lock-modified-date.md) is checked.
  Hover over it to read "Modified date time update is disabled."

The lock icon is not shown on scheduled posts, because the lock does not apply
to them.

The column appears on the list screens of all post types, including products and
other custom post types. It does not depend on the post types you selected on
the **Posts** tab.

### Sort by modified date

Click the **Last Modified** column heading to sort the list by modified date.
Click it again to reverse the order.

To make the list open sorted by modified date every time, use
**Default Admin Post Sorting Order**. See
[Post sorting](../seo/post-sorting.md#change-the-order-in-the-dashboard).

### Show or hide the column

1. On the post list, click **Screen Options** at the top right.
2. Check or uncheck **Last Modified**.

This choice is saved for your user account only.

### Column width

The column takes 10% of the table width, about as wide as the **Author** column.
This leaves room for the post title, even when SEO plugins add their own
columns. A developer can change the width with a filter (see
[Technical details](#technical-details)).

## Quick Edit and bulk edit

The **Last Modified** column also powers the plugin's fields in **Quick Edit**
and **Bulk actions → Edit**:

- [Change the modified date with Quick Edit](change-modified-date.md#change-the-date-with-quick-edit)
- [Bulk edit](bulk-edit.md)

## The Lock Modified view

Above the post list, next to **All**, **Published**, **Drafts** and the other
views, the plugin adds a **Lock Modified** link. The number in brackets is the
number of locked posts of that type, counted like **All**: private posts of
other users are counted only if you can read them.

Click **Lock Modified** to see only the locked posts. This is handy before you
make a real content update, to check which posts won't get a new date.

Good to know:

- The link only appears when at least one post of that type is locked.
- It appears on the lists of public post types (posts, pages, products and
  similar).
- The count includes all statuses listed under **All**: published, drafts,
  pending, scheduled and private posts. Posts in the trash are not counted.

## The Last Updated column on the Users screen

Go to **Users → All Users**. The **Last Updated** column shows when each user's
profile was last updated: the date on one line and the time on the next. It uses
the date and time formats from **Settings → General**.

- The date is recorded whenever the user's profile is saved, by the user or by
  an administrator.
- **Never** means the profile has not been saved since the plugin was
  activated.
- Click the column heading to sort users by this date. Users shown as **Never**
  stay in the list.

## Common questions

<details>
<summary>The column shows the wrong person as the last editor. Why?</summary>

The name comes from WordPress's record of the last user who saved the post.
Older posts saved in the block editor with plugin versions before 1.9.7 may show
an earlier editor. Saving the post again updates the name.

</details>

<details>
<summary>Can I change the date format of the column?</summary>

Not from the settings screen. The format is translatable, so it follows your
site language. A developer can change it with a filter (see below).

</details>

<details>
<summary>Why don't I see the Lock Modified link?</summary>

No post of that type is locked yet. Lock a post and reload the list.

</details>

## Technical details

Filters for developers (all are listed in [Hooks](../developers/hooks.md)):

| Filter | What it changes | Default |
| --- | --- | --- |
| `wplmi/admin_column_post_types` | Arguments passed to `get_post_types()` to pick the post types that get the column | `[]` (all post types) |
| `wplmi/admin_column_width` | Column width (a number with `%`, `px`, `em`, `rem` or `ch`) | `10%` |
| `wplmi/admin_column_date_format` | Date part of the column | `Y/m/d` |
| `wplmi/admin_column_time_format` | Time part of the column | `g:i a` |
| `wplmi/admin_column_text_placeholder` | How date and time are joined | `%1$s at %2$s` |
| `wplmi/admin_column_datetime_format` | One full format; when used, it replaces the three filters above | Site date format + ` \a\t ` + site time format |
| `wplmi/show_filter_link` | Show the **Lock Modified** view link (receives the post type) | `true` |
| `wplmi/user_column_datetime_format` | Format of the Users column | Site date format, line break, site time format |

```php
// Make the Last Modified column wider.
add_filter( 'wplmi/admin_column_width', function () {
	return '14%';
} );
```

- The Users column reads the `profile_last_modified` user meta, saved on the
  `profile_update` action.
- The column name (key) is `lastmodified`; it sorts by the post's `modified`
  field.

---

**Related:** [Lock the modified date](lock-modified-date.md) ·
[Bulk edit](bulk-edit.md) · [Post sorting](../seo/post-sorting.md) ·
[Admin bar and dashboard](admin-bar-and-dashboard.md)
