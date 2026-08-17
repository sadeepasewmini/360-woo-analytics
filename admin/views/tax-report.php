<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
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
					<tr>
						<td><?php echo esc_html( $tax['name'] ); ?></td>
						<td><?php echo esc_html( $tax['rate'] ); ?>%</td>
						<td><?php echo esc_html( $tax['orders_count'] ); ?></td>
						<td><?php echo esc_html( ANFOWO_Helper::format_currency( $tax['tax_amount'] ) ); ?></td>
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
