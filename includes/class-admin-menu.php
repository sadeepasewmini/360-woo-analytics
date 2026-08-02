<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ANFOWO_Admin_Menu {
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'register_menu' ) );
	}

	public function register_menu() {
		add_menu_page(
			__( '360 Analytics for WooCommerce', '360-analytics-for-woocommerce' ),
			__( '360 Analytics', '360-analytics-for-woocommerce' ),
			'manage_woocommerce',
			'360-analytics-for-woocommerce',
			array( $this, 'render_dashboard' ),
			'dashicons-chart-pie',
			56
		);
	}

	public function render_dashboard() {
		require_once ANFOWO_PLUGIN_DIR . 'admin/dashboard.php';
	}
}
