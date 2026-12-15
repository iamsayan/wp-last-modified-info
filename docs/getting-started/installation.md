# Installation

> [!TIP]
> **In short:** Install WP Last Modified Info from **Plugins → Add New**,
> activate it, then open **Settings → WP Last Modified Info**. Nothing changes
> for visitors until you turn on the frontend display.

## What you need first

| Requirement | Minimum version | Notes |
| --- | --- | --- |
| WordPress | 4.7 | The blocks and the **Modified** row in the block editor need WordPress 5.8 or newer. |
| PHP | 7.0 | Ask your host if you are not sure which version you have. |
| Elementor Pro | Any | Only for the Elementor dynamic tags. The automatic display works with the free Elementor too. |
| WooCommerce | Any | Optional. Only for the product features. |

You also need an account with the **Administrator** role. Only users who can
manage options can open the plugin settings.

> [!NOTE]
> If your site is older than WordPress 4.7 or PHP 7.0, the plugin turns itself
> off right after activation. It shows one of these notices:
> "You are using the outdated WordPress, please update it to version 4.7 or
> higher." or "WP Last Modified Info requires PHP version 7.0 or above. Please
> update PHP to run this plugin."

## Install from WordPress.org

1. In your WordPress admin, go to **Plugins → Add New**. (Recent WordPress
   versions call this **Add New Plugin**.)
2. Search for **WP Last Modified Info**.
3. Click **Install Now** on the plugin by Sayan Datta.
4. Click **Activate**.

After activation, WordPress shows a green notice: "Thanks for installing
WP Last Modified Info v1.9.7 plugin. Click here to configure plugin settings."
Click **here** to open the settings.

## Install by uploading the plugin

Use this if you downloaded the plugin as a `.zip` file from WordPress.org.

1. Go to **Plugins → Add New** and click **Upload Plugin**.
2. Choose the `wp-last-modified-info.zip` file and click **Install Now**.
3. Click **Activate Plugin**.

You can also upload the unzipped `wp-last-modified-info` folder to
`/wp-content/plugins/` with FTP, then activate the plugin on the **Plugins**
screen.

> [!WARNING]
> Install the plugin from WordPress.org, not from a copy of the GitHub source
> code. The blocks and the block editor sidebar control are built files. A
> source copy does not include them, so those features are missing.

## Find the settings

Go to **Settings → WP Last Modified Info**. On the **Plugins** screen you can
also click the **Settings** link under the plugin name.

The settings screen has seven tabs:

| Tab | What you set there | Reference |
| --- | --- | --- |
| **Display** | What visitors see: the automatic display on posts (on or off, position, post types, archives, date format, time gap, author, HTML template), the published date your theme prints, the order of posts on your site, the custom field format and custom CSS. | [Display tab](../settings/display-tab.md) |
| **Template Tags** | The output of the template tags, the `[lmt-template-tags]` shortcode and the **Modified Date Template** block. | [Template Tags tab](../settings/template-tags-tab.md) |
| **Schema** | Structured data for search engines. | [Schema tab](../settings/schema-tab.md) |
| **Notifications** | E-mails sent when someone changes a post. | [Notifications tab](../settings/notifications-tab.md) |
| **Editor & Admin** | Locking new posts, the admin bar, the order of admin post lists, the Plugins screen info and data removal on uninstall. | [Editor & Admin tab](../settings/editor-admin-tab.md) |
| **Tools** | Lock or unlock all posts, export, import and reset the settings. | [Tools tab](../settings/tools-tab.md) |
| **Help** | Short answers to common questions, with links to these docs, and the author's other plugins. | — |

The five settings tabs (**Display** to **Editor & Admin**) are one form.
Click **Save Changes** in the save bar at the bottom of the window to save
every tab at once. On Windows and Linux you can also press **Ctrl+S**, and on
a Mac **⌘S**. "Changes saved." in the save bar confirms the save. See
[Settings overview](../settings/overview.md).

## What is on after you install

Some features work right away. Others wait until you turn them on.

### On right away

- The **Last Modified** column on post, page and other post lists, with the
  name of the last editor. See [Admin columns](../editor/admin-columns.md).
- The modified date controls in the editors: **Updated on:** in the classic
  editor's publish box, the **Modified** row in the block editor, and the
  **Modified** fields in Quick Edit and Bulk Edit. See
  [Change the modified date](../editor/change-modified-date.md).
- The **Lock Modified** view on post lists, once at least one post is locked.
- The **Last Updated** dashboard widget. See
  [Admin bar and dashboard](../editor/admin-bar-and-dashboard.md).
- The **Last Updated** column on the **Users** screen.
- The "updated on" date in the message WordPress shows after you update a post.
- The extra info about your other plugins on the **Plugins** screen (update
  date, rating, "Tested upto"). See
  [Plugins screen info](../more-features/plugins-screen-info.md).
- The blocks, the **Recently Updated Posts** widget and the
  `[lmt-recently-updated-posts]` and `[lmt-site-modified-info]` shortcodes.
- The `modified_by` REST API field and the `wp_last_modified_info` custom
  field.

### Off until you turn it on

| Feature | Setting | Tab |
| --- | --- | --- |
| Info on posts for visitors (and the `[lmt-post-modified-info]` shortcode) | **Show Info on Frontend** | **Display** |
| Schema markup | **Schema Markup Mode** (default **Disable Schema Markup**) | **Schema** |
| E-mail notifications | **Email Notifications** | **Notifications** |
| Admin bar item | **Show on Admin Bar** | **Editor & Admin** |
| Lock new posts | **Lock Modified Date of New Posts** | **Editor & Admin** |
| Sort by modified date | **Frontend Post Order** and **Admin Post Order** (default **Default Order**) | **Display** and **Editor & Admin** |
| Replace or remove the published date | **Theme's Published Date** (default **Disable**) | **Display** |

> [!NOTE]
> The template tags and the **Modified Date Template** block use the HTML
> template from the **Template Tags** tab. They work before you save the
> settings: until then, they use the default template shown on that tab.

## Links on the Plugins screen

On the **Plugins** screen the plugin adds:

- A **Settings** link under the plugin name, which opens the settings screen.
- **Documentation**, **Support** and **Donate** links next to the version
  number. **Documentation** opens these docs. **Support** opens the plugin's
  support forum on WordPress.org.

After about ten days of use, the plugin may show a notice that asks for a
rating. After two weeks, it may show another that asks for a donation. Each
has links to hide it.

## Deactivate or delete the plugin

- **Deactivating** keeps your settings and post data. It stops the weekly
  check for plugin info and removes the plugin's notice settings.
- **Deleting** removes the plugin's data only if **Delete Data on Uninstall** is on, on the **Editor & Admin** tab. It is off by default.

> [!CAUTION]
> With **Delete Data on Uninstall** on, deleting the plugin
> removes its settings and the lock and "hide" choices of every post. On a
> multisite network, each site's own setting decides for that site.

---

**Related:** [Quick start](quick-start.md) ·
[Settings overview](../settings/overview.md) ·
[Introduction](introduction.md) · [Troubleshooting](../help/troubleshooting.md)
