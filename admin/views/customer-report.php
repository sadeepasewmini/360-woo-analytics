<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="anfowo-chart-section">
	<div class="anfowo-chart-box">
		<h2><?php esc_html_e( 'Customer LTV Insights', '360-analytics-for-woocommerce' ); ?></h2>
		<div class="anfowo-chart-container anfowo-full-chart">
			<canvas id="anfowo-customer-chart"></canvas>
		</div>
	</div>
</div>

<!-- Customer Filter Toolbar -->
<div class="anfowo-filter-toolbar">
	<div class="anfowo-filter-group">
		<div class="anfowo-search-box">
			<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
			<input type="text" id="anfowo-customer-search" class="anfowo-search-input" placeholder="<?php esc_attr_e( 'Search by name, email, location...', '360-analytics-for-woocommerce' ); ?>">
		</div>
		<select id="anfowo-customer-sort" class="anfowo-filter-select">
			<option value="default"><?php esc_html_e( 'Default Order', '360-analytics-for-woocommerce' ); ?></option>
			<option value="ltv_desc"><?php esc_html_e( 'Highest LTV', '360-analytics-for-woocommerce' ); ?></option>
			<option value="orders_desc"><?php esc_html_e( 'Most Orders', '360-analytics-for-woocommerce' ); ?></option>
		</select>
	</div>
</div>

<div class="anfowo-content-table">
	<table class="anfowo-data-table" id="anfowo-customer-table">
		<thead>
			<tr>
				<th><?php esc_html_e( 'Customer', '360-analytics-for-woocommerce' ); ?></th>
				<th><?php esc_html_e( 'Location', '360-analytics-for-woocommerce' ); ?></th>
				<th><?php esc_html_e( 'Orders', '360-analytics-for-woocommerce' ); ?></th>
				<th><?php esc_html_e( 'LTV', '360-analytics-for-woocommerce' ); ?></th>
				<th><?php esc_html_e( 'Last Active', '360-analytics-for-woocommerce' ); ?></th>
			</tr>
		</thead>
		<tbody>
			<?php 
			if ( ! empty( $data['customers']['table'] ) ) {
				foreach ( $data['customers']['table'] as $customer ) {
					$raw_name = trim( $customer['name'] ) !== '' ? $customer['name'] : 'Guest';
					$display_name = $raw_name;
					if ( trim( $customer['email'] ) !== '' ) {
						$display_name .= '<br><small style="color: var(--anfowo-text-muted);">' . esc_html( $customer['email'] ) . '</small>';
					}
					$location = trim( $customer['city'] . ' ' . $customer['country'] );
					if ( empty( $location ) ) {
						$location = '-';
					}
					$search_data = $raw_name . ' ' . $customer['email'] . ' ' . $location;
					?>
					<tr data-search="<?php echo esc_attr( strtolower( $search_data ) ); ?>" data-ltv="<?php echo esc_attr( $customer['ltv'] ); ?>" data-orders="<?php echo esc_attr( $customer['orders_count'] ); ?>">
						<td style="font-weight: 600;"><?php echo wp_kses_post( $display_name ); ?></td>
						<td><?php echo esc_html( $location ); ?></td>
						<td style="font-weight: 600; color: var(--anfowo-primary);"><?php echo esc_html( number_format_i18n( $customer['orders_count'] ) ); ?></td>
						<td style="font-weight: 700; color: var(--anfowo-text-main);"><?php echo esc_html( ANFOWO_Helper::format_currency( $customer['ltv'] ) ); ?></td>
						<td style="white-space: nowrap;"><?php echo esc_html( date_i18n( get_option( 'date_format' ), strtotime( $customer['last_order'] ) ) ); ?></td>
					</tr>
					<?php
				}
			} else {
				?>
				<tr>
					<td colspan="5" class="anfowo-text-center"><?php esc_html_e( 'No data available for this period.', '360-analytics-for-woocommerce' ); ?></td>
				</tr>
				<?php
			}
			?>
		</tbody>
	</table>
</div>

<script>
(function($) {
	function filterCustomers() {
		var q = $('#anfowo-customer-search').val().toLowerCase().trim();
		var sort = $('#anfowo-customer-sort').val();
		var $tbody = $('#anfowo-customer-table tbody');
		var $rows = $tbody.find('tr[data-search]');

		$rows.each(function() {
			var searchData = $(this).data('search') || '';
			if (!q || searchData.indexOf(q) !== -1) {
				$(this).show();
			} else {
				$(this).hide();
			}
		});

		var rowsArray = $rows.toArray();
		rowsArray.sort(function(a, b) {
			if (sort === 'ltv_desc') {
				return parseFloat($(b).data('ltv') || 0) - parseFloat($(a).data('ltv') || 0);
			} else if (sort === 'orders_desc') {
				return parseInt($(b).data('orders') || 0) - parseInt($(a).data('orders') || 0);
			}
			return 0;
		});

		if (sort !== 'default') {
			$.each(rowsArray, function(index, row) {
				$tbody.append(row);
			});
		}
	}

	$(document).off('input', '#anfowo-customer-search').on('input', '#anfowo-customer-search', filterCustomers);
	$(document).off('change', '#anfowo-customer-sort').on('change', '#anfowo-customer-sort', filterCustomers);
})(jQuery);
</script>

