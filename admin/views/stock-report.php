<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$summary = $data['stock']['summary'] ?? array( 'instock' => 0, 'lowstock' => 0, 'outofstock' => 0 );
$table_data = $data['stock']['table'] ?? array();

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

<!-- Stock Filter Tabs -->
<div class="anfowo-stock-filter-bar" style="margin: 0 32px 0 32px; display: flex; gap: 8px; flex-wrap: wrap; background: #fff; padding: 10px; border-radius: var(--anfowo-radius-lg); border: 1px solid var(--anfowo-border); box-shadow: var(--anfowo-shadow-sm);">
	<button class="anfowo-stock-filter-btn active" data-filter="all" style="background: var(--anfowo-primary-light); color: var(--anfowo-primary); border: none; padding: 8px 16px; border-radius: 8px; font-weight: 600; font-size: 13px; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: all 0.2s;">
		<?php esc_html_e( 'All Products', '360-analytics-for-woocommerce' ); ?>
		<span style="background: rgba(79, 70, 229, 0.15); padding: 2px 8px; border-radius: 20px; font-size: 11px;"><?php echo esc_html( count( $table_data ) ); ?></span>
	</button>

	<button class="anfowo-stock-filter-btn" data-filter="instock" style="background: transparent; color: var(--anfowo-text-muted); border: none; padding: 8px 16px; border-radius: 8px; font-weight: 500; font-size: 13px; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: all 0.2s;">
		<?php esc_html_e( 'In Stock', '360-analytics-for-woocommerce' ); ?>
		<span style="background: rgba(0, 0, 0, 0.05); padding: 2px 8px; border-radius: 20px; font-size: 11px;"><?php echo esc_html( count( $grouped['instock'] ) ); ?></span>
	</button>

	<button class="anfowo-stock-filter-btn" data-filter="lowstock" style="background: transparent; color: var(--anfowo-text-muted); border: none; padding: 8px 16px; border-radius: 8px; font-weight: 500; font-size: 13px; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: all 0.2s;">
		<?php esc_html_e( 'Low Stock', '360-analytics-for-woocommerce' ); ?>
		<span style="background: rgba(0, 0, 0, 0.05); padding: 2px 8px; border-radius: 20px; font-size: 11px;"><?php echo esc_html( count( $grouped['lowstock'] ) ); ?></span>
	</button>

	<button class="anfowo-stock-filter-btn" data-filter="outofstock" style="background: transparent; color: var(--anfowo-text-muted); border: none; padding: 8px 16px; border-radius: 8px; font-weight: 500; font-size: 13px; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: all 0.2s;">
		<?php esc_html_e( 'Out of Stock', '360-analytics-for-woocommerce' ); ?>
		<span style="background: rgba(0, 0, 0, 0.05); padding: 2px 8px; border-radius: 20px; font-size: 11px;"><?php echo esc_html( count( $grouped['outofstock'] ) ); ?></span>
	</button>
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

		<!-- All Products View -->
		<div class="anfowo-content-table anfowo-stock-group anfowo-stock-group-active" data-group="all">
			<table class="anfowo-data-table">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Product Name', '360-analytics-for-woocommerce' ); ?></th>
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
						$badge_class = 'badge-completed';
						$status_label = __( 'In Stock', '360-analytics-for-woocommerce' );
						if ( $row['status'] === 'lowstock' ) {
							$badge_class = 'badge-on-hold';
							$status_label = __( 'Low Stock', '360-analytics-for-woocommerce' );
						} elseif ( $row['status'] === 'outofstock' ) {
							$badge_class = 'badge-cancelled';
							$status_label = __( 'Out of Stock', '360-analytics-for-woocommerce' );
						}
					?>
						<tr>
							<td>
								<a href="<?php echo esc_url( $row['edit_url'] ); ?>" target="_blank" style="font-weight: 600; color: var(--anfowo-primary); text-decoration: none;">
									<?php echo esc_html( $row['name'] ); ?>
								</a>
								<div style="font-size: 12px; color: var(--anfowo-text-muted); margin-top: 2px;">
									<?php esc_html_e( 'SKU:', '360-analytics-for-woocommerce' ); ?> <?php echo esc_html( $row['sku'] ); ?>
								</div>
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
				</tbody>
			</table>
		</div>

		<!-- Status-specific Views -->
		<?php foreach ( $grouped as $status_key => $status_products ) : ?>
			<div class="anfowo-content-table anfowo-stock-group" data-group="<?php echo esc_attr( $status_key ); ?>" style="display: none;">
				<table class="anfowo-data-table">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Product Name', '360-analytics-for-woocommerce' ); ?></th>
						<th><?php esc_html_e( 'Price', '360-analytics-for-woocommerce' ); ?></th>
						<th><?php esc_html_e( 'Opening Stock', '360-analytics-for-woocommerce' ); ?></th>
						<th><?php esc_html_e( 'Sold', '360-analytics-for-woocommerce' ); ?></th>
						<th><?php esc_html_e( 'Returned', '360-analytics-for-woocommerce' ); ?></th>
						<th><?php esc_html_e( 'Ending Stock', '360-analytics-for-woocommerce' ); ?></th>
						<th><?php esc_html_e( 'Stock Status', '360-analytics-for-woocommerce' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php if ( empty( $status_products ) ) : ?>
						<tr>
							<td colspan="7" class="anfowo-text-center" style="padding: 32px; color: var(--anfowo-text-muted);">
								<?php esc_html_e( 'No products found with this status.', '360-analytics-for-woocommerce' ); ?>
							</td>
						</tr>
					<?php else : ?>
						<?php foreach ( $status_products as $row ) :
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
							<tr>
								<td>
									<a href="<?php echo esc_url( $row['edit_url'] ); ?>" target="_blank" style="font-weight: 600; color: var(--anfowo-primary); text-decoration: none;">
										<?php echo esc_html( $row['name'] ); ?>
									</a>
									<div style="font-size: 12px; color: var(--anfowo-text-muted); margin-top: 2px;">
										<?php esc_html_e( 'SKU:', '360-analytics-for-woocommerce' ); ?> <?php echo esc_html( $row['sku'] ); ?>
									</div>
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
					<?php endif; ?>
				</tbody>
			</table>
			</div>
		<?php endforeach; ?>

	<?php endif; ?>
</div>

<script>
(function($) {
	$(document).off('click', '.anfowo-stock-filter-btn').on('click', '.anfowo-stock-filter-btn', function() {
		// Update active class
		$('.anfowo-stock-filter-btn').removeClass('active');
		$(this).addClass('active');

		// Update buttons styling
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

		var filter = $(this).data('filter');

		// Switch visible tables
		$('.anfowo-stock-group').css('display', 'none').removeClass('anfowo-stock-group-active');
		$('.anfowo-stock-group[data-group="' + filter + '"]').css('display', 'block').addClass('anfowo-stock-group-active');
	});
})(jQuery);
</script>
