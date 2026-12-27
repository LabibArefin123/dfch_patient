document.addEventListener("DOMContentLoaded", function () {
    const logoInput = document.getElementById("organization_picture");
    const previewWrapper = document.getElementById("orgNewLogoPreview");
    const previewImage = document.getElementById("orgNewPreviewImage");
    const previewName = document.getElementById("orgNewLogoName");

    if (!logoInput) return;

    logoInput.addEventListener("change", function () {
        const file = this.files[0];

        if (!file) {
            previewWrapper.style.display = "none";
            previewImage.src = "";
            previewName.textContent = "";
            return;
        }

        if (!file.type.startsWith("image/")) {
            previewWrapper.style.display = "none";
            previewImage.src = "";
            previewName.textContent = "";

            return;
        }

        const reader = new FileReader();

        reader.onload = function (event) {
            previewImage.src = event.target.result;
            previewName.textContent = file.name;
            previewWrapper.style.display = "flex";
        };

        reader.readAsDataURL(file);
    });
});
