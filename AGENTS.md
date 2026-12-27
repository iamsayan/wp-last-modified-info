# AGENTS.md

Guide for AI coding agents (and humans) working on **WP Last Modified Info**, a WordPress plugin that shows, edits, locks and exposes the last modified date of posts.

- Slug / text domain: `wp-last-modified-info`
- PHP namespace: `Wplmi\` (PSR-4, mapped to `inc/`)
- Hook prefix: `wplmi/` (see "Hooks" below)
- Requirements: WordPress 4.7+, PHP 7.0+. Tested up to the version in `readme.txt`.
- Released to wordpress.org by `.github/workflows/deploy.yml` when a GitHub release (not a pre-release) is published.
- Test builds: `.github/workflows/dev-build.yml` puts a zip of every push to `master` on the `dev-build` pre-release (see "Test builds").

## Project layout

```
wp-last-modified-info.php   Bootstrap: version, constants, requirement check, loads vendor/autoload.php
functions.php               Public template tags: get_the_last_modified_info(), the_last_modified_info()
uninstall.php               Deletes data only when "Delete Data on Uninstall" is on
inc/
  Loader.php                List of service classes; each gets ->register() called on load
  Base/                     Activation, deactivation, assets, notices, settings import/export/reset (PluginTools)
  Api/                      Settings API wrapper and the settings field callbacks
  Pages/Dashboard.php       Settings page, its tab/section/field layout (get_layout()) and the save sanitizer
  Pages/Preview.php         Output shown in the settings screen preview (also sent by the wplmi_process_preview AJAX action)
  Helpers/                  Traits: Hooker (hooks), SettingsData (options/meta), HelperFunctions, Ajax, Fields
  Core/
    Frontend/               PostView (auto insert), Shortcode, TemplateTags, Schema (JSON-LD and replacements),
                            RecentlyUpdated (list renderer + [lmt-recently-updated-posts]) and RecentlyUpdatedWidget
    Backend/                EditScreen (classic, quick and bulk edit, and the save logic), BlockEditor, AdminColumn,
                            UserColumn, MetaBox, MiscActions, PostStatusFilters, DashboardWidget, PluginsData, WooCommerce
    Elementor/              Dynamic tags (only when Elementor Pro is active); date/time tags share Modules/DateTagTrait
    Blocks.php, RestApi.php, AdminBar.php, Notification.php
  compat.php                Fallbacks for WordPress functions newer than 4.7 (for example wp_is_uuid()), each behind function_exists()
