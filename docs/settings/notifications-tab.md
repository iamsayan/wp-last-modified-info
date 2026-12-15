# The Notifications tab

> [!TIP]
> **In short:** the **Notifications** tab sends you an e-mail when someone
> changes a post. The e-mail lists what changed (title, content and more).
> Use it to keep an eye on edits by other users.

For a full guide with testing tips, read
[E-mail notifications](../more-features/email-notifications.md).

## Open the tab

1. Go to **Settings → WP Last Modified Info**.
2. Open the **Notifications** tab.
3. Turn on **Email Notifications**. The other fields, and the
   **Email Content** section, appear.
4. Fill in the fields, then click **Save Changes** in the save bar at the
   bottom of the window.

> [!CAUTION]
> Once this is on, an e-mail goes out for every matching change, from any
> user. On a busy site with many editors, that can be a lot of e-mail.

## All fields at a glance

| Section | Field | Choices | Default |
|---|---|---|---|
| **Email Notifications** | **Email Notifications** | On / off | Off |
| | **Recipients** | E-mail addresses | Your site's administration e-mail address |
| | **Post Types** | Your public post types | **Posts** |
| | **Notify Post Author** | On / off | Off |
| | **Notify on Draft Changes** | On / off | Off |
| **Email Content** | **Email Subject** | Text with placeholders | See below |
| | **Email Message** | HTML with placeholders | See below |

## Email Notifications

Get an e-mail with the changes whenever someone edits a post.

### Email Notifications

The main switch. When on, the plugin e-mails the changes whenever someone
edits a post of a selected type. While it is off, the other fields and the
**Email Content** section are hidden.

**Default:** off.

### Recipients

The e-mail addresses that get the notifications. Type an address and press
Enter after each one. You can add several addresses, for example
`editor@example.com` and `owner@example.com`. Invalid addresses are not
accepted.

**Default:** the **Administration Email Address** from
**Settings → General**.

### Post Types

The [post types](../getting-started/glossary.md#post-type) whose changes
are e-mailed, such as **Posts** or **Pages**. Changes to other types send no
e-mail.

**Default:** **Posts**. Once you save, the plugin uses exactly what you
selected.

### Notify Post Author

Also e-mail the post's author (the user who wrote it), in addition to the
**Recipients**.

**Default:** off.

### Notify on Draft Changes

Also e-mail changes to drafts, including when a draft is published. When
off, changes to drafts and publishing a draft are skipped.

**Default:** off.

## Email Content

The subject and message of the e-mail. Click a placeholder under a box to
insert it.

### Email Subject

The subject line. You can use these placeholders, listed under the box:

| Placeholder | Prints |
|---|---|
| `%post_title%` | The post's title, after the change. |
| `%post_type%` | The post type's name, such as `post` or `page`. |
| `%author_name%` | The name of the post's author, after the change. |
| `%modified_author_name%` | The name of the user who made the change. |
| `%site_name%` | Your site's title. |
| `%site_url%` | Your site's address. |
| `%current_time%` | The date and time of the change, such as "4 March, 2026 @ 9:30 am". |

**Default:**

```text
[%site_name%] A %post_type% of %author_name% has been modified on your blog.
```

### Email Message

The text of the e-mail. The e-mails are sent as HTML, so you can use tags
such as `<p>` and `<strong>`. Placeholders listed under the box:

| Placeholder | Prints |
|---|---|
| `%post_title%` | The post's title, after the change. |
| `%post_type%` | The post type's name, such as `post` or `page`. |
| `%author_name%` | The name of the post's author, after the change. |
| `%modified_author_name%` | The name of the user who made the change. |
| `%post_link%` | The address of the post on your site. |
| `%post_edit_link%` | The address of the post's edit screen. |
| `%post_diff%` | The list of changes (see below). |
| `%site_name%` | Your site's title. |
| `%site_url%` | Your site's address. |
| `%admin_email%` | Your site's administration e-mail address. |
| `%current_time%` | The date and time of the change. |

**Default:**

```html
The following changes are made on a %post_type% of your blog by %modified_author_name%

<p><strong>Post: %post_title%</strong></p><p>%post_diff%</p>
```

## What counts as a change

`%post_diff%` shows the old and new value of each of these, when it changed:

- Title
- Content
- Excerpt
- Author
- Link (the post's slug)
- Comment Status
- Ping Status

No e-mail is sent when none of these changed. For example, only changing a
category, or only publishing a post, sends nothing. The first save of a
brand-new post and autosaves are skipped too.

## Common questions

<details>
<summary>I don't receive any e-mails. What should I check?</summary>

Check that the post's type is selected, and that the title, content or
another listed field really changed. Also check that your site can send
e-mail at all. See [Troubleshooting](../help/troubleshooting.md).

</details>

<details>
<summary>Can I send the e-mail to several people?</summary>

Yes. Add several addresses in **Recipients**.

</details>

---

**Related:** [E-mail notifications](../more-features/email-notifications.md) ·
[Troubleshooting](../help/troubleshooting.md) ·
[Hooks](../developers/hooks.md) · [Settings overview](overview.md)
