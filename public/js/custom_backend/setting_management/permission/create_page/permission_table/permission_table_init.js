/**
 * Permission Table Initialization
 * Initializes permission table selection behavior.
 */

(function ($, window) {
    "use strict";

    $(document).ready(function () {
        const table = $("#dataTables");

        if (!table.length) return;

        if (
            !window.PermissionTable ||
            typeof window.PermissionTable.updateState !== "function"
        ) {
            console.error(
                "[Permission Management] Table state module is missing.",
            );

            return;
        }

        window.PermissionTable.updateState();

        console.log("[Permission Management] Table selection initialized.");
    });
})(jQuery, window);
