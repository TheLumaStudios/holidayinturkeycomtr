(function () {
    'use strict';

    // Intersection Observer: reveal [data-reveal] elements on scroll
    if (!('IntersectionObserver' in window)) {
        // Fallback for very old browsers: show everything immediately
        document.querySelectorAll('[data-reveal]').forEach(function (el) {
            el.classList.add('is-visible');
        });
        return;
    }

    var observer = new IntersectionObserver(
        function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    var el    = entry.target;
                    var delay = parseInt(el.getAttribute('data-reveal-delay') || '0', 10);

                    setTimeout(function () {
                        el.classList.add('is-visible');
                    }, delay);

                    observer.unobserve(el); // animate only once
                }
            });
        },
        {
            threshold: 0.1,
            rootMargin: '0px 0px -48px 0px'
        }
    );

    document.querySelectorAll('[data-reveal]').forEach(function (el) {
        observer.observe(el);
    });
}());
