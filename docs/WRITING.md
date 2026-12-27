# Writing guide for the WP Last Modified Info docs

Read this before you write or edit a page in `docs/`. The docs describe
WP Last Modified Info **1.9.10**.

The docs are plain GitHub Markdown. GitHub renders them as they are when you
browse the `docs/` folder; there is no build step.

## Source of truth

The plugin code in this repository is the only source of truth. Start with
`AGENTS.md` (architecture map), `readme.txt` (features and changelog),
`inc/Pages/Dashboard.php` (settings tabs and field labels),
`inc/Api/Callbacks/ManagerCallbacks.php` (every settings field: options,
defaults, descriptions) and `templates/admin.php` (settings screen, Tools and
Help tabs).

## Accuracy rules (most important)

1. **Every statement must come from the code.** Read the class, template or
   JS before you describe a screen, option, default or behavior. If you cannot
   confirm something, leave it out. Never invent options, limits, defaults,
   menu names or behavior.
2. **Use the exact UI wording.** Menu items, tab names, field labels, buttons
   and notices are quoted exactly as the `__()` / `esc_html_e()` strings in
   the code (or the JS `__()` strings for the block editor). Write UI labels in
   **bold**: "Go to **Settings → WP Last Modified Info** and open the
   **Schema** tab."
3. **Defaults** come from `ManagerCallbacks.php` (the value shown on the
   settings screen) and the `get_data()` / `get_list()` default in the code
   that reads the setting. If the two disagree, say what the code does.
4. Never write secrets, real e-mail addresses or customer data. Use
   `editor@example.com`, `Jane Doe` and similar placeholders.
5. Requirements: WordPress 4.7+, PHP 7.0+. The blocks need WordPress 5.8+.
   The Elementor dynamic tags need Elementor Pro.

## Audience and tone

Write for a **non-technical site owner** who may be new to WordPress. The
`developers/` pages are the only exception; they may stay technical.

- **Start every page with an "In short" box** right after the title:

  ```md
  > [!TIP]
  > **In short:** one to three plain sentences: what this does for you and
  > when you would use it.
  ```

- **Explain words the first time you use them**, or link to the
  [glossary](getting-started/glossary.md): modified date, published date,
  template, placeholder, shortcode, template tag, block, widget, post type,
  archive, schema / structured data, JSON-LD, CSS selector, meta box,
  custom field, REST API, hook / filter.
- **Tasks first, details later.** Order: In short → what you need first (if
  anything) → numbered steps → what each option does → examples → "How it
  works" → common questions. Internals (meta keys, option names, hooks) go in
  a final **Technical details** section or in `developers/`.
- **One idea per sentence.** Sentences under ~20 words, paragraphs of 1–3
  sentences. Use lists for anything with 3+ parts.
- **Say where to click, every time.**
- **Give a real-world example** for any option whose effect isn't obvious.
- **Tell readers what is safe.** Use a `[!CAUTION]` box before anything that
  can surprise them (changes dates on many posts, deletes data, e-mails
  people).
- US English, second person ("you"), present tense. No marketing hype; no
  "simply", "just", "easily", "seamlessly".
- Page titles and headings in sentence case ("Lock the modified date").

## Page format

```md
# Lock the modified date

> [!TIP]
> **In short:** …

Intro paragraph…

## Lock one post

1. Open the post in the editor.
2. …

## Common questions

<details>
<summary>Does locking change the published date?</summary>

No. …

</details>

---

**Related:** [Change the modified date](change-modified-date.md) ·
[Bulk edit](bulk-edit.md)
```

- One `#` heading per page (the title). Body headings start at `##`.
- Notes use GitHub alerts: `> [!NOTE]`, `> [!TIP]`, `> [!IMPORTANT]`,
  `> [!WARNING]`, `> [!CAUTION]`. Use `[!CAUTION]` for things that change
  many posts or delete data.
- Option references: a table (`| Option | What it does | Default |`) for
  simple options, or a `###` heading per option when an option needs more
  than one sentence.
- FAQ answers go in `<details><summary>…</summary>` blocks (leave a blank line
  after `<summary>…</summary>` so the Markdown inside renders).
