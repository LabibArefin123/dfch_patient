/**
 * Specialist Photo Preview
 * Shared by Specialist Create and Edit pages.
 */

$(document).ready(function () {
    "use strict";

    const photoInput = document.getElementById("photo");
    const previewImage = document.getElementById("previewImage");

    if (!photoInput || !previewImage) {
        return;
    }

    let currentObjectUrl = null;

    photoInput.addEventListener("change", function () {
        const file = this.files && this.files[0];

        if (!file) {
            return;
        }

        const allowedTypes = ["image/jpeg", "image/png", "image/webp"];

        if (!allowedTypes.includes(file.type)) {
            this.value = "";
            alert("Please select a valid JPG, PNG or WEBP image.");
            return;
        }

        if (currentObjectUrl) {
            URL.revokeObjectURL(currentObjectUrl);
        }

        currentObjectUrl = URL.createObjectURL(file);
        previewImage.src = currentObjectUrl;
    });

    window.addEventListener("beforeunload", function () {
        if (currentObjectUrl) {
            URL.revokeObjectURL(currentObjectUrl);
        }
    });
});
