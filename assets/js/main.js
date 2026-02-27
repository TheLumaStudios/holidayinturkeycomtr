(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {

        // Highlight the active nav link based on which section is in view
        var sections  = document.querySelectorAll('section[id]');
        var navLinks  = document.querySelectorAll('.nav__link[href^="#"]');

        if (!sections.length || !navLinks.length) return;

        if (!('IntersectionObserver' in window)) return;

        var sectionObserver = new IntersectionObserver(
            function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        var activeId = entry.target.id;
                        navLinks.forEach(function (link) {
                            var href = link.getAttribute('href');
                            if (href === '#' + activeId) {
                                link.classList.add('is-active');
                            } else {
                                link.classList.remove('is-active');
                            }
                        });
                    }
                });
            },
            {
                threshold: 0.35
            }
        );

        sections.forEach(function (section) {
            sectionObserver.observe(section);
        });

    });
}());
