/* =========================================================
   SHARED PATIENT REPORT - DATATABLE INITIALIZATION
========================================================= */
$(function () {
    const config = window.patientReportConfig || {};

    if (!config.ajaxRoute || !config.columns || !$('#reportTable').length) {
        return;
    }

    const table = $('#reportTable').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        ajax: {
            url: config.ajaxRoute,
            data: function (data) {
                $('#filterForm').serializeArray().forEach(function (item) {
                    data[item.name] = item.value;
                });
            }
        },
        columns: config.columns
    });

    $('#filterForm').on('submit', function (event) {
        event.preventDefault();
        table.ajax.reload();
    });

    window.patientReportTable = table;
});
