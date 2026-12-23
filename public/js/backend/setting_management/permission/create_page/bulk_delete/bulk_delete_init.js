/**
 * Permission Bulk Delete Initialization
 * Connects the delete button with the deletion workflow.
 */

(function ($, window) {
    "use strict";

    $(document).ready(function () {
        const deleteButton = $("#delete-selected");

        if (!deleteButton.length) return;

        deleteButton.on("click", function (event) {
            event.preventDefault();

            const ids = $("#dataTables .row-checkbox:checked")
                .map(function () {
                    return $(this).val();
                })
                .get();

            if (ids.length === 0) {
                window.PermissionBulkDelete.showNotification(
                    "warning",
                    "Please select at least one permission to delete.",
                );

                if (window.PermissionTable) {
                    window.PermissionTable.updateState();
                }

                return;
            }

            const confirmed = window.confirm(
                "Are you sure you want to delete the selected permissions?",
            );

            if (!confirmed) return;

            window.PermissionBulkDelete.deletePermissions(ids, this);
        });

        console.log("[Permission Management] Bulk delete initialized.");
    });
})(jQuery, window);
