# Troubleshooting

> [!TIP]
> **In short:** Find your problem below and work through the checks in
> order. Most problems come from a setting that is off, a post type that is
> not selected, or a cached page.

Before you start:

1. Clear the cache of your caching plugin, your host and your CDN.
2. Open the page in a private browser window, so you see what visitors see.
3. Check the page you are looking at is a single post, not a list of posts.

## The info does not show on my posts

Go to **Settings → WP Last Modified Info**, **Posts** tab, and check each of
these in order.

1. **Show Info on Frontend is off.** Turn it on and click **Save Settings**.
   It is off after install.
2. **The display method is not automatic.** **Modified Info Display Method**
   must be **Before Content** or **After Content**. **Manual (use shortcode)**
   adds nothing by itself. **Replace Published Date** needs a working CSS
   selector (see [below](#replace-published-date-does-not-work)).
3. **The post type is not selected.** **Enable for Post Type(s)** must list the
   type of the post, for example **Pages** for a page. Only **Posts** is
   selected by default. If the list is empty, nothing shows anywhere.
4. **You are on an archive.** **Disable Output on Archive(s)** hides the info
   on the listed pages. By default these are **Home Page**, **Author
   Archive**, **Post Category Archive**, **Post Tag Archive** and **Search
   Page**.
5. **The time gap is not reached.** With a **Published & Modified Time Gap**
   such as **7 days (168 hours)**, a post shows the info only if it was
   modified at least seven days after it was published.
6. **The template is empty.** **HTML Template to Display** must contain
   something. If you cleared it, the plugin prints nothing.
7. **The post hides the info.** Open the post in the editor:
   - Classic editor: in the **Modified Info** box, uncheck **Hide Modified
     Info on Frontend**.
   - Block editor: click the date in the **Modified** row and uncheck
     **Hide on Frontend**.

   See [Hide on frontend](../editor/hide-on-frontend.md).

### It is still missing

- **Your theme or builder does not use the normal post content.** The
  automatic display adds the info to the post content, inside the main
  WordPress loop. Some themes, page builders and custom templates print the
  content another way, and the info never gets added. Use
  **Manual (use shortcode)** and place a
  [shortcode](../show-the-date/shortcodes.md),
  [block](../show-the-date/blocks.md) or
  [template tag](../show-the-date/template-tags.md) where you want the info.
- **The page is built with Elementor.** The info is added after Elementor
  renders the page. It does not appear inside the Elementor editor preview.
  Check the live page. See [Elementor](../more-features/elementor.md).
- **The page is cached.** Clear every cache and check again.

## The shortcode shows nothing

`[lmt-post-modified-info]` (and `[lmt-page-modified-info]`) prints nothing
when:

- **Show Info on Frontend** on the **Posts** tab is off. The shortcode needs
  it on, even with **Manual (use shortcode)**.
- The template is empty, or the `template` attribute is empty.
- The post is inside the time gap (the `gap` attribute, or **Published &
  Modified Time Gap**).
- The page matches the `hide_archive` or `filter_ids` attribute.
- The `id` attribute points to a post the visitor cannot read, such as a
  draft or a private post.

The **Hide on Frontend** option of a post does not affect the shortcode. See
[Shortcodes](../show-the-date/shortcodes.md).

## The template tags or the Modified Date Template block show nothing

These use **HTML Template for Template Tags** on the **Template Tag** tab. The
template is stored when you first click **Save Settings**. After a fresh
install or a **Reset All Settings**, open the settings and click **Save
Settings** once. See [Template tags](../show-the-date/template-tags.md).

## The site modified date shows nothing

`[lmt-site-modified-info]` and the **Site Modified Date** block show the last
time anything was saved on the site. Right after install, or after **Reset All
Settings**, no save has been recorded yet. Save any post or page once.

## The date is wrong

- **It is the modified date, not the published date.** The plugin shows the
  last save. Compare with the **Last Modified** column on the **Posts**
  screen.
- **The time zone is wrong.** The plugin uses your site's time zone. Check
  **Settings → General → Timezone**.
- **Something else saved the post.** Imports, other plugins and WooCommerce
  stock changes can save a post and update its date. Lock the posts you want
  to keep. See [Lock the modified date](../editor/lock-modified-date.md).
- **Your custom date was not kept.** A modified date earlier than the
  published date is ignored. A locked post whose date would be earlier than
  its publish date gets the publish date. See
  [Change the modified date](../editor/change-modified-date.md).
- **Your date format is ignored.** If a format contains characters the plugin
  does not accept, it uses your site's date format instead. Use the usual
  WordPress date letters, spaces and `- _ : . , / ( ) @`. To print another
  character, put a backslash before it (`\a\t` prints "at"). A backslash
  before `<`, `>`, `"`, `'` or `&` is not accepted.
- **It reads "Last Updated on 3 days by …".** You chose **Human Readable
  Format** but kept the default template. Change the template to, for example,
  `Updated %post_modified% ago`. See
  [HTML template](../show-the-date/html-template.md).

## The author is wrong

- **The plugin shows the last editor.** `%author_name%` is the last user who
  saved the post, not always the writer. This is true even when the date is
  locked. To show the original writer, use `%original_author_name%`. To show
  one name on every post, set **Show Last Modified Author as** to **Custom
  Author** and choose **Set Custom Post Author**.
- **Older posts show a previous editor.** Before version 1.9.7, saves in the
  block editor did not record the editor. Those posts show the right name once
  they are saved again.
- **The name links to the author page, not a website.** `%author_url%` falls
  back to the author's archive page when the user has no website in their
  profile.

## Replace Published Date does not work

The **Replace Published Date** display method swaps your theme's date for your
template with a small script. Check:

1. **The CSS selector matches your theme.** The default, `ul li.meta-date`,
   fits only some themes. Right-click the date on your post, choose
   **Inspect**, and note the element's class. Enter it in **Enter the Post Date
   CSS Selector(s)**, for example `.entry-meta .posted-on`.
2. **You are on a single post.** The replacement runs on single posts and
   pages only, not on archives.
3. **The post qualifies.** **Show Info on Frontend** must be on, the post type
   must be in **Enable for Post Type(s)**, and **Hide on Frontend** must be
   off for the post.
4. **Only the first match changes.** If your selector matches a date in a
   "related posts" list first, make the selector more specific.
5. **Caching or script optimization.** Clear the cache. If an optimization
   plugin delays or combines scripts, exclude the page and test again.

If your theme cannot be matched, try **Convert to Modified Date** under **Post
Date Time Change or Removal** on the **Misc.** tab instead. See
[Replace the published date](../show-the-date/replace-published-date.md).

## Notification e-mails do not arrive

1. **Enable Notification on Post Update?** must be on, on the
   **Notification** tab.
2. The post type must be in **Select Post Types for Diff Detection**. Only
   **Posts** is selected by default.
3. **The change must be one the plugin compares.** An e-mail is sent only when
   the title, content, excerpt, author, slug, comment status or ping status
   changes. Changing only categories, tags or the featured image sends
   nothing.
4. **The first save of a new post sends nothing.** Edits after that do.
5. **Draft-to-draft edits** send nothing unless **Send Notification when Draft
   Changes?** is on.
6. **Check the recipients.** **Send Email to these Email Recipient(s)** takes
   e-mail addresses separated by commas. Invalid addresses are skipped. When
   the field is empty, the site admin e-mail is used.
7. **Check that your site can send e-mail.** The plugin uses WordPress's own
   mail function. If other WordPress e-mails (such as password resets) do not
   arrive either, set up an SMTP plugin. Look in the spam folder too.

See [E-mail notifications](../more-features/email-notifications.md).

## Search engines do not see the modified date

1. **Schema is off by default.** On the **Schema** tab, **JSON-LD Schema
   Markup Mode** starts at **Disable Schema Markup**.
2. **Default Mode (CreativeWork)** adds JSON-LD on single posts of the types
   in **Select Post Types for JSON-LD Markup** only. Only **Posts** is
   selected by default. Add **Pages** if needed.
3. **Inline Mode (MicroData)** adds `itemprop="dateModified"` to the date
   inside the plugin's visible info. It needs the info on the page
   (automatic display or shortcode), and it is not added on archives. If
   Google finds no page-level schema, turn on **Enable Enhanced Schema
   Support**.
4. **Compatibility Mode (Advanced)** adds nothing of its own. It changes the
   dates printed by your SEO plugin or theme into the modified date.
5. Clear the cache, then test the page again with a structured data testing
   tool, such as Google's Rich Results Test.

See [Schema](../seo/schema.md) and [SEO plugins](../seo/seo-plugins.md).

## The editor controls are missing

- **No Modified row in the block editor, or no "Updated on:" in the classic
  editor.** These are hidden on new posts that were never saved and on
  scheduled posts. Save the post as a draft first.
- **No Modified Info box in the classic editor.** It appears only when **Show
  Info on Frontend** is on, the display method is not **Manual (use
  shortcode)**, and the post type is in **Enable for Post Type(s)**. It is not
  shown on new or scheduled posts. In the block editor the same option is in
  the **Modified** panel instead.
- **No Modified Date blocks, no block editor control.** You need WordPress 5.8
  or newer for the blocks. If you installed the plugin from the GitHub source
  code, the built files are missing. Install it from WordPress.org.

## The lock does not seem to work

- **Another plugin changes the date.** Some plugins update posts in the
  background. WooCommerce stock and review changes are handled for locked
  products; other plugins may not be. See
  [WooCommerce](../more-features/woocommerce.md).
- **The lock was reset.** **Un-Check All** on the **Tools** tab unlocks every
  post. **Reset All Settings** removes every lock.
- **Something else changed.** The lock keeps the date only. The last editor
  name, e-mail notifications and the site modified date still update.

See [Lock the modified date](../editor/lock-modified-date.md).

## The recently updated list is empty

The list shows only published posts without a password that were modified
after they were published. The post being read is left out. A post locked
from the start keeps its publish date as its modified date, so it is not
listed. See
[Recently updated posts](../show-the-date/recently-updated-posts.md).

## Settings do not save

If you see "We could not process your request. Please reload the page and try
again.", the save request failed. Reload the settings screen, make your
changes again and click **Save Settings**. The **Save Settings** button is
usable again after an error, so you can retry right away.

## Still stuck?

Ask in the plugin's
[support forum on WordPress.org](https://wordpress.org/support/plugin/wp-last-modified-info).
Include your WordPress version, your theme, and the steps that show the
problem. Do not post passwords or other private data.

---

**Related:** [FAQ](faq.md) ·
[Automatic display](../show-the-date/automatic-display.md) ·
[Settings overview](../settings/overview.md) · [Changelog](changelog.md)
