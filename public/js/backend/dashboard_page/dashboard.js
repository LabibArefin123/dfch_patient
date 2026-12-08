/**
 * DFCH Dashboard bootstrapper.
 * Keep this file as the single entry point for dashboard modules.
 */
(function () {
    "use strict";

    document.addEventListener("DOMContentLoaded", function () {
        var data = window.dashboardData || {};

        if (window.DFDashboardCharts) {
            window.DFDashboardCharts.init(data);
        }

        if (window.DFDashboardAnimations) {
            window.DFDashboardAnimations.init();
        }

        if (window.DFDashboardInteractions) {
            window.DFDashboardInteractions.init();
        }

        if (window.DFDashboardFilters) {
            window.DFDashboardFilters.init();
        }
    });
})();
