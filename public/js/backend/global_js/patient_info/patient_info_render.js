(function () {
    const body = document.getElementById("patientInfoBody");

    if (!body) return;

    function escapeHtml(value) {
        return String(value ?? "")
            .replaceAll("&", "&amp;")
            .replaceAll("<", "&lt;")
            .replaceAll(">", "&gt;")
            .replaceAll('"', "&quot;")
            .replaceAll("'", "&#039;");
    }

    function value(value) {
        if (value === null || value === undefined || value === "") {
            return "Not provided";
        }

        if (typeof value === "boolean") {
            return value ? "Yes" : "No";
        }

        return escapeHtml(value);
    }

    function field(label, content, icon = "fa-info-circle") {
        return `
            <div class="patient-info-field">
                <span>
                    <i class="fas ${icon}"></i>
                    ${escapeHtml(label)}
                </span>
                <strong>${value(content)}</strong>
            </div>
        `;
    }

    function section(title, icon, content, extraClass = "") {
        return `
            <section class="patient-info-section ${extraClass}">
                <div class="patient-info-section-heading">
                    <span class="patient-info-section-icon">
                        <i class="fas ${icon}"></i>
                    </span>
                    <h6>${escapeHtml(title)}</h6>
                </div>
                <div class="patient-info-fields">
                    ${content}
                </div>
            </section>
        `;
    }

    function listItems(items) {
        if (!Array.isArray(items) || !items.length) {
            return '<span class="patient-info-empty">No information available</span>';
        }

        return `
            <div class="patient-info-list">
                ${items
                    .map((item) => {
                        const text =
                            typeof item === "object"
                                ? JSON.stringify(item)
                                : item;

                        return `<div>${value(text)}</div>`;
                    })
                    .join("")}
            </div>
        `;
    }

    function imageGallery(images) {
        if (!Array.isArray(images) || !images.length) {
            return '<span class="patient-info-empty">No images available</span>';
        }

        return `
            <div class="patient-info-gallery">
                ${images
                    .map(
                        (image, index) => `
                    <button type="button"
                        class="patient-info-gallery-image"
                        data-global-image="${escapeHtml(image)}"
                        data-caption="Patient image ${index + 1}">
                        <img src="${escapeHtml(image)}" alt="Patient image"
                            loading="lazy">
                    </button>
                `,
                    )
                    .join("")}
            </div>
        `;
    }

    window.renderPatientInfo = function (patient) {
        const name = value(patient.patient_name);
        const photo = escapeHtml(patient.patient_photo || "");
        const status = patient.is_emergency
            ? '<span class="patient-info-status emergency">Emergency</span>'
            : '<span class="patient-info-status normal">Regular Patient</span>';

        const profile = `
            <div class="patient-info-profile">
                <button type="button"
                    class="patient-info-avatar"
                    data-global-image="${photo}"
                    data-caption="${name}">
                    <img src="${photo}" alt="${name}">
                    <span><i class="fas fa-expand"></i></span>
                </button>

                <div class="patient-info-profile-details">
                    <div class="patient-info-profile-top">
                        <h4>${name}</h4>
                        ${status}
                    </div>

                    <span class="patient-info-code">
                        <i class="fas fa-id-card"></i>
                        ${value(patient.patient_code)}
                    </span>

                    <div class="patient-info-quick-details">
                        <span>${value(patient.age)} years</span>
                        <span>${value(patient.gender)}</span>
                        <span>${value(patient.date_of_patient_added)}</span>
                    </div>
                </div>
            </div>
        `;

        const personal = [
            field("Patient Name", patient.patient_name, "fa-user"),
            field("Father's Name", patient.patient_f_name, "fa-user"),
            field("Mother's Name", patient.patient_m_name, "fa-user"),
            field("Age", patient.age, "fa-calendar"),
            field("Gender", patient.gender, "fa-venus-mars"),
            field(
                "Registration Date",
                patient.date_of_patient_added,
                "fa-calendar-alt",
            ),
            field("Location", patient.full_location, "fa-map-marker-alt"),
        ].join("");

        const contact = [
            field("Primary Phone", patient.phone_1, "fa-phone"),
            field("Secondary Phone", patient.phone_2, "fa-phone"),
            field("Father's Phone", patient.phone_f_1, "fa-phone"),
            field("Mother's Phone", patient.phone_m_1, "fa-phone"),
        ].join("");

        const medical = [
            field(
                "Patient Problem",
                patient.patient_problem_description,
                "fa-notes-medical",
            ),
            field(
                "Drug Description",
                patient.patient_drug_description,
                "fa-pills",
            ),
            field("Remarks", patient.remarks, "fa-comment-medical"),
            field(
                "Previous Cancer",
                patient.is_old_cancer ? "Yes" : "No",
                "fa-ribbon",
            ),
        ].join("");

        const referral = [
            field("Referred", patient.is_referred ? "Yes" : "No", "fa-user-md"),
            field(
                "Referred Doctor",
                patient.referred_doctor_name,
                "fa-user-md",
            ),
            field("Referral Note", patient.referred_note, "fa-file-alt"),
            field(
                "Emergency",
                patient.is_emergency ? "Yes" : "No",
                "fa-ambulance",
            ),
            field(
                "Emergency Details",
                patient.emergency_details
                    ? JSON.stringify(patient.emergency_details)
                    : null,
                "fa-exclamation-circle",
            ),
        ].join("");

        const treatment = [
            field(
                "Treatment Available",
                patient.is_treatment ? "Yes" : "No",
                "fa-heartbeat",
            ),
            field(
                "Treatment Type",
                Array.isArray(patient.treatment_type)
                    ? patient.treatment_type.join(", ")
                    : patient.treatment_type,
                "fa-procedures",
            ),
        ].join("");

        const investigation = field(
            "Investigation Available",
            patient.is_investigated ? "Yes" : "No",
            "fa-microscope",
        );

        const counts = [
            ["Documents", patient.documents_count, "fa-file-alt"],
            ["Meetings", patient.meetings_count, "fa-calendar-check"],
            ["Cancer Reports", patient.cancer_photos_count, "fa-ribbon"],
            ["Emergency Records", patient.emergencies_count, "fa-ambulance"],
        ]
            .map(
                ([label, count, icon]) => `
            <div class="patient-info-stat">
                <i class="fas ${icon}"></i>
                <strong>${Number(count || 0)}</strong>
                <span>${label}</span>
            </div>
        `,
            )
            .join("");

        body.innerHTML = `
            ${profile}

            <div class="patient-info-stats">
                ${counts}
            </div>

            ${section("Personal Information", "fa-user", personal)}
            ${section("Contact Information", "fa-phone-alt", contact)}
            ${section("Medical Information", "fa-notes-medical", medical)}
            ${section("Referral & Emergency", "fa-ambulance", referral)}
            ${section(
                "Treatment Information",
                "fa-heartbeat",
                treatment + listItems(patient.treatment_information),
            )}
            ${section(
                "Treatment Images",
                "fa-images",
                imageGallery(patient.treatment_images),
            )}
            ${section(
                "Investigation Information",
                "fa-microscope",
                investigation + listItems(patient.investigation_information),
            )}
            ${section(
                "Investigation Images",
                "fa-images",
                imageGallery(patient.investigation_images),
            )}
        `;
    };

    window.resetPatientInfo = function () {
        body.innerHTML = "";
    };
})();
