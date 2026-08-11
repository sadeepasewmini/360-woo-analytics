<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ANFOWO_Helper {
	/**
	 * Formats a given number into the WooCommerce store currency.
	 */
	public static function format_currency( $amount ) {
		return 'LKR ' . number_format( (float) $amount, 2 );
	}
	
	/**
	 * Output template part from views.
	 */
	public static function get_template( $template_name, $args = array() ) {
		if ( ! empty( $args ) && is_array( $args ) ) {
			extract( $args );
		}
		
		$file = ANFOWO_PLUGIN_DIR . 'admin/views/' . $template_name . '.php';
		if ( file_exists( $file ) ) {
			include $file;
		}
	}

	/**
	 * Normalize custom order status slugs to avoid duplicates in reporting views.
	 */
	public static function normalize_status_slug( $status ) {
		$status = str_replace( 'wc-', '', $status );
		
		switch ( $status ) {
			case 'order-confirmed':
				return 'confirmed';
			case 'ready-to-pickup':
				return 'ready-pickup';
			case 'order-shipped':
				return 'shipped';
			default:
				return $status;
		}
	}

	/**
	 * Get customer loyalty badge based on completed order count.
	 * Matrix:
	 * 1 Completed Order -> Muses Loyalty Customer 💖
	 * 10 Completed Orders -> Bronze Badge 🛡️
	 * 25 Completed Orders -> Silver Badge 🥈
	 * 50 Completed Orders -> Gold Badge 🥇
	 * 75 Completed Orders -> Platinum Badge 💎
	 */
	public static function get_customer_badge( $orders_count ) {
		$orders = (int) $orders_count;
		if ( $orders >= 75 ) {
			return 'Platinum Badge';
		} elseif ( $orders >= 50 ) {
			return 'Gold Badge';
		} elseif ( $orders >= 25 ) {
			return 'Silver Badge';
		} elseif ( $orders >= 10 ) {
			return 'Bronze Badge';
		} elseif ( $orders >= 1 ) {
			return 'Muses Loyalty Customer';
		}
		return '-';
	}

	/**
	 * Get CSS class for customer loyalty badge.
	 */
	public static function get_customer_badge_class( $orders_count ) {
		$orders = (int) $orders_count;
		if ( $orders >= 75 ) {
			return 'badge-platinum';
		} elseif ( $orders >= 50 ) {
			return 'badge-gold';
		} elseif ( $orders >= 25 ) {
			return 'badge-silver';
		} elseif ( $orders >= 10 ) {
			return 'badge-bronze';
		} elseif ( $orders >= 1 ) {
			return 'badge-muses';
		}
		return 'badge-none';
	}
}

