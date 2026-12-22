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
	 * Modified dates read just before a stock change, by product ID.
	 *
	 * @since 1.9.10
	 * @var array<int, array{0: string, 1: string}>
	 */
	private $before_stock = [];

	/**
	 * Register hooks.
	 */
	public function register() {
		// Ensure product hooks run before order hooks.
		$this->action( 'woocommerce_update_product', 'update_product', 9 );
		$this->action( 'woocommerce_update_product_variation', 'update_product', 9 );

		// Read the date before an order (or a refund) changes the stock, so the
		// product gets that date back, not the one saved at its last edit.
		$this->action( 'woocommerce_product_before_set_stock', 'remember_date' );
		$this->action( 'woocommerce_variation_before_set_stock', 'remember_date' );

		// These order hooks fire with both the legacy posts storage and HPOS. Checking
		// HPOS here would run before WooCommerce is fully loaded and could pick the
		// wrong hook, so both are always registered.
		$this->action( 'woocommerce_new_order', 'update_products', 99 );
		$this->action( 'woocommerce_order_status_changed', 'update_products', 99 );
	}

	/**
	 * Keep the modified date the plugin decided on after WooCommerce saves a product.
	 *
	 * WooCommerce sets the modified date to now whenever it saves a product, also
	 * right after the post editor, quick edit or bulk edit saved it. So:
	 * - a date picked in those screens (locked or not) is written back;
	 * - a locked product gets its saved date back;
	 * - a stock change (an order, a refund) puts back the date read just before it;
	 * - any other save of an unlocked product (price or stock edited with the REST
	 *   API or a sync tool) keeps the new date.
	 *
	 * @param int $product_id Product or variation ID.
	 */
	public function update_product( $product_id ) {
		$product_id = (int) $product_id;

		$before = isset( $this->before_stock[ $product_id ] ) ? $this->before_stock[ $product_id ] : null;
		unset( $this->before_stock[ $product_id ] );

		$kept = EditScreen::kept_date( $product_id );
		if ( '' !== $kept ) {
			$this->write_date( $product_id, $kept, get_gmt_from_date( $kept ) );
			return;
		}

		if ( 'yes' === $this->get_meta( $product_id, '_lmt_disableupdate' ) ) {
			$this->restore_date( $product_id );
			return;
		}

		if ( $before ) {
			$this->write_date( $product_id, $before[0], $before[1] );
		}
	}

	/**
	 * Remember a product's modified date before its stock changes.
	 *
	 * When WooCommerce saves a product with a new stock value the date is already
	 * "now" here, so writing it back later changes nothing.
	 *
	 * @since 1.9.10
	 * @param \WC_Product|mixed $product Product whose stock is about to change.
	 */
	public function remember_date( $product ) {
		if ( ! is_object( $product ) || ! method_exists( $product, 'get_id' ) ) {
			return;
		}

		$ids = [ (int) $product->get_id() ];
		// The parent of a variation is saved too, when WooCommerce syncs it.
		if ( method_exists( $product, 'get_parent_id' ) && $product->get_parent_id() ) {
			$ids[] = (int) $product->get_parent_id();
		}

		foreach ( $ids as $id ) {
			$modified     = (string) get_post_field( 'post_modified', $id, 'raw' );
			$modified_gmt = (string) get_post_field( 'post_modified_gmt', $id, 'raw' );
			// The latest one wins: creating a product with stock fires this hook too,
			// without a later update to use it.
			if ( $id && '' !== $modified ) {
				$this->before_stock[ $id ] = [ $modified, $modified_gmt ];
			}
		}
	}

	/**
	 * Write a modified date straight to the posts table.
	 *
	 * @since 1.9.10
	 * @param int    $product_id   Product or variation ID.
	 * @param string $modified     Site-local date.
	 * @param string $modified_gmt UTC date.
	 */
	private function write_date( $product_id, $modified, $modified_gmt ) {
		if ( $modified === (string) get_post_field( 'post_modified', $product_id, 'raw' ) ) {
			return;
		}

		global $wpdb;

		$wpdb->update(
			$wpdb->posts,
			[
				'post_modified'     => $modified,
				'post_modified_gmt' => $modified_gmt,
			],
			[ 'ID' => $product_id ]
		);

		clean_post_cache( $product_id );
	}

	/**
	 * Put back the saved modified date of a locked product.
	 *
	 * @since 1.9.8
	 * @param int $product_id Product or variation ID.
	 */
	private function restore_date( $product_id ) {
		if ( ! function_exists( 'wc_get_product' ) ) {
			return;
		}

		$product = wc_get_product( $product_id );
		if ( ! $product ) {
			return;
		}

		// Only a locked product gets its saved date back. (1.9.3 had this check
		// inverted, so locked products lost their date whenever an order changed
		// their stock.)
		if ( 'yes' !== $this->get_meta( $product_id, '_lmt_disableupdate' ) ) {
			return;
		}

		$modified = $this->get_meta( $product_id, '_wplmi_last_modified' );
		if ( empty( $modified ) ) {
			return;
		}

		$modified_ts  = strtotime( $modified );
		$published_ts = (int) get_post_time( 'U', false, $product_id );

		if ( $modified_ts >= $published_ts ) {
			$this->write_date( $product_id, $modified, get_gmt_from_date( $modified ) );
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

			// Stock changes touch both the parent product and the variation. A locked
			// product gets its saved date back. Unlocked ones already got back the
			// date they had before the stock change (update_product()): the saved
			// date is from their last edit in the editor and can be older than a
			// later price or stock change made with the REST API.
			foreach ( array_unique( array_filter( [ $item->get_product_id(), $item->get_variation_id() ] ) ) as $product_id ) {
				$this->restore_date( $product_id );
			}
		}
	}
}
