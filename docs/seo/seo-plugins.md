# SEO plugins

> [!TIP]
> **In short:** WP Last Modified Info works alongside Yoast SEO, Rank Math, All in
> One SEO, SEOPress and similar plugins. They read the same modified date that
> this plugin lets you change and lock, so your choices reach their schema and
> sitemaps.

## One date for everyone

WordPress keeps one modified date per post. This plugin doesn't keep a separate
"display" date. When you
[change the modified date](../editor/change-modified-date.md) or
[lock it](../editor/lock-modified-date.md), the plugin changes WordPress's own
modified date.

That means any plugin that reads the post's modified date sees your date. This
includes:

- the `dateModified` value in an SEO plugin's schema;
- the "last modified" date (`lastmod`) in XML sitemaps;
- the "modified time" meta tags that SEO plugins add for social networks.

Real-world example: you lock a post and then fix a typo. The modified date
doesn't change, so your SEO plugin's sitemap keeps the old `lastmod` date.
Search engines are not told that the post was "updated" for a typo.

## Rank Math

Rank Math has its own option to lock the modified date. The plugin turns that
option off, so you have only one lock: this plugin's
[Lock Modified Date](../editor/lock-modified-date.md).

A developer can bring Rank Math's option back with the
`wplmi/rank_math_lock_modified_date` filter (see
[Technical details](#technical-details)).

## All in One SEO (AIOSEO)

All in One SEO also has its own option to stop the modified date from changing.
The plugin:

- hides that option, on all post types;
- tells All in One SEO that a post is locked whenever this plugin's
  **Lock Modified Date** is checked.

So you use one checkbox, and both plugins agree. A developer can turn this off
with the `wplmi/sync_aioseo_modified_date_update` filter.

## Yoast SEO, SEOPress and others

The plugin has no special code for these plugins. They read WordPress's
modified date, so your changes and locks reach their output.

The plugin's help text on the **Schema** tab says it was tested with Yoast SEO,
Rank Math, All in One SEO Pack, SEOPress, Schema and other plugins.

## Schema settings with an SEO plugin

The **Schema** tab has four modes. With an SEO plugin they behave like this:

| Mode | Effect next to an SEO plugin |
| --- | --- |
| **Disable Schema Markup** | Nothing changes. The SEO plugin's own `dateModified` already uses your modified date. |
| **Default Mode (CreativeWork)** | The plugin adds its own JSON-LD block next to the SEO plugin's block. |
| **Inline Mode (MicroData)** | Microdata dates in your theme (`itemprop="datePublished"`) are relabeled as `dateModified`. The SEO plugin's JSON-LD is not touched. |
| **Compatibility Mode (Advanced)** | Every copy of the published date in the SEO plugin's output is replaced with the modified date. |

> [!WARNING]
> In **Compatibility Mode (Advanced)**, the published date disappears from the
> SEO plugin's output, for example from `datePublished` and
> `article:published_time`. Both then show the modified date. Choose this mode
> only if you want search engines to see the modified date in both places.

For most sites with an SEO plugin, **Disable Schema Markup** is enough. See
[Schema markup](schema.md) for each mode in detail.

## Sitemaps and the lock

XML sitemaps list each post with a `lastmod` date. Sitemaps made by WordPress or
by SEO plugins normally take that date from the post's modified date.

- **Unlocked posts:** every save gives the post a new modified date, so the
  sitemap shows a new `lastmod`.
- **Locked posts:** saves keep the modified date, so `lastmod` stays the same.
- **A date you set by hand:** the sitemap shows that date.

> [!NOTE]
> Sitemaps are often cached, by the SEO plugin or by a cache plugin. A change may
> take a while to show in the sitemap. Clear the cache to see it at once.

## Hide the published date from search engines

The **Misc.** tab setting **Post Date Time Change or Removal** can replace or
remove the published date that your theme shows. Its **Hide from Search
Engines** choice also removes the `itemprop="datePublished"` microdata when a
schema mode is on. See
[Replace the published date](../show-the-date/replace-published-date.md).

## Common questions

<details>
<summary>Do I need this plugin's schema if I use Yoast SEO or Rank Math?</summary>

Usually not. Those plugins already add `dateModified` from the post's modified
date. Use this plugin to control that date (change it, lock it), and leave
**JSON-LD Schema Markup Mode** on **Disable Schema Markup**, unless you have a
reason to change it.

</details>

<details>
<summary>My SEO plugin shows a different modified date than this plugin. Why?</summary>

Both read the same date, so check for a cache first. Clear your cache plugin's
cache and the SEO plugin's sitemap cache. Also check that you look at the same
post and that the post was saved after your change.

</details>

<details>
<summary>Where did Rank Math's "lock modified date" option go?</summary>

The plugin turns it off so there is only one lock. Use
**Lock Modified Date** from this plugin instead. See
[Lock the modified date](../editor/lock-modified-date.md).

</details>

## Technical details

- Rank Math: the plugin hooks `rank_math/lock_modified_date` and returns the
  value of `wplmi/rank_math_lock_modified_date`, which defaults to `false`. The
  filter also receives Rank Math's original value.
- All in One SEO: unless `wplmi/sync_aioseo_modified_date_update` returns
  `false`, the plugin returns `true` from `aioseo_last_modified_date_disable`,
  an empty array from `aioseo_limit_modified_date_post_types`, and sets
  `limit_modified_date` on `aioseo_get_post` from the `_lmt_disableupdate` meta.
- The modified date is stored in `post_modified` / `post_modified_gmt`.

```php
// Give Rank Math its own lock option back.
add_filter( 'wplmi/rank_math_lock_modified_date', function ( $value, $rank_math_value ) {
	return $rank_math_value;
}, 10, 2 );
```

See [Hooks](../developers/hooks.md).

---

**Related:** [Schema markup](schema.md) ·
[Lock the modified date](../editor/lock-modified-date.md) ·
[Replace the published date](../show-the-date/replace-published-date.md)
