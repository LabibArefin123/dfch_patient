/**
 * Permission Bulk Delete UI
 * Handles notifications and delete button states.
 */

(function ($, window) {
    "use strict";

    window.PermissionBulkDelete = window.PermissionBulkDelete || {};

    const bulkDelete = window.PermissionBulkDelete;

    bulkDelete.showNotification = function (type, message) {
        if (
            typeof toastr !== "undefined" &&
            typeof toastr[type] === "function"
        ) {
            toastr[type](message);
        } else {
            alert(message);
        }
    };

    bulkDelete.setLoading = function (button) {
        const $button = $(button);

        $button.data("original-html", $button.html());

        $button
            .prop("disabled", true)
            .html('<i class="fas fa-spinner fa-spin me-2"></i> Deleting...');
    };

    bulkDelete.restoreButton = function (button) {
        const $button = $(button);
        const originalHtml = $button.data("original-html");

        if (originalHtml) {
            $button.html(originalHtml);
        }

        $button.prop("disabled", false);

        if (
            window.PermissionTable &&
            typeof window.PermissionTable.updateState === "function"
        ) {
            window.PermissionTable.updateState();
        }
    };
})(jQuery, window);
