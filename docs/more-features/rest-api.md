# REST API

> [!TIP]
> **In short:** apps and services that connect to your site (mobile apps,
> automation tools, headless front ends) can read who last edited a post from
> the `modified_by` field. They can also set a post's modified date, lock it,
> or hide the info, through the normal WordPress REST API. You only need this
> page if you connect such a tool.

The [REST API](../getting-started/glossary.md#rest-api) is the way other
programs talk to your WordPress site. It answers at addresses such as
`https://example.com/wp-json/wp/v2/posts`. Many tools, such as Zapier, mobile
apps and the block editor itself, use it.

This page explains the fields in plain terms. Developers can find the full
details in [REST API for developers](../developers/rest-api.md).

## Read the modified date and the last editor

When a tool asks your site for a post, WordPress already includes two date
fields:

| Field | What it holds |
|---|---|
| `modified` | The [modified date](../getting-started/glossary.md#modified-date), in your site's time zone. |
| `modified_gmt` | The same date in UTC (GMT). |

WP Last Modified Info adds one more field:

| Field | What it holds |
|---|---|
| `modified_by` | The display name of the person who last edited the post, for example "Jane Doe". It is empty (`null`) when no last editor is recorded. |

**Example:** open `https://example.com/wp-json/wp/v2/posts/123` in your
browser. Part of the answer looks like this:

```json
{
  "id": 123,
  "modified": "2026-03-03T10:15:00",
  "modified_gmt": "2026-03-03T09:15:00",
  "modified_by": "Jane Doe"
}
```

### Where modified_by appears

- On posts, pages and every other public content type that is available in
  the REST API (for example WooCommerce products, if they are available there).
- In normal public answers, not only for logged-in users. Anyone who can read
  a post through the API can see the display name of its last editor.

The last editor is the person WordPress recorded as "last edited by". Since
version 1.9.7 the plugin also records that person when a post is saved in the
block editor.

## Change the modified date from a connected tool

A tool that is allowed to edit a post can set its modified date by sending a
`modified` value when it **updates** the post:

```json
{
  "modified": "2026-03-03T10:15:00"
}
```

Rules:

- It works only when updating an existing post, not when creating a new one.
- Write the date in the same form as the `modified` field the API returns
  (`YYYY-MM-DDTHH:MM:SS`). A date without a time zone offset is read as your
  **site's time zone**.
- A date with a time zone offset, such as `2026-03-03T08:15:00Z` or
  `2026-03-03T10:15:00+02:00`, is converted to your site's time zone. This
  works the same way as WordPress's own `date` field.
- The date must not be earlier than the post's published date. If it is, the
  plugin ignores it.
- A `modified` value equal to the post's current modified date is not a
  change. Tools that read a post and send all of it back include that value;
  the post then gets a new modified date as usual.
- If the tool sends no `modified` value, the usual rules apply: the date
  becomes "now", unless the post's modified date is
  [locked](../editor/lock-modified-date.md).

This is the same mechanism the block editor uses when you change the date in
its sidebar. See [Change the modified date](../editor/change-modified-date.md).

## Lock the date or hide the info from a connected tool

The post's plugin options are available as `meta` fields:

| Field | Values | Same as |
|---|---|---|
| `_lmt_disableupdate` | `yes` or `no` | **Lock Modified Date** |
| `_lmt_disable` | `yes` or `no` | **Hide on Frontend** |

**Example:** lock the modified date of a post:

```json
{
  "meta": {
    "_lmt_disableupdate": "yes"
  }
}
```

Any value other than `yes` is saved as `no`.

## Who can change what

- **Reading** `modified_by` needs no login for public posts, as for any public
  post data.
- **Changing** the modified date, the lock or the hide option needs a user
  account that is allowed to edit that particular post. Connected tools
  usually log in with an
  [application password](https://wordpress.org/documentation/article/application-passwords/)
  created for a user.

> [!CAUTION]
> Never paste a password or application password into a public place. Store it
> only in the tool that needs it.

## Common questions

<details>
<summary>Why is modified_by null?</summary>

WordPress has no record of who last edited that post. This happens, for
example, with posts created by an import or by code. The next time someone
edits and saves the post, the field is filled in.

</details>

<details>
<summary>I sent a modified date but nothing changed. Why?</summary>

Check that the date is not earlier than the published date, that it is in the
form `2026-03-03T10:15:00`, and that the request updates an existing post.
Also check that the user the tool logs in as can edit that post.

</details>

<details>
<summary>The date I sent is a few hours off. Why?</summary>

A date without an offset is read as your site's local time. If your tool
sends the time in another time zone, add the offset, for example `Z` for UTC
or `+02:00`. The plugin then converts it to your site's time zone. Also check
the time zone under **Settings → General**.

</details>

<details>
<summary>Can I rename modified_by or add it to more post types?</summary>

Yes, with code. See [REST API for developers](../developers/rest-api.md).

</details>

---

**Related:** [REST API for developers](../developers/rest-api.md) ·
[Change the modified date](../editor/change-modified-date.md) ·
[Lock the modified date](../editor/lock-modified-date.md)
