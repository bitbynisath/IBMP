<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', config('app.name', 'Laravel'))</title>

        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/brand/favicon-32.png') }}">
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/brand/apple-touch-icon.png') }}">

        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Tabler Icons -->
        <link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.47.0/dist/tabler-icons.min.css" rel="stylesheet">
        <!-- DataTables (Bootstrap 5 styling) -->
        <link href="https://cdn.datatables.net/1.13.11/css/dataTables.bootstrap5.min.css" rel="stylesheet">
        <!-- Google Font -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
        <!-- IBMP loaders, feedback and page transitions -->
        <link href="{{ asset('css/ibmp-motion.css') }}" rel="stylesheet">
        @include('layouts.partials.motion-head')

        <style>
            /* ==========================================================
               1. Design tokens (Seafoam, same values as welcome.blade.php)
               ========================================================== */
            :root {
                --ibmp-bg: #FFFFFF;
                --ibmp-surface: #EAF6F2;
                --ibmp-tint: #D9EFE8;
                --ibmp-text: #1E2B28;
                --ibmp-body: #5C6F6A;
                --ibmp-faint: #8AA19B;
                --ibmp-line: #D6E9E3;
                --ibmp-line-soft: #E4F1EC;
                --ibmp-accent: #2A7F6F;
                --ibmp-accent-hover: #236B5E;
                --ibmp-dark: #1E4A42;

                /* Task status dots */
                --ibmp-status-pending: #8AA19B;
                --ibmp-status-progress: #C98A2B;
                --ibmp-status-done: #2A7F6F;

                /* One-off values used on the dashboard */
                --ibmp-on-dark-muted: #9CC7BB;            /* labels on --ibmp-dark */
                --ibmp-on-dark-overlay: rgba(255, 255, 255, .12);
                --ibmp-dashed: #B9D3CB;                   /* dashed "Add task" border */
                --ibmp-ring: rgba(42, 127, 111, .15);     /* form focus ring */

                --sidebar-width: 272px;
                --ibmp-tab-radius: 18px;
                --ibmp-sans: 'Poppins', system-ui, -apple-system, 'Segoe UI', sans-serif;
            }

            /* ==========================================================
               2. Base + Bootstrap remaps
               ========================================================== */
            body {
                --bs-body-font-family: var(--ibmp-sans);
                --bs-body-color: var(--ibmp-text);
                --bs-body-bg: var(--ibmp-bg);
                --bs-secondary-color: var(--ibmp-body);
                --bs-border-color: var(--ibmp-line);
                --bs-primary-rgb: 42, 127, 111;
                --bs-link-color-rgb: 42, 127, 111;
                --bs-link-hover-color-rgb: 35, 107, 94;
                --bs-focus-ring-color: var(--ibmp-ring);

                color: var(--ibmp-text);
                background-color: var(--ibmp-bg);
                font-family: var(--ibmp-sans);
                font-size: .925rem;
                -webkit-font-smoothing: antialiased;
            }

            * { scrollbar-width: thin; scrollbar-color: var(--ibmp-line) transparent; }
            ::-webkit-scrollbar { width: 8px; height: 8px; }
            ::-webkit-scrollbar-thumb { background-color: var(--ibmp-line); border-radius: 999px; }
            ::-webkit-scrollbar-track { background: transparent; }

            h1, h2, h3, h4, h5, h6 { color: var(--ibmp-text); font-weight: 600; letter-spacing: -.01em; }

            a { color: var(--ibmp-accent); }
            a:hover { color: var(--ibmp-accent-hover); }

            :focus-visible { outline: 2px solid var(--ibmp-accent); outline-offset: 2px; }

            /* Buttons */
            .btn { border-radius: 10px; font-weight: 500; font-size: .875rem; white-space: nowrap; }

            .btn-primary {
                --bs-btn-color: var(--ibmp-bg);
                --bs-btn-bg: var(--ibmp-accent);
                --bs-btn-border-color: var(--ibmp-accent);
                --bs-btn-hover-color: var(--ibmp-bg);
                --bs-btn-hover-bg: var(--ibmp-accent-hover);
                --bs-btn-hover-border-color: var(--ibmp-accent-hover);
                --bs-btn-active-color: var(--ibmp-bg);
                --bs-btn-active-bg: var(--ibmp-accent-hover);
                --bs-btn-active-border-color: var(--ibmp-accent-hover);
                --bs-btn-disabled-color: var(--ibmp-bg);
                --bs-btn-disabled-bg: var(--ibmp-accent);
                --bs-btn-disabled-border-color: var(--ibmp-accent);
                --bs-btn-focus-shadow-rgb: 42, 127, 111;
            }

            .btn-outline-secondary {
                --bs-btn-color: var(--ibmp-body);
                --bs-btn-border-color: var(--ibmp-line);
                --bs-btn-hover-color: var(--ibmp-text);
                --bs-btn-hover-bg: var(--ibmp-surface);
                --bs-btn-hover-border-color: var(--ibmp-line);
                --bs-btn-active-color: var(--ibmp-text);
                --bs-btn-active-bg: var(--ibmp-surface);
                --bs-btn-active-border-color: var(--ibmp-line);
            }

            .btn-link { --bs-btn-color: var(--ibmp-accent); --bs-btn-hover-color: var(--ibmp-accent-hover); }

            /* Forms */
            .form-control, .form-select {
                border-color: var(--ibmp-line);
                border-radius: 10px;
                padding: .55rem .85rem;
                font-size: .9rem;
            }
            .form-select { padding-right: 2.25rem; } /* room for Bootstrap's arrow */
            .form-control::placeholder { color: var(--ibmp-faint); }
            .form-control:focus, .form-select:focus {
                border-color: var(--ibmp-accent);
                box-shadow: 0 0 0 3px var(--ibmp-ring);
            }
            .form-label { font-weight: 500; font-size: .85rem; color: var(--ibmp-body); margin-bottom: .4rem; }
            .form-check-input:focus { border-color: var(--ibmp-accent); box-shadow: 0 0 0 3px var(--ibmp-ring); }
            .form-check-input:checked { background-color: var(--ibmp-accent); border-color: var(--ibmp-accent); }

            /* Cards, tables, badges, pagination, dropdowns, modals */
            .card { border: 1px solid var(--ibmp-line); border-radius: 1rem; box-shadow: none; }
            .card-header { background-color: transparent; border-bottom: 1px solid var(--ibmp-line); font-weight: 600; }

            .badge { font-weight: 500; padding: .4em .7em; }

            .table { font-size: .875rem; --bs-table-border-color: var(--ibmp-line-soft); }
            .table thead th {
                text-transform: uppercase;
                font-size: .72rem;
                letter-spacing: .04em;
                color: var(--ibmp-faint);
                font-weight: 500;
                border-bottom: 1px solid var(--ibmp-line);
            }
            .table tbody tr:hover > * { --bs-table-bg-state: var(--ibmp-surface); }

            .page-link { color: var(--ibmp-accent); border-color: var(--ibmp-line); }
            .page-link:focus { box-shadow: 0 0 0 3px var(--ibmp-ring); }
            .page-item.active .page-link,
            .active > .page-link { color: var(--ibmp-bg); background-color: var(--ibmp-accent); border-color: var(--ibmp-accent); }

            .dropdown-menu { border: 1px solid var(--ibmp-line); border-radius: 12px; box-shadow: none; padding: .4rem; }
            .dropdown-item { font-size: .875rem; padding: .5rem .75rem; border-radius: 8px; color: var(--ibmp-text); }
            .dropdown-item:hover, .dropdown-item:focus { background-color: var(--ibmp-surface); color: var(--ibmp-text); }
            .dropdown-item:active { background-color: var(--ibmp-accent); color: var(--ibmp-bg); }
            .dropdown-divider { border-color: var(--ibmp-line-soft); }

            .modal-content { border: 0; border-radius: 1rem; }
            .modal-header, .modal-footer { border-color: var(--ibmp-line-soft); }

            /* Task status pill with dot (dashboard + tasks table) */
            .status-tag {
                display: inline-flex;
                align-items: center;
                gap: .4rem;
                flex-shrink: 0;
                padding: .3rem .7rem;
                border-radius: 999px;
                color: var(--ibmp-body);
                background: var(--ibmp-surface);
                font-size: .75rem;
                font-weight: 500;
                white-space: nowrap;
            }
            .status-dot { width: 7px; height: 7px; flex-shrink: 0; border-radius: 50%; background: var(--ibmp-status-pending); }
            .status-dot.status-in_progress { background: var(--ibmp-status-progress); }
            .status-dot.status-completed { background: var(--ibmp-status-done); }

            /* SweetAlert2 confirm button (unless a page sets its own color) */
            .swal2-styled.swal2-confirm { background-color: var(--ibmp-accent); }

            /* ==========================================================
               3. Sidebar (desktop and mobile offcanvas share the partial)
               ========================================================== */
            .sidebar {
                width: var(--sidebar-width);
                height: 100vh;
                position: sticky;
                top: 0;
                flex-shrink: 0;
                flex-direction: column;
                background-color: var(--ibmp-surface);
            }

            .offcanvas.sidebar-offcanvas {
                --bs-offcanvas-width: var(--sidebar-width);
                background-color: var(--ibmp-surface);
            }

            .sidebar-brand {
                display: flex;
                align-items: center;
                gap: .65rem;
                padding: 1.5rem 1.5rem 1.25rem;
                color: var(--ibmp-text);
                font-size: 1.1rem;
                font-weight: 600;
                letter-spacing: -.02em;
                text-decoration: none;
            }
            .sidebar-brand:hover { color: var(--ibmp-text); }

            .sidebar-brand-logo { height: 34px; width: auto; flex-shrink: 0; }
            .sidebar-brand-text { min-width: 0; display: flex; flex-direction: column; line-height: 1.2; }
            .sidebar-brand-name { color: var(--ibmp-text); }
            .sidebar-brand-caption {
                color: var(--ibmp-faint);
                font-size: .68rem;
                font-weight: 400;
                letter-spacing: 0;
                white-space: nowrap;
            }

            /* Search menu (filter) */
            .sidebar-search { position: relative; margin: 0 1rem .5rem; }
            .sidebar-search > .ti-search {
                position: absolute;
                top: 50%;
                left: .7rem;
                color: var(--ibmp-faint);
                font-size: .9rem;
                transform: translateY(-50%);
                pointer-events: none;
            }
            .sidebar-search-input {
                width: 100%;
                padding: .45rem 3rem .45rem 2rem;
                border: 1px solid var(--ibmp-line);
                border-radius: 10px;
                color: var(--ibmp-text);
                background: var(--ibmp-bg);
                font-size: .8rem;
            }
            .sidebar-search-input::placeholder { color: var(--ibmp-faint); }
            .sidebar-search-input:focus { border-color: var(--ibmp-accent); outline: 0; box-shadow: 0 0 0 3px var(--ibmp-ring); }
            .sidebar-kbd {
                position: absolute;
                top: 50%;
                right: .5rem;
                padding: .1rem .35rem;
                border: 1px solid var(--ibmp-line);
                border-radius: 6px;
                color: var(--ibmp-faint);
                background: var(--ibmp-surface);
                font-family: var(--ibmp-sans);
                font-size: .6rem;
                line-height: 1.4;
                transform: translateY(-50%);
                pointer-events: none;
            }
            .sidebar-search-input:not(:placeholder-shown) ~ .sidebar-kbd,
            .sidebar-offcanvas .sidebar-kbd { display: none; }

            /* Scrolling menu area. No right padding: the active tab must touch the
               sidebar's right edge. direction:rtl puts the thin scrollbar on the left,
               so it never sits between the tab and the white main area. */
            .sidebar-scroll {
                flex: 1 1 auto;
                min-height: 0;
                overflow-x: hidden;
                overflow-y: auto;
                padding: .25rem 0 1rem 1rem;
                direction: rtl;
            }
            .sidebar-scroll > * { direction: ltr; }

            .nav-list, .nav-children { margin: 0; padding: 0; list-style: none; }
            .nav-entry { margin-bottom: 2px; }

            /* Section titles (collapse buttons) */
            .nav-section-toggle {
                width: calc(100% - .75rem);
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin: .7rem 0 .2rem;
                padding: .3rem 10px;
                border: 0;
                border-radius: 6px;
                color: var(--ibmp-faint);
                background: transparent;
                font-size: .6rem;
                font-weight: 500;
                letter-spacing: .08em;
                text-transform: uppercase;
            }
            .nav-section:first-child .nav-section-toggle { margin-top: 0; }
            .nav-section-toggle:hover { color: var(--ibmp-body); }
            .nav-section-toggle .ti { font-size: .8rem; transition: transform .35s ease; }
            .nav-section-toggle[aria-expanded="false"] .ti,
            .sidebar-link.is-parent[aria-expanded="false"] .sidebar-chevron { transform: rotate(-90deg); }

            /* Accordion panels (sections and parents): CSS grid-rows technique, no JS
               height measuring. Closed panels also get the `inert` attribute. */
            .nav-group {
                display: grid;
                grid-template-rows: 0fr;
                opacity: 0;
                transition: grid-template-rows .35s ease, opacity .3s ease;
            }
            .nav-group.is-open { grid-template-rows: 1fr; opacity: 1; }
            .nav-group > .nav-group-inner { min-height: 0; overflow: hidden; }
            .nav-group.is-open > .nav-group-inner { overflow: visible; } /* curved-tab corners aren't clipped */

            @media (prefers-reduced-motion: reduce) {
                .nav-group,
                .nav-section-toggle .ti,
                .sidebar-chevron { transition: none; }
            }

            /* Items */
            .sidebar-link {
                --tab-r: 14px;
                position: relative;
                width: calc(100% - .75rem);
                display: flex;
                align-items: center;
                gap: .65rem;
                margin: 0;
                padding: 7px 10px;
                border: 0;
                border-radius: 10px;
                color: var(--ibmp-body);
                background: transparent;
                font-size: .85rem;
                font-weight: 400;
                line-height: 1.45;
                text-align: left;
                text-decoration: none;
                transition: color .2s ease;
            }
            .sidebar-link > .ti:first-child { flex-shrink: 0; font-size: 1.1rem; }
            .sidebar-link-label { flex: 1; min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
            .sidebar-link:hover { color: var(--ibmp-text); }
            .sidebar-link:focus-visible { outline: 2px solid var(--ibmp-accent); outline-offset: -2px; }
            .sidebar-chevron { flex-shrink: 0; color: var(--ibmp-faint); font-size: .85rem; transition: transform .35s ease; }

            /* Children: guide line on the left, slightly smaller text */
            .nav-children { margin: 2px 0 4px 19px; padding-left: .55rem; border-left: 1.5px solid var(--ibmp-line); }
            .sidebar-link.is-child { --tab-r: 12px; padding: 6px 10px; font-size: .8rem; }

            /* Upcoming ("Soon") items: muted, not interactive */
            .sidebar-link.is-upcoming { opacity: .55; cursor: default; }
            .sidebar-link.is-upcoming:hover { color: var(--ibmp-body); }
            .sidebar-soon {
                flex-shrink: 0;
                padding: .05rem .4rem;
                border: 1px solid var(--ibmp-line);
                border-radius: 999px;
                color: var(--ibmp-body);
                background: var(--ibmp-bg);
                font-size: .58rem;
                font-weight: 500;
                line-height: 1.5;
            }

            /* Badge (e.g. open tasks) */
            .sidebar-badge {
                flex-shrink: 0;
                min-width: 1.3rem;
                padding: .05rem .4rem;
                border-radius: 999px;
                color: var(--ibmp-bg);
                background: var(--ibmp-accent);
                font-size: .65rem;
                font-weight: 600;
                line-height: 1.5;
                text-align: center;
            }

            /* Active item = curved tab joined to the white main area.
               The radial-gradients are the only gradients allowed. */
            .sidebar-link.active {
                width: 100%;
                border-radius: var(--tab-r) 0 0 var(--tab-r);
                color: var(--ibmp-text);
                background-color: var(--ibmp-bg);
                font-weight: 500;
            }
            .sidebar-link.active > .ti:first-child { color: var(--ibmp-accent); }

            .sidebar-link.active::before,
            .sidebar-link.active::after {
                position: absolute;
                right: 0;
                width: var(--tab-r);
                height: var(--tab-r);
                content: '';
                pointer-events: none;
            }
            .sidebar-link.active::before {
                top: calc(var(--tab-r) * -1);
                background: radial-gradient(circle at 0 0, transparent calc(var(--tab-r) - .5px), var(--ibmp-bg) var(--tab-r));
            }
            .sidebar-link.active::after {
                bottom: calc(var(--tab-r) * -1);
                background: radial-gradient(circle at 0 100%, transparent calc(var(--tab-r) - .5px), var(--ibmp-bg) var(--tab-r));
            }

            .nav-empty { margin: 1rem .75rem 0 0; color: var(--ibmp-faint); font-size: .8rem; text-align: center; }

            /* User block at the bottom */
            .sidebar-user {
                margin: 0 1rem;
                padding: .9rem 0 1.25rem;
                border-top: 1px solid var(--ibmp-line);
            }

            .sidebar-user-toggle {
                width: 100%;
                display: flex;
                align-items: center;
                gap: .7rem;
                padding: .45rem;
                border: 0;
                border-radius: 12px;
                color: var(--ibmp-text);
                background: transparent;
                text-align: left;
            }

            .sidebar-user-toggle:hover,
            .sidebar-user-toggle[aria-expanded="true"] { background: var(--ibmp-tint); }

            .sidebar-avatar {
                width: 36px;
                height: 36px;
                display: grid;
                place-items: center;
                flex-shrink: 0;
                border-radius: 50%;
                color: var(--ibmp-accent);
                background: var(--ibmp-bg);
                font-size: .9rem;
                font-weight: 600;
            }

            .sidebar-user-meta { min-width: 0; display: flex; flex-direction: column; line-height: 1.3; }
            .sidebar-user-name { overflow: hidden; font-size: .85rem; font-weight: 500; text-overflow: ellipsis; white-space: nowrap; }
            .sidebar-user-role { color: var(--ibmp-faint); font-size: .72rem; }
            .sidebar-user-toggle .ti-selector { margin-left: auto; color: var(--ibmp-faint); }

            /* ==========================================================
               4. Top bar
               ========================================================== */
            .topbar {
                min-height: 72px;
                background-color: var(--ibmp-bg);
            }

            .topbar-date {
                display: inline-flex;
                align-items: center;
                gap: .5rem;
                padding: .5rem .95rem;
                border-radius: 999px;
                color: var(--ibmp-body);
                background: var(--ibmp-surface);
                font-size: .82rem;
                white-space: nowrap;
            }

            .topbar-date i { color: var(--ibmp-accent); font-size: 1rem; }

            .btn-icon {
                width: 40px;
                height: 40px;
                display: inline-grid;
                place-items: center;
                padding: 0;
                font-size: 1.2rem;
            }

            /* ==========================================================
               5. Motion
               ========================================================== */
            @media (prefers-reduced-motion: reduce) {
                *, *::before, *::after {
                    transition: none !important;
                    animation: none !important;
                    scroll-behavior: auto !important;
                }
            }
        </style>

        @stack('styles')
    </head>
    <body>
        <div class="d-flex align-items-stretch">
            <!-- Desktop Sidebar -->
            <nav class="sidebar d-none d-lg-flex" aria-label="Main navigation">
                @include('layouts.partials.sidebar-nav', ['navId' => 'nav-desktop'])
            </nav>

            <!-- Mobile Offcanvas Sidebar -->
            <div class="offcanvas offcanvas-start sidebar-offcanvas d-lg-none" tabindex="-1" id="mobileSidebar" aria-label="Main navigation">
                <div class="offcanvas-header justify-content-end py-2">
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body d-flex flex-column p-0">
                    @include('layouts.partials.sidebar-nav', ['navId' => 'nav-mobile'])
                </div>
            </div>

            <!-- Main -->
            <div class="flex-grow-1 min-vh-100 d-flex flex-column" style="min-width: 0;">
                @include('layouts.navigation')

                <main class="px-3 px-lg-4 pb-4 pt-2 flex-grow-1" data-vt-page>
                    @yield('content')
                </main>
            </div>
        </div>

        <!-- jQuery -->
        <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
        <!-- jQuery Validation -->
        <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
        <!-- Bootstrap JS Bundle (includes Popper) -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- DataTables -->
        <script src="https://cdn.datatables.net/1.13.11/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.11/js/dataTables.bootstrap5.min.js"></script>
        <!-- SweetAlert2 -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <!-- window.IBMP: button loader, toasts, row effects, counters -->
        <script src="{{ asset('js/ibmp-motion.js') }}"></script>

        <script>
            /* Sidebar navigation: accordion sections/parents, client-side
               "Search menu" filter, Ctrl/Cmd+K, offcanvas close. */
            (function () {
                function isOpen(toggle) { return toggle.getAttribute('aria-expanded') === 'true'; }

                // Open/close the .nav-group a toggle controls. Closed groups are inert,
                // so keyboard users can't tab into hidden links.
                function setOpen(toggle, open) {
                    var panel = toggle && document.getElementById(toggle.getAttribute('aria-controls'));
                    if (!panel) return;

                    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                    panel.classList.toggle('is-open', open);
                    panel.inert = !open;
                }

                // Accordion: close every toggle in the same scope, then open the clicked
                // one unless it was already open (so all-closed is allowed).
                function accordion(toggle, siblings) {
                    var wasOpen = isOpen(toggle);
                    siblings.forEach(function (t) { setOpen(t, false); });
                    if (!wasOpen) setOpen(toggle, true);
                }

                var roots = Array.prototype.slice.call(document.querySelectorAll('[data-nav-root]'));
                if (!roots.length) return;

                roots.forEach(function (root) {
                    var active = root.querySelector('.sidebar-link.active');
                    if (active && root.offsetParent !== null) active.scrollIntoView({ block: 'nearest' });
                });

                document.addEventListener('click', function (e) {
                    var sectionToggle = e.target.closest('[data-nav-toggle]');
                    if (sectionToggle) {
                        var root = sectionToggle.closest('[data-nav-root]');

                        // While the filter has text, sections toggle on their own.
                        if (root._navSnapshot) {
                            setOpen(sectionToggle, !isOpen(sectionToggle));
                        } else {
                            accordion(sectionToggle, root.querySelectorAll('[data-nav-toggle]'));
                        }
                        return;
                    }

                    var groupToggle = e.target.closest('[data-nav-group-toggle]');
                    if (groupToggle) {
                        var list = groupToggle.closest('.nav-list');

                        if (list.closest('[data-nav-root]')._navSnapshot) {
                            setOpen(groupToggle, !isOpen(groupToggle));
                        } else {
                            // Only one parent's children open at a time within a section.
                            accordion(groupToggle, list.querySelectorAll('[data-nav-group-toggle]'));
                        }
                        return;
                    }

                    // Close the mobile offcanvas after following a link.
                    var link = e.target.closest('.sidebar-offcanvas a.sidebar-link');
                    if (link && window.bootstrap) {
                        var offcanvas = bootstrap.Offcanvas.getInstance(link.closest('.offcanvas'));
                        if (offcanvas) offcanvas.hide();
                    }
                });

                /* ---------- Search menu filter ---------- */
                function snapshot(root) {
                    root._navSnapshot = Array.prototype.map.call(root.querySelectorAll('[aria-controls]'), function (t) {
                        return [t, isOpen(t)];
                    });
                }

                function restore(root) {
                    (root._navSnapshot || []).forEach(function (pair) { setOpen(pair[0], pair[1]); });
                    root._navSnapshot = null;
                }

                function filterMenu(root, query) {
                    var q = query.trim().toLowerCase();
                    var empty = root.querySelector('[data-nav-empty]');
                    var status = root.querySelector('[data-nav-status]');

                    if (!q) {
                        root.querySelectorAll('[data-nav-item], [data-nav-section]').forEach(function (el) { el.hidden = false; });
                        empty.hidden = true;
                        status.textContent = '';
                        restore(root);
                        return;
                    }

                    if (!root._navSnapshot) snapshot(root);

                    var total = 0;

                    root.querySelectorAll('[data-nav-section]').forEach(function (section) {
                        var sectionHits = 0;

                        section.querySelectorAll('.nav-list > [data-nav-item]').forEach(function (li) {
                            var selfMatch = li.getAttribute('data-label').indexOf(q) !== -1;
                            var children = li.querySelectorAll('.nav-children > [data-nav-item]');
                            var childHits = 0;

                            children.forEach(function (child) {
                                var match = child.getAttribute('data-label').indexOf(q) !== -1;
                                child.hidden = !(selfMatch || match);
                                if (match) childHits++;
                            });

                            var visible = selfMatch || childHits > 0;
                            li.hidden = !visible;

                            if (children.length) {
                                setOpen(li.querySelector('[data-nav-group-toggle]'), childHits > 0);
                            }

                            if (visible) {
                                sectionHits++;
                                total += childHits || 1;
                            }
                        });

                        section.hidden = sectionHits === 0;
                        // Filter active: show every matching section, ignoring the accordion.
                        if (sectionHits) setOpen(section.querySelector('[data-nav-toggle]'), true);
                    });

                    empty.hidden = total > 0;
                    status.textContent = total ? total + (total === 1 ? ' match' : ' matches') : 'No matches';
                }

                document.querySelectorAll('[data-nav-search]').forEach(function (input) {
                    var root = input.closest('.sidebar, .sidebar-offcanvas').querySelector('[data-nav-root]');

                    input.addEventListener('input', function () { filterMenu(root, input.value); });

                    input.addEventListener('keydown', function (e) {
                        if (e.key === 'Escape' && input.value) {
                            e.preventDefault();
                            e.stopPropagation(); // don't also close the offcanvas
                            input.value = '';
                            filterMenu(root, '');
                        }
                    });
                });

                // Show the right shortcut hint on Apple devices.
                if (/Mac|iPhone|iPad/.test(navigator.platform || navigator.userAgent)) {
                    document.querySelectorAll('[data-nav-kbd]').forEach(function (kbd) { kbd.textContent = '⌘K'; });
                }

                // Ctrl+K / Cmd+K focuses "Search menu" (opens the offcanvas on small screens).
                document.addEventListener('keydown', function (e) {
                    if (!(e.ctrlKey || e.metaKey) || e.altKey || e.shiftKey || e.key.toLowerCase() !== 'k') return;
                    e.preventDefault();

                    var desktopInput = document.querySelector('.sidebar [data-nav-search]');
                    if (desktopInput && desktopInput.offsetParent !== null) {
                        desktopInput.focus();
                        desktopInput.select();
                        return;
                    }

                    var offcanvasEl = document.getElementById('mobileSidebar');
                    var mobileInput = offcanvasEl && offcanvasEl.querySelector('[data-nav-search]');
                    if (!mobileInput || !window.bootstrap) return;

                    if (offcanvasEl.classList.contains('show')) {
                        mobileInput.focus();
                        return;
                    }

                    offcanvasEl.addEventListener('shown.bs.offcanvas', function () { mobileInput.focus(); }, { once: true });
                    bootstrap.Offcanvas.getOrCreateInstance(offcanvasEl).show();
                });
            })();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            if ($.validator && !$.validator.methods.pattern) {
                $.validator.addMethod('pattern', function(value, element, param) {
                    if (this.optional(element)) {
                        return true;
                    }
                    if (typeof param === 'string') {
                        param = new RegExp('^(?:' + param + ')$');
                    }
                    return param.test(value);
                }, 'Invalid format.');
            }

            $(document).on('hide.bs.modal', '.modal', function() {
                $(this).find(':focus').trigger('blur');
            });
        </script>

        @yield('scripts')
    </body>
</html>
