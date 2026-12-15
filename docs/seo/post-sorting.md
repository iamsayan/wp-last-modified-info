# Post sorting

> [!TIP]
> **In short:** Two settings change the order of your posts by modified date: one
> for your site (home page, category and tag pages) and one for the post lists in
> your dashboard. Use them to put recently updated content first.

By default WordPress lists posts by **published date**, newest first. If you
update old posts often, you may want recently **updated** posts to come first
instead. **Frontend Post Order** is on the **Display** tab, and
**Admin Post Order** is on the **Editor & Admin** tab.

## Change the order on your site

1. Go to **Settings → WP Last Modified Info**.
2. Open the **Display** tab. The setting is in the
   **Theme and Page Builders** section.
3. Choose an option in **Frontend Post Order**.
4. Click **Save Changes**.
5. Clear your cache plugin's cache, if you use one.

### Where it applies

- the blog home page (the page that lists your latest posts);
- category archives;
- tag archives.

It does not change:

- search results, author archives, date archives, or archives of custom post
  types and custom taxonomies;
- lists made by widgets, shortcodes or blocks that run their own query, such as
  the [Recently Updated Posts](../show-the-date/recently-updated-posts.md) list;
- any list in the dashboard.

## Change the order in the dashboard

1. Go to **Settings → WP Last Modified Info**.
2. Open the **Editor & Admin** tab. The setting is in the
   **Admin Screens** section.
3. Choose an option in **Admin Post Order**.
4. Click **Save Changes**.

### Where it applies

The setting applies to the post lists in the dashboard: **Posts → All Posts**,
**Pages → All Pages** and the lists of custom post types (for example
WooCommerce products).

When you click a column heading to sort the list yourself, your click wins. The
setting only decides the order the list opens with.

You can also sort any list by modified date at any time by clicking the
**Last Modified** column heading. See [Admin columns](../editor/admin-columns.md).

## The choices

Both settings have the same three choices:

| Choice | What it does |
| --- | --- |
| **Default Order** | The plugin doesn't change the order. This is the default. |
| **Modified Post First** | Sorts by modified date, the most recently modified post first. |
| **Modified Post Last** | Sorts by modified date, the least recently modified post first. |

Real-world example: you choose **Modified Post First** for the frontend. You
update a two-year-old guide today. It now appears at the top of your blog home
page and of its category page, above posts you published last week.

> [!NOTE]
> **Modified Post Last** doesn't go back to the published-date order. It still
> sorts by modified date, from the oldest change to the newest. Choose
> **Default Order** to get WordPress's normal order back.

> [!TIP]
> Locked posts keep their modified date, so small edits don't push them to the
> top. See [Lock the modified date](../editor/lock-modified-date.md).

## Multisite

On a multisite network, each site has its own settings. Set the sorting order on
each site where you want it.

Until a site's plugin settings are saved for the first time, both settings act
as **Default Order**. This matters on a network-activated plugin: new sites keep
WordPress's normal order until someone saves the plugin settings there.

## Common questions

<details>
<summary>My home page still shows the old order. Why?</summary>

Check these points:

- Does your home page list your latest posts? If it is a static page built with
  blocks or a page builder, its post lists are not changed.
- Clear your cache plugin's cache.
- Some themes build the home page with their own lists, not with WordPress's
  main list. The setting can't change those.

</details>

<details>
<summary>Can I sort only one category by modified date?</summary>

Not from the settings screen. The setting applies to the blog home page and all
category and tag archives together.

</details>

<details>
<summary>Do sticky posts stay at the top?</summary>

The plugin only changes the sort order. It does not change how WordPress
handles sticky posts.

</details>

## Technical details

- Settings: `lmt_default_sort_order` (frontend) and
  `lmt_admin_default_sort_order` (admin). Values: `default`, `modified`
  (**Modified Post First**, `orderby=modified`, `order=desc`) and `published`
  (**Modified Post Last**, `orderby=modified`, `order=asc`). An unsaved value
  means `default`.
- Both run on `pre_get_posts` and change only the main query.
- Frontend: only when `is_home()`, `is_category()` or `is_tag()` is true, and
  never in the admin.
- Admin: only on `edit.php`, and only when the request has no `orderby`
  argument.

---

**Related:** [Display tab](../settings/display-tab.md) ·
[Editor & Admin tab](../settings/editor-admin-tab.md) ·
[Admin columns](../editor/admin-columns.md) ·
[Recently updated posts](../show-the-date/recently-updated-posts.md)
