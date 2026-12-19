# Change the modified date

> [!TIP]
> **In short:** WordPress sets the modified date to "now" every time you save a
> post. With this plugin you can pick a different modified date yourself, in the
> block editor, the classic editor or Quick Edit on the Posts screen.

The **modified date** is the date and time a post was last changed. WordPress
stores it next to the **published date** (the date the post first went live).
See the [glossary](../getting-started/glossary.md#modified-date) if these terms
are new to you.

You might want to change the modified date when:

- you fixed a typo and don't want the post to look "updated";
- you moved content from another site and want to keep the old dates;
- you want the date to match when the real content update happened.

The date you set here is the post's real WordPress modified date. Everything
that reads that date uses your value: the info shown on your site, the
[schema markup](../seo/schema.md), [admin columns](admin-columns.md) and most
SEO plugins.

## Before you start

- You need permission to edit the post.
- The post must be saved at least once. The date controls are not shown on a
  brand-new post that has never been saved (WordPress calls it an
  "auto-draft").
- The date controls are not shown on **scheduled** posts (posts set to publish
  in the future). See [Scheduled and new posts](#scheduled-and-new-posts).
- The **Modified** row in the block editor needs WordPress 5.8 or newer. On
  older versions, use [Quick Edit](#change-the-date-with-quick-edit).

## Change the date in the block editor

1. Open the post in the editor.
2. In the **Post** sidebar on the right, find the row labeled **Modified**. On
   WordPress 7.2 and newer it sits right under **Date** and looks the same.
   On older versions, and if another plugin keeps it from appearing there, it
   is the last of the post details, after **Format** or **Revisions**.
3. Click the date next to **Modified**. A panel titled **Modified** opens.
4. Pick a day in the calendar and set the time.
5. Click **Save** (or **Update**) at the top of the editor.

The button next to **Modified** shows the date in a short form:

- **Today at** and the time, for a change made today;
- the month, day and time, for a date in the current year;
- the full date with the year, for older dates.

If your computer's time zone is different from the site's time zone, the full
date and time zone are shown instead.

The calendar helps you in two ways:

- Days before the published date are greyed out. You cannot pick them. If you
  pick a time on the publish day that is earlier than the publish time, the
  publish time is used.
- Small dots mark the days on which other published posts of the same type were
  modified.

> [!IMPORTANT]
> The calendar is hidden while **Lock Modified Date** is checked. To change the
> date of a locked post, uncheck **Lock Modified Date**, pick the new date, then
> check **Lock Modified Date** again before you save. The post keeps your date
> and stays locked.

The same panel also has the **Lock Modified Date** checkbox (see
[Lock the modified date](lock-modified-date.md)) and, on some post types, the
**Hide on Frontend** checkbox (see [Hide on frontend](hide-on-frontend.md)).
Both checkboxes are left out for post types that do not support custom fields
(the `custom-fields` feature), where WordPress cannot save them from the block
editor; the date picker still works there.

The **Modified** row appears for every post type with an admin screen,
including custom post types that are not public.

Small icons show the post's state, next to the date on WordPress 7.2 and newer
and next to the **Modified** label before:

- a lock icon when **Lock Modified Date** is checked;
- a crossed-out eye icon when **Hide on Frontend** is checked.

## Change the date in the classic editor

1. Open the post in the classic editor.
2. In the **Publish** box, find the line **Updated on:** followed by the current
   modified date.
3. Click **Edit** next to it.
4. Set the month, day, year, hour and minute.
5. Click **OK**. The **Updated on:** line now shows your new date.
6. Click **Update** to save the post.

Clicking **OK** is optional. If you change the fields and click **Update**
right away, the plugin still saves your new date, the same way WordPress
handles the published date.

Click **Cancel** instead of **OK** to undo your changes to the fields. The
modified date then follows the normal rules when you save.

If the date is not a real date (for example 31 February), the fields turn red
and the post is not saved until you correct it.

The **Lock Modified Date** checkbox is in the same box, under the date fields.
In the classic editor you can change the date of a locked post directly; the
post stays locked.

## Change the date with Quick Edit

1. Go to **Posts → All Posts** (or the list for pages or another post type).
2. Hover over a post and click **Quick Edit**.
3. Find the **Modified** fields, next to the published date fields.
4. Change the month, day, year, hour or minute.
5. Click **Update**.

Quick Edit also has a **Lock Modified Date** checkbox. The **Modified** fields
are not shown for scheduled posts.

To change many posts at once, use [Bulk edit](bulk-edit.md).

## Rules the plugin follows

The plugin checks every date before it saves it:

- **The date must be a real date and time.** An impossible date is ignored.
- **The modified date cannot be earlier than the published date.** If you pick
  a date and time before the post was published, the published date is used.
  This is checked against the published date being saved, so publishing a
  draft or moving the published date later in the same save is covered too.
- **What happens when your date is ignored:** if the post is not locked, it gets
  the current date and time, as WordPress does on every save. If it is locked,
  it keeps its saved modified date.
- **A locked post is never dated before its published date.** If a locked
  post's saved date is earlier than its published date (for example a draft
  that was locked before it was published), it gets the published date instead.
- **Seconds:** the classic editor and Quick Edit keep the seconds of the old
  date. Only the hour and minute can be changed there.

> [!NOTE]
> If you only want to stop the date from changing, you don't need to pick a
> date. Check **Lock Modified Date** instead. See
> [Lock the modified date](lock-modified-date.md).

## Scheduled and new posts

- **New posts:** the date controls appear after the post has been saved once,
  for example as a draft. Until then, WordPress sets the dates itself.
- **Scheduled posts:** the plugin does not touch the modified date of scheduled
  posts. The controls are hidden in all editors, and WordPress handles the date
  as usual. Once the post is published, you can change the date.
- **Drafts and pending posts:** you can change the date, but it still cannot be
  earlier than the post's published date.

## How it works

When you save a post, WordPress normally sets the modified date to the current
time. The plugin steps in right before the post is written to the database:

1. It checks whether the post is locked.
2. It checks whether you picked a new date, and whether that date is valid and
   not earlier than the published date.
3. It saves your date, the locked date or the current time, in that order of
   preference.

The block editor can save a post in two steps (the post first, then any older
"meta boxes" on the screen). The plugin remembers your chosen date for one
minute so the second step does not overwrite it.

## Common questions

<details>
<summary>Does changing the modified date change the published date?</summary>

No. The published date stays as it is. Only the modified date changes.

</details>

<details>
<summary>Can I set a modified date in the future?</summary>

The plugin does not block future dates. A modified date in the future can look
odd to visitors, so use one only if you have a reason.

</details>

<details>
<summary>I picked a date but the post shows today's date. Why?</summary>

Check these points:

- In the classic editor, did you click **Cancel** after changing the fields?
  **Cancel** undoes your changes.
- Is your date earlier than the published date? The plugin ignores it.
- Is the date valid? An impossible date is ignored.

</details>

<details>
<summary>Why don't I see the Modified row or the "Updated on:" line?</summary>

The post is either brand new (never saved) or scheduled. Save it as a draft
first, or wait until it is published.

</details>

<details>
<summary>Who appears as the person who last modified the post?</summary>

The user who saved it last, in both the block and the classic editor.

</details>

## Technical details

- The date is saved in the standard `post_modified` and `post_modified_gmt`
  columns. A copy is kept in the `_wplmi_last_modified` post meta.
- All saves go through `EditScreen::update_data()` on the
  `wp_insert_post_data` filter (priority 9999).
- In the block editor the date is sent as the REST API `modified` field. The
  temporary copy is the `wplmi_temp_date_{post ID}` transient; its lifetime can
  be changed with the `wplmi/temp_date_expiration` filter (default 60 seconds).
- In the block editor, the plugin also records the current user as the last
  editor (`_edit_last`). Developers can turn this off with the
  `wplmi/update_modified_author` filter.

See [Hooks](../developers/hooks.md) and the
[developer REST API page](../developers/rest-api.md).

---

**Related:** [Lock the modified date](lock-modified-date.md) ·
[Bulk edit](bulk-edit.md) · [Admin columns](admin-columns.md) ·
[REST API](../more-features/rest-api.md)
