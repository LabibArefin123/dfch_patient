/**
 * =========================================================
 * ACTIVITY LOGS - DATA TABLE
 * Handles server-side DataTable and filter actions.
 * =========================================================
 */

$(function () {
    "use strict";

    const tableElement = $("#dataTables");

    if (!tableElement.length) {
        return;
    }

    const tableUrl = tableElement.data("url");

    const table = tableElement.DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        pageLength: 25,
        order: [[7, "desc"]],

        ajax: {
            url: tableUrl,
            type: "GET",

            data: function (data) {
                data.user = $("#user").val();
                data.log_name = $("#log_name").val();
                data.from_date = $("#from_date").val();
                data.to_date = $("#to_date").val();
                data.description = $("#description").val();
                data.source = $("#source").val();
            },
        },

        columns: [
            {
                data: "DT_RowIndex",
                name: "DT_RowIndex",
                orderable: false,
                searchable: false,
            },
            {
                data: "user",
                name: "user",
            },
            {
                data: "log",
                name: "log_name",
            },
            {
                data: "description",
                name: "description",
            },
            {
                data: "model",
                name: "subject_type",
            },
            {
                data: "subject_id",
                name: "subject_id",
            },
            {
                data: "details",
                name: "details",
                orderable: false,
                searchable: false,
            },
            {
                data: "date",
                name: "created_at",
            },
        ],

        language: {
            processing: `
                <span class="spinner-border spinner-border-sm mr-2"></span>
                Loading activity records...
            `,
            emptyTable: "No activity records found.",
            zeroRecords: "No matching activity records found.",
        },
    });

    // Apply filters
    $("#filterBtn").on("click", function () {
        table.ajax.reload();
    });

    // Reset filters
    $("#resetFilterBtn").on("click", function () {
        $("#user").val("");
        $("#log_name").val("");
        $("#from_date").val("");
        $("#to_date").val("");
        $("#description").val("");
        $("#source").val("");

        table.ajax.reload();
    });

    // Apply filters when Enter is pressed in text fields
    $("#log_name, #description").on("keydown", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            table.ajax.reload();
        }
    });
});
