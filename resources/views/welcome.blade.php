<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#f7f8fb">
        <meta name="description" content="IBMP brings Alpha's business units, customers, campaigns, finance, and operations together in one platform.">

        <title>{{ config('app.name', 'IBMP') }} | Integrated Business Management Platform</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.47.0/dist/tabler-icons.min.css" rel="stylesheet">

        <style>
            :root {
                --ink: #172033;
                --muted: #647087;
                --line: #e6eaf0;
                --paper: #f7f8fb;
                --white: #fff;
                --navy: #111a2b;
                --blue: #4263eb;
                --teal: #45c6b0;
                --shadow: 0 24px 70px rgba(24, 39, 75, .12);
            }

            * { box-sizing: border-box; }

            html { scroll-behavior: smooth; }

            body {
                margin: 0;
                background: var(--paper);
                color: var(--ink);
                font-family: 'DM Sans', sans-serif;
                -webkit-font-smoothing: antialiased;
            }

            h1, h2, h3, .brand-name { font-family: 'Manrope', sans-serif; }

            a { color: inherit; text-decoration: none; }

            .page-shell { overflow: hidden; }

            .site-header {
                position: relative;
                z-index: 2;
                border-bottom: 1px solid rgba(230, 234, 240, .8);
                background: rgba(255, 255, 255, .86);
                backdrop-filter: blur(14px);
            }

            .header-inner {
                min-height: 82px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 1.5rem;
            }

            .brand {
                display: inline-flex;
                align-items: center;
                gap: .75rem;
            }

            .brand-mark {
                width: 42px;
                height: 42px;
                display: grid;
                place-items: center;
                border-radius: 13px;
                color: var(--white);
                background: linear-gradient(145deg, #5575f5, #314dcc);
                box-shadow: 0 8px 18px rgba(66, 99, 235, .24);
                font-size: 1.25rem;
            }

            .brand-name {
                display: block;
                color: var(--ink);
                font-size: 1.05rem;
                font-weight: 800;
                letter-spacing: -.04em;
                line-height: 1.1;
            }

            .brand-caption {
                display: block;
                margin-top: .2rem;
                color: var(--muted);
                font-size: .68rem;
                font-weight: 600;
                letter-spacing: .04em;
            }

            .site-nav {
                display: flex;
                align-items: center;
                gap: 2rem;
                color: #59657b;
                font-size: .88rem;
                font-weight: 600;
            }

            .site-nav a:hover { color: var(--blue); }

            .btn-ibmp {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: .5rem;
                min-height: 45px;
                padding: .7rem 1.15rem;
                border: 1px solid var(--blue);
                border-radius: 10px;
                color: var(--white);
                background: var(--blue);
                font-size: .88rem;
                font-weight: 700;
                transition: transform .18s ease, box-shadow .18s ease, background .18s ease;
            }

            .btn-ibmp:hover {
                color: var(--white);
                background: #3453d1;
                box-shadow: 0 10px 24px rgba(66, 99, 235, .2);
                transform: translateY(-1px);
            }

            .btn-ibmp-outline {
                color: var(--ink);
                border-color: var(--line);
                background: var(--white);
            }

            .btn-ibmp-outline:hover {
                color: var(--blue);
                border-color: #cbd4f7;
                background: var(--white);
            }

            .hero {
                position: relative;
                padding: clamp(4rem, 8vw, 7.3rem) 0 5.5rem;
                background:
                    radial-gradient(ellipse at 82% 18%, rgba(116, 145, 255, .14), transparent 34rem),
                    linear-gradient(180deg, #fff 0%, var(--paper) 100%);
            }

            .hero::before {
                position: absolute;
                top: 0;
                right: -9rem;
                width: 34rem;
                height: 34rem;
                border: 1px solid rgba(66, 99, 235, .08);
                border-radius: 50%;
                content: '';
                pointer-events: none;
            }

            .hero-copy { position: relative; z-index: 1; }

            .eyebrow {
                display: inline-flex;
                align-items: center;
                gap: .55rem;
                padding: .45rem .75rem;
                border: 1px solid #e3e8fa;
                border-radius: 99px;
                color: #4359b8;
                background: #f3f5ff;
                font-size: .72rem;
                font-weight: 800;
                letter-spacing: .1em;
                text-transform: uppercase;
            }

            .eyebrow-dot {
                width: 7px;
                height: 7px;
                border-radius: 50%;
                background: var(--teal);
                box-shadow: 0 0 0 4px rgba(69, 198, 176, .13);
            }

            .hero h1 {
                max-width: 720px;
                margin: 1.4rem 0 1.25rem;
                color: var(--ink);
                font-size: clamp(2.7rem, 5.4vw, 5rem);
                font-weight: 800;
                letter-spacing: -.065em;
                line-height: 1.04;
            }

            .hero h1 span { color: var(--blue); }

            .hero-description {
                max-width: 600px;
                color: var(--muted);
                font-size: clamp(1rem, 1.3vw, 1.12rem);
                line-height: 1.8;
            }

            .hero-actions {
                display: flex;
                flex-wrap: wrap;
                gap: .75rem;
                margin-top: 2rem;
            }

            .hero-note {
                display: flex;
                align-items: center;
                gap: .55rem;
                margin-top: 1.6rem;
                color: #778198;
                font-size: .82rem;
            }

            .hero-note i { color: #31a992; font-size: 1.05rem; }

            .preview-wrap {
                position: relative;
                z-index: 1;
                padding: 1.2rem 0 1.2rem 1rem;
            }

            .preview-glow {
                position: absolute;
                inset: 12% 0 3% 12%;
                border-radius: 2rem;
                background: linear-gradient(140deg, rgba(80, 110, 241, .24), rgba(69, 198, 176, .16));
                filter: blur(28px);
            }

            .preview-card {
                position: relative;
                padding: 1.35rem;
                border: 1px solid rgba(255, 255, 255, .1);
                border-radius: 21px;
                color: #f7f9ff;
                background: linear-gradient(145deg, #1a263b, #101827);
                box-shadow: var(--shadow);
                transform: rotate(1.2deg);
            }

            .preview-topbar {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding-bottom: 1rem;
                border-bottom: 1px solid rgba(255, 255, 255, .1);
            }

            .preview-dots { display: flex; gap: .3rem; }
            .preview-dots span { width: 7px; height: 7px; border-radius: 50%; background: #58647b; }
            .preview-dots span:first-child { background: #fb7185; }
            .preview-dots span:nth-child(2) { background: #fbbf24; }
            .preview-dots span:nth-child(3) { background: #45c6b0; }

            .preview-label {
                color: #aab5cb;
                font-size: .71rem;
                font-weight: 700;
                letter-spacing: .08em;
                text-transform: uppercase;
            }

            .preview-user {
                width: 30px;
                height: 30px;
                display: grid;
                place-items: center;
                border-radius: 50%;
                color: #dce5ff;
                background: #34446a;
                font-size: .72rem;
                font-weight: 800;
            }

            .preview-heading {
                display: flex;
                align-items: flex-start;
                justify-content: space-between;
                gap: 1rem;
                margin: 1.35rem 0 1rem;
            }

            .preview-heading h2 {
                margin: 0;
                color: #fff;
                font-size: 1.12rem;
                font-weight: 700;
                letter-spacing: -.03em;
            }

            .preview-heading p {
                margin: .25rem 0 0;
                color: #9aa8bf;
                font-size: .78rem;
            }

            .preview-status {
                padding: .35rem .55rem;
                border: 1px solid rgba(69, 198, 176, .25);
                border-radius: 99px;
                color: #79dfc9;
                background: rgba(69, 198, 176, .1);
                font-size: .65rem;
                font-weight: 700;
                white-space: nowrap;
            }

            .unit-stack { display: grid; gap: .65rem; }

            .unit-row {
                display: flex;
                align-items: center;
                gap: .75rem;
                padding: .85rem;
                border: 1px solid rgba(255, 255, 255, .08);
                border-radius: 13px;
                background: rgba(255, 255, 255, .045);
            }

            .unit-icon {
                width: 38px;
                height: 38px;
                display: grid;
                place-items: center;
                border-radius: 11px;
                color: #c8d3ff;
                background: rgba(104, 130, 245, .17);
                font-size: 1.15rem;
            }

            .unit-row:nth-child(2) .unit-icon {
                color: #8de2d3;
                background: rgba(69, 198, 176, .13);
            }

            .unit-info { flex: 1; min-width: 0; }
            .unit-info strong { display: block; color: #f6f8ff; font-size: .83rem; }
            .unit-info span { display: block; margin-top: .13rem; color: #98a5ba; font-size: .7rem; }
            .unit-arrow { color: #8e9bb2; font-size: 1.1rem; }

            .preview-footer {
                display: flex;
                align-items: center;
                gap: .6rem;
                margin-top: 1rem;
                padding: .85rem .25rem 0;
                color: #aab5cb;
                font-size: .72rem;
            }

            .preview-footer i { color: #63d3bc; font-size: 1rem; }

            .trust-strip {
                border-top: 1px solid var(--line);
                border-bottom: 1px solid var(--line);
                background: rgba(255, 255, 255, .65);
            }

            .trust-inner {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 1rem;
                padding: 1.25rem 0;
            }

            .trust-title {
                color: #7b8599;
                font-size: .72rem;
                font-weight: 800;
                letter-spacing: .1em;
                text-transform: uppercase;
            }

            .trust-items { display: flex; flex-wrap: wrap; gap: .6rem; }

            .trust-chip {
                display: inline-flex;
                align-items: center;
                gap: .45rem;
                padding: .5rem .75rem;
                border: 1px solid var(--line);
                border-radius: 99px;
                color: #4d5870;
                background: var(--white);
                font-size: .75rem;
                font-weight: 700;
            }

            .trust-chip i { color: var(--blue); font-size: .95rem; }

            .section { padding: clamp(4rem, 7vw, 6.25rem) 0; }

            .section-heading {
                max-width: 670px;
                margin: 0 auto 2.5rem;
                text-align: center;
            }

            .section-kicker {
                color: var(--blue);
                font-size: .73rem;
                font-weight: 800;
                letter-spacing: .12em;
                text-transform: uppercase;
            }

            .section-heading h2 {
                margin: .75rem 0;
                font-size: clamp(2rem, 3.6vw, 3rem);
                font-weight: 800;
                letter-spacing: -.055em;
            }

            .section-heading p {
                margin: 0;
                color: var(--muted);
                font-size: 1rem;
                line-height: 1.75;
            }

            .capability-card {
                height: 100%;
                padding: 1.5rem;
                border: 1px solid var(--line);
                border-radius: 17px;
                background: var(--white);
                transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
            }

            .capability-card:hover {
                border-color: #d5dcf8;
                box-shadow: 0 18px 42px rgba(24, 39, 75, .08);
                transform: translateY(-4px);
            }

            .capability-icon {
                width: 46px;
                height: 46px;
                display: grid;
                place-items: center;
                margin-bottom: 1.1rem;
                border-radius: 13px;
                color: var(--blue);
                background: #eef1ff;
                font-size: 1.35rem;
            }

            .capability-card:nth-child(2) .capability-icon { color: #1c9a86; background: #e8f8f4; }
            .capability-card:nth-child(3) .capability-icon { color: #b27811; background: #fff6df; }
            .capability-card:nth-child(4) .capability-icon { color: #a34db6; background: #f8eefa; }

            .capability-card h3 {
                margin: 0 0 .55rem;
                font-size: 1.02rem;
                font-weight: 800;
                letter-spacing: -.025em;
            }

            .capability-card p {
                margin: 0;
                color: var(--muted);
                font-size: .87rem;
                line-height: 1.7;
            }

            .business-section { background: #fff; }

            .business-card {
                position: relative;
                height: 100%;
                overflow: hidden;
                padding: 1.7rem;
                border: 1px solid var(--line);
                border-radius: 18px;
                background: linear-gradient(145deg, #fff, #f8f9ff);
            }

            .business-card::after {
                position: absolute;
                right: -2.5rem;
                bottom: -3rem;
                width: 9rem;
                height: 9rem;
                border: 1px solid rgba(66, 99, 235, .11);
                border-radius: 50%;
                content: '';
            }

            .business-icon {
                width: 54px;
                height: 54px;
                display: grid;
                place-items: center;
                margin-bottom: 1.3rem;
                border-radius: 16px;
                color: #fff;
                background: linear-gradient(145deg, #5877f2, #3855cf);
                font-size: 1.5rem;
            }

            .business-card:nth-child(2) .business-icon {
                background: linear-gradient(145deg, #42c8ae, #219980);
            }

            .business-card h3 {
                margin: 0 0 .55rem;
                font-size: 1.2rem;
                font-weight: 800;
                letter-spacing: -.035em;
            }

            .business-card p {
                max-width: 410px;
                margin: 0;
                color: var(--muted);
                font-size: .9rem;
                line-height: 1.75;
            }

            .business-tag {
                display: inline-block;
                margin-top: 1.35rem;
                padding: .4rem .65rem;
                border-radius: 7px;
                color: #5263b8;
                background: #eef1ff;
                font-size: .68rem;
                font-weight: 800;
                letter-spacing: .06em;
                text-transform: uppercase;
            }

            .roadmap {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 1.5rem;
                margin-top: 1.25rem;
                padding: 1.35rem 1.5rem;
                border: 1px dashed #cbd2e0;
                border-radius: 15px;
                background: #f9fafc;
            }

            .roadmap-copy { display: flex; align-items: center; gap: .9rem; }

            .roadmap-icon {
                width: 42px;
                height: 42px;
                display: grid;
                place-items: center;
                border-radius: 12px;
                color: #66738a;
                background: #edf0f5;
                font-size: 1.2rem;
            }

            .roadmap h3 { margin: 0 0 .2rem; font-size: .9rem; font-weight: 800; }
            .roadmap p { margin: 0; color: var(--muted); font-size: .8rem; }

            .roadmap-badge {
                padding: .4rem .65rem;
                border-radius: 99px;
                color: #69758b;
                background: #edf0f5;
                font-size: .68rem;
                font-weight: 800;
                white-space: nowrap;
            }

            .closing {
                padding: 0 0 clamp(3rem, 6vw, 5rem);
                background: #fff;
            }

            .closing-panel {
                position: relative;
                overflow: hidden;
                padding: clamp(2rem, 5vw, 3.5rem);
                border-radius: 22px;
                color: #fff;
                background:
                    radial-gradient(circle at 88% 20%, rgba(84, 121, 255, .35), transparent 19rem),
                    linear-gradient(120deg, #17233a, #101827);
            }

            .closing-panel h2 {
                max-width: 620px;
                margin: 0 0 .65rem;
                color: #fff;
                font-size: clamp(1.7rem, 3.2vw, 2.55rem);
                font-weight: 800;
                letter-spacing: -.05em;
            }

            .closing-panel p {
                max-width: 580px;
                margin: 0;
                color: #b6c0d2;
                line-height: 1.7;
            }

            .closing-panel .btn-ibmp { margin-top: 1.4rem; }

            .site-footer {
                padding: 1.4rem 0;
                border-top: 1px solid var(--line);
                color: #7a8497;
                background: #fff;
                font-size: .78rem;
            }

            .footer-inner {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 1rem;
            }

            .footer-brand { color: #3e4a60; font-weight: 800; }

            :focus-visible {
                outline: 3px solid rgba(66, 99, 235, .45);
                outline-offset: 3px;
            }

            @media (max-width: 767.98px) {
                .header-inner { min-height: 72px; }
                .site-nav { display: none; }
                .brand-caption { display: none; }
                .hero { padding-top: 3.5rem; }
                .hero h1 { font-size: clamp(2.6rem, 12vw, 4rem); }
                .preview-wrap { margin-top: 2.5rem; padding-left: 0; }
                .preview-card { transform: none; }
                .trust-inner { align-items: flex-start; flex-direction: column; }
                .roadmap { align-items: flex-start; }
                .footer-inner { align-items: flex-start; flex-direction: column; }
            }

            @media (prefers-reduced-motion: reduce) {
                html { scroll-behavior: auto; }
                *, *::before, *::after {
                    transition-duration: .01ms !important;
                    animation-duration: .01ms !important;
                    animation-iteration-count: 1 !important;
                }
            }
        </style>
    </head>
    <body>
        <div class="page-shell" id="top">
            <header class="site-header">
                <div class="container">
                    <div class="header-inner">
                        <a class="brand" href="#top" aria-label="IBMP home">
                            <span class="brand-mark"><i class="ti ti-building-community" aria-hidden="true"></i></span>
                            <span>
                                <span class="brand-name">IBMP</span>
                                <span class="brand-caption">INTEGRATED BUSINESS PLATFORM</span>
                            </span>
                        </a>

                        <nav class="site-nav" aria-label="Main navigation">
                            <a href="#platform">Platform</a>
                            <a href="#business-units">Business units</a>
                            <a href="#capabilities">Capabilities</a>
                        </nav>

                        <div class="d-flex align-items-center gap-2">
                            @auth
                                <a class="btn-ibmp" href="{{ url('/dashboard') }}">
                                    Open dashboard <i class="ti ti-arrow-up-right" aria-hidden="true"></i>
                                </a>
                            @else
                                @if (Route::has('login'))
                                    <a class="btn-ibmp btn-ibmp-outline d-none d-sm-inline-flex" href="{{ route('login') }}">Log in</a>
                                @endif
                                @if (Route::has('register'))
                                    <a class="btn-ibmp" href="{{ route('register') }}">
                                        Get started <i class="ti ti-arrow-right" aria-hidden="true"></i>
                                    </a>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
            </header>

            <main>
                <section class="hero" id="platform">
                    <div class="container">
                        <div class="row align-items-center g-5">
                            <div class="col-lg-7">
                                <div class="hero-copy">
                                    <div class="eyebrow"><span class="eyebrow-dot"></span> Built for Alpha</div>
                                    <h1>One organization.<br><span>Complete visibility.</span></h1>
                                    <p class="hero-description">
                                        Bring business units, customers, campaigns, finance, and day-to-day operations together in one connected management platform.
                                    </p>
                                    <div class="hero-actions">
                                        @auth
                                            <a class="btn-ibmp" href="{{ url('/dashboard') }}">
                                                Go to your dashboard <i class="ti ti-arrow-right" aria-hidden="true"></i>
                                            </a>
                                        @else
                                            @if (Route::has('login'))
                                                <a class="btn-ibmp" href="{{ route('login') }}">
                                                    Sign in to IBMP <i class="ti ti-arrow-right" aria-hidden="true"></i>
                                                </a>
                                            @endif
                                        @endauth
                                        <a class="btn-ibmp btn-ibmp-outline" href="#capabilities">
                                            Explore the platform
                                        </a>
                                    </div>
                                    <div class="hero-note">
                                        <i class="ti ti-circle-check" aria-hidden="true"></i>
                                        One workspace for connected teams and workflows
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-5">
                                <div class="preview-wrap" aria-label="Illustration of the IBMP workspace">
                                    <div class="preview-glow"></div>
                                    <div class="preview-card">
                                        <div class="preview-topbar">
                                            <div class="preview-dots" aria-hidden="true"><span></span><span></span><span></span></div>
                                            <div class="preview-label">Alpha workspace</div>
                                            <div class="preview-user" aria-hidden="true">A</div>
                                        </div>
                                        <div class="preview-heading">
                                            <div>
                                                <h2>Business overview</h2>
                                                <p>Connected teams. Clearer decisions.</p>
                                            </div>
                                            <span class="preview-status">ONE PLATFORM</span>
                                        </div>
                                        <div class="unit-stack">
                                            <div class="unit-row">
                                                <span class="unit-icon"><i class="ti ti-school" aria-hidden="true"></i></span>
                                                <span class="unit-info">
                                                    <strong>Courses</strong>
                                                    <span>Learning and course operations</span>
                                                </span>
                                                <i class="ti ti-arrow-up-right unit-arrow" aria-hidden="true"></i>
                                            </div>
                                            <div class="unit-row">
                                                <span class="unit-icon"><i class="ti ti-heart-handshake" aria-hidden="true"></i></span>
                                                <span class="unit-info">
                                                    <strong>Treatment</strong>
                                                    <span>Care and treatment operations</span>
                                                </span>
                                                <i class="ti ti-arrow-up-right unit-arrow" aria-hidden="true"></i>
                                            </div>
                                        </div>
                                        <div class="preview-footer">
                                            <i class="ti ti-layout-dashboard" aria-hidden="true"></i>
                                            <span>Business units and workflows, brought together</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <div class="trust-strip">
                    <div class="container">
                        <div class="trust-inner">
                            <span class="trust-title">A connected view of the business</span>
                            <div class="trust-items" aria-label="Platform focus areas">
                                <span class="trust-chip"><i class="ti ti-speakerphone" aria-hidden="true"></i> Marketing</span>
                                <span class="trust-chip"><i class="ti ti-users" aria-hidden="true"></i> Customers</span>
                                <span class="trust-chip"><i class="ti ti-wallet" aria-hidden="true"></i> Finance</span>
                                <span class="trust-chip"><i class="ti ti-chart-bar" aria-hidden="true"></i> Operations</span>
                            </div>
                        </div>
                    </div>
                </div>

                <section class="section" id="capabilities">
                    <div class="container">
                        <div class="section-heading">
                            <span class="section-kicker">One platform, connected work</span>
                            <h2>Made to bring the moving parts together.</h2>
                            <p>
                                IBMP gives teams a shared foundation to manage their work, coordinate across departments, and give leadership a clearer view of operations.
                            </p>
                        </div>

                        <div class="row g-3">
                            <div class="col-sm-6 col-xl-3">
                                <article class="capability-card">
                                    <div class="capability-icon"><i class="ti ti-speakerphone" aria-hidden="true"></i></div>
                                    <h3>Marketing and campaigns</h3>
                                    <p>Coordinate campaigns and connect outreach with the inquiries and leads they generate.</p>
                                </article>
                            </div>
                            <div class="col-sm-6 col-xl-3">
                                <article class="capability-card">
                                    <div class="capability-icon"><i class="ti ti-user-heart" aria-hidden="true"></i></div>
                                    <h3>Customer journeys</h3>
                                    <p>Keep customer information, inquiries, and sales workflows organized across teams.</p>
                                </article>
                            </div>
                            <div class="col-sm-6 col-xl-3">
                                <article class="capability-card">
                                    <div class="capability-icon"><i class="ti ti-building-bank" aria-hidden="true"></i></div>
                                    <h3>Finance and budgets</h3>
                                    <p>Bring budgets, payments, and financial verification into a coordinated workflow.</p>
                                </article>
                            </div>
                            <div class="col-sm-6 col-xl-3">
                                <article class="capability-card">
                                    <div class="capability-icon"><i class="ti ti-user-cog" aria-hidden="true"></i></div>
                                    <h3>People and performance</h3>
                                    <p>Support employee operations and make day-to-day activity easier to monitor.</p>
                                </article>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="section business-section" id="business-units">
                    <div class="container">
                        <div class="section-heading">
                            <span class="section-kicker">Designed for Alpha</span>
                            <h2>Start with the business units that matter.</h2>
                            <p>
                                A shared platform for distinct operations, with room to expand as Alpha grows.
                            </p>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <article class="business-card">
                                    <div class="business-icon"><i class="ti ti-school" aria-hidden="true"></i></div>
                                    <h3>Courses</h3>
                                    <p>Manage course activity and connect learning operations with customers, teams, and business workflows.</p>
                                    <span class="business-tag">Initial business unit</span>
                                </article>
                            </div>
                            <div class="col-md-6">
                                <article class="business-card">
                                    <div class="business-icon"><i class="ti ti-heart-handshake" aria-hidden="true"></i></div>
                                    <h3>Treatment</h3>
                                    <p>Bring treatment operations and customer information into the same coordinated business environment.</p>
                                    <span class="business-tag">Initial business unit</span>
                                </article>
                            </div>
                        </div>

                        <div class="roadmap">
                            <div class="roadmap-copy">
                                <span class="roadmap-icon"><i class="ti ti-route" aria-hidden="true"></i></span>
                                <div>
                                    <h3>Built with a path to grow</h3>
                                    <p>Consultancy management is planned for a future phase.</p>
                                </div>
                            </div>
                            <span class="roadmap-badge">Future phase</span>
                        </div>
                    </div>
                </section>

                <section class="closing">
                    <div class="container">
                        <div class="closing-panel">
                            <h2>Bring your teams into one view.</h2>
                            <p>
                                IBMP is the foundation for more connected operations across Alpha, from business units and customers to finance and reporting.
                            </p>
                            @auth
                                <a class="btn-ibmp" href="{{ url('/dashboard') }}">
                                    Open dashboard <i class="ti ti-arrow-right" aria-hidden="true"></i>
                                </a>
                            @else
                                @if (Route::has('login'))
                                    <a class="btn-ibmp" href="{{ route('login') }}">
                                        Sign in to IBMP <i class="ti ti-arrow-right" aria-hidden="true"></i>
                                    </a>
                                @endif
                            @endauth
                        </div>
                    </div>
                </section>
            </main>

            <footer class="site-footer">
                <div class="container">
                    <div class="footer-inner">
                        <span class="footer-brand">IBMP <span class="fw-normal">| Integrated Business Management Platform</span></span>
                        <span>Developed for Alpha</span>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
