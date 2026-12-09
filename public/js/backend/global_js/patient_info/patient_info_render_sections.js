/* Patient Info Renderer - Patient information sections */
(function (w) {
    "use strict";
    const api = w.PatientInfoRender;
    if (!api) return;

    api.renderSections = function (p) {
        const f = api.field,
            rf = api.richField,
            s = api.section;
        const personal = [
            f("Patient Name", p.patient_name, "fa-user"),
            f("Father's Name", p.patient_f_name, "fa-user"),
            f("Mother's Name", p.patient_m_name, "fa-user"),
            f("Age", p.age, "fa-calendar"),
            f("Gender", p.gender, "fa-venus-mars"),
            f("Registration Date", p.date_of_patient_added, "fa-calendar-alt"),
            f("Previous Cancer", p.is_old_cancer, "fa-ribbon"),
        ].join("");
        const address = [
            f("Location Type", p.location_type, "fa-map"),
            f("Simple Location", p.location_simple, "fa-map-marker-alt"),
            f("House Address", p.house_address, "fa-home"),
            f("City", p.city, "fa-city"),
            f("District", p.district, "fa-map"),
            f("Post Code", p.post_code, "fa-mail-bulk"),
            f("Country", p.country, "fa-globe"),
            f("Passport Number", p.passport_no, "fa-passport"),
            f("Full Location", p.full_location, "fa-map-marked-alt"),
        ].join("");
        const contact = [
            f("Primary Phone", p.phone_1, "fa-phone"),
            f("Secondary Phone", p.phone_2, "fa-phone"),
            f("Father's Phone", p.phone_f_1, "fa-phone"),
            f("Mother's Phone", p.phone_m_1, "fa-phone"),
        ].join("");
        const medical = [
            rf(
                "Patient Problem",
                p.patient_problem_description,
                "fa-notes-medical",
            ),
            rf("Drug Description", p.patient_drug_description, "fa-pills"),
            f("Previous Cancer", p.is_old_cancer, "fa-ribbon"),
            rf("Remarks", p.remarks, "fa-comment-medical"),
        ].join("");
        const referral = [
            f("Referred", p.is_referred, "fa-user-md"),
            f("Referred Doctor", p.referred_doctor_name, "fa-user-md"),
            rf("Referral Note", p.referred_note, "fa-file-alt"),
        ].join("");
        const emergency = [
            f("Emergency Status", p.is_emergency, "fa-ambulance"),
            rf(
                "Emergency Details",
                p.emergency_details,
                "fa-exclamation-circle",
            ),
        ].join("");
        const treatment = [
            f("Treatment Available", p.is_treatment, "fa-heartbeat"),
            rf("Treatment Type", p.treatment_type, "fa-procedures"),
        ].join("");
        const investigation = f(
            "Investigation Available",
            p.is_investigated,
            "fa-microscope",
        );

        return [
            s("Personal Information", "fa-user", personal),
            s("Address Information", "fa-map-marked-alt", address),
            s("Contact Information", "fa-phone-alt", contact),
            s("Medical Information", "fa-notes-medical", medical),
            s("Referral Information", "fa-user-md", referral),
            s("Emergency Information", "fa-ambulance", emergency),
            s(
                "Treatment Information",
                "fa-heartbeat",
                treatment + api.list(p.treatment_information),
            ),
            `<section class="patient-info-section"><div class="patient-info-section-heading"><span class="patient-info-section-icon"><i class="fas fa-images"></i></span><h6>Treatment Images</h6></div>${api.imageGallery(p.treatment_images, "Treatment image")}</section>`,
            s(
                "Investigation Information",
                "fa-microscope",
                investigation + api.list(p.investigation_information),
            ),
            `<section class="patient-info-section"><div class="patient-info-section-heading"><span class="patient-info-section-icon"><i class="fas fa-images"></i></span><h6>Investigation Images</h6></div>${api.imageGallery(p.investigation_images, "Investigation image")}</section>`,
        ].join("");
    };
})(window);
