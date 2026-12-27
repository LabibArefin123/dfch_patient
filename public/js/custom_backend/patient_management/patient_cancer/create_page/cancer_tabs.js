/**
 * Patient Cancer Report
 * Dynamic cancer record tabs.
 */

$(function () {
    "use strict";

    const form = $("#cancerReportForm");
    const totalInput = $("#total_cancer");
    const tabsNavigation = $("#cancerTabsNavigation");
    const tabsContent = $("#cancerTabsContent");
    const recordCount = $("#cancerRecordCount");

    if (!form.length || !totalInput.length) {
        return;
    }

    let activeIndex = 0;

    const records = new Map();

    function escapeHtml(value) {
        return $("<div>")
            .text(value ?? "")
            .html();
    }

    function getRecord(index) {
        if (!records.has(index)) {
            records.set(index, {
                cancer_date: "",
                xray_description: "",
                files: [],
            });
        }

        return records.get(index);
    }

    function updateCount() {
        const count = records.size;

        recordCount.text(`${count} ${count === 1 ? "Record" : "Records"}`);
    }

    function renderTabs() {
        tabsNavigation.empty();
        tabsContent.empty();

        const indexes = Array.from(records.keys());

        if (!indexes.length) {
            activeIndex = 0;
            updateCount();
            return;
        }

        if (!records.has(activeIndex)) {
            activeIndex = indexes[0];
        }

        indexes.forEach(function (index) {
            const record = getRecord(index);
            const active = index === activeIndex;

            const tab = $(`
                <button type="button"
                    class="cancer-tab-button ${active ? "active" : ""}"
                    data-index="${index}"
                    role="tab"
                    aria-selected="${active}">
                    <span class="cancer-tab-number">
                        ${index + 1}
                    </span>
                    <span>Cancer ${index + 1}</span>
                </button>
            `);

            tabsNavigation.append(tab);

            const panel = $(`
                <div class="cancer-tab-panel ${active ? "active" : ""}"
                    data-index="${index}"
                    role="tabpanel">

                    <div class="cancer-tab-panel-header">
                        <div>
                            <span class="cancer-tab-kicker">CANCER RECORD ${index + 1}</span>
                            <h5>Cancer ${index + 1} Details</h5>
                            <p>Enter the date and diagnostic information for this cancer.</p>
                        </div>

                        <span class="cancer-tab-status">
                            <i class="fas fa-file-medical"></i>
                            Individual Record
                        </span>
                    </div>

                    <div class="cancer-date-field">
                        <label for="cancer_date_${index}">
                            <i class="fas fa-calendar-alt"></i>
                            Cancer Date <span>*</span>
                        </label>

                        <input type="date"
                            class="form-control cancer-date-input"
                            id="cancer_date_${index}"
                            name="cancers[${index}][cancer_date]"
                            value="${escapeHtml(record.cancer_date)}"
                            required>
                    </div>

                    <div class="cancer-image-upload">
                        <div class="cancer-image-upload-heading">
                            <div>
                                <h6>
                                    <i class="fas fa-images"></i>
                                    X-Ray Images
                                </h6>
                                <p>Upload one or multiple X-ray images for this cancer.</p>
                            </div>
                        </div>

                        <label class="cancer-drop-area" for="cancer_images_${index}">
                            <span class="cancer-drop-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </span>

                            <strong>Choose X-ray images</strong>
                            <small>JPG, JPEG, PNG or WEBP</small>
                        </label>

                        <input type="file"
                            id="cancer_images_${index}"
                            class="form-control cancer-image-input"
                            name="cancers[${index}][xray_photo][]"
                            accept="image/jpeg,image/png,image/webp"
                            multiple>

                        <div class="cancer-image-preview-grid"
                            id="cancer_preview_${index}"></div>
                    </div>

                    <div class="cancer-description-field">
                        <label for="cancer_description_${index}">
                            <i class="fas fa-file-medical-alt"></i>
                            X-Ray Description
                        </label>

                        <textarea
                            class="form-control cancer-description-input"
                            id="cancer_description_${index}"
                            name="cancers[${index}][xray_description]"
                            rows="6"
                            placeholder="Describe the X-ray findings for Cancer ${index + 1}...">${escapeHtml(record.xray_description)}</textarea>
                    </div>
                </div>
            `);

            tabsContent.append(panel);

            renderFilePreviews(index);
        });

        updateCount();
    }

    function renderFilePreviews(index) {
        const record = getRecord(index);
        const container = $(`#cancer_preview_${index}`);

        if (!container.length) {
            return;
        }

        container.empty();

        record.files.forEach(function (file, fileIndex) {
            const reader = new FileReader();

            reader.onload = function (event) {
                const preview = $(`
                    <div class="cancer-image-preview-card"
                        data-file-index="${fileIndex}">

                        <img src="${event.target.result}" alt="X-ray preview">

                        <button type="button"
                            class="cancer-remove-preview"
                            data-record-index="${index}"
                            data-file-index="${fileIndex}"
                            aria-label="Remove image">
                            <i class="fas fa-times"></i>
                        </button>

                        <span class="cancer-image-name">
                            ${escapeHtml(file.name)}
                        </span>
                    </div>
                `);

                container.append(preview);
            };

            reader.readAsDataURL(file);
        });
    }

    function syncInputFiles(index) {
        const record = getRecord(index);
        const input = document.getElementById(`cancer_images_${index}`);

        if (!input) {
            return;
        }

        const dataTransfer = new DataTransfer();

        record.files.forEach(function (file) {
            dataTransfer.items.add(file);
        });

        input.files = dataTransfer.files;
    }

    function saveCurrentValues() {
        tabsContent.find(".cancer-tab-panel").each(function () {
            const index = Number($(this).data("index"));
            const record = getRecord(index);

            record.cancer_date = $(this).find(".cancer-date-input").val();

            record.xray_description = $(this)
                .find(".cancer-description-input")
                .val();
        });
    }

    function activateTab(index) {
        saveCurrentValues();

        activeIndex = index;

        tabsNavigation.find(".cancer-tab-button").each(function () {
            const active = Number($(this).data("index")) === index;

            $(this).toggleClass("active", active).attr("aria-selected", active);
        });

        tabsContent.find(".cancer-tab-panel").each(function () {
            $(this).toggleClass(
                "active",
                Number($(this).data("index")) === index,
            );
        });
    }

    function updateRecords(count) {
        saveCurrentValues();

        count = Math.max(1, Math.min(50, parseInt(count, 10) || 1));

        // Remove records beyond the requested total.
        Array.from(records.keys()).forEach(function (index) {
            if (index >= count) {
                records.delete(index);
            }
        });

        // Add missing records.
        for (let index = 0; index < count; index++) {
            getRecord(index);
        }

        if (activeIndex >= count) {
            activeIndex = count - 1;
        }

        renderTabs();
    }

    // Change cancer count.
    totalInput.on("input change", function () {
        const count = parseInt($(this).val(), 10);

        if (!count || count < 1) {
            return;
        }

        if (count > 50) {
            $(this).val(50);
        }

        updateRecords($(this).val());
    });

    // Switch tabs.
    tabsNavigation.on("click", ".cancer-tab-button", function () {
        activateTab(Number($(this).data("index")));
    });

    // Store date and description while typing.
    tabsContent.on(
        "input change",
        ".cancer-date-input, .cancer-description-input",
        function () {
            const panel = $(this).closest(".cancer-tab-panel");
            const index = Number(panel.data("index"));
            const record = getRecord(index);

            record.cancer_date = panel.find(".cancer-date-input").val();
            record.xray_description = panel
                .find(".cancer-description-input")
                .val();
        },
    );

    // Handle multiple image selection.
    tabsContent.on("change", ".cancer-image-input", function () {
        const index = Number(
            $(this).closest(".cancer-tab-panel").data("index"),
        );
        const record = getRecord(index);

        record.files = Array.from(this.files || []);

        renderFilePreviews(index);
    });

    // Remove selected preview image.
    tabsContent.on("click", ".cancer-remove-preview", function () {
        const index = Number($(this).data("record-index"));
        const fileIndex = Number($(this).data("file-index"));
        const record = getRecord(index);

        record.files.splice(fileIndex, 1);

        syncInputFiles(index);
        renderFilePreviews(index);
    });

    // Restore submitted values after validation errors.
    function restoreOldRecords() {
        const oldEntries = Array.isArray(window.oldCancerEntries)
            ? window.oldCancerEntries
            : [];

        oldEntries.forEach(function (entry, index) {
            const record = getRecord(index);

            record.cancer_date = entry.cancer_date || "";
            record.xray_description = entry.xray_description || "";

            // Browsers do not allow restoring file input values.
            record.files = [];
        });

        const count = Math.max(
            1,
            parseInt(totalInput.val(), 10) || oldEntries.length || 1,
        );

        updateRecords(count);
    }

    // Reset all records when the form is reset.
    form.on("reset", function () {
        window.setTimeout(function () {
            records.clear();
            activeIndex = 0;
            updateRecords(1);
        }, 0);
    });

    restoreOldRecords();

    // Validate the individual cancer records before submitting.
    form.on("submit", function (event) {
        saveCurrentValues();

        let valid = true;
        let firstInvalid = null;

        records.forEach(function (record, index) {
            if (!record.cancer_date) {
                valid = false;

                if (firstInvalid === null) {
                    firstInvalid = index;
                }

                $(`#cancer_date_${index}`).addClass("is-invalid");
            }
        });

        if (!valid) {
            event.preventDefault();

            activateTab(firstInvalid);

            $(`#cancer_date_${firstInvalid}`).trigger("focus");

            if (window.toastr) {
                toastr.warning(
                    "Please provide a cancer date for every cancer record.",
                );
            } else {
                alert("Please provide a cancer date for every cancer record.");
            }
        }
    });
});
