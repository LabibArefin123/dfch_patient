(function ($) {
    "use strict";

    $(function () {
        const config = window.systemProblemShowConfig || {};

        $(document).on("click", "#remarksBtn", function () {
            if (!config.remarksUrl || !config.csrfToken) {
                Swal.fire(
                    "Configuration Error",
                    "Remarks configuration is missing.",
                    "error",
                );
                return;
            }

            let quillEditor = null;

            Swal.fire({
                title: "Add Problem Remarks",
                html: `
                    <div class="text-start">
                        <label for="remark_type" class="form-label fw-bold">
                            Remark Type
                        </label>

                        <select id="remark_type" class="form-control">
                            <option value="">Select an option</option>
                            <option value="solved">Problem Solved</option>
                            <option value="custom">Custom Message</option>
                        </select>

                        <div id="custom_remark_container" class="mt-3" style="display:none;">
                            <label class="form-label fw-bold">Custom Remark</label>
                            <div id="custom_remark_editor"
                                style="height:160px;background:#fff;text-align:left;"></div>
                        </div>
                    </div>
                `,
                width: 600,
                showCancelButton: true,
                confirmButtonText: "Save Remarks",
                cancelButtonText: "Cancel",
                confirmButtonColor: "#2868c7",
                focusConfirm: false,

                didOpen: function () {
                    const select = document.getElementById("remark_type");
                    const container = document.getElementById(
                        "custom_remark_container",
                    );

                    select.addEventListener("change", function () {
                        if (this.value === "custom") {
                            container.style.display = "block";

                            if (!quillEditor && typeof Quill !== "undefined") {
                                quillEditor = new Quill(
                                    "#custom_remark_editor",
                                    {
                                        theme: "snow",
                                        placeholder:
                                            "Write your remarks here...",
                                        modules: {
                                            toolbar: [
                                                [{ header: [1, 2, 3, false] }],
                                                ["bold", "italic", "underline"],
                                                [
                                                    { list: "ordered" },
                                                    { list: "bullet" },
                                                ],
                                                [{ align: [] }],
                                                ["link", "clean"],
                                            ],
                                        },
                                    },
                                );
                            }
                        } else {
                            container.style.display = "none";
                        }
                    });
                },

                preConfirm: function () {
                    const type = document.getElementById("remark_type").value;
                    let custom = "";

                    if (!type) {
                        Swal.showValidationMessage(
                            "Please select a remark type.",
                        );
                        return false;
                    }

                    if (type === "custom") {
                        custom = quillEditor
                            ? quillEditor.root.innerHTML.trim()
                            : "";

                        const plainText = quillEditor
                            ? quillEditor.getText().trim()
                            : "";

                        if (!plainText) {
                            Swal.showValidationMessage(
                                "Please write your custom remark.",
                            );
                            return false;
                        }
                    }

                    return { type, custom };
                },
            }).then(function (result) {
                if (!result.isConfirmed) return;

                Swal.fire({
                    title: "Saving remarks...",
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: function () {
                        Swal.showLoading();
                    },
                });

                $.ajax({
                    url: config.remarksUrl,
                    method: "POST",
                    dataType: "json",
                    data: {
                        _token: config.csrfToken,
                        type: result.value.type,
                        custom: result.value.custom,
                    },
                })
                    .done(function (response) {
                        Swal.fire({
                            icon: "success",
                            title: "Remarks Saved",
                            text:
                                response.message ||
                                "Remarks added successfully.",
                            confirmButtonColor: "#2868c7",
                        }).then(function () {
                            window.location.reload();
                        });
                    })
                    .fail(function (xhr) {
                        let message =
                            "Unable to save remarks. Please try again.";

                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }

                        Swal.fire("Save Failed", message, "error");
                    });
            });
        });
    });
})(jQuery);
