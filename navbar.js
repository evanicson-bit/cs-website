/* =========================================================
   BZU NAVBAR COMPONENT
========================================================= */

(function () {

    'use strict';

    const navbar = document.getElementById('bzu-navbar');

    if (!navbar) return;

    const mobileToggle = document.getElementById('bzuNavbarToggle');

    const navbarMenu = document.getElementById('bzuNavbarMenu');

    const dropdowns = navbar.querySelectorAll('.bzu-dropdown');

    /* =====================================================
       MOBILE MENU TOGGLE
    ===================================================== */

    mobileToggle?.addEventListener('click', function () {

        navbarMenu.classList.toggle('active');

        const expanded =
            mobileToggle.getAttribute('aria-expanded') === 'true';

        mobileToggle.setAttribute(
            'aria-expanded',
            !expanded
        );

    });

    /* =====================================================
       DROPDOWNS
    ===================================================== */

    dropdowns.forEach((dropdown) => {

        const toggle =
            dropdown.querySelector('.bzu-dropdown-toggle');

        toggle.addEventListener('click', function (e) {

            e.preventDefault();
            e.stopPropagation();

            const isOpen =
                dropdown.classList.contains('open');

            /* Close all dropdowns */
            dropdowns.forEach((item) => {
                item.classList.remove('open');
            });

            /* Open current */
            if (!isOpen) {
                dropdown.classList.add('open');
            }

        });

    });

    /* =====================================================
       DESKTOP HOVER SUPPORT
    ===================================================== */

    if (window.innerWidth > 991) {

        dropdowns.forEach((dropdown) => {

            dropdown.addEventListener('mouseenter', function () {
                dropdown.classList.add('open');
            });

            dropdown.addEventListener('mouseleave', function () {
                dropdown.classList.remove('open');
            });

        });

    }

    /* =====================================================
       CLOSE ON OUTSIDE CLICK
    ===================================================== */

    document.addEventListener('click', function (e) {

        if (!navbar.contains(e.target)) {

            dropdowns.forEach((dropdown) => {
                dropdown.classList.remove('open');
            });

        }

    });

    /* =====================================================
       CLOSE MOBILE MENU ON LINK CLICK
    ===================================================== */

    const navLinks =
        navbar.querySelectorAll('.bzu-dropdown-menu a, .bzu-nav-link');

    navLinks.forEach((link) => {

        link.addEventListener('click', function () {

            if (window.innerWidth <= 991) {

                navbarMenu.classList.remove('active');

                dropdowns.forEach((dropdown) => {
                    dropdown.classList.remove('open');
                });

            }

        });

    });

})();