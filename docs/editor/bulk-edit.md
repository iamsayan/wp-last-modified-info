# Bulk edit

> [!TIP]
> **In short:** WordPress's **Bulk actions → Edit** lets you change many posts at
> once. The plugin adds two things to it: a **Modified** date and an
> **Update Status** menu to lock or unlock the modified date of all selected
> posts.

Use bulk edit when you want to:

- lock the modified date of a group of posts before you tidy up their
  categories or tags;
- unlock a group of posts that you locked earlier;
- give several posts the same modified date, for example after moving them
  from another site.

## Open bulk edit

1. Go to **Posts → All Posts** (or the list for pages or another post type).
2. Check the boxes next to the posts you want to change.
3. In the **Bulk actions** menu above the list, choose **Edit**.
4. Click **Apply**.

The bulk edit panel opens. The plugin's fields are in the **Modified** group.

## Lock or unlock many posts

1. Open bulk edit as described above.
2. In **Update Status**, choose one of these:
   - **Lock Modified Date**: the modified date of the selected posts stops
     changing when they are saved.
   - **Un-Lock Modified Date**: the selected posts get a new modified date again
     each time they are saved.
   - **— No Change —**: each post keeps its current lock setting. This is the
     default.
3. Leave the month on **— No Change —** if you don't want to set a date.
4. Click **Update**.

See [Lock the modified date](lock-modified-date.md) for what locking does.

## Set the same modified date on many posts

> [!CAUTION]
> This changes the modified date of every selected post, **including locked
> posts**. Check your selection before you click **Update**.

1. Open bulk edit as described above.
2. In the **Modified** group, choose a month. The month menu is the switch: as
   long as it shows **— No Change —**, no date is changed.
3. Fill in the **Day**, **Year**, **Hour** and **Min** fields you want to change.
4. Click **Update**.

You don't have to fill in every field. **An empty field keeps each post's own
value.** The seconds are always set to `00`.

Example: you select three posts and fill in only the month (**03-Mar**) and the
year (**2024**). Each post keeps its own day, hour and minute, but moves to
March 2024.

## Which posts are skipped

The plugin does not set the date or change the lock of a post when:

- the post is **scheduled** (set to publish in the future);
- the post is a brand-new auto-draft;
- you are not allowed to edit that post.

The **date** is also skipped for a post when:

- the result is not a real date (for example 31 April);
- the result is earlier than the post's published date.

If the same bulk edit publishes a draft, its new publish date (now) is used
when the chosen date is earlier.

In these cases the other selected posts are still updated. A post whose date was
skipped can still get its new **Update Status**.

WordPress still saves skipped posts with your other bulk changes, so their
modified date can change as described in the next section.

## What else happens when you bulk edit

Bulk edit saves every selected post, like clicking **Update** on each one.
So, if you don't set a date:

- **Unlocked** posts get the current date and time as their modified date, as
  WordPress always does.
- **Locked** posts keep their modified date.

If you choose **Un-Lock Modified Date** in **Update Status**, the posts are
unlocked before they are saved. Their modified date therefore changes to the
current time in the same step.

> [!TIP]
> To tidy up categories or tags without changing any dates, choose
> **Lock Modified Date** in **Update Status** while you make the change.

## Common questions

<details>
<summary>I filled in the day and year but no date changed. Why?</summary>

The month menu was left on **— No Change —**. The date only changes when you
choose a month.

</details>

<details>
<summary>Can I set different dates on different posts in one step?</summary>

No. Bulk edit sets the same values on all selected posts. Use
[Quick Edit](change-modified-date.md#change-the-date-with-quick-edit) for single
posts.

</details>

<details>
<summary>Can I lock every post on the site at once?</summary>

Yes. Use **Check All** in the **Tools** tab. See
[Lock all existing posts](lock-modified-date.md#lock-or-unlock-all-existing-posts).

</details>

## How it works

When you click **Update**, the plugin first sends your **Modified** and
**Update Status** choices to the server in a separate request. It saves them on
each selected post. Then WordPress runs its normal bulk edit, which saves each
post. During that save, the plugin applies the stored date.

If the plugin's request fails, WordPress's bulk edit still runs, so your other
bulk changes are not lost.

## Technical details

- The request uses the `wplmi_process_bulk_edit` AJAX action and checks a
  nonce and the `edit_post` capability for each post.
- The chosen date is stored in the one-time `wplmi_bulk_update_datetime` post
  meta and in `_wplmi_last_modified`. `EditScreen::update_data()` applies it and
  deletes the one-time meta.
- **Update Status** writes `_lmt_disableupdate` (`yes` or `no`).

---

**Related:** [Lock the modified date](lock-modified-date.md) ·
[Change the modified date](change-modified-date.md) ·
[Admin columns](admin-columns.md)
