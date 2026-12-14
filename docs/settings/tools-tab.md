# The Tools tab

> [!TIP]
> **In short:** the **Tools** tab has one-click actions: lock or unlock the
> modified date of all posts, copy your settings to another site, and reset
> the plugin. These buttons act right away; there is no **Save Settings**
> step.

## Open the tab

1. Go to **Settings → WP Last Modified Info**.
2. Open the **Tools** tab. The box is titled **Plugin Tools**.

The tab has four tools, described below in screen order.

## Toggle "Lock Modified Date" Option

Turns **Lock Modified Date** on or off for all your posts at once. A locked
post keeps its modified date when you save it.

> [!CAUTION]
> This changes the lock on every post, page and custom post of your site,
> including drafts. It replaces the choice you made on each post. It does not
> change any dates by itself.

### Lock all posts

1. Click **Check All**.
2. Read the message: "It will lock the modified date of all posts, pages and
   custom posts, so saving them will not change it. Do you want to continue?"
3. Click **Confirm**.
4. Wait for "Success! Requested Action processed successfully.", then click
   **OK**.

### Unlock all posts

1. Click **Un-Check All**.
2. Read the message: "It will unlock the modified date of all posts, pages
   and custom posts, so saving them updates it again. Do you want to
   continue?"
3. Click **Confirm**, then **OK**.

### What it touches

- Posts of every public post type, except media and Elementor templates.
- Posts with the status published, draft, pending, scheduled or private.
  Trashed posts are skipped.

New posts are not affected. To lock those, turn on
**Lock Modified Date of New Posts** on the [Misc. tab](misc-tab.md). See
[Lock the modified date](../editor/lock-modified-date.md).

## Export Settings

Saves the plugin's settings as a `.json` file, so you can load them on
another site.

1. Click **Export Settings**.
2. Your browser downloads a file named after your site and the date, for
   example `example.com-wplmi-export-12-14-2026.json`.

**Copy** puts the same settings on your clipboard instead. "Copied!" appears
when it worked. If your browser blocks the clipboard, a message asks you to
use **Export Settings** instead.

The export contains only the settings of this screen. It does not contain
any post data, such as which posts are locked.

## Import Settings

Loads settings exported from this plugin, on this or another site.

> [!WARNING]
> Importing replaces all your current settings. Options that are missing
> from the imported data are cleared. For a list such as the post types,
> that means nothing is selected.

### Import from a file

1. Click the file field and choose a `.json` file made with **Export
   Settings**.
2. Click **Import Settings**.
3. The page reloads with the notice "Success! Plugin Settings has been
   imported successfully."

If the file is not a valid settings file, you see "Settings import failed:
Please upload a valid .json file to import settings in this website." If no
file was chosen, you see "Settings import failed: Please upload a file to
import."

### Import by pasting

1. Click **Paste**.
2. In the **Paste Here** box, paste the text you copied with **Copy** on the
   other site.
3. Click **Import**. The page reloads with the notice "Success! Plugin
   Settings has been imported successfully."

If the text is not valid, you see "Settings import failed: the data is not
valid plugin settings."

## Reset Settings

Puts the plugin settings back to their defaults. The choices you made on
each post are kept.

> [!CAUTION]
> Reset deletes all your settings and cannot be undone. Export your
> settings first if you may need them again.

1. Click **Reset All Settings**.
2. Read the message: "It will delete all the data relating to this plugin
   settings. You have to re-configure this plugin again. Do you want to
   continue?"
3. Click **Confirm**.
4. Wait for "Success! Plugin Settings reset successfully.", then click
   **OK**. The page reloads on the **Posts** tab.

### What reset deletes

- All settings on this screen.
- The number of posts you set for the **Last Updated** dashboard widget.
- The saved WordPress.org details shown on the **Plugins** screen. The
  plugin fetches them again later.
- A few leftovers from older versions of the plugin, and unfinished bulk edit
  data.

### What reset keeps

- The **Lock Modified Date** and **Hide on Frontend** choices of every post.
- The `wp_last_modified_info` custom field of your posts.
- The date of the last change on your site, used by
  `[lmt-site-modified-info]` and the **Site Modified Date** block.
- Your posts' modified dates. The full list of stored data is
in the [data reference](../developers/data-reference.md).

## Common questions

<details>
<summary>Does "Check All" change the date shown on my posts?</summary>

No. It only locks the date, so the next saves keep the current date.

</details>

<details>
<summary>What does an import keep from the file?</summary>

Only the plugin's own options, whose names start with `lmt_`. Anything else
in the file is ignored, and the values are cleaned the same way as when you
click **Save Settings**.

</details>

---

**Related:** [Lock the modified date](../editor/lock-modified-date.md) ·
[The Misc. tab](misc-tab.md) ·
[Data reference](../developers/data-reference.md) ·
[Settings overview](overview.md)
