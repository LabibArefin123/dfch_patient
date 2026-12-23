document.addEventListener("DOMContentLoaded", function () {
    "use strict";

    window.selectedPermissions = window.selectedPermissions || [];
    window.generatedPermissions = window.generatedPermissions || [];

    const generator = window.PermissionGenerator;

    if (!generator || !generator.getPermissionData) {
        console.error("Permission generator validation is not loaded.");
        return;
    }

    const resourceInput = document.getElementById("permissionResourceInput");
    const modalElement = document.getElementById("permissionGeneratorModal");

    if (!resourceInput || !modalElement) return;

    const modal = bootstrap.Modal.getOrCreateInstance(modalElement);

    const existingPermissions = (window.existingPermissions || []).map(
        (permission) => String(permission).trim().toLowerCase(),
    );

    let searchTimer = null;
    let lastGeneratedValue = "";
    let modalOpen = false;

    /*
    |--------------------------------------------------------------------------
    | Generate Permissions
    |--------------------------------------------------------------------------
    */

    function generatePermissions(value) {
        const data = generator.getPermissionData(value);

        if (!data) {
            window.generatedPermissions = [];
            lastGeneratedValue = "";
            return false;
        }

        const normalizedValue = value.trim().toLowerCase();

        if (lastGeneratedValue === normalizedValue) {
            return true;
        }

        lastGeneratedValue = normalizedValue;

        window.generatedPermissions = data.permissions.filter(
            (permission) =>
                !existingPermissions.includes(permission.toLowerCase()),
        );

        generator.renderGeneratedPermissions(data);

        if (!modalOpen) {
            modal.show();
        }

        return true;
    }

    /*
    |--------------------------------------------------------------------------
    | Input Listener
    |--------------------------------------------------------------------------
    */

    resourceInput.addEventListener("input", function () {
        clearTimeout(searchTimer);

        const value = this.value.trim().toLowerCase();

        if (!value) {
            lastGeneratedValue = "";
            window.generatedPermissions = [];
            return;
        }

        const data = generator.getPermissionData(value);

        if (!data) {
            lastGeneratedValue = "";
            window.generatedPermissions = [];
            return;
        }

        searchTimer = setTimeout(function () {
            const currentValue = resourceInput.value.trim().toLowerCase();

            if (currentValue !== value) return;

            generatePermissions(currentValue);
        }, 500);
    });

    /*
    |--------------------------------------------------------------------------
    | Optional Manual Generate Button
    |--------------------------------------------------------------------------
    */

    const generateButton = document.getElementById("generatePermissionsBtn");

    if (generateButton) {
        generateButton.addEventListener("click", function () {
            clearTimeout(searchTimer);

            const value = resourceInput.value.trim().toLowerCase();

            if (!value) {
                resourceInput.focus();
                return;
            }

            lastGeneratedValue = "";

            if (!generatePermissions(value)) {
                if (typeof toastr !== "undefined") {
                    toastr.warning(
                        "Enter a valid plural resource or dotted route permission.",
                    );
                } else {
                    alert("Enter a valid resource or route permission.");
                }
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Modal State
    |--------------------------------------------------------------------------
    */

    modalElement.addEventListener("show.bs.modal", function () {
        modalOpen = true;
    });

    modalElement.addEventListener("hidden.bs.modal", function () {
        modalOpen = false;
    });

    /*
    |--------------------------------------------------------------------------
    | Selected Permissions
    |--------------------------------------------------------------------------
    */

    generator.renderSelectedPermissions();

    generator.initializeSelection();
});
