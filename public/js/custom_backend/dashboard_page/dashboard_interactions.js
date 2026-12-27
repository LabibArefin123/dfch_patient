/**
 * Dashboard micro-interactions and accessible metric modal helpers.
 */
(function () {
    "use strict";

    function init() {
        var cards = document.querySelectorAll("#dfDashboard .df-stat-card");
        cards.forEach(function (card) {
            card.addEventListener("pointermove", function (event) {
                var rect = card.getBoundingClientRect();
                var x = ((event.clientX - rect.left) / rect.width) * 100;
                var y = ((event.clientY - rect.top) / rect.height) * 100;
                card.style.background = "radial-gradient(circle at " + x + "% " + y + "%, rgba(57,120,246,.035), #fff 58%)";
            });
            card.addEventListener("pointerleave", function () {
                card.style.background = "#fff";
            });
        });

        var modal = document.getElementById("dashboardMetricsModal");
        if (modal) {
            modal.addEventListener("shown.bs.modal", function () {
                modal.querySelectorAll(".df-metric-group").forEach(function (group, index) {
                    group.style.animation = "dfMetricIn .35s ease both";
                    group.style.animationDelay = (index * 65) + "ms";
                });
            });
            modal.addEventListener("hidden.bs.modal", function () {
                modal.querySelectorAll(".df-metric-group").forEach(function (group) {
                    group.style.animation = "";
                    group.style.animationDelay = "";
                });
            });
        }
    }

    window.DFDashboardInteractions = { init: init };
})();
