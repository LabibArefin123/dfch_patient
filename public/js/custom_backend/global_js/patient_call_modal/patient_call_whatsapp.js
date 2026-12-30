/**
 * Patient WhatsApp Handler
 * Prepares a reusable WhatsApp destination.
 */

(function ($, window, document) {
    "use strict";

    window.preparePatientWhatsApp = function (phone) {
        const $button = $("#confirmWhatsapp");

        const cleanPhone = String(phone || "").replace(/\D/g, "");

        if (!cleanPhone) {
            $button
                .attr("href", "#")
                .addClass("disabled")
                .attr("aria-disabled", "true");

            return;
        }

        $button
            .attr("href", "https://wa.me/" + cleanPhone)
            .removeClass("disabled")
            .removeAttr("aria-disabled");
    };

    $(document).on("click", "#confirmWhatsapp.disabled", function (event) {
        event.preventDefault();
    });
})(jQuery, window, document);
