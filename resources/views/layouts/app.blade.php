<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', config('app.name', 'Laravel'))</title>

        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Tabler Icons -->
        <link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.47.0/dist/tabler-icons.min.css" rel="stylesheet">
        <!-- DataTables (Bootstrap 5 styling) -->
        <link href="https://cdn.datatables.net/1.13.11/css/dataTables.bootstrap5.min.css" rel="stylesheet">
        <!-- Google Font -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

        <style>
            :root {
                --sidebar-width: 272px;
                --brand: #171717;
                --brand-dark: #000000;
                --brand-light: #f4f4f5;
                --ink: #18181b;
                --ink-muted: #71717a;
                --bg-body: #fafafa;
                --border-color: #e4e4e7;
                --shadow-sm: 0 1px 2px rgba(0, 0, 0, .03);
                --shadow-md: 0 6px 16px rgba(0, 0, 0, .06);
            }

            * {
                scrollbar-width: thin;
                scrollbar-color: #d7dae2 transparent;
            }

            ::-webkit-scrollbar { width: 8px; height: 8px; }
            ::-webkit-scrollbar-thumb { background-color: #d7dae2; border-radius: 999px; }
            ::-webkit-scrollbar-track { background: transparent; }

            body {
                background-color: var(--bg-body);
                color: var(--ink);
                font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
                font-size: .925rem;
            }

            h1, h2, h3, h4, h5, h6 { color: var(--ink); font-weight: 600; }

            a { color: var(--brand); }
            a:hover { color: var(--brand-dark); }

            /* Buttons */
            .btn { border-radius: .6rem; font-weight: 500; font-size: .875rem; }
            .btn-primary {
                --bs-btn-bg: var(--brand);
                --bs-btn-border-color: var(--brand);
                --bs-btn-hover-bg: var(--brand-dark);
                --bs-btn-hover-border-color: var(--brand-dark);
                --bs-btn-active-bg: var(--brand-dark);
                --bs-btn-active-border-color: var(--brand-dark);
                --bs-btn-disabled-bg: var(--brand);
                --bs-btn-disabled-border-color: var(--brand);
            }
            .btn-outline-secondary { --bs-btn-color: var(--ink-muted); --bs-btn-border-color: var(--border-color); }
            .btn-link { color: var(--brand); }

            /* Forms */
            .form-control, .form-select {
                border-color: var(--border-color);
                border-radius: .6rem;
                padding: .55rem .85rem;
                font-size: .9rem;
            }
            .form-control:focus, .form-select:focus {
                border-color: var(--brand);
                box-shadow: 0 0 0 .2rem rgba(0, 0, 0, .06);
            }
            .form-label { font-weight: 500; font-size: .85rem; color: var(--ink); margin-bottom: .4rem; }

            /* Cards */
            .card {
                border: 1px solid var(--border-color);
                border-radius: 1rem;
                box-shadow: var(--shadow-sm);
            }
            .card-header { background-color: transparent; border-bottom: 1px solid var(--border-color); font-weight: 600; }
            .stat-card { transition: transform .15s ease, box-shadow .15s ease; }
            .stat-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-md); }

            /* Sidebar */
            .sidebar {
                width: var(--sidebar-width);
                min-height: 100vh;
                position: sticky;
                top: 0;
                background-color: #ffffff;
                border-right: 1px solid var(--border-color);
                display: flex;
                flex-direction: column;
            }

            .sidebar-brand { display: flex; align-items: center; gap: .65rem; padding: 1.35rem 1.25rem; }
            .sidebar-brand-icon {
                width: 38px;
                height: 38px;
                border-radius: .65rem;
                background: var(--brand);
                display: flex;
                align-items: center;
                justify-content: center;
                color: #fff;
                font-size: 1.05rem;
                flex-shrink: 0;
            }

            .sidebar-section-label {
                text-transform: uppercase;
                font-size: .7rem;
                font-weight: 600;
                letter-spacing: .07em;
                color: #a2a8b8;
                padding: 0 .9rem;
                margin-bottom: .5rem;
            }

            .sidebar-link {
                color: var(--ink-muted);
                border-radius: .6rem;
                padding: .6rem .9rem;
                font-weight: 500;
                font-size: .875rem;
                display: flex;
                align-items: center;
                border-left: 3px solid transparent;
                transition: background-color .15s ease, color .15s ease;
            }
            .sidebar-link:hover { background-color: var(--brand-light); color: var(--brand); }
            .sidebar-link.active { background-color: var(--brand-light); color: var(--brand); border-left-color: var(--brand); font-weight: 600; }

            .sidebar-footer { margin-top: auto; padding: .9rem; border-top: 1px solid var(--border-color); }

            /* Topbar */
            .topbar { background-color: #ffffff; border-bottom: 1px solid var(--border-color); }

            /* Avatar */
            .avatar-circle {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 38px;
                height: 38px;
                border-radius: 50%;
                background: var(--brand);
                color: #fff;
                font-weight: 600;
                font-size: .9rem;
                flex-shrink: 0;
            }

            .stat-icon {
                width: 52px;
                height: 52px;
                border-radius: .85rem;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1.4rem;
            }

            /* Badges & tables */
            .badge { font-weight: 500; padding: .4em .7em; }
            .table { font-size: .875rem; }
            .table thead th {
                text-transform: uppercase;
                font-size: .72rem;
                letter-spacing: .04em;
                color: var(--ink-muted);
                font-weight: 600;
                border-bottom-width: 1px;
            }
            .table tbody tr:hover { background-color: #fafbff; }
            .page-link { color: var(--brand); border-color: var(--border-color); }
            .page-item.active .page-link { background-color: var(--brand); border-color: var(--brand); }

            .dropdown-menu { border: 1px solid var(--border-color); border-radius: .75rem; box-shadow: var(--shadow-md); padding: .5rem; }
            .dropdown-item { font-size: .875rem; padding: .5rem .75rem; border-radius: .5rem; }
            .dropdown-item:hover, .dropdown-item:focus { background-color: var(--brand-light); color: var(--brand); }
        </style>

        @stack('styles')
    </head>
    <body>
        <div class="d-flex align-items-stretch">
            <!-- Desktop Sidebar -->
            <nav class="sidebar d-none d-lg-flex">
                @include('layouts.partials.sidebar-nav')
            </nav>

            <!-- Mobile Offcanvas Sidebar -->
            <div class="offcanvas offcanvas-start bg-white d-lg-none" tabindex="-1" id="mobileSidebar">
                <div class="offcanvas-header justify-content-end py-2 border-bottom">
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body d-flex flex-column p-0">
                    @include('layouts.partials.sidebar-nav')
                </div>
            </div>

            <!-- Main -->
            <div class="flex-grow-1 min-vh-100 d-flex flex-column" style="min-width: 0;">
                @include('layouts.navigation')

                <main class="p-4 flex-grow-1">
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

        <script>
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
        </script>

        @yield('scripts')
    </body>
</html>
