/**
 * Lightweight chart emphasis controls.
 * "Recent" emphasizes today's and this week's activity without changing source values.
 */
(function () {
    "use strict";

    function init() {
        var buttons = document.querySelectorAll("[data-chart-period]");
        var panels = document.querySelectorAll(".df-chart-panel");

        buttons.forEach(function (button) {
            button.addEventListener("click", function () {
                buttons.forEach(function (item) { item.classList.toggle("active", item === button); });
                var recent = button.getAttribute("data-chart-period") === "recent";

                panels.forEach(function (panel) {
                    panel.classList.toggle("df-chart-recent", recent);
                    panel.classList.toggle("df-chart-all", !recent);
                });

                document.dispatchEvent(new CustomEvent("df-dashboard-period-change", {
                    detail: { period: recent ? "recent" : "all" }
                }));
            });
        });
    }

    window.DFDashboardFilters = { init: init };
})();
