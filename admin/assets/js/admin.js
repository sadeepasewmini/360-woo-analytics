jQuery(document).ready(function ($) {

	var $container = $('#anfowo-dashboard-content');

	// Tab Switching Logic
	$('.anfowo-nav-item').on('click', function (e) {
		e.preventDefault();
		var $this = $(this);
		if ($this.hasClass('active')) return;

		$('.anfowo-nav-item').removeClass('active');
		$this.addClass('active');

		loadDashboardData();
	});

	// Taxonomy Sub-Tab Switching Logic
	$(document).on('click', '.anfowo-tax-nav-item', function (e) {
		e.preventDefault();
		var $this = $(this);
		if ($this.hasClass('active')) return;

		$('.anfowo-tax-nav-item').removeClass('active').css({
			'background': 'transparent',
			'color': 'var(--anfowo-text-muted)',
			'font-weight': '500'
		});

		$this.addClass('active').css({
			'background': 'var(--anfowo-primary-light)',
			'color': 'var(--anfowo-primary)',
			'font-weight': '600'
		});

		loadDashboardData();
	});


	// Date and Period Control Listeners
	$('#anfowo-period-select').on('change', function () {
		if ($(this).val() === 'custom') {
			$('#anfowo-custom-dates').fadeIn();
		} else {
			$('#anfowo-custom-dates').fadeOut();
		}
		loadDashboardData();
	});

	$('#anfowo-start-date, #anfowo-end-date').on('change', function () {
		loadDashboardData();
	});

	/**
	 * Fetch and render dashboard data via AJAX
	 */
	function loadDashboardData() {
		var activeTab = $('.anfowo-nav-item.active').data('tab') || 'overview';
		var taxonomyTab = $('.anfowo-tax-nav-item.active').length ? $('.anfowo-tax-nav-item.active').data('taxonomy') : 'all';

		$container.addClass('anfowo-faded');

		var requestData = {
			action: 'anfowo_get_dashboard_data',
			nonce: anfowoAdmin.nonce,
			tab: activeTab,
			taxonomy: taxonomyTab,
			period: $('#anfowo-period-select').val(),
			start_date: $('#anfowo-start-date').val(),
			end_date: $('#anfowo-end-date').val()
		};

		$.post(anfowoAdmin.ajax_url, requestData, function (response) {
			if (response.success) {
				$container.html(response.data.html);
				adjustKpiFontSizes();
				setTimeout(adjustKpiFontSizes, 30);
				setTimeout(adjustKpiFontSizes, 150);

				if (response.data.chart && typeof anfowoCharts !== 'undefined') {
					var chartId = 'anfowo-main-chart';
					var chartType = 'line';

					switch (activeTab) {
						case 'overview':
							if (requestData.period === 'today' || requestData.period === 'yesterday' || (requestData.period === 'custom' && requestData.start_date === requestData.end_date)) {
								chartType = 'bar';
							}
							break;
						case 'products':
							chartId = 'anfowo-product-chart';
							chartType = 'bar';
							break;
						case 'categories':
							chartId = 'anfowo-category-chart';
							chartType = 'bar';
							break;
						case 'taxonomies':
							chartId = 'anfowo-taxonomy-chart';
							chartType = (taxonomyTab === 'all') ? 'pie' : 'bar';
							break;
						case 'customers':
							chartId = 'anfowo-customer-chart';
							chartType = 'bar';
							break;
						case 'sales':
							chartId = 'anfowo-sales-chart';
							chartType = 'line';
							break;
						case 'orders':
							chartId = 'anfowo-orders-chart';
							chartType = 'line';
							break;
						case 'stock':
							chartId = 'anfowo-stock-chart';
							chartType = 'pie';
							break;
					}

					if ($('#' + chartId).length) {
						anfowoCharts.init(chartId, response.data.chart, chartType);
					}
				}
			}
			$container.removeClass('anfowo-faded');
		});
	}

	/**
	 * Auto-adjust KPI Card Value Font Sizes dynamically based on number length and container width.
	 * As numbers get larger (more digits), font size automatically decreases step-by-step to fit full numbers cleanly.
	 */
	function adjustKpiFontSizes() {
		$('.anfowo-card-value').each(function () {
			var $this = $(this);
			var text = $.trim($this.text());
			if (!text) return;

			$this.css({
				'font-size': '',
				'white-space': 'nowrap',
				'display': 'block',
				'width': '100%',
				'box-sizing': 'border-box',
				'letter-spacing': '-0.03em'
			});

			var len = text.length;

			// Base font size scaling strictly by number/text length for compact presentation
			var fontSize = 19; // Small numbers (1-5 chars) -> 19px
			if (len >= 24) {
				fontSize = 9.5;
			} else if (len >= 21) {
				fontSize = 10.5;
			} else if (len >= 18) {
				fontSize = 11.5;
			} else if (len >= 15) {
				fontSize = 12.5;
			} else if (len >= 12) {
				fontSize = 14;
			} else if (len >= 9) {
				fontSize = 15.5;
			} else if (len >= 6) {
				fontSize = 17;
			}

			$this.css('font-size', fontSize + 'px');
			$this.find('*').css({
				'font-size': 'inherit',
				'letter-spacing': 'inherit',
				'white-space': 'nowrap'
			});

			var parentCard = $this.closest('.anfowo-card');
			var cardW = parentCard.length ? parentCard.width() : 0;
			// Use content width minus a small safety buffer (8px) for breathing space
			var availableWidth = (cardW > 30) ? (cardW - 8) : ($this.width() || 150);

			if (availableWidth > 30) {
				var el = $this[0];
				while ((el.scrollWidth > availableWidth) && fontSize > 6) {
					fontSize -= 0.5;
					$this.css('font-size', fontSize + 'px');
					$this.find('*').css('font-size', 'inherit');
				}
			}
		});
	}

	window.adjustKpiFontSizes = adjustKpiFontSizes;

	$(window).on('resize orientationchange', function() {
		adjustKpiFontSizes();
	});

	/**
	 * CSV Export Logic
	 */
	$('#anfowo-export-csv').on('click', function (e) {
		e.preventDefault();
		var activeTab = $('.anfowo-nav-item.active').data('tab') || 'overview';
		var taxonomyTab = $('.anfowo-tax-nav-item.active').length ? $('.anfowo-tax-nav-item.active').data('taxonomy') : 'all';
		var period = $('#anfowo-period-select').val();
		var start = $('#anfowo-start-date').val();
		var end = $('#anfowo-end-date').val();

		var exportUrl = anfowoAdmin.ajax_url +
			'?action=anfowo_export_csv' +
			'&report=' + activeTab +
			'&taxonomy=' + taxonomyTab +
			'&period=' + period +
			'&start_date=' + start +
			'&end_date=' + end +
			'&nonce=' + anfowoAdmin.nonce;

		if (activeTab === 'orders') {
			var $activeFilter = $('.anfowo-order-filter-btn.active');
			if ($activeFilter.length) {
				var status = $activeFilter.data('filter') || 'all';
				exportUrl += '&status=' + encodeURIComponent(status);
			}
		} else if (activeTab === 'stock') {
			var $activeStockFilter = $('.anfowo-stock-filter-btn.active');
			if ($activeStockFilter.length) {
				var stockStatus = $activeStockFilter.data('filter') || 'all';
				exportUrl += '&stock_status=' + encodeURIComponent(stockStatus);
			}
		}

		window.location.href = exportUrl;
	});

	if ($container.length) {
		loadDashboardData();
	} else {
		adjustKpiFontSizes();
	}
});
