<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$summary    = $data['stock']['summary'] ?? array( 'instock' => 0, 'lowstock' => 0, 'outofstock' => 0 );
$table_data = $data['stock']['table'] ?? array();
$publishers = $data['stock']['publishers'] ?? array();

// Group products by stock status
$grouped = array(
	'instock'    => array(),
	'lowstock'   => array(),
	'outofstock' => array(),
);

foreach ( $table_data as $row ) {
	$status = $row['status'];
	if ( isset( $grouped[ $status ] ) ) {
		$grouped[ $status ][] = $row;
	} else {
		$grouped[ $status ] = array( $row );
	}
}

$total_products = $summary['instock'] + $summary['lowstock'] + $summary['outofstock'];
?>

<!-- Stock KPI Grid -->
<div class="anfowo-grid" style="padding-bottom: 0;">
	<div class="anfowo-card">
		<div class="anfowo-card-header">
			<span class="anfowo-card-title"><?php esc_html_e( 'In Stock', '360-analytics-for-woocommerce' ); ?></span>
			<div class="anfowo-card-icon" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">
				<svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
			</div>
		</div>
		<div class="anfowo-card-value"><?php echo esc_html( number_format( $summary['instock'] ) ); ?></div>
	</div>

	<div class="anfowo-card">
		<div class="anfowo-card-header">
			<span class="anfowo-card-title"><?php esc_html_e( 'Low Stock', '360-analytics-for-woocommerce' ); ?></span>
			<div class="anfowo-card-icon" style="background: rgba(245, 158, 11, 0.1); color: #f59e0b;">
				<svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
			</div>
		</div>
		<div class="anfowo-card-value"><?php echo esc_html( number_format( $summary['lowstock'] ) ); ?></div>
	</div>

	<div class="anfowo-card">
		<div class="anfowo-card-header">
			<span class="anfowo-card-title"><?php esc_html_e( 'Out of Stock', '360-analytics-for-woocommerce' ); ?></span>
			<div class="anfowo-card-icon" style="background: rgba(239, 68, 68, 0.1); color: #ef4444;">
				<svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
			</div>
		</div>
		<div class="anfowo-card-value"><?php echo esc_html( number_format( $summary['outofstock'] ) ); ?></div>
	</div>
</div>

<!-- Stock Breakdown and Distribution Panel -->
<div class="anfowo-chart-section">
	<div class="anfowo-chart-box">
		<h2><?php esc_html_e( 'Stock Distribution', '360-analytics-for-woocommerce' ); ?></h2>
		<div class="anfowo-taxonomy-chart-wrapper">
			<div class="anfowo-taxonomy-chart-canvas-box">
				<div class="anfowo-chart-container anfowo-half-chart">
					<canvas id="anfowo-stock-chart"></canvas>
				</div>
			</div>
			
			<div class="anfowo-taxonomy-breakdown">
				<h3 class="breakdown-title"><?php esc_html_e( 'Inventory Overview', '360-analytics-for-woocommerce' ); ?></h3>
				<ul class="breakdown-list">
					<?php 
					$statuses_meta = array(
						'instock' => array(
							'label' => __( 'In Stock', '360-analytics-for-woocommerce' ),
							'count' => $summary['instock'],
							'color' => 'var(--anfowo-success)',
						),
						'lowstock' => array(
							'label' => __( 'Low Stock', '360-analytics-for-woocommerce' ),
							'count' => $summary['lowstock'],
							'color' => 'var(--anfowo-warning)',
						),
						'outofstock' => array(
							'label' => __( 'Out of Stock', '360-analytics-for-woocommerce' ),
							'count' => $summary['outofstock'],
							'color' => 'var(--anfowo-danger)',
						),
					);
					foreach ( $statuses_meta as $key => $meta ) {
						$percentage = $total_products > 0 ? round( ($meta['count'] / $total_products) * 100, 1 ) : 0;
						?>
						<li>
							<div class="breakdown-info">
								<span class="breakdown-name"><?php echo esc_html( $meta['label'] ); ?> (<?php echo esc_html( $meta['count'] ); ?>)</span>
								<span class="breakdown-percent"><?php echo esc_html( $percentage ); ?>%</span>
							</div>
							<div class="breakdown-progress-bg">
								<div class="breakdown-progress-bar" style="width: <?php echo esc_attr( $percentage ); ?>%; background: <?php echo esc_attr( $meta['color'] ); ?>;"></div>
							</div>
						</li>
						<?php
					}
					?>
				</ul>
			</div>
		</div>
	</div>
</div>

