/**
 * Permission Bulk Delete Request
 * Sends selected permission IDs to the server.
 */

(function ($, window) {
    "use strict";

    window.PermissionBulkDelete = window.PermissionBulkDelete || {};

    const bulkDelete = window.PermissionBulkDelete;

    bulkDelete.deletePermissions = function (ids, button) {
        if (!Array.isArray(ids) || ids.length === 0) {
            bulkDelete.showNotification(
                "warning",
                "Please select at least one permission to delete.",
            );

            return;
        }

        if (!window.permissionBulkDeleteUrl) {
            bulkDelete.showNotification(
                "error",
                "Permission deletion URL is not configured.",
            );

            return;
        }

        bulkDelete.setLoading(button);

        $.ajax({
            url: window.permissionBulkDeleteUrl,
            method: "POST",

            data: {
                _token: window.permissionCsrfToken,
                ids: ids,
            },

            success: function (response) {
                bulkDelete.showNotification(
                    "success",
                    response.message ||
                        "Selected permissions deleted successfully.",
                );

                setTimeout(function () {
                    window.location.reload();
                }, 700);
            },

            error: function (xhr) {
                const message =
                    xhr.responseJSON?.message ||
                    "Something went wrong while deleting permissions.";

                bulkDelete.showNotification("error", message);

                bulkDelete.restoreButton(button);
            },
        });
    };
})(jQuery, window);
