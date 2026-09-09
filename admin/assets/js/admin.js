jQuery(document).ready(function ($) {

	var $container = $('#anfowo-dashboard-content');

	/**
	 * Restore active tab, period, and filters from URL or SessionStorage
	 */
	function restoreSavedState() {
		var activeTab = 'overview';
		var url = null;
		try {
			url = new URL(window.location.href);
		} catch (e) {}

		// 1. Check URL query params (?tab=taxes)
		if (url && url.searchParams.has('tab')) {
			activeTab = url.searchParams.get('tab');
		} else if (window.location.hash) {
			// 2. Check URL hash (#tab=taxes or #taxes)
			var hash = window.location.hash.replace('#', '').trim();
			if (hash.indexOf('tab=') !== -1) {
				try {
					var hashParams = new URLSearchParams(hash);
					if (hashParams.has('tab')) {
						activeTab = hashParams.get('tab');
					}
				} catch (e) {}
			} else if ($('.anfowo-nav-item[data-tab="' + hash + '"]').length) {
				activeTab = hash;
			}
		} else {
			// 3. Check sessionStorage
			try {
				var savedTab = sessionStorage.getItem('anfowo_active_tab');
				if (savedTab && $('.anfowo-nav-item[data-tab="' + savedTab + '"]').length) {
					activeTab = savedTab;
				}
			} catch (e) {}
		}

		// Ensure valid tab in DOM
		var $targetTab = $('.anfowo-nav-item[data-tab="' + activeTab + '"]');
		if ($targetTab.length) {
			$('.anfowo-nav-item').removeClass('active');
			$targetTab.addClass('active');
		} else {
			activeTab = 'overview';
		}

		// Restore saved period
		try {
			var savedPeriod = sessionStorage.getItem('anfowo_period');
			if (savedPeriod && $('#anfowo-period-select option[value="' + savedPeriod + '"]').length) {
				$('#anfowo-period-select').val(savedPeriod);
				if (savedPeriod === 'custom') {
					var savedStart = sessionStorage.getItem('anfowo_start_date');
					var savedEnd = sessionStorage.getItem('anfowo_end_date');
					if (savedStart) $('#anfowo-start-date').val(savedStart);
					if (savedEnd) $('#anfowo-end-date').val(savedEnd);
					$('#anfowo-custom-dates').css('display', 'inline-flex').show();
				}
			}
		} catch (e) {}

		// Restore saved taxonomy sub-tab
		if (activeTab === 'taxonomies') {
			var taxParam = url ? url.searchParams.get('taxonomy') : null;
			if (!taxParam) {
				try {
					taxParam = sessionStorage.getItem('anfowo_taxonomy_tab');
				} catch (e) {}
			}
			if (taxParam) {
				window.anfowoInitialTaxonomy = taxParam;
			}
		}
	}

	/**
	 * Switch tab and persist state to URL and sessionStorage
	 */
	function switchTab(tab, updateHistory) {
		if (!tab) return;
		var $target = $('.anfowo-nav-item[data-tab="' + tab + '"]');
		if (!$target.length) return;

		$('.anfowo-nav-item').removeClass('active');
		$target.addClass('active');

		try {
			sessionStorage.setItem('anfowo_active_tab', tab);
		} catch (e) {}

		if (updateHistory !== false) {
			if (window.history && window.history.replaceState) {
				try {
					var url = new URL(window.location.href);
					url.searchParams.set('tab', tab);
					window.history.replaceState({ tab: tab }, '', url.toString());
				} catch (e) {
					window.location.hash = 'tab=' + tab;
				}
			} else {
				window.location.hash = 'tab=' + tab;
			}
		}

		loadDashboardData();
	}

	// Tab Switching Click Listener
	$('.anfowo-nav-item').on('click', function (e) {
		e.preventDefault();
		var $this = $(this);
		if ($this.hasClass('active')) return;

		var tab = $this.data('tab');
		switchTab(tab);
	});

	// Browser Back/Forward navigation listener
	window.addEventListener('popstate', function () {
		try {
			var url = new URL(window.location.href);
			var tab = url.searchParams.get('tab') || 'overview';
			switchTab(tab, false);
		} catch (e) {}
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

		var tax = $this.data('taxonomy') || 'all';
		try {
			sessionStorage.setItem('anfowo_taxonomy_tab', tax);
			if (window.history && window.history.replaceState) {
				var url = new URL(window.location.href);
				url.searchParams.set('taxonomy', tax);
				window.history.replaceState({}, '', url.toString());
			}
		} catch (e) {}

		loadDashboardData();
	});

	// Date and Period Control Listeners
	$('#anfowo-period-select').on('change', function () {
		var periodVal = $(this).val();
		try {
			sessionStorage.setItem('anfowo_period', periodVal);
		} catch (e) {}

		if (periodVal === 'custom') {
			$('#anfowo-custom-dates').css('display', 'inline-flex').hide().fadeIn();
		} else {
			$('#anfowo-custom-dates').fadeOut();
		}
		loadDashboardData();
	});

	$('#anfowo-start-date, #anfowo-end-date').on('change', function () {
		try {
			sessionStorage.setItem('anfowo_start_date', $('#anfowo-start-date').val());
			sessionStorage.setItem('anfowo_end_date', $('#anfowo-end-date').val());
		} catch (e) {}
		loadDashboardData();
	});

	/**
	 * Fetch and render dashboard data via AJAX
	 */
	function loadDashboardData(callback) {
		var activeTab = $('.anfowo-nav-item.active').data('tab') || 'overview';
		var taxonomyTab = 'all';
		if (activeTab === 'taxonomies') {
			if ($('.anfowo-tax-nav-item.active').length) {
				taxonomyTab = $('.anfowo-tax-nav-item.active').data('taxonomy');
			} else if (window.anfowoInitialTaxonomy) {
				taxonomyTab = window.anfowoInitialTaxonomy;
			}
		}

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

				// If on taxonomies tab, restore active sub-tab styling
				if (activeTab === 'taxonomies' && taxonomyTab && taxonomyTab !== 'all') {
					var $taxBtn = $('.anfowo-tax-nav-item[data-taxonomy="' + taxonomyTab + '"]');
					if ($taxBtn.length) {
						$('.anfowo-tax-nav-item').removeClass('active').css({
							'background': 'transparent',
							'color': 'var(--anfowo-text-muted)',
							'font-weight': '500'
						});
						$taxBtn.addClass('active').css({
							'background': 'var(--anfowo-primary-light)',
							'color': 'var(--anfowo-primary)',
							'font-weight': '600'
						});
					}
				}

				initAllTablePaginations($container);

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
			if (typeof callback === 'function') {
				callback(response);
			}
		}).fail(function () {
			$container.removeClass('anfowo-faded');
			if (typeof callback === 'function') {
				callback();
			}
		});
	}

	/**
	 * Enforce identical 18px font size across KPI cards and auto-scroll ANY overflowing text
	 * across all KPI cards (card values, titles, subtitles, and trends).
	 */
	function adjustKpiFontSizes() {
		// Standardize card values font size and container properties
		$('.anfowo-card-value').each(function () {
			$(this).css({
				'font-size': '18px',
				'white-space': 'nowrap',
				'overflow': 'hidden',
				'display': 'block',
				'width': '100%',
				'box-sizing': 'border-box',
				'letter-spacing': '-0.02em',
				'position': 'relative'
			});
		});

		// Check every potential overflowing element across all KPI cards
		$('.anfowo-card').each(function () {
			var $card = $(this);
			$card.find('.anfowo-card-value, .anfowo-card-title, .anfowo-card-subtitle, .anfowo-card-trend').each(function () {
				var $el = $(this);

				// Ensure inner scroll wrapper exists
				var $inner = $el.children('.anfowo-card-value-text, .anfowo-scroll-inner');
				if (!$inner.length) {
					var rawHtml = $el.html().trim();
					$el.html('<span class="anfowo-scroll-inner">' + rawHtml + '</span>');
					$inner = $el.children('.anfowo-scroll-inner');
				}

				// Temporarily stop animation and reset styles to measure natural width accurately
				$inner.removeClass('anfowo-scrolling').css({
					'transform': 'none',
					'animation': 'none',
					'display': 'inline-block',
					'width': 'auto',
					'white-space': 'nowrap'
				});

				$el.css({
					'white-space': 'nowrap',
					'overflow': 'hidden',
					'position': 'relative'
				});

				var containerWidth = $el[0].clientWidth;
				var contentWidth = Math.ceil($inner[0].getBoundingClientRect().width);

				if (contentWidth > containerWidth + 3 && containerWidth > 0) {
					var diff = Math.ceil(contentWidth - containerWidth) + 12;
					var duration = Math.max(5, Math.round(diff / 22) + 3);

					$el.addClass('anfowo-has-scroll').css('text-overflow', 'clip');
					$inner.css({
						'--anfowo-scroll-dist': '-' + diff + 'px',
						'--anfowo-scroll-dur': duration + 's',
						'animation': ''
					}).addClass('anfowo-scrolling');

					// Add native tooltip if title attribute is not set
					if (!$el.attr('title')) {
						var plainText = $inner.text().trim();
						if (plainText) {
							$el.attr('title', plainText);
						}
					}
				} else {
					$el.removeClass('anfowo-has-scroll').css('text-overflow', 'ellipsis');
					$inner.removeClass('anfowo-scrolling').css({
						'--anfowo-scroll-dist': '0px',
						'transform': '',
						'animation': ''
					});
				}
			});
		});
	}

	window.adjustKpiFontSizes = adjustKpiFontSizes;

	$(window).on('resize orientationchange', function() {
		adjustKpiFontSizes();
	});

	/**
	 * Initialize pagination for an individual .anfowo-data-table
	 */
	function initTablePagination($table) {
		if (!$table || !$table.length) return;

		var $parent = $table.closest('.anfowo-content-table');
		if (!$parent.length) {
			$parent = $table.parent();
		}

		// Remove any existing pagination bar for this table to prevent duplication
		$parent.children('.anfowo-table-pagination').remove();

		// Skip tables explicitly marked not to be paginated (e.g. Taxonomy Performance - All)
		if ($table.hasClass('anfowo-no-paginate') || $table.data('no-paginate') === true || $table.attr('data-no-paginate') === 'true') {
			$table.find('tbody tr').removeClass('anfowo-row-hidden-page').show();
			return;
		}

		var $tbody = $table.find('tbody');
		if (!$tbody.length) return;

		var $allRows = $tbody.children('tr');
		// Filter out empty placeholder rows like "No data available" or stock empty row
		var $dataRows = $allRows.filter(function () {
			var $r = $(this);
			return !$r.is('#anfowo-stock-empty-row') && !$r.find('td.anfowo-text-center[colspan]').length;
		});

		var totalRows = $dataRows.length;
		if (totalRows === 0) {
			return; // No data rows to paginate
		}

		var i18n = (window.anfowoAdmin && window.anfowoAdmin.i18n) || {};
		var strShowing = i18n.showing || 'Showing';
		var strTo = i18n.to || 'to';
		var strOf = i18n.of || 'of';
		var strEntries = i18n.entries || 'entries';
		var strFilteredFrom = i18n.filtered_from || '(filtered from %s total)';
		var strRowsPerPage = i18n.rows_per_page || 'Rows per page:';
		var strAll = i18n.all || 'All';
		var strFirst = i18n.first_page || 'First page';
		var strPrev = i18n.previous_page || 'Previous page';
		var strNext = i18n.next_page || 'Next page';
		var strLast = i18n.last_page || 'Last page';

		var currentPage = 1;
		var pageSize = 10; // Default: 10 items per page

		// Build the pagination markup
		var $pagination = $(
			'<div class="anfowo-table-pagination">' +
				'<div class="anfowo-pagination-info"></div>' +
				'<div class="anfowo-pagination-controls">' +
					'<div class="anfowo-pagination-size">' +
						'<label>' + strRowsPerPage + '</label>' +
						'<select class="anfowo-page-size-select">' +
							'<option value="10" selected>10</option>' +
							'<option value="25">25</option>' +
							'<option value="50">50</option>' +
							'<option value="100">100</option>' +
							'<option value="all">' + strAll + '</option>' +
						'</select>' +
					'</div>' +
					'<div class="anfowo-pagination-buttons">' +
						'<button type="button" class="anfowo-page-btn anfowo-page-first" title="' + strFirst + '" aria-label="' + strFirst + '">' +
							'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="11 17 6 12 11 7"></polyline><polyline points="18 17 13 12 18 7"></polyline></svg>' +
						'</button>' +
						'<button type="button" class="anfowo-page-btn anfowo-page-prev" title="' + strPrev + '" aria-label="' + strPrev + '">' +
							'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>' +
						'</button>' +
						'<div class="anfowo-page-numbers"></div>' +
						'<button type="button" class="anfowo-page-btn anfowo-page-next" title="' + strNext + '" aria-label="' + strNext + '">' +
							'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>' +
						'</button>' +
						'<button type="button" class="anfowo-page-btn anfowo-page-last" title="' + strLast + '" aria-label="' + strLast + '">' +
							'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="13 17 18 12 13 7"></polyline><polyline points="6 17 11 12 6 7"></polyline></svg>' +
						'</button>' +
					'</div>' +
				'</div>' +
			'</div>'
		);

		$parent.append($pagination);

		var $info = $pagination.find('.anfowo-pagination-info');
		var $pageNumbers = $pagination.find('.anfowo-page-numbers');
		var $btnFirst = $pagination.find('.anfowo-page-first');
		var $btnPrev = $pagination.find('.anfowo-page-prev');
		var $btnNext = $pagination.find('.anfowo-page-next');
		var $btnLast = $pagination.find('.anfowo-page-last');
		var $sizeSelect = $pagination.find('.anfowo-page-size-select');

		function render() {
			// Find active rows (rows not marked as filtered out by external search/status filters)
			var $activeRows = $dataRows.filter(function () {
				return !$(this).hasClass('anfowo-row-filtered-out');
			});

			var activeCount = $activeRows.length;
			var limit = (pageSize === 'all') ? activeCount : parseInt(pageSize, 10);
			if (isNaN(limit) || limit < 1) limit = activeCount;

			var totalPages = Math.max(1, Math.ceil(activeCount / limit));
			if (currentPage > totalPages) {
				currentPage = totalPages;
			}
			if (currentPage < 1) {
				currentPage = 1;
			}

			var startIndex = (currentPage - 1) * limit;
			var endIndex = Math.min(startIndex + limit, activeCount);

			// Update row visibility classes
			$dataRows.each(function () {
				var $r = $(this);
				if ($r.hasClass('anfowo-row-filtered-out')) {
					$r.addClass('anfowo-row-hidden-page').hide();
				} else {
					var idx = $activeRows.index($r);
					if (idx >= startIndex && idx < endIndex) {
						$r.removeClass('anfowo-row-hidden-page').show();
					} else {
						$r.addClass('anfowo-row-hidden-page').hide();
					}
				}
			});

			// Render info text
			if (activeCount === 0) {
				$info.html(i18n.no_records_found || 'No matching records found');
			} else {
				var infoText = strShowing + ' <strong>' + (startIndex + 1) + '</strong> ' + strTo + ' <strong>' + endIndex + '</strong> ' + strOf + ' <strong>' + activeCount + '</strong> ' + strEntries;
				if (activeCount < totalRows) {
					var filteredStr = strFilteredFrom.replace('%s', '<strong>' + totalRows + '</strong>');
					infoText += ' <span style="color: var(--anfowo-text-muted); font-size: 12px; margin-left: 4px;">' + filteredStr + '</span>';
				}
				$info.html(infoText);
			}

			// Render navigation buttons state
			$btnFirst.prop('disabled', currentPage <= 1 || activeCount === 0);
			$btnPrev.prop('disabled', currentPage <= 1 || activeCount === 0);
			$btnNext.prop('disabled', currentPage >= totalPages || activeCount === 0);
			$btnLast.prop('disabled', currentPage >= totalPages || activeCount === 0);

			// Render page numbers with ellipsis
			$pageNumbers.empty();

			if (activeCount > 0 && totalPages > 1) {
				var pageList = [];
				if (totalPages <= 7) {
					for (var p = 1; p <= totalPages; p++) {
						pageList.push(p);
					}
				} else {
					if (currentPage <= 4) {
						pageList = [1, 2, 3, 4, 5, '...', totalPages];
					} else if (currentPage >= totalPages - 3) {
						pageList = [1, '...', totalPages - 4, totalPages - 3, totalPages - 2, totalPages - 1, totalPages];
					} else {
						pageList = [1, '...', currentPage - 1, currentPage, currentPage + 1, '...', totalPages];
					}
				}

				$.each(pageList, function (i, item) {
					if (item === '...') {
						$pageNumbers.append('<span class="anfowo-page-ellipsis">&hellip;</span>');
					} else {
						var $numBtn = $('<button type="button" class="anfowo-page-btn anfowo-page-num" data-page="' + item + '">' + item + '</button>');
						if (item === currentPage) {
							$numBtn.addClass('active');
						}
						$pageNumbers.append($numBtn);
					}
				});
			} else if (activeCount > 0) {
				var $numBtn = $('<button type="button" class="anfowo-page-btn anfowo-page-num active" data-page="1">1</button>');
				$pageNumbers.append($numBtn);
			}
		}

		// Event: Change page size
		$sizeSelect.on('change', function () {
			pageSize = $(this).val();
			currentPage = 1;
			render();
		});

		// Event: Page button navigation
		function goToPage(p) {
			currentPage = p;
			render();
			// Scroll table into view smoothly if top is off screen
			var tableTop = $table.offset().top;
			var scrollTop = $(window).scrollTop();
			if (scrollTop > tableTop - 60) {
				$('html, body').stop().animate({ scrollTop: Math.max(0, tableTop - 80) }, 200);
			}
		}

		$btnFirst.on('click', function (e) {
			e.preventDefault();
			if (currentPage > 1) goToPage(1);
		});

		$btnPrev.on('click', function (e) {
			e.preventDefault();
			if (currentPage > 1) goToPage(currentPage - 1);
		});

		$btnNext.on('click', function (e) {
			e.preventDefault();
			var activeCount = $dataRows.filter(function () { return !$(this).hasClass('anfowo-row-filtered-out'); }).length;
			var limit = (pageSize === 'all') ? activeCount : parseInt(pageSize, 10);
			var totalPages = Math.max(1, Math.ceil(activeCount / limit));
			if (currentPage < totalPages) goToPage(currentPage + 1);
		});

		$btnLast.on('click', function (e) {
			e.preventDefault();
			var activeCount = $dataRows.filter(function () { return !$(this).hasClass('anfowo-row-filtered-out'); }).length;
			var limit = (pageSize === 'all') ? activeCount : parseInt(pageSize, 10);
			var totalPages = Math.max(1, Math.ceil(activeCount / limit));
			if (currentPage < totalPages) goToPage(totalPages);
		});

		$pageNumbers.on('click', '.anfowo-page-num', function (e) {
			e.preventDefault();
			var targetPage = parseInt($(this).data('page'), 10);
			if (targetPage && targetPage !== currentPage) {
				goToPage(targetPage);
			}
		});

		// Custom filter change listener
		$table.off('anfowo:update-filter').on('anfowo:update-filter', function (e, resetToFirst) {
			if (resetToFirst !== false) {
				currentPage = 1;
			}
			render();
		});

		// Initial render
		render();
	}

	/**
	 * Initialize pagination for all data tables inside a given context
	 */
	function initAllTablePaginations($context) {
		var $scope = $context && $context.length ? $context : $('#anfowo-dashboard-content');
		$scope.find('.anfowo-data-table').each(function () {
			initTablePagination($(this));
		});
	}

	window.initTablePagination = initTablePagination;
	window.initAllTablePaginations = initAllTablePaginations;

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
			if ($('#anfowo-publisher-select').length) {
				var selectedPub = $('#anfowo-publisher-select').val();
				if (selectedPub && selectedPub !== 'all') {
					exportUrl += '&publisher=' + encodeURIComponent(selectedPub);
				}
			}
		}

		window.location.href = exportUrl;
	});

	if ($container.length) {
		restoreSavedState();
		loadDashboardData();
	} else {
		adjustKpiFontSizes();
	}
});
