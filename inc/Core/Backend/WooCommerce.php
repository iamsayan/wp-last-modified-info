<?php
/**
 * Handle WooCommerce product date updation.
 *
 * @since      1.8.5
 * @package    WP Last Modified Info
 * @subpackage Wplmi\Core\Backend
 * @author     Sayan Datta <iamsayan@protonmail.com>
 */

namespace Wplmi\Core\Backend;

use Wplmi\Helpers\Hooker;
use Wplmi\Helpers\SettingsData;

defined( 'ABSPATH' ) || exit;

/**
 * WooCommerce integration class.
 * Compatible with both legacy posts table and High-Performance Order Storage (HPOS).
 */
class WooCommerce
{
	use Hooker;
	use SettingsData;

	/**
	 * Register hooks.
	 */
	public function register() {
		// Ensure product hooks run before order hooks.
		$this->action( 'woocommerce_update_product', 'update_product', 9 );
		$this->action( 'woocommerce_update_product_variation', 'update_product', 9 );

		// These order hooks fire with both the legacy posts storage and HPOS. Checking
		// HPOS here would run before WooCommerce is fully loaded and could pick the
		// wrong hook, so both are always registered.
		$this->action( 'woocommerce_new_order', 'update_products', 99 );
		$this->action( 'woocommerce_order_status_changed', 'update_products', 99 );
	}

	/**
	 * Restore the date of a locked product after WooCommerce saves it.
	 *
	 * WooCommerce sets the modified date to now when it saves only product data
	 * (price, stock) through its own API, without the post editor. A locked
	 * product gets its date back. An unlocked one keeps the new date: restoring
	 * it too meant that price or stock changes made with the REST API or a sync
	 * tool never updated it, and variations got back a date stored long before.
	 *
	 * @param int $product_id Product or variation ID.
	 */
	public function update_product( $product_id ) {
		$this->restore_date( $product_id, true );
	}

	/**
	 * Put back the saved modified date of a product.
	 *
	 * @since 1.9.8
	 * @param int  $product_id  Product or variation ID.
	 * @param bool $locked_only Restore only when the date is locked.
	 */
	private function restore_date( $product_id, $locked_only ) {
		if ( ! function_exists( 'wc_get_product' ) ) {
			return;
		}

		$product = wc_get_product( $product_id );
		if ( ! $product ) {
			return;
		}

		// A locked product must always get its saved date back; for unlocked ones skip
		// posts that are not live yet. (1.9.3 had this check inverted, so locked
		// products lost their date whenever an order changed their stock.)
		$locked      = 'yes' === $this->get_meta( $product_id, '_lmt_disableupdate' );
		if ( $locked_only && ! $locked ) {
			return;
		}

		$post_status = get_post_status( $product_id );
		if ( ! $locked && in_array( $post_status, [ 'auto-draft', 'future' ], true ) ) {
			return;
		}

		$modified = $this->get_meta( $product_id, '_wplmi_last_modified' );
		if ( empty( $modified ) ) {
			return;
		}

		$modified_ts  = strtotime( $modified );
		$published_ts = (int) get_post_time( 'U', false, $product_id );

		if ( $modified_ts >= $published_ts ) {
			global $wpdb;

			$wpdb->update(
				$wpdb->posts,
				[
					'post_modified'     => $modified,
					'post_modified_gmt' => get_gmt_from_date( $modified ),
				],
				[ 'ID' => $product_id ]
			);

			clean_post_cache( $product_id );
		}
	}

	/**
	 * Restore last-modified dates for all products in an order.
	 *
	 * @param int $order_id WC_Order ID.
	 */
	public function update_products( $order_id ) {
		if ( ! function_exists( 'wc_get_order' ) ) {
			return;
		}

		$order = wc_get_order( $order_id );
		if ( ! $order ) {
			return;
		}

		foreach ( $order->get_items() as $item ) {
			if ( ! $item->is_type( 'line_item' ) ) {
				continue;
			}

			if ( ! $item instanceof \WC_Order_Item_Product ) {
				continue;
			}

			// Stock changes touch both the parent product and the variation.
			foreach ( array_unique( array_filter( [ $item->get_product_id(), $item->get_variation_id() ] ) ) as $product_id ) {
				// An order's stock change is not an edit: every product keeps its date.
				$this->restore_date( $product_id, false );
			}
		}
	}
}
