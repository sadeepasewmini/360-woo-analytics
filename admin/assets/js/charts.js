var anfowoCharts = (function ($) {
	var activeCharts = {};

	var percentageDataLabelsPlugin = {
		id: 'percentageDataLabelsPlugin',
		afterDatasetsDraw: function (chart) {
			// Only show percentage data labels on the taxonomy pie chart
			if (!chart.canvas || chart.canvas.id !== 'anfowo-taxonomy-chart') return;

			var type = chart.config.type;
			if (type !== 'pie') return;

			var ctx = chart.ctx;
			var dataset = chart.data.datasets[0];
			if (!dataset || !dataset.data || !dataset.data.length) return;

			var total = dataset.data.reduce(function (acc, val) {
				return acc + (parseFloat(val) || 0);
			}, 0);

			if (total <= 0) return;

			var meta = chart.getDatasetMeta(0);
			ctx.save();
			ctx.font = '600 11px Inter, sans-serif';
			ctx.textAlign = 'center';

			meta.data.forEach(function (element, index) {
				var val = parseFloat(dataset.data[index]) || 0;
				if (val === 0) return;
				var pct = ((val / total) * 100).toFixed(1) + '%';

				if (typeof element.tooltipPosition === 'function') {
					var pos = element.tooltipPosition();
					ctx.fillStyle = '#ffffff';
					ctx.textBaseline = 'middle';
					ctx.fillText(pct, pos.x, pos.y);
				}
			});
			ctx.restore();
		}
	};

	function initChart(canvasId, chartData, type) {
		type = type || 'line';
		var canvas = document.getElementById(canvasId);
		if (!canvas) return;

		if (typeof Chart === 'undefined') {
			console.error('Chart.js is not loaded');
			return;
		}

		var ctx = canvas.getContext('2d');

		// Destroy existing chart for this canvas to prevent memory leaks and hover bugs
		if (activeCharts[canvasId]) {
			activeCharts[canvasId].destroy();
		}

		// Professional Gradient for Line Charts
		var gradient = ctx.createLinearGradient(0, 0, 0, 300);
		gradient.addColorStop(0, 'rgba(79, 70, 229, 0.25)');
		gradient.addColorStop(1, 'rgba(79, 70, 229, 0)');

		var isNoDollarChart = ['anfowo-product-chart', 'anfowo-category-chart', 'anfowo-customer-chart', 'anfowo-orders-chart', 'anfowo-stock-chart'].indexOf(canvasId) !== -1;

		var options = {
			responsive: true,
			maintainAspectRatio: false,
			animation: {
				duration: 800,
				easing: 'easeInOutQuart'
			},
			plugins: {
				legend: { 
					display: type === 'pie',
					position: 'bottom',
					labels: {
						font: { family: 'Inter', size: 12 },
						color: '#64748b'
					}
				},
				tooltip: {
					backgroundColor: '#1e293b',
					titleFont: { family: 'Inter', size: 13, weight: 'bold' },
					bodyFont: { family: 'Inter', size: 13 },
					padding: 12,
					cornerRadius: 8,
					displayColors: type === 'pie', // show color boxes in tooltip for pie chart
					callbacks: {
						title: function(context) {
							// Ensure we show the full unbroken string on tooltip hover
							return chartData.labels[context[0].dataIndex] || context[0].label || '';
						},
						label: function (context) {
							var label = context.label || '';
							if (type !== 'pie' && context.dataset.label) {
								label = context.dataset.label; // For line/bar charts, show dataset label
							}
							
							if (label) label += ': ';
							var value = context.raw;
							if (value !== undefined && value !== null) {
								if (chartData.is_quantity || isNoDollarChart) {
									label += new Intl.NumberFormat('en-US').format(value);
								} else {
									label += new Intl.NumberFormat('en-US', { style: 'currency', currency: 'LKR' }).format(value);
								}

								// Add percentage calculation ONLY for taxonomy chart
								if (canvasId === 'anfowo-taxonomy-chart') {
									var dataset = context.dataset;
									if (dataset && dataset.data && dataset.data.length > 0) {
										var total = dataset.data.reduce(function (acc, val) {
											return acc + (parseFloat(val) || 0);
										}, 0);
										if (total > 0) {
											var pct = ((value / total) * 100).toFixed(1);
											label += ' (' + pct + '%)';
										}
									}
								}
							}
							return label;
						}
					}
				}
			}
		};

		if (type !== 'pie') {
			var isDetailedReportChart = ['anfowo-taxonomy-chart', 'anfowo-category-chart', 'anfowo-product-chart'].indexOf(canvasId) !== -1;

			options.scales = {
				x: {
					grid: { display: false },
					ticks: { 
						font: { family: 'Inter', size: 11, weight: '500' }, 
						color: '#334155',
						padding: 6,
						autoSkip: isDetailedReportChart ? false : true,
						maxRotation: 45,
						minRotation: isDetailedReportChart ? 35 : 0,
						callback: function(value) {
							var label = this.getLabelForValue(value) || '';
							if (isDetailedReportChart && label.length > 18) {
								return label.substring(0, 16) + '...';
							}
							return label;
						}
					}
				},
				y: {
					grace: (canvasId === 'anfowo-taxonomy-chart') ? '8%' : undefined,
					beginAtZero: true,
					grid: { borderDash: [5, 5], color: '#e2e8f0', drawBorder: false },
					ticks: {
						font: { family: 'Inter', size: 11 },
						color: '#64748b',
						precision: (chartData.is_quantity || isNoDollarChart) ? 0 : undefined,
						callback: function (value) {
							var formatNumber = function(val) {
								if (val >= 1000000000) return (val / 1000000000).toFixed(1).replace(/\.0$/, '') + 'B';
								if (val >= 1000000) return (val / 1000000).toFixed(1).replace(/\.0$/, '') + 'M';
								if (val >= 1000) return (val / 1000).toFixed(1).replace(/\.0$/, '') + 'K';
								return val;
							};
							
							if (chartData.is_quantity || isNoDollarChart) {
								if (value % 1 !== 0) return null;
								return formatNumber(value);
							} else {
								return 'LKR ' + formatNumber(value);
							}
						}
					}
				}
			};
		}

		var backgroundColors = '#6366f1';
		if (type === 'pie') {
			if (canvasId === 'anfowo-stock-chart') {
				backgroundColors = [
					'#10b981', // In Stock (Success)
					'#f59e0b', // Low Stock (Warning)
					'#ef4444'  // Out of Stock (Danger)
				];
			} else {
				backgroundColors = [
					'#4f46e5', // Indigo
					'#10b981', // Emerald
					'#f59e0b', // Amber
					'#ec4899', // Pink
					'#3b82f6', // Blue
					'#8b5cf6'  // Purple
				];
			}
		}

		var config = {
			type: type,
			data: {
				labels: chartData.labels || [],
				datasets: [{
					label: chartData.label || 'Revenue',
					data: chartData.data || [],
					borderColor: type === 'pie' ? '#fff' : '#4f46e5',
					backgroundColor: type === 'line' ? gradient : (type === 'pie' ? backgroundColors : '#6366f1'),
					borderWidth: type === 'line' ? 3 : (type === 'pie' ? 2 : 0),
					borderRadius: type === 'bar' ? 6 : 0,
					fill: true,
					tension: 0.4,
					pointRadius: type === 'line' ? 4 : 0,
					pointHoverRadius: 6,
					pointBackgroundColor: '#4f46e5',
					pointBorderColor: '#fff',
					pointBorderWidth: 2
				}]
			},
			plugins: [percentageDataLabelsPlugin],
			options: options
		};

		activeCharts[canvasId] = new Chart(ctx, config);
	}

	return {
		init: initChart
	};
})(jQuery);
