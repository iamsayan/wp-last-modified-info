# WooCommerce

> [!TIP]
> **In short:** WooCommerce products are posts too, so the plugin shows and
> manages their modified date like any other content. It also stops
> orders (stock changes) from changing a product's modified date, and keeps
> the date of locked products when WooCommerce saves them. You only need WooCommerce
> installed; there is nothing extra to turn on.

## Why it matters

WooCommerce changes your products by itself. When a customer places an
order, the product's stock goes down. When a customer leaves a review, the
product's rating changes. Without this plugin, each of those changes makes
WordPress move the product's
[modified date](../getting-started/glossary.md#modified-date) to "now".

That makes the date useless as a sign of real updates: a product that sells
every day always looks "updated today". WP Last Modified Info keeps the date
you set, so it changes only when you edit the product.

## What you get for products

### The Last Modified column

The **Products** list (**Products → All Products**) gets a **Last Modified**
column, like the post lists. It shows the modified date and time, who made
the last change, and a lock icon for products whose date is locked. Click the
column title to sort products by modified date. See
[Admin columns](../editor/admin-columns.md).

### Change and lock the date of a product

The product edit screen uses the classic editor, so the date controls are in
the **Publish** box:

1. Go to **Products → All Products** and open a product.
2. In the **Publish** box, find **Updated on:** and click **Edit** to change
   the modified date.
3. Check **Lock Modified Date** to keep the date when you save the product.
4. Click **Update**.

You can also use **Quick Edit** and **Bulk Edit** on the **Products** list.
See [Change the modified date](../editor/change-modified-date.md),
[Lock the modified date](../editor/lock-modified-date.md) and
[Bulk edit](../editor/bulk-edit.md).

To lock every new product automatically, turn on **Lock Modified Date of New
Posts** on the **Misc.** tab. It applies to products too.

### Show the date to customers

The display options of the plugin work for products when you add the
**Products** post type to them:

- **Enable for Post Type(s)** on the **Posts** tab, for the automatic
  display. See [Automatic display](../show-the-date/automatic-display.md).
- **Select Post Types for JSON-LD Markup** on the **Schema** tab. See
  [Schema markup](../seo/schema.md).
- **Select Post Types for Diff Detection** on the **Notification** tab, to get
  e-mails when a product changes. See
  [Email notifications](email-notifications.md).
- The **Recently Updated Posts** list, with **Post type** set to **Products**
  (or `post_type="product"` in the shortcode). See
  [Recently updated posts](../show-the-date/recently-updated-posts.md).

## How WooCommerce changes are handled

The plugin remembers the modified date of each product every time the
product is saved through WordPress. After WooCommerce changes a product on
its own, the plugin puts that remembered date back.

This happens:

- when a new order is created, for every product and variation in the order;
- when an order's status changes (for example from **Processing** to
  **Completed** or **Refunded**), for every product and variation in it;
- after WooCommerce saves a product or a product variation in any other way
  (for example a review changes the rating, an import or a price change from
  the product's variation panel), but only for products and variations with
  **Lock Modified Date** checked.

The result: stock changes from orders never move the modified date. Other
changes WooCommerce saves, such as a new price, give an unlocked product a
new modified date, because they are real updates; lock a product to keep its
date through them.

> [!IMPORTANT]
> The plugin needs a remembered date for the product. It saves one each time
> the product is saved in the editor, quick edit or bulk edit while the plugin
> is active. A product that has not been saved since you installed WP Last
> Modified Info has no remembered date yet, so WooCommerce's changes can
> still move its date. Open and update such products once (or use
> [Bulk edit](../editor/bulk-edit.md)) to protect them.
>
> Updating a product that is not locked gives it today's modified date. To
> keep its current date, check **Lock Modified Date** before you click
> **Update**.

A few more rules:

- The date is never put back to a time before the product's published date.
- For products that are not locked, scheduled products and new unsaved
  products are skipped.
- When you edit a product yourself and it is not locked, it gets a new
  modified date as usual.

## What is left out

Orders, refunds and subscriptions are not products, and the plugin leaves
them alone:

- They do not get the `wp_last_modified_info`
  [custom field](page-builders-and-custom-field.md).
- Saving them does not change the site-wide date shown by the **Site
  Modified Date** block and the `[lmt-site-modified-info]` shortcode.
- The plugin never writes to WooCommerce's order tables.

## High-Performance Order Storage (HPOS)

WooCommerce can store orders in its own tables instead of as posts. This is
called High-Performance Order Storage, or HPOS. The plugin works with both
storage types: the order events it listens to fire in either case. You do
not need to change any setting when you switch.

## Common questions

<details>
<summary>A product's modified date changed after an order. Why?</summary>

The product probably had no remembered date yet, because it was not saved in
the editor since you installed the plugin. Open the product and click
**Update** once. From then on, orders and reviews leave its date alone.

</details>

<details>
<summary>Do I have to lock products for orders not to change their date?</summary>

No. The plugin restores the remembered date after orders for every product,
locked or not. Locking also keeps the date when **you** save the product and
when WooCommerce saves it for other reasons (reviews, imports, price or stock
changes made outside the editor).

</details>

<details>
<summary>I used "Check All" on the Tools tab. Are all products protected now?</summary>

The **Check All** tool locks the products, so saving them in the editor keeps
their date. It does not save a remembered date, so products that were never
saved since you installed the plugin still need one update (see the note
above) before WooCommerce's own changes are undone. Because they are locked,
that update keeps their current date.

</details>

<details>
<summary>Does the plugin work with variable products?</summary>

Yes. After an order, both the parent product and the ordered variation get
their remembered dates back. A variation whose price or stock you change gets
a new modified date unless it is locked.

</details>

## Technical details

- The remembered date is stored in the `_wplmi_last_modified` post meta. The
  lock is `_lmt_disableupdate` (`yes` / `no`).
- Hooks used: `woocommerce_update_product` and
  `woocommerce_update_product_variation` (priority 9), `woocommerce_new_order`
  and `woocommerce_order_status_changed` (priority 99).
- Excluded post types: `shop_order`, `shop_order_placehold`,
  `shop_order_refund` and `shop_subscription`. Developers can change the list
  with the `wplmi/exclude_post_types` filter. See
  [Hooks](../developers/hooks.md) and
  [Data reference](../developers/data-reference.md).

---

**Related:** [Lock the modified date](../editor/lock-modified-date.md) ·
[Admin columns](../editor/admin-columns.md) ·
[Bulk edit](../editor/bulk-edit.md)
