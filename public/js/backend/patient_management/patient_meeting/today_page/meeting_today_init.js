(function () {
    "use strict";

    function init() {
        if (typeof window.initMeetingTodayFilter === "function") {
            window.initMeetingTodayFilter();
        }

        if (typeof window.initMeetingTodayEffects === "function") {
            window.initMeetingTodayEffects();
        }
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", init);
    } else {
        init();
    }
})();
