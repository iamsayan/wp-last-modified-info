# The settings screen

> [!TIP]
> **In short:** all plugin options live on one screen, **Settings → WP Last
> Modified Info**. It is split into tabs, and each tab into titled sections.
> One **Save Changes** click stores the options of every tab at once. Only
> administrators can open it.

## Open the settings

1. In your WordPress dashboard, go to **Settings → WP Last Modified Info**.
2. Pick a tab at the top of the screen.

You can also click **Settings** under the plugin's name on the **Plugins**
screen. Right after you activate the plugin, a notice says "Thanks for
installing WP Last Modified Info … Click here to configure plugin settings."
The link in it opens the same screen.

## Who can see the settings

Only users who can manage the site's options (the `manage_options`
capability) see this screen. On a normal site, that means administrators.
The same check protects every button on the **Tools** tab.

## What is on the screen

- **The header** at the top shows the plugin's name and version, and two
  links: **Documentation** (these docs) and **Support** (the plugin's
  support forum on WordPress.org). Both open in a new browser tab.
- **The tabs** sit below the header. Each tab groups its settings into
  sections with a title and a short description.
- **The sidebar** on the right has a **Documentation** box with links to
  **Quick start**, **Settings reference**, **FAQ** and **Troubleshooting**, a
  **Buy me a coffee!** box, and a **Spread the word** box with
  **Rate 5 stars** and buttons to share the plugin on X and Facebook.
