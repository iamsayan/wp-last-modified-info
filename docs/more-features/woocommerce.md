# WooCommerce

> [!TIP]
> **In short:** WooCommerce products are posts too, so the plugin shows and
> manages their modified date like any other content. It also stops
> orders (stock changes) from changing a product's modified date, keeps a
> date you pick for a product, and keeps the date of locked products when
> WooCommerce saves them. You only need WooCommerce installed; there is
> nothing extra to turn on.

## Why it matters

WooCommerce changes your products by itself. When a customer places an
order, the product's stock goes down. When a customer leaves a review, the
product's rating changes. Without this plugin, each of those changes makes
WordPress move the product's
[modified date](../getting-started/glossary.md#modified-date) to "now".

That makes the date useless as a sign of real updates: a product that sells
every day always looks "updated today". WP Last Modified Info keeps the date
through orders, and through every change if you lock the product.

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
Posts** on the **Editor & Admin** tab. It applies to products too.

### Show the date to customers

The display options of the plugin work for products when you add the
**Products** post type to them:

- **Post Types** on the **Display** tab, for the automatic
  display. See [Automatic display](../show-the-date/automatic-display.md).
- **Post Types** on the **Schema** tab. See
  [Schema markup](../seo/schema.md).
- **Post Types** on the **Notifications** tab, to get
  e-mails when a product changes. See
  [Email notifications](email-notifications.md).
- The **Recently Updated Posts** list, with **Post type** set to **Products**
  (or `post_type="product"` in the shortcode). See
  [Recently updated posts](../show-the-date/recently-updated-posts.md).

## How WooCommerce changes are handled

WooCommerce sets a product's modified date to "now" every time it saves the
product, also right after you save it in the editor. The plugin then puts the
right date back:

- **A date you picked** in the product editor, **Quick Edit** or **Bulk Edit**
  stays, whether the product is locked or not.
- **Orders and refunds:** when an order or a refund changes a product's stock,
  the product and the variation (and its parent product) get back the date
  they had just before the stock changed.
- **Locked products** (**Lock Modified Date** checked) get their saved date
  back after any change WooCommerce saves: reviews, imports, price or stock
  changes made outside the editor, and orders.
- **Other changes to an unlocked product** give it a new modified date,
  because they are real updates: a new price or stock value set through the
  REST API, an import or a sync tool, and a new review. Lock a product to keep
  its date through them.

A few more rules:

- The date is never put back to a time before the product's published date.
- When you edit a product yourself and it is not locked, it gets a new
  modified date as usual, unless you pick one.

> [!NOTE]
> A locked product needs a saved date. The plugin saves one each time the
> product is saved in the editor, quick edit or bulk edit while the plugin is
> active. A locked product that has not been saved since you installed WP Last
> Modified Info has no saved date yet, so WooCommerce's changes can still move
> its date. Open and update such products once (or use
> [Bulk edit](../editor/bulk-edit.md)) to protect them. Because they are
> locked, that update keeps their current date.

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
<summary>A product's modified date changed after a review or an import. Why?</summary>

Those are changes WooCommerce saves, so a product that is not locked gets a
new modified date. Check **Lock Modified Date** on the product to keep its
date. If it is locked and the date still changed, it probably had no saved
date yet (see the note above): open the product and click **Update** once.

</details>

<details>
<summary>Do I have to lock products for orders not to change their date?</summary>

No. Orders never change the date of any product, locked or not. Locking also
keeps the date when **you** save the product and when WooCommerce saves it for
other reasons (reviews, imports, price or stock changes made outside the
editor).

</details>

<details>
<summary>I used "Check All" on the Tools tab. Are all products protected now?</summary>

The **Check All** tool locks the products, so saving them in the editor keeps
their date. It does not save a date for them, so products that were never
saved since you installed the plugin still need one update (see the note
above) before WooCommerce's own changes are undone. Because they are locked,
that update keeps their current date.

</details>

<details>
<summary>Does the plugin work with variable products?</summary>

Yes. After an order, both the parent product and the ordered variation keep
their dates. A variation whose price or stock you change gets a new modified
date unless it is locked.

</details>

## Technical details

- The saved date of a locked product is the `_wplmi_last_modified` post meta.
  The lock is `_lmt_disableupdate` (`yes` / `no`).
- Hooks used: `woocommerce_product_before_set_stock` and
  `woocommerce_variation_before_set_stock` (to read the date before a stock
  change), `woocommerce_update_product` and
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
