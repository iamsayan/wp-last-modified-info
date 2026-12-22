# The Editor & Admin tab

> [!TIP]
> **In short:** the **Editor & Admin** tab sets how the modified date
> behaves while you edit posts and where it appears in the WordPress admin:
> locking new posts, the admin bar, the order of post lists, the info on the
> Plugins screen and what happens to your data when you delete the plugin.

Settings that change what visitors see, such as the theme's published date,
the order of posts on your site, the custom field format and custom CSS, are
on the [Display tab](display-tab.md).

## Open the tab

1. Go to **Settings → WP Last Modified Info**.
2. Open the **Editor & Admin** tab.
3. Change the fields you need, then click **Save Changes** in the save bar
   at the bottom of the window.

## All fields at a glance

| Section | Field | Choices | Default |
|---|---|---|---|
| **Editing** | **Lock Modified Date of New Posts** | On / off | Off |
| **Admin Screens** | **Show on Admin Bar** | On / off | Off |
| | **Admin Post Order** | **Default Order**, **Modified Post First**, **Modified Post Last** | **Default Order** |
| | **Hide Info on Plugins Screen** | On / off | Off (the info is shown) |
| **Plugin Data** | **Delete Data on Uninstall** | On / off | Off |

## Editing

How the modified date behaves when posts are edited.

### Lock Modified Date of New Posts

Checks **Lock Modified Date** on every new post, page and custom post when it
is created (every post type with an admin screen, also private ones, and
WooCommerce products and variations). Small changes after publishing, such as a category, a tag or a
typo fix, then do not change the modified date.

- The modified date is set when the post is published.
- You can uncheck the lock on each post.
- Existing posts are not changed. To lock them, use **Check All** on the
  [Tools tab](tools-tab.md).

**Default:** off. See [Lock the modified date](../editor/lock-modified-date.md).

## Admin Screens

Where the modified date appears in the WordPress admin.

### Show on Admin Bar

Shows the last modified date in the black admin bar at the top of your site
when you view a post, for example "Updated 3 days ago". Hover over it to see
the full date, time and the user who changed it.

- It appears on single posts and pages on your site, not in the dashboard.
- Only users who can publish posts see it.
- If you can edit the post and it has revisions, it links to the latest
  revision.

**Default:** off. See
[Admin bar and dashboard](../editor/admin-bar-and-dashboard.md).

### Admin Post Order

The order of the post lists in the admin (**Posts → All Posts** and similar
screens), when you have not clicked a column to sort.

| Choice | Order |
|---|---|
| **Default Order** | WordPress's normal order. |
| **Modified Post First** | By modified date, most recently changed first. |
| **Modified Post Last** | By modified date, least recently changed first. |

**Default:** **Default Order**. See [Post sorting](../seo/post-sorting.md).
The order of posts on your site is set with **Frontend Post Order** on the
[Display tab](display-tab.md#frontend-post-order).

### Hide Info on Plugins Screen

On the **Plugins** screen, the plugin adds details from WordPress.org under
each plugin: when it was last updated, its rating, the number of reviews,
the WordPress version it requires and the version it was tested up to.

Turn this option on to hide those details and stop fetching them.

**Default:** off, so the details are shown. See
[Plugins screen info](../more-features/plugins-screen-info.md).

## Plugin Data

What happens to the plugin's data when you delete the plugin.

### Delete Data on Uninstall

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
<summary>Where did the Misc. tab go?</summary>

Its settings were split in version 1.9.8. **Theme's Published Date**,
**Frontend Post Order**, **Custom Field Date Time Format** and
**Custom CSS** are on the [Display tab](display-tab.md). The rest is on this
tab. Your saved settings did not change.

</details>

---

**Related:** [Lock the modified date](../editor/lock-modified-date.md) ·
[Admin bar and dashboard](../editor/admin-bar-and-dashboard.md) ·
[Post sorting](../seo/post-sorting.md) · [Settings overview](overview.md)
