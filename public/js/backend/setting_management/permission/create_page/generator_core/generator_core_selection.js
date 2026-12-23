(function () {
    "use strict";

    window.PermissionGenerator = window.PermissionGenerator || {};

    const generator = window.PermissionGenerator;

    generator.initializeSelection = function () {
        const list = document.getElementById("generatedPermissionList");
        const modalElement = document.getElementById(
            "permissionGeneratorModal",
        );
        const addButton = document.getElementById("addSelectedPermissions");

        if (!list || !modalElement || !addButton) return;

        const modal = bootstrap.Modal.getOrCreateInstance(modalElement);

        addButton.addEventListener("click", function () {
            const checkedPermissions = list.querySelectorAll(
                ".generated-checkbox:checked",
            );

            checkedPermissions.forEach((checkbox) => {
                const permission = checkbox.value;

                if (!window.selectedPermissions.includes(permission)) {
                    window.selectedPermissions.push(permission);
                }
            });

            generator.renderSelectedPermissions();

            modal.hide();
        });
    };
})();
