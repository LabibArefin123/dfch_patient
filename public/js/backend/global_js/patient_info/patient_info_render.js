/* Patient Info Renderer - Entry point */
(function (w) {
    "use strict";
    const getBody = () => document.getElementById("patientInfoBody");

    w.renderPatientInfo = function (patient) {
        const body = getBody();
        const api = w.PatientInfoRender;
        if (!body) {
            console.error(
                "Patient info body #patientInfoBody was not found. Check modal markup.",
            );
            return;
        }
        if (
            !patient ||
            !api ||
            !api.renderProfile ||
            !api.renderSections ||
            !api.renderRelated
        ) {
            throw new Error(
                "Patient information renderer modules are missing or loaded in the wrong order.",
            );
        }
        body.innerHTML = `${api.renderProfile(patient)}${api.renderSections(patient)}${api.renderRelated(patient)}`;
    };

    w.resetPatientInfo = function () {
        const body = getBody();
        if (body) body.innerHTML = "";
    };
})(window);
