# Email notifications

> [!TIP]
> **In short:** get an e-mail whenever someone changes a post on your site.
> The e-mail lists what changed (title, content, excerpt and more), with the
> old and new text. It is useful on sites with several authors or editors,
> so you notice every edit.

## What you need first

- The plugin sends e-mail through WordPress's normal mail function. If your
  site cannot send e-mail (for example, password reset e-mails never arrive),
  fix that first, often with an SMTP plugin.
- You need to be an administrator to change the settings.

## Turn on notifications

1. Go to **Settings → WP Last Modified Info**.
2. Open the **Notification** tab.
3. Check **Enable Notification on Post Update?**. The other options appear.
4. In **Send Email to these Email Recipient(s)**, enter who should get the
   e-mails.
5. In **Select Post Types for Diff Detection**, choose which kinds of content
   to watch.
6. Check the subject and message, or keep the defaults.
7. Click **Save Settings**.

> [!CAUTION]
> Every update to a watched post sends an e-mail to every recipient. On a busy
> site this can be many e-mails a day. The e-mails also contain the full old
> and new text of changed posts, including unpublished drafts if you turn on
> draft notifications. Send them only to people who may see that content.

## The options

The options are listed in the order they appear on the **Notification** tab.
All of them except the first are shown only after you check **Enable
Notification on Post Update?**.

### Enable Notification on Post Update?

The main switch. "Enable this if you want to receive email notification if
anyone makes changes to any post of your blog."

- **Default:** off.

### Send Notification to Post Author?

Also sends the e-mail to the author of the post that was changed. "Enable
this if you want to send notification to the post author."

- **Default:** off.
- The author is the post's author as set in the post (the **Author** field),
  not the person who made the change. When the change gives the post to
  another author, the new author gets the e-mail.
- If the author's address is already in the recipient list, they get one
  e-mail, not two.

**Example:** Jane Doe wrote a post. An editor fixes a typo in it. With this
option on, Jane gets an e-mail showing the change.

### Send Notification when Draft Changes?

"Enable this if you want to enable notification when anyone makes changes to
any draft post."

- **Default:** off.
- While it is off, saving a draft sends no e-mail, and neither does
  publishing a draft for the first time (that is not an update of a
  published post).
- Only the **Draft** status counts. Posts that are **Pending Review**,
  **Scheduled** or **Private** are treated like published posts.

### Send Email to these Email Recipient(s)

Who receives the e-mails.

- **Default:** the site's admin e-mail address (from **Settings → General**).
- To send to several people, separate the addresses with commas:
  `editor@example.com, owner@example.com`.
- Addresses that are not valid e-mail addresses are skipped.
- If you leave the box empty, the site's admin e-mail address is used.

### Select Post Types for Diff Detection

The kinds of content to watch, for example **Posts**, **Pages** or
**Products**. "Select on which post types you want to receive email
notifications."

- **Default:** **Posts**.
- If you remove every post type and save, no e-mails are sent.
- Media and Elementor templates are not in the list.

### Enter Email Notification Subject

