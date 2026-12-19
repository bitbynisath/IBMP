@extends('layouts.app')

@section('title')
    Marketing Plans
@endsection

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.css" rel="stylesheet">
    <style>
        /* ---------- Status dots ---------- */
        .mp-dot-draft { background: var(--ibmp-status-pending); }
        .mp-dot-pending { background: var(--ibmp-status-progress); }
        .mp-dot-approved { background: var(--ibmp-accent); }
        .mp-dot-active { background: var(--ibmp-dark); }
        .mp-dot-rejected { background: var(--ibmp-danger-solid); }
        .mp-dot-closed { background: var(--ibmp-dashed); }

        /* ---------- Modals ---------- */
        .mp-modal.fade .modal-dialog { transform: translateY(16px); }
        .mp-modal.show .modal-dialog { transform: none; }
        .mp-btn-draft { --bs-btn-color: var(--ibmp-accent); --bs-btn-border-color: var(--ibmp-accent); --bs-btn-hover-color: var(--ibmp-accent-hover); --bs-btn-hover-bg: var(--ibmp-surface); --bs-btn-hover-border-color: var(--ibmp-accent-hover); --bs-btn-active-color: var(--ibmp-accent-hover); --bs-btn-active-bg: var(--ibmp-tint); --bs-btn-active-border-color: var(--ibmp-accent-hover); --bs-btn-disabled-color: var(--ibmp-accent); --bs-btn-disabled-border-color: var(--ibmp-accent); }

        .mp-notice, .mp-comment { display: flex; gap: .6rem; padding: .7rem 1rem; border-radius: 12px; background: var(--ibmp-surface); font-size: .85rem; }
        .mp-notice { margin-bottom: 1rem; }
        .mp-notice[hidden] { display: none; }
        .mp-notice .ti, .mp-comment .ti { color: var(--ibmp-accent); font-size: 1.1rem; }

        .mp-segmented { display: inline-flex; padding: 3px; border-radius: 10px; background: var(--ibmp-surface); }
        .mp-segmented label { padding: .35rem .9rem; border-radius: 8px; color: var(--ibmp-body); font-size: .82rem; font-weight: 500; cursor: pointer; transition: background-color .2s ease; }
        .mp-segmented .btn-check:checked + label { color: var(--ibmp-bg); background: var(--ibmp-accent); }
        .mp-segmented .btn-check:focus-visible + label { outline: 2px solid var(--ibmp-accent); outline-offset: 2px; }

        .mp-benchmarks { max-height: 260px; margin-top: .5rem; padding: .85rem; overflow-y: auto; border: 1px solid var(--ibmp-line); border-radius: 12px; }
        .mp-benchmark { width: 100%; display: block; margin-top: .4rem; padding: .6rem .8rem; border: 1px solid var(--ibmp-line-soft); border-radius: 10px; color: var(--ibmp-text); background: var(--ibmp-bg); font-size: .82rem; text-align: left; }
        .mp-benchmark:hover:not(:disabled) { background: var(--ibmp-surface); }
        .mp-benchmark:disabled { opacity: .55; }
        .mp-benchmark small { display: block; color: var(--ibmp-body); }
        .mp-adjusted { padding: .2rem .6rem; border-radius: 999px; color: var(--ibmp-confirm-text); background: var(--ibmp-confirm-bg); font-size: .75rem; }

        /* ---------- Funnel, bars, facts (modal + detail) ---------- */
        .mp-live { position: sticky; top: 0; padding: 1.25rem; border-radius: 16px; background: var(--ibmp-surface); }
        .mp-live h6 { margin-bottom: 1rem; }
        .mp-bar-row { display: grid; grid-template-columns: 1fr auto; gap: .35rem .75rem; margin-bottom: .85rem; font-size: .85rem; }
        .mp-bar-row strong { font-weight: 600; }
        .mp-bar { grid-column: 1 / -1; height: 10px; overflow: hidden; border-radius: 5px; background: var(--ibmp-line-soft); }
        .mp-live .mp-bar { background: var(--ibmp-bg); }
        .mp-bar > span { display: block; width: 0; min-width: 4px; height: 100%; border-radius: 5px; background: var(--ibmp-accent); transition: width .35s ease; }
        .tab-pane.active .mp-bar > span { transform-origin: left; animation: mp-grow .7s cubic-bezier(.2, .7, .3, 1); }
        @keyframes mp-grow { from { transform: scaleX(0); } }

        .mp-facts { margin: 1rem 0 0; font-size: .85rem; }
        .mp-facts > div { display: flex; justify-content: space-between; gap: 1rem; padding: .4rem 0; border-top: 1px solid var(--ibmp-line); }
        .mp-facts dt { color: var(--ibmp-body); font-weight: 400; }
        .mp-facts dd { margin: 0; font-weight: 500; }

        .mp-ceiling { display: flex; flex-direction: column; gap: .5rem; margin-top: 1rem; padding: 1.1rem; border-radius: 14px; color: var(--ibmp-bg); background: var(--ibmp-dark); }
        .mp-ceiling > span:first-child, .mp-ceiling small { color: var(--ibmp-on-dark-muted); font-size: .8rem; }
        .mp-ceiling strong { font-size: 1.4rem; font-weight: 500; line-height: 1.2; overflow-wrap: anywhere; }
        .mp-stack { display: flex; height: 8px; overflow: hidden; border-radius: 4px; background: var(--ibmp-on-dark-overlay); }
        .mp-stack > span { width: 0; background: var(--ibmp-tint); transition: width .35s ease; }
        .mp-stack > span + span { background: var(--ibmp-status-progress); }

        :root { --mp-dark-hover: #235650; /* same as the dashboard's dark stat card */ }

        /* ---------- Stat cards ---------- */
        .mp-stat {
            position: relative;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
            padding: 1.25rem;
            border: 0;
            border-radius: 18px;
            color: var(--ibmp-text);
            background: var(--ibmp-surface);
            text-align: left;
            transition: background-color .2s ease, transform .2s ease;
        }
        .mp-stat-top { display: flex; align-items: center; justify-content: space-between; gap: .75rem; }
        .mp-stat-label { color: var(--ibmp-body); font-size: .82rem; font-weight: 500; }
        .mp-stat-icon {
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 12px;
            color: var(--ibmp-accent);
            background: var(--ibmp-bg);
            font-size: 1.2rem;
            transition: background-color .2s ease, color .2s ease;
        }
        .mp-stat-value { align-self: flex-start; font-size: 1.75rem; font-weight: 500; letter-spacing: -.02em; line-height: 1; }
        .mp-stat-arrow { position: absolute; top: .35rem; right: .45rem; color: var(--ibmp-accent); font-size: .8rem; opacity: 0; transform: translateX(-4px); transition: opacity .2s ease, transform .2s ease; }
        /* Like the dashboard: the number stays still and the card grows to show the line */
        .mp-stat-detail {
            max-height: 0;
            margin-top: -1.25rem; /* cancels the card's gap while hidden */
            overflow: hidden;
            color: var(--ibmp-accent-hover);
            font-size: .72rem;
            line-height: 1.4;
            text-overflow: ellipsis;
            white-space: nowrap;
            opacity: 0;
            transition: max-height .25s ease, margin-top .25s ease, opacity .25s ease;
        }
        .mp-stat:hover .mp-stat-detail, .mp-stat:focus-visible .mp-stat-detail { max-height: 1.25rem; margin-top: -.85rem; opacity: 1; }
        button.mp-stat[aria-pressed="true"] { outline: 2px solid var(--ibmp-accent); outline-offset: -2px; }
        .mp-stat:hover, .mp-stat:focus-visible { background: var(--ibmp-tint); transform: translateY(-2px); }
        .mp-stat:hover .mp-stat-icon, .mp-stat:focus-visible .mp-stat-icon { color: var(--ibmp-bg); background: var(--ibmp-accent); }
        .mp-stat:hover .mp-stat-arrow, .mp-stat:focus-visible .mp-stat-arrow { opacity: 1; transform: none; }
        .mp-stat.is-dark { color: var(--ibmp-bg); background: var(--ibmp-dark); }
        .mp-stat.is-dark .mp-stat-label, .mp-stat.is-dark .mp-stat-arrow, .mp-stat.is-dark .mp-stat-detail { color: var(--ibmp-on-dark-muted); }
        .mp-stat.is-dark .mp-stat-icon { color: var(--ibmp-bg); background: var(--ibmp-on-dark-overlay); }
        .mp-stat.is-dark[aria-pressed="true"] { outline-color: var(--ibmp-on-dark-muted); }
        .mp-stat.is-dark .ibmp-delta { color: var(--ibmp-on-dark-muted); }
        .mp-stat.is-dark:hover, .mp-stat.is-dark:focus-visible { background: var(--mp-dark-hover); }
        .mp-stat.is-dark:hover .mp-stat-icon, .mp-stat.is-dark:focus-visible .mp-stat-icon { color: var(--ibmp-dark); background: var(--ibmp-bg); }

        /* ---------- Filters ---------- */
        .mp-chips { display: flex; flex-wrap: wrap; gap: .4rem; margin-bottom: 1rem; }
        .mp-chip {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .35rem .8rem;
            border: 1px solid var(--ibmp-line);
            border-radius: 999px;
            color: var(--ibmp-body);
            background: var(--ibmp-bg);
            font-size: .8rem;
            font-weight: 500;
            transition: background-color .2s ease, color .2s ease;
        }
        .mp-chip:hover { color: var(--ibmp-text); background: var(--ibmp-surface); }
        .mp-chip[aria-pressed="true"] { color: var(--ibmp-bg); background: var(--ibmp-accent); border-color: var(--ibmp-accent); }
        .mp-chip-count { display: inline-block; font-size: .72rem; opacity: .8; }

        .mp-filters { display: flex; flex-wrap: wrap; align-items: flex-end; gap: .75rem; margin-bottom: 1rem; }
        .mp-filter-search { flex: 1 1 240px; }

        /* ---------- Table ---------- */
        .mp-table-card { position: relative; }
        .mp-table-card .table-responsive { position: relative; } /* keeps visually-hidden names inside the scroll area */
        .mp-progress { position: absolute; top: 0; left: 1rem; right: 1rem; height: 2px; overflow: hidden; opacity: 0; transition: opacity .2s ease; }
        .mp-progress::after { position: absolute; inset: 0; width: 35%; background: var(--ibmp-accent); content: ''; }
        .is-loading > .mp-progress { opacity: 1; }
        .is-loading > .mp-progress::after { animation: mp-progress 1s ease-in-out infinite; }
        @keyframes mp-progress { from { transform: translateX(-100%); } to { transform: translateX(300%); } }

        #marketing-plans-table tbody { transition: opacity .2s ease; }
        .mp-table-card.is-loading #marketing-plans-table tbody:not(.is-skeleton) { opacity: .5; }
        #marketing-plans-table tbody tr[data-url] { cursor: pointer; }
        #marketing-plans-table td:first-child { min-width: 180px; }
        #marketing-plans-table .marketing-plan-actions { text-align: right; }

        .mp-skeleton { display: block; height: 12px; border-radius: 6px; background: var(--ibmp-tint); animation: mp-pulse 1.2s ease-in-out infinite alternate; }
        @keyframes mp-pulse { to { opacity: .4; } }

        .mp-plan-name { color: var(--ibmp-text); font-weight: 500; text-decoration: none; }
        .mp-plan-name:hover { color: var(--ibmp-accent); }
        .mp-plan-objective { display: block; max-width: 260px; overflow: hidden; color: var(--ibmp-faint); font-size: .78rem; text-overflow: ellipsis; white-space: nowrap; }
        .mp-muted { color: var(--ibmp-faint); font-size: .8rem; white-space: nowrap; }
        .mp-avatar { width: 30px; height: 30px; display: inline-grid; place-items: center; border-radius: 50%; background: var(--ibmp-tint); font-size: .72rem; font-weight: 600; }
        .mp-dots { width: 34px; height: 34px; color: var(--ibmp-body); }
        .mp-dots:hover, .mp-dots.show { color: var(--ibmp-text); background: var(--ibmp-tint); }
        .mp-danger, .mp-danger:hover, .mp-danger:focus { color: var(--ibmp-danger-solid); }
        .mp-danger:hover, .mp-danger:focus { background: var(--ibmp-warm); }
        .mp-danger:active { color: var(--ibmp-bg); background: var(--ibmp-danger-solid); }

        .mp-table-foot { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .75rem; padding-top: 1rem; color: var(--ibmp-body); font-size: .82rem; }
        .mp-table-foot .pagination { margin: 0; }

        /* Added / edited row: tint wave across the cells; changed cells slide in */
        tr.mp-wave > td { animation: mp-wave 1.2s ease-out calc(var(--i, 0) * 60ms) backwards; }
        @keyframes mp-wave { 0%, 100% { background-color: transparent; } 25% { background-color: var(--ibmp-tint); } }
        tr.mp-wave > td.mp-changed { animation: mp-wave 1.2s ease-out calc(var(--i, 0) * 60ms) backwards, mp-slide-in .4s var(--ibmp-ease-morph); }
        @keyframes mp-slide-in { from { opacity: 0; transform: translateY(8px); } }

        /* Small and touch screens have no hover: the detail line always shows */
        @media (max-width: 899.98px), (hover: none) {
            .mp-stat .mp-stat-detail, .mp-stat:hover .mp-stat-detail, .mp-stat:focus-visible .mp-stat-detail { max-height: none; margin-top: -.85rem; white-space: normal; opacity: 1; }
            .mp-stat-arrow { display: none; }
        }

        @media (max-width: 575.98px) {
            .mp-stat { padding: 1rem; }
            .mp-stat-value { font-size: 1.3rem; }
        }

        @media (prefers-reduced-motion: reduce) {
            .mp-stat:hover, .mp-stat:focus-visible, .mp-stat-arrow { transform: none; }
            .mp-stat-arrow, .mp-stat-detail { transition: none; }
            .mp-progress::after { width: 100%; }
        }

        /* ---------- Calendar ---------- */
        .flatpickr-wrapper { display: block; width: 100%; }
        .form-control.flatpickr-alt[readonly] { background-color: var(--ibmp-bg); }
        .flatpickr-day.selected, .flatpickr-day.selected:hover { background: var(--ibmp-accent); border-color: var(--ibmp-accent); }
    </style>
@endpush

@section('content')
    @php
        $statCards = [
            ['key' => 'total', 'label' => 'Total plans', 'icon' => 'ti-clipboard-list', 'statuses' => '', 'value' => $summary['total'], 'detail' => 'added in the last 30 days'],
            ['key' => 'pending', 'label' => 'Pending approval', 'icon' => 'ti-hourglass', 'statuses' => 'Pending Approval', 'value' => $summary['counts']['Pending Approval'], 'detail' => 'Waiting for a decision · View'],
            ['key' => 'active', 'label' => 'Active plans', 'icon' => 'ti-player-play', 'statuses' => 'Active', 'value' => $summary['counts']['Active'], 'detail' => 'Running now · View'],
            ['key' => 'ceiling', 'label' => 'Approved ceiling', 'icon' => 'ti-wallet', 'statuses' => 'Approved,Active', 'value' => $summary['ceiling'], 'detail' => 'Active and approved plans'],
        ];
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="h4 mb-1">Marketing plans</h2>
            <p class="text-muted small mb-0">Set targets, assumptions and the working budget for each period.</p>
        </div>
        @can('add marketing plan')
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-marketing-plan-modal" id="btn-add-marketing-plan">
                <i class="ti ti-plus me-1" aria-hidden="true"></i> New Plan
            </button>
        @endcan
    </div>

    <div class="row g-3 mb-4">
        @foreach ($statCards as $card)
            <div class="col-6 col-xl-3">
                <button type="button" class="mp-stat {{ $loop->first ? 'is-dark' : '' }}" data-filter-statuses="{{ $card['statuses'] }}" data-label="{{ $card['label'] }}"
                    aria-label="{{ $card['label'] }}: {{ $card['key'] === 'ceiling' ? 'LKR ' : '' }}{{ number_format($card['value']) }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                    <span class="mp-stat-top">
                        <span class="mp-stat-label">{{ $card['label'] }}</span>
                        <span class="mp-stat-icon"><i class="ti {{ $card['icon'] }}" aria-hidden="true"></i></span>
                    </span>
                    <span class="mp-stat-value" data-stat="{{ $card['key'] }}" data-value="{{ $card['value'] }}">{{ $card['key'] === 'ceiling' ? 'LKR ' : '' }}{{ number_format($card['value']) }}</span>
                    <span class="mp-stat-detail" aria-hidden="true">@if ($loop->first)<span id="recent-plans">{{ $summary['recent'] }}</span> @endif{{ $card['detail'] }}</span>
                    <i class="ti ti-arrow-up-right mp-stat-arrow" aria-hidden="true"></i>
                </button>
            </div>
        @endforeach
    </div>

    <div class="card mp-table-card" id="marketing-plans-card">
        <div class="mp-progress" aria-hidden="true"></div>
        <div class="card-body">
            <div class="mp-chips" role="group" aria-label="Filter by status">
                <button type="button" class="mp-chip" data-filter-statuses="" aria-pressed="true">
                    All <span class="mp-chip-count" data-chip="All">{{ $summary['total'] }}</span>
                </button>
                @foreach ($summary['counts'] as $status => $count)
                    <button type="button" class="mp-chip" data-filter-statuses="{{ $status }}" aria-pressed="false">
                        {{ $status }} <span class="mp-chip-count" data-chip="{{ $status }}">{{ $count }}</span>
                    </button>
                @endforeach
            </div>

            <div class="mp-filters">
                <input type="hidden" id="filter-statuses" autocomplete="off">
                <div class="mp-filter-search">
                    <label for="filter-search" class="form-label">Search</label>
                    <input type="search" class="form-control" id="filter-search" placeholder="Plan, objective, status or creator" autocomplete="off">
                </div>
                <div>
                    <label for="filter-from" class="form-label">Period from</label>
                    <input type="date" class="form-control" id="filter-from" placeholder="Select date" autocomplete="off">
                </div>
                <div>
                    <label for="filter-to" class="form-label">Period to</label>
                    <input type="date" class="form-control" id="filter-to" placeholder="Select date" autocomplete="off">
                </div>
                <button type="button" class="btn btn-link" id="btn-clear-filters" hidden>Clear filters</button>
            </div>

            {!! $dataTable->table() !!}
        </div>
    </div>

    <!-- Add Marketing Plan Modal -->
    <div class="modal fade mp-modal" id="add-marketing-plan-modal" tabindex="-1" aria-labelledby="add-marketing-plan-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="add-marketing-plan-form" action="{{ route('marketing-plans.store') }}" method="POST" data-ajax-form>
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold" id="add-marketing-plan-title">Add Marketing Plan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-4">
                            <div class="col-lg-7">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label for="add-name" class="form-label">Plan name</label>
                                        <input type="text" class="form-control" id="add-name" name="name" maxlength="200" required>
                                    </div>

                                    <div class="col-sm-7">
                                        <label for="add-objective" class="form-label">Objective</label>
                                        <input type="text" class="form-control" id="add-objective" name="objective" maxlength="255" list="add-objectives">
                                        <datalist id="add-objectives">
                                            <option value="Lead Generation"></option>
                                            <option value="Conversion"></option>
                                            <option value="Awareness"></option>
                                            <option value="Retargeting"></option>
                                        </datalist>
                                    </div>

                                    <div class="col-sm-5">
                                        {{-- TODO: replace with a select when the Business Items module is connected --}}
                                        <label for="add-business-item" class="form-label">Business item</label>
                                        <input type="text" class="form-control" id="add-business-item" value="Not linked yet" disabled>
                                    </div>

                                    <div class="col-sm-6">
                                        <label for="add-period-start" class="form-label">Period start</label>
                                        <input type="date" class="form-control" id="add-period-start" placeholder="Select date" name="period_start">
                                    </div>

                                    <div class="col-sm-6">
                                        <label for="add-period-end" class="form-label">Period end</label>
                                        <input type="date" class="form-control" id="add-period-end" placeholder="Select date" name="period_end">
                                    </div>

                                    <div class="col-12">
                                        <span class="form-label d-block" id="add-source-label">Assumption source</span>
                                        <div class="mp-segmented" role="radiogroup" aria-labelledby="add-source-label">
                                            <input type="radio" class="btn-check" name="assumption_source" id="add-source-historical" value="Historical" checked>
                                            <label for="add-source-historical">Historical</label>
                                            <input type="radio" class="btn-check" name="assumption_source" id="add-source-industry" value="Industry">
                                            <label for="add-source-industry">Industry</label>
                                            <input type="radio" class="btn-check" name="assumption_source" id="add-source-manual" value="Manual">
                                            <label for="add-source-manual">Manual</label>
                                        </div>
                                        <button type="button" class="btn btn-link btn-sm" id="add-load-benchmarks" aria-expanded="false" aria-controls="add-benchmarks">
                                            <i class="ti ti-history me-1" aria-hidden="true"></i>Load from benchmarks
                                        </button>
                                        <div class="mp-benchmarks" id="add-benchmarks" hidden>
                                            <div class="form-check mb-2">
                                                <input type="checkbox" class="form-check-input" id="add-benchmark-cpl" checked>
                                                <label class="form-check-label small" for="add-benchmark-cpl">Also use the benchmark's cost per lead</label>
                                            </div>
                                            <div id="add-benchmark-list" role="status" aria-live="polite"></div>
                                        </div>
                                    </div>

                                    <div class="col-sm-6">
                                        <label for="add-lead-rate" class="form-label">Lead → qualified (%)</label>
                                        <input type="number" class="form-control" id="add-lead-rate" name="lead_to_qualified_rate" min="0.1" max="100" step="0.1">
                                    </div>

                                    <div class="col-sm-6">
                                        <label for="add-enroll-rate" class="form-label">Qualified → enrolled (%)</label>
                                        <input type="number" class="form-control" id="add-enroll-rate" name="qualified_to_conversion_rate" min="0.1" max="100" step="0.1">
                                    </div>

                                    <div class="col-12 mt-2" id="add-adjusted" role="status" hidden><span class="mp-adjusted">Adjusted from benchmark</span></div>

                                    <div class="col-12">
                                        <label for="add-note" class="form-label">Assumption note</label>
                                        <input type="text" class="form-control" id="add-note" name="assumption_note" maxlength="255">
                                    </div>

                                    <div class="col-sm-6">
                                        <label for="add-enrollment" class="form-label">Target enrollment</label>
                                        <input type="number" class="form-control" id="add-enrollment" name="target_enrollment" min="1" max="1000000" step="1">
                                    </div>

                                    <div class="col-sm-6">
                                        <label for="add-revenue" class="form-label">Target revenue (LKR)</label>
                                        <input type="text" inputmode="decimal" class="form-control mp-money" id="add-revenue" name="target_revenue">
                                    </div>

                                    <div class="col-sm-6">
                                        <label for="add-cpl" class="form-label">Expected CPL (LKR)</label>
                                        <input type="text" inputmode="decimal" class="form-control mp-money" id="add-cpl" name="expected_cpl">
                                    </div>

                                    <div class="col-sm-6">
                                        <label for="add-reserve" class="form-label">Testing reserve (LKR)</label>
                                        <input type="text" inputmode="decimal" class="form-control mp-money" id="add-reserve" name="testing_reserve">
                                        <button type="button" class="btn btn-link btn-sm px-0" id="add-auto-reserve" aria-pressed="false">Use 10% of base media</button>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-5">
                                <section class="mp-live" aria-label="Live funnel">
                                    <h6>Live funnel</h6>
                                    <div class="mp-bar-row">
                                        <span>Leads needed</span><strong data-live="leads">0</strong>
                                        <span class="mp-bar"><span data-bar="leads"></span></span>
                                    </div>
                                    <div class="mp-bar-row">
                                        <span>Qualified</span><strong data-live="qualified">0</strong>
                                        <span class="mp-bar"><span data-bar="qualified"></span></span>
                                    </div>
                                    <div class="mp-bar-row">
                                        <span>Enrolled</span><strong data-live="enrolled">0</strong>
                                        <span class="mp-bar"><span data-bar="enrolled"></span></span>
                                    </div>
                                    <dl class="mp-facts">
                                        <div><dt>Overall conversion</dt><dd data-live="overall">0%</dd></div>
                                        <div><dt>Base media</dt><dd data-live="base-media">0</dd></div>
                                        <div><dt>Testing reserve</dt><dd data-live="reserve">0</dd></div>
                                        <div><dt>Cost per enrollment</dt><dd data-live="cost">0</dd></div>
                                    </dl>
                                    <div class="mp-ceiling">
                                        <span>Working ceiling</span>
                                        <strong>LKR <span data-live="ceiling">0</span></strong>
                                        <span class="mp-stack" aria-hidden="true"><span data-bar="base-media"></span><span data-bar="reserve"></span></span>
                                        <small>Base media + testing reserve</small>
                                    </div>
                                </section>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="save_type" value="draft" class="btn mp-btn-draft" data-loading="Saving" data-success="Saved">Save as draft</button>
                        <button type="submit" name="save_type" value="submit" class="btn btn-primary" data-loading="Submitting" data-success="Submitted">Submit for approval</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Marketing Plan Modal -->
    <div class="modal fade mp-modal" id="edit-marketing-plan-modal" tabindex="-1" aria-labelledby="edit-marketing-plan-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="edit-marketing-plan-form" action="{{ route('marketing-plans.update') }}" method="POST" data-ajax-form>
                    @method('PUT')
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold" id="edit-marketing-plan-title">Edit Marketing Plan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="edit-id" name="id">
                        <div class="mp-notice" id="edit-notice" hidden><i class="ti ti-info-circle" aria-hidden="true"></i><span></span></div>

                        <div class="row g-4">
                            <div class="col-lg-7">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label for="edit-name" class="form-label">Plan name</label>
                                        <input type="text" class="form-control" id="edit-name" name="name" maxlength="200" required>
                                    </div>

                                    <div class="col-sm-7">
                                        <label for="edit-objective" class="form-label">Objective</label>
                                        <input type="text" class="form-control" id="edit-objective" name="objective" maxlength="255" list="edit-objectives">
                                        <datalist id="edit-objectives">
                                            <option value="Lead Generation"></option>
                                            <option value="Conversion"></option>
                                            <option value="Awareness"></option>
                                            <option value="Retargeting"></option>
                                        </datalist>
                                    </div>

                                    <div class="col-sm-5">
                                        {{-- TODO: replace with a select when the Business Items module is connected --}}
                                        <label for="edit-business-item" class="form-label">Business item</label>
                                        <input type="text" class="form-control" id="edit-business-item" value="Not linked yet" disabled>
                                    </div>

                                    <div class="col-sm-6">
                                        <label for="edit-period-start" class="form-label">Period start</label>
                                        <input type="date" class="form-control" id="edit-period-start" placeholder="Select date" name="period_start">
                                    </div>

                                    <div class="col-sm-6">
                                        <label for="edit-period-end" class="form-label">Period end</label>
                                        <input type="date" class="form-control" id="edit-period-end" placeholder="Select date" name="period_end">
                                    </div>

                                    <div class="col-12">
                                        <span class="form-label d-block" id="edit-source-label">Assumption source</span>
                                        <div class="mp-segmented" role="radiogroup" aria-labelledby="edit-source-label">
                                            <input type="radio" class="btn-check" name="assumption_source" id="edit-source-historical" value="Historical" checked>
                                            <label for="edit-source-historical">Historical</label>
                                            <input type="radio" class="btn-check" name="assumption_source" id="edit-source-industry" value="Industry">
                                            <label for="edit-source-industry">Industry</label>
                                            <input type="radio" class="btn-check" name="assumption_source" id="edit-source-manual" value="Manual">
                                            <label for="edit-source-manual">Manual</label>
                                        </div>
                                        <button type="button" class="btn btn-link btn-sm" id="edit-load-benchmarks" aria-expanded="false" aria-controls="edit-benchmarks">
                                            <i class="ti ti-history me-1" aria-hidden="true"></i>Load from benchmarks
                                        </button>
                                        <div class="mp-benchmarks" id="edit-benchmarks" hidden>
                                            <div class="form-check mb-2">
                                                <input type="checkbox" class="form-check-input" id="edit-benchmark-cpl" checked>
                                                <label class="form-check-label small" for="edit-benchmark-cpl">Also use the benchmark's cost per lead</label>
                                            </div>
                                            <div id="edit-benchmark-list" role="status" aria-live="polite"></div>
                                        </div>
                                    </div>

                                    <div class="col-sm-6">
                                        <label for="edit-lead-rate" class="form-label">Lead → qualified (%)</label>
                                        <input type="number" class="form-control" id="edit-lead-rate" name="lead_to_qualified_rate" min="0.1" max="100" step="0.1">
                                    </div>

                                    <div class="col-sm-6">
                                        <label for="edit-enroll-rate" class="form-label">Qualified → enrolled (%)</label>
                                        <input type="number" class="form-control" id="edit-enroll-rate" name="qualified_to_conversion_rate" min="0.1" max="100" step="0.1">
                                    </div>

                                    <div class="col-12 mt-2" id="edit-adjusted" role="status" hidden><span class="mp-adjusted">Adjusted from benchmark</span></div>

                                    <div class="col-12">
                                        <label for="edit-note" class="form-label">Assumption note</label>
                                        <input type="text" class="form-control" id="edit-note" name="assumption_note" maxlength="255">
                                    </div>

                                    <div class="col-sm-6">
                                        <label for="edit-enrollment" class="form-label">Target enrollment</label>
                                        <input type="number" class="form-control" id="edit-enrollment" name="target_enrollment" min="1" max="1000000" step="1">
                                    </div>

                                    <div class="col-sm-6">
                                        <label for="edit-revenue" class="form-label">Target revenue (LKR)</label>
                                        <input type="text" inputmode="decimal" class="form-control mp-money" id="edit-revenue" name="target_revenue">
                                    </div>

                                    <div class="col-sm-6">
                                        <label for="edit-cpl" class="form-label">Expected CPL (LKR)</label>
                                        <input type="text" inputmode="decimal" class="form-control mp-money" id="edit-cpl" name="expected_cpl">
                                    </div>

                                    <div class="col-sm-6">
                                        <label for="edit-reserve" class="form-label">Testing reserve (LKR)</label>
                                        <input type="text" inputmode="decimal" class="form-control mp-money" id="edit-reserve" name="testing_reserve">
                                        <button type="button" class="btn btn-link btn-sm px-0" id="edit-auto-reserve" aria-pressed="false">Use 10% of base media</button>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-5">
                                <section class="mp-live" aria-label="Live funnel">
                                    <h6>Live funnel</h6>
                                    <div class="mp-bar-row">
                                        <span>Leads needed</span><strong data-live="leads">0</strong>
                                        <span class="mp-bar"><span data-bar="leads"></span></span>
                                    </div>
                                    <div class="mp-bar-row">
                                        <span>Qualified</span><strong data-live="qualified">0</strong>
                                        <span class="mp-bar"><span data-bar="qualified"></span></span>
                                    </div>
                                    <div class="mp-bar-row">
                                        <span>Enrolled</span><strong data-live="enrolled">0</strong>
                                        <span class="mp-bar"><span data-bar="enrolled"></span></span>
                                    </div>
                                    <dl class="mp-facts">
                                        <div><dt>Overall conversion</dt><dd data-live="overall">0%</dd></div>
                                        <div><dt>Base media</dt><dd data-live="base-media">0</dd></div>
                                        <div><dt>Testing reserve</dt><dd data-live="reserve">0</dd></div>
                                        <div><dt>Cost per enrollment</dt><dd data-live="cost">0</dd></div>
                                    </dl>
                                    <div class="mp-ceiling">
                                        <span>Working ceiling</span>
                                        <strong>LKR <span data-live="ceiling">0</span></strong>
                                        <span class="mp-stack" aria-hidden="true"><span data-bar="base-media"></span><span data-bar="reserve"></span></span>
                                        <small>Base media + testing reserve</small>
                                    </div>
                                </section>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="save_type" value="draft" class="btn mp-btn-draft" data-loading="Saving" data-success="Saved">Save as draft</button>
                        <button type="submit" name="save_type" value="submit" class="btn btn-primary" data-loading="Submitting" data-success="Submitted">Submit for approval</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    {!! $dataTable->scripts() !!}

    <script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js"></script>

    <script>
        $(function() {
            var table = LaravelDataTables['marketing-plans-table'];

            var Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: function(toast) {
                    toast.addEventListener('mouseenter', Swal.stopTimer);
                    toast.addEventListener('mouseleave', Swal.resumeTimer);
                }
            });

            // Calendars: people see "December 15, 2026", the form sends "2026-12-15"
            var dateOptions = {
                altInput: true,
                altFormat: 'F j, Y',
                dateFormat: 'Y-m-d',
                altInputClass: 'form-control flatpickr-alt',
                disableMobile: true,
                static: true // keeps the calendar usable inside the modal
            };

            var addEnd = flatpickr('#add-period-end', $.extend({}, dateOptions, {
                minDate: 'today'
            }));
            var addStart = flatpickr('#add-period-start', $.extend({}, dateOptions, {
                minDate: 'today', // a new plan can't start in the past
                onChange: function(dates, value) {
                    addEnd.set('minDate', value || 'today');
                }
            }));

            var editEnd = flatpickr('#edit-period-end', dateOptions);
            var editStart = flatpickr('#edit-period-start', $.extend({}, dateOptions, {
                onChange: function(dates, value) {
                    editEnd.set('minDate', value || null);
                }
            }));

            var filterFrom = flatpickr('#filter-from', dateOptions);
            var filterTo = flatpickr('#filter-to', dateOptions);

            $('#add-period-start, #add-period-end, #edit-period-start, #edit-period-end').on('change', function() {
                $(this).valid();
            });

            function toNumber(value) {
                return parseFloat(String(value).replace(/,/g, '')) || 0;
            }

            // 1500000 → "1,500,000"
            function money(value) {
                value = Math.round(value * 100) / 100;
                var decimals = value % 1 ? 2 : 0;

                return value.toLocaleString('en-US', { minimumFractionDigits: decimals, maximumFractionDigits: decimals });
            }

            function countUp(element, from, to, format) {
                if (IBMP.reducedMotion()) {
                    $(element).text(format(to));
                    return;
                }

                $({ value: from }).animate({ value: to }, {
                    duration: 700,
                    step: function(value) {
                        $(element).text(format(Math.round(value)));
                    },
                    complete: function() {
                        $(element).text(format(to));
                    }
                });
            }

            // The server needs plain numbers: "1,500,000" → "1500000"
            function planFormData(form) {
                var formData = new FormData(form);

                $(form).find('.mp-money').each(function() {
                    formData.set(this.name, $(this).val().replace(/,/g, ''));
                });

                return formData;
            }

            // 2690000 → "LKR 2.69M"
            function compactMoney(value) {
                if (value >= 1000000000) return 'LKR ' + +(value / 1000000000).toFixed(2) + 'B';
                if (value >= 1000000) return 'LKR ' + +(value / 1000000).toFixed(2) + 'M';
                if (value >= 1000) return 'LKR ' + +(value / 1000).toFixed(2) + 'K';

                return 'LKR ' + money(value);
            }

            // Same formulas as App\Support\MarketingPlanCalculator::calculate(): change both together.
            function updateFunnel(prefix) {
                var $modal = $('#' + prefix + '-marketing-plan-modal');
                var enrollment = Math.floor(toNumber($('#' + prefix + '-enrollment').val()));
                var leadRate = Math.round(toNumber($('#' + prefix + '-lead-rate').val()) * 10);
                var enrollRate = Math.round(toNumber($('#' + prefix + '-enroll-rate').val()) * 10);
                var ready = enrollment > 0 && leadRate > 0 && enrollRate > 0;

                var leads = ready ? Math.ceil(enrollment * 1000000 / (leadRate * enrollRate)) : 0;
                var qualified = ready ? Math.ceil(enrollment * 1000 / enrollRate) : 0;
                var baseMedia = Math.round(leads * toNumber($('#' + prefix + '-cpl').val()) * 100) / 100;

                if ($('#' + prefix + '-auto-reserve').attr('aria-pressed') === 'true') {
                    $('#' + prefix + '-reserve').val(money(baseMedia * 0.1));
                }

                var reserve = toNumber($('#' + prefix + '-reserve').val());
                var ceiling = baseMedia + reserve;

                $modal.find('[data-live="leads"]').text(leads.toLocaleString('en-US'));
                $modal.find('[data-live="qualified"]').text(qualified.toLocaleString('en-US'));
                $modal.find('[data-live="enrolled"]').text(enrollment.toLocaleString('en-US'));
                $modal.find('[data-live="overall"]').text(+(leadRate * enrollRate / 10000).toFixed(2) + '%');
                $modal.find('[data-live="base-media"]').text(money(baseMedia));
                $modal.find('[data-live="reserve"]').text(money(reserve));
                $modal.find('[data-live="cost"]').text(money(enrollment > 0 ? ceiling / enrollment : 0));
                $modal.find('[data-live="ceiling"]').text(money(ceiling));

                $modal.find('[data-bar="leads"]').css('width', leads ? '100%' : 0);
                $modal.find('[data-bar="qualified"]').css('width', leads ? qualified / leads * 100 + '%' : 0);
                $modal.find('[data-bar="enrolled"]').css('width', leads ? enrollment / leads * 100 + '%' : 0);
                $modal.find('[data-bar="base-media"]').css('width', ceiling ? baseMedia / ceiling * 100 + '%' : 0);
                $modal.find('[data-bar="reserve"]').css('width', ceiling ? reserve / ceiling * 100 + '%' : 0);

                // Rates changed after a benchmark was loaded
                var benchmark = $modal.data('benchmark');
                $('#' + prefix + '-adjusted').prop('hidden', !benchmark
                    || (Math.round(benchmark.lead_to_qualified_rate * 10) === leadRate && Math.round(benchmark.qualified_to_conversion_rate * 10) === enrollRate));
            }

            function setAutoReserve(prefix, on) {
                $('#' + prefix + '-auto-reserve')
                    .attr('aria-pressed', on ? 'true' : 'false')
                    .text(on ? 'Auto: 10% of base media' : 'Use 10% of base media');
            }

            function closeBenchmarks(prefix) {
                $('#' + prefix + '-benchmarks').prop('hidden', true);
                $('#' + prefix + '-load-benchmarks').attr('aria-expanded', 'false');
            }

            // "Load from benchmarks" is only for the Historical source
            function updateSource(prefix) {
                var historical = $('#' + prefix + '-source-historical').is(':checked');

                $('#' + prefix + '-load-benchmarks').prop('hidden', !historical);

                if (!historical) {
                    closeBenchmarks(prefix);
                    $('#' + prefix + '-marketing-plan-modal').removeData('benchmark');
                }

                updateFunnel(prefix);
            }

            function loadBenchmarks(prefix) {
                var $list = $('#' + prefix + '-benchmark-list').text('Loading benchmarks…');

                $('#' + prefix + '-benchmarks').prop('hidden', false);
                $('#' + prefix + '-load-benchmarks').attr('aria-expanded', 'true');

                $.ajax({
                    url: "{{ route('marketing-plans.benchmarks') }}",
                    method: 'GET',
                    success: function(response) {
                        $list.text(response.benchmarks.length ? '' : 'No historical benchmarks yet.');

                        $.each(response.benchmarks, function(index, benchmark) {
                            var title = [benchmark.period, benchmark.audience, benchmark.location].filter(Boolean).join(' · ');
                            var results = benchmark.leads + ' leads → ' + benchmark.qualified_leads + ' qualified → '
                                + benchmark.conversions + ' conversions · LKR ' + money(benchmark.spend) + ' spent';
                            var rates = benchmark.usable
                                ? benchmark.lead_to_qualified_rate + '% qualified · ' + benchmark.qualified_to_conversion_rate
                                    + '% enrolled · LKR ' + money(benchmark.cpl) + ' per lead'
                                : 'Not enough data to use these rates';

                            $('<button type="button" class="mp-benchmark"></button>')
                                .prop('disabled', !benchmark.usable)
                                .data({ benchmark: benchmark, title: title })
                                .append($('<strong></strong>').text(title), $('<small></small>').text(results), $('<small></small>').text(rates))
                                .appendTo($list);
                        });
                    },
                    error: function() {
                        $list.text('Benchmarks could not be loaded. Close and try again.');
                    }
                });
            }

            // Only "Submit for approval" needs every field; a draft needs just the name
            function isSubmitting(element) {
                var button = $(element.form).validate().submitButton;

                return !!button && button.value === 'submit';
            }

            // An empty field of a draft stays empty instead of becoming 0
            function moneyOrEmpty(value) {
                return value === '' ? '' : money(value);
            }

            function setupPlanForm(prefix) {
                var $form = $('#' + prefix + '-marketing-plan-form');

                $form.on('input', function() {
                    updateFunnel(prefix);
                });

                $form.on('change', '[name="assumption_source"]', function() {
                    updateSource(prefix);
                });

                $form.on('blur', '.mp-money', function() {
                    if ($(this).val() && $(this).valid()) {
                        $(this).val(money(toNumber($(this).val())));
                    }
                });

                $('#' + prefix + '-reserve').on('input', function() {
                    setAutoReserve(prefix, false);
                    updateFunnel(prefix);
                });

                $('#' + prefix + '-auto-reserve').on('click', function() {
                    setAutoReserve(prefix, true);
                    updateFunnel(prefix);
                });

                $('#' + prefix + '-load-benchmarks').on('click', function() {
                    if ($('#' + prefix + '-benchmarks').prop('hidden')) {
                        loadBenchmarks(prefix);
                    } else {
                        closeBenchmarks(prefix);
                    }
                });

                $('#' + prefix + '-benchmark-list').on('click', '.mp-benchmark', function() {
                    var benchmark = $(this).data('benchmark');

                    $('#' + prefix + '-lead-rate').val(benchmark.lead_to_qualified_rate);
                    $('#' + prefix + '-enroll-rate').val(benchmark.qualified_to_conversion_rate);
                    $('#' + prefix + '-note').val(('Based on benchmark: ' + $(this).data('title')).slice(0, 255));

                    if ($('#' + prefix + '-benchmark-cpl').is(':checked')) {
                        $('#' + prefix + '-cpl').val(money(benchmark.cpl));
                    }

                    $('#' + prefix + '-marketing-plan-modal').data('benchmark', benchmark);
                    closeBenchmarks(prefix);
                    $('#' + prefix + '-load-benchmarks').trigger('focus');
                    updateFunnel(prefix);
                    $form.find('.is-invalid').each(function() {
                        $(this).valid();
                    });
                });

                // Keep the modal open while the form is saving
                $('#' + prefix + '-marketing-plan-modal').on('hide.bs.modal', function(event) {
                    if ($form.hasClass('is-busy')) {
                        event.preventDefault();
                    }
                });
            }

            function findRow(id) {
                return $('#marketing-plans-table tbody tr[data-id="' + id + '"]');
            }

            // Stat cards and status chips after a plan is added, edited or deleted
            function updateSummary(summary) {
                var totals = {
                    total: summary.total,
                    pending: summary.counts['Pending Approval'],
                    active: summary.counts['Active'],
                    ceiling: summary.ceiling
                };

                $('#recent-plans').text(summary.recent);

                $('[data-stat]').each(function() {
                    var $stat = $(this);
                    var key = $stat.attr('data-stat');
                    var oldValue = Number($stat.attr('data-value'));
                    var newValue = totals[key];

                    if (oldValue === newValue) {
                        return;
                    }

                    var $card = $stat.closest('.mp-stat');

                    $stat.attr('data-value', newValue);
                    $card.attr('aria-label', $card.attr('data-label') + ': ' + (key === 'ceiling' ? 'LKR ' : '') + money(newValue));
                    countUp(this, oldValue, newValue, key === 'ceiling' ? compactMoney : money);

                    if (key === 'total' && !IBMP.reducedMotion()) {
                        var $change = $('<span class="ibmp-delta" aria-hidden="true"></span>')
                            .text((newValue > oldValue ? '+' : '−') + Math.abs(newValue - oldValue))
                            .css({ left: this.offsetLeft + this.offsetWidth + 12, bottom: $card[0].offsetHeight - this.offsetTop - this.offsetHeight + 6 })
                            .appendTo($card);

                        setTimeout(function() {
                            $change.remove();
                        }, 1150);
                    }
                });

                $('[data-chip]').each(function() {
                    var $chip = $(this);
                    var status = $chip.attr('data-chip');
                    var count = String(status === 'All' ? summary.total : summary.counts[status]);

                    if ($chip.text() === count) {
                        return;
                    }

                    $chip.text(count).addClass('is-bump');
                    setTimeout(function() {
                        $chip.removeClass('is-bump');
                    }, 520);
                });
            }

            // Tint wave across the saved row; changed cells slide in
            function highlightRow($row, oldCells) {
                $row.children().each(function(index) {
                    this.style.setProperty('--i', index);

                    if (oldCells.length && !$(this).hasClass('marketing-plan-actions') && oldCells[index] !== $(this).text()) {
                        $(this).addClass('mp-changed');
                    }
                });

                $row.addClass('mp-wave');
                setTimeout(function() {
                    $row.removeClass('mp-wave').children().removeClass('mp-changed');
                }, 2000);
            }

            $('[data-stat]').each(function() {
                countUp(this, 0, Number($(this).attr('data-value')), $(this).attr('data-stat') === 'ceiling' ? compactMoney : money);
            });

            // Loading: progress line, and skeleton rows when the first load is slow
            $('#marketing-plans-table').on('preXhr.dt', function() {
                $('#marketing-plans-card').addClass('is-loading');
            }).on('xhr.dt', function() {
                clearTimeout(skeletonTimer);
                $('#marketing-plans-card').removeClass('is-loading');
                $('#marketing-plans-table tbody').removeClass('is-skeleton');
            });

            var skeletonTimer = null;

            if (!table.ajax.json()) {
                $('#marketing-plans-card').addClass('is-loading');
                skeletonTimer = setTimeout(function() {
                    var cells = '<td><span class="mp-skeleton"></span></td>'.repeat($('#marketing-plans-table thead th').length);
                    $('#marketing-plans-table tbody').addClass('is-skeleton').html(('<tr>' + cells + '</tr>').repeat(5));
                    IBMP.announce('Loading plans…');
                }, 300);
            }

            // Filters: sent with every table request by MarketingPlanDataTable::html()
            var searchTimer = null;

            function applyFilters() {
                var statuses = $('#filter-statuses').val();

                $('.mp-chip').each(function() {
                    var pressed = statuses.split(',').includes($(this).attr('data-filter-statuses'));
                    $(this).attr('aria-pressed', pressed ? 'true' : 'false');
                });

                $('.mp-stat').each(function() {
                    $(this).attr('aria-pressed', $(this).attr('data-filter-statuses') === statuses ? 'true' : 'false');
                });

                $('#btn-clear-filters').prop('hidden', !(statuses || $('#filter-from').val() || $('#filter-to').val() || $('#filter-search').val()));
                table.search($('#filter-search').val()).draw();
            }

            $('[data-filter-statuses]').on('click', function() {
                $('#filter-statuses').val($(this).attr('data-filter-statuses'));
                applyFilters();
            });

            $('#filter-from, #filter-to').on('change', applyFilters);

            $('#filter-search').on('input', function() {
                clearTimeout(searchTimer);
                searchTimer = setTimeout(applyFilters, 300);
            });

            $('#btn-clear-filters').on('click', function() {
                clearTimeout(searchTimer);
                $('#filter-statuses, #filter-search').val('');
                filterFrom.clear(false);
                filterTo.clear(false);
                applyFilters();
                $('#filter-search').trigger('focus');
            });

            // Row click opens the detail page
            $('#marketing-plans-table').on('click', 'tbody tr[data-url]', function(event) {
                if ($(event.target).closest('a, button, .marketing-plan-actions').length || String(window.getSelection())) {
                    return;
                }

                window.location.href = $(this).attr('data-url');
            });

            setupPlanForm('add');
            setupPlanForm('edit');

            $('#add-marketing-plan-modal').on('show.bs.modal', function() {
                $('#add-marketing-plan-form').trigger('reset');
                $('#add-marketing-plan-form').validate().submitButton = null;
                addStart.clear();
                addEnd.clear();
                $('#add-marketing-plan-form').validate().resetForm();
                $('#add-marketing-plan-form .is-invalid').removeClass('is-invalid');
                $(this).removeData('benchmark');
                closeBenchmarks('add');
                setAutoReserve('add', true);
                updateSource('add');
            });

            $('#marketing-plans-table').on('click', '.btn-edit-marketing-plan', function() {
                var $button = $(this);
                var status = $button.attr('data-status');
                var nextVersion = Number($button.attr('data-version')) + 1;

                $('#edit-marketing-plan-form').trigger('reset');
                $('#edit-marketing-plan-form').validate().submitButton = null;
                $('#edit-marketing-plan-form').validate().resetForm();
                $('#edit-marketing-plan-form .is-invalid').removeClass('is-invalid');

                $('#edit-id').val($button.attr('data-id'));
                $('#edit-name').val($button.attr('data-name'));
                $('#edit-objective').val($button.attr('data-objective'));
                editEnd.set('minDate', null);
                editStart.setDate($button.attr('data-period_start'), true);
                editEnd.setDate($button.attr('data-period_end'));
                $('#edit-source-' + $button.attr('data-assumption_source').toLowerCase()).prop('checked', true);
                $('#edit-lead-rate').val($button.attr('data-lead_to_qualified_rate'));
                $('#edit-enroll-rate').val($button.attr('data-qualified_to_conversion_rate'));
                $('#edit-note').val($button.attr('data-assumption_note'));
                $('#edit-enrollment').val($button.attr('data-target_enrollment'));
                $('#edit-revenue').val(moneyOrEmpty($button.attr('data-target_revenue')));
                $('#edit-cpl').val(moneyOrEmpty($button.attr('data-expected_cpl')));
                $('#edit-reserve').val(moneyOrEmpty($button.attr('data-testing_reserve')));

                $('#edit-notice').prop('hidden', status === 'Draft').find('span').text(status === 'Pending Approval'
                    ? 'This plan is waiting for approval. Save as draft takes it back; Submit for approval sends your changes.'
                    : 'Saving creates v' + nextVersion + ', which needs approval again.');

                $('#edit-marketing-plan-modal').removeData('benchmark');
                closeBenchmarks('edit');
                setAutoReserve('edit', false);
                updateSource('edit');
                $('#edit-marketing-plan-modal').modal('show');
            });

            $.validator.addMethod('money', function(value, element) {
                return this.optional(element) || /^(\d+|\d{1,3}(,\d{3})+)(\.\d{1,2})?$/.test(value.trim());
            }, 'Please enter an amount, e.g. 1,500,000');

            $.validator.addMethod('notBefore', function(value, element, start) {
                return !value || !$(start).val() || value >= $(start).val();
            }, 'End date must be on or after the start date');

            $('#add-marketing-plan-form').validate({
                ignore: '.flatpickr-alt',
                rules: {
                    name: {
                        required: true,
                        maxlength: 200
                    },
                    objective: {
                        maxlength: 255
                    },
                    period_start: {
                        required: isSubmitting
                    },
                    period_end: {
                        required: isSubmitting,
                        notBefore: '#add-period-start'
                    },
                    lead_to_qualified_rate: {
                        required: isSubmitting,
                        min: 0.1,
                        max: 100,
                        step: 0.1
                    },
                    qualified_to_conversion_rate: {
                        required: isSubmitting,
                        min: 0.1,
                        max: 100,
                        step: 0.1
                    },
                    assumption_note: {
                        required: function(element) {
                            return isSubmitting(element) && $('#add-source-manual').is(':checked');
                        },
                        maxlength: 255
                    },
                    target_enrollment: {
                        required: isSubmitting,
                        digits: true,
                        min: 1,
                        max: 1000000
                    },
                    target_revenue: {
                        required: isSubmitting,
                        money: true
                    },
                    expected_cpl: {
                        required: isSubmitting,
                        money: true
                    },
                    testing_reserve: {
                        required: isSubmitting,
                        money: true
                    }
                },
                messages: {
                    name: {
                        required: 'Please enter plan name'
                    },
                    period_start: {
                        required: 'Please select start date'
                    },
                    period_end: {
                        required: 'Please select end date'
                    },
                    lead_to_qualified_rate: {
                        required: 'Please enter rate',
                        step: 'Use one decimal at most'
                    },
                    qualified_to_conversion_rate: {
                        required: 'Please enter rate',
                        step: 'Use one decimal at most'
                    },
                    assumption_note: {
                        required: 'Please explain the manual assumption'
                    },
                    target_enrollment: {
                        required: 'Please enter target enrollment'
                    },
                    target_revenue: {
                        required: 'Please enter target revenue'
                    },
                    expected_cpl: {
                        required: 'Please enter expected CPL'
                    },
                    testing_reserve: {
                        required: 'Please enter testing reserve'
                    }
                },
                errorElement: 'div',
                errorClass: 'text-danger small',
                highlight: function(element) {
                    $(element).addClass('is-invalid').next('.flatpickr-alt').addClass('is-invalid');
                },
                unhighlight: function(element) {
                    $(element).removeClass('is-invalid').next('.flatpickr-alt').removeClass('is-invalid');
                },
                errorPlacement: function(error, element) {
                    var $visible = element.next('.flatpickr-alt');
                    error.insertAfter($visible.length ? $visible : element);
                },
                submitHandler: function(form) {
                    var $button = $(this.submitButton);
                    var $otherButton = $(form).find('[type="submit"]').not($button);

                    $.ajax({
                        url: form.action,
                        method: 'POST',
                        data: planFormData(form),
                        processData: false,
                        contentType: false,
                        beforeSend: function() {
                            $(form).addClass('is-busy');
                            IBMP.button.loading($button[0]);
                            $otherButton.prop('disabled', true);
                        },
                        success: function(response) {
                            IBMP.button.success($button[0], function() {
                                $(form).removeClass('is-busy');
                                IBMP.button.reset($button[0]);
                                $otherButton.prop('disabled', false);
                                $('#add-marketing-plan-modal').modal('hide');
                                Toast.fire({
                                    icon: 'success',
                                    title: response.message
                                });
                                table.ajax.reload(function() {
                                    updateSummary(response.summary);
                                    highlightRow(findRow(response.id), []);
                                }, false);
                            });
                        },
                        error: function(xhr) {
                            $(form).removeClass('is-busy');
                            IBMP.button.reset($button[0]);
                            $otherButton.prop('disabled', false);
                            var errorMessage = 'Something went wrong.';
                            if (xhr.responseJSON?.message) {
                                errorMessage = xhr.responseJSON.message;
                            }
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: errorMessage
                            });
                        }
                    });
                }
            });

            $('#edit-marketing-plan-form').validate({
                ignore: '.flatpickr-alt',
                rules: {
                    name: {
                        required: true,
                        maxlength: 200
                    },
                    objective: {
                        maxlength: 255
                    },
                    period_start: {
                        required: isSubmitting
                    },
                    period_end: {
                        required: isSubmitting,
                        notBefore: '#edit-period-start'
                    },
                    lead_to_qualified_rate: {
                        required: isSubmitting,
                        min: 0.1,
                        max: 100,
                        step: 0.1
                    },
                    qualified_to_conversion_rate: {
                        required: isSubmitting,
                        min: 0.1,
                        max: 100,
                        step: 0.1
                    },
                    assumption_note: {
                        required: function(element) {
                            return isSubmitting(element) && $('#edit-source-manual').is(':checked');
                        },
                        maxlength: 255
                    },
                    target_enrollment: {
                        required: isSubmitting,
                        digits: true,
                        min: 1,
                        max: 1000000
                    },
                    target_revenue: {
                        required: isSubmitting,
                        money: true
                    },
                    expected_cpl: {
                        required: isSubmitting,
                        money: true
                    },
                    testing_reserve: {
                        required: isSubmitting,
                        money: true
                    }
                },
                messages: {
                    name: {
                        required: 'Please enter plan name'
                    },
                    period_start: {
                        required: 'Please select start date'
                    },
                    period_end: {
                        required: 'Please select end date'
                    },
                    lead_to_qualified_rate: {
                        required: 'Please enter rate',
                        step: 'Use one decimal at most'
                    },
                    qualified_to_conversion_rate: {
                        required: 'Please enter rate',
                        step: 'Use one decimal at most'
                    },
                    assumption_note: {
                        required: 'Please explain the manual assumption'
                    },
                    target_enrollment: {
                        required: 'Please enter target enrollment'
                    },
                    target_revenue: {
                        required: 'Please enter target revenue'
                    },
                    expected_cpl: {
                        required: 'Please enter expected CPL'
                    },
                    testing_reserve: {
                        required: 'Please enter testing reserve'
                    }
                },
                errorElement: 'div',
                errorClass: 'text-danger small',
                highlight: function(element) {
                    $(element).addClass('is-invalid').next('.flatpickr-alt').addClass('is-invalid');
                },
                unhighlight: function(element) {
                    $(element).removeClass('is-invalid').next('.flatpickr-alt').removeClass('is-invalid');
                },
                errorPlacement: function(error, element) {
                    var $visible = element.next('.flatpickr-alt');
                    error.insertAfter($visible.length ? $visible : element);
                },
                submitHandler: function(form) {
                    var $button = $(this.submitButton);
                    var $otherButton = $(form).find('[type="submit"]').not($button);

                    $.ajax({
                        url: form.action,
                        method: 'POST',
                        data: planFormData(form),
                        processData: false,
                        contentType: false,
                        beforeSend: function() {
                            $(form).addClass('is-busy');
                            IBMP.button.loading($button[0]);
                            $otherButton.prop('disabled', true);
                        },
                        success: function(response) {
                            IBMP.button.success($button[0], function() {
                                $(form).removeClass('is-busy');
                                var oldCells = findRow(response.id).children().map(function() {
                                    return $(this).text();
                                }).get();

                                IBMP.button.reset($button[0]);
                                $otherButton.prop('disabled', false);
                                $('#edit-marketing-plan-modal').modal('hide');
                                Toast.fire({
                                    icon: 'success',
                                    title: response.message
                                });
                                table.ajax.reload(function() {
                                    updateSummary(response.summary);
                                    highlightRow(findRow(response.id), oldCells);
                                }, false);
                            });
                        },
                        error: function(xhr) {
                            $(form).removeClass('is-busy');
                            IBMP.button.reset($button[0]);
                            $otherButton.prop('disabled', false);
                            var errorMessage = 'Something went wrong.';
                            if (xhr.responseJSON?.message) {
                                errorMessage = xhr.responseJSON.message;
                            }
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: errorMessage
                            });
                        }
                    });
                }
            });

            // Delete: confirmed inside the row
            function closeDeleteConfirm() {
                $('.ibmp-confirm').closest('tr').removeClass('ibmp-row-warn').find('.dropdown').prop('hidden', false);
                $('.ibmp-confirm').remove();
            }

            $('#marketing-plans-table').on('click', '.btn-delete-marketing-plan', function() {
                closeDeleteConfirm();

                var $menu = $(this).closest('.dropdown');

                $menu.find('.mp-dots').dropdown('hide');
                $menu.prop('hidden', true).closest('tr').addClass('ibmp-row-warn');

                $('<span class="ibmp-confirm" role="group" aria-label="Confirm delete">Delete this plan?'
                    + ' <button type="button" class="ibmp-confirm-delete">Delete</button>'
                    + ' <button type="button" class="ibmp-confirm-keep">Keep</button></span>')
                    .attr('data-url', $(this).attr('data-url'))
                    .insertAfter($menu)
                    .find('.ibmp-confirm-keep').trigger('focus');
            });

            $('#marketing-plans-table').on('click', '.ibmp-confirm-keep', function() {
                var $dots = $(this).closest('tr').find('.mp-dots');

                closeDeleteConfirm();
                $dots.trigger('focus');
            });

            $('#marketing-plans-table').on('keydown', '.ibmp-confirm', function(event) {
                if (event.key === 'Escape') {
                    $(this).find('.ibmp-confirm-keep').trigger('click');
                }
            });

            $('#marketing-plans-table').on('click', '.ibmp-confirm-delete', function() {
                var $button = $(this);
                var $row = $button.closest('tr');

                $.ajax({
                    url: $button.parent().attr('data-url'),
                    method: 'DELETE',
                    beforeSend: function() {
                        $button.prepend('<span class="ibmp-spin" aria-hidden="true"></span>');
                        $button.parent().find('button').prop('disabled', true);
                        IBMP.announce('Deleting…');
                    },
                    success: function(response) {
                        IBMP.row.fold($row[0], function() {
                            table.ajax.reload(function() {
                                var page = table.page.info();

                                // The last row of the last page was deleted: go back one page
                                if (page.page > 0 && page.start >= page.recordsDisplay) {
                                    table.page('previous').draw('page');
                                }

                                updateSummary(response.summary);
                            }, false);
                            Toast.fire({
                                icon: 'success',
                                title: response.message
                            });
                        });
                    },
                    error: function(xhr) {
                        closeDeleteConfirm();
                        var errorMessage = 'Something went wrong.';
                        if (xhr.responseJSON?.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: errorMessage
                        });
                    }
                });
            });
        });
    </script>
@endsection
