<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="anfowo-grid">
	<div class="anfowo-card">
		<div class="anfowo-card-header">
			<span class="anfowo-card-title"><?php esc_html_e( 'Total Tax Collected', '360-analytics-for-woocommerce' ); ?></span>
		</div>
		<div class="anfowo-card-value">
			<?php 
			$total_tax = 0;
			if ( ! empty( $data['taxes']['table'] ) ) {
				foreach ( $data['taxes']['table'] as $tax ) {
					$total_tax += $tax['tax_amount'];
				}
			}
			echo esc_html( ANFOWO_Helper::format_currency( $total_tax ) );
			?>
		</div>
	</div>
</div>

<!-- Tax Filter Toolbar -->
<div class="anfowo-filter-toolbar">
	<div class="anfowo-filter-group">
		<div class="anfowo-search-box">
			<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
			<input type="text" id="anfowo-tax-search" class="anfowo-search-input" placeholder="<?php esc_attr_e( 'Search tax rates...', '360-analytics-for-woocommerce' ); ?>">
		</div>
	</div>
</div>

<div class="anfowo-content-table">
	<table class="anfowo-data-table" id="anfowo-tax-table">
		<thead>
			<tr>
				<th><?php esc_html_e( 'Tax Rate Name', '360-analytics-for-woocommerce' ); ?></th>
				<th><?php esc_html_e( 'Tax Rate (%)', '360-analytics-for-woocommerce' ); ?></th>
				<th><?php esc_html_e( 'Orders Count', '360-analytics-for-woocommerce' ); ?></th>
				<th><?php esc_html_e( 'Total Tax Collected', '360-analytics-for-woocommerce' ); ?></th>
			</tr>
		</thead>
		<tbody>
			<?php 
			if ( ! empty( $data['taxes']['table'] ) ) {
				foreach ( $data['taxes']['table'] as $tax ) {
					?>
					<tr data-name="<?php echo esc_attr( strtolower( $tax['name'] ) ); ?>">
						<td style="font-weight: 600;"><?php echo esc_html( $tax['name'] ); ?></td>
						<td><?php echo esc_html( $tax['rate'] ); ?>%</td>
						<td><?php echo esc_html( number_format_i18n( $tax['orders_count'] ) ); ?></td>
						<td style="font-weight: 700; color: var(--anfowo-text-main);"><?php echo esc_html( ANFOWO_Helper::format_currency( $tax['tax_amount'] ) ); ?></td>
					</tr>
					<?php
				}
			} else {
				?>
				<tr>
					<td colspan="4" class="anfowo-text-center"><?php esc_html_e( 'No data available.', '360-analytics-for-woocommerce' ); ?></td>
				</tr>
				<?php
			}
			?>
		</tbody>
	</table>
</div>

<script>
(function($) {
	$(document).off('input', '#anfowo-tax-search').on('input', '#anfowo-tax-search', function() {
		var q = $(this).val().toLowerCase().trim();
		$('#anfowo-tax-table tbody tr[data-name]').each(function() {
			var name = $(this).data('name') || '';
			if (!q || name.indexOf(q) !== -1) {
				$(this).show();
			} else {
				$(this).hide();
			}
		});
	});
})(jQuery);
</script>

