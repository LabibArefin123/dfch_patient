$(function () {
    const modalElement = document.getElementById("logDetailsModal");

    if (!modalElement) return;

    const logModal = bootstrap.Modal.getOrCreateInstance(modalElement);

    function setText(id, value) {
        document.getElementById(id).textContent =
            value !== undefined && value !== null && value !== ""
                ? String(value)
                : "--";
    }

    function getMessage(row) {
        return row.raw_message ?? row.message ?? row.message_display ?? "--";
    }

    function getDetails(row) {
        return (
            row.details_text ??
            row.exception ??
            row.context ??
            row.stack_trace ??
            "No additional details available."
        );
    }

    function escapeLevel(level) {
        return String(level || "unknown").toLowerCase();
    }

    $(document).on("click", ".log-view-btn", function () {
        const row = $("#logTables")
            .DataTable()
            .row($(this).closest("tr"))
            .data();

        if (!row) return;

        const level = escapeLevel(row.level);

        setText("modalLogLevel", level.toUpperCase());
        setText("modalLogTimestamp", row.timestamp);
        setText("modalLogMessage", getMessage(row));
        setText("modalLogException", getDetails(row));

        logModal.show();
    });

    // Copy individual log sections
    $(document).on("click", ".log-copy-btn", async function () {
        const targetId = $(this).data("copy-target");
        const target = document.getElementById(targetId);

        if (!target) return;

        const button = $(this);
        const original = button.html();

        try {
            await navigator.clipboard.writeText(target.textContent);

            button.html('<i class="fas fa-check"></i> Copied');

            setTimeout(function () {
                button.html(original);
            }, 1500);
        } catch (error) {
            console.error("Unable to copy log details:", error);
            alert("Unable to copy. Please select and copy the text manually.");
        }
    });
});
