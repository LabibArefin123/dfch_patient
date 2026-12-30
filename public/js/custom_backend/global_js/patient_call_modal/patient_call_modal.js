/**
 * Reusable Patient Call Modal
 * Supports Bootstrap 5 and Bootstrap 4.
 *
 * Features:
 * - Opens from any .js-patient-call trigger.
 * - Updates patient details when another number is clicked.
 * - Does not reopen or reset an already-open modal.
 * - Handles close and cancel buttons independently.
 * - Avoids unnecessary AJAX requests and stale responses.
 */

(function ($, window, document) {
    "use strict";

    $(function () {
        const modalElement = document.getElementById("callConfirmModal");

        if (!modalElement) {
            return;
        }

        const $modal = $(modalElement);
        const $patientName = $("#callPatientName");
        const $patientCode = $("#callPatientCode");
        const $patientAge = $("#callPatientAge");
        const $selectedPhone = $("#selectedPhone");
        const $whatsappButton = $("#confirmWhatsapp");

        let bootstrapModal = null;

        /*
         * Detect Bootstrap 5 first.
         */
        if (window.bootstrap && window.bootstrap.Modal) {
            bootstrapModal = window.bootstrap.Modal.getOrCreateInstance(
                modalElement,
                {
                    backdrop: true,
                    keyboard: true,
                    focus: true,
                },
            );
        }

        /*
         * Update modal information.
         */
        function updatePatientDetails(trigger) {
            const phone = String(trigger.attr("data-phone") || "").trim();

            const patientName = trigger.attr("data-patient-name") || "Patient";

            const patientCode = trigger.attr("data-patient-code") || "N/A";

            const patientAge = trigger.attr("data-patient-age");

            $patientName.text(patientName);
            $patientCode.text(patientCode);

            $patientAge.text(
                patientAge !== undefined &&
                    patientAge !== null &&
                    String(patientAge).trim() !== ""
                    ? String(patientAge) + " years"
                    : "N/A",
            );

            $selectedPhone.text(phone);

            /*
             * Update WhatsApp destination.
             */
            if (typeof window.preparePatientWhatsApp === "function") {
                window.preparePatientWhatsApp(phone);
            }
        }

        /*
         * Show modal using the available Bootstrap API.
         */
        function showCallModal() {
            if (bootstrapModal) {
                bootstrapModal.show();
                return;
            }

            if (typeof $modal.modal === "function") {
                $modal.modal("show");
                return;
            }

            console.error(
                "Patient Call Modal: Bootstrap modal plugin is unavailable.",
            );
        }

        /*
         * Hide modal using the available Bootstrap API.
         */
        function hideCallModal() {
            if (bootstrapModal) {
                bootstrapModal.hide();
                return;
            }

            if (typeof $modal.modal === "function") {
                $modal.modal("hide");
            }
        }

        /*
         * Open modal from any reusable phone trigger.
         */
        $(document).on("click", ".js-patient-call", function (event) {
            event.preventDefault();

            const trigger = $(this);
            const phone = String(trigger.attr("data-phone") || "").trim();

            if (!phone || phone.toUpperCase() === "N/A") {
                return;
            }

            /*
             * Always update information first.
             * This also works when the modal is already open.
             */
            updatePatientDetails(trigger);

            /*
             * If the modal is already visible, do not call show again.
             * Its contents have already been updated.
             */
            if ($modal.hasClass("show")) {
                return;
            }

            showCallModal();
        });

        /*
         * Explicit close and cancel button handling.
         */
        $modal.on("click", "[data-call-dismiss]", function (event) {
            event.preventDefault();
            hideCallModal();
        });

        /*
         * Reset modal after it has completely closed.
         */
        $modal.on("hidden.bs.modal", function () {
            $patientName.text("Patient");
            $patientCode.text("N/A");
            $patientAge.text("N/A");
            $selectedPhone.text("N/A");

            $whatsappButton
                .attr("href", "#")
                .removeClass("disabled")
                .removeAttr("aria-disabled");
        });
    });
})(jQuery, window, document);
