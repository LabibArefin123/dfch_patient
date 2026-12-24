(function ($) {
    "use strict";

    $(function () {
        const tableElement = $("#systemProblemTable");
        const config = window.systemProblemConfig || {};

        if (!tableElement.length) return;

        if (!config.indexUrl) {
            console.error("System Problems: indexUrl is missing.");
            showTableError("The table URL is not configured.");
            return;
        }

        // Prevent duplicate DataTable initialization.
        if ($.fn.DataTable.isDataTable("#systemProblemTable")) {
            tableElement.DataTable().destroy();
            tableElement.find("tbody").empty();
        }

        const table = tableElement.DataTable({
            processing: false,
            serverSide: true,
            searching: true,
            ordering: true,
            paging: true,
            info: true,
            autoWidth: false,
            responsive: true,
            deferRender: true,
            searchDelay: 400,
            pageLength: 10,
            lengthMenu: [
                [10, 25, 50, 100],
                [10, 25, 50, 100],
            ],
            order: [[8, "desc"]],

            ajax: {
                url: config.indexUrl,
                type: "GET",
                dataType: "json",
                timeout: 30000,

                data: function (request) {
                    // Keep DataTables' draw, start, length, search and order values.
                    request._system_problem_table = 1;
                },

                dataSrc: function (response) {
                    if (!response || typeof response !== "object") {
                        showTableError(
                            "The server returned an invalid response.",
                        );
                        return [];
                    }

                    if (!Array.isArray(response.data)) {
                        console.error(
                            "Unexpected DataTables response:",
                            response,
                        );
                        showTableError(
                            response.message ||
                                "The server response does not contain a valid data list.",
                        );
                        return [];
                    }

                    hideTableError();
                    return response.data;
                },

                error: function (xhr, textStatus, errorThrown) {
                    let message = "Unable to load system problems.";

                    if (textStatus === "timeout") {
                        message = "The request timed out. Please try again.";
                    } else if (xhr.status === 401) {
                        message =
                            "Your session has expired. Please log in again.";
                    } else if (xhr.status === 403) {
                        message =
                            "You do not have permission to view these records.";
                    } else if (xhr.status === 404) {
                        message = "The System Problems endpoint was not found.";
                    } else if (xhr.status >= 500) {
                        message =
                            "A server error occurred while loading the records.";
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    } else if (xhr.responseText) {
                        console.error(
                            "System Problems AJAX response:",
                            xhr.responseText,
                        );
                    }

                    console.error("System Problems DataTable error:", {
                        status: xhr.status,
                        textStatus: textStatus,
                        error: errorThrown,
                    });

                    showTableError(message);
                },
            },

            columns: [
                {
                    data: "DT_RowIndex",
                    name: "DT_RowIndex",
                    orderable: false,
                    searchable: false,
                    className: "text-center",
                },
                {
                    data: "problem_uid",
                    name: "problem_uid",
                    defaultContent: "N/A",
                },
                {
                    data: "problem_title",
                    name: "problem_title",
                    defaultContent: "Untitled",
                },
                {
                    data: "status",
                    name: "status",
                    defaultContent: "N/A",
                    className: "text-center",
                },
                {
                    data: "status_email",
                    name: "status_email",
                    defaultContent: "N/A",
                    className: "text-center",
                },
                {
                    data: "remarks",
                    name: "remarks",
                    defaultContent: "N/A",
                },
                {
                    data: "notify",
                    name: "notify",
                    orderable: false,
                    searchable: false,
                    className: "text-center",
                },
                {
                    data: "problem_file",
                    name: "problem_file",
                    orderable: false,
                    searchable: false,
                    className: "text-center",
                },
                {
                    data: "created_at",
                    name: "created_at",
                    defaultContent: "N/A",
                },
                {
                    data: "action",
                    name: "action",
                    orderable: false,
                    searchable: false,
                    className: "text-center",
                },
            ],

            language: {
                processing: `
                    <div class="system-table-loading">
                        <span class="spinner-border spinner-border-sm"></span>
                        <span>Loading system problems...</span>
                    </div>
                `,
                emptyTable: "No system problems have been reported yet.",
                zeroRecords: "No matching system problems found.",
                search: "",
                searchPlaceholder: "Search problems...",
                lengthMenu: "Show _MENU_ records",
                info: "Showing _START_ to _END_ of _TOTAL_ problems",
                infoEmpty: "No problems available",
                infoFiltered: "(filtered from _MAX_ total records)",
                paginate: {
                    previous: '<i class="fas fa-chevron-left"></i>',
                    next: '<i class="fas fa-chevron-right"></i>',
                },
            },

            drawCallback: function () {
                hideTableError();

                if (typeof bootstrap !== "undefined" && bootstrap.Tooltip) {
                    document
                        .querySelectorAll(
                            '#systemProblemTable [data-bs-toggle="tooltip"]',
                        )
                        .forEach(function (element) {
                            bootstrap.Tooltip.getOrCreateInstance(element);
                        });
                }
            },

            initComplete: function () {
                const wrapper = $("#systemProblemTable_wrapper");

                wrapper
                    .find(".dataTables_filter input")
                    .addClass("form-control form-control-sm");

                wrapper
                    .find(".dataTables_length select")
                    .addClass("form-control form-control-sm");

                wrapper
                    .find(".dataTables_filter label")
                    .contents()
                    .filter(function () {
                        return this.nodeType === 3;
                    })
                    .remove();

                // Hide stale errors when a successful first response arrives.
                hideTableError();
            },
        });

        // Catch DataTables errors that do not reach the AJAX error callback.
        table.on("error.dt", function (event, settings, techNote, message) {
            console.error("DataTables warning:", message);
            showTableError(
                "There was a problem displaying the table. Check the server response.",
            );
        });

        // Optional refresh event for use by other scripts.
        $(document).on("system-problems:refresh", function () {
            table.ajax.reload(null, false);
        });

        function showTableError(message) {
            const toast = $("#dtErrorToast");
            const messageElement = $("#dtErrorMessage");

            if (messageElement.length) {
                messageElement.text(message);
            }

            if (toast.length) {
                toast.addClass("show").attr("aria-hidden", "false");
            } else {
                console.error(message);
            }
        }

        function hideTableError() {
            const toast = $("#dtErrorToast");

            toast.removeClass("show").attr("aria-hidden", "true");
        }
    });
})(jQuery);
