<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="anfowo-chart-section">
	<div class="anfowo-chart-box">
		<h2><?php esc_html_e( 'Category Performance', '360-analytics-for-woocommerce' ); ?></h2>
		<div class="anfowo-chart-container anfowo-full-chart">
			<canvas id="anfowo-category-chart"></canvas>
		</div>
	</div>
</div>

<!-- Category Filter Toolbar -->
<div class="anfowo-filter-toolbar">
	<div class="anfowo-filter-group">
		<div class="anfowo-search-box">
			<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
			<input type="text" id="anfowo-category-search" class="anfowo-search-input" placeholder="<?php esc_attr_e( 'Search categories...', '360-analytics-for-woocommerce' ); ?>">
		</div>
		<select id="anfowo-category-sort" class="anfowo-filter-select">
			<option value="default"><?php esc_html_e( 'Default Order', '360-analytics-for-woocommerce' ); ?></option>
			<option value="revenue_desc"><?php esc_html_e( 'Highest Revenue', '360-analytics-for-woocommerce' ); ?></option>
			<option value="sold_desc"><?php esc_html_e( 'Most Items Sold', '360-analytics-for-woocommerce' ); ?></option>
			<option value="name_asc"><?php esc_html_e( 'Category Name (A-Z)', '360-analytics-for-woocommerce' ); ?></option>
		</select>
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
					?>
					<tr data-name="<?php echo esc_attr( strtolower( $cat['name'] ) ); ?>" data-sold="<?php echo esc_attr( $cat['items_sold'] ); ?>" data-revenue="<?php echo esc_attr( $cat['revenue'] ); ?>">
						<td style="font-weight: 600;"><?php echo esc_html( $cat['name'] ); ?></td>
						<td style="font-weight: 600; color: var(--anfowo-primary);"><?php echo esc_html( number_format_i18n( $cat['items_sold'] ) ); ?></td>
						<td style="font-weight: 700; color: var(--anfowo-text-main);"><?php echo esc_html( ANFOWO_Helper::format_currency( $cat['revenue'] ) ); ?></td>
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

<script>
(function($) {
	function filterCategories() {
		var q = $('#anfowo-category-search').val().toLowerCase().trim();
		var sort = $('#anfowo-category-sort').val();
		var $tbody = $('#anfowo-category-table tbody');
		var $rows = $tbody.find('tr[data-name]');

		$rows.each(function() {
			var name = $(this).data('name') || '';
			if (!q || name.indexOf(q) !== -1) {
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

	$(document).off('input', '#anfowo-category-search').on('input', '#anfowo-category-search', filterCategories);
	$(document).off('change', '#anfowo-category-sort').on('change', '#anfowo-category-sort', filterCategories);
})(jQuery);
</script>

