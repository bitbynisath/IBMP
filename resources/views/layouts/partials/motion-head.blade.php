{{--
    Runs in <head>, before the first paint (used by layouts/app and layouts/guest):
    - html.ibmp-enter: dashboard entrance animations are allowed (JS on, motion OK,
      not a back/forward visit). Without it the real values simply show.
    - html[data-nav-slide]: this page was reached from the same sidebar section, so
      the active tab gets view-transition-name "nav-tab" and slides into place.
--}}
<script>
    (function () {
        var html = document.documentElement;

        try {
            var nav = performance.getEntriesByType('navigation')[0];
            var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (!reduce && !(nav && nav.type === 'back_forward')) html.classList.add('ibmp-enter');

            if (sessionStorage.getItem('ibmp.navSlide') === '1') {
                html.setAttribute('data-nav-slide', '');
                sessionStorage.removeItem('ibmp.navSlide');
            }
        } catch (e) { /* storage or performance API unavailable */ }

        // View-transition names exist only while a page transition runs:
        // data-vt-active names <main> ("page"); data-nav-slide names the sidebar tab.
        function clearNames() {
            html.removeAttribute('data-vt-active');
            html.removeAttribute('data-nav-slide');
        }

        // Old page, just before it is captured.
        window.addEventListener('pageswap', function (e) {
            if (e.viewTransition) html.setAttribute('data-vt-active', '');
        });

        // New page, before its first frame; un-name everything when done.
        window.addEventListener('pagereveal', function (e) {
            if (e.viewTransition) {
                html.setAttribute('data-vt-active', '');
                e.viewTransition.finished.then(clearNames, clearNames);
            } else {
                clearNames();
            }
        });

        // Coming back via the back/forward cache: never keep stale names.
        window.addEventListener('pageshow', function (e) {
            if (e.persisted) clearNames();
        });
    })();
</script>
