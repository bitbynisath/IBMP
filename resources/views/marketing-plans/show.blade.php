@extends('layouts.app')

@section('title')
    {{ $plan->name }}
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
        .mp-btn-reject { --bs-btn-color: var(--ibmp-bg); --bs-btn-bg: var(--ibmp-danger-solid); --bs-btn-border-color: var(--ibmp-danger-solid); --bs-btn-hover-color: var(--ibmp-bg); --bs-btn-hover-bg: var(--ibmp-confirm-text); --bs-btn-hover-border-color: var(--ibmp-confirm-text); --bs-btn-active-color: var(--ibmp-bg); --bs-btn-active-bg: var(--ibmp-confirm-text); --bs-btn-active-border-color: var(--ibmp-confirm-text); --bs-btn-disabled-color: var(--ibmp-bg); --bs-btn-disabled-bg: var(--ibmp-danger-solid); --bs-btn-disabled-border-color: var(--ibmp-danger-solid); }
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

        .mp-back { display: inline-flex; align-items: center; gap: .35rem; margin-bottom: 1rem; font-size: .85rem; font-weight: 500; text-decoration: none; }
        .mp-detail-head { display: flex; flex-wrap: wrap; align-items: flex-start; justify-content: space-between; gap: 1rem; margin-bottom: 1.25rem; }
        .mp-detail-main { flex: 1 1 320px; min-width: 0; overflow-wrap: anywhere; }
        .mp-detail-meta { display: flex; flex-wrap: wrap; align-items: center; gap: .4rem 1rem; margin-bottom: .6rem; color: var(--ibmp-body); font-size: .8rem; }
        .mp-detail-actions { display: flex; flex-wrap: wrap; gap: .5rem; }
        .mp-comment { margin-bottom: 1.25rem; overflow-wrap: anywhere; }
        .mp-comment.is-rejected { color: var(--ibmp-confirm-text); background: var(--ibmp-confirm-bg); }
        .mp-comment.is-rejected .ti { color: inherit; }

        /* Progress line: five equal columns, so the line runs from 10% to 90% */
        .mp-steps { position: relative; display: grid; grid-template-columns: repeat(var(--steps), 1fr); margin: 0 0 1.5rem; padding: 0; list-style: none; color: var(--ibmp-faint); font-size: .78rem; text-align: center; }
        .mp-steps::before, .mp-steps::after { position: absolute; top: 8px; left: calc(50% / var(--steps)); height: 2px; content: ''; }
        .mp-steps::before { width: calc(100% - 100% / var(--steps)); background: var(--ibmp-line); }
        .mp-steps::after { width: calc(var(--step) * 100% / var(--steps)); background: var(--ibmp-accent); transition: width .8s var(--ibmp-ease-tab); }
        .mp-steps.is-static::after { transition: none; }
        .mp-step-dot { position: relative; z-index: 1; display: block; width: 18px; height: 18px; margin: 0 auto .4rem; border: 2px solid var(--ibmp-line); border-radius: 50%; background: var(--ibmp-bg); }
        .mp-steps .is-done .mp-step-dot { border-color: var(--ibmp-accent); background: var(--ibmp-accent); }
        .mp-steps .is-current { color: var(--ibmp-text); font-weight: 500; }
        .mp-steps .is-current .mp-step-dot { border: 5px solid var(--ibmp-accent); }
        .mp-steps.is-rejected .is-current { color: var(--ibmp-danger-solid); }
        .mp-steps.is-rejected .is-current .mp-step-dot { border-color: var(--ibmp-danger-solid); }

        .mp-figures { display: grid; grid-template-columns: repeat(auto-fit, minmax(165px, 1fr)); gap: .75rem; margin-bottom: 1.5rem; }
        .mp-figure { display: flex; flex-direction: column; gap: .6rem; padding: 1.1rem; border-radius: 16px; background: var(--ibmp-surface); }
        .mp-figure > span { color: var(--ibmp-body); font-size: .8rem; }
        .mp-figure strong { font-size: 1.2rem; font-weight: 500; overflow-wrap: anywhere; }
        .mp-figure.is-dark { color: var(--ibmp-bg); background: var(--ibmp-dark); }
        .mp-figure.is-dark > span { color: var(--ibmp-on-dark-muted); }

        /* Curved tabs: the active tab joins the white panel, like the sidebar */
        .mp-tabs { padding: .75rem .75rem .75rem; border-radius: 20px; background: var(--ibmp-surface); }
        .mp-tablist { display: flex; overflow-x: auto; padding: 0 28px; scrollbar-width: none; }
        .mp-tab { position: relative; padding: .65rem 1.1rem; border: 0; border-radius: 14px 14px 0 0; color: var(--ibmp-body); background: transparent; font-size: .85rem; white-space: nowrap; }
        .mp-tab:hover { color: var(--ibmp-text); }
        .mp-tab:focus-visible { outline-offset: -3px; }
        .mp-tab.active { color: var(--ibmp-text); background: var(--ibmp-bg); font-weight: 500; }
        .mp-tab.active::before, .mp-tab.active::after { position: absolute; bottom: 0; width: 14px; height: 14px; content: ''; pointer-events: none; }
        .mp-tab.active::before { right: 100%; background: radial-gradient(circle at 0 0, transparent 13.5px, var(--ibmp-bg) 14px); }
        .mp-tab.active::after { left: 100%; background: radial-gradient(circle at 100% 0, transparent 13.5px, var(--ibmp-bg) 14px); }
        .mp-panes { padding: 1.25rem; border-radius: 14px; background: var(--ibmp-bg); }
        .mp-panel { height: 100%; padding: 1.25rem; border: 1px solid var(--ibmp-line); border-radius: 16px; }
        .mp-panel h3 { margin-bottom: 1rem; font-size: 1rem; }
        .mp-note { margin: 1rem 0 0; color: var(--ibmp-body); font-size: .85rem; overflow-wrap: anywhere; }

        /* ---------- Status history ---------- */
        .mp-history { height: auto; margin-top: 1rem; padding: 0; }
        .mp-history h3 { margin: 0; }
        .mp-history-toggle { width: 100%; display: flex; align-items: center; gap: .75rem; padding: 1rem 1.25rem; border: 0; border-radius: 16px; color: var(--ibmp-text); background: transparent; font-size: 1rem; text-align: left; transition: background-color .2s ease; }
        .mp-history-toggle:hover { background: var(--ibmp-surface); }
        .mp-history-toggle:focus-visible { outline: 2px solid var(--ibmp-accent); outline-offset: -2px; }
        .mp-history-toggle > .ti-history { color: var(--ibmp-accent); font-size: 1.2rem; }
        .mp-history-toggle > span { flex: 1; font-weight: 500; }
        .mp-history-toggle > .ti-chevron-down { color: var(--ibmp-body); transition: transform .2s ease; }
        .mp-history-toggle[aria-expanded="true"] > .ti-chevron-down { transform: rotate(180deg); }

        .mp-timeline:focus { outline: 0; }
        .mp-timeline { margin: 0; padding: .5rem 1.25rem 1.25rem; list-style: none; }
        .mp-timeline li { position: relative; padding: 0 0 1.25rem 46px; overflow-wrap: anywhere; }
        .mp-timeline li::before { position: absolute; top: 0; bottom: 0; left: 14px; width: 2px; background: var(--ibmp-line); content: ''; }
        .mp-timeline li:last-child { padding-bottom: 0; }
        .mp-timeline li:last-child::before { bottom: auto; height: 8px; }
        .mp-timeline-dot { position: absolute; top: 0; left: 0; width: 30px; height: 30px; display: grid; place-items: center; border-radius: 50%; color: var(--ibmp-bg); background: var(--ibmp-status-pending); font-size: .95rem; }
        .is-submitted > .mp-timeline-dot { background: var(--ibmp-status-progress); }
        .is-revised > .mp-timeline-dot, .is-resubmitted > .mp-timeline-dot { color: var(--ibmp-accent); background: var(--ibmp-tint); }
        .is-approved > .mp-timeline-dot, .is-activated > .mp-timeline-dot { background: var(--ibmp-accent); }
        .is-rejected > .mp-timeline-dot { background: var(--ibmp-danger-solid); }
        .is-closed > .mp-timeline-dot { background: var(--ibmp-dark); }
        .mp-timeline .is-now { padding-top: 4px; color: var(--ibmp-accent); font-size: .9rem; font-weight: 500; }
        .is-now > .mp-timeline-dot { top: 8px; left: 8px; width: 14px; height: 14px; border: 3px solid var(--ibmp-accent); background: var(--ibmp-bg); box-shadow: 0 0 0 5px var(--ibmp-ring); }
        .mp-timeline-title { display: flex; flex-wrap: wrap; align-items: center; gap: .5rem; margin: 0; padding-top: 4px; font-size: .9rem; font-weight: 500; }
        .mp-timeline-title span { padding: .05rem .5rem; border-radius: 999px; color: var(--ibmp-accent-hover); background: var(--ibmp-surface); font-size: .7rem; }
        .mp-timeline-meta { display: flex; flex-wrap: wrap; align-items: center; gap: .1rem .4rem; margin: .2rem 0 0; color: var(--ibmp-body); font-size: .78rem; }
        .mp-timeline-avatar { width: 18px; height: 18px; display: inline-grid; place-items: center; border-radius: 50%; color: var(--ibmp-text); font-size: .5rem; font-weight: 600; }
        .mp-timeline-box { margin: .5rem 0 0; padding: .6rem .85rem; border-radius: 10px; background: var(--ibmp-surface); font-size: .82rem; }
        .is-rejected > .mp-timeline-box { color: var(--ibmp-confirm-text); background: var(--ibmp-confirm-bg); }
        .mp-timeline-box div { display: flex; flex-wrap: wrap; gap: .1rem .4rem; padding: .1rem 0; }
        .mp-timeline-box s { color: var(--ibmp-body); }
        .mp-timeline-box b { font-weight: 500; }
        .mp-timeline-note { margin: 0; padding: .5rem 1.25rem 0; color: var(--ibmp-body); font-size: .8rem; }
        .mp-timeline-earlier { margin: 0 1.25rem; padding: .5rem 0; font-size: .82rem; }
        .mp-timeline li.is-entering { animation: mp-event-in .25s ease-out calc(var(--i, 0) * 40ms) backwards; }
        @keyframes mp-event-in { from { opacity: 0; transform: translateY(6px); } }

        .mp-empty { padding: 2.5rem 1rem; text-align: center; }
        .mp-empty i { color: var(--ibmp-faint); font-size: 2rem; }
        .mp-empty h3 { margin: .5rem 0 .25rem; font-size: 1rem; }
        .mp-empty p { margin: 0; color: var(--ibmp-body); font-size: .85rem; }

        @media (max-width: 575.98px) {
            .mp-steps { font-size: .68rem; }
            .mp-panes { padding: .75rem; }
        }

        @media (prefers-reduced-motion: reduce) {
            .mp-history-toggle, .mp-history-toggle > .ti-chevron-down { transition: none; }
            .mp-timeline li.is-entering { animation: none; }
        }

        /* ---------- Calendar ---------- */
        .flatpickr-wrapper { display: block; width: 100%; }
        .form-control.flatpickr-alt[readonly] { background-color: var(--ibmp-bg); }
        .flatpickr-day.selected, .flatpickr-day.selected:hover { background: var(--ibmp-accent); border-color: var(--ibmp-accent); }
    </style>
