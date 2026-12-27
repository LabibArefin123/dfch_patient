document.addEventListener("DOMContentLoaded", function () {
    const modal = document.getElementById("patient_info");

    if (!modal) return;

    modal.addEventListener("click", async function (event) {
        const phoneField = event.target.closest(".patient-info-field");

        if (!phoneField) return;

        const label = phoneField.querySelector("span")?.textContent || "";

        if (!label.toLowerCase().includes("phone")) return;

        const phone = phoneField.querySelector("strong")?.textContent?.trim();

        if (!phone || phone === "Not provided") return;

        try {
            await navigator.clipboard.writeText(phone);

            const original = phoneField.querySelector("strong").textContent;

            phoneField.querySelector("strong").textContent = "Copied!";

            setTimeout(() => {
                const element = phoneField.querySelector("strong");

                if (element && element.textContent === "Copied!") {
                    element.textContent = original;
                }
            }, 1200);
        } catch (error) {
            window.prompt("Copy phone number:", phone);
        }
    });
});
