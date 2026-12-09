(function () {
    "use strict";

    window.initMeetingTodayEffects = function () {
        const cards = document.querySelectorAll(".meeting-stat-card");

        cards.forEach(function (card, index) {
            card.style.opacity = "0";
            card.style.transform = "translateY(12px)";

            requestAnimationFrame(function () {
                setTimeout(function () {
                    card.style.transition =
                        "opacity .35s ease, transform .35s ease";

                    card.style.opacity = "1";
                    card.style.transform = "translateY(0)";
                }, index * 90);
            });
        });

        document.querySelectorAll(".meeting-today-row").forEach(function (row) {
            row.addEventListener("mouseenter", function () {
                row.classList.add("meeting-row-active");
            });

            row.addEventListener("mouseleave", function () {
                row.classList.remove("meeting-row-active");
            });
        });
    };
})();
