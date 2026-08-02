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
}
