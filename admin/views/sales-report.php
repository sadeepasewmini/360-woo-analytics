<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$kpi        = $data['sales']['kpi'] ?? array();
$table_data = $data['sales']['table'] ?? array();

$gross_sales = (float) ( $kpi['gross_sales'] ?? 0 );
$net_sales   = (float) ( $kpi['net_sales'] ?? 0 );
$orders      = (int) ( $kpi['orders'] ?? 0 );
$avg_order   = (float) ( $kpi['avg_order'] ?? 0 );
$shipping    = (float) ( $kpi['shipping'] ?? 0 );
$tax         = (float) ( $kpi['tax'] ?? 0 );

$show_gross    = $gross_sales > 0;
$show_net      = $net_sales > 0;
$show_orders   = $orders > 0;
$show_avg      = $avg_order > 0;
$show_shipping = $shipping > 0;
$show_tax      = $tax > 0;
?>

<!-- Sales KPI Grid -->
<?php if ( $show_gross || $show_net || $show_orders || $show_avg || $show_shipping || $show_tax ) : ?>
<div class="anfowo-grid">
	<?php if ( $show_gross ) : ?>
		<div class="anfowo-card">
			<div class="anfowo-card-header">
				<span class="anfowo-card-title"><?php esc_html_e( 'Gross Sales', '360-analytics-for-woocommerce' ); ?></span>
				<div class="anfowo-card-icon" style="background: rgba(79, 70, 229, 0.1); color: #4f46e5;">
					<svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V6m0 12v-2m0 0c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
				</div>
			</div>
			<div class="anfowo-card-value"><?php echo esc_html( ANFOWO_Helper::format_currency( $gross_sales ) ); ?></div>
		</div>
	<?php endif; ?>

	<?php if ( $show_net ) : ?>
		<div class="anfowo-card">
			<div class="anfowo-card-header">
				<span class="anfowo-card-title"><?php esc_html_e( 'Net Sales', '360-analytics-for-woocommerce' ); ?></span>
				<div class="anfowo-card-icon" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">
					<svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
				</div>
			</div>
			<div class="anfowo-card-value"><?php echo esc_html( ANFOWO_Helper::format_currency( $net_sales ) ); ?></div>
		</div>
	<?php endif; ?>

	<?php if ( $show_orders ) : ?>
		<div class="anfowo-card">
			<div class="anfowo-card-header">
				<span class="anfowo-card-title"><?php esc_html_e( 'Orders Count', '360-analytics-for-woocommerce' ); ?></span>
				<div class="anfowo-card-icon" style="background: rgba(245, 158, 11, 0.1); color: #f59e0b;">
					<svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
				</div>
			</div>
			<div class="anfowo-card-value"><?php echo esc_html( number_format( $orders ) ); ?></div>
		</div>
	<?php endif; ?>

	<?php if ( $show_avg ) : ?>
		<div class="anfowo-card">
			<div class="anfowo-card-header">
				<span class="anfowo-card-title"><?php esc_html_e( 'Avg. Order Value', '360-analytics-for-woocommerce' ); ?></span>
				<div class="anfowo-card-icon" style="background: rgba(139, 92, 246, 0.1); color: #8b5cf6;">
					<svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
				</div>
			</div>
			<div class="anfowo-card-value"><?php echo esc_html( ANFOWO_Helper::format_currency( $avg_order ) ); ?></div>
		</div>
	<?php endif; ?>

	<?php if ( $show_shipping ) : ?>
		<div class="anfowo-card">
			<div class="anfowo-card-header">
				<span class="anfowo-card-title"><?php esc_html_e( 'Shipping Collected', '360-analytics-for-woocommerce' ); ?></span>
				<div class="anfowo-card-icon" style="background: rgba(14, 165, 233, 0.1); color: #0ea5e9;">
					<svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 4H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-2m-4-1v8m0 0l3-3m-3 3L9 8m-5 5h2.586a1 1 0 01.707.293l2.414 2.414a1 1 0 00.707.293h3.172a1 1 0 00.707-.293l2.414-2.414a1 1 0 01.707-.293H20"></path></svg>
				</div>
			</div>
			<div class="anfowo-card-value"><?php echo esc_html( ANFOWO_Helper::format_currency( $shipping ) ); ?></div>
		</div>
	<?php endif; ?>

	<?php if ( $show_tax ) : ?>
		<div class="anfowo-card">
			<div class="anfowo-card-header">
				<span class="anfowo-card-title"><?php esc_html_e( 'Taxes Collected', '360-analytics-for-woocommerce' ); ?></span>
				<div class="anfowo-card-icon" style="background: rgba(244, 63, 94, 0.1); color: #f43f5e;">
					<svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l4.5-2 3.5 2 3.5-2 4.5 2z"></path></svg>
				</div>
			</div>
			<div class="anfowo-card-value"><?php echo esc_html( ANFOWO_Helper::format_currency( $tax ) ); ?></div>
		</div>
	<?php endif; ?>
</div>
<?php endif; ?>

