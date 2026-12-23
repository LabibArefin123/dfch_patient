/**
 * Permission Table State
 * Updates selection counts and action button visibility.
 */

(function ($, window) {
    "use strict";

    window.PermissionTable = window.PermissionTable || {};

    const table = $("#dataTables");

    window.PermissionTable.updateState = function () {
        if (!table.length) return;

        const checkboxes = table.find(".row-checkbox");
        const total = checkboxes.length;
        const checked = checkboxes.filter(":checked").length;

        const selectAll = $("#select-all");
        const deleteButton = $("#delete-selected");
        const selectedCount = $("#selectedPermissionRowsCount");

        // Select All state
        selectAll
            .prop("checked", total > 0 && checked === total)
            .prop("indeterminate", checked > 0 && checked < total);

        // Delete Selected visibility
        if (deleteButton.length) {
            deleteButton
                .toggleClass("d-none", checked === 0)
                .prop("disabled", checked === 0);
        }

        // Selected count
        if (selectedCount.length) {
            selectedCount.text(checked);
        }

        // Expose current selection count
        window.PermissionTable.selectedCount = checked;
    };
})(jQuery, window);
