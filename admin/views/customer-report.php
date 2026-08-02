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
					$name = trim( $customer['name'] ) !== '' ? $customer['name'] : 'Guest';
					if ( trim( $customer['email'] ) !== '' ) {
						$name .= '<br><small>' . esc_html( $customer['email'] ) . '</small>';
					}
					$location = trim( $customer['city'] . ' ' . $customer['country'] );
					if ( empty( $location ) ) {
						$location = '-';
					}
					?>
					<tr>
						<td><?php echo wp_kses_post( $name ); ?></td>
						<td><?php echo esc_html( $location ); ?></td>
						<td><?php echo esc_html( $customer['orders_count'] ); ?></td>
						<td><?php echo esc_html( ANFOWO_Helper::format_currency( $customer['ltv'] ) ); ?></td>
						<td><?php echo esc_html( date_i18n( get_option( 'date_format' ), strtotime( $customer['last_order'] ) ) ); ?></td>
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
