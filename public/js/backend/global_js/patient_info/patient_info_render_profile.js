/* Patient Info Renderer - Profile and identity */
(function (w) {
    "use strict";
    const api = w.PatientInfoRender;
    if (!api) return;

    api.renderProfile = function (patient) {
        const name = api.escape(patient.patient_name || "Patient");
        const photo = api.escape(
            patient.patient_photo || "/uploads/images/default.jpg",
        );
        const status = patient.is_emergency
            ? '<span class="patient-info-status emergency">Emergency Patient</span>'
            : '<span class="patient-info-status normal">Regular Patient</span>';

        return `
            <div class="patient-info-profile">
                <button type="button" class="patient-info-avatar"
                    data-global-image="${photo}" data-caption="${name}">
                    <img src="${photo}" alt="${name}" loading="lazy"
                        onerror="this.onerror=null;this.src='/uploads/images/default.jpg'">
                    <span><i class="fas fa-expand"></i></span>
                </button>
                <div class="patient-info-profile-details">
                    <div class="patient-info-profile-top"><h4>${name}</h4>${status}</div>
                    <span class="patient-info-code"><i class="fas fa-id-card"></i>${api.value(patient.patient_code)}</span>
                    <div class="patient-info-quick-details">
                        <span>${api.value(patient.age)} years</span>
                        <span>${api.value(patient.gender)}</span>
                        <span>${api.value(patient.date_of_patient_added)}</span>
                    </div>
                </div>
            </div>
            <div class="patient-info-stats">
                ${api.stat("Documents", patient.documents_count, "fa-file-alt")}
                ${api.stat("Meetings", patient.meetings_count, "fa-calendar-check")}
                ${api.stat("Cancer Records", patient.cancer_photos_count, "fa-ribbon")}
                ${api.stat("Emergency Records", patient.emergencies_count, "fa-ambulance")}
            </div>`;
    };
})(window);
