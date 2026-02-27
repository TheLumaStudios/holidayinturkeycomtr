(function () {
    'use strict';

    var header    = document.getElementById('site-header');
    var toggle    = document.getElementById('nav-toggle');
    var mobile    = document.getElementById('nav-mobile');
    var closeBtn  = document.getElementById('nav-mobile-close');
    var THRESHOLD = 60;

    if (!header || !toggle || !mobile) return;

    // --- Sticky header ---
    function onScroll() {
        if (window.scrollY > THRESHOLD) {
            header.classList.add('is-scrolled');
        } else {
            header.classList.remove('is-scrolled');
        }
    }

    // --- Mobile menu open/close ---
    function openMenu() {
        mobile.classList.add('is-open');
        mobile.setAttribute('aria-hidden', 'false');
        toggle.setAttribute('aria-expanded', 'true');
        toggle.classList.add('is-active');
        document.body.style.overflow = 'hidden';
    }

    function closeMenu() {
        mobile.classList.remove('is-open');
        mobile.setAttribute('aria-hidden', 'true');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.classList.remove('is-active');
        document.body.style.overflow = '';
    }

    toggle.addEventListener('click', function () {
        if (mobile.classList.contains('is-open')) {
            closeMenu();
        } else {
            openMenu();
        }
    });

    if (closeBtn) {
        closeBtn.addEventListener('click', closeMenu);
    }

    // Close when a mobile nav link is clicked
    var mobileLinks = mobile.querySelectorAll('a');
    mobileLinks.forEach(function (link) {
        link.addEventListener('click', closeMenu);
    });

    // Close on Escape key
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && mobile.classList.contains('is-open')) {
            closeMenu();
        }
    });

    // Init
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
}());
