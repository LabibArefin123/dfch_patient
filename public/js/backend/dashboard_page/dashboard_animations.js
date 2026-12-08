/**
 * Entrance and count-up motion. Respects reduced-motion preferences.
 */
(function () {
    "use strict";

    function animateCount(element) {
        var target = Number(element.getAttribute("data-count"));
        if (!Number.isFinite(target)) return;

        var duration = 1000;
        var start = null;
        function frame(timestamp) {
            if (!start) start = timestamp;
            var progress = Math.min((timestamp - start) / duration, 1);
            var eased = 1 - Math.pow(1 - progress, 4);
            element.textContent = Math.round(target * eased).toLocaleString();
            if (progress < 1) window.requestAnimationFrame(frame);
        }
        window.requestAnimationFrame(frame);
    }

    function init() {
        var items = document.querySelectorAll("#dfDashboard .df-reveal");
        var reduceMotion = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;

        if (reduceMotion || !("IntersectionObserver" in window)) {
            items.forEach(function (item) { item.classList.add("is-visible"); });
        } else {
            var observer = new IntersectionObserver(function (entries, currentObserver) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add("is-visible");
                    entry.target.querySelectorAll("[data-count]").forEach(animateCount);
                    currentObserver.unobserve(entry.target);
                });
            }, { threshold: 0.12, rootMargin: "0px 0px -35px 0px" });

            items.forEach(function (item, index) {
                item.style.transitionDelay = Math.min(index % 4, 3) * 75 + "ms";
                observer.observe(item);
            });
        }

        if (reduceMotion) {
            document.querySelectorAll("#dfDashboard [data-count]").forEach(function (item) {
                var value = Number(item.getAttribute("data-count"));
                if (Number.isFinite(value)) item.textContent = value.toLocaleString();
            });
        }
    }

    window.DFDashboardAnimations = { init: init };
})();