The e-mail subject. You can use the [placeholders](#placeholders) below.

- **Default:** `[%site_name%] A %post_type% of %author_name% has been modified on your blog.`
- HTML tags are removed from the subject.

**Example result:** "[My Site] A post of Jane Doe has been modified on your
blog."

### Enter Email Notification Message Body

The e-mail text. It has a visual editor, so you can format it like a post.
You can use the [placeholders](#placeholders) below.

- **Default:**

  ```html
  The following changes are made on a %post_type% of your blog by %modified_author_name%

  <p><strong>Post: %post_title%</strong></p><p>%post_diff%</p>
  ```

The e-mail is sent as HTML, so formatting such as bold text and links works.

## Placeholders

A placeholder is a word between `%` signs. The plugin replaces it with real
information when it sends the e-mail. The settings screen lists the
placeholders under each box; click one to copy it.

| Placeholder | Replaced with | Subject | Body |
|---|---|---|---|
| `%post_title%` | The post title, as it is **after** this change. | Yes | Yes |
| `%post_type%` | The post type name, for example `post`, `page` or `product`. | Yes | Yes |
| `%author_name%` | The display name of the post's author, after this change. | Yes | Yes |
| `%modified_author_name%` | The display name of the person who saved the change. | Yes | Yes |
| `%post_link%` | The address of the post on your site. | No | Yes |
| `%post_edit_link%` | The link to edit the post in the admin area. | No | Yes |
| `%post_diff%` | The list of changes, with old and new values. See below. | No | Yes |
| `%site_name%` | Your site title. | Yes | Yes |
| `%site_url%` | Your site's home address. | Yes | Yes |
| `%admin_email%` | The site's admin e-mail address. | No | Yes |
| `%current_time%` | The date and time the e-mail was sent, for example "3 March, 2026 @ 10:15 am". | Yes | Yes |

If a name is not known, the plugin writes "Unknown".

### Example message

```html
<p>Hi,</p>
<p>%modified_author_name% has updated a %post_type% on %site_name%.</p>
<p><strong>%post_title%</strong><br>
View: %post_link%<br>
Edit: %post_edit_link%</p>
<p>%post_diff%</p>
```

## What counts as a change

`%post_diff%` lists each changed item with its old and new value:

| Item | What is compared |
|---|---|
| **Title** | The post title. |
| **Content** | The full post text (the raw text, including block markup). |
| **Excerpt** | The excerpt. |
| **Author** | The post's author (shown by display name). |
| **Link** | The post's URL slug (shown as the full post address). |
| **Comment Status** | Whether comments are open or closed. |
| **Ping Status** | Whether pingbacks and trackbacks are open or closed. |

Each item looks like this in the e-mail:

> **Title:**
> Old: My first post
> New: My first post (updated)

If none of these items changed, **no e-mail is sent**.

## When no e-mail is sent

No e-mail is sent when:

- **Enable Notification on Post Update?** is off.
- The post type is not selected in **Select Post Types for Diff Detection**.
- None of the [items above](#what-counts-as-a-change) changed. For example,
  changing only categories, tags, the featured image, the status or the
  modified date sends nothing.
- A brand-new post is saved for the first time.
- A post is moved to the trash or restored from it.
- WordPress autosaves the post while you type.
- A draft is saved or published and **Send Notification when Draft
  Changes?** is off.
- No valid recipient address is left.

E-mails are sent for changes made by anyone, including you, and for changes
made from the block editor, the classic editor, quick edit and the REST API.

## Test your setup

1. Save the settings with your own address in **Send Email to these Email
   Recipient(s)**.
2. Open a published post of a watched post type.
3. Change its title, for example by adding "test".
4. Click **Update**.
5. Check your inbox and your spam folder.
6. Change the title back and update again.

If nothing arrives, see [Troubleshooting](../help/troubleshooting.md).

## Common questions

<details>
<summary>Why did I not get an e-mail after I changed the categories?</summary>

Categories, tags, custom fields and the featured image are not compared. An
e-mail is sent only when the title, content, excerpt, author, slug, comment
status or ping status changes.

</details>

<details>
<summary>Does %post_title% show the old or the new title?</summary>

The new title. All placeholders describe the post as it is after the change,
in both the subject and the body. If the title itself changed, the
**Title** part of `%post_diff%` shows the old and the new title.

</details>

<details>
<summary>Can I stop getting e-mails for my own changes?</summary>

Not from the settings screen. The e-mail is sent whoever makes the change.

</details>

<details>
<summary>The e-mail shows strange code in the content diff. Why?</summary>

The diff shows the post's raw text. Posts made in the block editor contain
block markers such as `<!-- wp:paragraph -->`. They are shown as plain text,
so they are visible in the e-mail.

</details>

<details>
<summary>Can I send the e-mails as plain text?</summary>

Not from the settings screen. Developers can change the e-mail headers with
the `wplmi/email_headers` filter. See [Hooks](../developers/hooks.md).

</details>

## Technical details

- Settings keys: `lmt_enable_notification_cb`, `lmt_enable_author_noti_cb`,
  `lmt_enable_draft_noti_cb`, `lmt_email_recipient`,
  `lmt_enable_noti_post_types`, `lmt_email_subject` and `lmt_email_message`.
- The check runs on WordPress's `post_updated` action and sends with
  `wp_mail()` and the header `Content-Type: text/html; charset=UTF-8`.
- Filters: `wplmi/notification_content` (the diff text),
  `wplmi/email_headers` and `wplmi/notification_datetime_format` (format of
  `%current_time%`, default `j F, Y @ g:i a`, translatable). See
  [Hooks](../developers/hooks.md).

---

**Related:** [Notification tab](../settings/notification-tab.md) ·
[Troubleshooting](../help/troubleshooting.md) ·
[Hooks](../developers/hooks.md)
