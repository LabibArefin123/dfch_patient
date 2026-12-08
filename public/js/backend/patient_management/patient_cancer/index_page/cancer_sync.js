$(function () {
    "use strict";

    const button = $("#syncCancerPatientsBtn");
    const modal = $("#cancerPatientSyncModal");

    if (!button.length || !modal.length) {
        return;
    }

    const elements = {
        title: document.getElementById("syncModalTitle"),
        status: document.getElementById("syncStatusText"),
        description: document.getElementById("syncDescription"),
        progress: document.getElementById("syncProgressBar"),
        counter: document.getElementById("syncCounter"),
        animation: document.getElementById("syncAnimation"),
        icon: document.getElementById("syncModalIcon"),
        close: document.getElementById("syncCloseBtn"),
    };

    const requiredElements = Object.values(elements);

    if (requiredElements.some((element) => !element)) {
        console.error("Cancer synchronization modal is incomplete.");
        return;
    }

    function resetModal() {
        elements.title.textContent = "Synchronizing Cancer Patients";

        elements.status.textContent = "Preparing synchronization...";

        elements.description.textContent =
            "Please wait while cancer patients are being synchronized.";

        elements.counter.textContent = "Starting...";

        elements.progress.style.width = "0%";

        elements.progress.className =
            "progress-bar progress-bar-striped progress-bar-animated";

        elements.icon.className = "fas fa-sync-alt text-primary mr-2";

        elements.animation.innerHTML = `
            <div class="sync-spinner">
                <i class="fas fa-dna"></i>
            </div>
        `;

        elements.close.classList.add("d-none");
    }

    function finish(data) {
        const alreadySynced = data.status === "already_synced";

        elements.title.textContent = alreadySynced
            ? "Already Synchronized"
            : "Synchronization Complete";

        elements.status.textContent = alreadySynced
            ? "All Cancer Patients Are Synced"
            : "Cancer Patients Successfully Synced";

        elements.description.textContent = alreadySynced
            ? "No patient records required synchronization."
            : "All patients with cancer photos have been synchronized.";

        elements.counter.textContent = alreadySynced
            ? `${data.total_patients} patients already synchronized.`
            : `${data.synced_now} patients synchronized successfully.`;

        elements.icon.className = "fas fa-check-circle text-success mr-2";

        elements.animation.innerHTML = `
            <div class="sync-success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
        `;

        elements.progress.style.width = "100%";
        elements.progress.className = "progress-bar bg-success";

        elements.close.classList.remove("d-none");
    }

    function showError(message) {
        elements.title.textContent = "Synchronization Failed";
        elements.status.textContent = "Something Went Wrong";
        elements.description.textContent = message;
        elements.counter.textContent = "Please try again.";

        elements.icon.className =
            "fas fa-exclamation-triangle text-danger mr-2";

        elements.animation.innerHTML = `
            <div class="sync-error-icon">
                <i class="fas fa-exclamation-circle"></i>
            </div>
        `;

        elements.progress.style.width = "100%";
        elements.progress.className = "progress-bar bg-danger";

        elements.close.classList.remove("d-none");
    }

    button.on("click", function () {
        resetModal();

        modal.modal("show");

        button.prop("disabled", true);

        button.find("i").addClass("fa-spin");

        elements.status.textContent = "Checking cancer patients...";

        elements.description.textContent =
            "Searching for patients with cancer photos.";

        elements.progress.style.width = "30%";

        fetch(window.PatientCancerConfig.syncUrl, {
            method: "POST",

            headers: {
                "X-CSRF-TOKEN": window.PatientCancerConfig.csrf,
                Accept: "application/json",
                "Content-Type": "application/json",
                "X-Requested-With": "XMLHttpRequest",
            },
        })
            .then(async (response) => {
                const data = await response.json();

                if (!response.ok || !data.success) {
                    throw new Error(data.message || "Synchronization failed.");
                }

                return data;
            })
            .then((data) => {
                finish(data);
            })
            .catch((error) => {
                console.error("Cancer synchronization error:", error);
                showError(error.message);
            })
            .finally(() => {
                button.prop("disabled", false);
                button.find("i").removeClass("fa-spin");
            });
    });
});
