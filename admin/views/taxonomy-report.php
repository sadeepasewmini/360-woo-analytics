<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$current_tax = isset( $data['taxonomies']['current_taxonomy'] ) ? $data['taxonomies']['current_taxonomy'] : 'all';

// Compute Taxonomy Stats dynamically
$total_revenue = 0;
$total_items_sold = 0;
$top_term_name = esc_html__( 'N/A', '360-analytics-for-woocommerce' );
$top_term_revenue = 0;
$term_count = 0;

if ( ! empty( $data['taxonomies']['table'] ) ) {
	$term_count = count( $data['taxonomies']['table'] );
	foreach ( $data['taxonomies']['table'] as $tax ) {
		$total_revenue += (float) $tax['revenue'];
		$total_items_sold += (int) $tax['items_sold'];
		if ( (float) $tax['revenue'] > $top_term_revenue ) {
			$top_term_revenue = (float) $tax['revenue'];
			$top_term_name = $tax['name'];
		}
	}
}
?>

<div class="anfowo-grid anfowo-taxonomy-grid">
	<!-- Total Revenue Card -->
	<div class="anfowo-card">
		<div class="anfowo-card-header">
			<span class="anfowo-card-title"><?php esc_html_e( 'Taxonomy Revenue', '360-analytics-for-woocommerce' ); ?></span>
			<div class="anfowo-card-icon" style="background: rgba(79, 70, 229, 0.1); color: #4f46e5;">
				<svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V6m0 12v-2m0 0c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
			</div>
		</div>
		<div class="anfowo-card-value"><?php echo esc_html( ANFOWO_Helper::format_currency( $total_revenue ) ); ?></div>
	</div>

	<!-- Items Sold Card -->
	<div class="anfowo-card">
		<div class="anfowo-card-header">
			<span class="anfowo-card-title"><?php esc_html_e( 'Items Sold', '360-analytics-for-woocommerce' ); ?></span>
			<div class="anfowo-card-icon" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">
				<svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
			</div>
		</div>
		<div class="anfowo-card-value"><?php echo esc_html( number_format_i18n( $total_items_sold ) ); ?></div>
	</div>

	<!-- Active Terms Card -->
	<div class="anfowo-card">
		<div class="anfowo-card-header">
			<span class="anfowo-card-title"><?php esc_html_e( 'Active Terms', '360-analytics-for-woocommerce' ); ?></span>
			<div class="anfowo-card-icon" style="background: rgba(245, 158, 11, 0.1); color: #f59e0b;">
				<svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 11h.01M7 15h.01M13 7h7m-7 4h7m-7 4h7M3 5h18a2 2 0 012 2v10a2 2 0 01-2 2H3a2 2 0 01-2-2V7a2 2 0 012-2z"></path></svg>
			</div>
		</div>
		<div class="anfowo-card-value"><?php echo esc_html( number_format_i18n( $term_count ) ); ?></div>
	</div>

	<!-- Top Performing Term Card -->
	<div class="anfowo-card">
		<div class="anfowo-card-header">
			<span class="anfowo-card-title"><?php esc_html_e( 'Top Performer', '360-analytics-for-woocommerce' ); ?></span>
			<div class="anfowo-card-icon" style="background: rgba(139, 92, 246, 0.1); color: #8b5cf6;">
				<svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
			</div>
		</div>
		<div class="anfowo-card-value">
			<?php echo esc_html( $top_term_name ); ?>
		</div>
		<div class="anfowo-card-subtitle" style="font-size: 12px; color: var(--anfowo-text-muted); margin-top: 4px;">
			<?php echo esc_html( ANFOWO_Helper::format_currency( $top_term_revenue ) ); ?> <?php esc_html_e( 'Revenue', '360-analytics-for-woocommerce' ); ?>
		</div>
	</div>
</div>

<!-- Taxonomy Filter Navigation Bar (Orders Style) -->
<?php
$taxonomies_list = array(
	'all'        => __( 'All', '360-analytics-for-woocommerce' ),
	'authors'    => __( 'Authors', '360-analytics-for-woocommerce' ),
	'languages'  => __( 'Languages', '360-analytics-for-woocommerce' ),
	'publishers' => __( 'Publishers', '360-analytics-for-woocommerce' ),
	'translator' => __( 'Translator', '360-analytics-for-woocommerce' ),
	'brands'     => __( 'Brands', '360-analytics-for-woocommerce' ),
	'categories' => __( 'Categories', '360-analytics-for-woocommerce' ),
	'tags'       => __( 'Tags', '360-analytics-for-woocommerce' ),
);
?>
<div class="anfowo-tax-filter-bar" style="margin: 32px 32px 0 32px; display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; background: #fff; padding: 12px 16px; border-radius: var(--anfowo-radius-lg); border: 1px solid var(--anfowo-border); box-shadow: var(--anfowo-shadow-sm);">
	<div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
		<?php foreach ( $taxonomies_list as $tax_key => $tax_label ) : 
			$is_active = ( $current_tax === $tax_key );
			$btn_bg = $is_active ? 'var(--anfowo-primary-light)' : 'transparent';
			$btn_color = $is_active ? 'var(--anfowo-primary)' : 'var(--anfowo-text-muted)';
			$font_wt = $is_active ? '600' : '500';
		?>
			<button class="anfowo-tax-nav-item <?php echo $is_active ? 'active' : ''; ?>" data-taxonomy="<?php echo esc_attr( $tax_key ); ?>" style="background: <?php echo $btn_bg; ?>; color: <?php echo $btn_color; ?>; border: none; padding: 8px 16px; border-radius: 8px; font-weight: <?php echo $font_wt; ?>; font-size: 13px; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: all 0.2s;">
				<?php echo esc_html( $tax_label ); ?>
			</button>
		<?php endforeach; ?>
	</div>

	<div class="anfowo-search-box">
		<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
		<input type="text" id="anfowo-taxonomy-search" class="anfowo-search-input" placeholder="<?php esc_attr_e( 'Search taxonomy terms...', '360-analytics-for-woocommerce' ); ?>">
	</div>
