/**
 * Chart.js dashboard visualizations.
 * Uses the existing controller aggregates; no fabricated time-series data.
 */
(function () {
    "use strict";

    var instances = {};

    function chartOptions() {
        return {
            responsive: true,
            maintainAspectRatio: false,
            animation: { duration: 1100, easing: "easeOutQuart" },
            interaction: { intersect: false, mode: "index" },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: "#172b4d",
                    padding: 11,
                    cornerRadius: 8,
                    titleFont: { size: 11, weight: "bold" },
                    bodyFont: { size: 11 },
                    displayColors: true
                }
            },
            scales: {
                x: { grid: { display: false }, border: { display: false }, ticks: { color: "#94a0b2", font: { size: 10 } } },
                y: { beginAtZero: true, border: { display: false, dash: [3, 4] }, grid: { color: "rgba(145,160,181,.13)" }, ticks: { precision: 0, color: "#94a0b2", font: { size: 10 } } }
            }
        };
    }

    function mount(id, config) {
        var canvas = document.getElementById(id);
        if (!canvas || typeof window.Chart === "undefined") return;
        if (instances[id]) instances[id].destroy();
        instances[id] = new Chart(canvas.getContext("2d"), config);
    }

    function createRegistrationChart(data) {
        mount("patientsPieChart", {
            type: "doughnut",
            data: {
                labels: ["Today", "This week", "This month"],
                datasets: [{
                    data: [data.todayPatients || 0, data.weeklyPatients || 0, data.monthlyPatients || 0],
                    backgroundColor: ["#3978f6", "#7865dc", "#b8c4d5"],
                    borderWidth: 0,
                    hoverOffset: 8,
                    spacing: 4,
                    borderRadius: 5
                }]
            },
            options: Object.assign(chartOptions(), {
                cutout: "72%",
                plugins: Object.assign({}, chartOptions().plugins, {
                    legend: { display: true, position: "bottom", labels: { usePointStyle: true, pointStyle: "circle", boxWidth: 7, padding: 18, color: "#8491a5", font: { size: 10 } } }
                })
            })
        });
    }

    function createBarChart(id, labels, values, color, label) {
        mount(id, {
            type: "bar",
            data: {
                labels: labels,
                datasets: [{
                    label: label,
                    data: values,
                    backgroundColor: color,
                    borderRadius: 7,
                    borderSkipped: false,
                    maxBarThickness: 38
                }]
            },
            options: Object.assign(chartOptions(), {
                plugins: Object.assign({}, chartOptions().plugins, { legend: { display: false } }),
                scales: {
                    x: chartOptions().scales.x,
                    y: Object.assign({}, chartOptions().scales.y, { suggestedMax: Math.max.apply(null, values.concat([1])) * 1.2 })
                }
            })
        });
    }

    function init(data) {
        if (typeof window.Chart === "undefined") return;

        Chart.defaults.font.family = "'Nunito', 'Source Sans Pro', sans-serif";
        Chart.defaults.color = "#8996a9";

        createRegistrationChart(data);
        createBarChart(
            "recommendedBarChart",
            ["Today", "This week", "This month"],
            [data.todayRecommendedPatients || 0, data.weeklyRecommendedPatients || 0, data.monthlyRecommendedPatients || 0],
            ["#9a83ed", "#8268df", "#6c55cb"],
            "Recommended patients"
        );
        createBarChart(
            "emergencyHistoryChart",
            ["Today", "This week", "This month"],
            [data.todayEmergencyPatientHistory || 0, data.weeklyEmergencyPatientHistory || 0, data.monthlyEmergencyPatientHistory || 0],
            ["#f5c078", "#ed9b50", "#e47d43"],
            "Emergency history"
        );
        createBarChart(
            "cancerHistoryChart",
            ["Today", "This week", "This month"],
            [data.todayCancerPatientHistory || 0, data.weeklyCancerPatientHistory || 0, data.monthlyCancerPatientHistory || 0],
            ["#ee9aaa", "#e47c91", "#d9637e"],
            "Cancer history"
        );
    }

    window.DFDashboardCharts = { init: init };
})();
