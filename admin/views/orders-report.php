<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound

$orders  = $data['orders']['orders']  ?? array();
$summary = $data['orders']['summary'] ?? array();

// Group orders by status (for local list filtering)
$grouped = array();
foreach ( $orders as $order ) {
	$sc = $order['status_class'];
	if ( ! isset( $grouped[ $sc ] ) ) {
		$grouped[ $sc ] = array();
	}
	$grouped[ $sc ][] = $order;
}

$total_orders  = $data['orders']['total_orders'] ?? 0;
$grand_total   = $data['orders']['grand_total']  ?? 0.0;

// Status badge mapping to match CSS
$badge_map = array(
	'completed'  => 'badge-completed',
	'processing' => 'badge-processing',
	'on-hold'    => 'badge-on-hold',
	'pending'    => 'badge-processing',
	'cancelled'  => 'badge-cancelled',
	'refunded'   => 'badge-cancelled',
	'failed'     => 'badge-cancelled',
);
?>

<!-- KPI Stats Grid -->
<div class="anfowo-grid" style="padding-bottom: 0;">
	<div class="anfowo-card">
		<div class="anfowo-card-header">
			<span class="anfowo-card-title"><?php esc_html_e( 'Total Orders', '360-analytics-for-woocommerce' ); ?></span>
			<div class="anfowo-card-icon" style="background: rgba(79, 70, 229, 0.1); color: #4f46e5;">
				<svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
			</div>
		</div>
		<div class="anfowo-card-value"><?php echo esc_html( number_format( $total_orders ) ); ?></div>
	</div>

	<div class="anfowo-card">
		<div class="anfowo-card-header">
			<span class="anfowo-card-title"><?php esc_html_e( 'Grand Total', '360-analytics-for-woocommerce' ); ?></span>
			<div class="anfowo-card-icon" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">
				<svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V6m0 12v-2m0 0c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
			</div>
		</div>
		<div class="anfowo-card-value"><?php echo esc_html( ANFOWO_Helper::format_currency( $grand_total ) ); ?></div>
	</div>

	<?php foreach ( $summary as $sc => $sdata ) : ?>
		<div class="anfowo-card">
			<div class="anfowo-card-header">
				<span class="anfowo-card-title"><?php echo esc_html( $sdata['label'] ); ?></span>
				<div class="anfowo-card-icon" style="background: rgba(139, 92, 246, 0.1); color: #8b5cf6;">
					<svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
				</div>
			</div>
			<div class="anfowo-card-value"><?php echo esc_html( number_format( $sdata['count'] ) ); ?></div>
			<div class="anfowo-card-subtitle" style="font-size: 12px; color: var(--anfowo-text-muted); margin-top: 8px;">
				<?php echo esc_html( ANFOWO_Helper::format_currency( $sdata['total'] ) ); ?>
			</div>
		</div>
	<?php endforeach; ?>
</div>

<!-- Status Filter Tabs -->
<div class="anfowo-order-filter-bar" style="margin: 32px 32px 0 32px; display: flex; gap: 8px; flex-wrap: wrap; background: #fff; padding: 10px; border-radius: var(--anfowo-radius-lg); border: 1px solid var(--anfowo-border); box-shadow: var(--anfowo-shadow-sm);">
	<button class="anfowo-order-filter-btn active" data-filter="all" style="background: var(--anfowo-primary-light); color: var(--anfowo-primary); border: none; padding: 8px 16px; border-radius: 8px; font-weight: 600; font-size: 13px; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: all 0.2s;">
		<?php esc_html_e( 'All Orders', '360-analytics-for-woocommerce' ); ?>
		<span style="background: rgba(79, 70, 229, 0.15); padding: 2px 8px; border-radius: 20px; font-size: 11px;"><?php echo esc_html( $total_orders ); ?></span>
	</button>

	<?php foreach ( $summary as $sc => $sdata ) : ?>
		<button class="anfowo-order-filter-btn" data-filter="<?php echo esc_attr( $sc ); ?>" style="background: transparent; color: var(--anfowo-text-muted); border: none; padding: 8px 16px; border-radius: 8px; font-weight: 500; font-size: 13px; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: all 0.2s;">
			<?php echo esc_html( $sdata['label'] ); ?>
			<span style="background: rgba(0, 0, 0, 0.05); padding: 2px 8px; border-radius: 20px; font-size: 11px;"><?php echo esc_html( $sdata['count'] ); ?></span>
		</button>
	<?php endforeach; ?>
</div>