<!-- Stock Filter Bar (Status + Publisher) -->
<div class="anfowo-stock-filter-bar" style="margin: 0 32px 0 32px; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; background: #fff; padding: 12px 16px; border-radius: var(--anfowo-radius-lg); border: 1px solid var(--anfowo-border); box-shadow: var(--anfowo-shadow-sm);">
	<div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
		<button class="anfowo-stock-filter-btn active" data-filter="all" style="background: var(--anfowo-primary-light); color: var(--anfowo-primary); border: none; padding: 8px 16px; border-radius: 8px; font-weight: 600; font-size: 13px; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: all 0.2s;">
			<?php esc_html_e( 'All Products', '360-analytics-for-woocommerce' ); ?>
			<span id="anfowo-count-all" style="background: rgba(79, 70, 229, 0.15); padding: 2px 8px; border-radius: 20px; font-size: 11px;"><?php echo esc_html( count( $table_data ) ); ?></span>
		</button>

		<button class="anfowo-stock-filter-btn" data-filter="instock" style="background: transparent; color: var(--anfowo-text-muted); border: none; padding: 8px 16px; border-radius: 8px; font-weight: 500; font-size: 13px; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: all 0.2s;">
			<?php esc_html_e( 'In Stock', '360-analytics-for-woocommerce' ); ?>
			<span id="anfowo-count-instock" style="background: rgba(0, 0, 0, 0.05); padding: 2px 8px; border-radius: 20px; font-size: 11px;"><?php echo esc_html( count( $grouped['instock'] ) ); ?></span>
		</button>

		<button class="anfowo-stock-filter-btn" data-filter="lowstock" style="background: transparent; color: var(--anfowo-text-muted); border: none; padding: 8px 16px; border-radius: 8px; font-weight: 500; font-size: 13px; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: all 0.2s;">
			<?php esc_html_e( 'Low Stock', '360-analytics-for-woocommerce' ); ?>
			<span id="anfowo-count-lowstock" style="background: rgba(0, 0, 0, 0.05); padding: 2px 8px; border-radius: 20px; font-size: 11px;"><?php echo esc_html( count( $grouped['lowstock'] ) ); ?></span>
		</button>

		<button class="anfowo-stock-filter-btn" data-filter="outofstock" style="background: transparent; color: var(--anfowo-text-muted); border: none; padding: 8px 16px; border-radius: 8px; font-weight: 500; font-size: 13px; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: all 0.2s;">
			<?php esc_html_e( 'Out of Stock', '360-analytics-for-woocommerce' ); ?>
			<span id="anfowo-count-outofstock" style="background: rgba(0, 0, 0, 0.05); padding: 2px 8px; border-radius: 20px; font-size: 11px;"><?php echo esc_html( count( $grouped['outofstock'] ) ); ?></span>
		</button>
	</div>

	<!-- Publisher Dropdown Filter -->
	<div style="display: flex; align-items: center; gap: 8px;">
		<label for="anfowo-stock-publisher-select" style="font-size: 13px; font-weight: 600; color: var(--anfowo-text-main); white-space: nowrap;">
			<?php esc_html_e( 'Publisher:', '360-analytics-for-woocommerce' ); ?>
		</label>
		<select id="anfowo-stock-publisher-select" style="padding: 7px 12px; border-radius: 8px; border: 1px solid var(--anfowo-border); font-size: 13px; color: var(--anfowo-text-main); background: #f9fafb; font-weight: 500; outline: none; cursor: pointer; min-width: 180px; transition: all 0.2s;">
			<option value="all"><?php esc_html_e( 'All Publishers', '360-analytics-for-woocommerce' ); ?></option>
			<?php foreach ( $publishers as $pub_name ) : ?>
				<option value="<?php echo esc_attr( $pub_name ); ?>"><?php echo esc_html( $pub_name ); ?></option>
			<?php endforeach; ?>
		</select>
	</div>
</div>

