# Plugins screen info

> [!TIP]
> **In short:** on your **Plugins** screen, the plugin adds extra details to
> each plugin from WordPress.org: when it was last updated, its rating, and
> the WordPress version it was tested with. Old or untested plugins are
> marked in red, so you can spot plugins that may be abandoned. It is on by
> default; you can hide it on the **Editor & Admin** tab.

## What you see

Go to **Plugins → Installed Plugins**. Under the description of each plugin,
next to the version and author, you may see:

| Item | What it means |
|---|---|
| **Updated:** | The date the plugin's author last released an update on WordPress.org, in your site's time zone. Shown in **red** when it is more than one year ago. |
| **Ratings:** | The average star rating out of 5, for example "4.5/5". |
| **Reviews:** | How many people rated the plugin. |
| **Requires at least:** | The oldest WordPress version the plugin supports, for example "v5.8". |
| **Tested upto:** | The newest WordPress version the author tested the plugin with. Shown in **red** when your WordPress is newer than that. |
| **Status:** | **Available**, linked to the plugin's page on WordPress.org, when the plugin exists there. |

Items without data are left out. Plugins that are not on WordPress.org (for
example, premium plugins bought elsewhere) show no extra details.

**Example:** a plugin shows "Updated: May 2, 2024" in red and "Tested upto:
v6.2" in red. The plugin has not been updated in over a year and was not
tested with your WordPress version. That does not mean it is broken, but it is
worth checking for a maintained alternative.

## How often it refreshes

The details are fetched by WP-Cron, not when you open the screen:

- **Every week**, for all active plugins that are installed in their own
  folder (on multisite, network-activated plugins too).
- **About a minute after you activate or update plugins**, for those plugins.
  Activating or updating plugins does not wait for this check, and several
  plugins activated or updated together are checked at once.

Each check asks WordPress.org about up to 50 plugins in one request, so it
takes about a second. Only one check runs at a time. If WordPress.org cannot
be reached, the saved details are kept and the plugins without an answer are
checked again an hour later (three tries at most).

WP-Cron runs only when someone visits the site, and not at all when it is
turned off (`DISABLE_WP_CRON`) without a server cron job. When a check is
more than ten minutes late, opening the **Plugins** screen runs it instead.
That page then takes about a second longer, once. Visitors' pages never run
a check.

The first weekly check starts shortly after you install WP Last Modified
Info, so the details may take a while to appear.

When you deactivate a plugin, its saved details are removed.

## Hide the information

1. Go to **Settings → WP Last Modified Info**.
2. Open the **Editor & Admin** tab.
3. Turn on **Hide Info on Plugins Screen** in the **Admin Screens** section.
   The screen describes it as: "Do not show when each plugin was last updated
   on the Plugins screen."
4. Click **Save Changes**.

| Setting | Default |
|---|---|
| **Hide Info on Plugins Screen** | Off (the details are shown) |

While the option is checked:

- the details are not shown on the **Plugins** screen;
- the weekly check, and the checks after activating or updating a plugin, do
  not contact WordPress.org.

Details that were already saved stay in the database until you use **Reset
All Settings** on the **Tools** tab, or uninstall the plugin with **Delete Data on Uninstall** checked.

## Privacy

To get the details, your site contacts WordPress.org:

- It asks the WordPress.org plugin directory for the information of your
  plugins, the same way WordPress does on its own **Add Plugins** screen. Each
  request names up to 50 plugins by their folder names, and identifies your
  WordPress version and your site's address, as WordPress's own requests to
  WordPress.org do.

No visitor or customer data is sent. If you do not want these requests, check
**Hide Info on Plugins Screen**.

## Common questions

<details>
<summary>The details are missing for some plugins. Why?</summary>

Either the plugin is not on WordPress.org, or the weekly check has not run
yet. Deactivating and activating the plugin fetches its details right away.
The weekly check covers only active plugins.

</details>

<details>
<summary>Why is "Tested upto" shown in red?</summary>

Your WordPress version is newer than the newest version the plugin's author
tested with. Many plugins work fine anyway; it is a hint to check for an
update.

</details>

<details>
<summary>Does this slow down my site?</summary>

No. The details are fetched by WP-Cron, about once a week, in one short
request, and saved. Opening the **Plugins** screen only reads the saved
details. Visitors' pages are not affected.

</details>

<details>
<summary>Could a premium plugin show the wrong details?</summary>

The details are matched by the plugin's folder name. If a plugin that is not
on WordPress.org uses the same folder name as a plugin that is, you may see
the other plugin's details. Ignore them, or check **Hide Info on Plugins Screen**.

</details>

## Technical details

- Setting key: `lmt_disable_plugin_info`.
- The weekly check is the `wplmi/fetch_plugin_data` cron event. The check
  after activating or updating plugins, and each new try, is a one-off
  `wplmi/fetch_queued_plugin_data` event with the plugin slugs as argument.
- Both use the WordPress.org plugin information API (`plugins/info/1.2`), up
  to 50 plugins per request, with a 10-second timeout (5 seconds when the
  **Plugins** screen runs a late check).
- The `wplmi_plugin_api_lock` option makes sure only one check runs at a
  time; the `wplmi_plugin_api_backoff` transient stops the **Plugins** screen
  from trying for an hour after WordPress.org could not be reached.
- Data is saved in the `wplmi_plugin_api_data` option.
- Developers can change the added items with the `wplmi/plugin_links`
  filter. See [Hooks](../developers/hooks.md) and
  [Data reference](../developers/data-reference.md).

---

**Related:** [Editor & Admin tab](../settings/editor-admin-tab.md) ·
[Tools tab](../settings/tools-tab.md) ·
[Data reference](../developers/data-reference.md)
