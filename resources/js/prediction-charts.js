/**
 * Prediction Result Charts
 * Data is passed via window.PredictionChartConfig
 * Risk colors: Low=#22C55E, Moderate=#FACC15, High=#EF4444, Severe=#991B1B
 */
(function () {
    if (typeof window.PredictionChartConfig === 'undefined') return;
    var cfg = window.PredictionChartConfig;

    // Gauge
    new Chart(document.getElementById('gaugeChart'), {
        type: 'doughnut',
        data: {
            datasets: [{
                data: [cfg.burnoutProb, 100 - cfg.burnoutProb],
                backgroundColor: [cfg.riskHex, cfg.chartBgGray],
                borderWidth: 0,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '75%',
            rotation: -90,
            circumference: 180,
            plugins: { legend: { display: false }, tooltip: { enabled: false } },
        }
    });

    // Probabilities bar
    if (cfg.probData && cfg.probData.length > 0) {
        new Chart(document.getElementById('probChart'), {
            type: 'bar',
            data: {
                labels: cfg.probData.map(function (d) { return d.label; }),
                datasets: [{
                    label: 'Probability %',
                    data: cfg.probData.map(function (d) { return d.value; }),
                    backgroundColor: cfg.probData.map(function (d) { return cfg.riskColors[d.label] || '#6B7280'; }),
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        min: 0,
                        max: 100,
                        ticks: { callback: function (v) { return v + '%'; }, font: { size: 11 } },
                        grid: { color: cfg.chartBgGray }
                    },
                    x: { grid: { display: false }, ticks: { font: { size: 10 } } }
                }
            }
        });
    }

    // Feature importance bar
    if (cfg.importData && cfg.importData.length > 0) {
        new Chart(document.getElementById('importanceChart'), {
            type: 'bar',
            data: {
                labels: cfg.importData.map(function (d) { return d.feature; }),
                datasets: [{
                    data: cfg.importData.map(function (d) { return d.value; }),
                    backgroundColor: cfg.colorPrimary,
                    borderRadius: 4,
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: {
                        ticks: { callback: function (v) { return v + '%'; }, font: { size: 10 } },
                        grid: { color: cfg.chartBgGray }
                    },
                    y: { ticks: { font: { size: 10 } }, grid: { display: false } }
                }
            }
        });
    }
})();
