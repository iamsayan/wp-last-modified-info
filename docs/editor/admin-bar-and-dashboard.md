# Admin bar and dashboard

> [!TIP]
> **In short:** While you are logged in, the plugin can show when a post was last
> updated in the black admin bar at the top of your site. It also adds a
> **Last Updated** box to your dashboard home and shows the modified date in the
> "post updated" message after you save.

None of these are seen by visitors. They are for you and your team.

## Show the modified info on the admin bar

The **admin bar** (or toolbar) is the dark bar at the top of your site that
logged-in users see.

### Turn it on

1. Go to **Settings → WP Last Modified Info**.
2. Open the **Editor & Admin** tab.
3. Check **Show on Admin Bar**.
4. Click **Save Changes**.

Default: off.

### What you see

Open any single post or page on your site while logged in. On the right side of
the admin bar you see, for example:

- **Updated 3 hours ago**, or
- **Updated on Mar 18 at 4:05 pm**, when the modified date is in the future or
  earlier than the published date.

Hover over it to see a longer text, for example: "This Post was last updated on
March 18, 2024 at 4:05 pm by Jane Doe".

If you can edit the post and it has revisions, the item is a link. It opens the
post's latest revision in a new tab, so you can compare what changed.

### Who sees it

- Only logged-in users who can publish posts (by default: authors, editors and
  administrators).
- Only on single posts, pages and other single items on your site. It is not
  shown on the home page list, archives or inside the dashboard.
- It works for every post type. It doesn't depend on the post types selected on
  the **Display** tab.

## The Last Updated dashboard widget

A **widget** here is a box on the dashboard home screen (**Dashboard → Home**).
The plugin adds one called **Last Updated**.

### What it shows

Under the heading **Recently Updated**, the widget lists your most recently
modified published posts, newest first. Each line shows when the post was
modified and its title:

- **Today** and the time, for posts modified today;
- **Yesterday** and the time;
- a short date such as **Mar 5th** and the time, for older changes this year;
- a date with the year, such as **Dec 2nd 2023**, for earlier years.

Click a title to edit the post. Users who can't edit the post get a link to view
it instead.

If no published post exists, the widget says **No modified posts yet!**

> [!NOTE]
> The widget lists blog posts only (the **Posts** post type). Pages and custom
> post types are not included.

### Change the number of posts

1. On **Dashboard → Home**, hover over the **Last Updated** widget title.
2. Click **Configure**.
3. Enter a number in **Number of Posts to Display**. Use a number from 3 to 100.
   Leave it empty for the default.
4. Click the save button under the field.

Default: 5 posts. Numbers outside the range are changed to the nearest allowed
value (3 or 100).

This setting is shared by everyone on the site. If you change it, other users
see the new number too.

### Hide the widget

The widget is always added. To hide it for your own account:

1. On **Dashboard → Home**, click **Screen Options** at the top right.
2. Uncheck **Last Updated**.

## The modified date in the "post updated" message

When you save a published post in the classic editor, WordPress shows a message
at the top of the screen. The plugin adds the modified date to it, for example:

> Post updated on **March 18, 2024 @ 4:05 pm**. View post

The date uses your site's date and time formats from **Settings → General**. The
**View** link appears only for post types that have a page on your site.

This works for posts and pages, and for custom post types that have their own
update messages. There is nothing to turn on. The block editor shows its own
messages, so this change appears in the classic editor only.

## Common questions

<details>
<summary>I turned on the admin bar option but see nothing. Why?</summary>

Check these points:

- Are you on a single post or page, not on the home page or an archive?
- Can your user role publish posts? Contributors and subscribers don't see it.
- Is the admin bar shown for your account? See **Users → Profile**, option
  **Show Toolbar when viewing site**.

</details>

<details>
<summary>The widget doesn't show a post I just changed. Why?</summary>

The widget lists only published blog posts. Drafts, pages and custom post
types are not listed.

</details>

<details>
<summary>Why does the admin bar say "Updated on …" instead of "… ago"?</summary>

The post's modified date is in the future or earlier than its published date.
In that case the plugin shows the full date instead of a time span.

</details>

## Technical details

- The admin bar setting is `lmt_enable_on_admin_bar_cb`. The node ID is
  `wplmi-update`. The capability check is `publish_posts`.
- The widget ID is `dashboard_last_modified_posts`. The number is stored in the
  `lmt_dashboard_widget_options` option. Developers can change the query with
  the `wplmi/dashboard_widget_args` filter (for example to list pages too).
- The date format of the "post updated" message can be changed with the
  `wplmi/post_updated_datetime_format` filter.

```php
// List posts and pages in the Last Updated widget.
add_filter( 'wplmi/dashboard_widget_args', function ( $args ) {
	$args['post_type'] = [ 'post', 'page' ];
	return $args;
} );
```

See [Hooks](../developers/hooks.md).

---

**Related:** [Editor & Admin tab](../settings/editor-admin-tab.md) ·
[Admin columns](admin-columns.md) ·
[Change the modified date](change-modified-date.md)