- Code (shortcodes, PHP, CSS, JSON) in fenced blocks with a language:
  `text` for shortcodes, `php`, `css`, `json`, `html`.
- Placeholders such as `%post_modified%` always go in backticks.
- **Links are relative to the file and end in `.md`:**
  `[Shortcodes](../show-the-date/shortcodes.md)`,
  `[the Display tab](../settings/display-tab.md#display-method)`. Only link to
  files in the page list below. Link generously between related pages.
- End every page with a `---` line and a **Related:** line of 2–4 links.
- No screenshots yet. Don't add image placeholders.

## Page list

A new page also goes in `docs/_sidebar.md`, the menu of the docs website (see "Docs website" in `AGENTS.md`). Its links start with `/`.

Each file is `docs/<path>`. The home page `docs/README.md` links to all of
them in this order.

### getting-started/
1. `introduction.md` — What the plugin does and why the modified date matters (visitors trust fresh content, search engines read `dateModified`). Tour of every feature with links.
2. `installation.md` — Requirements, install from WordPress.org (Plugins → Add New), activate, where the settings are (**Settings → WP Last Modified Info**), the tabs (Display, Template Tags, Schema, Notifications, Editor & Admin, Tools, Help), what is on by default after install, plugin action links.
3. `quick-start.md` — Show "Last Updated on …" on posts in a few steps, check it on the site, then change the template and lock one post.
4. `glossary.md` — Plain definitions with `##` headings per term (so pages can link `glossary.md#modified-date`).

### show-the-date/
1. `automatic-display.md` — Display tab (Automatic Display, Date and Author, HTML Template sections) in depth: Show Info on Frontend, Display Method (before content, after content, replace original with CSS selectors), date type (date vs human readable), format, Published & Modified Time Gap, author display, custom author, archives, post types; how it decides when to show; Elementor pages; per-post Hide on Frontend.
2. `html-template.md` — The HTML template: every `%placeholder%` (from `PostView::generate()`, Shortcode and TemplateTags), what each prints, escaping, allowed HTML, "ago" belongs in the template, examples (date only, with author link, with icon via CSS class), default template.
3. `shortcodes.md` — `[lmt-post-modified-info]`, `[lmt-page-modified-info]`, `[lmt-site-modified-info]`, `[lmt-template-tags]`: every attribute, defaults, examples, security limits on `id`, `template`, `author_id` and `%author_email%`; using `do_shortcode()` in a theme.
4. `template-tags.md` — The Template Tags tab options and the PHP functions `the_last_modified_info()` / `get_the_last_modified_info()` with parameters; where to put them in a theme (single.php etc.); child theme advice.
5. `blocks.md` — The blocks: Modified Date, Modified Date Template, Site Modified Date (names, settings in the sidebar, use in Query Loop / block themes, styles). Recently Updated Posts block is covered on its own page (link).
6. `recently-updated-posts.md` — The widget, the `[lmt-recently-updated-posts]` shortcode and the block: every option, defaults, limits, which posts are listed (only posts edited after publishing), styling classes.
7. `replace-published-date.md` — Display tab **Theme's Published Date**: replace or remove the published date that themes show; how it differs from Display Method "replace original"; theme compatibility notes.
8. `styling.md` — Custom CSS setting (Display tab), the CSS classes and wrappers the plugin outputs (read the code for each class), examples (hide author, inline, icon), no `<style>` tag needed.

### editor/
1. `change-modified-date.md` — Change the modified date by hand: classic editor (submit box "Updated on: Edit"), block editor (sidebar row), quick edit; rules (not earlier than published date when locked, valid dates only); scheduled and new posts.
2. `lock-modified-date.md` — Lock Modified Date per post (classic, block editor, quick edit), **Lock Modified Date of New Posts** setting, **Lock Modified Date** tool (Check All / Un-Check All) on the Tools tab for all posts, **Lock Modified** post list view, WooCommerce stock changes and reviews, what locking does and does not stop.
3. `hide-on-frontend.md` — Hide on Frontend per post in classic and block editors; what it hides and what it does not, the `wplmi/default_checkbox_check` filter.
4. `bulk-edit.md` — Bulk edit on the Posts screen: set modified date and lock status for many posts, "No Change", which posts are skipped.
5. `admin-columns.md` — The "Last Modified" column on post lists (what it shows, lock icon, sorting, width), the **Lock Modified** view, the Users screen column, Admin Post Order.
6. `admin-bar-and-dashboard.md` — Show on Admin Bar, the "Last Updated" dashboard widget (number of posts, Configure), the "post updated" notice with the modified date.

