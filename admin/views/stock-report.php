<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound

$summary            = $data['stock']['summary'] ?? array( 'instock' => 0, 'lowstock' => 0, 'outofstock' => 0 );
$table_data         = $data['stock']['table'] ?? array();
$publishers_summary = $data['stock']['publishers'] ?? array();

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
			<span class="anfowo-card-title"><?php esc_html_e( 'Total Products', '360-analytics-for-woocommerce' ); ?></span>
			<div class="anfowo-card-icon" style="background: rgba(79, 70, 229, 0.1); color: #4f46e5;">
				<svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
			</div>
		</div>
		<div class="anfowo-card-value"><?php echo esc_html( number_format_i18n( $total_products ) ); ?></div>
	</div>

	<div class="anfowo-card">
		<div class="anfowo-card-header">
			<span class="anfowo-card-title"><?php esc_html_e( 'In Stock', '360-analytics-for-woocommerce' ); ?></span>
			<div class="anfowo-card-icon" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">
				<svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
			</div>
		</div>
		<div class="anfowo-card-value"><?php echo esc_html( number_format_i18n( $summary['instock'] ) ); ?></div>
	</div>

	<div class="anfowo-card">
		<div class="anfowo-card-header">
			<span class="anfowo-card-title"><?php esc_html_e( 'Low Stock', '360-analytics-for-woocommerce' ); ?></span>
			<div class="anfowo-card-icon" style="background: rgba(245, 158, 11, 0.1); color: #f59e0b;">
				<svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
			</div>
		</div>
		<div class="anfowo-card-value"><?php echo esc_html( number_format_i18n( $summary['lowstock'] ) ); ?></div>
	</div>

	<div class="anfowo-card">
		<div class="anfowo-card-header">
			<span class="anfowo-card-title"><?php esc_html_e( 'Out of Stock', '360-analytics-for-woocommerce' ); ?></span>
			<div class="anfowo-card-icon" style="background: rgba(239, 68, 68, 0.1); color: #ef4444;">
				<svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
			</div>
		</div>
		<div class="anfowo-card-value"><?php echo esc_html( number_format_i18n( $summary['outofstock'] ) ); ?></div>
	</div>
</div>