@endpush

@section('content')
    @php
        $calc = \App\Support\MarketingPlanCalculator::class;
        $rejected = $plan->status === 'Rejected';

        // A draft can be unfinished: show "—" for what can't be calculated yet
        $hasFigures = $calc::hasFigures($plan);
        $figure = fn ($value) => $hasFigures ? $calc::money($value) : '—';

        // Steps start where the plan started: Draft, or Submitted when it was sent straight away.
        // Such a plan that is back in draft has no current step (-1).
        $steps = ['Submitted', 'Pending approval', $rejected ? 'Rejected' : 'Approved', 'Active', 'Closed'];
        $currentStep = ['Draft' => -1, 'Pending Approval' => 1, 'Approved' => 2, 'Rejected' => 2, 'Active' => 3, 'Closed' => 4][$plan->status];

        if (\App\Support\MarketingPlanHistory::startedAsDraft($plan)) {
            array_unshift($steps, 'Draft');
            $currentStep++;
        }

        // Next workflow step: route, label, icon, loading text, success text
        $action = [
            'Draft' => ['submit', 'Submit for approval', 'ti-send', 'Submitting', 'Submitted'],
            'Rejected' => ['submit', 'Submit for approval', 'ti-send', 'Submitting', 'Submitted'],
            'Approved' => ['activate', 'Activate plan', 'ti-player-play', 'Saving', 'Updated'],
            'Active' => ['close', 'Close plan', 'ti-archive', 'Saving', 'Updated'],
        ][$plan->status] ?? null;

        $keyFigures = [
            ['Target revenue', $plan->target_revenue, 'LKR '],
            ['Target enrollment', $plan->target_enrollment, ''],
            ['Required leads', $hasFigures ? $figures['leads'] : null, ''],
            ['Expected CPL', $plan->expected_cpl, 'LKR '],
            ['Working ceiling', $hasFigures ? $figures['ceiling'] : null, 'LKR '],
        ];

        // Status history: icon per event, avatar colour per person
        $historyIcons = ['created' => 'ti-file-plus', 'submitted' => 'ti-send', 'revised' => 'ti-pencil', 'resubmitted' => 'ti-pencil',
            'approved' => 'ti-check', 'rejected' => 'ti-x', 'activated' => 'ti-player-play', 'closed' => 'ti-lock'];
        $earlierEvents = max(0, count($timeline) - 6); // the latest 6 are shown first
        $avatarColors = ['--ibmp-tint', '--ibmp-confirm-bg', '--ibmp-line', '--ibmp-mid-2'];

        $share = fn ($part, $whole) => $whole > 0 ? round($part / $whole * 100, 2) : 0;
        $funnel = ['Leads needed' => $figures['leads'], 'Qualified' => $figures['qualified'], 'Enrolled' => $figures['enrolled']];
        $media = ['Base media' => $figures['base_media'], 'Testing reserve' => $figures['reserve']];
    @endphp

    <a href="{{ route('marketing-plans.index') }}" class="mp-back"><i class="ti ti-arrow-left" aria-hidden="true"></i> Marketing plans</a>

    <div class="mp-detail-head">
        <div class="mp-detail-main">
            <div class="mp-detail-meta">
                <span class="status-tag"><span class="status-dot mp-dot-{{ $plan->status === 'Pending Approval' ? 'pending' : strtolower($plan->status) }}"></span>{{ $plan->status }}</span>
                <span>v{{ $plan->version }}</span>
                {{-- TODO: show the item's name when the Business Items module is connected --}}
                <span>Business item: {{ $plan->business_item_id ? 'Item #'.$plan->business_item_id : 'Not linked yet' }}</span>
                <span>{{ $plan->period_start || $plan->period_end ? ($plan->period_start?->format('j M Y') ?? '—').' – '.($plan->period_end?->format('j M Y') ?? '—') : 'No period yet' }}</span>
            </div>
            <h2 class="h4 mb-1">{{ $plan->name }}</h2>
            @if ($plan->objective)
                <p class="mb-1">{{ $plan->objective }}</p>
            @endif
            <p class="text-muted small mb-0">
                Created by {{ $plan->creator->name ?? 'Unknown' }} on {{ $plan->created_at->format('j M Y') }}
                @if ($plan->approved_at)
                    · {{ $rejected ? 'Rejected' : 'Approved' }} by {{ $plan->approver->name ?? 'Unknown' }} on {{ $plan->approved_at->format('j M Y') }}
                @endif
            </p>
        </div>

        <div class="mp-detail-actions">
            @can('update marketing plan')
                @if ($plan->status !== 'Closed')
                    <button type="button" class="btn btn-outline-secondary btn-edit-marketing-plan"
                        data-id="{{ $plan->id }}"
                        data-status="{{ $plan->status }}"
                        data-version="{{ $plan->version }}"
                        data-name="{{ $plan->name }}"
                        data-objective="{{ $plan->objective }}"
                        data-period_start="{{ $plan->period_start?->format('Y-m-d') }}"
                        data-period_end="{{ $plan->period_end?->format('Y-m-d') }}"
                        data-lead_to_qualified_rate="{{ $plan->lead_to_qualified_rate === null ? '' : round($plan->lead_to_qualified_rate * 100, 1) }}"
                        data-qualified_to_conversion_rate="{{ $plan->qualified_to_conversion_rate === null ? '' : round($plan->qualified_to_conversion_rate * 100, 1) }}"
                        data-assumption_source="{{ $plan->assumption_source }}"
                        data-assumption_note="{{ $plan->assumption_note }}"
                        data-target_enrollment="{{ $plan->target_enrollment }}"
                        data-target_revenue="{{ $plan->target_revenue }}"
                        data-expected_cpl="{{ $plan->expected_cpl }}"
                        data-testing_reserve="{{ $plan->testing_reserve }}">
                        <i class="ti ti-pencil me-1" aria-hidden="true"></i>Edit
                    </button>
                @endif
                @if ($action)
                    <button type="button" class="btn btn-primary btn-plan-action" data-url="{{ route('marketing-plans.'.$action[0], $plan) }}"
                        data-loading="{{ $action[3] }}" data-success="{{ $action[4] }}">
                        <i class="ti {{ $action[2] }} me-1" aria-hidden="true"></i>{{ $action[1] }}
                    </button>
                @endif
            @endcan
            @can('approve marketing plan')
                @if ($plan->status === 'Pending Approval')
                    <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#reject-marketing-plan-modal">
                        <i class="ti ti-x me-1" aria-hidden="true"></i>Reject
                    </button>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#approve-marketing-plan-modal">
                        <i class="ti ti-check me-1" aria-hidden="true"></i>Approve
                    </button>
                @endif
            @endcan
        </div>
    </div>

    @if ($plan->approval_comment)
        <div class="mp-comment {{ $rejected ? 'is-rejected' : '' }}">
            <i class="ti ti-message" aria-hidden="true"></i>
            <span><strong>{{ $rejected ? 'Reason for rejection' : 'Approval comment' }}:</strong> {{ $plan->approval_comment }}</span>
        </div>
    @endif

    <ol class="mp-steps {{ $rejected ? 'is-rejected' : '' }}" id="mp-steps" data-step="{{ max(0, $currentStep) }}" style="--steps: {{ count($steps) }}; --step: {{ max(0, $currentStep) }}" aria-label="Approval progress">
        @foreach ($steps as $i => $step)
            <li class="{{ $i < $currentStep ? 'is-done' : ($i === $currentStep ? 'is-current' : '') }}" @if ($i === $currentStep) aria-current="step" @endif>
                <span class="mp-step-dot" aria-hidden="true"></span>{{ $step }}
            </li>
        @endforeach
    </ol>

    <div class="mp-figures">
        @foreach ($keyFigures as [$label, $value, $prefix])
            <div class="mp-figure {{ $loop->last ? 'is-dark' : '' }}">
                <span>{{ $label }}</span>
                @if ($value === null)
                    <strong>—</strong>
                @else
                    <strong>{{ $prefix }}<span data-countup="{{ (float) $value }}">{{ $calc::money($value) }}</span></strong>
                @endif
            </div>
        @endforeach
    </div>

    <div class="mp-tabs">
        <div class="mp-tablist" role="tablist" aria-label="Plan details">
            @foreach (['targets' => 'Targets & assumptions', 'campaigns' => 'Campaigns', 'creatives' => 'Creatives', 'budget' => 'Budget'] as $key => $label)
                <button type="button" role="tab" class="mp-tab {{ $loop->first ? 'active' : '' }}" id="mp-tab-{{ $key }}" data-bs-toggle="tab"
                    data-bs-target="#mp-pane-{{ $key }}" aria-controls="mp-pane-{{ $key }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                    @unless ($loop->first) tabindex="-1" @endunless>{{ $label }}</button>
            @endforeach
        </div>

        <div class="tab-content mp-panes">
            <div class="tab-pane fade show active" id="mp-pane-targets" role="tabpanel" aria-labelledby="mp-tab-targets" tabindex="0">
                <div class="row g-3">
                    <div class="col-lg-4">
                        <div class="mp-panel">
                            <h3>Assumptions</h3>
                            <dl class="mp-facts">
                                <div><dt>Source</dt><dd>{{ $plan->assumption_source }}</dd></div>
                                <div><dt>Lead → qualified</dt><dd>{{ $plan->lead_to_qualified_rate === null ? '—' : $calc::percent($plan->lead_to_qualified_rate) }}</dd></div>
                                <div><dt>Qualified → enrolled</dt><dd>{{ $plan->qualified_to_conversion_rate === null ? '—' : $calc::percent($plan->qualified_to_conversion_rate) }}</dd></div>
                                <div><dt>Overall conversion</dt><dd>{{ $hasFigures ? $calc::percent($figures['overall']) : '—' }}</dd></div>
                            </dl>
                            <p class="mp-note">{{ $plan->assumption_note ?: 'No assumption note.' }}</p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="mp-panel">
                            <h3>Funnel</h3>
                            @foreach ($funnel as $label => $value)
                                <div class="mp-bar-row">
                                    <span>{{ $label }}</span><strong>{{ $figure($value) }}</strong>
                                    <span class="mp-bar"><span style="width: {{ $share($value, $figures['leads']) }}%"></span></span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="mp-panel">
                            <h3>Media ceiling (LKR)</h3>
                            @foreach ($media as $label => $value)
                                <div class="mp-bar-row">
                                    <span>{{ $label }}</span><strong>{{ $figure($value) }}</strong>
                                    <span class="mp-bar"><span style="width: {{ $share($value, $figures['ceiling']) }}%"></span></span>
                                </div>
                            @endforeach
                            <dl class="mp-facts">
                                <div><dt>Working ceiling</dt><dd>{{ $figure($figures['ceiling']) }}</dd></div>
                                <div><dt>Cost per enrollment</dt><dd>{{ $figure($figures['cost_per_enrollment']) }}</dd></div>
                            </dl>
                        </div>
                    </div>
                </div>

                <div class="mp-panel mp-history">
                    <h3>
                        <button type="button" class="mp-history-toggle" data-bs-toggle="collapse" data-bs-target="#status-history" aria-expanded="false" aria-controls="status-history">
                            <i class="ti ti-history" aria-hidden="true"></i>
                            <span>Status history</span>
                            <i class="ti ti-chevron-down" aria-hidden="true"></i>
                        </button>
                    </h3>
                    <div class="collapse" id="status-history">
                        @unless (\App\Support\MarketingPlanHistory::isFullyRecorded($plan))
                            <p class="mp-timeline-note">Earlier changes weren't recorded.</p>
                        @endunless
                        @if ($earlierEvents)
                            <button type="button" class="btn btn-link mp-timeline-earlier" id="btn-earlier-events">Show {{ $earlierEvents }} earlier {{ $earlierEvents === 1 ? 'event' : 'events' }}</button>
                        @endif
                        <ol class="mp-timeline" tabindex="-1">
                            @foreach ($timeline as $event)
                                <li class="is-{{ $event['event'] }}" @if ($loop->index < $earlierEvents) hidden @endif>
                                    <span class="mp-timeline-dot" aria-hidden="true"><i class="ti {{ $historyIcons[$event['event']] }}"></i></span>
                                    <p class="mp-timeline-title">{{ $event['title'] }} @if ($event['version'])<span>v{{ $event['version'] }}</span>@endif</p>
                                    <p class="mp-timeline-meta">
                                        <span class="mp-timeline-avatar" style="background: var({{ $avatarColors[$event['user']->id % 4] }})" aria-hidden="true">{{ mb_strtoupper(collect(explode(' ', $event['user']->name))->take(2)->map(fn ($name) => mb_substr($name, 0, 1))->implode('')) }}</span>
                                        {{ $event['user']->name }} · <time datetime="{{ $event['at']->toIso8601String() }}">{{ $event['at']->format('j M Y, g:i A') }}</time>
                                    </p>
                                    @if ($event['comment'])
                                        <p class="mp-timeline-box">{{ $event['event'] === 'rejected' ? '“'.$event['comment'].'”' : $event['comment'] }}</p>
                                    @endif
                                    @if ($event['changes'])
                                        <div class="mp-timeline-box">
                                            @foreach ($event['changes'] as $label => [$old, $new])
                                                <div>{{ $label }} <s>{{ $old }}</s> <span aria-hidden="true">→</span> <b>{{ $new }}</b></div>
                                            @endforeach
                                        </div>
                                    @endif
                                </li>
                            @endforeach
                            <li class="is-now" aria-current="true">
                                <span class="mp-timeline-dot" aria-hidden="true"></span>Now: {{ \App\Support\MarketingPlanHistory::now($plan) }}
                            </li>
                        </ol>
                    </div>
                </div>
            </div>

            {{-- TODO: replace these empty states when the Campaign, Creative and Budget parts are connected --}}
            @foreach ([
                'campaigns' => ['ti-target', 'No campaigns yet', 'Campaigns will appear here once the Campaign module is connected.'],
                'creatives' => ['ti-palette', 'No creatives yet', 'Creatives will appear here once the Creative module is connected.'],
                'budget' => ['ti-wallet', 'No budget requests yet', 'Budget requests will appear here once Marketing Budget is connected.'],
            ] as $key => [$icon, $title, $text])
                <div class="tab-pane fade" id="mp-pane-{{ $key }}" role="tabpanel" aria-labelledby="mp-tab-{{ $key }}" tabindex="0">
                    <div class="mp-empty">
                        <i class="ti {{ $icon }}" aria-hidden="true"></i>
                        <h3>{{ $title }}</h3>
                        <p>{{ $text }}</p>
                    </div>
                </div>
            @endforeach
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

    <!-- Approve Marketing Plan Modal -->
    <div class="modal fade mp-modal" id="approve-marketing-plan-modal" tabindex="-1" aria-labelledby="approve-marketing-plan-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="approve-marketing-plan-form" action="{{ route('marketing-plans.approve', $plan) }}" method="POST" data-ajax-form>
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold" id="approve-marketing-plan-title">Approve Marketing Plan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        {{-- Refused if the plan changed after this page was opened --}}
                        <input type="hidden" name="updated_at" value="{{ $plan->updated_at->timestamp }}">

                        <p class="mb-0">Approve this plan?</p>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" data-loading="Approving" data-success="Approved">Approve</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Reject Marketing Plan Modal -->
    <div class="modal fade mp-modal" id="reject-marketing-plan-modal" tabindex="-1" aria-labelledby="reject-marketing-plan-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="reject-marketing-plan-form" action="{{ route('marketing-plans.reject', $plan) }}" method="POST" data-ajax-form>
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold" id="reject-marketing-plan-title">Reject Marketing Plan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        {{-- Refused if the plan changed after this page was opened --}}
                        <input type="hidden" name="updated_at" value="{{ $plan->updated_at->timestamp }}">

                        <div class="mb-3">
                            <label for="reject-comment" class="form-label">Reason for rejection</label>
                            <textarea class="form-control" id="reject-comment" name="comment" rows="3" maxlength="255" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn mp-btn-reject" data-loading="Rejecting" data-success="Rejected">Reject</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js"></script>

    <script>
        $(function() {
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

            var editEnd = flatpickr('#edit-period-end', dateOptions);
            var editStart = flatpickr('#edit-period-start', $.extend({}, dateOptions, {
                onChange: function(dates, value) {
                    editEnd.set('minDate', value || null);
                }
            }));

            $('#edit-period-start, #edit-period-end').on('change', function() {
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

            // Remember the message and the old step, then reload to show the new status
            function reloadPage(message) {
                sessionStorage.setItem('marketing-plan', JSON.stringify({
                    message: message,
                    step: $('#mp-steps').attr('data-step'),
                    historyOpen: $('#status-history').hasClass('show'),
                    historyEvents: $('.mp-timeline li').length
                }));
                window.location.reload();
            }

            // Status history: events fade in one after another, 0.5s at most in total
            function showEvents($events) {
                $events.each(function(index) {
                    this.style.setProperty('--i', Math.min(index, 6));
                }).addClass('is-entering').on('animationend', function() {
                    $(this).removeClass('is-entering');
                });
            }

            $('#status-history').on('show.bs.collapse', function() {
                showEvents($('.mp-timeline li:not([hidden])'));
            });

            $('#btn-earlier-events').on('click', function() {
                var $earlier = $('.mp-timeline li[hidden]').prop('hidden', false);

                $(this).remove();
                $('.mp-timeline').trigger('focus');
                showEvents($earlier);
            });

            var saved = JSON.parse(sessionStorage.getItem('marketing-plan'));
            sessionStorage.removeItem('marketing-plan');

            if (saved) {
                var steps = $('#mp-steps')[0];

                // Start the progress line at the old step, then move it to the new one
                $(steps).addClass('is-static');
                steps.style.setProperty('--step', saved.step);
                setTimeout(function() {
                    $(steps).removeClass('is-static');
                    steps.style.setProperty('--step', $(steps).attr('data-step'));
                }, 50);

                // Keep the status history open if it was open before the change
                if (saved.historyOpen) {
                    $('#status-history').addClass('show');
                    $('.mp-history-toggle').attr('aria-expanded', 'true');

                    // Only the new event fades in ("Now" is always the last item)
                    if ($('.mp-timeline li').length > saved.historyEvents) {
                        showEvents($('.mp-timeline li').slice(saved.historyEvents - 1));
                    }
                }

                Toast.fire({
                    icon: 'success',
                    title: saved.message
                });
            }

            $('[data-countup]').each(function() {
                countUp(this, 0, Number($(this).attr('data-countup')), money);
            });

            setupPlanForm('edit');

            $('.btn-edit-marketing-plan').on('click', function() {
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

            $('#reject-marketing-plan-modal').on('show.bs.modal', function() {
                $('#reject-marketing-plan-form').trigger('reset');
                $('#reject-marketing-plan-form').validate().resetForm();
                $('#reject-marketing-plan-form .is-invalid').removeClass('is-invalid');
            });

            $.validator.addMethod('money', function(value, element) {
                return this.optional(element) || /^(\d+|\d{1,3}(,\d{3})+)(\.\d{1,2})?$/.test(value.trim());
            }, 'Please enter an amount, e.g. 1,500,000');

            $.validator.addMethod('notBefore', function(value, element, start) {
                return !value || !$(start).val() || value >= $(start).val();
            }, 'End date must be on or after the start date');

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
                                reloadPage(response.message);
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

            $('#approve-marketing-plan-form').validate({
                submitHandler: function(form) {
                    var $button = $(form).find('[type="submit"]');

                    $.ajax({
                        url: form.action,
                        method: 'POST',
                        data: new FormData(form),
                        processData: false,
                        contentType: false,
                        beforeSend: function() {
                            $(form).addClass('is-busy');
                            IBMP.button.loading($button[0]);
                        },
                        success: function(response) {
                            IBMP.button.success($button[0], function() {
                                $(form).removeClass('is-busy');
                                reloadPage(response.message);
                            });
                        },
                        error: function(xhr) {
                            $(form).removeClass('is-busy');
                            IBMP.button.reset($button[0]);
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

            $('#reject-marketing-plan-form').validate({
                rules: {
                    comment: {
                        required: true,
                        maxlength: 255
                    }
                },
                messages: {
                    comment: {
                        required: 'Please say why the plan is rejected'
                    }
                },
                errorElement: 'div',
                errorClass: 'text-danger small',
                highlight: function(element) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element) {
                    $(element).removeClass('is-invalid');
                },
                errorPlacement: function(error, element) {
                    error.insertAfter(element);
                },
                submitHandler: function(form) {
                    var $button = $(form).find('[type="submit"]');

                    $.ajax({
                        url: form.action,
                        method: 'POST',
                        data: new FormData(form),
                        processData: false,
                        contentType: false,
                        beforeSend: function() {
                            $(form).addClass('is-busy');
                            IBMP.button.loading($button[0]);
                        },
                        success: function(response) {
                            IBMP.button.success($button[0], function() {
                                $(form).removeClass('is-busy');
                                reloadPage(response.message);
                            });
                        },
                        error: function(xhr) {
                            $(form).removeClass('is-busy');
                            IBMP.button.reset($button[0]);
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

            // Submit for approval, activate and close
            $('.btn-plan-action').on('click', function() {
                var $button = $(this);

                $.ajax({
                    url: $button.data('url'),
                    method: 'POST',
                    beforeSend: function() {
                        IBMP.button.loading($button[0]);
                    },
                    success: function(response) {
                        IBMP.button.success($button[0], function() {
                            reloadPage(response.message);
                        });
                    },
                    error: function(xhr) {
                        IBMP.button.reset($button[0]);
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