</div>

<div class="anfowo-chart-section">
	<div class="anfowo-chart-box">
		<h2><?php esc_html_e( 'Taxonomy Performance', '360-analytics-for-woocommerce' ); ?> - <?php echo esc_html( ucfirst( $current_tax ) ); ?></h2>
		
		<div class="anfowo-taxonomy-chart-wrapper">
			<div class="anfowo-chart-container anfowo-half-chart anfowo-taxonomy-chart-canvas-box" style="<?php echo $current_tax !== 'all' ? 'max-width: none !important; flex: 1 1 60%; height: 290px !important;' : ''; ?>">
				<canvas id="anfowo-taxonomy-chart"></canvas>
			</div>
			
			<div class="anfowo-taxonomy-breakdown">
				<div class="breakdown-header">
					<h3 class="breakdown-title"><?php esc_html_e( 'Percentage Breakdown', '360-analytics-for-woocommerce' ); ?></h3>
				</div>
				<ul class="breakdown-list">
					<?php 
					if ( ! empty( $data['taxonomies']['table'] ) ) {
						$breakdown_items = array_slice( $data['taxonomies']['table'], 0, 5 );
						foreach ( $breakdown_items as $index => $tax ) {
							$percent = $total_revenue > 0 ? round( ( $tax['revenue'] / $total_revenue ) * 100, 1 ) : 0;
							$colors = array( '#4f46e5', '#10b981', '#f59e0b', '#ec4899', '#3b82f6' );
							$bar_color = $colors[ $index % count( $colors ) ];
							?>
							<li class="breakdown-item">
								<div class="breakdown-info">
									<div class="breakdown-left">
										<span class="breakdown-dot" style="background-color: <?php echo esc_attr( $bar_color ); ?>;"></span>
										<span class="breakdown-name" title="<?php echo esc_attr( $tax['name'] ); ?>"><?php echo esc_html( $tax['name'] ); ?></span>
									</div>
									<div class="breakdown-right">
										<span class="breakdown-amount"><?php echo esc_html( ANFOWO_Helper::format_currency( $tax['revenue'] ) ); ?></span>
										<span class="breakdown-badge" style="color: <?php echo esc_attr( $bar_color ); ?>; background-color: <?php echo esc_attr( $bar_color ); ?>18;">
											<?php echo esc_html( $percent ); ?>%
										</span>
									</div>
								</div>
								<div class="breakdown-progress-bg">
									<div class="breakdown-progress-bar" style="width: <?php echo esc_attr( max( $percent, 1 ) ); ?>%; background-color: <?php echo esc_attr( $bar_color ); ?>;"></div>
								</div>
							</li>
							<?php
						}
					} else {
						?>
						<li class="anfowo-text-muted"><?php esc_html_e( 'No breakdown data.', '360-analytics-for-woocommerce' ); ?></li>
						<?php
					}
					?>
				</ul>
			</div>
		</div>
	</div>
</div>

<div class="anfowo-content-table">
	<table class="anfowo-data-table" id="anfowo-taxonomy-table">
		<thead>
			<tr>
				<th><?php esc_html_e( 'Taxonomy Term', '360-analytics-for-woocommerce' ); ?></th>
				<th><?php esc_html_e( 'Items Sold', '360-analytics-for-woocommerce' ); ?></th>
				<th><?php esc_html_e( 'Net Revenue', '360-analytics-for-woocommerce' ); ?></th>
				<?php if ( $current_tax === 'publishers' ) : ?>
					<th><?php esc_html_e( 'Current Stock', '360-analytics-for-woocommerce' ); ?></th>
				<?php endif; ?>
			</tr>
		</thead>
		<tbody>
			<?php 
			if ( ! empty( $data['taxonomies']['table'] ) ) {
				foreach ( $data['taxonomies']['table'] as $tax ) {
					?>
					<tr data-term="<?php echo esc_attr( strtolower( $tax['name'] ) ); ?>">
						<td style="font-weight: 600;">
							<?php echo esc_html( $tax['name'] ); ?>
						</td>
						<td style="font-weight: 500;"><?php echo esc_html( number_format_i18n( $tax['items_sold'] ) ); ?></td>
						<td style="font-weight: 600; color: var(--anfowo-text-main);"><?php echo esc_html( ANFOWO_Helper::format_currency( $tax['revenue'] ) ); ?></td>
						<?php if ( $current_tax === 'publishers' ) : ?>
							<td style="font-weight: 500;"><?php echo isset( $tax['stock'] ) ? esc_html( number_format_i18n( $tax['stock'] ) ) : 0; ?></td>
						<?php endif; ?>
					</tr>
					<?php
				}
			} else {
				?>
				<tr>
					<td colspan="<?php echo $current_tax === 'publishers' ? '4' : '3'; ?>" class="anfowo-text-center"><?php esc_html_e( 'No data available.', '360-analytics-for-woocommerce' ); ?></td>
				</tr>
				<?php
			}
			?>
		</tbody>
	</table>
</div>

<script>
(function($) {
	$(document).off('input', '#anfowo-taxonomy-search').on('input', '#anfowo-taxonomy-search', function() {
		var q = $(this).val().toLowerCase().trim();
		$('#anfowo-taxonomy-table tbody tr[data-term]').each(function() {
			var term = $(this).data('term') || '';
			if (!q || term.indexOf(q) !== -1) {
				$(this).show();
			} else {
				$(this).hide();
			}
		});
	});
})(jQuery);
</script>

