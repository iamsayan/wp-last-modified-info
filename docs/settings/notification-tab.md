# The Notification tab

> [!TIP]
> **In short:** the **Notification** tab sends you an e-mail when someone
> changes a post. The e-mail lists what changed (title, content and more).
> Use it to keep an eye on edits by other users.

For a full guide with testing tips, read
[E-mail notifications](../more-features/email-notifications.md).

## Open the tab

1. Go to **Settings → WP Last Modified Info**.
2. Open the **Notification** tab. The box is titled **Email Notification**.
3. Turn on **Enable Notification on Post Update?**. The other fields appear.
4. Fill in the fields, then click **Save Settings**.

> [!CAUTION]
> Once this is on, an e-mail goes out for every matching change, from any
> user. On a busy site with many editors, that can be a lot of e-mail.

## All fields at a glance

| Field | Choices | Default |
|---|---|---|
| **Enable Notification on Post Update?** | On / off | Off |
| **Send Notification to Post Author?** | On / off | Off |
| **Send Notification when Draft Changes?** | On / off | Off |
| **Send Email to these Email Recipient(s)** | E-mail addresses | Your site's administration e-mail address |
| **Select Post Types for Diff Detection** | Your public post types | **Posts** |
| **Enter Email Notification Subject** | Text with placeholders | See below |
| **Enter Email Notification Message Body** | HTML with placeholders | See below |

## Field details

### Enable Notification on Post Update?

The main switch. When on, the plugin e-mails the recipients when a post of a
selected type is changed. The other fields only show when it is on.

**Default:** off.

### Send Notification to Post Author?

Also send the e-mail to the post's author (the user who wrote it), in
addition to the recipients below.

**Default:** off.

### Send Notification when Draft Changes?

Also send an e-mail when someone edits a draft, including when the draft is
published. When off, changes to drafts and publishing a draft are skipped.

**Default:** off.

### Send Email to these Email Recipient(s)

Who gets the e-mail. Type an address and press Enter to add it. You
can add several addresses, for example `editor@example.com` and
`owner@example.com`. Invalid addresses are not accepted.

**Default:** the **Administration Email Address** from
**Settings → General**.

### Select Post Types for Diff Detection

The [post types](../getting-started/glossary.md#post-type) to watch, such
as **Posts** or **Pages**. Changes to other types send no e-mail.

**Default:** **Posts**. Once you save, the plugin uses exactly what you
selected.

### Enter Email Notification Subject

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

### Enter Email Notification Message Body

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

Yes. Add several addresses in **Send Email to these Email Recipient(s)**.

</details>

---

**Related:** [E-mail notifications](../more-features/email-notifications.md) ·
[Troubleshooting](../help/troubleshooting.md) ·
[Hooks](../developers/hooks.md) · [Settings overview](overview.md)
