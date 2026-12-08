/*
|--------------------------------------------------------------------------
| PATIENT SUMMARY SEARCH
|--------------------------------------------------------------------------
*/

let patientSummarySearchRequest = null;
let patientSummarySearchInProgress = false;

/*
|--------------------------------------------------------------------------
| MAIN SEARCH
|--------------------------------------------------------------------------
*/

function patientSummarySearch() {
    if (patientSummarySearchInProgress) return;

    const input = $("#patientSummarySearch");
    const keyword = String(input.val() || "").trim();

    if (!keyword) return;

    if (patientChatClosedWarning()) return;

    // Close chat command
    if (keyword.toLowerCase() === "close") {
        input.val("");

        const chatCol = $("#patientSummaryChat").closest(".col-lg-5");
        const detailCol = $("#patientSummaryDetail").closest(
            ".col-lg-7, .col-lg-12",
        );

        chatCol.addClass("d-none");
        detailCol.removeClass("col-lg-7").addClass("col-lg-12");

        if (!$("#reopenChatBtn").length) {
            detailCol.css("position", "relative").append(`
                <button
                    id="reopenChatBtn"
                    class="btn btn-outline-primary btn-sm position-absolute"
                    style="top:15px;right:15px;z-index:999;border-radius:20px;">
                    <i class="fas fa-comments mr-1"></i>
                    Open Chat
                </button>
            `);
        }

        return;
    }

    if (patientSummaryIsFutureSearch(keyword)) {
        patientSummaryFutureWarning(function () {
            doPatientSummarySearch(keyword);
        });

        return;
    }

    doPatientSummarySearch(keyword);
}

/*
|--------------------------------------------------------------------------
| AJAX SEARCH
|--------------------------------------------------------------------------
*/

function doPatientSummarySearch(keyword) {
    if (patientSummarySearchInProgress) return;

    const searchUrl =
        window.patientRoutes?.summarySearch || window.patientSummarySearchUrl;

    if (!searchUrl) {
        console.error("Patient summary search URL is missing.");

        appendBotMessage(
            "Search configuration error. Please refresh the page and try again.",
        );

        return;
    }

    const csrfToken = $('meta[name="csrf-token"]').attr("content");

    if (!csrfToken) {
        console.error("CSRF token is missing.");

        appendBotMessage("Security token missing. Please refresh the page.");

        return;
    }

    patientSummarySearchInProgress = true;

    const searchButton = $("#patientSummarySearchBtn");

    searchButton.prop("disabled", true);

    resetPatientTabs();

    appendUserMessage(keyword);

    $("#patientSummarySearch").val("");

    patientSearching();

    patientSummarySearchRequest = $.ajax({
        url: searchUrl,
        method: "POST",
        dataType: "json",
        timeout: 30000,

        headers: {
            "X-CSRF-TOKEN": csrfToken,
            Accept: "application/json",
        },

        data: {
            search: keyword,
        },

        success: function (res) {
            if (!res || typeof res.status === "undefined") {
                console.error("Invalid patient search response:", res);

                appendBotMessage(
                    "The server returned an invalid response. Please try again.",
                );

                return;
            }

            if (!res.status) {
                appendBotMessage(`
                    <b>Patient not found.</b><br><br>
                    Please search using:
                    <br>• Patient Name
                    <br>• Patient Code
                    <br>• Phone Number
                    <br>• Date (15/07/2026)
                    <br>• Day & Month (15 August)
                    <br>• Today
                    <br>• Yesterday
                    <br>• Last 7 Days
                    <br>• Last 30 Days
                    <br>• This Month
                `);

                $("#patientSummaryAction").removeClass("d-none");
                $("#patientSearchResult").empty();
                $("#patientSummaryDetail").empty();

                return;
            }

            if (!Array.isArray(res.patients)) {
                console.error("Patient array missing:", res);

                appendBotMessage(
                    "Patient data could not be loaded. Please try again.",
                );

                return;
            }

            if (typeof appendDateSearchInfo === "function") {
                appendDateSearchInfo(res.patients, keyword);
            }

            renderPatientResults(res.patients);

            console.log("Patient search completed. Results:", res.count);
        },

        error: function (xhr, status, error) {
            console.error("Patient search request failed:", {
                status: xhr.status,
                textStatus: status,
                error: error,
            });

            let message =
                "Unable to complete the patient search. Please try again.";

            if (status === "timeout") {
                message = "Patient search took too long. Please try again.";
            } else if (xhr.status === 419) {
                message = "Your session has expired. Please refresh the page.";
            } else if (xhr.status === 401 || xhr.status === 403) {
                message = "You are not authorized to perform this search.";
            } else if (xhr.status === 422) {
                message = "Please enter a valid search keyword.";
            } else if (xhr.status >= 500) {
                message = "A server error occurred while searching patients.";
            }

            appendBotMessage(message);
        },

        complete: function () {
            // Always stop the loading indicator
            patientTypingDone();

            patientSummarySearchInProgress = false;
            patientSummarySearchRequest = null;

            searchButton.prop("disabled", false);
        },
    });
}

/*
|--------------------------------------------------------------------------
| REOPEN CHAT
|--------------------------------------------------------------------------
*/

$(document)
    .off("click.patientSummaryReopen", "#reopenChatBtn")
    .on("click.patientSummaryReopen", "#reopenChatBtn", function () {
        const chatCol = $("#patientSummaryChat").closest(".col-lg-5");

        const detailCol = $("#patientSummaryDetail").closest(
            ".col-lg-12, .col-lg-7",
        );

        chatCol.removeClass("d-none");

        detailCol.removeClass("col-lg-12").addClass("col-lg-7");

        $(this).remove();
    });