- **The save bar** stays at the bottom of the window on the settings tabs.
  See [Save your changes](#save-your-changes).

## The tabs

| Tab | Sections | What you set there |
|---|---|---|
| **Display** | **Automatic Display**, **Date and Author**, **HTML Template**, **Theme and Page Builders**, **Custom CSS** | What visitors see: whether and where the info appears on your posts, its date format, author and HTML template, the published date your theme prints, the order of posts on your site, the custom field format and custom CSS. See [the Display tab](display-tab.md). |
| **Template Tags** | **Date and Author**, **HTML Template** | Format, author and template used by the PHP template tag, the `[lmt-template-tags]` shortcode and the **Modified Date Template** block. See [the Template Tags tab](template-tags-tab.md). |
| **Schema** | **Structured Data** | The modified date for search engines (structured data). See [the Schema tab](schema-tab.md). |
| **Notifications** | **Email Notifications**, **Email Content** | E-mails sent when someone changes a post. See [the Notifications tab](notifications-tab.md). |
| **Editor & Admin** | **Editing**, **Admin Screens**, **Plugin Data** | Locking new posts, the admin bar, the order of admin post lists, the Plugins screen info and what happens to your data on uninstall. See [the Editor & Admin tab](editor-admin-tab.md). |
| **Tools** | **Lock Modified Date**, **Export Settings**, **Import Settings**, **Reset Settings** | Lock or unlock all posts, export, import and reset settings. See [the Tools tab](tools-tab.md). |
| **Help** | **Frequently Asked Questions**, **My Other WordPress Plugins** | Short answers to common questions, which you click to expand, with links to the [FAQ](../help/faq.md) and [Troubleshooting](../help/troubleshooting.md) pages, and a list of the author's other plugins. |

The screen remembers the last tab you opened. Next time, it opens on that
tab.

### Open a tab from a link

Each tab has its own address. Add the tab's name after `#`:

| Tab | Address |
|---|---|
| **Display** | `options-general.php?page=wp-last-modified-info#display` |
| **Template Tags** | `options-general.php?page=wp-last-modified-info#template` |
| **Schema** | `options-general.php?page=wp-last-modified-info#schema` |
| **Notifications** | `options-general.php?page=wp-last-modified-info#notification` |
| **Editor & Admin** | `options-general.php?page=wp-last-modified-info#editor` |
| **Tools** | `options-general.php?page=wp-last-modified-info#tools` |
| **Help** | `options-general.php?page=wp-last-modified-info#help` |

The address in your browser changes when you switch tabs, so you can
bookmark a tab or share its link. Older links ending in `#post` open the
**Display** tab, and links ending in `#misc` open the **Editor & Admin** tab.

## The preview

The **Display** and **Template Tags** tabs start with a **Preview** box. It
shows the info as visitors see it, using your saved settings. It uses your
most recently updated published post, among the post types selected in
**Post Types** on the **Display** tab. A line above the preview names that
post and links to its edit screen. The box stays in view while you scroll
through the settings; a long preview scrolls inside it.

- On the **Display** tab, the preview shows what the plugin adds to your
  posts.
- On the **Template Tags** tab, it shows what the
  [template tags](../show-the-date/template-tags.md) print.

The preview changes after you save, not while you type. When nothing can be
shown, it says why:

- "Publish a post to see a preview here." when there is no published post
  to use.
- "Show Info on Frontend is off, so nothing is added to your posts." on the
  **Display** tab, when that switch is off.
- "Nothing is shown on this post, for example because it was not modified
  after the time gap." when your settings hide the info on that post, for
  example because of **Published & Modified Time Gap**.

## Save your changes

1. Change the options you need, on one tab or on several. The save bar at
   the bottom of the window says "You have unsaved changes."
2. Click **Save Changes** in the save bar. You can also press **Ctrl+S**
   (Windows, Linux) or **⌘S** (Mac). The save bar shows the shortcut for
   your computer.
3. Wait for "Changes saved." in the save bar.

One click stores the options of all tabs together. The page does not
reload, and no pop-up appears. The **Preview** box updates with the saved
settings.

If you try to leave the page with unsaved changes, your browser asks you to
confirm.

If saving fails, the save bar says "The changes were not saved." and an
**Error!** box says "We could not process your request. Please reload the
page and try again."

The **Tools** and **Help** tabs have no save bar. The buttons on the
**Tools** tab act right away.

> [!NOTE]
> Until you first save the settings, the plugin uses the defaults shown on
> the screen. For example, the
> [template tag](../show-the-date/template-tags.md) uses the default HTML
> template from the **Template Tags** tab. If you save an HTML template box
> empty, the plugin uses the default template again.

## Fields and sections that appear and disappear

Some fields only show when they apply. For example:

- Most fields on the **Display** tab are hidden until
  **Show Info on Frontend** is on.
- **Date Time Format** only shows when **Date Style** is
  **Traditional Format**.
- **Post Date CSS Selectors** only shows when **Display Method** is
  **Replace Published Date**.
- On the **Notifications** tab, only the **Email Notifications** switch
  shows until you turn it on.

When every field of a section is hidden, the whole section is hidden. For
example, with **Show Info on Frontend** off, the **Date and Author** and
**HTML Template** sections of the **Display** tab disappear.

A hidden field keeps its value. It is still saved with the rest of the form.

## Switches

The on/off options are switches. You can reach them with the **Tab** key and
turn them on or off with the **Space** key, like any checkbox.

## Insert a placeholder with one click

Below each template box, the screen lists the
[placeholders](../getting-started/glossary.md#placeholder) you can use, such
as `%post_modified%`. Click one, or press Enter on it, to insert it into that
box at the cursor. **What each tag shows** and **Examples** open the matching
parts of the documentation.

## Common questions

<details>
<summary>Can editors or authors change these settings?</summary>

No. The screen needs the `manage_options` capability, which only
administrators have on a standard site.

</details>

<details>
<summary>Do I have to save on every tab?</summary>

No. One click on **Save Changes** saves the options of every tab together.

</details>

<details>
<summary>Where did the Posts and Misc. tabs go?</summary>

Version 1.9.8 regrouped the settings. The **Posts** tab is now **Display**.
The **Misc.** tab was split: **Theme's Published Date**,
**Frontend Post Order**, **Custom Field Date Time Format** and
**Custom CSS** moved to **Display**, and the rest is on **Editor & Admin**.
Your saved settings did not change.

</details>

<details>
<summary>How do I move my settings to another site?</summary>

Use **Export Settings** and **Import Settings** on the
[Tools tab](tools-tab.md).

</details>

---

**Related:** [Installation](../getting-started/installation.md) ·
[Quick start](../getting-started/quick-start.md) ·
[The Display tab](display-tab.md) · [The Tools tab](tools-tab.md)
