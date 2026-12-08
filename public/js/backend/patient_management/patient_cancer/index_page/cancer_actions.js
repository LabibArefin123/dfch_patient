$(function () {
    "use strict";

    const imageModal = $("#cancerImageModal");
    const imagePreview = $("#cancerImagePreview");

    // X-ray image preview
    $(document).on("click", ".cancer-photo-preview", function () {
        const imageUrl = $(this).attr("data-image");

        if (!imageUrl) {
            return;
        }

        imagePreview.attr("src", imageUrl);

        imageModal.modal("show");
    });

    // Clear image after closing modal
    imageModal.on("hidden.bs.modal", function () {
        imagePreview.attr("src", "");
    });

    // Delete report
    $(document).on("click", ".cancer-delete-btn", function () {
        const url = $(this).attr("data-url");

        if (!url) {
            return;
        }

        if (typeof window.triggerDeleteModal === "function") {
            window.triggerDeleteModal(url);
            return;
        }

        // Fallback if global delete modal is unavailable.
        if (!confirm("Are you sure you want to delete this cancer report?")) {
            return;
        }

        const form = $("<form>", {
            method: "POST",
            action: url,
        });

        form.append(
            $("<input>", {
                type: "hidden",
                name: "_token",
                value: window.PatientCancerConfig.csrf,
            }),
        );

        form.append(
            $("<input>", {
                type: "hidden",
                name: "_method",
                value: "DELETE",
            }),
        );

        $("body").append(form);

        form.trigger("submit");
    });
});