<!-- Sales Filter Toolbar -->
<div class="anfowo-filter-toolbar">
	<div class="anfowo-filter-group">
		<div class="anfowo-search-box">
			<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
			<input type="text" id="anfowo-sales-search" class="anfowo-search-input" placeholder="<?php esc_attr_e( 'Search by date...', '360-analytics-for-woocommerce' ); ?>">
		</div>
		<select id="anfowo-sales-sort" class="anfowo-filter-select">
			<option value="default"><?php esc_html_e( 'Sort by Date (Default)', '360-analytics-for-woocommerce' ); ?></option>
			<option value="gross_desc"><?php esc_html_e( 'Highest Gross Sales', '360-analytics-for-woocommerce' ); ?></option>
			<option value="net_desc"><?php esc_html_e( 'Highest Net Sales', '360-analytics-for-woocommerce' ); ?></option>
			<option value="orders_desc"><?php esc_html_e( 'Most Orders', '360-analytics-for-woocommerce' ); ?></option>
		</select>
	</div>
	<div style="font-size: 13px; color: var(--anfowo-text-muted); font-weight: 500;">
		<?php 
		/* translators: %d: row count */
		printf( esc_html__( '%d Days Recorded', '360-analytics-for-woocommerce' ), count( $table_data ) ); 
		?>
	</div>
</div>

<!-- Sales Table -->
<div class="anfowo-content-table">
	<table class="anfowo-data-table" id="anfowo-sales-table">
		<thead>
			<tr>
				<th><?php esc_html_e( 'Date', '360-analytics-for-woocommerce' ); ?></th>
				<th><?php esc_html_e( 'Orders', '360-analytics-for-woocommerce' ); ?></th>
				<th><?php esc_html_e( 'Gross Sales', '360-analytics-for-woocommerce' ); ?></th>
				<th><?php esc_html_e( 'Net Sales', '360-analytics-for-woocommerce' ); ?></th>
				<th><?php esc_html_e( 'Shipping', '360-analytics-for-woocommerce' ); ?></th>
				<th><?php esc_html_e( 'Tax', '360-analytics-for-woocommerce' ); ?></th>
				<th><?php esc_html_e( 'Avg. Order Value', '360-analytics-for-woocommerce' ); ?></th>
			</tr>
		</thead>
		<tbody>
			<?php if ( ! empty( $table_data ) ) : ?>
				<?php foreach ( $table_data as $row ) : ?>
					<tr data-date="<?php echo esc_attr( strtolower( $row['date'] ) ); ?>" data-gross="<?php echo esc_attr( $row['gross_sales'] ); ?>" data-net="<?php echo esc_attr( $row['net_sales'] ); ?>" data-orders="<?php echo esc_attr( $row['orders'] ); ?>">
						<td><strong><?php echo esc_html( $row['date'] ); ?></strong></td>
						<td><?php echo esc_html( number_format( $row['orders'] ) ); ?></td>
						<td><?php echo esc_html( ANFOWO_Helper::format_currency( $row['gross_sales'] ) ); ?></td>
						<td><?php echo esc_html( ANFOWO_Helper::format_currency( $row['net_sales'] ) ); ?></td>
						<td><?php echo esc_html( ANFOWO_Helper::format_currency( $row['shipping'] ) ); ?></td>
						<td><?php echo esc_html( ANFOWO_Helper::format_currency( $row['tax'] ) ); ?></td>
						<td><?php echo esc_html( ANFOWO_Helper::format_currency( $row['avg_order'] ) ); ?></td>
					</tr>
				<?php endforeach; ?>
			<?php else : ?>
				<tr>
					<td colspan="7" class="anfowo-text-center"><?php esc_html_e( 'No sales data found for this period.', '360-analytics-for-woocommerce' ); ?></td>
				</tr>
			<?php endif; ?>
		</tbody>
	</table>
</div>

<script>
(function($) {
	function filterSales() {
		var q = $('#anfowo-sales-search').val().toLowerCase().trim();
		var sort = $('#anfowo-sales-sort').val();
		var $tbody = $('#anfowo-sales-table tbody');
		var $rows = $tbody.find('tr[data-date]');

		$rows.each(function() {
			var date = $(this).data('date') || '';
			if (!q || date.indexOf(q) !== -1) {
				$(this).show();
			} else {
				$(this).hide();
			}
		});

		var rowsArray = $rows.toArray();
		rowsArray.sort(function(a, b) {
			if (sort === 'gross_desc') {
				return parseFloat($(b).data('gross') || 0) - parseFloat($(a).data('gross') || 0);
			} else if (sort === 'net_desc') {
				return parseFloat($(b).data('net') || 0) - parseFloat($(a).data('net') || 0);
			} else if (sort === 'orders_desc') {
				return parseInt($(b).data('orders') || 0) - parseInt($(a).data('orders') || 0);
			}
			return 0; // default order
		});

		if (sort !== 'default') {
			$.each(rowsArray, function(index, row) {
				$tbody.append(row);
			});
		}
	}

	$(document).off('input', '#anfowo-sales-search').on('input', '#anfowo-sales-search', filterSales);
	$(document).off('change', '#anfowo-sales-sort').on('change', '#anfowo-sales-sort', filterSales);
})(jQuery);
</script>


