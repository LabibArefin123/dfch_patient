(function () {
    "use strict";

    window.initMeetingTodayFilter = function () {
        const form = document.getElementById("meetingTodayFilterForm");
        const search = document.getElementById("meetingSearch");
        const clear = document.getElementById("meetingSearchClear");
        const status = document.getElementById("meetingStatus");

        if (!form) return;

        function updateClearButton() {
            if (!search || !clear) return;

            clear.style.display = search.value.trim() ? "block" : "none";
        }

        if (search && clear) {
            updateClearButton();

            search.addEventListener("input", updateClearButton);

            clear.addEventListener("click", function () {
                search.value = "";
                updateClearButton();
                search.focus();
            });
        }

        if (status) {
            status.addEventListener("change", function () {
                form.submit();
            });
        }
    };
})();
