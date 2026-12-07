@extends('layouts.app')

@section('title')
    Dashboard
@endsection

@push('styles')
    <style>
        /* ---------- Shared card ---------- */
        .dash-card {
            height: 100%;
            padding: 1.5rem;
            border-radius: 20px;
        }

        .dash-label {
            margin: 0;
            color: var(--ibmp-body);
            font-size: .82rem;
            font-weight: 500;
        }

        /* ---------- a) Greeting ---------- */
        .dash-greeting {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1.5rem;
            background: var(--ibmp-surface);
        }

        .dash-greeting-title { margin: 0; font-size: clamp(1.3rem, 2.2vw, 1.6rem); font-weight: 600; }
        .dash-greeting-sub { margin: .25rem 0 1.5rem; color: var(--ibmp-body); font-size: .9rem; }

        .dash-clock { display: flex; align-items: baseline; gap: .35rem; margin: 0; line-height: 1; }
        .dash-clock-time { font-size: clamp(2.4rem, 5vw, 3.25rem); font-weight: 500; letter-spacing: -.03em; }
        .dash-clock-period { color: var(--ibmp-body); font-size: 1rem; font-weight: 500; }

        .dash-illustration { flex-shrink: 0; width: 168px; height: auto; }
        .dash-illustration .ill-card { fill: var(--ibmp-bg); }
        .dash-illustration .ill-line { fill: var(--ibmp-line); }
        .dash-illustration .ill-dark { fill: var(--ibmp-dark); }
        .dash-illustration .ill-check-bg { fill: var(--ibmp-accent); }
        .dash-illustration .ill-check { fill: none; stroke: var(--ibmp-bg); stroke-width: 3.5; stroke-linecap: round; stroke-linejoin: round; }

        /* Greeting hover: the illustration "writes" its list and ticks it off */
        .dash-illustration .ill-dark { transition: fill .2s ease; }
        .dash-illustration .ill-line { transform-box: fill-box; transform-origin: left center; }
        .dash-illustration .ill-check-bg { transform-box: fill-box; transform-origin: center; transition: transform .2s ease; }
        .dash-illustration .ill-check { stroke-dasharray: 1; stroke-dashoffset: 0; }

        .dash-greeting:hover .ill-dark { fill: var(--ibmp-accent); }
        .dash-greeting:hover .ill-line { animation: ill-write .3s ease backwards; }
        /* rects 3–5 are the three lines (1 = card, 2 = title bar) */
        .dash-greeting:hover .ill-line:nth-of-type(4) { animation-delay: .1s; }
        .dash-greeting:hover .ill-line:nth-of-type(5) { animation-delay: .2s; }
        .dash-greeting:hover .ill-check-bg { transform: scale(1.08); }
        .dash-greeting:hover .ill-check { animation: ill-tick .4s ease .15s backwards; }

        @keyframes ill-write { from { transform: scaleX(0); } to { transform: scaleX(1); } }
        @keyframes ill-tick { from { stroke-dashoffset: 1; } to { stroke-dashoffset: 0; } }

        /* ---------- b) Completion ring ---------- */
        .dash-completion {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            border: 1px solid var(--ibmp-line);
            background: var(--ibmp-bg);
        }

        .dash-completion .dash-label { align-self: flex-start; }

        .dash-ring { position: relative; width: 132px; height: 132px; }
        .dash-ring svg { width: 100%; height: 100%; }
        .dash-ring-track { fill: none; stroke: var(--ibmp-line-soft); stroke-width: 9; }
        .dash-ring-value { fill: none; stroke: var(--ibmp-accent); stroke-width: 9; stroke-linecap: round; }

        .dash-ring-percent {
            position: absolute;
            inset: 0;
            display: grid;
            place-items: center;
            font-size: 1.6rem;
            font-weight: 500;
            letter-spacing: -.02em;
        }

        .dash-completion-note { margin: 0; color: var(--ibmp-body); font-size: .85rem; }

        /* ---------- c) Stat cards ---------- */
        .dash-stat {
            height: 100%;
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
            padding: 1.25rem;
            border-radius: 18px;
            background: var(--ibmp-surface);
        }

        .dash-stat-top { display: flex; align-items: center; justify-content: space-between; gap: .75rem; }

        .dash-stat-icon {
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 12px;
            color: var(--ibmp-accent);
            background: var(--ibmp-bg);
            font-size: 1.2rem;
        }

        .dash-stat-value { margin: 0; font-size: 1.75rem; font-weight: 500; letter-spacing: -.02em; line-height: 1; }

        .dash-stat-dark { color: var(--ibmp-bg); background: var(--ibmp-dark); }
        .dash-stat-dark .dash-label { color: var(--ibmp-on-dark-muted); }
        .dash-stat-dark .dash-stat-icon { color: var(--ibmp-bg); background: var(--ibmp-on-dark-overlay); }

        /* ---------- d) Recent tasks ---------- */
        .dash-recent { height: auto; border: 1px solid var(--ibmp-line); background: var(--ibmp-bg); }

        .dash-recent-head { display: flex; align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: .5rem; }
        .dash-recent-head h2 { margin: 0; font-size: 1.05rem; }
        .dash-recent-head a { font-size: .85rem; font-weight: 500; text-decoration: none; white-space: nowrap; }

        .task-row {
            display: flex;
            align-items: center;
            gap: .85rem;
            padding: .9rem 0;
            border-bottom: 1px solid var(--ibmp-line-soft);
        }

        .task-row:last-of-type { border-bottom: 0; }

        .task-icon {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 10px;
            color: var(--ibmp-accent);
            background: var(--ibmp-surface);
            font-size: 1.1rem;
        }

        .task-main { flex: 1; min-width: 0; }
        .task-title { overflow: hidden; font-size: .9rem; font-weight: 500; text-overflow: ellipsis; white-space: nowrap; }
        .task-time { color: var(--ibmp-faint); font-size: .78rem; }

        .task-avatar {
            width: 30px;
            height: 30px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 50%;
            color: var(--ibmp-text);
            font-size: .75rem;
            font-weight: 600;
        }

        /* Soft avatar backgrounds, picked by user id */
        .tone-0 { background: #D9EFE8; }
        .tone-1 { background: #F3E6CF; }
        .tone-2 { background: #E7E3F0; }
        .tone-3 { background: #F5DFDA; }
        .tone-4 { background: #E1EDD5; }

        /* .status-tag / .status-dot live in layouts/app (shared with the tasks table) */

        .dash-empty { padding: 2rem 0 1.5rem; text-align: center; }
        .dash-empty i { color: var(--ibmp-faint); font-size: 2rem; }
        .dash-empty h3 { margin: .5rem 0 .25rem; font-size: 1rem; }
        .dash-empty p { margin: 0 0 .75rem; color: var(--ibmp-body); font-size: .85rem; }

        .dash-add-task {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .4rem;
            margin-top: .75rem;
            padding: .7rem;
            border: 1.5px dashed var(--ibmp-dashed);
            border-radius: 12px;
            color: var(--ibmp-accent);
            font-size: .875rem;
            font-weight: 500;
            text-decoration: none;
        }

        .dash-add-task:hover { color: var(--ibmp-accent-hover); background: var(--ibmp-surface); }

        @media (max-width: 575.98px) {
            .dash-illustration { display: none; }
            .task-avatar { display: none; }
        }

        /* ---------- e) Completed this week ---------- */
        .dash-week { height: auto; border: 1px solid var(--ibmp-line); background: var(--ibmp-bg); }

        .dash-week-head { display: flex; align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: .5rem; }
        .dash-week-head h2 { margin: 0; font-size: 1.05rem; font-weight: 500; }
        .dash-week-range { color: var(--ibmp-faint); font-size: .8rem; }

        .dash-week-empty { margin: 0 0 .25rem; color: var(--ibmp-faint); font-size: .85rem; text-align: center; }

        .week-chart { display: flex; gap: 10px; padding-top: 1.25rem; }

        .week-col {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: .4rem;
            border-radius: 10px;
        }

        .week-col:focus-visible { outline: 2px solid var(--ibmp-accent); outline-offset: 3px; }

        .week-bar-area { width: 100%; height: 110px; display: flex; align-items: flex-end; justify-content: center; }

        .week-bar {
            position: relative;
            width: 100%;
            max-width: 44px;
            min-height: 4px;
            border-radius: 8px;
            background: var(--ibmp-tint);
            transition: background-color .2s ease;
        }

        .week-col.is-zero .week-bar,
        .week-col.is-future .week-bar { height: 4px; background: var(--ibmp-line); }

        .week-col.is-today:not(.is-zero) .week-bar { background: var(--ibmp-accent); }

        .week-num {
            position: absolute;
            bottom: 100%;
            left: 50%;
            margin-bottom: 4px;
            color: var(--ibmp-text);
            font-size: .72rem;
            font-weight: 500;
            line-height: 1;
            opacity: 0;
            transform: translateX(-50%);
            transition: opacity .2s ease;
        }

        .week-col.is-today .week-num { opacity: 1; }

        .week-day { color: var(--ibmp-faint); font-size: .6rem; line-height: 1; }
        .week-col.is-today .week-day { color: var(--ibmp-text); font-weight: 500; }
        .week-col.is-future .week-day { color: var(--ibmp-line); }

        .week-col:not(.is-zero):not(.is-future):hover .week-bar,
        .week-col:not(.is-zero):not(.is-future):focus-visible .week-bar { background: #9CC7BB; }

        .week-col.is-today:not(.is-zero):hover .week-bar,
        .week-col.is-today:not(.is-zero):focus-visible .week-bar { background: var(--ibmp-dark); }

        .week-col:hover .week-num,
        .week-col:focus-visible .week-num { opacity: 1; }

        /* ---------- Hover: completion ring ---------- */
        .dash-completion { transition: border-color .2s ease; }
        .dash-completion:focus-visible { outline: 2px solid var(--ibmp-accent); outline-offset: 2px; }
        .dash-completion:hover,
        .dash-completion:focus-visible { border-color: var(--ibmp-accent); }

        .dash-ring-open {
            fill: none;
            stroke: #C98A2B;
            stroke-width: 9;
            stroke-dasharray: 0 var(--ring-circ);
            opacity: 0;
            transition: stroke-dasharray .6s ease, opacity .6s ease;
        }

        .dash-completion:hover .dash-ring-open,
        .dash-completion:focus-visible .dash-ring-open { stroke-dasharray: var(--ring-open) var(--ring-circ); opacity: 1; }

        .dash-ring-percent { transition: opacity .2s ease; }

        .dash-ring-fraction {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: .2rem;
            opacity: 0;
            transition: opacity .2s ease;
        }

        .dash-ring-fraction-value { font-size: 1.35rem; font-weight: 500; letter-spacing: -.02em; line-height: 1; }
        .dash-ring-fraction-open { color: #C98A2B; font-size: .7rem; font-weight: 500; line-height: 1; }

        .dash-completion:hover .dash-ring-percent,
        .dash-completion:focus-visible .dash-ring-percent { opacity: 0; }

        .dash-completion:hover .dash-ring-fraction,
        .dash-completion:focus-visible .dash-ring-fraction { opacity: 1; }

        .dash-completion-note { transition: color .2s ease; }
        .dash-completion:hover .dash-completion-note,
        .dash-completion:focus-visible .dash-completion-note { color: var(--ibmp-accent); }

        /* ---------- Hover: stat cards ---------- */
        .dash-stat { position: relative; }

        .dash-stat-link,
        .dash-stat-link:hover,
        .dash-stat-link:focus-visible { color: var(--ibmp-text); text-decoration: none; }

        .dash-stat-link.dash-stat-dark,
        .dash-stat-link.dash-stat-dark:hover,
        .dash-stat-link.dash-stat-dark:focus-visible { color: var(--ibmp-bg); }

        .dash-stat-link { transition: background-color .2s ease, transform .2s ease; }
        .dash-stat-link:focus-visible { outline: 2px solid var(--ibmp-accent); outline-offset: 2px; }
        .dash-stat-link .dash-stat-icon { transition: background-color .2s ease, color .2s ease; }

        .dash-stat-link:hover,
        .dash-stat-link:focus-visible { background: var(--ibmp-tint); transform: translateY(-2px); }

        .dash-stat-link.dash-stat-dark:hover,
        .dash-stat-link.dash-stat-dark:focus-visible { background: #235650; }

        .dash-stat-link:hover .dash-stat-icon,
        .dash-stat-link:focus-visible .dash-stat-icon { color: var(--ibmp-bg); background: var(--ibmp-accent); }

        .dash-stat-link.dash-stat-dark:hover .dash-stat-icon,
        .dash-stat-link.dash-stat-dark:focus-visible .dash-stat-icon { color: var(--ibmp-dark); background: var(--ibmp-bg); }

        .dash-stat-arrow {
            position: absolute;
            top: .35rem;
            right: .45rem;
            color: var(--ibmp-accent);
            font-size: .8rem;
            line-height: 1;
            opacity: 0;
            transition: opacity .2s ease;
        }

        .dash-stat-dark .dash-stat-arrow { color: var(--ibmp-on-dark-muted); }

        .dash-stat-link:hover .dash-stat-arrow,
        .dash-stat-link:focus-visible .dash-stat-arrow { opacity: 1; }

        .dash-stat-detail {
            max-height: 0;
            margin: 0;
            overflow: hidden;
            color: var(--ibmp-accent);
            font-size: .6rem;
            font-weight: 500;
            line-height: 1.4;
            opacity: 0;
            transition: max-height .2s ease, margin-top .2s ease, opacity .2s ease;
        }

        .dash-stat-dark .dash-stat-detail { color: var(--ibmp-on-dark-muted); }

        .dash-stat:hover .dash-stat-detail,
        .dash-stat:focus-visible .dash-stat-detail { max-height: 2rem; margin-top: .4rem; opacity: 1; }

        @media (max-width: 767.98px) {
            .dash-stat .dash-stat-detail { max-height: 2rem; margin-top: .4rem; opacity: 1; }
            .dash-stat-arrow { display: none; }
        }

        @media (prefers-reduced-motion: reduce) {
            .dash-completion,
            .dash-completion *,
            .dash-stat,
            .dash-stat *,
            .dash-week,
            .dash-week *,
            .dash-illustration * { transition: none !important; animation: none !important; }

            .dash-greeting:hover .ill-check-bg { transform: none; }

            .dash-stat-link:hover,
            .dash-stat-link:focus-visible { transform: none; }
        }
    </style>
@endpush

@section('content')
    @php
        $firstName = explode(' ', trim(Auth::user()->name))[0];
        $hour = now()->hour;
        $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');

        $completionRate = $totalTasks > 0 ? (int) round($completedTasks / $totalTasks * 100) : 0;
        $ringCircumference = 2 * M_PI * 42;
        $ringOffset = $ringCircumference * (1 - $completionRate / 100);

        // Open (not completed) part of the ring, drawn from where the completed arc ends.
        $openTasks = max(0, $totalTasks - $completedTasks);
        $completedFraction = $totalTasks > 0 ? $completedTasks / $totalTasks : 0;
        $ringOpenLength = $ringCircumference * ($totalTasks > 0 ? $openTasks / $totalTasks : 0);
        $ringOpenRotate = -90 + 360 * $completedFraction;

        // Stat cards
        $canViewTasks = Auth::user()->can('view tasks');
        $statCards = [
            ['key' => 'total', 'label' => 'Total tasks', 'value' => $totalTasks, 'icon' => 'ti-list-check', 'dark' => true,
             'url' => route('my-tasks.index'), 'detail' => "+{$createdThisWeek} this week", 'cta' => 'View all'],
            ['key' => 'pending', 'label' => 'Pending', 'value' => $pendingTasks, 'icon' => 'ti-hourglass-high', 'dark' => false,
             'url' => route('my-tasks.index', ['status' => 'pending']), 'detail' => "+{$pendingNewThisWeek} new this week", 'cta' => 'View'],
            ['key' => 'in_progress', 'label' => 'In progress', 'value' => $inProgressTasks, 'icon' => 'ti-progress', 'dark' => false,
             'url' => route('my-tasks.index', ['status' => 'in_progress']), 'detail' => "+{$inProgressNewThisWeek} new this week", 'cta' => 'View'],
            ['key' => 'completed', 'label' => 'Completed', 'value' => $completedTasks, 'icon' => 'ti-circle-check', 'dark' => false,
             'url' => route('my-tasks.index', ['status' => 'completed']), 'detail' => "{$completedThisWeek} this week", 'cta' => 'View'],
        ];

        // Completed this week chart
        $weekMax = max(array_map(fn ($v) => (int) $v, $weekCompleted));
        $weekLetters = ['M', 'T', 'W', 'T', 'F', 'S', 'S'];
        $todayCompleted = $weekCompleted[$todayIndex] ?? 0;
        $weekSummary = "Tasks completed this week, Monday to Sunday: {$completedThisWeek} in total, {$todayCompleted} today.";

        $statusLabels = [
            'pending' => 'Pending',
            'in_progress' => 'In progress',
            'completed' => 'Completed',
        ];
    @endphp

    <h1 class="visually-hidden">Dashboard</h1>

    {{-- data-dash-enter: entrance animations (public/css/ibmp-motion.css). Final values are in the HTML. --}}
    <div data-dash-enter>

    <div class="row g-3 mb-3">
        {{-- a) Greeting --}}
        <div class="col-lg-8">
            <section class="dash-card dash-greeting" aria-label="Greeting">
                <div>
                    <h2 class="dash-greeting-title">{{ $greeting }}, {{ $firstName }}</h2>
                    <p class="dash-greeting-sub">Have a productive day ahead</p>
                    <p class="dash-clock">
                        <span class="dash-clock-time">{{ now()->format('g.i') }}</span>
                        <span class="dash-clock-period">{{ now()->format('a') }}</span>
                    </p>
                </div>

                <svg class="dash-illustration" viewBox="0 0 160 120" width="168" height="126" aria-hidden="true" focusable="false">
                    <rect class="ill-card" x="22" y="12" width="96" height="98" rx="14"/>
                    <rect class="ill-dark" x="38" y="32" width="52" height="7" rx="3.5"/>
                    <rect class="ill-line" x="38" y="51" width="64" height="6" rx="3"/>
                    <rect class="ill-line" x="38" y="65" width="50" height="6" rx="3"/>
                    <rect class="ill-line" x="38" y="79" width="58" height="6" rx="3"/>
                    <circle class="ill-check-bg" cx="120" cy="90" r="20"/>
                    <path class="ill-check" d="M111 90.5l6 6 12-12" pathLength="1"/>
                </svg>
            </section>
        </div>

        {{-- b) Completion --}}
        <div class="col-lg-4">
            <section class="dash-card dash-completion" tabindex="0"
                aria-label="Completed: {{ $completedTasks }} of {{ $totalTasks }} tasks, {{ $openTasks }} still open">
                <p class="dash-label">Completed</p>
                <div class="dash-ring">
                    <svg viewBox="0 0 100 100" aria-hidden="true" focusable="false">
                        <circle class="dash-ring-track" cx="50" cy="50" r="42"/>
                        @if ($openTasks > 0)
                            <circle class="dash-ring-open" cx="50" cy="50" r="42"
                                style="--ring-circ: {{ number_format($ringCircumference, 2, '.', '') }}; --ring-open: {{ number_format($ringOpenLength, 2, '.', '') }};"
                                transform="rotate({{ number_format($ringOpenRotate, 2, '.', '') }} 50 50)"/>
                        @endif
                        @if ($completionRate > 0)
                            <circle class="dash-ring-value" cx="50" cy="50" r="42"
                                style="--ring-circ: {{ number_format($ringCircumference, 2, '.', '') }};"
                                stroke-dasharray="{{ number_format($ringCircumference, 2, '.', '') }}"
                                stroke-dashoffset="{{ number_format($ringOffset, 2, '.', '') }}"
                                transform="rotate(-90 50 50)"/>
                        @endif
                    </svg>
                    <span class="dash-ring-percent" aria-hidden="true" data-countup>{{ $completionRate }}%</span>
                    <span class="dash-ring-fraction" aria-hidden="true">
                        <span class="dash-ring-fraction-value">{{ $completedTasks }}/{{ $totalTasks }}</span>
                        <span class="dash-ring-fraction-open">{{ $openTasks }} open</span>
                    </span>
                </div>
                <p class="dash-completion-note" aria-hidden="true">{{ $completedTasks }} of {{ $totalTasks }} tasks</p>
            </section>
        </div>
    </div>

    {{-- c) Stat cards --}}
    <div class="row g-3 mb-3">
        @foreach ($statCards as $card)
            @php
                $tag = $canViewTasks ? 'a' : 'div';
            @endphp
            <div class="col-12 col-sm-6 col-xl-3">
                <{{ $tag }} @if ($canViewTasks) href="{{ $card['url'] }}" @endif
                    class="dash-stat {{ $card['dark'] ? 'dash-stat-dark' : '' }} {{ $canViewTasks ? 'dash-stat-link' : '' }}">
                    @if ($canViewTasks)
                        <i class="ti ti-arrow-up-right dash-stat-arrow" aria-hidden="true"></i>
                    @endif
                    <div class="dash-stat-top">
                        <p class="dash-label">{{ $card['label'] }}</p>
                        <span class="dash-stat-icon"><i class="ti {{ $card['icon'] }}" aria-hidden="true"></i></span>
                    </div>
                    <div>
                        <p class="dash-stat-value" data-count="{{ $card['key'] }}" data-countup>{{ $card['value'] }}</p>
                        <p class="dash-stat-detail">
                            {{ $card['detail'] }}@if ($canViewTasks) · {{ $card['cta'] }}@endif
                        </p>
                    </div>
                </{{ $tag }}>
            </div>
        @endforeach
    </div>

    {{-- e) Completed this week --}}
    <section class="dash-card dash-week mb-3" aria-labelledby="week-heading">
        <div class="dash-week-head">
            <h2 id="week-heading">Completed this week</h2>
            <span class="dash-week-range">Mon–Sun</span>
        </div>

        @if ($completedThisWeek === 0)
            <p class="dash-week-empty">Nothing completed yet this week</p>
        @endif

        <div class="week-chart" role="group" aria-label="{{ $weekSummary }}">
            @foreach ($weekCompleted as $i => $value)
                @php
                    $isFuture = $value === null;
                    $isZero = ! $isFuture && $value === 0;
                    $isToday = $i === $todayIndex;
                    $barHeight = (! $isFuture && $value > 0 && $weekMax > 0) ? round($value / $weekMax * 100, 2) : 0;
                    $dayLabel = $weekDays[$i]->format('l j F').': '.($isFuture ? 'upcoming' : $value.' completed');
                @endphp
                <div class="week-col {{ $isToday ? 'is-today' : '' }} {{ $isZero ? 'is-zero' : '' }} {{ $isFuture ? 'is-future' : '' }}"
                    tabindex="0" role="img" aria-label="{{ $dayLabel }}{{ $isToday ? ' (today)' : '' }}">
                    <div class="week-bar-area" aria-hidden="true">
                        <span class="week-bar" style="--i: {{ $i }};@if ($barHeight > 0) height: {{ $barHeight }}%;@endif">
                            @if (! $isFuture && ! ($isZero && $completedThisWeek === 0))
                                <span class="week-num">{{ $value }}</span>
                            @endif
                        </span>
                    </div>
                    <span class="week-day" aria-hidden="true">{{ $weekLetters[$i] }}</span>
                </div>
            @endforeach
        </div>
    </section>

    {{-- d) Recent tasks --}}
    <section class="dash-card dash-recent" aria-labelledby="recent-tasks-heading">
        <div class="dash-recent-head">
            <h2 id="recent-tasks-heading">Recent tasks</h2>
            @can('view tasks')
                <a href="{{ route('my-tasks.index') }}">View all <span aria-hidden="true">→</span></a>
            @endcan
        </div>

        @forelse ($recentTasks as $task)
            @php
                $ownerName = $task->user->name ?? 'Unknown user';
            @endphp
            <div class="task-row">
                <span class="task-icon"><i class="ti ti-checklist" aria-hidden="true"></i></span>
                <div class="task-main">
                    <div class="task-title">#{{ $task->id }} {{ $task->title }}</div>
                    <div class="task-time">{{ $task->created_at->diffForHumans() }}</div>
                </div>
                <span class="task-avatar tone-{{ ($task->user_id ?? 0) % 5 }}" title="{{ $ownerName }}">
                    <span aria-hidden="true">{{ mb_strtoupper(mb_substr($ownerName, 0, 1)) }}</span>
                    <span class="visually-hidden">Created by {{ $ownerName }}</span>
                </span>
                <span class="status-tag">
                    <span class="status-dot status-{{ $task->status }}" aria-hidden="true"></span>
                    {{ $statusLabels[$task->status] ?? \Illuminate\Support\Str::headline($task->status) }}
                </span>
            </div>
        @empty
            <div class="dash-empty">
                <i class="ti ti-checklist" aria-hidden="true"></i>
                <h3>No tasks yet</h3>
                <p>Tasks you and your team create will show up here.</p>
                @can('add tasks')
                    <a href="{{ route('my-tasks.index') }}" class="btn btn-primary btn-sm">
                        <i class="ti ti-plus" aria-hidden="true"></i> New task
                    </a>
                @endcan
            </div>
        @endforelse

        @can('add tasks')
            @if ($recentTasks->isNotEmpty())
                <a href="{{ route('my-tasks.index') }}" class="dash-add-task">
                    <i class="ti ti-plus" aria-hidden="true"></i> Add task
                </a>
            @endif
        @endcan
    </section>
    </div>{{-- /data-dash-enter --}}
@endsection
