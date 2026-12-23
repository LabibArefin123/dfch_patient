/**
 * Permission Table Shift Selection
 * Handles range selection using Shift + Click.
 */

(function ($, window) {
    "use strict";

    window.PermissionTable = window.PermissionTable || {};

    $(document).ready(function () {
        const table = $("#dataTables");

        if (!table.length) return;

        const checkboxSelector = ".row-checkbox";

        let lastChecked = null;

        table.on("click", checkboxSelector, function (event) {
            const checkboxes = table.find(checkboxSelector);

            if (lastChecked && event.shiftKey) {
                const start = checkboxes.index(this);
                const end = checkboxes.index(lastChecked);

                if (start !== -1 && end !== -1) {
                    const first = Math.min(start, end);
                    const last = Math.max(start, end);

                    checkboxes
                        .slice(first, last + 1)
                        .prop("checked", this.checked);
                }
            }

            lastChecked = this;

            // Programmatic checkbox changes do not trigger change events.
            window.PermissionTable.updateState();
        });

        // Reset range anchor after table redraw.
        table.on("draw.dt", function () {
            lastChecked = null;

            window.PermissionTable.updateState();
        });
    });
})(jQuery, window);
