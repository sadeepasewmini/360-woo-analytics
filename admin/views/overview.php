<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$summary = $data['summary'] ?? array();
?>

<div class="anfowo-filter-toolbar">
	<div class="anfowo-filter-group">
		<strong style="font-size: 14px; color: var(--anfowo-text-main); display: flex; align-items: center; gap: 8px;">
			<svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
			<?php esc_html_e( 'Overview Performance Summary', '360-analytics-for-woocommerce' ); ?>
		</strong>
	</div>
	<div class="anfowo-filter-group">
		<div class="anfowo-search-box">
			<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
			<input type="text" id="anfowo-overview-search" class="anfowo-search-input" placeholder="<?php esc_attr_e( 'Search overview metrics...', '360-analytics-for-woocommerce' ); ?>">
		</div>
	</div>
</div>

<div class="anfowo-grid">
	<!-- Revenue Card -->
	<div class="anfowo-card" data-title="<?php esc_attr_e( 'Total Revenue Lifetime', '360-analytics-for-woocommerce' ); ?>">
		<div class="anfowo-card-header">
			<span class="anfowo-card-title"><?php esc_html_e( 'Total Revenue', '360-analytics-for-woocommerce' ); ?></span>
			<div class="anfowo-card-icon" style="background: rgba(79, 70, 229, 0.1); color: #4f46e5;">
				<svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V6m0 12v-2m0 0c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
				</svg>
			</div>
		</div>
		<div class="anfowo-card-value"><?php echo esc_html( ANFOWO_Helper::format_currency( $summary['total_sales'] ?? 0 ) ); ?></div>
		<?php if ( isset( $summary['lifetime_sales'] ) && $summary['lifetime_sales'] > 0 ) : ?>
			<div class="anfowo-card-trend" style="color: var(--anfowo-text-muted); font-weight: 500;">
				<svg style="width: 14px; height: 14px; margin-right: 2px; color: var(--anfowo-primary);" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
				</svg>
				<?php 
				/* translators: %s: lifetime revenue amount */
				printf( esc_html__( 'Lifetime: %s', '360-analytics-for-woocommerce' ), esc_html( ANFOWO_Helper::format_currency( $summary['lifetime_sales'] ) ) ); 
				?>
			</div>
		<?php endif; ?>
	</div>

	<!-- Orders Card -->
	<div class="anfowo-card" data-title="<?php esc_attr_e( 'Orders Count', '360-analytics-for-woocommerce' ); ?>">
		<div class="anfowo-card-header">
			<span class="anfowo-card-title"><?php esc_html_e( 'Orders Count', '360-analytics-for-woocommerce' ); ?></span>
			<div class="anfowo-card-icon" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">
				<svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
				</svg>
			</div>
		</div>
		<div class="anfowo-card-value"><?php echo esc_html( number_format_i18n( $summary['order_count'] ?? 0 ) ); ?></div>
	</div>

	<!-- Items Sold Card -->
	<div class="anfowo-card" data-title="<?php esc_attr_e( 'Items Sold Quantity', '360-analytics-for-woocommerce' ); ?>">
		<div class="anfowo-card-header">
			<span class="anfowo-card-title"><?php esc_html_e( 'Items Sold', '360-analytics-for-woocommerce' ); ?></span>
			<div class="anfowo-card-icon" style="background: rgba(245, 158, 11, 0.1); color: #f59e0b;">
				<svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
				</svg>
			</div>
		</div>
		<div class="anfowo-card-value"><?php echo esc_html( number_format_i18n( $summary['items_sold'] ?? 0 ) ); ?></div>
	</div>

	<!-- Average Value Card -->
	<div class="anfowo-card" data-title="<?php esc_attr_e( 'Average Order Value AOV', '360-analytics-for-woocommerce' ); ?>">
		<div class="anfowo-card-header">
			<span class="anfowo-card-title"><?php esc_html_e( 'Average Order', '360-analytics-for-woocommerce' ); ?></span>
			<div class="anfowo-card-icon" style="background: rgba(139, 92, 246, 0.1); color: #8b5cf6;">
				<svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
				</svg>
			</div>
		</div>
		<div class="anfowo-card-value">
			<?php 
			$avg = ($summary['order_count'] > 0) ? ($summary['total_sales'] / $summary['order_count']) : 0;
			echo esc_html( ANFOWO_Helper::format_currency( $avg ) );
			?>
		</div>
	</div>
</div>

<div class="anfowo-chart-section">
	<div class="anfowo-chart-box">
		<h2><?php esc_html_e( 'Sales Evolution', '360-analytics-for-woocommerce' ); ?></h2>
		<div class="anfowo-chart-container anfowo-full-chart">
			<canvas id="anfowo-main-chart"></canvas>
		</div>
	</div>
</div>

<script>
(function($) {
	$(document).off('input', '#anfowo-overview-search').on('input', '#anfowo-overview-search', function() {
		var q = $(this).val().toLowerCase().trim();
		$('.anfowo-grid .anfowo-card').each(function() {
			var text = ($(this).data('title') || '') + ' ' + $(this).text();
			if (!q || text.toLowerCase().indexOf(q) !== -1) {
				$(this).show();
			} else {
				$(this).hide();
			}
		});
	});
})(jQuery);
</script>

