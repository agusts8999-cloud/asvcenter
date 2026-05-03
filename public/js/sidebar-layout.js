(function () {
    'use strict';

    var STORAGE_COLLAPSED = 'asvcenter_sidebar_collapsed';
    var mqDesktop = window.matchMedia('(min-width: 769px)');

    function shell() {
        return document.querySelector('.app-shell--sidebar');
    }

    function backdropEl() {
        return document.getElementById('app-sidebar-backdrop');
    }

    function drawerToggle() {
        return document.getElementById('sidebar-drawer-toggle');
    }

    function collapseToggle() {
        return document.getElementById('sidebar-collapse-toggle');
    }

    function isDrawerOpen() {
        var s = shell();
        return !!(s && s.classList.contains('sidebar-drawer-open'));
    }

    function setDrawerOpen(open) {
        var s = shell();
        var bd = backdropEl();
        var btn = drawerToggle();
        if (!s) {
            return;
        }
        s.classList.toggle('sidebar-drawer-open', open);
        document.body.classList.toggle('sidebar-drawer-open', open);
        if (bd) {
            bd.classList.toggle('is-visible', open);
            bd.setAttribute('aria-hidden', open ? 'false' : 'true');
        }
        if (btn) {
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            var openLabel = btn.getAttribute('data-label-open');
            var closeLabel = btn.getAttribute('data-label-close');
            if (openLabel && closeLabel) {
                btn.setAttribute('aria-label', open ? closeLabel : openLabel);
            }
        }
    }

    function syncCollapseAria() {
        var btn = collapseToggle();
        if (!btn) {
            return;
        }
        var collapsed = document.body.classList.contains('sidebar-collapsed');
        btn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
        var expand = btn.getAttribute('data-label-expand');
        var narrow = btn.getAttribute('data-label-narrow');
        if (expand && narrow) {
            btn.setAttribute('title', collapsed ? expand : narrow);
            btn.setAttribute('aria-label', collapsed ? expand : narrow);
        }
    }

    function applyCollapsedFromStorage() {
        if (!shell()) {
            return;
        }
        if (!mqDesktop.matches) {
            document.body.classList.remove('sidebar-collapsed');
            return;
        }
        try {
            if (window.localStorage.getItem(STORAGE_COLLAPSED) === '1') {
                document.body.classList.add('sidebar-collapsed');
            } else {
                document.body.classList.remove('sidebar-collapsed');
            }
        } catch (e) {
            /* ignore */
        }
        syncCollapseAria();
    }

    function toggleCollapsed() {
        if (!mqDesktop.matches || !shell()) {
            return;
        }
        document.body.classList.toggle('sidebar-collapsed');
        try {
            window.localStorage.setItem(
                STORAGE_COLLAPSED,
                document.body.classList.contains('sidebar-collapsed') ? '1' : '0'
            );
        } catch (e) {
            /* ignore */
        }
        syncCollapseAria();
    }

    function onResize() {
        if (mqDesktop.matches) {
            setDrawerOpen(false);
            applyCollapsedFromStorage();
        } else {
            document.body.classList.remove('sidebar-collapsed');
            syncCollapseAria();
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        if (!shell()) {
            return;
        }

        applyCollapsedFromStorage();

        var bd = backdropEl();
        if (bd) {
            bd.addEventListener('click', function () {
                setDrawerOpen(false);
            });
        }

        var drawerBtn = drawerToggle();
        if (drawerBtn) {
            drawerBtn.addEventListener('click', function () {
                setDrawerOpen(!isDrawerOpen());
            });
        }

        var colBtn = collapseToggle();
        if (colBtn) {
            colBtn.addEventListener('click', function () {
                toggleCollapsed();
            });
        }

        document.addEventListener('keydown', function (ev) {
            if (ev.key === 'Escape' && isDrawerOpen()) {
                setDrawerOpen(false);
                if (drawerBtn) {
                    drawerBtn.focus();
                }
            }
        });

        var nav = document.querySelector('.app-sidebar-nav');
        if (nav) {
            nav.addEventListener('click', function (ev) {
                if (!mqDesktop.matches && ev.target.closest('a')) {
                    setDrawerOpen(false);
                }
            });
        }

        if (typeof mqDesktop.addEventListener === 'function') {
            mqDesktop.addEventListener('change', onResize);
        } else if (typeof mqDesktop.addListener === 'function') {
            mqDesktop.addListener(onResize);
        }
    });
})();
