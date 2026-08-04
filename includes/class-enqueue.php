<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ANFOWO_Enqueue {
	public function __construct() {
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
	}

	public function enqueue_scripts( $hook ) {
		// Only load on our plugin page
		if ( 'toplevel_page_360-analytics-for-woocommerce' !== $hook ) {
			return;
		}

		// Google Fonts: Inter
		wp_enqueue_style( 'anfowo-google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap', array(), ANFOWO_VERSION );

		// CSS
		$css_ver = file_exists( ANFOWO_PLUGIN_DIR . 'admin/assets/css/admin.css' ) ? filemtime( ANFOWO_PLUGIN_DIR . 'admin/assets/css/admin.css' ) : ANFOWO_VERSION;
		wp_enqueue_style( 'anfowo-admin-style', ANFOWO_PLUGIN_URL . 'admin/assets/css/admin.css', array(), $css_ver );

		// JS Dependencies
		wp_enqueue_script( 'anfowo-chart-js', ANFOWO_PLUGIN_URL . 'admin/assets/js/chart.umd.js', array(), '4.4.1', true );

		// Plugin Scripts
		$charts_ver = file_exists( ANFOWO_PLUGIN_DIR . 'admin/assets/js/charts.js' ) ? filemtime( ANFOWO_PLUGIN_DIR . 'admin/assets/js/charts.js' ) : ANFOWO_VERSION;
		wp_enqueue_script( 'anfowo-admin-charts', ANFOWO_PLUGIN_URL . 'admin/assets/js/charts.js', array( 'jquery', 'anfowo-chart-js' ), $charts_ver, true );
		$js_ver = file_exists( ANFOWO_PLUGIN_DIR . 'admin/assets/js/admin.js' ) ? filemtime( ANFOWO_PLUGIN_DIR . 'admin/assets/js/admin.js' ) : ANFOWO_VERSION;
		wp_enqueue_script( 'anfowo-admin-script', ANFOWO_PLUGIN_URL . 'admin/assets/js/admin.js', array( 'jquery', 'anfowo-admin-charts' ), $js_ver, true );

		// Localize for AJAX
		wp_localize_script( 'anfowo-admin-script', 'anfowoAdmin', array(
			'ajax_url' => admin_url( 'admin-ajax.php' ),
			'nonce'    => wp_create_nonce( 'anfowo_admin_nonce' ),
		) );
	}
}