templates/admin.php         Settings page markup: header, tabs, preview, save bar, Tools, Help and sidebar
assets/js/*.js              Admin scripts (jQuery). Each has a committed *.min.js that is the file actually enqueued.
                            react-jsx-runtime.js is the stand-in for WordPress 5.8–6.5 (see "How the plugin works")
assets/css/*.sass           Admin styles, compiled to committed *.min.css with `npm run build:css` (or `npm run watch:css` while editing)
assets/block-editor/src/    Block editor sidebar control (React); built to assets/block-editor/build/ (git-ignored)
assets/block-editor/entity-fields.js  Hand-written script module of the `modified` post summary field (WordPress 7.2+); not built
blocks/src/                 Four blocks (post-modified-date, post-template-tag, site-modified-date, recently-updated-posts); built to blocks/build/ (git-ignored).
                            The two date blocks share blocks/src/shared/date-block-edit.js
docs/                       User documentation (GitHub Markdown), also served as a Docsify site on GitHub Pages; not shipped to wordpress.org
vendor/                     Committed Composer autoloader (no third-party packages)
tools/                      Dev tools with their own composer.json (phpcs, phpcbf, PHPStan); tools/vendor is git-ignored and tools/ is not shipped
```

## Build and check

```bash
npm ci && npm run build      # builds assets/block-editor/build, blocks/build and assets/css/*.min.css
composer dump-autoload       # after adding or renaming a class under inc/
for f in $(git ls-files '*.php' | grep -v '^vendor/'); do php -l "$f"; done
```

- `assets/js/*.min.js` are not built by npm. After editing `assets/js/edit.js`, `post.js` or `admin.js`, regenerate the matching `.min.js` (for example `npx terser assets/js/edit.js -c -m -o assets/js/edit.min.js`) and commit both.
- The `build/` folders are git-ignored; CI builds them before deploying. `BlockEditor::assets()` skips enqueueing when the build is missing.
- `phpcs.xml` holds the coding standard (WordPress rules with some exclusions). Run `composer tools` once to install phpcs into `tools/vendor`, then `composer lint` (check) and `composer fix` (phpcbf). Without arguments they take the PHP files changed since `master`; name files to go wider (`composer lint -- inc/Some/File.php`). Never run `composer fix` on the whole plugin: older files would be rewritten everywhere. Never add these tools to the root `composer.json`: its `vendor/` is committed and shipped.
- `composer analyze` runs PHPStan (level 5, `phpstan.neon.dist`) on `inc/` and the root PHP files; Elementor modules are skipped because Elementor is not installed for it. Errors that were already there are in `phpstan-baseline.neon`, so it reports only new ones: fix those, do not add them to the baseline. After fixing old ones, `composer analyze-baseline` rewrites the baseline. PHPStan cannot check below PHP 7.1, so PHP 7.0 syntax is still on you.
- There is no automated test suite; check changes by hand on a local WordPress site, with both the classic and block editors.
- `composer pot` regenerates `languages/wp-last-modified-info.pot` (needs WP-CLI, for example `brew install wp-cli`).

## How the plugin works

- **Settings** are one option, `lmt_plugin_global_settings`, an array with keys starting `lmt_`. Read them with `$this->get_data( 'lmt_key', $default )`. `is_enabled( 'key' )` and `is_equal( 'key', $value )` add the `lmt_` prefix themselves, so pass the key **without** it.
- **A setting that was never saved returns the default you pass to `get_data()`.** Always pass the same default the settings screen shows, and treat an unsaved value as "off" or "default".
- **Multi-selects** (post type lists, archives) are not sent when empty, so `get_data()` would bring the default back. Read them with `get_list( 'lmt_key', $default )`: the default applies only until the settings are first saved. Use the same default in `ManagerCallbacks` and in the code that reads it.
- **Settings screen layout:** `Dashboard::get_layout()` lists the tabs (Display, Template Tags, Schema, Notifications, Editor & Admin), their sections and each section's fields (a `ManagerCallbacks` method => label). The same list registers the fields with the Settings API and draws the page (`AdminCallbacks::render_tab()`), so add or move a field there only. Moving a field never changes its option key. A field row is `.wplmi-field.wplmi_el_{method}`; `admin.js` hides rows by `condition`/`show_if` and hides a section when all its rows are hidden. Tools and Help are plain markup in `templates/admin.php`. The tab keys are also the page addresses (`#display`); old `#post` and `#misc` map to Display and Editor & Admin.
- **Saving settings:** the form, the file import and the paste import all go through `Dashboard::sanitizeOutput()`, which keeps only `lmt_*` keys. Add a key there when it needs more than `sanitize_text_field()`.
- **Post meta used by the plugin:**
  - `_lmt_disableupdate` (`yes`/`no`): Lock Modified Date. Added to new posts by `EditScreen::lock_new_post()` when `lmt_lock_new_posts` is on; a locked date is never kept earlier than the publish date.
  - `_lmt_disable` (`yes`/`no`): Hide on Frontend.
  - `_wplmi_last_modified`: copy of `post_modified`, used to restore the date of locked WooCommerce products after WooCommerce saves them.
  - `wp_last_modified_info`: formatted date for themes and page builders. Stored on save, but `MiscActions::custom_field_value()` formats it on read (`get_post_metadata`) with the `lmt_custom_field_format` setting, so format changes apply to all posts.
  - `wplmi_bulk_update_datetime`: one-shot flag for bulk edit.
- **Saving the modified date:** everything goes through `EditScreen::update_data()` on `wp_insert_post_data`. It handles bulk edit, the block editor (REST fields `modified` and `meta._lmt_disableupdate`, mapped in `BlockEditor::modified_params()`) and the classic editor / quick edit (`wplmi_modified`, `wplmi_change`, `wplmi_disable`, `mmm`, `jjm`, `aam`, `hhm`, `mnm`, `ssm`). The date chosen in the block editor is kept in a one-minute transient (`wplmi_temp_date_{ID}`) so the follow-up meta-box request does not overwrite it.
- **Time zones:** `post_modified` and `post_date` are site-local; the `_gmt` columns are UTC. `get_post_time( 'U', false )`, `get_post_modified_time( 'U', false )` and `current_time( 'U' )` all return site-local timestamps, so compare them only with each other. Never mix in a `true` (GMT) value.
- **Templates:** `PostView::generate()` replaces the `%placeholders%` and runs the result through `wp_kses()`. Human-readable dates do not include "ago"; that word belongs in the user's template.
- **Which post types the plugin manages:** `HelperFunctions::manages_post_type()` (post types with an admin screen and WooCommerce variations, not revisions or orders; filter `wplmi/manages_post_type`). Use it for anything about saving or editing the modified date. For locking many posts at once (**Lock Modified Date of New Posts**, **Check All**) use `lockable_post_types()`: the managed types without WordPress's own media, patterns, menus and templates. `get_post_types()` (public types) is for settings lists and frontend output.
- **Author links:** use `public_author_url()` / `has_public_posts()` (`HelperFunctions`) for any link to a user. The author archive address contains the login name, so link it only for users who have published posts.
- **Shared frontend helpers** live in `PostView` (extended by `Shortcode` and `TemplateTags`): `format_modified()` (date or time since the change), `is_past_gap()` (published/modified gap) and `get_author_id()` (last editor, custom author or post author). Use them instead of repeating the logic. Filters: `wplmi/post_datetime_format` receives a date **format**; `wplmi/post_formatted_date` receives the formatted date.
- **Template placeholders:** `PostView::generate()` escapes text values (names, e-mail) before replacing them, then runs `wp_kses()`; keep new placeholders escaped too, since templates may use them inside attributes.
- **Shortcode attributes are author input:** any author can type a shortcode, so attributes must not reveal data the visitor or that author could not see (see `Shortcode::render()`: readable posts only, `%author_email%` only for authors who can list users).
- **Recently updated list:** `RecentlyUpdated::render()` builds the list for the widget, the shortcode and the block (`Blocks::recently_updated()`); add options there and in `defaults()`. Its query sets `wplmi_updated_only`, which the `posts_where` filter turns into `post_modified > post_date`. `RecentlyUpdatedWidget` extends `WP_Widget`, so it is only referenced from `widgets_init`.
- **WooCommerce** sets `post_modified` to now on every product save, also right after the editor saved it. `WooCommerce::update_product()` (on `woocommerce_update_product`) then writes back, in this order: a date picked or kept in this request (`EditScreen::kept_date()`), the saved date of a locked product, or the date read on `woocommerce_*_before_set_stock` just before an order or refund changed the stock. Any other save of an unlocked product keeps the new date.
- **Front end or admin:** for output that must also apply to posts a theme loads through `admin-ajax.php`, check `is_frontend_request()` (`HelperFunctions`), not `is_admin()`, which is true for every AJAX request.
- **Hook callbacks** must not require more arguments than the hook's first one: themes and plugins run core hooks themselves with fewer (PHP 7.1+ then stops with `ArgumentCountError`). Give the extra parameters defaults and return early when they are missing.
- **Stored text is not slashed:** `options.php` and the import save option values without added slashes, so never run `wp_unslash()` / `stripslashes()` on values read back from the settings (it removes backslashes users typed, as in CSS).
- **Elementor:** Elementor replaces the content of its pages at `the_content` priority 9, so `PostView` inserts the info at priority 5 for normal posts and at priority 20 (`show_info_elementor()`) for Elementor-built ones. The dynamic tags load only with Elementor Pro.
- **Older WordPress versions:** the blocks and the block editor control are built with `@wordpress/scripts`, whose output depends on the `react-jsx-runtime` script that WordPress has only from 6.6. `Blocks::register_jsx_runtime()` registers `assets/js/react-jsx-runtime.min.js` under that name when WordPress lacks it, so both work from 5.8. In the editor control, read APIs that older versions name differently with a fallback (see the top of `post-modified-field/index.js`), and check each new WordPress API against the oldest supported version before using it. New WordPress PHP functions go in `inc/compat.php` or behind `function_exists()`.
- **Modified row in the block editor:** on WordPress 7.2+ `BlockEditor` registers a `modified` field with the Entity Fields API (`wp_entity_fields_api_init`) and puts it after `date` in the post summary form (`get_entity_view_config_posttype_{type}` at priority 1, rebuilt from `_wp_get_default_posttype_form()` because the config can only append). Its JS parts are `entityFieldParts` in `post-modified-field/index.js`, exposed on `window.wplmiEntityFields` and read by `entity-fields.js`. Elsewhere (and when `wplmi/post_summary_field` returns false) the same editor is shown through `PluginPostStatusInfo`; the localized `entityField` flag decides which.
- **Plugins screen info** (`PluginsData`): one request to the wordpress.org plugin information API for up to 50 slugs, never on visitors' pages and never inside the request that activates or updates plugins (those are scheduled at `shutdown` as one `wplmi/fetch_queued_plugin_data` event). Every fetch holds the `wplmi_plugin_api_lock` option lock (`INSERT IGNORE`), so only one runs at a time; failed slugs are retried an hour later, three tries at most. `catch_up()` runs events that are more than ten minutes overdue when the Plugins screen is opened, for sites where WP-Cron does not run. Do not add loopback or background requests here, and never call `check_ajax_referer()`, `wp_die()` or anything that can stop the request from hooks that run inside other requests (`activate_plugin`, `upgrader_process_complete`): in 1.9.8 that made WordPress's own `update-plugin` AJAX request fail with 403 `-1`.
- **Admin scripts:** `assets/js/admin.js` uses `showAlert()` / `showProgress()` for its dialogs; every AJAX call needs `.fail()` handling so a dialog never stays open. `edit.js` depends on core's `inline-edit-post` script.

## Rules for changes

- **Security first.** Every AJAX handler needs both `$this->verify_nonce()` and a capability check (`manage_options` for settings, `edit_post` for a post). Escape at output (`esc_html`, `esc_attr`, `esc_url`, `esc_textarea`, `wp_kses_post`). Put admin-controlled strings inside `<script>` only through `wp_json_encode()`. Validate every date format with `validate_date_format()` (it also rejects escaped `< > " ' &`) and dates with `EditScreen::is_valid_datetime()` before saving.
- **Back compatibility.** Option keys, meta keys, shortcode names and attributes, block names, CSS classes and `wplmi/*` hooks are public. Do not rename or remove them; add new ones instead. To fix a hook's name, call `$this->do_filter_renamed( 'old_name', 'new_name', 'version', $value, … )` (`Hooker` trait): the old name keeps working with a deprecation notice.
- **PHP 7.0 syntax only:** no typed properties, arrow functions, union types, `match`, nullsafe operator or named arguments. Make sure the code also runs on current PHP 8.x without deprecation notices.
- **Hooks:** register them in a class's `register()` method using the `Hooker` trait (`$this->action()`, `$this->filter()`). Use `$this->do_filter( 'name', ... )` / `$this->do_action()` for plugin hooks; these add the `wplmi/` prefix. Hooks needed by REST or front-end requests must not be registered only on `admin_init`.
- **New classes:** put them under `inc/` with the matching namespace, add them to `Loader::get_services()` if they need `register()`, then run `composer dump-autoload`.
- **WooCommerce and other plugins:** guard calls with `function_exists()` / `class_exists()`. Never write to another plugin's tables.
- **Translations:** every user-facing string uses the `wp-last-modified-info` text domain, with a `translators:` comment when it has placeholders. Date formats shown to users (`'M j, Y'`, `'g:i a'`) are translatable too.
- **Links to the docs:** build them with `$this->docs_url( 'folder/page.md', 'anchor' )` from the `HelperFunctions` trait; never hard-code the docs address. It is the only place to change if the docs move (for example to the GitHub Pages site).
- **No copies:** before adding code, look for an existing helper (see above). Markup repeated across forms (for example the month list in `EditScreen::month_options()`) belongs in one method.

## Keep everything in sync (required for every change)

A change is not done until every place that describes it says the same thing. Do this in the **same change** as the code, without being asked; never leave it for "later" or for the release. If a step does not apply, skip it, but check each one.

### What to update

| When you change… | Also update |
| --- | --- |
| Anything users or developers can notice (behavior, a setting, label, default, notice, shortcode, block, widget, hook, REST field, meta key) | The changelog in **three places**: `CHANGELOG.md`, `== Changelog ==` in `readme.txt`, and `docs/help/changelog.md`, all under the unreleased (top) version |
| A settings field: its label, choices, default or help text (`ManagerCallbacks.php`, `Dashboard.php`) | `docs/settings/<tab>-tab.md`, the feature page that explains it, and `docs/developers/data-reference.md` if the option key or default changed |
| Frontend output: templates, placeholders, CSS classes, wrappers (`PostView`, `Shortcode`, `TemplateTags`, `Schema`, `RecentlyUpdated`) | The pages in `docs/show-the-date/` (and `docs/seo/schema.md` for schema), plus the placeholder list under the template boxes if a placeholder was added |
| A shortcode or its attributes | `docs/show-the-date/shortcodes.md` (or `recently-updated-posts.md`), the shortcode list in `README.md` and the "Which shortcodes are available?" FAQ in `readme.txt` |
| A block (`blocks/src/`) or the block editor sidebar (`assets/block-editor/src/`) | `docs/show-the-date/blocks.md` (or the matching `docs/editor/` page), then rebuild with `npm run build` |
| Editor, list screen, bulk/quick edit, locking, admin bar, dashboard widget (`inc/Core/Backend/`, `assets/js/`) | The matching `docs/editor/` page; regenerate the `.min.js` you changed |
| Notifications, WooCommerce, Elementor, the `wp_last_modified_info` custom field, the Plugins screen, REST | The matching `docs/more-features/` page; REST also `docs/developers/rest-api.md` |
| A hook (added, removed, new parameter, new default) | `docs/developers/hooks.md` (name, when it runs, parameters, example) |
| An option, post meta, user meta, transient, cron event, or what uninstall/reset deletes | `docs/developers/data-reference.md` |
| A main feature added or removed | The feature lists in `README.md` and `readme.txt` (Description), `docs/getting-started/introduction.md` and `docs/README.md` |
| Requirements (WordPress or PHP version) | `$wordpress_version`, `$php_version` and the header Description in `wp-last-modified-info.php`, `readme.txt` header, `README.md` (badges and Requirements), `docs/getting-started/installation.md`, `docs/WRITING.md`, this file |
| A docs page added | Link it from `docs/README.md` and add it to `docs/_sidebar.md` (the link checker fails if it is missing) |
| A docs page renamed, moved or a heading renamed | Every link to it: other docs pages, `README.md`, and the links the plugin opens (`grep -rn "docs_url(" inc templates`) |
| A file, class or folder layout | "Project layout" and "How the plugin works" in this file |
| A user-facing string | Use the text domain and a `translators:` comment; the `.pot` is regenerated at release (`composer pot`) |
| Something behaves differently after an update (a migration, a removed option, a changed default) | `== Upgrade Notice ==` in `readme.txt` for the unreleased version |

### How to write the entries

- **Changelog:** one line per change, under **New**, **Improvements**, **Bug fixes** or **Security** (the headings already used for that version). Start with `Added:`, `Improved:`, `Fixed:` or `Security:`, and say what the user sees, not the code (name the setting, screen or shortcode in **bold** or `code`). Keep the three changelogs in the same order and meaning; `docs/help/changelog.md` may group lines by area and uses plain sentences without the prefix.
- **Docs:** follow `docs/WRITING.md` (exact UI labels from the code, defaults from the code, plain language, relative `.md` links). Describe only what the code does now; remove text that describes old behavior.
- **README.md and readme.txt** describe the plugin as it is now; they are not changelogs. `readme.txt` must stay valid for wordpress.org: keep the header fields, a short description under 150 characters and at most 5 tags.

### Before you call it done

1. `php -l` every PHP file you changed and run `composer lint` and `composer analyze` (see "Build and check"). Fix the errors in lines you changed; older ones can stay.
2. `python3 .github/scripts/check-docs-links.py` reports 0 problems.
3. Search the docs for the old behavior or label you changed (`grep -rn "old label" docs README.md readme.txt`) and fix what is left.
4. In your summary, list the docs and changelog files you updated.

`docs/` holds the user docs as plain GitHub Markdown (no build). `docs/README.md` is the index. `docs/` and `.github/` are in `.distignore`, so they are not shipped to wordpress.org.

### Docs website

The same Markdown files are also a website on GitHub Pages (repository **Settings → Pages**: source "Deploy from a branch", branch `master`, folder `/docs`). The site is [Docsify](https://docsify.js.org/), which renders the `.md` files in the browser, so there is no build and the pages read the same on github.com.

- `docs/index.html` loads Docsify from jsDelivr at pinned versions with `integrity` hashes. To upgrade, change the version and compute the new hash from the published file (`openssl dgst -sha384 -binary FILE | openssl base64 -A`); a wrong hash stops the site from loading.
- `docs/_sidebar.md` is the site menu. Its links start with `/` (from the `docs/` folder), because Docsify reads relative links in the sidebar from the current page.
- `docs/theme.css` holds the colors and small style changes; `docs/.nojekyll` stops GitHub from running Jekyll on the folder.
- Preview locally with `python3 -m http.server 8300 --directory docs` and open `http://127.0.0.1:8300/`.
- Pages keep using relative `.md` links and GitHub alerts (`> [!TIP]`); Docsify turns both into site links and callout boxes. Do not add front matter or Docsify-only syntax to the pages.

## Test builds

To let someone test a fix before it is released, share the zip of the `dev-build` pre-release: https://github.com/iamsayan/wp-last-modified-info/releases/download/dev-build/wp-last-modified-info.zip

- `.github/workflows/dev-build.yml` rebuilds it on every push to `master` that changes plugin code (not docs or Markdown), and from **Actions → Development build → Run workflow** for any branch. The link stays the same; the tag moves to the new commit.
- The version inside is always the one in the plugin file, never the next one: `1.9.10-dev.<commit>` while `v1.9.10` is not released, and `1.9.10.1-dev.<commit>` after that. WordPress does not offer the current release as an update over it, and the next release (1.9.11, 1.10.0 or 2.0.0) replaces it.
- To build the same zip locally: `npm run build && npm run zip`, which writes `dist/wp-last-modified-info.zip` (git-ignored). `npm run zip -- 1.9.10.1-dev.test` sets a version.
- `deploy.yml` skips pre-releases, so the `dev-build` release never reaches wordpress.org. Never publish a pre-release meant for wordpress.org; publish a normal release.

## Images on wordpress.org

`.wordpress-org/` holds the banners, icons and screenshots. The SVN `assets/` folder is made identical to it, so **a file removed there is deleted on wordpress.org**. Keep the captions under `== Screenshots ==` in `readme.txt` in the same order.

`.github/workflows/assets.yml` publishes the images and `readme.txt` without a release when an image changes on `master`, or by hand (**Actions → Update images on WordPress.org → Run workflow**). It stops when other shipped files differ from the released version; the images then go out with the next release. It builds the blocks first, like `deploy.yml`.

## Releasing

1. Bump the version in `wp-last-modified-info.php` (header and `$version`), `readme.txt` (`Stable tag`), `package.json` and `package-lock.json`.
2. Update `Tested up to` in `readme.txt` to the latest WordPress release.
3. Add the entry to `CHANGELOG.md` and to `== Changelog ==` in `readme.txt` (newest first, with a release date). Older 1.8.x entries live in `changelog.txt`. The entries should already be there from each change (see "Keep everything in sync"); add the release date, and update the version in `docs/README.md` and `docs/WRITING.md`.
4. Publish a GitHub release (not a pre-release); the workflow builds the blocks and deploys to wordpress.org. Files listed in `.distignore` (including this file) are not shipped.
