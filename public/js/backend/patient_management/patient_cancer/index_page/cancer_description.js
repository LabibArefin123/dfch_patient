$(function () {
    "use strict";

    const modal = $("#patientCancerDescriptionModal");
    const modalTitle = $("#patientCancerDescriptionModalTitle");
    const modalContent = $("#patientCancerDescriptionModalContent");

    function escapeHtml(value) {
        return $("<div>")
            .text(value ?? "")
            .html();
    }

    $(document).on("click", ".patient-cancer-desc-info-btn", function () {
        const type = $(this).data("type");
        const text = $(this).attr("data-text") || "";

        if (type === "description") {
            modalTitle.html(`
                    <i class="fas fa-file-medical text-danger mr-2"></i>
                    X-Ray Description
                `);
        } else {
            modalTitle.html(`
                    <i class="fas fa-notes-medical text-warning mr-2"></i>
                    Cancer Remarks
                `);
        }

        modalContent.html(escapeHtml(text).replace(/\n/g, "<br>"));

        modal.modal("show");
    });
});
