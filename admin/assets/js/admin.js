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
	 * Auto-adjust KPI Card Value Font Sizes: Automatically increases font size up to 32px when space allows
	 */
	function adjustKpiFontSizes() {
		$('.anfowo-card-value').each(function () {
			var $this = $(this);
			var text = $.trim($this.text());
			if (!text) return;

			$this.css({
				'white-space': 'nowrap',
				'display': 'block',
				'width': '100%',
				'box-sizing': 'border-box',
				'letter-spacing': '-0.03em'
			});

			$this.find('*').css({
				'font-size': 'inherit',
				'letter-spacing': 'inherit',
				'white-space': 'nowrap'
			});

			var len = text.length;

			// Start from prominent 32px font size for shorter/normal numbers
			var fontSize = 32;
			if (len >= 24) {
				fontSize = 13;
			} else if (len >= 20) {
				fontSize = 15;
			} else if (len >= 16) {
				fontSize = 18;
			} else if (len >= 12) {
				fontSize = 22;
			} else if (len >= 9) {
				fontSize = 26;
			} else if (len >= 6) {
				fontSize = 29;
			}

			$this.css('font-size', fontSize + 'px');
			$this.find('*').css('font-size', 'inherit');

			var parentCard = $this.closest('.anfowo-card');
			var cardW = parentCard.length ? parentCard.width() : 0;
			var availableWidth = (cardW > 60) ? (cardW - 54) : ($this.width() || 150);

			if (availableWidth > 30) {
				var el = $this[0];
				// Scale down if text exceeds card inner width
				while ((el.scrollWidth > availableWidth) && fontSize > 9) {
					fontSize -= 0.5;
					$this.css('font-size', fontSize + 'px');
					$this.find('*').css('font-size', 'inherit');
				}
				// Auto-increase font size up to 32px if plenty of space is available
				while ((el.scrollWidth < (availableWidth - 30)) && fontSize < 32 && len < 12) {
					fontSize += 0.5;
					$this.css('font-size', fontSize + 'px');
					$this.find('*').css('font-size', 'inherit');
				}
			}
		});
	}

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
