<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
?>

<div class="anfowo-chart-section">
	<div class="anfowo-chart-box">
		<h2><?php esc_html_e( 'Product Performance', '360-analytics-for-woocommerce' ); ?></h2>
		<div class="anfowo-chart-container anfowo-full-chart">
			<canvas id="anfowo-product-chart"></canvas>
		</div>
	</div>
</div>

<div class="anfowo-content-table">
	<table class="anfowo-data-table" id="anfowo-product-table">
		<thead>
			<tr>
				<th style="width: 60px;"></th>
				<th><?php esc_html_e( 'Product Name', '360-analytics-for-woocommerce' ); ?></th>
				<th><?php esc_html_e( 'Items Sold', '360-analytics-for-woocommerce' ); ?></th>
				<th><?php esc_html_e( 'Net Revenue', '360-analytics-for-woocommerce' ); ?></th>
				<th><?php esc_html_e( 'Category', '360-analytics-for-woocommerce' ); ?></th>
			</tr>
		</thead>
		<tbody>
			<?php 
			if ( ! empty( $data['products']['table'] ) ) {
				foreach ( $data['products']['table'] as $product ) {
					$image_url = get_the_post_thumbnail_url( $product['product_id'], 'thumbnail' ) ?: wc_placeholder_img_src();
					?>
					<tr>
						<td><img src="<?php echo esc_url( $image_url ); ?>" style="width: 40px; height: 40px; border-radius: 8px; object-fit: cover;"></td>
						<td><?php echo esc_html( $product['name'] ); ?></td>
						<td><?php echo esc_html( $product['items_sold'] ); ?></td>
						<td><?php echo esc_html( ANFOWO_Helper::format_currency( $product['revenue'] ) ); ?></td>
						<td><?php echo wp_kses_post( $product['categories'] ); ?></td>
					</tr>
					<?php
				}
			} else {
				?>
				<tr>
					<td colspan="5" class="anfowo-text-center"><?php esc_html_e( 'No data available.', '360-analytics-for-woocommerce' ); ?></td>
				</tr>
				<?php
			}
			?>
		</tbody>
	</table>
</div>