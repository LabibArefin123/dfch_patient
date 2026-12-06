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

    function formatText(text) {
        if (!text) {
            return "-";
        }

        return escapeHtml(text).replace(/\n/g, "<br>");
    }

    $(document).on("click", ".patient-cancer-desc-info-btn", function () {
        const button = $(this);
        const type = button.attr("data-type");
        const text = button.attr("data-text") || "";

        if (type === "description") {
            modalTitle.html(`
            <i class="fas fa-file-medical text-danger mr-2"></i>
            Full X-Ray Description
        `);
        } else {
            modalTitle.html(`
            <i class="fas fa-notes-medical text-warning mr-2"></i>
            Full Cancer Remarks
        `);
        }

        modalContent.html(formatText(text));

        modal.modal("show");
    });
});
