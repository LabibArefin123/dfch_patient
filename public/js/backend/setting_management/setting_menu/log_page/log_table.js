$(function () {
    const tableElement = $("#logTables");
    const config = window.logPageConfig || {};

    if (!tableElement.length) return;

    const table = tableElement.DataTable({
        processing: true,
        serverSide: true,
        responsive: true,

        ajax: {
            url: config.url,
            type: "GET",

            data: function (d) {
                d.range = $("#logRange").val();

                d.start_date = $("#logStartDate").val();
                d.end_date = $("#logEndDate").val();
            },

            dataSrc: function (json) {
                // Update overview statistics when supplied by controller.
                $("#totalLogCount").text(
                    Number(
                        json.total_logs ?? json.recordsFiltered ?? 0,
                    ).toLocaleString(),
                );

                $("#errorLogCount").text(
                    Number(json.error_count ?? 0).toLocaleString(),
                );

                $("#warningLogCount").text(
                    Number(json.warning_count ?? 0).toLocaleString(),
                );

                return json.data || [];
            },

            error: function (xhr) {
                console.error("Log DataTable error:", xhr.responseText);
            },
        },

        columns: [
            {
                data: "serial",
                name: "serial",
                width: "45px",
                orderable: false,
            },

            {
                data: "timestamp",
                name: "timestamp",
                width: "170px",
            },

            {
                data: "level",
                name: "level",
                orderable: false,

                render: function (data, type) {
                    if (type !== "display") {
                        return data;
                    }

                    const level = String(data || "unknown")
                        .toLowerCase()
                        .replace(/[^a-z0-9_-]/g, "");

                    return `
                        <span class="log-level-badge log-level-${level}">
                            ${$("<div>").text(level).html()}
                        </span>
                    `;
                },
            },

            {
                data: "message_display",
                name: "message",
                orderable: false,

                render: function (data, type) {
                    if (type !== "display") {
                        return data;
                    }

                    const text = $("<div>")
                        .html(data || "")
                        .text();

                    return `
                        <span class="log-message-text"
                              title="${$("<div>").text(text).html()}">
                            ${$("<div>").text(text).html()}
                        </span>
                    `;
                },
            },

            {
                data: null,
                name: "details",
                orderable: false,
                searchable: false,
                width: "90px",

                render: function () {
                    return `
                        <button type="button" class="log-view-btn">
                            <i class="fas fa-eye"></i>
                            View
                        </button>
                    `;
                },
            },
        ],

        order: [[1, "desc"]],

        pageLength: 25,

        lengthMenu: [
            [10, 25, 50, 100],
            [10, 25, 50, 100],
        ],

        language: {
            processing:
                '<i class="fas fa-spinner fa-spin"></i> Loading logs...',
            emptyTable: "No application logs found.",
            zeroRecords: "No matching log records found.",
            search: "",
            searchPlaceholder: "Search log messages...",
        },

        drawCallback: function () {
            $('[data-toggle="tooltip"]').tooltip();
        },
    });
});
