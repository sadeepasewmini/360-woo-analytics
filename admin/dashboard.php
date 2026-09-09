<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<?php
/*
 * WordPress automatically injects admin_notices inside the first .wrap div
 * of a page callback. We use a minimal .wrap here purely as the notices anchor,
 * then render the plugin UI separately so notices always appear above the header.
 */
?>
<div class="wrap anfowo-notices-wrap">
	<?php
	/* Intentionally empty – WordPress will inject admin_notices here. */
	/* The h2 is a non-printing tag that gives WP a valid .wrap to target. */
	?>
	<h2 class="screen-reader-text"></h2>
</div>

<div class="anfowo-wrap">
	<!-- Sticky Header & Navigation Container -->
	<div class="anfowo-sticky-header">
		<!-- Glassy Elite Header -->
		<div class="anfowo-header">
			<h1><?php esc_html_e( '360 Analytics for WooCommerce', '360-analytics-for-woocommerce' ); ?></h1>
			<div class="anfowo-controls">
				<select id="anfowo-period-select">
					<option value="today"><?php esc_html_e( 'Today', '360-analytics-for-woocommerce' ); ?></option>
					<option value="yesterday"><?php esc_html_e( 'Yesterday', '360-analytics-for-woocommerce' ); ?></option>
					<option value="last_7_days"><?php esc_html_e( 'Last 7 Days', '360-analytics-for-woocommerce' ); ?></option>
					<option value="last_30_days" selected><?php esc_html_e( 'Last 30 Days', '360-analytics-for-woocommerce' ); ?></option>
					<option value="last_month"><?php esc_html_e( 'Last Month', '360-analytics-for-woocommerce' ); ?></option>
					<option value="last_year"><?php esc_html_e( 'Last Year', '360-analytics-for-woocommerce' ); ?></option>
					<option value="custom"><?php esc_html_e( 'Custom Range', '360-analytics-for-woocommerce' ); ?></option>
				</select>

				<div id="anfowo-custom-dates" style="display: none;">
					<input type="date" id="anfowo-start-date" value="<?php echo esc_attr( gmdate( 'Y-m-d', strtotime( '-30 days' ) ) ); ?>">
					<input type="date" id="anfowo-end-date" value="<?php echo esc_attr( gmdate( 'Y-m-d' ) ); ?>">
				</div>

				<button id="anfowo-export-csv" class="anfowo-btn-export-alt">
					<?php esc_html_e( 'Export CSV', '360-analytics-for-woocommerce' ); ?>
				</button>
			</div>
		</div>

		<?php
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$anfowo_current_tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'overview';
		$anfowo_valid_tabs  = array( 'overview', 'sales', 'orders', 'products', 'categories', 'taxonomies', 'taxes', 'customers', 'stock' );
		if ( ! in_array( $anfowo_current_tab, $anfowo_valid_tabs, true ) ) {
			$anfowo_current_tab = 'overview';
		}
		?>
		<!-- Segmented Navigation -->
		<div class="anfowo-nav">
			<div class="anfowo-nav-item <?php echo $anfowo_current_tab === 'overview' ? 'active' : ''; ?>" data-tab="overview">
				<span class="anfowo-nav-icon-wrap">
					<svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
				</span>
				<span><?php esc_html_e( 'Overview', '360-analytics-for-woocommerce' ); ?></span>
			</div>
			<div class="anfowo-nav-item <?php echo $anfowo_current_tab === 'sales' ? 'active' : ''; ?>" data-tab="sales">
				<span class="anfowo-nav-icon-wrap">
					<svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
				</span>
				<span><?php esc_html_e( 'Sales', '360-analytics-for-woocommerce' ); ?></span>
			</div>
			<div class="anfowo-nav-item <?php echo $anfowo_current_tab === 'orders' ? 'active' : ''; ?>" data-tab="orders">
				<span class="anfowo-nav-icon-wrap">
					<svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
				</span>
				<span><?php esc_html_e( 'Orders', '360-analytics-for-woocommerce' ); ?></span>
			</div>
			<div class="anfowo-nav-item <?php echo $anfowo_current_tab === 'products' ? 'active' : ''; ?>" data-tab="products">
				<span class="anfowo-nav-icon-wrap">
					<svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
				</span>
				<span><?php esc_html_e( 'Products', '360-analytics-for-woocommerce' ); ?></span>
			</div>
			<div class="anfowo-nav-item <?php echo $anfowo_current_tab === 'categories' ? 'active' : ''; ?>" data-tab="categories">
				<span class="anfowo-nav-icon-wrap">
					<svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
				</span>
				<span><?php esc_html_e( 'Categories', '360-analytics-for-woocommerce' ); ?></span>
			</div>
			<div class="anfowo-nav-item <?php echo $anfowo_current_tab === 'taxonomies' ? 'active' : ''; ?>" data-tab="taxonomies">
				<span class="anfowo-nav-icon-wrap">
					<svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/></svg>
				</span>
				<span><?php esc_html_e( 'Taxonomies', '360-analytics-for-woocommerce' ); ?></span>
			</div>
			<div class="anfowo-nav-item <?php echo $anfowo_current_tab === 'taxes' ? 'active' : ''; ?>" data-tab="taxes">
				<span class="anfowo-nav-icon-wrap">
					<svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/></svg>
				</span>
				<span><?php esc_html_e( 'Taxes', '360-analytics-for-woocommerce' ); ?></span>
			</div>
			<div class="anfowo-nav-item <?php echo $anfowo_current_tab === 'customers' ? 'active' : ''; ?>" data-tab="customers">
				<span class="anfowo-nav-icon-wrap">
					<svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5 5 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
				</span>
				<span><?php esc_html_e( 'Customers', '360-analytics-for-woocommerce' ); ?></span>
			</div>
			<div class="anfowo-nav-item <?php echo $anfowo_current_tab === 'stock' ? 'active' : ''; ?>" data-tab="stock">
				<span class="anfowo-nav-icon-wrap">
					<svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
				</span>
				<span><?php esc_html_e( 'Stock', '360-analytics-for-woocommerce' ); ?></span>
			</div>
		</div>
</div>

	<!-- Dynamic Content Area -->
	<div id="anfowo-dashboard-content" class="anfowo-container">
		<!-- AJAX loaded content -->
		<div class="anfowo-loader-placeholder">
			<div class="anfowo-spinner"></div>
		</div>
	</div>
</div>
