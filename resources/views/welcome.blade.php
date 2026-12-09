<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#FFFFFF">
        <meta name="description" content="IBMP brings Alpha's business units, customers, campaigns, finance, and operations together in one platform.">

        <title>{{ config('app.name', 'IBMP') }} | Integrated Business Management Platform</title>

        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/brand/favicon-32.png') }}">
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/brand/apple-touch-icon.png') }}">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.47.0/dist/tabler-icons.min.css" rel="stylesheet">

        <style>
            /* ==========================================================
               1. Design tokens
               ========================================================== */
            :root {
                --ibmp-bg: #FFFFFF;           /* page background, header, cards */
                --ibmp-surface: #EAF6F2;      /* preview frame, focus strip, unit cards */
                --ibmp-tint: #D9EFE8;         /* small tags and pills */
                --ibmp-text: #1E2B28;         /* headings and main text */
                --ibmp-body: #5C6F6A;         /* paragraphs and descriptions */
                --ibmp-faint: #8AA19B;        /* small labels, nav links, footer text */
                --ibmp-line: #D6E9E3;         /* borders */
                --ibmp-line-soft: #E4F1EC;    /* light dividers */
                --ibmp-accent: #2A7F6F;       /* primary buttons, brand mark, links, focus ring */
                --ibmp-accent-hover: #236B5E; /* hover for primary buttons and links */
                --ibmp-dark: #1E4A42;         /* closing panel, unit icons */
                --ibmp-heading-soft: #7E958F; /* second line of the hero heading */
                --ibmp-on-dark: #CFE5DE;      /* paragraph text on --ibmp-dark */
                --ibmp-focus: rgba(42, 127, 111, .45); /* focus ring (accent at 45%) */

                --ibmp-sans: 'Poppins', system-ui, -apple-system, 'Segoe UI', sans-serif;
                --ibmp-serif: 'Instrument Serif', Georgia, 'Times New Roman', serif;
            }

            /* ==========================================================
               2. Base
               ========================================================== */
            *, *::before, *::after { box-sizing: border-box; }

            body {
                margin: 0;
                color: var(--ibmp-text);
                background: var(--ibmp-bg);
                font-family: var(--ibmp-sans);
                font-size: 1rem;
                font-weight: 400;
                line-height: 1.6;
                -webkit-font-smoothing: antialiased;
            }

            a { color: inherit; text-decoration: none; }
            a:hover { color: inherit; }

            h1, h2, h3 {
                margin: 0;
                color: var(--ibmp-text);
                font-family: var(--ibmp-sans);
                font-weight: 500;
                letter-spacing: -.02em;
                line-height: 1.06;
            }

            p { margin: 0; }

            section[id] { scroll-margin-top: 1.5rem; }

            /* Single accent words in Instrument Serif italic */
            .serif {
                font-family: var(--ibmp-serif);
                font-style: italic;
                font-weight: 400;
                letter-spacing: -.01em;
            }

            /* Small label, optionally preceded by a short rule */
            .label {
                display: inline-flex;
                align-items: center;
                gap: .75rem;
                color: var(--ibmp-accent);
                font-size: .8rem;
                font-weight: 500;
                letter-spacing: .02em;
            }

            .label-rule {
                width: 28px;
                height: 1px;
                background: var(--ibmp-accent);
            }

            .section { padding: clamp(4.5rem, 9vw, 8rem) 0; }

            /* ==========================================================
               3. Buttons
               ========================================================== */
            .btn-pill {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: .5rem;
                padding: .8rem 1.4rem;
                border: 1px solid var(--ibmp-accent);
                border-radius: 999px;
                color: var(--ibmp-bg);
                background: var(--ibmp-accent);
                font-size: .9rem;
                font-weight: 500;
                line-height: 1.2;
                white-space: nowrap;
            }

            .btn-pill:hover {
                border-color: var(--ibmp-accent-hover);
                color: var(--ibmp-bg);
                background: var(--ibmp-accent-hover);
            }

            .btn-pill-outline {
                border-color: var(--ibmp-line);
                color: var(--ibmp-text);
                background: var(--ibmp-bg);
            }

            .btn-pill-outline:hover {
                border-color: var(--ibmp-accent);
                color: var(--ibmp-accent);
                background: var(--ibmp-bg);
            }

            .btn-pill-sm { padding: .6rem 1.1rem; font-size: .85rem; }

            .btn-pill i { font-size: 1rem; }

            /* ==========================================================
               4. Header
               ========================================================== */
            .site-header {
                border-bottom: 1px solid var(--ibmp-line);
                background: var(--ibmp-bg);
            }

            .header-inner {
                min-height: 76px;
                display: grid;
                grid-template-columns: 1fr auto 1fr;
                align-items: center;
                gap: 1.5rem;
            }

            .brand {
                display: inline-flex;
                align-items: center;
                gap: .6rem;
                justify-self: start;
                font-weight: 600;
                letter-spacing: -.02em;
            }

            .brand-logo { height: 36px; width: auto; flex-shrink: 0; }
            .brand-text { display: flex; flex-direction: column; line-height: 1.2; }
            .brand-caption {
                color: var(--ibmp-faint);
                font-size: .7rem;
                font-weight: 400;
                letter-spacing: 0;
                white-space: nowrap;
            }

            /* Still used by the mini sidebar in the product preview */
            .brand-mark {
                width: 28px;
                height: 28px;
                display: grid;
                place-items: center;
                border-radius: 8px;
                color: var(--ibmp-bg);
                background: var(--ibmp-accent);
                font-size: .85rem;
                font-weight: 600;
                line-height: 1;
            }

            .site-nav {
                display: flex;
                align-items: center;
                gap: 2rem;
                font-size: .9rem;
                font-weight: 500;
            }

            .site-nav a { color: var(--ibmp-faint); white-space: nowrap; }
            .site-nav a:hover { color: var(--ibmp-accent); }

            .header-actions {
                display: flex;
                align-items: center;
                gap: 1.25rem;
                justify-self: end;
            }

            .link-login {
                padding: .5rem .15rem;
                color: var(--ibmp-text);
                font-size: .9rem;
                font-weight: 500;
                white-space: nowrap;
            }

            .link-login:hover { color: var(--ibmp-accent); }

            /* ==========================================================
               5. Hero
               ========================================================== */
            .hero { padding: clamp(3.5rem, 7vw, 6rem) 0 clamp(4rem, 8vw, 6.5rem); }

            .hero .label { margin-bottom: 2rem; }

            .hero-grid {
                display: grid;
                grid-template-columns: minmax(0, 1.4fr) minmax(0, 1fr);
                gap: 3rem;
                align-items: end;
            }

            .hero h1 {
                font-size: clamp(2.6rem, 6vw, 4.5rem);
                line-height: 1.04;
            }

            .hero-soft { color: var(--ibmp-heading-soft); }

            .hero-text {
                max-width: 460px;
                color: var(--ibmp-body);
                font-size: 1.05rem;
                line-height: 1.7;
            }

            .hero-actions {
                display: flex;
                flex-wrap: wrap;
                gap: .75rem;
                margin-top: 1.75rem;
            }

            /* ==========================================================
               6. Product preview
               ========================================================== */
            .preview { margin: 3rem 0 0; }

            .preview-frame {
                padding: clamp(1rem, 3.5vw, 2.75rem);
                border-radius: 24px;
                background: var(--ibmp-surface);
            }

            .preview-window {
                display: grid;
                grid-template-columns: 200px minmax(0, 1fr);
                overflow: hidden;
                border: 1px solid var(--ibmp-line);
                border-radius: 16px;
                background: var(--ibmp-bg);
            }

            /* Mini sidebar */
            .mini-sidebar {
                padding: 1.4rem 0 1.4rem .85rem;
                background: var(--ibmp-surface);
            }

            .mini-brand {
                display: flex;
                align-items: center;
                gap: .5rem;
                margin: 0 .85rem 1.6rem .4rem;
                font-size: .9rem;
                font-weight: 600;
            }

            .mini-brand .brand-mark { width: 22px; height: 22px; border-radius: 6px; font-size: .7rem; }

            .mini-nav { margin: 0; padding: 0; list-style: none; }

            .mini-link {
                display: flex;
                align-items: center;
                gap: .6rem;
                margin: 0 .85rem .15rem 0;
                padding: .6rem .8rem;
                border-radius: 10px;
                color: var(--ibmp-faint);
                font-size: .85rem;
                font-weight: 500;
            }

            .mini-link i { font-size: 1.05rem; }

            /* Reusable curved "tab" for an active sidebar item.
               The item turns white, loses its right gap, and two
               inverted corners join it to the white content area.
               The radial-gradients below are the only gradients allowed. */
            .ibmp-tab-active {
                position: relative;
                margin-right: 0;
                border-radius: 14px 0 0 14px;
                color: var(--ibmp-accent);
                background: var(--ibmp-bg);
            }

            .ibmp-tab-active::before,
            .ibmp-tab-active::after {
                position: absolute;
                right: 0;
                width: 14px;
                height: 14px;
                content: '';
                pointer-events: none;
            }

            .ibmp-tab-active::before {
                top: -14px;
                background: radial-gradient(circle at 0 0, transparent 13.5px, var(--ibmp-bg) 14px);
            }

            .ibmp-tab-active::after {
                bottom: -14px;
                background: radial-gradient(circle at 0 100%, transparent 13.5px, var(--ibmp-bg) 14px);
            }

            /* Main area */
            .preview-main { padding: clamp(1.25rem, 3vw, 2.25rem); }

            .preview-title {
                font-size: 1.15rem;
                font-weight: 600;
                letter-spacing: -.02em;
            }

            .preview-subtitle {
                margin-top: .2rem;
                color: var(--ibmp-body);
                font-size: .85rem;
            }

            .stat-strip {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                margin: 1.5rem 0 1.25rem;
                padding: 1.1rem 0;
                border-radius: 14px;
                background: var(--ibmp-surface);
            }

            .stat { padding: 0 1.25rem; }
            .stat + .stat { border-left: 1px solid var(--ibmp-line); }

            .stat dt {
                color: var(--ibmp-faint);
                font-size: .75rem;
                font-weight: 500;
            }

            .stat dd {
                margin: .25rem 0 0;
                font-size: clamp(1.35rem, 2.4vw, 1.75rem);
                font-weight: 500;
                letter-spacing: -.02em;
                line-height: 1.1;
            }

            .unit-rows { margin: 0; padding: 0; list-style: none; }

            .unit-row {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 1rem;
                padding: .95rem .15rem;
                border-top: 1px solid var(--ibmp-line);
            }

            .unit-row:last-child { border-bottom: 1px solid var(--ibmp-line); }

            .unit-row strong { display: block; font-size: .9rem; font-weight: 600; }
            .unit-row span { display: block; color: var(--ibmp-body); font-size: .8rem; }
            .unit-row i { color: var(--ibmp-accent); font-size: 1.1rem; }

            .preview-caption {
                display: flex;
                align-items: center;
                gap: .5rem;
                margin-top: 1.1rem;
                color: var(--ibmp-body);
                font-size: .85rem;
            }

            .preview-caption i { color: var(--ibmp-body); font-size: 1.05rem; }

            /* ==========================================================
               7. Focus strip
               ========================================================== */
            .focus-strip {
                padding: clamp(2.5rem, 5vw, 3.75rem) 0;
                border-top: 1px solid var(--ibmp-line);
                border-bottom: 1px solid var(--ibmp-line);
                background: var(--ibmp-surface);
            }

            .focus-line {
                margin-top: 1rem;
                color: var(--ibmp-faint);
                font-size: clamp(1.75rem, 4.6vw, 3.5rem);
                font-weight: 500;
                letter-spacing: -.02em;
                line-height: 1.1;
            }

            .focus-line .is-current { color: var(--ibmp-text); }

            /* ==========================================================
               8. Capabilities
               ========================================================== */
            .capabilities-grid {
                display: grid;
                grid-template-columns: minmax(0, 5fr) minmax(0, 7fr);
                gap: clamp(2.5rem, 6vw, 6rem);
                align-items: start;
            }

            .section-heading {
                margin-top: 1.1rem;
                font-size: clamp(2.1rem, 4vw, 3.25rem);
                line-height: 1.06;
            }

            .section-text {
                max-width: 440px;
                margin-top: 1.25rem;
                color: var(--ibmp-body);
                line-height: 1.7;
            }

            .cap-list { margin: 0; padding: 0; list-style: none; }

            .cap-row {
                display: grid;
                grid-template-columns: 3rem minmax(0, 1fr) minmax(0, 1.35fr);
                gap: 1.25rem;
                align-items: baseline;
                padding: 1.6rem 0;
                border-top: 1px solid var(--ibmp-line-soft);
            }

            .cap-row:last-child { border-bottom: 1px solid var(--ibmp-line-soft); }

            .cap-num {
                color: var(--ibmp-faint);
                font-size: .8rem;
                font-weight: 500;
                font-variant-numeric: tabular-nums;
            }

            .cap-row h3 { font-size: 1.1rem; font-weight: 600; letter-spacing: -.02em; line-height: 1.3; }

            .cap-row p { color: var(--ibmp-body); font-size: .92rem; line-height: 1.6; }

            /* ==========================================================
               9. Business units
               ========================================================== */
            .units-head {
                display: grid;
                grid-template-columns: minmax(0, 1.4fr) minmax(0, 1fr);
                gap: 3rem;
                align-items: end;
                margin-bottom: clamp(2.5rem, 5vw, 3.5rem);
            }

            .units-head .section-text { margin-top: 0; }

            .unit-grid {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 1rem;
            }

            .unit-tile {
                min-height: 280px;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                gap: 2.5rem;
                padding: 1.75rem;
                border-radius: 20px;
                background: var(--ibmp-surface);
            }

            .unit-top {
                display: flex;
                align-items: flex-start;
                justify-content: space-between;
                gap: 1rem;
            }

            .unit-meta {
                display: flex;
                align-items: baseline;
                gap: .75rem;
                color: var(--ibmp-accent);
                font-size: .78rem;
                font-weight: 500;
            }

            .unit-meta .cap-num { color: var(--ibmp-text); }

            .unit-icon { color: var(--ibmp-dark); font-size: 1.5rem; line-height: 1; }

            .unit-name {
                font-family: var(--ibmp-serif);
                font-size: clamp(2.25rem, 3.4vw, 2.75rem);
                font-style: italic;
                font-weight: 400;
                letter-spacing: -.01em;
                line-height: 1;
            }

            .unit-desc {
                margin-top: .75rem;
                color: var(--ibmp-body);
                font-size: .92rem;
                line-height: 1.6;
            }

            .unit-tile-future {
                border: 1px dashed var(--ibmp-line);
                background: var(--ibmp-bg);
            }

            .unit-tile-future .unit-name { color: var(--ibmp-faint); }

            .unit-lead {
                margin-top: .75rem;
                font-size: .92rem;
                font-weight: 500;
            }

            .unit-tile-future .unit-desc { margin-top: .2rem; }

            .pill-tag {
                padding: .3rem .7rem;
                border: 1px solid var(--ibmp-tint);
                border-radius: 999px;
                color: var(--ibmp-accent);
                background: var(--ibmp-tint);
                font-size: .75rem;
                font-weight: 500;
                white-space: nowrap;
            }

            /* ==========================================================
               10. Closing
               ========================================================== */
            .closing { padding: 0 0 clamp(4.5rem, 9vw, 8rem); }

            .closing-inner {
                display: grid;
                grid-template-columns: minmax(0, 1.4fr) minmax(0, 1fr);
                gap: 3rem;
                align-items: end;
                padding: clamp(2rem, 5vw, 3.5rem);
                border-radius: 24px;
                background: var(--ibmp-dark);
            }

            .closing h2 {
                color: var(--ibmp-bg);
                font-size: clamp(2.3rem, 5vw, 4rem);
                line-height: 1.04;
            }

            .closing-text {
                max-width: 440px;
                color: var(--ibmp-on-dark);
                line-height: 1.7;
            }

            .closing .btn-pill {
                margin-top: 1.5rem;
                border-color: var(--ibmp-bg);
                color: var(--ibmp-dark);
                background: var(--ibmp-bg);
            }

            .closing .btn-pill:hover {
                border-color: var(--ibmp-surface);
                color: var(--ibmp-dark);
                background: var(--ibmp-surface);
            }

            .closing :focus-visible { outline-color: var(--ibmp-on-dark); }

            /* ==========================================================
               11. Footer
               ========================================================== */
            .site-footer {
                padding: 1.5rem 0;
                border-top: 1px solid var(--ibmp-line);
                color: var(--ibmp-faint);
                background: var(--ibmp-bg);
                font-size: .82rem;
            }

            .footer-inner {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: .5rem 1rem;
            }

            .footer-brand { color: var(--ibmp-text); font-weight: 600; }
            /* ==========================================================
               12. Focus states
               ========================================================== */
            :focus-visible {
                outline: 3px solid var(--ibmp-focus);
                outline-offset: 3px;
            }

            /* ==========================================================
               13. Responsive
               ========================================================== */
            @media (max-width: 991.98px) {
                /* Poppins is wider: give the header nav room on tablets */
                .header-inner { grid-template-columns: auto 1fr auto; }
                .site-nav { justify-content: center; gap: 1.25rem; }

                .hero-grid,
                .capabilities-grid,
                .units-head,
                .closing-inner {
                    grid-template-columns: minmax(0, 1fr);
                    gap: 1.75rem;
                }

                .capabilities-grid { gap: 2.5rem; }

                .cap-row {
                    grid-template-columns: 3rem minmax(0, 1fr);
                    row-gap: .4rem;
                }

                .cap-row p { grid-column: 2; }

                .unit-grid { grid-template-columns: minmax(0, 1fr); }
                .unit-tile { min-height: 230px; }
            }

            @media (max-width: 767.98px) {
                .header-inner { min-height: 68px; grid-template-columns: auto auto; justify-content: space-between; }
                .site-nav { display: none; }
                .header-actions { gap: .9rem; }

                .preview-window { grid-template-columns: minmax(0, 1fr); }
                .mini-sidebar { display: none; }

                .footer-inner { align-items: flex-start; flex-direction: column; }
            }

            @media (max-width: 479.98px) {
                .stat-strip { grid-template-columns: minmax(0, 1fr); padding: .25rem 0; }
                .stat { padding: .85rem 1.1rem; }
                .stat + .stat { border-left: 0; border-top: 1px solid var(--ibmp-line); }
                .btn-pill-sm i { display: none; }
            }

            /* ==========================================================
               14. Motion
               ========================================================== */
            @media (prefers-reduced-motion: no-preference) {
                html { scroll-behavior: smooth; }
            }

            @media (prefers-reduced-motion: reduce) {
                html { scroll-behavior: auto; }
                *, *::before, *::after {
                    transition: none !important;
                    animation: none !important;
                }
            }
        </style>
    </head>
    <body id="top">
        {{-- 1. Header --}}
        <header class="site-header">
            <div class="container">
                <div class="header-inner">
                    <a class="brand" href="#top" aria-label="IBMP home">
                        <img src="{{ asset('images/brand/alpha-shield.png') }}" alt="Alpha Health Group" class="brand-logo">
                        <span class="brand-text">
                            <span>IBMP</span>
                            <span class="brand-caption">Alpha Health Group</span>
                        </span>
                    </a>

                    <nav class="site-nav" aria-label="Main navigation">
                        <a href="#platform">Platform</a>
                        <a href="#business-units">Business units</a>
                        <a href="#capabilities">Capabilities</a>
                    </nav>

                    <div class="header-actions">
                        @auth
                            <a class="btn-pill btn-pill-sm" href="{{ url('/dashboard') }}">
                                Open dashboard <i class="ti ti-arrow-up-right" aria-hidden="true"></i>
                            </a>
                        @else
                            @if (Route::has('login'))
                                <a class="link-login" href="{{ route('login') }}">Log in</a>
                            @endif
                            @if (Route::has('register'))
                                <a class="btn-pill btn-pill-sm" href="{{ route('register') }}">
                                    Get started <i class="ti ti-arrow-right" aria-hidden="true"></i>
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        </header>

        <main>
            {{-- 2. Hero + 3. Product preview --}}
            <section class="hero" id="platform">
                <div class="container">
                    <p class="label"><span class="label-rule" aria-hidden="true"></span>Built for Alpha</p>

                    <div class="hero-grid">
                        <h1>One organization.<br><span class="hero-soft">Complete <em class="serif">visibility.</em></span></h1>

                        <div>
                            <p class="hero-text">
                                Bring business units, customers, campaigns, finance, and day-to-day operations together in one connected management platform.
                            </p>
                            <div class="hero-actions">
                                @auth
                                    <a class="btn-pill" href="{{ url('/dashboard') }}">
                                        Open dashboard <i class="ti ti-arrow-right" aria-hidden="true"></i>
                                    </a>
                                @else
                                    @if (Route::has('login'))
                                        <a class="btn-pill" href="{{ route('login') }}">
                                            Sign in to IBMP <i class="ti ti-arrow-right" aria-hidden="true"></i>
                                        </a>
                                    @endif
                                @endauth
                                <a class="btn-pill btn-pill-outline" href="#capabilities">Explore the platform</a>
                            </div>
                        </div>
                    </div>

                    <figure class="preview" aria-label="Illustration of the IBMP workspace">
                        <div class="preview-frame">
                            <div class="preview-window">
                                <div class="mini-sidebar" aria-hidden="true">
                                    <div class="mini-brand"><span class="brand-mark">I</span> IBMP</div>
                                    <ul class="mini-nav">
                                        <li class="mini-link ibmp-tab-active"><i class="ti ti-layout-dashboard"></i> Overview</li>
                                        <li class="mini-link"><i class="ti ti-school"></i> Courses</li>
                                        <li class="mini-link"><i class="ti ti-heart-handshake"></i> Treatment</li>
                                        <li class="mini-link"><i class="ti ti-speakerphone"></i> Campaigns</li>
                                        <li class="mini-link"><i class="ti ti-wallet"></i> Finance</li>
                                    </ul>
                                </div>

                                <div class="preview-main">
                                    <p class="preview-title">Business overview</p>
                                    <p class="preview-subtitle">Connected teams. Clearer decisions.</p>

                                    {{-- Sample data: these figures are illustrative placeholders, not live metrics. --}}
                                    <dl class="stat-strip">
                                        <div class="stat"><dt>Open leads</dt><dd>184</dd></div>
                                        <div class="stat"><dt>Enrollments</dt><dd>62</dd></div>
                                        <div class="stat"><dt>Verified payments</dt><dd>91%</dd></div>
                                    </dl>

                                    <ul class="unit-rows">
                                        <li class="unit-row">
                                            <div>
                                                <strong>Courses</strong>
                                                <span>Learning and course operations</span>
                                            </div>
                                            <i class="ti ti-arrow-up-right" aria-hidden="true"></i>
                                        </li>
                                        <li class="unit-row">
                                            <div>
                                                <strong>Treatment</strong>
                                                <span>Care and treatment operations</span>
                                            </div>
                                            <i class="ti ti-arrow-up-right" aria-hidden="true"></i>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <figcaption class="preview-caption">
                            <i class="ti ti-circle-check" aria-hidden="true"></i>
                            One workspace for connected teams and workflows
                        </figcaption>
                    </figure>
                </div>
            </section>

            {{-- 4. Focus strip --}}
            <section class="focus-strip" aria-label="Platform focus areas">
                <div class="container">
                    <p class="label">A connected view of the business</p>
                    <p class="focus-line">
                        <span>Marketing</span> <span class="serif" aria-hidden="true">/</span> <span class="is-current">Customers</span> <span class="serif" aria-hidden="true">/</span> <span>Finance</span> <span class="serif" aria-hidden="true">/</span> <span>Operations</span>
                    </p>
                </div>
            </section>

            {{-- 5. Capabilities --}}
            <section class="section" id="capabilities">
                <div class="container">
                    <div class="capabilities-grid">
                        <div>
                            <p class="label">One platform, connected work</p>
                            <h2 class="section-heading">Made to bring the <em class="serif">moving parts</em> together.</h2>
                            <p class="section-text">
                                IBMP gives teams a shared foundation to manage their work, coordinate across departments, and give leadership a clearer view of operations.
                            </p>
                        </div>

                        <ol class="cap-list">
                            <li class="cap-row">
                                <span class="cap-num">01</span>
                                <h3>Marketing and campaigns</h3>
                                <p>Connect outreach with the inquiries and leads it generates.</p>
                            </li>
                            <li class="cap-row">
                                <span class="cap-num">02</span>
                                <h3>Customer journeys</h3>
                                <p>Keep customer information, inquiries, and sales workflows organized.</p>
                            </li>
                            <li class="cap-row">
                                <span class="cap-num">03</span>
                                <h3>Finance and budgets</h3>
                                <p>Bring budgets, payments, and verification into one workflow.</p>
                            </li>
                            <li class="cap-row">
                                <span class="cap-num">04</span>
                                <h3>People and performance</h3>
                                <p>Support employee operations and monitor day-to-day activity.</p>
                            </li>
                        </ol>
                    </div>
                </div>
            </section>

            {{-- 6. Business units --}}
            <section class="section pt-0" id="business-units">
                <div class="container">
                    <div class="units-head">
                        <div>
                            <p class="label">Designed for Alpha</p>
                            <h2 class="section-heading">Start with the business units that matter.</h2>
                        </div>
                        <p class="section-text">
                            A shared platform for distinct operations, with room to expand as Alpha grows.
                        </p>
                    </div>

                    <div class="unit-grid">
                        <article class="unit-tile">
                            <div class="unit-top">
                                <span class="unit-meta"><span class="cap-num">01</span> Initial business unit</span>
                                <i class="ti ti-school unit-icon" aria-hidden="true"></i>
                            </div>
                            <div>
                                <h3 class="unit-name">Courses</h3>
                                <p class="unit-desc">Connect course activity with customers, teams, and workflows.</p>
                            </div>
                        </article>

                        <article class="unit-tile">
                            <div class="unit-top">
                                <span class="unit-meta"><span class="cap-num">02</span> Initial business unit</span>
                                <i class="ti ti-heart-handshake unit-icon" aria-hidden="true"></i>
                            </div>
                            <div>
                                <h3 class="unit-name">Treatment</h3>
                                <p class="unit-desc">Bring treatment operations and customer information together.</p>
                            </div>
                        </article>

                        <article class="unit-tile unit-tile-future">
                            <div class="unit-top">
                                <span class="unit-meta"><span class="cap-num">03</span></span>
                                <span class="pill-tag">Future phase</span>
                            </div>
                            <div>
                                <h3 class="unit-name">Consultancy</h3>
                                <p class="unit-lead">Built with a path to grow.</p>
                                <p class="unit-desc">Consultancy management is planned for a future phase.</p>
                            </div>
                        </article>
                    </div>
                </div>
            </section>

            {{-- 7. Closing --}}
            <section class="closing" aria-labelledby="closing-heading">
                <div class="container">
                    <div class="closing-inner">
                        <h2 id="closing-heading">Bring your teams into <em class="serif">one view.</em></h2>
                        <div>
                            <p class="closing-text">
                                IBMP is the foundation for more connected operations across Alpha, from business units and customers to finance and reporting.
                            </p>
                            @auth
                                <a class="btn-pill" href="{{ url('/dashboard') }}">
                                    Open dashboard <i class="ti ti-arrow-right" aria-hidden="true"></i>
                                </a>
                            @else
                                @if (Route::has('login'))
                                    <a class="btn-pill" href="{{ route('login') }}">
                                        Sign in to IBMP <i class="ti ti-arrow-right" aria-hidden="true"></i>
                                    </a>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
            </section>
        </main>

        {{-- 8. Footer --}}
        <footer class="site-footer">
            <div class="container">
                <div class="footer-inner">
                    <span><span class="footer-brand">IBMP</span> | Integrated Business Management Platform</span>
                    <span>Developed for Alpha</span>
                </div>
            </div>
        </footer>
    </body>
</html>
