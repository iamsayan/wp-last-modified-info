# Lock the modified date

> [!TIP]
> **In short:** Locking a post keeps its modified date as it is when you save the
> post again. Use it when you make small changes (a typo, a tag, a category) that
> visitors and search engines don't need to see as an "update".

Every time you save a post, WordPress sets its **modified date** to the current
time. Even fixing one comma makes the post look "updated". **Lock Modified Date**
stops that for one post, for all new posts, or for all existing posts at once.

## Lock one post in the block editor

1. Open the post in the editor.
2. In the **Post** sidebar, click the date next to **Modified**.
3. Check **Lock Modified Date**. Its help text reads "Prevents post modified
   date changes."
4. Save the post.

A lock icon now appears next to the **Modified** label.

## Lock one post in the classic editor

1. Open the post in the classic editor.
2. In the **Publish** box, click **Edit** next to **Updated on:**.
3. Check **Lock Modified Date**.
4. Click **OK**, then **Update**.

## Lock one post with Quick Edit

1. Go to **Posts → All Posts** (or the list for another post type).
2. Hover over the post and click **Quick Edit**.
3. Check **Lock Modified Date** next to the **Modified** fields.
4. Click **Update**.

To lock or unlock many posts at once, use [Bulk edit](bulk-edit.md) and choose
**Lock Modified Date** or **Un-Lock Modified Date** under **Update Status**.

To unlock a post, uncheck **Lock Modified Date** in the same place and save.

> [!NOTE]
> The lock controls are not shown on brand-new posts that were never saved, or
> on scheduled posts. Save the post as a draft first. Scheduled posts can be
> locked once they are published.

## Lock all new posts automatically

Use this if you want every new post to start locked.

1. Go to **Settings → WP Last Modified Info**.
2. Open the **Editor & Admin** tab.
3. Check **Lock Modified Date of New Posts**.
4. Click **Save Changes**.

What this does:

- Every new post, page and custom post starts with **Lock Modified Date**
  checked. This covers every post type with an admin screen (also private
  ones) and WooCommerce products and variations, but not media, patterns,
  navigation menus or templates.
- While it is a draft, saving it keeps the locked date. When you publish the
  post, it gets the published date as its modified date, as any new post does.
- Later small changes don't change the modified date.
- You can still uncheck the lock on any post.
- Existing posts are not changed. Use the tool below for those.

Default: off.

> [!TIP]
> When a locked post gets a real content update, uncheck **Lock Modified Date**
> before you save (and check it again afterwards). Or keep it locked and set the
> date by hand; see [Change the modified date](change-modified-date.md).

## Lock or unlock all existing posts

> [!CAUTION]
> This changes the lock setting of every post, page and custom post on your
> site in one go. It cannot be undone with one click. If some posts should stay
> unlocked, use [Bulk edit](bulk-edit.md) instead.

1. Go to **Settings → WP Last Modified Info**.
2. Open the **Tools** tab.
3. Find the **Lock Modified Date** section.
4. Click **Check All** to lock all posts, or **Un-Check All** to unlock them.
5. Read the confirmation message and confirm.

When it is done you see "Success! Requested Action processed successfully."

The tool covers:

