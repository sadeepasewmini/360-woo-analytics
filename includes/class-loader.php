<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ANFOWO_Loader {
	public static function load_classes() {
		// Helpers & DB
		require_once ANFOWO_PLUGIN_DIR . 'includes/class-helper.php';
		require_once ANFOWO_PLUGIN_DIR . 'includes/class-date-resolver.php';
		require_once ANFOWO_PLUGIN_DIR . 'includes/class-database.php';

		// Admin
		require_once ANFOWO_PLUGIN_DIR . 'includes/class-admin-menu.php';
		require_once ANFOWO_PLUGIN_DIR . 'includes/class-admin-order-list.php';
		require_once ANFOWO_PLUGIN_DIR . 'includes/class-enqueue.php';
		require_once ANFOWO_PLUGIN_DIR . 'includes/class-ajax-handler.php';

		// Queries
		require_once ANFOWO_PLUGIN_DIR . 'queries/class-product-query.php';
		require_once ANFOWO_PLUGIN_DIR . 'queries/class-category-query.php';
		require_once ANFOWO_PLUGIN_DIR . 'queries/class-taxonomy-query.php';
		require_once ANFOWO_PLUGIN_DIR . 'queries/class-tax-query.php';
		require_once ANFOWO_PLUGIN_DIR . 'queries/class-customer-query.php';
		require_once ANFOWO_PLUGIN_DIR . 'queries/class-order-query.php';
		require_once ANFOWO_PLUGIN_DIR . 'queries/class-sales-query.php';
		require_once ANFOWO_PLUGIN_DIR . 'queries/class-stock-query.php';

		// API & Exports
		require_once ANFOWO_PLUGIN_DIR . 'api/class-rest-api.php';
		require_once ANFOWO_PLUGIN_DIR . 'exports/class-csv-export.php';
	}
}
