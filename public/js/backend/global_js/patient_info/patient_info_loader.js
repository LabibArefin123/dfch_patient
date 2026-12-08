window.loadPatientInfo = async function (url) {
    const loading = document.getElementById("patientInfoLoading");
    const error = document.getElementById("patientInfoError");
    const body = document.getElementById("patientInfoBody");
    const errorMessage = document.getElementById("patientInfoErrorMessage");

    if (!loading || !error || !body) return;

    document.dispatchEvent(new Event("patient-info:request-start"));

    const signal = window.patientInfoRequestSignal;

    loading.classList.add("active");
    error.classList.remove("active");
    body.classList.remove("active");
    body.innerHTML = "";

    try {
        const response = await fetch(url, {
            method: "GET",
            headers: {
                Accept: "application/json",
                "X-Requested-With": "XMLHttpRequest",
            },
            credentials: "same-origin",
            signal,
        });

        if (!response.ok) {
            throw new Error(
                response.status === 404
                    ? "Patient record not found."
                    : "Unable to retrieve patient information.",
            );
        }

        const result = await response.json();

        if (!result.success || !result.patient) {
            throw new Error("Invalid patient information received.");
        }

        if (signal?.aborted) return;

        window.renderPatientInfo(result.patient);

        loading.classList.remove("active");
        body.classList.add("active");
    } catch (exception) {
        if (exception.name === "AbortError") return;

        loading.classList.remove("active");
        error.classList.add("active");

        if (errorMessage) {
            errorMessage.textContent = exception.message || "Please try again.";
        }
    }
};
