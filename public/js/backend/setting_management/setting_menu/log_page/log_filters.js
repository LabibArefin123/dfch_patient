$(function () {
    const filterForm = $("#logFilterForm");
    const rangeSelect = $("#logRange");

    const startDate = $("#logStartDate");
    const endDate = $("#logEndDate");

    function updateDateFields() {
        const isCustom = rangeSelect.val() === "custom";

        startDate.prop("disabled", !isCustom);
        endDate.prop("disabled", !isCustom);

        if (!isCustom) {
            startDate.val("");
            endDate.val("");
        }
    }

    function reloadLogs() {
        if ($.fn.DataTable.isDataTable("#logTables")) {
            $("#logTables").DataTable().ajax.reload();
        }
    }

    rangeSelect.on("change", function () {
        updateDateFields();

        if ($(this).val() !== "custom") {
            reloadLogs();
        }
    });

    filterForm.on("submit", function (e) {
        e.preventDefault();

        if (rangeSelect.val() === "custom") {
            if (!startDate.val() || !endDate.val()) {
                alert("Please select both start and end dates.");
                return;
            }

            if (startDate.val() > endDate.val()) {
                alert("Start date cannot be after end date.");
                return;
            }
        }

        reloadLogs();
    });

    $("#resetLogFilters").on("click", function () {
        filterForm[0].reset();

        rangeSelect.val("today");

        updateDateFields();

        reloadLogs();
    });

    // Clear all logs confirmation
    $("#clearLogsForm").on("submit", function (e) {
        if (
            !confirm(
                "Are you sure you want to permanently clear all application logs?",
            )
        ) {
            e.preventDefault();
        }
    });

    updateDateFields();
});
