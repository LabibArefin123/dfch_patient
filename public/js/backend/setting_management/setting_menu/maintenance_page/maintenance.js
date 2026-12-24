document.addEventListener("DOMContentLoaded", function () {
    const maintenanceSwitch = document.getElementById("maintenanceSwitch");
    const maintenanceMessage = document.getElementById("maintenanceMessage");
    const maintenanceForm = document.getElementById("maintenanceSettingsForm");

    if (!maintenanceForm) return;

    /* =========================================
       ELEMENTS
    ========================================= */

    const elements = {
        hero: document.querySelector(".maintenance-hero"),
        heroTitle: document.querySelector(".maintenance-hero-content h2"),
        heroDescription: document.querySelector(
            ".maintenance-hero-content > p",
        ),
        heroStatus: document.querySelector(".maintenance-hero-status"),

        toggleDescription: document.getElementById(
            "maintenanceToggleDescription",
        ),
        stateText: document.getElementById("maintenanceStateText"),
        stateDot: document.querySelector(".maintenance-state-dot"),
        stateCaption: document.querySelector(".maintenance-state-caption"),

        sidebarDisplay: document.querySelector(".maintenance-status-display"),
        sidebarIcon: document.querySelector(".maintenance-status-symbol i"),
        sidebarStatus: document.getElementById("maintenanceSidebarStatus"),
        sidebarDescription: document.getElementById(
            "maintenanceSidebarDescription",
        ),
        sidebarMode: document.getElementById("maintenanceDetailMode"),

        charCount: document.getElementById("maintenanceCharCount"),
    };

    /* =========================================
       UPDATE MAINTENANCE STATUS
    ========================================= */

    function updateMaintenanceStatus() {
        if (!maintenanceSwitch) return;

        const enabled = maintenanceSwitch.checked;

        if (elements.hero) {
            elements.hero.classList.toggle("maintenance-hero-active", enabled);
            elements.hero.classList.toggle("maintenance-hero-live", !enabled);
        }

        if (elements.heroTitle) {
            elements.heroTitle.textContent = enabled
                ? "Maintenance Mode Is Active"
                : "Your Website Is Live";
        }

        if (elements.heroDescription) {
            elements.heroDescription.textContent = enabled
                ? "Your website is currently in maintenance mode. Visitors may see the maintenance announcement while updates are being performed."
                : "Your website is currently accessible. You can activate maintenance mode whenever you need to perform updates or system operations.";
        }

        if (elements.heroStatus) {
            elements.heroStatus.textContent = enabled
                ? "Under Maintenance"
                : "Publicly Accessible";
        }

        if (elements.toggleDescription) {
            elements.toggleDescription.textContent = enabled
                ? "Your website is currently operating in maintenance mode."
                : "Your website is currently available to visitors.";
        }

        if (elements.stateText) {
            elements.stateText.textContent = enabled
                ? "SYSTEM IN MAINTENANCE"
                : "SYSTEM OPERATIONAL";
        }

        if (elements.stateDot) {
            elements.stateDot.classList.toggle("state-dot-active", enabled);
            elements.stateDot.classList.toggle("state-dot-live", !enabled);
        }

        if (elements.stateCaption) {
            elements.stateCaption.textContent = enabled
                ? "Public access restricted"
                : "Public access available";
        }

        if (elements.sidebarDisplay) {
            elements.sidebarDisplay.classList.toggle(
                "status-display-active",
                enabled,
            );
            elements.sidebarDisplay.classList.toggle(
                "status-display-live",
                !enabled,
            );
        }

        if (elements.sidebarIcon) {
            elements.sidebarIcon.className = enabled
                ? "fas fa-tools"
                : "fas fa-check";
        }

        if (elements.sidebarStatus) {
            elements.sidebarStatus.textContent = enabled
                ? "Maintenance"
                : "Operational";
        }

        if (elements.sidebarDescription) {
            elements.sidebarDescription.textContent = enabled
                ? "Visitors are seeing the maintenance state."
                : "Visitors can access your website.";
        }

        if (elements.sidebarMode) {
            elements.sidebarMode.textContent = enabled ? "Enabled" : "Disabled";
        }
    }

    /* =========================================
       SWITCH EVENT
    ========================================= */

    if (maintenanceSwitch) {
        maintenanceSwitch.addEventListener("change", function () {
            updateMaintenanceStatus();
        });

        updateMaintenanceStatus();
    }

    /* =========================================
       MESSAGE CHARACTER COUNTER
    ========================================= */

    function updateCharacterCount() {
        if (!maintenanceMessage || !elements.charCount) return;

        const count = maintenanceMessage.value.length;

        elements.charCount.textContent =
            count + (count === 1 ? " character" : " characters");
    }

    if (maintenanceMessage) {
        maintenanceMessage.addEventListener("input", updateCharacterCount);

        updateCharacterCount();
    }

    /* =========================================
       FORM SUBMISSION
    ========================================= */

    maintenanceForm.addEventListener("submit", function (event) {
        const submitButton = maintenanceForm.querySelector(
            'button[type="submit"]',
        );

        if (!maintenanceForm.checkValidity()) {
            event.preventDefault();
            maintenanceForm.reportValidity();
            return;
        }

        if (submitButton) {
            submitButton.disabled = true;

            submitButton.innerHTML = `
                <i class="fas fa-spinner fa-spin"></i>
                Saving Settings...
            `;
        }
    });
});
