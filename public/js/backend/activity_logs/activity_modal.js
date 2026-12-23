/**
 * =========================================================
 * ACTIVITY LOGS - DETAILS MODAL
 * Handles activity details, JSON copy and deletion.
 * =========================================================
 */

$(function () {
    "use strict";

    let currentJSON = "";

    const modal = $("#propertyModal");
    const propertiesViewer = $("#modalProperties");
    const changeHighlight = $("#changeHighlight");
    const deleteForm = $("#deleteForm");

    if (!modal.length) {
        return;
    }

    /**
     * Escape HTML to prevent property values from
     * being interpreted as HTML markup.
     */
    function escapeHTML(value) {
        return String(value)
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    /**
     * Format property data safely.
     */
    function formatJSON(value) {
        try {
            return JSON.stringify(value, null, 4);
        } catch (error) {
            return String(value);
        }
    }

    /**
     * Create old/new property section.
     */
    function createPropertyColumn(title, properties, type) {
        const colorClass = type === "old" ? "text-danger" : "text-success";

        const safeJSON = escapeHTML(JSON.stringify(properties, null, 2));

        return `
            <div class="col-md-6 activity-change-column">
                <h6 class="${colorClass}">
                    <i class="fas ${type === "old" ? "fa-minus-circle" : "fa-plus-circle"} mr-1"></i>
                    ${title}
                </h6>

                <pre>${safeJSON}</pre>
            </div>
        `;
    }

    /**
     * Display old and new properties.
     */
    function renderChanges(properties) {
        const hasOld = Object.prototype.hasOwnProperty.call(properties, "old");

        const hasAttributes = Object.prototype.hasOwnProperty.call(
            properties,
            "attributes",
        );

        if (!hasOld && !hasAttributes) {
            changeHighlight.html(`
                <div class="alert alert-light border mb-0">
                    <i class="fas fa-info-circle mr-1 text-muted"></i>
                    No change data available for this activity.
                </div>
            `);

            return;
        }

        let html = '<div class="row">';

        if (hasOld) {
            html += createPropertyColumn("Old Values", properties.old, "old");
        }

        if (hasAttributes) {
            html += createPropertyColumn(
                "New Values",
                properties.attributes,
                "new",
            );
        }

        html += "</div>";

        changeHighlight.html(html);
    }

    /**
     * Load activity details into modal.
     */
    modal.on("show.bs.modal", function (event) {
        const button = $(event.relatedTarget);

        let properties = button.data("properties");
        const id = button.data("id");

        // Handle JSON strings if the button data is not parsed.
        if (typeof properties === "string") {
            try {
                properties = JSON.parse(properties);
            } catch (error) {
                properties = {};
            }
        }

        if (
            !properties ||
            typeof properties !== "object" ||
            Array.isArray(properties)
        ) {
            properties = {};
        }

        currentJSON = formatJSON(properties);

        propertiesViewer.text(currentJSON);

        renderChanges(properties);

        // Set delete URL
        const deleteUrl = $("#dataTables").data("delete-url");

        if (deleteUrl && id !== undefined && id !== null) {
            deleteForm.attr(
                "action",
                deleteUrl.replace(":id", encodeURIComponent(id)),
            );
        } else {
            deleteForm.removeAttr("action");
        }
    });

    /**
     * Clear modal data after closing.
     */
    modal.on("hidden.bs.modal", function () {
        currentJSON = "";

        propertiesViewer.empty();
        changeHighlight.empty();

        deleteForm.removeAttr("action");
    });

    /**
     * Copy JSON properties.
     */
    $("#copyJsonBtn").on("click", async function () {
        if (!currentJSON) {
            return;
        }

        const button = $(this);
        const originalHTML = button.html();

        try {
            await navigator.clipboard.writeText(currentJSON);

            button.html(`
                <i class="fas fa-check mr-1"></i>
                Copied
            `);
        } catch (error) {
            // Fallback for browsers where Clipboard API is unavailable.
            const textarea = $("<textarea>")
                .val(currentJSON)
                .css({
                    position: "fixed",
                    opacity: 0,
                })
                .appendTo("body");

            textarea[0].select();

            try {
                document.execCommand("copy");

                button.html(`
                    <i class="fas fa-check mr-1"></i>
                    Copied
                `);
            } catch (copyError) {
                alert("Unable to copy JSON. Please copy it manually.");
            }

            textarea.remove();
        }

        setTimeout(function () {
            button.html(originalHTML);
        }, 1500);
    });

    /**
     * Confirm log deletion.
     */
    deleteForm.on("submit", function (event) {
        if (!confirm("Are you sure you want to delete this activity log?")) {
            event.preventDefault();
            return false;
        }

        return true;
    });
});