### seo/
1. `schema.md` — Schema tab: Schema Markup Mode options (what each outputs), post types, Enhanced Schema Support, how to test with Google's Rich Results Test, the inline microdata mode, compatibility with SEO plugins.
2. `seo-plugins.md` — How the plugin works with Yoast SEO, Rank Math, All in One SEO and others (read `BlockEditor.php`, `Schema.php` and any SEO integration in the code); sitemaps' lastmod and the lock.
3. `post-sorting.md` — Frontend Post Order and Admin Post Order: what each choice does, where it applies (home, category, tag; admin lists), multisite note.

### more-features/
1. `email-notifications.md` — Notifications tab: every option, the subject and body placeholders, the change diff, who gets it, draft changes, testing tips.
2. `woocommerce.md` — Products: modified date column, locking products against stock/order/review changes, what is excluded (orders, refunds), HPOS.
3. `elementor.md` — Auto insert on Elementor-built pages, Elementor Pro dynamic tags (each tag and its settings).
4. `page-builders-and-custom-field.md` — The `wp_last_modified_info` custom field for Divi Dynamic Content and other builders/themes; **Custom Field Date Time Format** setting.
5. `plugins-screen-info.md` — **Hide Info on Plugins Screen**: the update date, rating and "Tested up to" info shown on the Plugins screen, how often it refreshes, privacy (requests to wordpress.org).
6. `rest-api.md` — The `modified_by` field and the `modified` field in the REST API, for non-developers who connect apps; link to developers.

### settings/
One page per tab. Each follows the tab's sections in screen order (`##` per section title) and lists **every** field as a table or `###` per field: label, what it does, choices, default, link to the feature page.
1. `overview.md` — The settings screen: where it is, header, tabs and their sections, tab addresses (`#display` …), the Preview box, saving (save bar, **Save Changes**, Ctrl+S / ⌘S, status messages), fields and sections that hide, sidebar, who can see it (`manage_options`).
2. `display-tab.md` 3. `template-tags-tab.md` 4. `schema-tab.md` 5. `notifications-tab.md` 6. `editor-admin-tab.md` 7. `tools-tab.md` (Lock Modified Date, Export Settings (download and Copy), Import Settings (file and paste), Reset Settings, and what each touches) .

### help/
1. `faq.md` — Frequent questions in `<details>` blocks: date only without time, hide from visitors but keep for search engines, theme shows published date, caching, translations, multisite, "Updated" appears on every save, show only when modified after a gap, etc. Each answer short with a link.
2. `troubleshooting.md` — Info not showing (setting off, post type, archives, gap, hidden post, Elementor, caching, theme `the_content`), wrong date, wrong author, replace mode not working (CSS selector), e-mails not arriving, schema not detected.
3. `changelog.md` — Version history from `CHANGELOG.md` and `readme.txt`: 1.9.x in detail (New / Bug fixes / Security), older versions briefly; link to `changelog.txt` for 1.8.x and earlier.

### developers/
1. `hooks.md` — Every action and filter. Search the code for `do_filter(`, `do_action(`, `apply_filters(`, `do_action(`; the `Hooker` trait adds the `wplmi/` prefix. For each: full name, when it runs, parameters, return value, example. Group by area. Note misspelled hook names that must keep their spelling.
2. `php-functions.md` — `get_the_last_modified_info()`, `the_last_modified_info()`; the shortcodes from PHP with `do_shortcode()`; blocks' attributes for `register_block_type` users.
3. `rest-api.md` — REST fields: `modified_by`, how `modified` and `meta._lmt_disableupdate` / `meta._lmt_disable` are accepted on update, permissions.
4. `data-reference.md` — Options (`lmt_plugin_global_settings` keys and others), post meta, user meta, transients, cron events, what uninstall deletes and when.
</content>
</invoke>
