# REST API reference

> [!TIP]
> **In short:** the plugin adds a `modified_by` field to posts in the
> WordPress REST API, exposes the lock and hide flags as post meta, and lets
> you set a post's modified date with the `modified` field when you update a
> post.

For a non-technical overview, read
[The REST API](../more-features/rest-api.md).

## The `modified_by` field

A read-only field with the display name of the user who last modified the
post.

| | |
|---|---|
| **Name** | `modified_by` (change it with `wplmi/modified_rest_field_name`) |
| **Post types** | Public post types with `show_in_rest`, such as posts and pages (change them with `wplmi/rest_post_types`) |
| **Type** | `string` or `null` |
| **Context** | `view`, `edit` |
| **Read-only** | Yes |

The value comes from the post's `_edit_last` meta. It is `null` when no user
is recorded or the user no longer exists.

```http
GET /wp-json/wp/v2/posts/123?_fields=id,modified,modified_by
```

```json
{
	"id": 123,
	"modified": "2026-03-04T09:30:00",
	"modified_by": "Jane Doe"
}
```

`_fields` works: when `id` is left out of the requested fields, the plugin
reads the ID from the current post in the loop.

### How `_edit_last` is kept up to date

WordPress updates `_edit_last` for classic editor, quick edit and bulk edit
saves, but not for REST saves. After any successful REST insert or update,
the plugin sets `_edit_last` to the current user, if that user can edit the
post. Turn this off with the `wplmi/update_modified_author` filter.

## Post meta in the REST API

The plugin registers two post meta keys with `show_in_rest`. They appear in
the `meta` object of every post type that supports custom fields.

| Meta key | Meaning | Values |
|---|---|---|
| `_lmt_disableupdate` | **Lock Modified Date** | `yes` or `no` |
| `_lmt_disable` | **Hide on Frontend** | `yes` or `no` |

- Type `string`, single value.
- Any value other than `yes` is saved as `no`.
- Only users who can edit the post (`edit_post`) can change them. For a post
  without an ID yet, `edit_posts` is required.

So that the meta works everywhere, the plugin adds `custom-fields` support to
every post type registered with `show_in_rest` that lacks it. Turn this off
with `wplmi/enable_custom_fields_support`.

## Set the modified date with `modified`

Core lists `modified` as read-only, but the plugin reads it from update
requests and uses it as the new modified date.

```http
POST /wp-json/wp/v2/posts/123
Content-Type: application/json

{
	"modified": "2026-03-01T08:00:00",
	"meta": { "_lmt_disableupdate": "yes" }
}
```

Rules:

- Only for updates of an existing post (`POST`, `PUT` or `PATCH` to
  `/wp/v2/<rest_base>/<id>`, for example `/wp/v2/pages/45`). It is ignored
  when creating a post.
- The value is parsed with WordPress's `rest_get_date_with_gmt()`, like
  core's `date` field. A value with a time zone offset (`Z`, `+02:00`) is
  converted to site time; a value without an offset is read as site time
  (the block editor sends it this way). Both `post_modified` and
  `post_modified_gmt` are set from the result. A value that is not a valid
  RFC 3339 date is ignored.
- A date earlier than the post's published date is ignored. The request does
  not fail; the post then gets the date the normal rules give it.
- Posts with the status `auto-draft` or `future` are not changed by the
  plugin.
- A value equal to the stored `post_modified` (after parsing) is ignored, as if
  no `modified` was sent. Clients that send the whole post back (`wp.api`
  `model.save()`, sync tools) include the value they read; using it would keep
  the date from ever moving.
- The chosen date is kept for 60 seconds (filter
  `wplmi/temp_date_expiration`) in the transient `wplmi_temp_date_{ID}`. The
  block editor's follow-up meta box request then keeps the same date.

### What happens on an update without `modified`

| `_lmt_disableupdate` | Result |
|---|---|
| `yes` (stored, or sent in `meta` in the same request) | The stored modified date is kept. It is never earlier than the published date. |
| `no` or not set | The modified date becomes the current time, as in WordPress. |

When `meta._lmt_disableupdate` is in the request, that value decides for the
same request.

## Permissions

| Action | Who |
|---|---|
| Read `modified_by` | Anyone who can read the post through the REST API. |
| Change `_lmt_disableupdate`, `_lmt_disable` | Users with `edit_post` for that post. |
| Set `modified` | Users who can update the post (the normal REST permission check). |

The plugin adds no REST routes of its own. Its settings and tools use
`admin-ajax.php`, not the REST API.

---

**Related:** [The REST API](../more-features/rest-api.md) ·
[Hooks](hooks.md#rest-api) · [Data reference](data-reference.md) ·
[Lock the modified date](../editor/lock-modified-date.md)
