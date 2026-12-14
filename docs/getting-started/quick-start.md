# Quick start

> [!TIP]
> **In short:** In about five minutes you will show "Last Updated on …" on
> your posts, check it on your site, change the wording, and lock the date of
> one post so small edits do not change it.

## What you need first

- The plugin is installed and active. See [Installation](installation.md).
- You are logged in as an administrator.
- You have at least one published post.

## Step 1: Show the modified info on your posts

1. Go to **Settings → WP Last Modified Info**.
2. Stay on the **Posts** tab.
3. Turn on **Show Info on Frontend**. The other options of the tab appear.
4. Check **Modified Info Display Method**. Leave it on **Before Content** to
   show the info above the post text, or pick **After Content** to show it
   below.
5. Check **Enable for Post Type(s)**. It lists **Posts** by default. Click in
   the box and add **Pages** or other types if you want the info there too.
6. Click **Save Settings**. Wait for "Settings Saved Successfully!".

That is all you need. The other options keep their defaults:

| Option | Default |
| --- | --- |
| **Modified Info Format for Posts** | **Traditional Format** (a normal date) |
| **Modified Info Date Time Format** | Your site's date format from **Settings → General** |
| **Published & Modified Time Gap** | **No Gap** |
| **Show Last Modified Author as** | **Last Modified Author** |
| **Disable Output on Archive(s)** | **Home Page**, **Author Archive**, **Post Category Archive**, **Post Tag Archive**, **Search Page** |

## Step 2: Check it on your site

1. Open one of your published posts on the site (not in the editor).
2. Look above the post text. You see a line like this:

   > Last Updated on December 14, 2026 by Jane Doe

   The name is the last person who saved the post. It links to that person's
   website, or to their author page if they have no website.

> [!NOTE]
> Do you see nothing? Clear your caching plugin's cache and reload the page.
> If it is still missing, see [Troubleshooting](../help/troubleshooting.md).

By default the info appears on every post, even one that was never edited
after publishing. To show it only on posts that really changed, set
**Published & Modified Time Gap** to, for example, **1 day (24 hours)**. See
[Automatic display](../show-the-date/automatic-display.md).

## Step 3: Change the wording

The text comes from the **HTML Template to Display** box on the **Posts** tab.
The default template is:

```html
<p class="post-modified-info">Last Updated on %post_modified% by <a href="%author_url%" target="_blank" class="last-modified-author">%author_name%</a></p>
```

Words between `%` signs are [placeholders](glossary.md#placeholder). The
plugin replaces them with real values. `%post_modified%` becomes the modified
date and `%author_name%` the editor's name.

### Example: date only, no author

1. Go to **Settings → WP Last Modified Info**, **Posts** tab.
2. Replace the template with:

   ```html
   <p class="post-modified-info">Updated on %post_modified%</p>
   ```

3. Click **Save Settings** and reload your post.

### Example: "Updated 3 days ago"

1. Set **Modified Info Format for Posts** to **Human Readable Format**.
2. Replace the template with:

   ```html
   <p class="post-modified-info">Updated %post_modified% ago</p>
   ```

3. Click **Save Settings**.

> [!IMPORTANT]
> With **Human Readable Format**, `%post_modified%` prints only the time span,
> such as "3 days". The word "ago" is not added for you. Write it in your
> template. The default template would read "Last Updated on 3 days by …", so
> change it when you switch formats.

### Example: date and time

1. Keep **Traditional Format**.
2. In **Modified Info Date Time Format**, enter:

   ```text
   F j, Y \a\t g:i a
   ```

3. Click **Save Settings**. The date now reads like "December 14, 2026 at
   3:05 pm".

The letters are WordPress date format codes. A backslash before a letter
prints the letter as it is, so `\a\t` prints "at". See
[HTML template](../show-the-date/html-template.md) for every placeholder.

## Step 4: Lock the date of one post

Every save changes the modified date, even if you only fix a typo or add a
tag. Lock the date when you want to make a small change without telling
readers the post was updated.

### In the block editor

1. Open the post in the editor.
2. In the **Post** sidebar, find the row named **Modified** with a date next
   to it.
3. Click the date. A small panel opens.
4. Check **Lock Modified Date**.
5. Click **Save** (or **Update**).

A lock icon appears next to **Modified**. The date stays the same on later
saves until you uncheck the box.

### In the classic editor

1. Open the post in the editor.
2. In the **Publish** box, find **Updated on:** and click **Edit** next to it.
3. Check **Lock Modified Date**.
4. Click **OK**, then **Update**.

On the **Posts** screen, the **Last Modified** column now shows a lock icon for
this post. Its tooltip reads "Modified date time update is disabled."

> [!TIP]
> Want to set a different date and lock it? In the block editor, pick the date
> in the calendar first, then check **Lock Modified Date**. The calendar hides
> once the box is checked. See
> [Change the modified date](../editor/change-modified-date.md).

## What to do next

- Show the info in a sidebar or a theme file:
  [Shortcodes](../show-the-date/shortcodes.md),
  [Blocks](../show-the-date/blocks.md),
  [Template tags](../show-the-date/template-tags.md).
- Tell search engines about the date: [Schema](../seo/schema.md).
- Lock every new post automatically:
  [Lock the modified date](../editor/lock-modified-date.md).
- Change the look: [Styling](../show-the-date/styling.md).

## Common questions

<details>
<summary>Why does the info not show on my blog home page?</summary>

By default the info is hidden on the home page, author archives, category and
tag archives and search results. Change this in **Disable Output on
Archive(s)** on the **Posts** tab. See
[Automatic display](../show-the-date/automatic-display.md).

</details>

<details>
<summary>The info shows on posts that I never edited. Is that right?</summary>

Yes. A post that was never edited has a modified date equal to its published
date, and the default **No Gap** shows it anyway. Choose a gap in **Published
& Modified Time Gap** to show the info only after a real update.

</details>

<details>
<summary>Who is the author shown in the info?</summary>

The last person who saved the post, not always the person who wrote it. To
always show one name, set **Show Last Modified Author as** to **Custom Author**
and pick a user in **Set Custom Post Author**. To show the original writer, use
the `%original_author_name%` placeholder in the template.

</details>

---

**Related:** [Automatic display](../show-the-date/automatic-display.md) ·
[HTML template](../show-the-date/html-template.md) ·
[Lock the modified date](../editor/lock-modified-date.md) ·
[Posts tab](../settings/posts-tab.md)
