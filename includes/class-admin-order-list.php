<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ANFOWO_Admin_Order_List {

	public function __construct() {
		// Do not modify the WooCommerce/WordPress order list page.
		/*
		// Hooks for High-Performance Order Storage (HPOS)
		add_filter( 'manage_woocommerce_page_wc-orders_columns', array( $this, 'modify_order_columns' ), 99 );
		add_action( 'manage_woocommerce_page_wc-orders_custom_column', array( $this, 'render_order_columns' ), 10, 2 );

		// Hooks for Legacy Custom Post Type (CPT)
		add_filter( 'manage_edit-shop_order_columns', array( $this, 'modify_order_columns' ), 99 );
		add_action( 'manage_shop_order_posts_custom_column', array( $this, 'render_order_columns_legacy' ), 10, 2 );
		*/
	}

	/**
	 * Modify the columns in the WooCommerce Orders list table.
	 */
	public function modify_order_columns( $columns ) {
		$new_columns = array();
		
		foreach ( $columns as $key => $name ) {
			// Remove any existing "Origin" columns (this fixes the "first origin column" duplicate issue)
			if ( stripos( $key, 'origin' ) !== false || stripos( $name, 'Origin' ) !== false ) {
				continue;
			}
			
			// Add the current column
			$new_columns[ $key ] = $name;
			
			// Insert our new columns immediately after the "Total" column
			if ( 'order_total' === $key ) {
				$new_columns['preorder_date'] = __( 'Preorder Date', '360-analytics-for-woocommerce' );
				$new_columns['origin_custom'] = __( 'Origin', '360-analytics-for-woocommerce' );
			}
		}

		return $new_columns;
	}

	/**
	 * Render the content for our custom columns (HPOS).
	 */
	public function render_order_columns( $column, $order ) {
		if ( ! is_a( $order, 'WC_Order' ) ) {
			if ( is_numeric( $order ) ) {
				$order = wc_get_order( $order );
			} else {
				return;
			}
		}
		if ( ! $order ) {
			return;
		}

		if ( 'preorder_date' === $column ) {
			// Fetch preorder date from order meta. Adjust the meta key '_preorder_date' if your system uses a different one.
			$preorder = method_exists( $order, 'get_meta' ) ? $order->get_meta( '_preorder_date' ) : ''; 
			if ( $preorder ) {
				echo esc_html( $preorder );
			} else {
				// Leave empty if no preorder date, matching the screenshot where some are blank
			}
		}

		if ( 'origin_custom' === $column ) {
			global $wpdb;
			$order_id = method_exists( $order, 'get_id' ) ? $order->get_id() : 0;
			$origin = '';

			if ( $order_id > 0 ) {
				// Fetch the origin directly from our custom column in wp_wc_order_stats
				// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
				$origin = $wpdb->get_var( $wpdb->prepare( 
					"SELECT origin FROM {$wpdb->prefix}wc_order_stats WHERE order_id = %d", 
					$order_id 
				) );
			}

			// Fallback to order meta if not found in stats table
			if ( empty( $origin ) && method_exists( $order, 'get_meta' ) ) {
				$origin = $order->get_meta( '_order_origin' );
			}

			if ( ! empty( $origin ) ) {
				echo esc_html( $origin );
			} else {
				echo esc_html__( 'Unknown', '360-analytics-for-woocommerce' );
			}
		}
	}

	/**
	 * Render the content for our custom columns (Legacy CPT).
	 */
	public function render_order_columns_legacy( $column, $post_id ) {
		$order = wc_get_order( $post_id );
		if ( $order ) {
			$this->render_order_columns( $column, $order );
		}
	}
}
