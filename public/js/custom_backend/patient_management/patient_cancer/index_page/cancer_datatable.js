$(function () {
    "use strict";

    const tableElement = $("#cancerReportsTable");

    if (!tableElement.length || !window.PatientCancerConfig) {
        return;
    }

    if (!$.fn.DataTable) {
        console.error("DataTables is not loaded.");
        return;
    }

    const searchInput = $("#patientCancerSearch");
    const clearButton = $("#clearCancerSearch");

    const table = tableElement.DataTable({
        processing: true,
        serverSide: true,
        searching: true,
        ordering: false,
        autoWidth: false,
        responsive: false,
        deferRender: true,
        searchDelay: 350,
        pageLength: 10,
        lengthMenu: [
            [10, 25, 50, 100],
            [10, 25, 50, 100],
        ],

        ajax: {
            url: window.PatientCancerConfig.dataUrl,
            type: "GET",
            data: function (data) {
                data._token = window.PatientCancerConfig.csrf;
            },
            error: function (xhr) {
                console.error("Cancer DataTable error:", xhr.responseText);
            },
        },

        columns: [
            {
                data: "DT_RowIndex",
                name: "id",
                searchable: false,
                orderable: false,
                className: "text-center",
            },
            {
                data: "patient",
                name: "patient",
                searchable: true,
                orderable: false,
            },
            {
                data: "total_cancer",
                name: "total_cancer",
                searchable: false,
                orderable: false,
                className: "text-center",
            },
            {
                data: "photos",
                name: "photos",
                searchable: false,
                orderable: false,
            },
            {
                data: "description",
                name: "description",
                searchable: false,
                orderable: false,
            },
            {
                data: "remarks",
                name: "remarks",
                searchable: false,
                orderable: false,
            },
            {
                data: "report_date",
                name: "created_at",
                searchable: false,
                orderable: false,
            },
            {
                data: "action",
                name: "action",
                searchable: false,
                orderable: false,
                className: "text-center",
            },
        ],

        language: {
            processing:
                '<i class="fas fa-spinner fa-spin mr-2"></i> Loading cancer reports...',
            emptyTable:
                '<div class="py-4 text-center"><i class="fas fa-folder-open fa-2x text-muted mb-2"></i><br>No cancer reports available.</div>',
            zeroRecords: "No matching cancer reports found.",
            lengthMenu: "Show _MENU_ records",
            info: "Showing _START_ to _END_ of _TOTAL_ reports",
            infoEmpty: "No reports available",
            paginate: {
                previous: '<i class="fas fa-chevron-left"></i>',
                next: '<i class="fas fa-chevron-right"></i>',
            },
        },

        dom:
            '<"row align-items-center"<"col-sm-6"l><"col-sm-6">>' +
            "rt" +
            '<"row align-items-center"<"col-sm-6"i><"col-sm-6"p>>',

        initComplete: function () {
            searchInput.trigger("focus");
        },
    });

    let searchTimer;

    searchInput.on("input", function () {
        const value = $(this).val();

        clearButton.toggle(!!value);

        clearTimeout(searchTimer);

        searchTimer = setTimeout(function () {
            table.search(value).draw();
        }, 350);
    });

    clearButton.on("click", function () {
        searchInput.val("");
        clearButton.hide();
        table.search("").draw();
    });

    // Expose for other page modules.
    window.patientCancerDataTable = table;
});
