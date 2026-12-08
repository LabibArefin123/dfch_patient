document.addEventListener("DOMContentLoaded", function () {
    const modalElement = document.getElementById("patient_info");

    if (!modalElement || typeof bootstrap === "undefined") return;

    const modal = bootstrap.Modal.getOrCreateInstance(modalElement);

    let currentUrl = "";
    let requestController = null;

    window.patientInfoModal = {
        open(url) {
            if (!url) return;

            currentUrl = url;
            modal.show();

            window.loadPatientInfo(url);
        },

        reload() {
            if (currentUrl) {
                window.loadPatientInfo(currentUrl);
            }
        },
    };

    document.addEventListener("click", function (event) {
        const trigger = event.target.closest("[data-patient-info]");

        if (!trigger) return;

        event.preventDefault();

        const url = trigger.getAttribute("data-patient-info-url");

        if (!url) return;

        window.patientInfoModal.open(url);
    });

    window.addEventListener("patient-info:request-start", function () {
        if (requestController) {
            requestController.abort();
        }

        requestController = new AbortController();
        window.patientInfoRequestSignal = requestController.signal;
    });

    modalElement.addEventListener("hidden.bs.modal", function () {
        if (requestController) {
            requestController.abort();
            requestController = null;
        }

        currentUrl = "";
        window.patientInfoRequestSignal = null;

        window.resetPatientInfo();
    });

    document
        .getElementById("patientInfoRetry")
        ?.addEventListener("click", function () {
            window.patientInfoModal.reload();
        });
});