<!-- Stock Distribution Panel -->
<div class="anfowo-chart-section">
	<div class="anfowo-chart-box">
		<h2><?php esc_html_e( 'Stock Distribution & Health', '360-analytics-for-woocommerce' ); ?></h2>
		<div class="anfowo-taxonomy-chart-wrapper">
			<div class="anfowo-taxonomy-chart-canvas-box">
				<div class="anfowo-chart-container anfowo-half-chart">
					<canvas id="anfowo-stock-chart"></canvas>
				</div>
			</div>
			
			<div class="anfowo-taxonomy-breakdown">
				<div class="breakdown-header">
					<h3 class="breakdown-title"><?php esc_html_e( 'Inventory Status Summary', '360-analytics-for-woocommerce' ); ?></h3>
				</div>
				<ul class="breakdown-list">
					<?php 
					$statuses_meta = array(
						'instock' => array(
							'label' => __( 'In Stock', '360-analytics-for-woocommerce' ),
							'count' => $summary['instock'],
							'color' => '#10b981',
						),
						'lowstock' => array(
							'label' => __( 'Low Stock', '360-analytics-for-woocommerce' ),
							'count' => $summary['lowstock'],
							'color' => '#f59e0b',
						),
						'outofstock' => array(
							'label' => __( 'Out of Stock', '360-analytics-for-woocommerce' ),
							'count' => $summary['outofstock'],
							'color' => '#ef4444',
						),
					);
					foreach ( $statuses_meta as $key => $meta ) {
						$percentage = $total_products > 0 ? round( ( $meta['count'] / $total_products ) * 100, 1 ) : 0;
						?>
						<li class="breakdown-item">
							<div class="breakdown-info">
								<div class="breakdown-left">
									<span class="breakdown-dot" style="background-color: <?php echo esc_attr( $meta['color'] ); ?>;"></span>
									<span class="breakdown-name"><?php echo esc_html( $meta['label'] ); ?> (<?php echo esc_html( number_format_i18n( $meta['count'] ) ); ?>)</span>
								</div>
								<div class="breakdown-right">
									<span class="breakdown-badge" style="color: <?php echo esc_attr( $meta['color'] ); ?>; background-color: <?php echo esc_attr( $meta['color'] ); ?>18;">
										<?php echo esc_html( $percentage ); ?>%
									</span>
								</div>
							</div>
							<div class="breakdown-progress-bg">
								<div class="breakdown-progress-bar" style="width: <?php echo esc_attr( max( $percentage, 1 ) ); ?>%; background-color: <?php echo esc_attr( $meta['color'] ); ?>;"></div>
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

<!-- Stock Filter Bar with Instant Live Search -->
<div class="anfowo-stock-filter-bar" style="margin: 0 32px 0 32px; display: flex; gap: 12px; flex-wrap: wrap; background: #fff; padding: 12px 16px; border-radius: var(--anfowo-radius-lg); border: 1px solid var(--anfowo-border); box-shadow: var(--anfowo-shadow-sm); align-items: center; justify-content: space-between;">
	<div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
		<button class="anfowo-stock-filter-btn active" data-filter="all" style="background: var(--anfowo-primary-light); color: var(--anfowo-primary); border: none; padding: 8px 16px; border-radius: 8px; font-weight: 600; font-size: 13px; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: all 0.2s;">
			<?php esc_html_e( 'All Products', '360-analytics-for-woocommerce' ); ?>
			<span style="background: rgba(79, 70, 229, 0.15); padding: 2px 8px; border-radius: 20px; font-size: 11px; font-weight: 700;"><?php echo esc_html( count( $table_data ) ); ?></span>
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

		<button class="anfowo-stock-filter-btn" data-filter="publisher" style="background: transparent; color: var(--anfowo-text-muted); border: none; padding: 8px 16px; border-radius: 8px; font-weight: 500; font-size: 13px; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: all 0.2s;">
			<svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
			<?php esc_html_e( 'Publisher', '360-analytics-for-woocommerce' ); ?>
			<span style="background: rgba(0, 0, 0, 0.05); padding: 2px 8px; border-radius: 20px; font-size: 11px;"><?php echo esc_html( count( $publishers_summary ) ); ?></span>
		</button>
	</div>

	<div style="display: flex; gap: 12px; align-items: center;">
		<!-- Instant Product Search Box -->
		<div style="position: relative; display: flex; align-items: center;">
			<svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="position: absolute; left: 10px; color: var(--anfowo-text-muted);"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
			<input type="text" id="anfowo-stock-search" placeholder="<?php esc_attr_e( 'Search product or SKU...', '360-analytics-for-woocommerce' ); ?>" style="padding: 7px 12px 7px 32px; border-radius: 8px; border: 1px solid var(--anfowo-border); font-size: 13px; outline: none; width: 220px; transition: border-color 0.2s;" />
		</div>

		<!-- Publisher Selector Dropdown (Shown when Publisher button is selected) -->
		<div id="anfowo-publisher-filter-box" style="display: none; align-items: center; gap: 8px;">
			<select id="anfowo-publisher-select" style="padding: 7px 12px; border-radius: 8px; border: 1px solid var(--anfowo-border); font-size: 13px; background: #fff; color: var(--anfowo-text-main); cursor: pointer; outline: none;">
				<option value="all"><?php esc_html_e( 'All Publishers', '360-analytics-for-woocommerce' ); ?> (<?php echo esc_html( count( $table_data ) ); ?>)</option>
				<?php foreach ( $publishers_summary as $pub_name => $pub_count ) : ?>
					<option value="<?php echo esc_attr( strtolower( $pub_name ) ); ?>"><?php echo esc_html( $pub_name ); ?> (<?php echo esc_html( $pub_count ); ?>)</option>
				<?php endforeach; ?>
			</select>
		</div>
	</div>
</div>

<!-- Stock Table Container -->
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
			<table class="anfowo-data-table" id="anfowo-stock-table-all">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Product Name', '360-analytics-for-woocommerce' ); ?></th>
						<th class="anfowo-col-publisher" style="display: none;"><?php esc_html_e( 'Publisher', '360-analytics-for-woocommerce' ); ?></th>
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
						$badge_style  = 'background: rgba(16, 185, 129, 0.12); color: #059669; border: 1px solid rgba(16, 185, 129, 0.2);';
						$status_label = __( 'In Stock', '360-analytics-for-woocommerce' );
						if ( $row['status'] === 'lowstock' ) {
							$badge_style  = 'background: rgba(245, 158, 11, 0.12); color: #d97706; border: 1px solid rgba(245, 158, 11, 0.2);';
							$status_label = __( 'Low Stock', '360-analytics-for-woocommerce' );
						} elseif ( $row['status'] === 'outofstock' ) {
							$badge_style  = 'background: rgba(239, 68, 68, 0.12); color: #dc2626; border: 1px solid rgba(239, 68, 68, 0.2);';
							$status_label = __( 'Out of Stock', '360-analytics-for-woocommerce' );
						}
					?>
						<tr data-publisher="<?php echo esc_attr( strtolower( $row['publisher'] ) ); ?>" data-search="<?php echo esc_attr( strtolower( $row['name'] . ' ' . $row['sku'] . ' ' . $row['publisher'] ) ); ?>">
							<td>
								<a href="<?php echo esc_url( $row['edit_url'] ); ?>" target="_blank" style="font-weight: 600; color: var(--anfowo-primary); text-decoration: none;">
									<?php echo esc_html( $row['name'] ); ?>
								</a>
								<div style="font-size: 12px; color: var(--anfowo-text-muted); margin-top: 2px;">
									<?php esc_html_e( 'SKU:', '360-analytics-for-woocommerce' ); ?> <span style="font-family: monospace; font-weight: 600;"><?php echo esc_html( $row['sku'] ); ?></span>
								</div>
							</td>
							<td class="anfowo-col-publisher" style="display: none; font-weight: 500; color: var(--anfowo-text-muted);"><?php echo esc_html( $row['publisher'] ); ?></td>
							<td style="font-weight: 600;"><?php echo esc_html( ANFOWO_Helper::format_currency( $row['price'] ) ); ?></td>
							<td style="font-weight: 500; color: var(--anfowo-text-main);">
								<?php echo $row['opening_qty'] !== null ? esc_html( number_format_i18n( $row['opening_qty'] ) ) : esc_html( '—' ); ?>
							</td>
							<td style="font-weight: 600; color: var(--anfowo-primary);">
								<?php echo esc_html( number_format_i18n( $row['sold_qty'] ) ); ?>
							</td>
							<td style="font-weight: 500; color: var(--anfowo-text-muted);">
								<?php echo esc_html( number_format_i18n( $row['returned_qty'] ) ); ?>
							</td>
							<td style="font-weight: 700; color: var(--anfowo-text-main);">
								<?php echo $row['qty'] !== null ? esc_html( number_format_i18n( $row['qty'] ) ) : esc_html( '—' ); ?>
							</td>
							<td>
								<span class="anfowo-badge" style="<?php echo esc_attr( $badge_style ); ?> font-weight: 600; padding: 4px 10px; border-radius: 6px; font-size: 12px; display: inline-block;">
									<?php echo esc_html( $status_label ); ?>
								</span>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>

		<!-- Status-specific Grouped Views -->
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
							$badge_style  = 'background: rgba(16, 185, 129, 0.12); color: #059669; border: 1px solid rgba(16, 185, 129, 0.2);';
							$status_label = __( 'In Stock', '360-analytics-for-woocommerce' );
							if ( $row['status'] === 'lowstock' ) {
								$badge_style  = 'background: rgba(245, 158, 11, 0.12); color: #d97706; border: 1px solid rgba(245, 158, 11, 0.2);';
								$status_label = __( 'Low Stock', '360-analytics-for-woocommerce' );
							} elseif ( $row['status'] === 'outofstock' ) {
								$badge_style  = 'background: rgba(239, 68, 68, 0.12); color: #dc2626; border: 1px solid rgba(239, 68, 68, 0.2);';
								$status_label = __( 'Out of Stock', '360-analytics-for-woocommerce' );
							}
						?>
							<tr data-publisher="<?php echo esc_attr( strtolower( $row['publisher'] ) ); ?>" data-search="<?php echo esc_attr( strtolower( $row['name'] . ' ' . $row['sku'] . ' ' . $row['publisher'] ) ); ?>">
								<td>
									<a href="<?php echo esc_url( $row['edit_url'] ); ?>" target="_blank" style="font-weight: 600; color: var(--anfowo-primary); text-decoration: none;">
										<?php echo esc_html( $row['name'] ); ?>
									</a>
									<div style="font-size: 12px; color: var(--anfowo-text-muted); margin-top: 2px;">
										<?php esc_html_e( 'SKU:', '360-analytics-for-woocommerce' ); ?> <span style="font-family: monospace; font-weight: 600;"><?php echo esc_html( $row['sku'] ); ?></span>
									</div>
								</td>
								<td style="font-weight: 600;"><?php echo esc_html( ANFOWO_Helper::format_currency( $row['price'] ) ); ?></td>
								<td style="font-weight: 500; color: var(--anfowo-text-main);">
									<?php echo $row['opening_qty'] !== null ? esc_html( number_format_i18n( $row['opening_qty'] ) ) : esc_html( '—' ); ?>
								</td>
								<td style="font-weight: 600; color: var(--anfowo-primary);">
									<?php echo esc_html( number_format_i18n( $row['sold_qty'] ) ); ?>
								</td>
								<td style="font-weight: 500; color: var(--anfowo-text-muted);">
									<?php echo esc_html( number_format_i18n( $row['returned_qty'] ) ); ?>
								</td>
								<td style="font-weight: 700; color: var(--anfowo-text-main);">
									<?php echo $row['qty'] !== null ? esc_html( number_format_i18n( $row['qty'] ) ) : esc_html( '—' ); ?>
								</td>
								<td>
									<span class="anfowo-badge" style="<?php echo esc_attr( $badge_style ); ?> font-weight: 600; padding: 4px 10px; border-radius: 6px; font-size: 12px; display: inline-block;">
										<?php echo esc_html( $status_label ); ?>
									</span>
								</td>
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
	// Filter tab switching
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

		var filter = $(this).data('filter');

		if (filter === 'publisher') {
			$('#anfowo-publisher-filter-box').css('display', 'flex');
			$('.anfowo-stock-group').css('display', 'none').removeClass('anfowo-stock-group-active');
			$('.anfowo-stock-group[data-group="all"]').css('display', 'block').addClass('anfowo-stock-group-active');
			$('.anfowo-col-publisher').show();
			$('#anfowo-publisher-select').trigger('change');
		} else {
			$('#anfowo-publisher-filter-box').css('display', 'none');
			$('.anfowo-col-publisher').hide();
			$('.anfowo-stock-group[data-group="all"] tbody tr').show();
			$('.anfowo-stock-group').css('display', 'none').removeClass('anfowo-stock-group-active');
			$('.anfowo-stock-group[data-group="' + filter + '"]').css('display', 'block').addClass('anfowo-stock-group-active');
		}
		
		// Apply current search query on filter switch
		applyStockSearch();
	});

	// Publisher dropdown change
	$(document).off('change', '#anfowo-publisher-select').on('change', '#anfowo-publisher-select', function() {
		var selectedPub = $(this).val();
		var $activeTableRows = $('.anfowo-stock-group[data-group="all"] tbody tr');
		
		if (selectedPub === 'all' || !selectedPub) {
			$activeTableRows.show();
		} else {
			$activeTableRows.each(function() {
				var rowPub = $(this).data('publisher') ? $(this).data('publisher').toString().toLowerCase() : '';
				if (rowPub.indexOf(selectedPub) !== -1) {
					$(this).show();
				} else {
					$(this).hide();
				}
			});
		}
		applyStockSearch();
	});

	// Live Instant Product Search
	function applyStockSearch() {
		var query = $('#anfowo-stock-search').val().toLowerCase().trim();
		var $visibleRows = $('.anfowo-stock-group:visible tbody tr');

		if (!query) {
			if ($('.anfowo-stock-filter-btn.active').data('filter') === 'publisher') {
				$('#anfowo-publisher-select').trigger('change');
			} else {
				$visibleRows.show();
			}
			return;
		}

		$visibleRows.each(function() {
			var searchData = $(this).data('search') ? $(this).data('search').toString().toLowerCase() : '';
			if (searchData.indexOf(query) !== -1) {
				$(this).show();
			} else {
				$(this).hide();
			}
		});
	}

	$(document).off('input', '#anfowo-stock-search').on('input', '#anfowo-stock-search', applyStockSearch);

})(jQuery);
</script>
