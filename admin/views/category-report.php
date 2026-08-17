<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
?>

<div class="anfowo-chart-section">
	<div class="anfowo-chart-box">
		<h2><?php esc_html_e( 'Category Performance', '360-analytics-for-woocommerce' ); ?></h2>
		<div class="anfowo-chart-container anfowo-full-chart">
			<canvas id="anfowo-category-chart"></canvas>
		</div>
	</div>
</div>

<div class="anfowo-content-table">
	<table class="anfowo-data-table" id="anfowo-category-table">
		<thead>
			<tr>
				<th><?php esc_html_e( 'Category Name', '360-analytics-for-woocommerce' ); ?></th>
				<th><?php esc_html_e( 'Items Sold', '360-analytics-for-woocommerce' ); ?></th>
				<th><?php esc_html_e( 'Net Revenue', '360-analytics-for-woocommerce' ); ?></th>
			</tr>
		</thead>
		<tbody>
			<?php 
			if ( ! empty( $data['categories']['table'] ) ) {
				foreach ( $data['categories']['table'] as $cat ) {
					$thumbnail_id = get_term_meta( $cat['term_id'], 'thumbnail_id', true );
					
					?>
					<tr>
						
						<td><?php echo esc_html( $cat['name'] ); ?></td>
						<td><?php echo esc_html( $cat['items_sold'] ); ?></td>
						<td><?php echo esc_html( ANFOWO_Helper::format_currency( $cat['revenue'] ) ); ?></td>
					</tr>
					<?php
				}
			} else {
				?>
				<tr>
					<td colspan="3" class="anfowo-text-center"><?php esc_html_e( 'No data available.', '360-analytics-for-woocommerce' ); ?></td>
				</tr>
				<?php
			}
			?>
		</tbody>
	</table>
</div>
