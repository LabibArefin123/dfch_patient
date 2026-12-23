(function () {
    "use strict";

    window.PermissionGenerator = window.PermissionGenerator || {};

    const generator = window.PermissionGenerator;

    generator.renderGeneratedPermissions = function (data) {
        const list = document.getElementById("generatedPermissionList");
        const modalElement = document.getElementById(
            "permissionGeneratorModal",
        );

        if (!list || !modalElement) return;

        list.replaceChildren();

        const permissions = window.generatedPermissions || [];

        if (permissions.length === 0) {
            const message = document.createElement("div");

            message.className = "alert alert-warning mb-0";
            message.textContent = "All permissions already exist.";

            list.appendChild(message);
        } else {
            permissions.forEach((permission) => {
                const label = document.createElement("label");
                label.className = "generated-permission-item";

                const checkbox = document.createElement("input");
                checkbox.type = "checkbox";
                checkbox.className = "generated-checkbox";
                checkbox.value = permission;
                checkbox.checked = true;

                const content = document.createElement("div");
                content.className = "generated-permission-content";

                const circle = document.createElement("div");
                circle.className = "generated-circle";

                const group = document.createElement("div");
                group.className = "permission-text-group";

                const title = document.createElement("strong");
                title.textContent = permission;

                group.appendChild(title);
                content.append(circle, group);
                label.append(checkbox, content);

                list.appendChild(label);
            });
        }

        const heading = modalElement.querySelector(".modal-title");

        if (heading) {
            heading.textContent =
                data.type === "single"
                    ? "Exact Route Permission"
                    : "Generated Resource Permissions";
        }
    };

    generator.renderSelectedPermissions = function () {
        const wrapper = document.getElementById("selectedPermissionWrapper");
        const count = document.getElementById("permissionSelectedCount");
        const saveButton = document.getElementById("saveAllPermissions");

        if (!wrapper || !count || !saveButton) return;

        wrapper.replaceChildren();

        const selected = window.selectedPermissions || [];

        count.textContent = selected.length;

        saveButton.classList.toggle("d-none", selected.length === 0);

        selected.forEach((permission) => {
            const badge = document.createElement("div");
            badge.className = "selected-permission-badge";
            badge.dataset.name = permission;

            const text = document.createElement("span");
            text.textContent = permission;

            const remove = document.createElement("button");
            remove.type = "button";
            remove.className = "remove-permission";
            remove.setAttribute("aria-label", `Remove ${permission}`);
            remove.innerHTML = '<i class="fas fa-times"></i>';

            remove.addEventListener("click", function () {
                window.selectedPermissions = window.selectedPermissions.filter(
                    (item) => item !== permission,
                );

                generator.renderSelectedPermissions();
            });

            badge.append(text, remove);
            wrapper.appendChild(badge);
        });
    };
})();
