(function ($) {
    "use strict";

    $(function () {
        const config = window.systemProblemConfig || {};

        $(document).on("click", ".notify-btn", function (event) {
            event.preventDefault();

            const button = $(this);
            const problemId = button.data("id");

            if (!problemId || !config.notifyUrl || !config.csrfToken) {
                Swal.fire(
                    "Error",
                    "Notification configuration is missing.",
                    "error",
                );
                return;
            }

            Swal.fire({
                title: "Send Notification?",
                text: "Do you want to send an email notification for this problem?",
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Yes, Send",
                cancelButtonText: "Cancel",
                confirmButtonColor: "#198754",
            }).then(function (result) {
                if (!result.isConfirmed) return;

                const originalHtml = button.html();

                button
                    .prop("disabled", true)
                    .html('<i class="fas fa-spinner fa-spin"></i> Sending');

                $.ajax({
                    url: config.notifyUrl.replace(
                        "__ID__",
                        encodeURIComponent(problemId),
                    ),
                    type: "POST",
                    dataType: "json",
                    data: {
                        _token: config.csrfToken,
                    },
                })
                    .done(function (response) {
                        Swal.fire({
                            icon: "success",
                            title: "Notification Sent",
                            text:
                                response.message ||
                                "Email notification sent successfully.",
                            confirmButtonColor: "#198754",
                        });

                        $(document).trigger("system-problems:refresh");
                    })
                    .fail(function (xhr) {
                        let message = "Unable to send the notification.";

                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }

                        Swal.fire("Notification Failed", message, "error");
                    })
                    .always(function () {
                        button.prop("disabled", false).html(originalHtml);
                    });
            });
        });

        $(document).on("click", "#closeDtErrorToast", function () {
            $("#dtErrorToast").removeClass("show").attr("aria-hidden", "true");
        });
    });
})(jQuery);
