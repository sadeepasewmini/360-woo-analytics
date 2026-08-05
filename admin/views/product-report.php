<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="anfowo-chart-section">
	<div class="anfowo-chart-box">
		<h2><?php esc_html_e( 'Product Performance', '360-analytics-for-woocommerce' ); ?></h2>
		<div class="anfowo-chart-container anfowo-full-chart">
			<canvas id="anfowo-product-chart"></canvas>
		</div>
	</div>
</div>

<!-- Product Filter Toolbar -->
<div class="anfowo-filter-toolbar">
	<div class="anfowo-filter-group">
		<div class="anfowo-search-box">
			<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
			<input type="text" id="anfowo-product-search" class="anfowo-search-input" placeholder="<?php esc_attr_e( 'Search by product name or category...', '360-analytics-for-woocommerce' ); ?>">
		</div>
		<select id="anfowo-product-sort" class="anfowo-filter-select">
			<option value="default"><?php esc_html_e( 'Default Order', '360-analytics-for-woocommerce' ); ?></option>
			<option value="revenue_desc"><?php esc_html_e( 'Highest Revenue', '360-analytics-for-woocommerce' ); ?></option>
			<option value="sold_desc"><?php esc_html_e( 'Most Items Sold', '360-analytics-for-woocommerce' ); ?></option>
			<option value="name_asc"><?php esc_html_e( 'Product Name (A-Z)', '360-analytics-for-woocommerce' ); ?></option>
		</select>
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
					$search_data = $product['name'] . ' ' . strip_tags( $product['categories'] );
					?>
					<tr data-search="<?php echo esc_attr( strtolower( $search_data ) ); ?>" data-name="<?php echo esc_attr( strtolower( $product['name'] ) ); ?>" data-sold="<?php echo esc_attr( $product['items_sold'] ); ?>" data-revenue="<?php echo esc_attr( $product['revenue'] ); ?>">
						<td><img src="<?php echo esc_url( $image_url ); ?>" style="width: 40px; height: 40px; border-radius: 8px; object-fit: cover;"></td>
						<td style="font-weight: 600;"><?php echo esc_html( $product['name'] ); ?></td>
						<td style="font-weight: 600; color: var(--anfowo-primary);"><?php echo esc_html( number_format_i18n( $product['items_sold'] ) ); ?></td>
						<td style="font-weight: 700; color: var(--anfowo-text-main);"><?php echo esc_html( ANFOWO_Helper::format_currency( $product['revenue'] ) ); ?></td>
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

<script>
(function($) {
	function filterProducts() {
		var q = $('#anfowo-product-search').val().toLowerCase().trim();
		var sort = $('#anfowo-product-sort').val();
		var $tbody = $('#anfowo-product-table tbody');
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
			if (sort === 'revenue_desc') {
				return parseFloat($(b).data('revenue') || 0) - parseFloat($(a).data('revenue') || 0);
			} else if (sort === 'sold_desc') {
				return parseInt($(b).data('sold') || 0) - parseInt($(a).data('sold') || 0);
			} else if (sort === 'name_asc') {
				return ($(a).data('name') || '').localeCompare($(b).data('name') || '');
			}
			return 0;
		});

		if (sort !== 'default') {
			$.each(rowsArray, function(index, row) {
				$tbody.append(row);
			});
		}
	}

	$(document).off('input', '#anfowo-product-search').on('input', '#anfowo-product-search', filterProducts);
	$(document).off('change', '#anfowo-product-sort').on('change', '#anfowo-product-sort', filterProducts);
})(jQuery);
</script>

