document.addEventListener("DOMContentLoaded", function () {
    const logoInput = document.getElementById("organization_picture");
    const previewWrapper = document.getElementById("orgLogoPreview");
    const previewImage = document.getElementById("orgPreviewImage");

    if (logoInput) {
        logoInput.addEventListener("change", function () {
            const file = this.files[0];

            if (!file) {
                previewWrapper.style.display = "none";
                previewImage.src = "";
                return;
            }

            if (!file.type.startsWith("image/")) {
                this.value = "";
                previewWrapper.style.display = "none";
                return;
            }

            const reader = new FileReader();

            reader.onload = function (event) {
                previewImage.src = event.target.result;
                previewWrapper.style.display = "flex";
            };

            reader.readAsDataURL(file);
        });
    }
});
