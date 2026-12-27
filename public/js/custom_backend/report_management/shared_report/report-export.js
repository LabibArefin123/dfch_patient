/* =========================================================
   SHARED PATIENT REPORT - EXPORT ACTIONS
========================================================= */
$(function () {
    const config = window.patientReportConfig || {};

    $('#downloadPdfBtn').on('click', function (event) {
        event.preventDefault();
        if (!config.pdfRoute) return;

        const params = $('#filterForm').serialize();
        window.open(config.pdfRoute + (params ? '?' + params : ''), '_blank');
    });

    $('#downloadExcelBtn').on('click', function (event) {
        event.preventDefault();
        if (!config.excelRoute) return;

        const params = $('#filterForm').serialize();
        window.location.href = config.excelRoute + (params ? '?' + params : '');
    });

    const confirmation = window.patientReportConfirm || {};

    if (confirmation.enabled && $('#warningMessage').length) {
        $('#warningMessage').modal('show');

        $('#confirmPdfBtn').off('click.sharedReport').on('click.sharedReport', function () {
            const cleanParams = {};
            const sourceParams = confirmation.params || {};

            Object.keys(sourceParams).forEach(function (key) {
                const value = sourceParams[key];

                if (
                    value !== null &&
                    value !== 'null' &&
                    value !== '' &&
                    key !== 'totalRecords' &&
                    key !== 'perPage'
                ) {
                    cleanParams[key] = value;
                }
            });

            const params = new URLSearchParams(cleanParams);
            params.set('confirm', '1');

            const separator = confirmation.pdfRoute.includes('?') ? '&' : '?';
            window.open(confirmation.pdfRoute + separator + params.toString(), '_blank');
            $('#warningMessage').modal('hide');
        });
    }
});
