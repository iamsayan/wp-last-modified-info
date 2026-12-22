# Hooks reference

> [!TIP]
> **In short:** this page lists every action and filter that WP Last
> Modified Info runs, with its full name, when it runs, its parameters and an
> example. Use them in a small custom plugin or your child theme's
> `functions.php` to change the plugin's output without editing its files.

A [hook](../getting-started/glossary.md#hook) lets your own code run
at a set point, or change a value before the plugin uses it.

## Naming

All plugin hooks start with `wplmi/`. Inside the plugin, `$this->do_filter(
'name', … )` and `$this->do_action( 'name', … )` add that prefix, so
`do_filter( 'schema_items', … )` is the filter `wplmi/schema_items`.

> [!IMPORTANT]
> Three schema filters were renamed in 1.9.8 because their old names were
> misspelled or had a doubled prefix. Use the new names:
>
> | Old name (deprecated) | New name |
> | --- | --- |
> | `wplmi/schema_datetime_fotmat` | `wplmi/schema_datetime_format` |
> | `wplmi/html_ouput` | `wplmi/html_output` |
> | `wplmi/wplmi_schema_description` | `wplmi/schema_description` |
>
> The old names still work: they run first, then the new name gets their
> result. With `WP_DEBUG` on, WordPress shows a deprecation notice when a
> callback is added to an old name.

### When to add your callback

Most hooks run late enough for a theme's `functions.php`. A few run while the
plugin itself loads, before themes load. To change those, add your filter in
a [must-use plugin](https://developer.wordpress.org/advanced-administration/plugins/mu-plugins/)
or a plugin that loads before this one:

- `wplmi/display_priority`
- `wplmi/elementor_display_priority`

`wplmi/enable_custom_fields_support` and `wplmi/post_type_args` run when each
post type is registered, which is usually on `init`.

## Contents

- [Plugin lifecycle](#plugin-lifecycle)
- [Automatic display, shortcode and HTML template](#automatic-display-shortcode-and-html-template)
- [Template tags](#template-tags)
- [Blocks](#blocks)
- [Recently updated posts](#recently-updated-posts)
- [Schema](#schema)
- [REST API](#rest-api)
- [Saving posts and the editors](#saving-posts-and-the-editors)
- [SEO plugin integration](#seo-plugin-integration)
- [Admin screens](#admin-screens)
- [Custom field and site date](#custom-field-and-site-date)
- [E-mail notifications](#e-mail-notifications)
- [Settings](#settings)
- [Elementor](#elementor)
- [Plugins screen](#plugins-screen)

---

## Plugin lifecycle

### `wplmi/loaded` (action)

Runs once, when the plugin file loads, after every plugin class has
registered its hooks. It does not run if the WordPress or PHP version is too
old.

**Parameters:** none.

```php
add_action( 'wplmi/loaded', function () {
	// WP Last Modified Info is active and ready.
} );
```

### `wplmi/fetch_plugin_data` (action, cron event)

A WP-Cron event scheduled weekly. The plugin hooks its own callback to it to
refresh the WordPress.org details shown on the **Plugins** screen. It does
nothing when **Hide Info on Plugins Screen** is on.

**Parameters:** none.

```php
// Refresh the Plugins screen details now instead of waiting a week.
do_action( 'wplmi/fetch_plugin_data' );
```

### `wplmi/fetch_queued_plugin_data` (action, cron event)

A one-off WP-Cron event, scheduled a minute after plugins are activated or
updated (one event for all the plugins of that request), and again an hour
later for plugins that got no answer. The plugin hooks its own callback to it
to fetch their details in one request. It does nothing when **Hide Info on
Plugins Screen** is on.

**Parameters:** `string[] $slugs` — plugin folder names; `int $attempt` — the
number of earlier tries (0 to 2).

```php
// Fetch the details of two plugins now.
do_action( 'wplmi/fetch_queued_plugin_data', [ 'woocommerce', 'elementor' ], 0 );
```

---

## Automatic display, shortcode and HTML template

These hooks change the info that the **Display** tab adds to post content, and
the output of `[lmt-post-modified-info]` / `[lmt-page-modified-info]`.

### `wplmi/display_priority` (filter)

The priority of the plugin's `the_content` callback for normal posts.

| | |
|---|---|
| **Runs** | Once, when the plugin loads (add it in a must-use plugin). |
| **Parameters** | `int $priority` — default `5`. |
| **Return** | `int` |

```php
add_filter( 'wplmi/display_priority', function () {
	return 20; // Run after most other content filters.
} );
```

### `wplmi/elementor_display_priority` (filter)

The priority of the `the_content` callback used for pages built with
Elementor. Elementor replaces the content at priority 9, so the info is added
after it.

| | |
|---|---|
| **Runs** | Once, when the plugin loads (add it in a must-use plugin). |
| **Parameters** | `int $priority` — default `20`. |
| **Return** | `int` |

### `wplmi/disable_post_loop` (filter)

Whether to skip the automatic info when `the_content` runs outside the main
loop (for example in a related-posts widget).

| | |
|---|---|
| **Runs** | Each time the info would be added before or after the content. |
| **Parameters** | `bool $skip` — default `true`. |
| **Return** | `bool` — `false` to add the info outside the loop too. |

```php
add_filter( 'wplmi/disable_post_loop', '__return_false' );
```

### `wplmi/show_info_in_feed` (filter)

Whether to add the automatic info to RSS and Atom feed items. Feed readers show
their own dates, so it is left out by default.

| | |
|---|---|
| **Runs** | Each time the info would be added to a post's content in a feed. |
| **Parameters** | `bool $show` — default `false`; `int $post_id`. |
| **Return** | `bool` — `true` to add the info to feed items. |

```php
add_filter( 'wplmi/show_info_in_feed', '__return_true' );
```

### `wplmi/post_content_output` (filter)

The post content after the info was added.

| | |
|---|---|
| **Runs** | After the info is added to the content (**Before Content** or **After Content**). |
| **Parameters** | `string $content` — the full content with the info; `string $position` — `before_content` or `after_content`; `string $markup` — the info HTML alone; `int $post_id`. |
| **Return** | `string` — the content to show. |

```php
add_filter( 'wplmi/post_content_output', function ( $content, $position, $markup, $post_id ) {
	// Put the info inside a box.
	return str_replace( $markup, '<div class="my-updated-box">' . $markup . '</div>', $content );
}, 10, 4 );
```

### `wplmi/replace_all_matches` (filter)

With the **Replace Published Date** display method, whether to replace every
element that matches the CSS selector, instead of only the first one.

| | |
|---|---|
| **Runs** | In the page footer on single views, when the replace method is used. |
| **Parameters** | `bool $replace_all` — default `false`; `int $post_id`. |
| **Return** | `bool` |

```php
add_filter( 'wplmi/replace_all_matches', '__return_true' );
```

### `wplmi/post_datetime_type` (filter)

The date type of the automatic info and of `[lmt-post-modified-info]`.

| | |
|---|---|
| **Runs** | Each time the info or the shortcode is built. |
| **Parameters** | `string $type` — `default` (a date) or `human_readable` (the setting, or the shortcode's `date_type`); `int $post_id`. |
| **Return** | `string` — `default` for a formatted date; any other value gives the time since the change. |

```php
// Use "3 days" style dates on pages only.
add_filter( 'wplmi/post_datetime_type', function ( $type, $post_id ) {
	return 'page' === get_post_type( $post_id ) ? 'human_readable' : $type;
}, 10, 2 );
```

### `wplmi/post_datetime_format` (filter)

The date **format** of the automatic info and of `[lmt-post-modified-info]`.
Only runs when the date type is `default`.

| | |
|---|---|
| **Runs** | Each time the info or the shortcode is built. |
| **Parameters** | `string $format` — the validated format (setting or `date_format` attribute); `int $post_id`. |
| **Return** | `string` — a PHP date format. Your value is not validated again. |

```php
add_filter( 'wplmi/post_datetime_format', function ( $format, $post_id ) {
	return 'F j, Y \a\t g:i a';
}, 10, 2 );
```

### `wplmi/post_formatted_date` (filter)

The formatted date (or time since the change) that replaces
`%post_modified%` and `%modified_date%`.

| | |
|---|---|
| **Runs** | Each time the info or the shortcode is built. |
| **Parameters** | `string $date`; `int $post_id`. |
| **Return** | `string` — plain text. With **Inline Mode (MicroData)** it is escaped and wrapped in a `<time>` element afterwards. |

```php
add_filter( 'wplmi/post_formatted_date', function ( $date, $post_id ) {
	return strtoupper( $date );
}, 10, 2 );
```

### `wplmi/post_published_date_format` (filter)

The date format of `%post_published%` and `%published_date%`. Used by every
output that fills an HTML template (automatic info, shortcode, template tag).

| | |
|---|---|
| **Parameters** | `string $format` — default: the site's date format; `int $post_id`. |
| **Return** | `string` |

### `wplmi/post_categories_separator` (filter)

The separator between categories in `%post_categories%`.

| | |
|---|---|
| **Parameters** | `string $separator` — default `', '`; `int $post_id`. |
| **Return** | `string` |

### `wplmi/post_tags` (filter)

The template HTML after the built-in placeholders were replaced. Use it to add
your own placeholders. Line breaks are removed and the result goes through
`wp_kses()` (post HTML plus `<time>`) afterwards.

| | |
|---|---|
| **Runs** | Each time an HTML template is filled (automatic info, shortcode, template tag). |
| **Parameters** | `string $html`; `int $post_id`. |
| **Return** | `string` — escape any value you insert. |

```php
// Add a %word_count% placeholder.
add_filter( 'wplmi/post_tags', function ( $html, $post_id ) {
	$words = str_word_count( wp_strip_all_tags( get_post_field( 'post_content', $post_id ) ) );
	return str_replace( '%word_count%', esc_html( number_format_i18n( $words ) ), $html );
}, 10, 2 );
```

### Wrapper filters

After the template is filled, the result can be wrapped in an element. The
names are built from an output type: `post` for the automatic info and `sc`
for the `[lmt-post-modified-info]` shortcode. That gives six filters:

| Filter | Parameters | Default for `post` | Default for `sc` |
|---|---|---|---|
| `wplmi/post_wrapper_element`, `wplmi/sc_wrapper_element` | `string $element`, `int $post_id` | `'p'` | `'p'` |
| `wplmi/post_remove_auto_p`, `wplmi/sc_remove_auto_p` | `bool $remove`, `int $post_id` | `false` | `true` |
| `wplmi/post_wrapper`, `wplmi/sc_wrapper` | `bool $wrap`, `int $post_id` | `false` | `false` |

- `*_remove_auto_p`: when `true`, a `<p>…</p>` around the template is
  removed. That is why the shortcode prints inline by default.
- `*_wrapper`: when `true`, the output is wrapped in
  `<{element} class="wplmi-{type} post-last-modified">…</{element}>`, for
  example `<p class="wplmi-post post-last-modified">`.
- `*_wrapper_element`: the tag used by the wrapper.

```php
// Wrap the automatic info in <div class="wplmi-post post-last-modified">.
add_filter( 'wplmi/post_wrapper', '__return_true' );
add_filter( 'wplmi/post_wrapper_element', function () {
	return 'div';
} );
```

---

## Template tags

These hooks change `the_last_modified_info()`, `get_the_last_modified_info()`,
`[lmt-template-tags]` and the **Modified Date Template** block.

### `wplmi/template_tags_datetime_type` (filter)

| | |
|---|---|
| **Parameters** | `string $type` — the **Date Style** setting (`default` or `human_readable`); `int $post_id`. |
| **Return** | `string` — `default` for a formatted date. |

### `wplmi/template_tags_datetime_format` (filter)

Only runs when the type is `default`.

| | |
|---|---|
| **Parameters** | `string $format` — the validated **Date Time Format**; `int $post_id`. |
| **Return** | `string` — a PHP date format. |

```php
add_filter( 'wplmi/template_tags_datetime_format', function ( $format, $post_id ) {
	return 'Y-m-d';
}, 10, 2 );
```

### `wplmi/template_tags_formatted_date` (filter)

The date put into `%post_modified%`.

| | |
|---|---|
| **Parameters** | `string $date`; `int $post_id`. |
| **Return** | `string` |

> [!NOTE]
> This filter does not run when only the date is requested
> (`get_the_last_modified_info( false, true )` or
> `[lmt-template-tags only_date="true"]`).

---

## Blocks

### `wplmi/post_modified_block_attributes` (filter)

The attributes of the **Modified Date** block (`wplmi/post-modified-date`)
before it renders.

| | |
|---|---|
| **Parameters** | `array $attributes` — the block attributes plus a `styles` array of CSS properties built from them (`font-size`, `line-height`, `color`, `background-color`, `text-align`); `int $post_id`. |
| **Return** | `array` |

```php
add_filter( 'wplmi/post_modified_block_attributes', function ( $attributes, $post_id ) {
	$attributes['format'] = 'M j, Y';
	return $attributes;
}, 10, 2 );
```

### `wplmi/site_modified_block_attributes` (filter)

The same for the **Site Modified Date** block (`wplmi/site-modified-date`).

| | |
|---|---|
| **Parameters** | `array $attributes` — as above. |
| **Return** | `array` |

---

## Recently updated posts

These run for the widget, the `[lmt-recently-updated-posts]` shortcode and
the **Recently Updated Posts** block.

### `wplmi/recently_updated_query_args` (filter)

The `WP_Query` arguments of the list.

| | |
|---|---|
| **Parameters** | `array $query_args`; `array $args` — the list options (`number`, `post_type`, `show_date`, `date_type`, `date_format`). |
| **Return** | `array` |

The default arguments include `'wplmi_updated_only' => true`, which limits
the list to posts whose modified date is later than their published date.
Remove it to list all posts.

```php
// Only list posts from the "news" category.
add_filter( 'wplmi/recently_updated_query_args', function ( $query_args, $args ) {
	$query_args['category_name'] = 'news';
	return $query_args;
}, 10, 2 );
```

### `wplmi/recently_updated_item` (filter)

The HTML of one list item, without the `<li>`.

| | |
|---|---|
| **Parameters** | `string $item` — the link and, if shown, the `<time class="wplmi-recently-updated-date">` element; `WP_Post $post`; `array $args`. |
| **Return** | `string` — printed as is, so escape what you add. |

```php
add_filter( 'wplmi/recently_updated_item', function ( $item, $post, $args ) {
	return get_the_post_thumbnail( $post, [ 48, 48 ] ) . ' ' . $item;
}, 10, 3 );
```

---

## Schema

### `wplmi/schema_content` (filter)

The post content used to build the JSON-LD description, after shortcodes
and tags were stripped.

| | |
|---|---|
| **Runs** | In `wp_head` on single views, with **Default Mode (CreativeWork)**. |
| **Parameters** | `string $content`; `int $post_id`. |
| **Return** | `string` |

### `wplmi/schema_description_word_count` (filter)

How many words of the content are used for the description.

| | |
|---|---|
| **Parameters** | `int $count` — default `60`. |
| **Return** | `int` |

### `wplmi/schema_description` (filter)

The JSON-LD `description`. Before 1.9.8 it was called
`wplmi/wplmi_schema_description`; that name still works but is deprecated.

| | |
|---|---|
| **Parameters** | `string $description` — the excerpt, or the trimmed content when there is no excerpt; `int $post_id`. |
| **Return** | `string` — tags are stripped afterwards. |

### `wplmi/schema_items` (filter)

The whole JSON-LD array before it is printed.

| | |
|---|---|
| **Parameters** | `array $json` — keys `@context`, `@type`, `dateModified`, `headline`, `description`, `mainEntityOfPage` (not on pages), `author` (the post's author), and `editor` (the last editor, only when it is another user); `int $post_id`. |
| **Return** | `array` — return an empty array to print nothing. |

```php
add_filter( 'wplmi/schema_items', function ( $json, $post_id ) {
	$json['datePublished'] = get_post_time( 'c', true, $post_id );
	return $json;
}, 10, 2 );
```

### `wplmi/published_schema_replace` (filter)

Whether to change `itemprop="datePublished"` in the page HTML, on single
views, in every schema mode except **Disable Schema Markup**. It becomes
`itemprop="dateModified"` in **Inline Mode** and **Compatibility Mode**; in
**Default Mode** only on the post types chosen for the schema and when
**Theme's Published Date** converts the published date. When that
setting hides the date from search engines, the attribute is removed.

| | |
|---|---|
| **Parameters** | `bool $replace` — default `true`. |
| **Return** | `bool` |

```php
add_filter( 'wplmi/published_schema_replace', '__return_false' );
```

### `wplmi/schema_datetime_format` (filter)

Before 1.9.8 it was called `wplmi/schema_datetime_fotmat`; that name still
works but is deprecated. With **Compatibility Mode (Advanced)**, the list of published-date strings that
are replaced with the modified date in the page HTML.

| | |
|---|---|
| **Parameters** | `array $formats` — three strings: the published date as `Y-m-d\TH:i:sP` (site time), as `DATE_W3C`, and the modified GMT date as `DATE_W3C`. |
| **Return** | `array` of strings to search for. |

### `wplmi/html_output` (filter)

Before 1.9.8 it was called `wplmi/html_ouput`; that name still works but is
deprecated. The full page HTML after the schema replacements.

| | |
|---|---|
| **Runs** | When the output buffer ends, on single views, when the schema mode is not **Disable Schema Markup**. |
| **Parameters** | `string $html` |
| **Return** | `string` |

---

## REST API

### `wplmi/rest_post_types` (filter)

The post types that get the `modified_by` REST field.

| | |
|---|---|
| **Runs** | On `rest_api_init`. |
| **Parameters** | `array $post_types` — default: public post types with `show_in_rest`. |
| **Return** | `array` of post type names. |

### `wplmi/modified_rest_field_name` (filter)

The name of the REST field.

| | |
|---|---|
| **Parameters** | `string $name` — default `'modified_by'`. |
| **Return** | `string` |

```php
add_filter( 'wplmi/modified_rest_field_name', function () {
	return 'last_editor';
} );
```

See [REST API](rest-api.md).

---

## Saving posts and the editors

### `wplmi/lock_new_post` (filter)

Whether to lock a new post when **Lock Modified Date of New Posts** is on.

| | |
|---|---|
| **Runs** | On `wp_insert_post`, once, when a post of a public post type is created. |
| **Parameters** | `bool $lock` — default `true`; `WP_Post $post`. |
| **Return** | `bool` |

```php
// Never lock new pages.
add_filter( 'wplmi/lock_new_post', function ( $lock, $post ) {
	return 'page' === $post->post_type ? false : $lock;
}, 10, 2 );
```

### `wplmi/default_checkbox_check` (filter)

Whether new posts start with **Hide on Frontend** checked.

| | |
|---|---|
| **Runs** | On `wp_insert_post`, once, when a post of a type in **Post Types** (Display tab) is created. |
| **Parameters** | `bool $hide` — default `false`; `WP_Post $post`. |
| **Return** | `bool` — `true` stores `_lmt_disable = yes` on the new post. |

```php
add_filter( 'wplmi/default_checkbox_check', '__return_true' );
```

### `wplmi/force_update_author_id` (filter)

Whether to set the post's last editor (`_edit_last`) to the current user on
every save that goes through `wp_insert_post_data`.

| | |
|---|---|
| **Parameters** | `bool $force` — default `false`. |
| **Return** | `bool` |

### `wplmi/update_modified_author` (filter)

Whether to record the current user as the last editor (`_edit_last`) after a
save through the REST API (the block editor).

| | |
|---|---|
| **Runs** | On `rest_after_insert_{post_type}`, when the user can edit the post. |
| **Parameters** | `bool $update` — default `true`; `WP_Post $post`; `WP_REST_Request $request`; `bool $creating`. |
| **Return** | `bool` |

### `wplmi/temp_date_expiration` (filter)

How long (in seconds) the date chosen in the block editor is kept for the
editor's follow-up meta box request, in the transient `wplmi_temp_date_{ID}`.
Only that request (the one with `meta-box-loader` set) uses it.

| | |
|---|---|
| **Parameters** | `int $seconds` — default `MINUTE_IN_SECONDS` (60); `int $post_id`. |
| **Return** | `int` |

### `wplmi/enable_custom_fields_support` (filter)

Whether to add `custom-fields` support to REST-enabled post types that lack
it. The block editor needs it to read and save the plugin's post meta.

| | |
|---|---|
| **Runs** | On `register_post_type_args` (priority 9999), for every post type. |
| **Parameters** | `bool $enable` — default `true`; `string $post_type`. |
| **Return** | `bool` |

### `wplmi/post_type_args` (filter)

The post type arguments after the plugin's change. Only runs when
`wplmi/enable_custom_fields_support` returns `true`.

| | |
|---|---|
| **Parameters** | `array $args`; `string $post_type`. |
| **Return** | `array` |

### `wplmi/post_summary_field` (filter)

Whether the post summary in the block editor shows **Modified** as a field
under **Date** (WordPress 7.2 and newer). The plugin registers a `modified`
field with the Entity Fields API and places it after `date` in the form. When
this returns `false`, or on older WordPress versions, the row is added through
`PluginPostStatusInfo` at the end of the post details instead.

| | |
|---|---|
| **Runs** | On `init` and `wp_entity_fields_api_init`, for each post type the plugin manages (not media or the design post types). |
| **Parameters** | `bool $show` — default `true`; `string $post_type`. |
| **Return** | `bool` |

```php
add_filter( 'wplmi/post_summary_field', function ( $show, $post_type ) {
	return 'page' === $post_type ? false : $show;
}, 10, 2 );
```

### `wplmi/manages_post_type` (filter)

Whether the plugin handles the modified date of a post type: locking, the date
picker, bulk and quick edit, and the block editor's **Modified** row. By
default these are post types with an admin screen (`show_ui`) and WooCommerce
product variations; revisions and WooCommerce orders never are.

| | |
|---|---|
| **Runs** | When a post is saved, and when the block editor opens. |
| **Parameters** | `bool $managed`; `string $post_type`. |
| **Return** | `bool` |

```php
add_filter( 'wplmi/manages_post_type', function ( $managed, $post_type ) {
	return 'my_internal_type' === $post_type ? false : $managed;
}, 10, 2 );
```

---

## SEO plugin integration

### `wplmi/sync_aioseo_modified_date_update` (filter)

Whether to connect the post lock to All in One SEO. When `true`, the plugin
tells AIOSEO that a locked post must not get a new modified date, and turns
off AIOSEO's own modified-date option.

| | |
|---|---|
| **Runs** | On `init`. |
| **Parameters** | `bool $sync` — default `true`. |
| **Return** | `bool` |

### `wplmi/rank_math_lock_modified_date` (filter)

The value the plugin returns to Rank Math's `rank_math/lock_modified_date`
filter.

| | |
|---|---|
| **Parameters** | `bool $lock` — default `false`; `bool $enabled` — the value Rank Math passed. |
| **Return** | `bool` |

---

## Admin screens

### `wplmi/admin_column_post_types` (filter)

The **arguments** passed to `get_post_types()` to choose which post lists get
the **Last Modified** column. It is not a list of post type names.

| | |
|---|---|
| **Runs** | On `admin_init`. |
| **Parameters** | `array $args` — default `[]` (all post types). |
| **Return** | `array` of `get_post_types()` arguments. |

```php
// Only public post types.
add_filter( 'wplmi/admin_column_post_types', function () {
	return [ 'public' => true ];
} );
```

### `wplmi/admin_column_datetime_format` (filter)

A single date format for the **Last Modified** column. Only used when a
callback is attached to it; then the next three filters are not used.

| | |
|---|---|
| **Parameters** | `string $format` — default: site date format, ` \a\t `, site time format; `int $post_id`. |
| **Return** | `string` |

### `wplmi/admin_column_text_placeholder` (filter)

The text pattern of the column, with the date as `%1$s` and the time as
`%2$s`.

| | |
|---|---|
| **Parameters** | `string $pattern` — default `'%1$s at %2$s'` (translatable); `WP_Post $post`. |
| **Return** | `string` — simple HTML is allowed (`wp_kses_post`). |

### `wplmi/admin_column_date_format` (filter)

| | |
|---|---|
| **Parameters** | `string $format` — default `'Y/m/d'` (translatable). |
| **Return** | `string` |

### `wplmi/admin_column_time_format` (filter)

| | |
|---|---|
| **Parameters** | `string $format` — default `'g:i a'` (translatable). |
| **Return** | `string` |

```php
add_filter( 'wplmi/admin_column_date_format', function () {
	return 'M j, Y';
} );
```

### `wplmi/admin_column_width` (filter)

The width of the **Last Modified** column.

| | |
|---|---|
| **Runs** | In the head of `edit.php`. |
| **Parameters** | `string $width` — default `'10%'`. |
| **Return** | `string` — a number with `%`, `px`, `em`, `rem` or `ch`. Other values fall back to `10%`. |

### `wplmi/show_filter_link` (filter)

Whether to show the **Lock Modified** view link (with the number of locked
posts) above the post list.

| | |
|---|---|
| **Parameters** | `bool $show` — default `true`; `string $post_type`. |
| **Return** | `bool` |

```php
add_filter( 'wplmi/show_filter_link', '__return_false' );
```

### `wplmi/user_column_datetime_format` (filter)

The date format of the **Last Updated** column on the **Users** screen.

| | |
|---|---|
| **Parameters** | `string $format` — default: site date format, an escaped `<br>`, site time format. |
| **Return** | `string` |

### `wplmi/dashboard_widget_args` (filter)

The `WP_Query` arguments of the **Last Updated** dashboard widget.

| | |
|---|---|
| **Parameters** | `array $args` — default: published `post` items, ordered by modified date, newest first, `posts_per_page` from the widget's setting (5 by default). |
| **Return** | `array` |

```php
// Show pages too.
add_filter( 'wplmi/dashboard_widget_args', function ( $args ) {
	$args['post_type'] = [ 'post', 'page' ];
	return $args;
} );
```

### `wplmi/post_updated_datetime_format` (filter)

The date format in the "… updated on …" notice shown after you save a post.

| | |
|---|---|
| **Parameters** | `string $format` — default: site date format, ` @ `, site time format; `int $post_id`. |
| **Return** | `string` |

### `wplmi/custom_author_list_selection` (filter)

The `get_users()` arguments for the user lists in **Custom Author** on the
**Display** tab and **Custom Author** on the **Template Tags** tab.

| | |
|---|---|
| **Parameters** | `array $args` — default `[]`. When the filter returns an empty array, the plugin lists users with the `edit_posts` capability (on WordPress before 5.9, `who => authors`), ordered by display name. Return your own arguments to replace that; the plugin adds `fields`, and the saved user is always added. |
| **Return** | `array` |

```php
add_filter( 'wplmi/custom_author_list_selection', function () {
	return [ 'role__in' => [ 'administrator', 'editor' ] ];
} );
```

### `wplmi/hide_sticky_rating_notice` and `wplmi/hide_sticky_donate_notice` (filters)

Whether to hide the plugin's rating and donation notices in the dashboard.

| | |
|---|---|
| **Parameters** | `bool $hide` — default `false`. |
| **Return** | `bool` |

```php
add_filter( 'wplmi/hide_sticky_rating_notice', '__return_true' );
add_filter( 'wplmi/hide_sticky_donate_notice', '__return_true' );
```

---

## Custom field and site date

### `wplmi/custom_field_date_time_format` (filter)

The format of the `wp_last_modified_info` custom field. It runs when the
field is read with `get_post_meta()` and when it is stored on save.

| | |
|---|---|
| **Parameters** | `string $format` — the validated **Custom Field Date Time Format**. |
| **Return** | `string` |

### `wplmi/exclude_post_types` (filter)

Post types that never get the `wp_last_modified_info` custom field and do not
update the site's last-modified date on save.

| | |
|---|---|
| **Parameters** | `array $post_types` — default `shop_order_placehold`, `shop_order`, `shop_order_refund`, `shop_subscription`; `int $post_id`; `WP_Post $post`. |
| **Return** | `array` |

```php
add_filter( 'wplmi/exclude_post_types', function ( $types ) {
	$types[] = 'my_log_entry';
	return $types;
} );
```

### `wplmi/update_site_modified_time` (filter)

Whether saving a post changes the site's last-modified date
(`wplmi_site_global_update_info`). By default only a published post whose
modified date is not locked does.

| | |
|---|---|
| **Runs** | On `save_post`, after the excluded and non-viewable post types are skipped. |
| **Parameters** | `bool $update`; `WP_Post $post`. |
| **Return** | `bool` |

```php
// Count private posts too.
add_filter( 'wplmi/update_site_modified_time', function ( $update, $post ) {
	return $update || 'private' === $post->post_status;
}, 10, 2 );
```

---

## E-mail notifications

### `wplmi/notification_content` (filter)

The list of changes that `%post_diff%` prints.

| | |
|---|---|
| **Runs** | On `post_updated`, when a notification would be sent. |
| **Parameters** | `string $text` — one HTML block per changed field, separated by line breaks; `int $post_id`; `WP_Post $post_before`; `WP_Post $post_after`. |
| **Return** | `string` — return `''` to send no e-mail. |

```php
// No e-mail for changes made by administrators.
add_filter( 'wplmi/notification_content', function ( $text ) {
	return current_user_can( 'manage_options' ) ? '' : $text;
} );
```

### `wplmi/email_headers` (filter)

| | |
|---|---|
| **Parameters** | `array $headers` — default `[ 'Content-Type: text/html; charset=UTF-8' ]`. |
| **Return** | `array` — passed to `wp_mail()`. |

```php
add_filter( 'wplmi/email_headers', function ( $headers ) {
	$headers[] = 'Reply-To: editor@example.com';
	return $headers;
} );
```

### `wplmi/notification_datetime_format` (filter)

The format of `%current_time%`.

| | |
|---|---|
| **Parameters** | `string $format` — default `'j F, Y @ g:i a'` (translatable); `int $post_id`. |
| **Return** | `string` |

---

## Settings

### `wplmi/validate_input` (filter)

The sanitized settings array before it is saved. Runs for the settings form,
the file import and the paste import.

| | |
|---|---|
| **Parameters** | `array $output` — the sanitized `lmt_*` values; `mixed $input` — the raw submitted or imported data. |
| **Return** | `array` — what is stored in `lmt_plugin_global_settings`. |

---

## Elementor

### `wplmi/avatar_default_size` (filter)

The avatar size of the **Last Modified Author** dynamic tag, when
**Show Avatar** is on. Needs Elementor Pro.

| | |
|---|---|
| **Parameters** | `int $size` — default `96`. |
| **Return** | `int` |

---

## Plugins screen

### `wplmi/plugin_links` (filter)

The row meta links of a plugin on the **Plugins** screen, including the
WordPress.org details the plugin added.

| | |
|---|---|
| **Runs** | On `plugin_row_meta` (priority 99), for plugins with stored details, when **Hide Info on Plugins Screen** is off. |
| **Parameters** | `array $links` |
| **Return** | `array` |

---

**Related:** [PHP functions](php-functions.md) · [REST API](rest-api.md) ·
[Data reference](data-reference.md) ·
[Styling](../show-the-date/styling.md)
