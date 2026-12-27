/* =========================================================
   SHARED PATIENT REPORT - DATE STATUS MESSAGE
========================================================= */
$(function () {
    function calculateDaysBehind() {
        const $status = $('#dateStatus');
        const $toDate = $('input[name="to_date"]');

        if (!$toDate.length) return;

        const toDate = $toDate.val();
        const filterValue = $('#week_filter').length
            ? $('#week_filter').val()
            : ($('#day_filter').length ? $('#day_filter').val() : 'custom');

        if ((filterValue !== 'custom' && filterValue !== 'today') || !toDate) {
            $status.removeClass('text-danger text-success').text('');
            return;
        }

        const selectedDate = new Date(toDate + 'T00:00:00');
        if (Number.isNaN(selectedDate.getTime())) {
            $status.removeClass('text-danger text-success').text('');
            return;
        }

        const today = new Date();
        today.setHours(0, 0, 0, 0);

        const difference = Math.floor((today - selectedDate) / 86400000);

        if (difference > 0) {
            $status.removeClass('text-success')
                .addClass('text-danger')
                .text('⚠ You are ' + difference + ' days behind.');
        } else if (difference === 0) {
            $status.removeClass('text-danger')
                .addClass('text-success')
                .text("✔ Viewing today's data.");
        } else {
            $status.removeClass('text-danger text-success')
                .text('You are ' + Math.abs(difference) + ' days ahead.');
        }
    }

    $(document).on(
        'change',
        '#week_filter, #day_filter, input[name="from_date"], input[name="to_date"]',
        calculateDaysBehind
    );

    calculateDaysBehind();
});
