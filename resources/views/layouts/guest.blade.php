<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#EAF6F2">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/brand/favicon-32.png') }}">
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/brand/apple-touch-icon.png') }}">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.47.0/dist/tabler-icons.min.css" rel="stylesheet">
        <!-- IBMP loaders, feedback and page transitions -->
        <link href="{{ asset('css/ibmp-motion.css') }}" rel="stylesheet">
        @include('layouts.partials.motion-head')

        <style>
            /* ==========================================================
               1. Design tokens (same Seafoam palette as welcome.blade.php)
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
                --ibmp-danger: #B23B34;
                --ibmp-danger-line: #C0473F;
                --ibmp-ring: rgba(42, 127, 111, .15);
                --ibmp-danger-ring: rgba(192, 71, 63, .15);

                --ibmp-sans: 'Poppins', system-ui, -apple-system, 'Segoe UI', sans-serif;
                --ibmp-tab-radius: 14px;
                --ibmp-card-radius: 18px;
            }

            /* ==========================================================
               2. Page
               ========================================================== */
            .ibmp-auth {
                /* Point Bootstrap's own colors at the palette, inside the auth pages only */
                --bs-body-font-family: var(--ibmp-sans);
                --bs-body-color: var(--ibmp-text);
                --bs-secondary-color: var(--ibmp-body);
                --bs-link-color-rgb: 42, 127, 111;
                --bs-link-hover-color-rgb: 35, 107, 94;
                --bs-danger-rgb: 178, 59, 52;

                min-height: 100vh;
                display: flex;
                flex-direction: column;
                align-items: center;
                margin: 0;
                padding: 2.5rem 16px 1.5rem;
                color: var(--ibmp-text);
                background: var(--ibmp-surface);
                font-family: var(--ibmp-sans);
                -webkit-font-smoothing: antialiased;
            }

            .auth-main {
                width: 100%;
                max-width: 400px;
                flex: 1;
                display: flex;
                flex-direction: column;
                justify-content: center;
            }

            .auth-brand {
                display: inline-flex;
                flex-direction: column;
                align-items: center;
                align-self: center;
                margin-bottom: 1.75rem;
                text-align: center;
                text-decoration: none;
            }

            .auth-brand-logo { height: 56px; width: auto; margin-bottom: .6rem; }

            .auth-brand-name {
                color: var(--ibmp-text);
                font-size: 1.15rem;
                font-weight: 500;
                letter-spacing: -.02em;
                line-height: 1.2;
            }

            .auth-brand-caption {
                margin-top: .15rem;
                color: var(--ibmp-faint);
                font-size: .75rem;
                line-height: 1.3;
            }

            .auth-footer {
                margin-top: 2rem;
                color: var(--ibmp-faint);
                font-size: .8rem;
            }

            /* ==========================================================
               3. Curved tabs
               The first tab starts 32px in: the card's 18px corner plus
               the 14px inverted corner, so the join sits on a flat edge.
               The two radial-gradients are the only gradients allowed.
               ========================================================== */
            .auth-tabs {
                display: flex;
                gap: .25rem;
                padding-left: calc(var(--ibmp-card-radius) + var(--ibmp-tab-radius));
            }

            .auth-tab {
                position: relative;
                padding: .7rem 1.25rem;
                border-radius: var(--ibmp-tab-radius) var(--ibmp-tab-radius) 0 0;
                color: var(--ibmp-body);
                font-size: .9rem;
                font-weight: 500;
                line-height: 1.2;
                text-decoration: none;
                white-space: nowrap;
            }

            .auth-tab:hover { color: var(--ibmp-text); }

            .auth-tab[aria-current="page"] {
                color: var(--ibmp-text);
                background: var(--ibmp-bg);
            }

            .auth-tab[aria-current="page"]::before,
            .auth-tab[aria-current="page"]::after {
                position: absolute;
                bottom: 0;
                width: var(--ibmp-tab-radius);
                height: var(--ibmp-tab-radius);
                content: '';
                pointer-events: none;
            }

            .auth-tab[aria-current="page"]::before {
                left: calc(var(--ibmp-tab-radius) * -1);
                background: radial-gradient(circle at 0 0, transparent 13.5px, var(--ibmp-bg) 14px);
            }

            .auth-tab[aria-current="page"]::after {
                right: calc(var(--ibmp-tab-radius) * -1);
                background: radial-gradient(circle at 100% 0, transparent 13.5px, var(--ibmp-bg) 14px);
            }

            /* ==========================================================
               4. Card and headings
               ========================================================== */
            .auth-card {
                padding: 1.5rem;
                border-radius: var(--ibmp-card-radius);
                background: var(--ibmp-bg);
            }

            .ibmp-auth h1 {
                color: var(--ibmp-text);
                font-weight: 600;
                letter-spacing: -.02em;
            }

            .auth-title { margin: 0; font-size: 1.35rem; line-height: 1.25; }

            .auth-sub {
                margin: .3rem 0 1.4rem;
                color: var(--ibmp-body);
                font-size: .875rem;
            }

            /* ==========================================================
               5. Form fields
               ========================================================== */
            .ibmp-auth .form-label {
                margin-bottom: .35rem;
                color: var(--ibmp-body);
                font-size: .8rem;
                font-weight: 500;
            }

            .ibmp-auth .form-control {
                padding: .65rem .8rem;
                border: 1px solid var(--ibmp-line);
                border-radius: 10px;
                color: var(--ibmp-text);
                background-color: var(--ibmp-bg);
                font-size: .9rem;
            }

            .ibmp-auth .form-control::placeholder { color: var(--ibmp-faint); opacity: 1; }

            .ibmp-auth .form-control:focus {
                border-color: var(--ibmp-accent);
                outline: 0;
                box-shadow: 0 0 0 3px var(--ibmp-ring);
            }

            .ibmp-auth .form-control.has-error { border-color: var(--ibmp-danger-line); }
            .ibmp-auth .form-control.has-error:focus { box-shadow: 0 0 0 3px var(--ibmp-danger-ring); }

            .auth-help {
                margin-top: .4rem;
                color: var(--ibmp-faint);
                font-size: .75rem;
            }

            /* Two fields side by side (register passwords) */
            .auth-row {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: .75rem;
            }

            /* Errors from the input-error component (text-danger small) */
            .ibmp-auth .text-danger.small { margin-top: .4rem !important; font-size: .75rem; line-height: 1.4; }

            .ibmp-auth .text-danger.small > div {
                display: flex;
                align-items: flex-start;
                gap: .35rem;
            }

            .ibmp-auth .text-danger.small > div::before {
                flex-shrink: 0;
                content: '\ea05'; /* ti-alert-circle */
                font-family: 'tabler-icons';
                font-size: .9rem;
                line-height: 1.1;
            }

            /* Password field with show/hide button */
            .password-field { position: relative; }
            .password-field .form-control { padding-right: 2.75rem; }

            .password-toggle {
                position: absolute;
                top: 0;
                right: 0;
                width: 2.75rem;
                height: 100%;
                display: grid;
                place-items: center;
                padding: 0;
                border: 0;
                border-radius: 0 10px 10px 0;
                color: var(--ibmp-faint);
                background: transparent;
                font-size: 1.1rem;
            }

            .password-toggle:hover { color: var(--ibmp-text); }

            /* Checkbox */
            .ibmp-auth .form-check-label { color: var(--ibmp-body); font-size: .85rem; }
            .ibmp-auth .form-check-input { border-color: var(--ibmp-line); }
            .ibmp-auth .form-check-input:focus { border-color: var(--ibmp-accent); box-shadow: 0 0 0 3px var(--ibmp-ring); }
            .ibmp-auth .form-check-input:checked { border-color: var(--ibmp-accent); background-color: var(--ibmp-accent); }

            .auth-link {
                color: var(--ibmp-accent);
                font-size: .85rem;
                font-weight: 500;
                text-decoration: none;
                white-space: nowrap;
            }

            .auth-link:hover { color: var(--ibmp-accent-hover); }

            /* ==========================================================
               6. Buttons and status messages
               ========================================================== */
            .ibmp-auth .btn {
                padding: .7rem 1.1rem;
                border-radius: 10px;
                font-size: .9rem;
                font-weight: 500;
                white-space: nowrap;
            }

            .ibmp-auth .btn-primary {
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

            .ibmp-auth .btn-link {
                --bs-btn-color: var(--ibmp-accent);
                --bs-btn-hover-color: var(--ibmp-accent-hover);
                --bs-btn-active-color: var(--ibmp-accent-hover);
            }

            .ibmp-auth .alert-success {
                --bs-alert-color: var(--ibmp-accent);
                --bs-alert-bg: var(--ibmp-tint);
                --bs-alert-border-color: var(--ibmp-tint);
                border-radius: 10px;
                font-size: .85rem;
            }

            /* ==========================================================
               7. Focus
               ========================================================== */
            .ibmp-auth :focus-visible {
                outline: 2px solid var(--ibmp-accent);
                outline-offset: 2px;
            }

            /* Inputs already show the accent ring */
            .ibmp-auth .form-control:focus-visible { outline: 0; }

            .ibmp-auth .password-toggle:focus-visible { outline-offset: -4px; border-radius: 8px; }

            /* ==========================================================
               8. Responsive and motion
               ========================================================== */
            @media (max-width: 399.98px) {
                .auth-row { grid-template-columns: minmax(0, 1fr); gap: 1rem; }
                .auth-card { padding: 1.25rem; }
                .auth-tab { padding: .65rem 1rem; }
            }

            @media (prefers-reduced-motion: reduce) {
                *, *::before, *::after {
                    transition: none !important;
                    animation: none !important;
                }
            }
        </style>
    </head>
    <body class="ibmp-auth">
        <main class="auth-main">
            <a href="/" class="auth-brand" aria-label="IBMP home">
                <img src="{{ asset('images/brand/alpha-shield.png') }}" alt="Alpha Health Group" class="auth-brand-logo">
                <span class="auth-brand-name">IBMP</span>
                <span class="auth-brand-caption">Alpha Health Group</span>
            </a>

            @isset($tabs)
                <nav class="auth-tabs" aria-label="{{ __('Account') }}">
                    {{ $tabs }}
                </nav>
            @endisset

            <div class="auth-card">
                {{ $slot }}
            </div>
        </main>

        <footer class="auth-footer">IBMP · Developed for Alpha</footer>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            // Show/hide password: <button type="button" data-toggle-password="input-id">
            document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
                var input = document.getElementById(button.getAttribute('data-toggle-password'));
                var icon = button.querySelector('i');
                if (!input) return;

                button.addEventListener('click', function () {
                    var show = input.type === 'password';
                    input.type = show ? 'text' : 'password';
                    button.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
                    if (icon) icon.className = 'ti ' + (show ? 'ti-eye-off' : 'ti-eye');
                });
            });

        </script>
        <!-- window.IBMP: button loader (data-loading), page loader (data-page-loader) -->
        <script src="{{ asset('js/ibmp-motion.js') }}"></script>
    </body>
</html>