<!-- Stock Table -->
<div style="margin-top: 24px;">
	<?php if ( empty( $table_data ) ) : ?>
		<div class="anfowo-content-table">
			<div style="text-align: center; padding: 48px; color: var(--anfowo-text-muted); font-size: 14px;">
				<?php esc_html_e( 'No products found.', '360-analytics-for-woocommerce' ); ?>
			</div>
		</div>
	<?php else : ?>

		<div class="anfowo-content-table">
			<table class="anfowo-data-table">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Product Name', '360-analytics-for-woocommerce' ); ?></th>
						<th><?php esc_html_e( 'Publisher', '360-analytics-for-woocommerce' ); ?></th>
						<th><?php esc_html_e( 'Price', '360-analytics-for-woocommerce' ); ?></th>
						<th><?php esc_html_e( 'Opening Stock', '360-analytics-for-woocommerce' ); ?></th>
						<th><?php esc_html_e( 'Sold', '360-analytics-for-woocommerce' ); ?></th>
						<th><?php esc_html_e( 'Returned', '360-analytics-for-woocommerce' ); ?></th>
						<th><?php esc_html_e( 'Ending Stock', '360-analytics-for-woocommerce' ); ?></th>
						<th><?php esc_html_e( 'Stock Status', '360-analytics-for-woocommerce' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $table_data as $row ) :
						$badge_class  = 'badge-completed';
						$status_label = __( 'In Stock', '360-analytics-for-woocommerce' );
						if ( $row['status'] === 'lowstock' ) {
							$badge_class  = 'badge-on-hold';
							$status_label = __( 'Low Stock', '360-analytics-for-woocommerce' );
						} elseif ( $row['status'] === 'outofstock' ) {
							$badge_class  = 'badge-cancelled';
							$status_label = __( 'Out of Stock', '360-analytics-for-woocommerce' );
						}
					?>
						<tr class="anfowo-stock-row" data-status="<?php echo esc_attr( $row['status'] ); ?>" data-publisher="<?php echo esc_attr( $row['publisher'] ); ?>">
							<td>
								<a href="<?php echo esc_url( $row['edit_url'] ); ?>" target="_blank" style="font-weight: 600; color: var(--anfowo-primary); text-decoration: none;">
									<?php echo esc_html( $row['name'] ); ?>
								</a>
								<div style="font-size: 12px; color: var(--anfowo-text-muted); margin-top: 2px;">
									<?php esc_html_e( 'SKU:', '360-analytics-for-woocommerce' ); ?> <?php echo esc_html( $row['sku'] ); ?>
								</div>
							</td>
							<td style="font-weight: 500; color: var(--anfowo-text-main);">
								<?php echo esc_html( $row['publisher'] ); ?>
							</td>
							<td><?php echo esc_html( ANFOWO_Helper::format_currency( $row['price'] ) ); ?></td>
							<td style="font-weight: 500; color: var(--anfowo-text-main);">
								<?php echo $row['opening_qty'] !== null ? esc_html( number_format( $row['opening_qty'] ) ) : esc_html( '—' ); ?>
							</td>
							<td style="font-weight: 500; color: var(--anfowo-text-main);">
								<?php echo esc_html( number_format( $row['sold_qty'] ) ); ?>
							</td>
							<td style="font-weight: 500; color: var(--anfowo-text-main);">
								<?php echo esc_html( number_format( $row['returned_qty'] ) ); ?>
							</td>
							<td style="font-weight: 700; color: var(--anfowo-text-main);">
								<?php echo $row['qty'] !== null ? esc_html( number_format( $row['qty'] ) ) : esc_html( '—' ); ?>
							</td>
							<td><span class="anfowo-badge <?php echo esc_attr( $badge_class ); ?>"><?php echo esc_html( $status_label ); ?></span></td>
						</tr>
					<?php endforeach; ?>
					<tr id="anfowo-stock-empty-row" style="display: none;">
						<td colspan="8" style="text-align: center; padding: 48px; color: var(--anfowo-text-muted); font-size: 14px;">
							<?php esc_html_e( 'No products found matching the selected filters.', '360-analytics-for-woocommerce' ); ?>
						</td>
					</tr>
				</tbody>
			</table>
		</div>

	<?php endif; ?>
</div>

<script>
(function($) {
	function filterStockTable() {
		var activeStatus    = $('.anfowo-stock-filter-btn.active').data('filter') || 'all';
		var activePublisher = $('#anfowo-stock-publisher-select').val() || 'all';

		var totalVisible    = 0;
		var instockCount    = 0;
		var lowstockCount   = 0;
		var outofstockCount = 0;

		$('.anfowo-stock-row').each(function() {
			var rowStatus    = $(this).data('status');
			var rowPublisher = $(this).data('publisher');

			var matchStatus    = (activeStatus === 'all' || rowStatus === activeStatus);
			var matchPublisher = (activePublisher === 'all' || rowPublisher === activePublisher);

			if (matchStatus && matchPublisher) {
				$(this).css('display', '');
			} else {
				$(this).css('display', 'none');
			}

			if (activePublisher === 'all' || rowPublisher === activePublisher) {
				totalVisible++;
				if (rowStatus === 'instock') instockCount++;
				if (rowStatus === 'lowstock') lowstockCount++;
				if (rowStatus === 'outofstock') outofstockCount++;
			}
		});

		$('#anfowo-count-all').text(totalVisible);
		$('#anfowo-count-instock').text(instockCount);
		$('#anfowo-count-lowstock').text(lowstockCount);
		$('#anfowo-count-outofstock').text(outofstockCount);

		var visibleRows = $('.anfowo-stock-row:visible').length;
		if (visibleRows === 0) {
			$('#anfowo-stock-empty-row').css('display', '');
		} else {
			$('#anfowo-stock-empty-row').css('display', 'none');
		}
	}

	$(document).off('click', '.anfowo-stock-filter-btn').on('click', '.anfowo-stock-filter-btn', function() {
		$('.anfowo-stock-filter-btn').removeClass('active');
		$(this).addClass('active');

		$('.anfowo-stock-filter-btn').css({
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

		filterStockTable();
	});

	$(document).off('change', '#anfowo-stock-publisher-select').on('change', '#anfowo-stock-publisher-select', function() {
		filterStockTable();
	});
})(jQuery);
</script>