- all post types with an admin screen (public ones and private ones such as some plugins' records), including WooCommerce products and variations, but not media, patterns, navigation menus, templates or orders;
- posts with the status published, draft, pending, scheduled or private.

Posts in the trash are not changed. The modified dates themselves are not
changed either; only the lock setting is.

Only users who can manage the site settings (administrators) can use this tool.
See also the [Tools tab](../settings/tools-tab.md).

## Find all locked posts

On the post list screen (for example **Posts → All Posts**), a **Lock Modified**
link appears above the list, next to **All**, **Published** and the other
views. The number in brackets is the number of locked posts. Click it to see
only the locked posts.

The link appears only when at least one post of that type is locked. Locked
posts also show a lock icon in the **Last Modified** column. See
[Admin columns](admin-columns.md).

## What locking does

When a locked post is saved, the plugin keeps its saved modified date. This
applies to saves from:

- the block editor;
- the classic editor;
- Quick Edit and core bulk edit actions (such as changing a category for many
  posts);
- the REST API, which apps and other tools use.

A locked post is never given a modified date earlier than its published date.
If a post was locked while it was still a draft, it gets the published date
when you publish it.

## What locking does not stop

Locking stops **automatic** changes. It does not stop you from setting a date on
purpose:

- Picking a date in the classic editor or Quick Edit still works on a locked
  post.
- In the block editor, the calendar is hidden while the post is locked. Uncheck
  the lock, pick a date, check the lock again, then save.
- Setting a date with [Bulk edit](bulk-edit.md) changes locked posts too.
- An app that sends a new `modified` date through the REST API can still change
  it.

The lock also has no effect on scheduled posts. The plugin leaves their dates
to WordPress.

## WooCommerce products

WooCommerce changes products in the background, for example when an order
changes the stock or when a new review updates the rating. Such changes would
normally give the product a new modified date.

The plugin restores the product's saved modified date after these changes. This
covers variations too, and works with and without WooCommerce's
High-Performance Order Storage (HPOS). See
[WooCommerce](../more-features/woocommerce.md) for the details.

## SEO plugins

Some SEO plugins have their own "lock" option. To avoid two locks that disagree,
the plugin turns off the lock option of Rank Math and the matching option of
All in One SEO. It passes its own lock setting to All in One SEO. See
[SEO plugins](../seo/seo-plugins.md).

## Common questions

<details>
<summary>Does locking change the published date?</summary>

No. Locking only affects the modified date.

</details>

<details>
<summary>Does locking hide the date on my site?</summary>

No. The date is still shown. Use **Hide on Frontend** to stop the automatic
display on one post. See [Hide on frontend](hide-on-frontend.md).

</details>

<details>
<summary>I locked a post, and the date still changed. Why?</summary>

Check these points:

- Was the date set by hand, with bulk edit or through the REST API? Those
  changes are allowed on locked posts.
- Is the post scheduled? The lock has no effect on scheduled posts.
- Was the lock saved? Look for the lock icon in the **Last Modified** column.

</details>

<details>
<summary>Will my sitemap show the old date for a locked post?</summary>

The plugin keeps the date in the post's normal WordPress modified date. Sitemaps
and other tools that read that date see the locked date. See
[SEO plugins](../seo/seo-plugins.md).

</details>

<details>
<summary>Do "Check All" and "Lock Modified Date of New Posts" use the same post types as the Display tab?</summary>

No. Both cover every post type with an admin screen (also private ones) and
WooCommerce products and variations, but not media, patterns, navigation menus
or templates, whatever you selected in **Post Types** on the
[Display tab](../settings/display-tab.md).

</details>

## Technical details

- The lock is stored in the `_lmt_disableupdate` post meta (`yes` or `no`).
- The **Lock Modified Date of New Posts** setting is `lmt_lock_new_posts`. It
  adds the meta when the post is created (on `wp_insert_post`). Developers can
  skip posts with the `wplmi/lock_new_post` filter, which receives `true` and
  the post.
- The **Lock Modified** view uses the `update_locked=1` query argument. The
  `wplmi/show_filter_link` filter can hide the link per post type.
- The REST API accepts `meta._lmt_disableupdate`. See
  [the developer REST API page](../developers/rest-api.md).

```php
// Don't lock new pages automatically.
add_filter( 'wplmi/lock_new_post', function ( $lock, $post ) {
	return 'page' === $post->post_type ? false : $lock;
}, 10, 2 );
```

---

**Related:** [Change the modified date](change-modified-date.md) ·
[Bulk edit](bulk-edit.md) · [Editor & Admin tab](../settings/editor-admin-tab.md) ·
[Tools tab](../settings/tools-tab.md)
