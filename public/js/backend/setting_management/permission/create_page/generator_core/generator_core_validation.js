(function () {
    "use strict";

    window.PermissionGenerator = window.PermissionGenerator || {};

    const resourceActions = [
        "index",
        "create",
        "store",
        "show",
        "edit",
        "update",
        "destroy",
        "delete",
        "status",
        "manage",
    ];

    window.PermissionGenerator.resourceActions = resourceActions;

    window.PermissionGenerator.getPermissionData = function (value) {
        const input = String(value || "")
            .trim()
            .toLowerCase();

        if (!input) {
            return null;
        }

        /*
        |--------------------------------------------------------------------------
        | Exact / Nested Route Permission
        |--------------------------------------------------------------------------
        | settings.dev_timer
        | settings.dev_timer.verify
        | settings.backup.database.restore
        */
        if (input.includes(".")) {
            const validRoute = /^[a-z][a-z0-9_-]*(?:\.[a-z][a-z0-9_-]*)+$/;

            if (!validRoute.test(input)) {
                return null;
            }

            return {
                type: "single",
                permissions: [input],
            };
        }

        /*
        |--------------------------------------------------------------------------
        | Resource Permission
        |--------------------------------------------------------------------------
        | carriers
        | doctors
        | project_sections
        */
        const validResource = /^[a-z][a-z0-9_-]*s$/;

        if (!validResource.test(input)) {
            return null;
        }

        return {
            type: "resource",
            permissions: resourceActions.map((action) => `${input}.${action}`),
        };
    };
})();
