/* Patient Info Renderer - Related records and galleries */
(function (w) {
    "use strict";
    const api = w.PatientInfoRender;
    if (!api) return;

    api.imageGallery = function (images, title = "Patient image") {
        if (!Array.isArray(images) || !images.length)
            return '<span class="patient-info-empty">No images available</span>';
        return `<div class="patient-info-gallery">${images
            .map((image, index) => {
                const url = api.escape(
                    typeof image === "object"
                        ? image.url || image.path || image.file_path || ""
                        : image,
                );
                if (!url) return "";
                return `<button type="button" class="patient-info-gallery-image" data-global-image="${url}" data-caption="${api.escape(title)} ${index + 1}">
                <img src="${url}" alt="${api.escape(title)}" loading="lazy" onerror="this.closest('.patient-info-gallery-image').classList.add('image-error')">
                <span class="patient-info-image-zoom"><i class="fas fa-expand"></i></span></button>`;
            })
            .join("")}</div>`;
    };

    api.records = function (items, emptyText = "No records available") {
        if (!Array.isArray(items) || !items.length)
            return `<span class="patient-info-empty">${api.escape(emptyText)}</span>`;
        return `<div class="patient-info-record-list">${items
            .map(
                (item, index) => `
            <div class="patient-info-record"><div class="patient-info-record-number">${index + 1}</div>
            <div class="patient-info-record-content">${Object.entries(
                item || {},
            )
                .map(([key, val]) => {
                    if (
                        [
                            "id",
                            "patient_id",
                            "created_at",
                            "updated_at",
                        ].includes(key)
                    )
                        return "";
                    const label = key
                        .replaceAll("_", " ")
                        .replace(/\b\w/g, (c) => c.toUpperCase());
                    const rich =
                        typeof val === "string" &&
                        (/^\s*#{1,6}\s/m.test(val) ||
                            /<\/?[a-z][\s\S]*>/i.test(val) ||
                            /\\n/.test(val));
                    return `<div class="patient-info-record-row ${rich ? "patient-info-record-row-rich" : ""}">
                    <span>${api.escape(label)}</span>${rich ? `<div class="patient-info-rich-text">${api.richContent(val)}</div>` : `<strong>${api.value(val)}</strong>`}
                </div>`;
                })
                .join("")}</div></div>`,
            )
            .join("")}</div>`;
    };

    api.documentList = function (items) {
        if (!Array.isArray(items) || !items.length)
            return '<span class="patient-info-empty">No documents available</span>';
        return `<div class="patient-info-document-list">${items
            .map(
                (doc) => `
            <div class="patient-info-document"><div class="patient-info-document-icon"><i class="fas fa-file-alt"></i></div>
            <div class="patient-info-document-details"><strong>${api.value(doc.document_name)}</strong><span>${api.value(doc.document_type)} &bull; ${api.value(doc.created_at)}</span></div>
            ${doc.file_path ? `<a href="${api.escape(doc.file_path)}" target="_blank" rel="noopener noreferrer" class="patient-info-document-open" title="Open document"><i class="fas fa-external-link-alt"></i></a>` : ""}
            </div>`,
            )
            .join("")}</div>`;
    };

    api.cancerRecords = function (items) {
        if (!Array.isArray(items) || !items.length)
            return '<span class="patient-info-empty">No cancer photo records available</span>';
        return items
            .map(
                (record, index) => `
            <div class="patient-info-record-card">
                <div class="patient-info-record-card-header"><strong><i class="fas fa-ribbon"></i> Cancer Record #${index + 1}</strong><span>${api.value(record.cancer_date)}</span></div>
                <div class="patient-info-fields">
                    ${api.field("Total Cancer", record.total_cancer, "fa-ribbon")}
                    ${api.field("Cancer Date", record.cancer_date, "fa-calendar")}
                    ${api.richField("Description", record.xray_description, "fa-file-medical")}
                    ${api.richField("Remarks", record.cancer_remarks, "fa-comment-medical")}
                </div>${api.imageGallery(record.xray_photo, "Cancer X-ray")}
            </div>`,
            )
            .join("");
    };

    api.renderRelated = (p) => `
        <section class="patient-info-section"><div class="patient-info-section-heading"><span class="patient-info-section-icon"><i class="fas fa-ribbon"></i></span><h6>Cancer Photo Records</h6></div>${api.cancerRecords(p.cancer_photos)}</section>
        <section class="patient-info-section"><div class="patient-info-section-heading"><span class="patient-info-section-icon"><i class="fas fa-folder-open"></i></span><h6>Patient Documents</h6></div>${api.documentList(p.documents)}</section>
        <section class="patient-info-section"><div class="patient-info-section-heading"><span class="patient-info-section-icon"><i class="fas fa-calendar-check"></i></span><h6>Meeting Records</h6></div>${api.records(p.meeting_records, "No meeting records available")}</section>
        <section class="patient-info-section"><div class="patient-info-section-heading"><span class="patient-info-section-icon"><i class="fas fa-ambulance"></i></span><h6>Emergency History</h6></div>${api.records(p.emergency_records, "No emergency records available")}</section>`;
})(window);