<!-- Orders Table -->
<div style="margin-top: 24px;">
	<?php if ( empty( $orders ) ) : ?>
		<div class="anfowo-content-table">
			<div style="text-align: center; padding: 48px; color: var(--anfowo-text-muted); font-size: 14px;">
				<?php esc_html_e( 'No orders found for this period.', '360-analytics-for-woocommerce' ); ?>
			</div>
		</div>
	<?php else : ?>

		<!-- All Orders View -->
		<div class="anfowo-content-table anfowo-status-group anfowo-group-active" data-group="all">
			<table class="anfowo-data-table">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Order ID', '360-analytics-for-woocommerce' ); ?></th>
						<th><?php esc_html_e( 'Customer', '360-analytics-for-woocommerce' ); ?></th>
						<th><?php esc_html_e( 'Date', '360-analytics-for-woocommerce' ); ?></th>
						<th><?php esc_html_e( 'Status', '360-analytics-for-woocommerce' ); ?></th>
						<th><?php esc_html_e( 'Items', '360-analytics-for-woocommerce' ); ?></th>
						<th><?php esc_html_e( 'Total', '360-analytics-for-woocommerce' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $orders as $order ) :
						$badge_class = $badge_map[ $order['status_class'] ] ?? 'badge-completed';
					?>
						<tr>
							<td><strong style="color: var(--anfowo-primary);">#<?php echo esc_html( $order['id'] ); ?></strong></td>
							<td>
								<div style="font-weight: 600; color: var(--anfowo-text-main);"><?php echo esc_html( $order['customer_name'] ); ?></div>
								<?php if ( ! empty( $order['customer_email'] ) ) : ?>
									<div style="font-size: 12px; color: var(--anfowo-text-muted); margin-top: 2px;"><?php echo esc_html( $order['customer_email'] ); ?></div>
								<?php endif; ?>
								<div style="font-size: 12px; color: var(--anfowo-text-muted);"><?php echo esc_html( $order['billing_country'] ); ?></div>
							</td>
							<td style="white-space: nowrap;"><?php echo esc_html( $order['date'] ); ?></td>
							<td><span class="anfowo-badge <?php echo esc_attr( $badge_class ); ?>"><?php echo esc_html( $order['status'] ); ?></span></td>
							<td><?php echo esc_html( $order['items_count'] ); ?></td>
							<td style="font-weight: 700; color: var(--anfowo-text-main);"><?php echo esc_html( ANFOWO_Helper::format_currency( $order['total'] ) ); ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>

		<!-- Status-specific Views -->
		<?php foreach ( $grouped as $sc => $group_orders ) : ?>
			<div class="anfowo-content-table anfowo-status-group" data-group="<?php echo esc_attr( $sc ); ?>" style="display: none;">
				<table class="anfowo-data-table">
					<thead>
						<tr>
							<th><?php esc_html_e( 'Order ID', '360-analytics-for-woocommerce' ); ?></th>
							<th><?php esc_html_e( 'Customer', '360-analytics-for-woocommerce' ); ?></th>
							<th><?php esc_html_e( 'Date', '360-analytics-for-woocommerce' ); ?></th>
							<th><?php esc_html_e( 'Items', '360-analytics-for-woocommerce' ); ?></th>
							<th><?php esc_html_e( 'Total', '360-analytics-for-woocommerce' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $group_orders as $order ) : ?>
							<tr>
								<td><strong style="color: var(--anfowo-primary);">#<?php echo esc_html( $order['id'] ); ?></strong></td>
								<td>
									<div style="font-weight: 600; color: var(--anfowo-text-main);"><?php echo esc_html( $order['customer_name'] ); ?></div>
									<?php if ( ! empty( $order['customer_email'] ) ) : ?>
										<div style="font-size: 12px; color: var(--anfowo-text-muted); margin-top: 2px;"><?php echo esc_html( $order['customer_email'] ); ?></div>
									<?php endif; ?>
									<div style="font-size: 12px; color: var(--anfowo-text-muted);"><?php echo esc_html( $order['billing_country'] ); ?></div>
								</td>
								<td style="white-space: nowrap;"><?php echo esc_html( $order['date'] ); ?></td>
								<td><?php echo esc_html( $order['items_count'] ); ?></td>
								<td style="font-weight: 700; color: var(--anfowo-text-main);"><?php echo esc_html( ANFOWO_Helper::format_currency( $order['total'] ) ); ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		<?php endforeach; ?>

	<?php endif; ?>
</div>

<script>
(function($) {
	$(document).off('click', '.anfowo-order-filter-btn').on('click', '.anfowo-order-filter-btn', function() {
		// Update active class
		$('.anfowo-order-filter-btn').removeClass('active');
		$(this).addClass('active');

		// Update buttons styling
		$('.anfowo-order-filter-btn').css({
			'background': 'transparent',
			'color': 'var(--anfowo-text-muted)',
			'font-weight': '500'
		}).find('span').css({
			'background': 'rgba(0, 0, 0, 0.05)',
			'color': 'var(--anfowo-text-muted)'
		});
		
		$(this).css({
			'background': 'var(--anfowo-primary-light)',
			'color': 'var(--anfowo-primary)',
			'font-weight': '600'
		}).find('span').css({
			'background': 'rgba(79, 70, 229, 0.15)',
			'color': 'var(--anfowo-primary)'
		});

		var filter = $(this).data('filter');

		// Switch visible tables
		$('.anfowo-status-group').css('display', 'none').removeClass('anfowo-group-active');
		var $activeGroup = $('.anfowo-status-group[data-group="' + filter + '"]');
		$activeGroup.css('display', 'block').addClass('anfowo-group-active');
		if (typeof window.initAllTablePaginations === 'function') {
			window.initAllTablePaginations($activeGroup);
		}
		if (typeof window.adjustKpiFontSizes === 'function') {
			window.adjustKpiFontSizes();
		}
	});
})(jQuery);
</script>
