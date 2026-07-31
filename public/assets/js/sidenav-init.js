/**
 * Horizontal menu scroll — always required (do not skip on lean-asset pages).
 * Creates prev/next arrows and enables scrolling to hidden items (Log Out, etc.).
 */
(function () {
    if (typeof window.layoutHelpers !== 'undefined') {
        window.layoutHelpers.setAutoUpdate(true);
    }
})();

$(function () {
    $('#layout-sidenav').each(function () {
        if (typeof SideNav === 'undefined') {
            return;
        }
        new SideNav(this, {
            orientation: $(this).hasClass('sidenav-horizontal') ? 'horizontal' : 'vertical'
        });
    });

    $('body').on('click', '.layout-sidenav-toggle', function (e) {
        e.preventDefault();
        if (window.layoutHelpers) {
            window.layoutHelpers.toggleCollapsed();
            if (!window.layoutHelpers.isSmallScreen()) {
                try {
                    localStorage.setItem('layoutCollapsed', String(window.layoutHelpers.isCollapsed()));
                } catch (err) {}
            }
        }
    });

    if ($('html').attr('dir') === 'rtl') {
        $('#layout-navbar .dropdown-menu').toggleClass('dropdown-menu-right');
    }

    // Re-check arrow visibility after compact layout renders
    setTimeout(function () {
        $(window).trigger('resize');
    }, 200);
});
