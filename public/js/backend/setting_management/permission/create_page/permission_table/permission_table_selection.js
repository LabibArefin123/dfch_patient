/**
 * Permission Table Selection
 * Handles individual and select-all checkbox changes.
 */

(function ($, window) {
    "use strict";

    window.PermissionTable = window.PermissionTable || {};

    $(document).ready(function () {
        const table = $("#dataTables");

        if (!table.length) return;

        const checkboxSelector = ".row-checkbox";

        // Individual checkbox selection
        table.on("change", checkboxSelector, function () {
            window.PermissionTable.updateState();
        });

        // Select / Deselect all visible rows
        $("#select-all").on("change", function () {
            table.find(checkboxSelector).prop("checked", this.checked);

            $(this).prop("indeterminate", false);

            window.PermissionTable.updateState();
        });
    });
})(jQuery, window);
