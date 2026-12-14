# The settings screen

> [!TIP]
> **In short:** all plugin options live on one screen, **Settings → WP Last
> Modified Info**, split into tabs. One **Save Settings** click stores the
> options of every tab at once. Only administrators can open it.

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

## The tabs

| Tab | Box title on the tab | What you set there |
|---|---|---|
| **Posts** | **Post Settings** | Whether and where the modified info appears on your posts, its date format, author and HTML template. See [the Posts tab](posts-tab.md). |
| **Template Tag** | **Template Tag** | Format, author and template used by the PHP template tag, the `[lmt-template-tags]` shortcode and the **Modified Date Template** block. See [the Template Tag tab](template-tag-tab.md). |
| **Schema** | **Schema Options** | The modified date for search engines (structured data). See [the Schema tab](schema-tab.md). |
| **Notification** | **Email Notification** | E-mails sent when someone changes a post. See [the Notification tab](notification-tab.md). |
| **Misc.** | **Miscellaneous Options** | Admin bar, Plugins screen info, sorting, locking new posts, replacing the published date, custom field format, custom CSS, uninstall cleanup. See [the Misc. tab](misc-tab.md). |
| **Tools** | **Plugin Tools** | Lock or unlock all posts, export, import and reset settings. See [the Tools tab](tools-tab.md). |
| **Help** | **Help** | Links to these docs (**Documentation**, **Quick start**, **FAQ**, **Troubleshooting**) and a short list of frequent questions. |

The screen remembers the last tab you opened. Next time, it opens on that tab.

The **Documentation** button at the top right of the screen, next to
**Rate 5 stars**, opens these docs in a new tab.

## Save your changes

1. Change the options you need, on one tab or on several.
2. Click **Save Settings** at the bottom of the tab. You can also press
   **Ctrl+S** (Windows, Linux) or **Cmd+S** (Mac).
3. Wait for the **Done!** box with "Settings Saved Successfully!", then
   click **OK**.

Every tab shows its own **Save Settings** button, but they all save the same
form. One click stores the options of all tabs together. The page does not
reload.

If saving fails, an **Error!** box says "We could not process your request.
Please reload the page and try again."

> [!NOTE]
> Until you first save the settings, the plugin uses the defaults shown on
> the screen. For example, the
> [template tag](../show-the-date/template-tags.md) uses the default HTML
> template from the **Template Tag** tab. If you save an HTML template box
> empty, the plugin uses the default template again.

## Fields that appear and disappear

Some fields only show when they apply. For example:

- Most fields on the **Posts** tab are hidden until **Show Info on Frontend**
  is on.
- **Modified Info Date Time Format** only shows when the format is
  **Traditional Format**.
- **Enter the Post Date CSS Selector(s)** only shows when the display method
  is **Replace Published Date**.

A hidden field keeps its value. It is still saved with the rest of the form.

## Insert a placeholder with one click

Below each template box, the screen lists the
[placeholders](../getting-started/glossary.md#placeholder) you can use, such
as `%post_modified%`. Click one to insert it into that box at the cursor.

## Common questions

<details>
<summary>Can editors or authors change these settings?</summary>

No. The screen needs the `manage_options` capability, which only
administrators have on a standard site.

</details>

<details>
<summary>Do I have to click Save Settings on every tab?</summary>

No. One click saves the options of every tab together.

</details>

<details>
<summary>How do I move my settings to another site?</summary>

Use **Export Settings** and **Import Settings** on the
[Tools tab](tools-tab.md).

</details>

---

**Related:** [Installation](../getting-started/installation.md) ·
[Quick start](../getting-started/quick-start.md) ·
[The Posts tab](posts-tab.md) · [The Tools tab](tools-tab.md)
