@extends('layouts.app')

@section('title')
    Campaigns
@endsection

@push('styles')
    <style>
        /* ---------- Summary cards (same look as the dashboard stat cards) ---------- */
        .cmp-stat {
            height: 100%;
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
            padding: 1.25rem;
            border-radius: 18px;
            background: var(--ibmp-surface);
            transition: background-color .2s ease, transform .2s ease;
        }

        .cmp-stat:hover { background: var(--ibmp-tint); transform: translateY(-2px); }

        .cmp-stat-top { display: flex; align-items: center; justify-content: space-between; gap: .75rem; }

        .cmp-label { margin: 0; color: var(--ibmp-body); font-size: .82rem; font-weight: 500; }

        .cmp-stat-icon {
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

        .cmp-stat:hover .cmp-stat-icon { color: var(--ibmp-bg); background: var(--ibmp-accent); }

        .cmp-stat-value { margin: 0; font-size: 1.75rem; font-weight: 500; letter-spacing: -.02em; line-height: 1; }

        .cmp-stat-meter { height: 4px; margin-top: .75rem; overflow: hidden; border-radius: 999px; background: var(--ibmp-bg); }
        .cmp-stat-meter span { display: block; height: 100%; border-radius: inherit; background: var(--ibmp-accent); }
        .cmp-stat-note { margin: .4rem 0 0; color: var(--ibmp-faint); font-size: .72rem; }

        .cmp-stat-dark { color: var(--ibmp-bg); background: var(--ibmp-dark); }
        .cmp-stat-dark:hover { background: #235650; }
        .cmp-stat-dark .cmp-label,
        .cmp-stat-dark .cmp-stat-note { color: var(--ibmp-on-dark-muted); }
        .cmp-stat-dark .cmp-stat-icon { color: var(--ibmp-bg); background: var(--ibmp-on-dark-overlay); }
        .cmp-stat-dark:hover .cmp-stat-icon { color: var(--ibmp-dark); background: var(--ibmp-bg); }
        .cmp-stat-dark .cmp-stat-meter { background: var(--ibmp-on-dark-overlay); }
        .cmp-stat-dark .cmp-stat-meter span { background: var(--ibmp-on-dark-muted); }

        /* ---------- Toolbar (search + filters) ---------- */
        .cmp-toolbar { display: flex; flex-wrap: wrap; align-items: center; gap: .5rem; margin-bottom: 1rem; }
        .cmp-search { position: relative; flex: 1 1 240px; max-width: 340px; }
        .cmp-search > .ti {
            position: absolute;
            top: 50%;
            left: .8rem;
            color: var(--ibmp-faint);
            transform: translateY(-50%);
            pointer-events: none;
        }
        .cmp-search .form-control { padding-left: 2.2rem; }
        .cmp-filter { flex: 0 1 170px; }
        .cmp-result { margin-left: auto; color: var(--ibmp-faint); font-size: .8rem; white-space: nowrap; }

        /* ---------- Table ---------- */
        .cmp-name { font-weight: 500; color: var(--ibmp-text); }
        .cmp-sub { color: var(--ibmp-faint); font-size: .75rem; }
        .cmp-chip {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            color: var(--ibmp-body);
            font-size: .82rem;
            white-space: nowrap;
        }
        .cmp-chip .ti { color: var(--ibmp-accent); font-size: 1rem; }
        .cmp-owner { display: inline-flex; align-items: center; gap: .5rem; white-space: nowrap; }
        .cmp-avatar {
            width: 28px;
            height: 28px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 50%;
            color: var(--ibmp-text);
            font-size: .72rem;
            font-weight: 600;
        }
        .tone-0 { background: #D9EFE8; }
        .tone-1 { background: #F3E6CF; }
        .tone-2 { background: #E7E3F0; }
        .tone-3 { background: #F5DFDA; }
        .tone-4 { background: #E1EDD5; }

        .cmp-actions .btn { transition: background-color .2s ease, color .2s ease; }

        /* Campaign status dots: reuse .status-tag / .status-dot from layouts/app */
        .status-dot.cmp-draft { background: var(--ibmp-status-pending); }
        .status-dot.cmp-review { background: var(--ibmp-status-progress); }
        .status-dot.cmp-ready { background: var(--ibmp-on-dark-muted); }
        .status-dot.cmp-active { background: var(--ibmp-status-done); box-shadow: 0 0 0 3px var(--ibmp-ring); }
        .status-dot.cmp-done { background: var(--ibmp-dark); }

        /* ---------- Empty state (same as the dashboard) ---------- */
        .cmp-empty { padding: 2.5rem 1rem 2rem; text-align: center; }
        .cmp-empty-icon {
            width: 56px;
            height: 56px;
            display: inline-grid;
            place-items: center;
            border-radius: 16px;
            color: var(--ibmp-accent);
            background: var(--ibmp-surface);
            font-size: 1.6rem;
        }
        .cmp-empty h3 { margin: .85rem 0 .25rem; font-size: 1rem; }
        .cmp-empty p { margin: 0 0 1rem; color: var(--ibmp-body); font-size: .85rem; }

        /* ---------- Modals ---------- */
        .cmp-section-title {
            display: flex;
            align-items: center;
            gap: .4rem;
            margin: 0 0 .75rem;
            color: var(--ibmp-faint);
            font-size: .7rem;
            font-weight: 500;
            letter-spacing: .06em;
            text-transform: uppercase;
        }
        .cmp-section-title .ti { color: var(--ibmp-accent); font-size: .95rem; }
        .cmp-section + .cmp-section { margin-top: 1.25rem; padding-top: 1.25rem; border-top: 1px solid var(--ibmp-line-soft); }
        .cmp-req { color: var(--bs-danger); }
        .form-label .cmp-optional { color: var(--ibmp-faint); font-weight: 400; }

        .cmp-detail-head { display: flex; align-items: center; gap: .85rem; }
        .cmp-detail-icon {
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 12px;
            color: var(--ibmp-accent);
            background: var(--ibmp-surface);
            font-size: 1.3rem;
        }
        .cmp-detail-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .75rem; }
        .cmp-detail-item { padding: .75rem .9rem; border-radius: 12px; background: var(--ibmp-surface); }
        .cmp-detail-item dt { margin-bottom: .15rem; color: var(--ibmp-faint); font-size: .72rem; font-weight: 500; }
        .cmp-detail-item dd { margin: 0; font-size: .88rem; font-weight: 500; overflow-wrap: anywhere; }

        @media (max-width: 575.98px) {
            .cmp-search, .cmp-filter { flex: 1 1 100%; max-width: none; }
            .cmp-result { margin-left: 0; }
            .cmp-detail-grid { grid-template-columns: 1fr; }
        }

        @media (prefers-reduced-motion: reduce) {
            .cmp-stat, .cmp-stat * { transition: none !important; }
            .cmp-stat:hover { transform: none; }
        }
    </style>
@endpush

@use('App\Models\Campaign')
@use('Illuminate\Support\Facades\Route')

@section('content')
    @php
        // Data the controller is expected to pass. Defaults keep the page usable until it does.
        $campaigns = collect($campaigns ?? []);
        $users = collect($users ?? []);
        $marketingPlans = collect($marketingPlans ?? []);

        $total = $campaigns->count();
        $statusCount = fn (string $status) => $campaigns->where('status', $status)->count();
        $percentOf = fn (int $value) => $total > 0 ? (int) round($value / $total * 100) : 0;

        $statCards = [
            ['label' => 'Total campaigns', 'value' => $total, 'icon' => 'ti-target', 'dark' => true, 'note' => 'All statuses'],
            ['label' => 'Active', 'value' => $statusCount('Active'), 'icon' => 'ti-player-play', 'dark' => false],
            ['label' => 'Completed', 'value' => $statusCount('Completed'), 'icon' => 'ti-circle-check', 'dark' => false],
            ['label' => 'Draft', 'value' => $statusCount('Draft'), 'icon' => 'ti-file-pencil', 'dark' => false],
        ];

        // Status -> dot colour group
        $statusGroup = [
            'Draft' => 'cmp-draft',
            'Planning' => 'cmp-review',
            'Approval Pending' => 'cmp-review',
            'Finance Pending' => 'cmp-review',
            'Paused' => 'cmp-review',
            'Approved' => 'cmp-ready',
            'Funded' => 'cmp-ready',
            'Ready to Launch' => 'cmp-ready',
            'Scheduled' => 'cmp-ready',
            'Active' => 'cmp-active',
            'Completed' => 'cmp-done',
            'Closed' => 'cmp-done',
        ];

        $platformIcons = [
            'Facebook' => 'ti-brand-facebook',
            'Instagram' => 'ti-brand-instagram',
            'Google' => 'ti-brand-google',
            'TikTok' => 'ti-brand-tiktok',
            'YouTube' => 'ti-brand-youtube',
            'WhatsApp' => 'ti-brand-whatsapp',
        ];

        // Backend endpoints (follow the module's 5-route convention). Empty until the routes exist.
        $storeUrl = Route::has('campaigns.store') ? route('campaigns.store') : '';
        $updateUrl = Route::has('campaigns.update') ? route('campaigns.update') : '';
        $hasDestroy = Route::has('campaigns.destroy');

        $money = fn ($value) => $value === null || $value === '' ? '—' : number_format((float) $value, 2);
        $number = fn ($value) => $value === null || $value === '' ? '—' : number_format((int) $value);

        $modals = [
            ['key' => 'add', 'title' => 'Create Campaign', 'subtitle' => 'Set up a new campaign and its targets.', 'action' => $storeUrl, 'put' => false, 'success' => 'Created'],
            ['key' => 'edit', 'title' => 'Edit Campaign', 'subtitle' => 'Update the campaign details.', 'action' => $updateUrl, 'put' => true, 'success' => 'Updated'],
        ];
    @endphp

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="h4 mb-1">Campaigns</h2>
            <p class="text-muted small mb-0">Plan, launch and track every marketing campaign in one place.</p>
        </div>
        @can('add campaigns')
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-campaign-modal" id="btn-add-campaign">
                <i class="ti ti-plus me-1" aria-hidden="true"></i> Create Campaign
            </button>
        @endcan
    </div>

    <div data-dash-enter>
        {{-- Summary cards --}}
        <div class="row g-3 mb-4">
            @foreach ($statCards as $card)
                @php $share = $percentOf($card['value']); @endphp
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="cmp-stat {{ $card['dark'] ? 'cmp-stat-dark' : '' }}">
                        <div class="cmp-stat-top">
                            <p class="cmp-label">{{ $card['label'] }}</p>
                            <span class="cmp-stat-icon"><i class="ti {{ $card['icon'] }}" aria-hidden="true"></i></span>
                        </div>
                        <div>
                            <p class="cmp-stat-value" data-countup>{{ $card['value'] }}</p>
                            <div class="cmp-stat-meter" aria-hidden="true">
                                <span style="width: {{ $card['dark'] ? ($total > 0 ? 100 : 0) : $share }}%;"></span>
                            </div>
                            <p class="cmp-stat-note">{{ $card['note'] ?? $share.'% of all campaigns' }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Campaign list --}}
        <div class="card">
            <div class="card-body">
                @if ($campaigns->isNotEmpty())
                    <div class="cmp-toolbar" role="search" aria-label="Filter campaigns">
                        <div class="cmp-search">
                            <i class="ti ti-search" aria-hidden="true"></i>
                            <label for="campaign-search" class="visually-hidden">Search campaigns</label>
                            <input type="search" class="form-control" id="campaign-search" placeholder="Search name, owner or language">
                        </div>
                        <div class="cmp-filter">
                            <label for="filter-status" class="visually-hidden">Status</label>
                            <select class="form-select" id="filter-status" data-filter="status">
                                <option value="">All statuses</option>
                                @foreach (Campaign::STATUSES as $status)
                                    <option value="{{ $status }}">{{ $status }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="cmp-filter">
                            <label for="filter-objective" class="visually-hidden">Objective</label>
                            <select class="form-select" id="filter-objective" data-filter="objective">
                                <option value="">All objectives</option>
                                @foreach (Campaign::OBJECTIVES as $objective)
                                    <option value="{{ $objective }}">{{ $objective }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="cmp-filter">
                            <label for="filter-platform" class="visually-hidden">Platform</label>
                            <select class="form-select" id="filter-platform" data-filter="platform">
                                <option value="">All platforms</option>
                                @foreach (Campaign::PLATFORMS as $platform)
                                    <option value="{{ $platform }}">{{ $platform }}</option>
                                @endforeach
                            </select>
                        </div>
                        <span class="cmp-result" id="campaign-result" aria-live="polite">{{ $total }} {{ Str::plural('campaign', $total) }}</span>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover align-middle w-100 mb-0" id="campaigns-table">
                        <thead>
                            <tr>
                                <th scope="col">Campaign Name</th>
                                <th scope="col">Objective</th>
                                <th scope="col">Platform</th>
                                <th scope="col">Start Date</th>
                                <th scope="col">End Date</th>
                                <th scope="col" class="text-end">Budget</th>
                                <th scope="col">Owner</th>
                                <th scope="col">Status</th>
                                <th scope="col" class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($campaigns as $campaign)
                                @php
                                    $ownerName = $campaign->owner->name ?? '—';
                                    $start = $campaign->start_date ? \Illuminate\Support\Carbon::parse($campaign->start_date) : null;
                                    $end = $campaign->end_date ? \Illuminate\Support\Carbon::parse($campaign->end_date) : null;
                                    $rowData = [
                                        'id' => $campaign->id,
                                        'name' => $campaign->name,
                                        'marketing_plan_id' => $campaign->marketing_plan_id,
                                        'marketing_plan' => $marketingPlans->firstWhere('id', $campaign->marketing_plan_id)->name ?? null,
                                        'objective' => $campaign->objective,
                                        'platform' => $campaign->platform,
                                        'language' => $campaign->language,
                                        'start_date' => $start?->format('Y-m-d'),
                                        'end_date' => $end?->format('Y-m-d'),
                                        'start_label' => $start?->format('d M Y'),
                                        'end_label' => $end?->format('d M Y'),
                                        'lead_target' => $campaign->lead_target,
                                        'conversion_target' => $campaign->conversion_target,
                                        'revenue_target' => $campaign->revenue_target,
                                        'proposed_budget' => $campaign->proposed_budget,
                                        'owner_id' => $campaign->owner_id,
                                        'owner' => $ownerName,
                                        'status' => $campaign->status,
                                    ];
                                @endphp
                                <tr id="campaign-{{ $campaign->id }}"
                                    data-status="{{ $campaign->status }}"
                                    data-objective="{{ $campaign->objective }}"
                                    data-platform="{{ $campaign->platform }}"
                                    data-search="{{ mb_strtolower($campaign->name.' '.$ownerName.' '.$campaign->language) }}">
                                    <td>
                                        <div class="cmp-name">{{ $campaign->name }}</div>
                                        @if ($campaign->language)
                                            <div class="cmp-sub"><i class="ti ti-language" aria-hidden="true"></i> {{ $campaign->language }}</div>
                                        @endif
                                    </td>
                                    <td><span class="cmp-chip"><i class="ti ti-flag" aria-hidden="true"></i>{{ $campaign->objective }}</span></td>
                                    <td>
                                        @if ($campaign->platform)
                                            <span class="cmp-chip"><i class="ti {{ $platformIcons[$campaign->platform] ?? 'ti-world' }}" aria-hidden="true"></i>{{ $campaign->platform }}</span>
                                        @else
                                            <span class="cmp-chip"><i class="ti ti-world" aria-hidden="true"></i>All platforms</span>
                                        @endif
                                    </td>
                                    <td class="text-nowrap">{{ $start?->format('d M Y') ?? '—' }}</td>
                                    <td class="text-nowrap">{{ $end?->format('d M Y') ?? '—' }}</td>
                                    <td class="text-end text-nowrap">{{ $money($campaign->proposed_budget) }}</td>
                                    <td>
                                        <span class="cmp-owner">
                                            <span class="cmp-avatar tone-{{ ($campaign->owner_id ?? 0) % 5 }}" aria-hidden="true">{{ mb_strtoupper(mb_substr($ownerName, 0, 1)) }}</span>
                                            {{ $ownerName }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="status-tag">
                                            <span class="status-dot {{ $statusGroup[$campaign->status] ?? 'cmp-draft' }}" aria-hidden="true"></span>
                                            <span class="status-label">{{ $campaign->status }}</span>
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm cmp-actions" role="group">
                                            <button type="button" class="btn btn-outline-secondary btn-view-campaign"
                                                data-campaign='@json($rowData)'
                                                title="View" aria-label="View campaign {{ $campaign->name }}"><i class="ti ti-eye" aria-hidden="true"></i></button>
                                            @can('update campaigns')
                                                <button type="button" class="btn btn-outline-primary btn-edit-campaign"
                                                    data-campaign='@json($rowData)'
                                                    title="Edit" aria-label="Edit campaign {{ $campaign->name }}"><i class="ti ti-pencil" aria-hidden="true"></i></button>
                                            @endcan
                                            @can('delete campaigns')
                                                <button type="button" class="btn btn-outline-danger btn-delete-campaign"
                                                    data-name="{{ $campaign->name }}"
                                                    data-url="{{ $hasDestroy ? route('campaigns.destroy', $campaign) : '' }}"
                                                    title="Delete" aria-label="Delete campaign {{ $campaign->name }}"><i class="ti ti-trash" aria-hidden="true"></i></button>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9">
                                        <div class="cmp-empty">
                                            <span class="cmp-empty-icon"><i class="ti ti-target-off" aria-hidden="true"></i></span>
                                            <h3>No campaigns yet</h3>
                                            <p>Campaigns you create will show up here with their schedule, budget and status.</p>
                                            @can('add campaigns')
                                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#add-campaign-modal">
                                                    <i class="ti ti-plus" aria-hidden="true"></i> Create Campaign
                                                </button>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @endforelse

                            @if ($campaigns->isNotEmpty())
                                <tr id="campaign-no-match" hidden>
                                    <td colspan="9">
                                        <div class="cmp-empty">
                                            <span class="cmp-empty-icon"><i class="ti ti-search-off" aria-hidden="true"></i></span>
                                            <h3>No matching campaigns</h3>
                                            <p>Try a different search term or clear the filters.</p>
                                            <button type="button" class="btn btn-outline-secondary btn-sm" id="btn-clear-filters">
                                                <i class="ti ti-filter-off" aria-hidden="true"></i> Clear filters
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Add / Edit Campaign Modals --}}
    @foreach ($modals as $modal)
        @php $p = $modal['key']; @endphp
        <div class="modal fade" id="{{ $p }}-campaign-modal" tabindex="-1" aria-labelledby="{{ $p }}-campaign-title" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                <div class="modal-content" style="border-radius: 1rem; border: none;">
                    <form id="{{ $p }}-campaign-form" action="{{ $modal['action'] }}" method="POST" novalidate data-ajax-form>
                        @if ($modal['put'])
                            @method('PUT')
                        @endif
                        <div class="modal-header border-0 pb-0">
                            <div>
                                <h5 class="modal-title fw-semibold" id="{{ $p }}-campaign-title">{{ $modal['title'] }}</h5>
                                <p class="text-muted small mb-0">{{ $modal['subtitle'] }} Fields marked <span class="cmp-req">*</span> are required.</p>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            @if ($modal['put'])
                                <input type="hidden" id="edit-id" name="id">
                            @endif

                            <div class="cmp-section">
                                <p class="cmp-section-title"><i class="ti ti-info-circle" aria-hidden="true"></i> Campaign details</p>
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label for="{{ $p }}-name" class="form-label">Campaign Name <span class="cmp-req">*</span></label>
                                        <input type="text" class="form-control" id="{{ $p }}-name" name="name" maxlength="200" placeholder="e.g. Summer Sale 2027" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="{{ $p }}-marketing_plan_id" class="form-label">Marketing Plan <span class="cmp-req">*</span></label>
                                        <select class="form-select" id="{{ $p }}-marketing_plan_id" name="marketing_plan_id" required>
                                            <option value="">Select marketing plan</option>
                                            @foreach ($marketingPlans as $plan)
                                                <option value="{{ $plan->id }}">{{ $plan->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="{{ $p }}-objective" class="form-label">Objective <span class="cmp-req">*</span></label>
                                        <select class="form-select" id="{{ $p }}-objective" name="objective" required>
                                            <option value="">Select objective</option>
                                            @foreach (Campaign::OBJECTIVES as $objective)
                                                <option value="{{ $objective }}">{{ $objective }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="{{ $p }}-platform" class="form-label">Platform <span class="cmp-optional">(optional)</span></label>
                                        <select class="form-select" id="{{ $p }}-platform" name="platform">
                                            <option value="">All platforms</option>
                                            @foreach (Campaign::PLATFORMS as $platform)
                                                <option value="{{ $platform }}">{{ $platform }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="{{ $p }}-language" class="form-label">Language <span class="cmp-optional">(optional)</span></label>
                                        <input type="text" class="form-control" id="{{ $p }}-language" name="language" maxlength="100" placeholder="All languages">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="{{ $p }}-owner_id" class="form-label">Owner <span class="cmp-req">*</span></label>
                                        <select class="form-select" id="{{ $p }}-owner_id" name="owner_id" required>
                                            <option value="">Select owner</option>
                                            @foreach ($users as $user)
                                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="{{ $p }}-status" class="form-label">Status <span class="cmp-req">*</span></label>
                                        <select class="form-select" id="{{ $p }}-status" name="status" required>
                                            @foreach (Campaign::STATUSES as $status)
                                                <option value="{{ $status }}" @selected($status === 'Draft')>{{ $status }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="cmp-section">
                                <p class="cmp-section-title"><i class="ti ti-calendar-event" aria-hidden="true"></i> Schedule</p>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="{{ $p }}-start_date" class="form-label">Start Date <span class="cmp-req">*</span></label>
                                        <input type="date" class="form-control" id="{{ $p }}-start_date" name="start_date" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="{{ $p }}-end_date" class="form-label">End Date <span class="cmp-req">*</span></label>
                                        <input type="date" class="form-control" id="{{ $p }}-end_date" name="end_date" required>
                                    </div>
                                </div>
                            </div>

                            <div class="cmp-section">
                                <p class="cmp-section-title"><i class="ti ti-chart-arrows-vertical" aria-hidden="true"></i> Targets &amp; budget</p>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="{{ $p }}-lead_target" class="form-label">Lead Target <span class="cmp-optional">(optional)</span></label>
                                        <input type="number" class="form-control" id="{{ $p }}-lead_target" name="lead_target" min="0" step="1" inputmode="numeric" placeholder="0">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="{{ $p }}-conversion_target" class="form-label">Conversion Target <span class="cmp-optional">(optional)</span></label>
                                        <input type="number" class="form-control" id="{{ $p }}-conversion_target" name="conversion_target" min="0" step="1" inputmode="numeric" placeholder="0">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="{{ $p }}-revenue_target" class="form-label">Revenue Target <span class="cmp-optional">(optional)</span></label>
                                        <input type="number" class="form-control" id="{{ $p }}-revenue_target" name="revenue_target" min="0" step="0.01" inputmode="decimal" placeholder="0.00">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="{{ $p }}-proposed_budget" class="form-label">Proposed Budget <span class="cmp-optional">(optional)</span></label>
                                        <input type="number" class="form-control" id="{{ $p }}-proposed_budget" name="proposed_budget" min="0" step="0.01" inputmode="decimal" placeholder="0.00">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer border-0 pt-0">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary" data-loading="Saving" data-success="{{ $modal['success'] }}">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

    {{-- View Campaign Modal --}}
    <div class="modal fade" id="view-campaign-modal" tabindex="-1" aria-labelledby="view-campaign-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <div class="modal-header border-0 pb-0">
                    <div class="cmp-detail-head">
                        <span class="cmp-detail-icon"><i class="ti ti-target" aria-hidden="true"></i></span>
                        <div>
                            <h5 class="modal-title fw-semibold" id="view-campaign-title" data-view="name"></h5>
                            <span class="status-tag mt-1">
                                <span class="status-dot" data-view-dot aria-hidden="true"></span>
                                <span data-view="status"></span>
                            </span>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <dl class="cmp-detail-grid mb-0">
                        <div class="cmp-detail-item"><dt>Marketing Plan</dt><dd data-view="marketing_plan"></dd></div>
                        <div class="cmp-detail-item"><dt>Objective</dt><dd data-view="objective"></dd></div>
                        <div class="cmp-detail-item"><dt>Platform</dt><dd data-view="platform"></dd></div>
                        <div class="cmp-detail-item"><dt>Language</dt><dd data-view="language"></dd></div>
                        <div class="cmp-detail-item"><dt>Start Date</dt><dd data-view="start_label"></dd></div>
                        <div class="cmp-detail-item"><dt>End Date</dt><dd data-view="end_label"></dd></div>
                        <div class="cmp-detail-item"><dt>Lead Target</dt><dd data-view="lead_target"></dd></div>
                        <div class="cmp-detail-item"><dt>Conversion Target</dt><dd data-view="conversion_target"></dd></div>
                        <div class="cmp-detail-item"><dt>Revenue Target</dt><dd data-view="revenue_target"></dd></div>
                        <div class="cmp-detail-item"><dt>Proposed Budget</dt><dd data-view="proposed_budget"></dd></div>
                        <div class="cmp-detail-item"><dt>Owner</dt><dd data-view="owner"></dd></div>
                    </dl>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(function() {
            var STATUS_GROUP = @json($statusGroup);
            var FLASH_KEY = 'ibmp.campaigns.flash';

            /* ---------- Message carried over a page reload ---------- */
            try {
                var flash = sessionStorage.getItem(FLASH_KEY);
                if (flash) {
                    sessionStorage.removeItem(FLASH_KEY);
                    IBMP.toast(flash);
                }
            } catch (e) { /* storage unavailable */ }

            function reloadWith(message) {
                try { sessionStorage.setItem(FLASH_KEY, message); } catch (e) { /* ignore */ }
                window.location.reload();
            }

            /* ---------- Search + filters (client side) ---------- */
            var $rows = $('#campaigns-table tbody tr[id^="campaign-"]').not('#campaign-no-match');
            var $search = $('#campaign-search');
            var $filters = $('[data-filter]');

            function applyFilters() {
                var q = ($search.val() || '').trim().toLowerCase();
                var active = {};
                $filters.each(function() { active[this.getAttribute('data-filter')] = this.value; });

                var visible = 0;
                $rows.each(function() {
                    var row = this;
                    var match = (!q || row.getAttribute('data-search').indexOf(q) !== -1)
                        && Object.keys(active).every(function(key) {
                            return !active[key] || row.getAttribute('data-' + key) === active[key];
                        });
                    row.hidden = !match;
                    if (match) visible++;
                });

                $('#campaign-no-match').prop('hidden', visible > 0);
                $('#campaign-result').text(visible + (visible === 1 ? ' campaign' : ' campaigns'));
            }

            $search.on('input', applyFilters);
            $filters.on('change', applyFilters);
            $('#btn-clear-filters').on('click', function() {
                $search.val('');
                $filters.val('');
                applyFilters();
                $search.trigger('focus');
            });

            /* ---------- View ---------- */
            function display(key, value) {
                if (value === null || value === undefined || value === '') {
                    return { platform: 'All platforms', language: 'All languages' }[key] || '—';
                }
                if (key === 'revenue_target' || key === 'proposed_budget') {
                    return Number(value).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                }
                if (key === 'lead_target' || key === 'conversion_target') {
                    return Number(value).toLocaleString();
                }
                return value;
            }

            $('#campaigns-table').on('click', '.btn-view-campaign', function() {
                var data = $(this).data('campaign');
                var modal = document.getElementById('view-campaign-modal');

                modal.querySelectorAll('[data-view]').forEach(function(el) {
                    var key = el.getAttribute('data-view');
                    el.textContent = display(key, data[key]);
                });
                modal.querySelector('[data-view-dot]').className = 'status-dot ' + (STATUS_GROUP[data.status] || 'cmp-draft');
                $(modal).modal('show');
            });

            /* ---------- Add / Edit forms ---------- */
            $.validator.addMethod('notBeforeStart', function(value, element) {
                var start = $(element.form).find('[name="start_date"]').val();
                return this.optional(element) || !start || value >= start;
            }, 'End date cannot be before the start date');

            function setFormBusy(form, busy) {
                form.classList.toggle('is-busy', busy);
                form.querySelectorAll('input:not([type="hidden"]), select').forEach(function(field) {
                    if (field.tagName === 'SELECT') {
                        field.disabled = busy;
                    } else {
                        field.readOnly = busy;
                    }
                });
                form.querySelectorAll('[data-bs-dismiss="modal"]').forEach(function(button) {
                    button.disabled = busy;
                });
            }

            $('#add-campaign-modal, #edit-campaign-modal').on('hide.bs.modal', function(e) {
                if (this.querySelector('form.is-busy')) e.preventDefault();
            });

            function saveFailed(form, validator, button, xhr) {
                IBMP.button.reset(button);
                setFormBusy(form, false);

                var json = xhr.responseJSON || {};
                var message = json.message || 'Something went wrong.';

                if (xhr.status === 422 && json.errors) {
                    var fieldErrors = {};
                    var otherErrors = [];

                    Object.keys(json.errors).forEach(function(name) {
                        var field = form.elements[name];
                        if (field && field.type !== 'hidden') {
                            fieldErrors[name] = json.errors[name][0];
                        } else {
                            otherErrors.push(json.errors[name][0]);
                        }
                    });

                    if (Object.keys(fieldErrors).length) validator.showErrors(fieldErrors);
                    if (!otherErrors.length) return;
                    message = otherErrors.join(' ');
                }

                Swal.fire({ icon: 'error', title: 'Error', text: message });
            }

            function notConnected() {
                Swal.fire({
                    icon: 'info',
                    title: 'Not available yet',
                    text: 'Campaign saving is not connected to the server yet.'
                });
            }

            function validateOptions(onSubmit) {
                return {
                    rules: {
                        name: { required: true, maxlength: 200 },
                        marketing_plan_id: { required: true },
                        objective: { required: true },
                        language: { maxlength: 100 },
                        owner_id: { required: true },
                        status: { required: true },
                        start_date: { required: true },
                        end_date: { required: true, notBeforeStart: true },
                        lead_target: { digits: true },
                        conversion_target: { digits: true },
                        revenue_target: { number: true, min: 0 },
                        proposed_budget: { number: true, min: 0 }
                    },
                    messages: {
                        name: { required: 'Please enter campaign name' },
                        marketing_plan_id: { required: 'Please select marketing plan' },
                        objective: { required: 'Please select objective' },
                        owner_id: { required: 'Please select owner' },
                        status: { required: 'Please select status' },
                        start_date: { required: 'Please select start date' },
                        end_date: { required: 'Please select end date' },
                        lead_target: { digits: 'Please enter a whole number' },
                        conversion_target: { digits: 'Please enter a whole number' }
                    },
                    errorElement: 'div',
                    errorClass: 'text-danger small',
                    highlight: function(element) { $(element).addClass('is-invalid'); },
                    unhighlight: function(element) { $(element).removeClass('is-invalid'); },
                    errorPlacement: function(error, element) { error.insertAfter(element); },
                    submitHandler: onSubmit
                };
            }

            function bindForm(form, modalSelector, successMessage) {
                var validator = $(form).validate(validateOptions(function(form) {
                    if (!form.getAttribute('action')) {
                        notConnected();
                        return;
                    }

                    var button = form.querySelector('[type="submit"]');
                    var data = new FormData(form); // read before the fields are disabled

                    IBMP.button.loading(button);
                    setFormBusy(form, true);

                    $.ajax({
                        url: form.getAttribute('action'),
                        method: 'POST',
                        data: data,
                        processData: false,
                        contentType: false
                    }).done(function(response) {
                        IBMP.button.success(button, function() {
                            setFormBusy(form, false);
                            $(modalSelector).modal('hide');
                            reloadWith(response.message || successMessage);
                        });
                    }).fail(function(xhr) {
                        saveFailed(form, validator, button, xhr);
                    });
                }));

                // Re-check the end date when the start date changes.
                $(form).find('[name="start_date"]').on('change', function() {
                    var end = $(form).find('[name="end_date"]');
                    end.attr('min', this.value);
                    if (end.val()) validator.element(end);
                });

                $(modalSelector).on('hidden.bs.modal', function() {
                    IBMP.button.reset(form.querySelector('[type="submit"]'));
                });

                return validator;
            }

            function resetForm(form, validator) {
                form.reset();
                validator.resetForm();
                $(form).find('.is-invalid').removeClass('is-invalid');
                $(form).find('[name="end_date"]').removeAttr('min');
            }

            var addForm = document.getElementById('add-campaign-form');
            var editForm = document.getElementById('edit-campaign-form');
            var addValidator = bindForm(addForm, '#add-campaign-modal', 'Campaign created');
            var editValidator = bindForm(editForm, '#edit-campaign-modal', 'Campaign updated');

            $('#add-campaign-modal').on('show.bs.modal', function() {
                resetForm(addForm, addValidator);
            });

            $('#campaigns-table').on('click', '.btn-edit-campaign', function() {
                var data = $(this).data('campaign');

                resetForm(editForm, editValidator);
                $('#edit-id').val(data.id);
                ['name', 'marketing_plan_id', 'objective', 'platform', 'language', 'owner_id', 'status',
                    'start_date', 'end_date', 'lead_target', 'conversion_target', 'revenue_target', 'proposed_budget'
                ].forEach(function(key) {
                    $('#edit-' + key).val(data[key] === null || data[key] === undefined ? '' : data[key]);
                });
                $('#edit-end_date').attr('min', data.start_date || null);
                $('#edit-campaign-modal').modal('show');
            });

            /* ---------- Delete ---------- */
            $('#campaigns-table').on('click', '.btn-delete-campaign', function() {
                var url = $(this).data('url');
                var name = $(this).data('name');

                if (!url) {
                    Swal.fire({ icon: 'info', title: 'Not available yet', text: 'Campaign deletion is not connected to the server yet.' });
                    return;
                }

                Swal.fire({
                    icon: 'warning',
                    title: 'Are you sure?',
                    text: '"' + name + '" will be permanently deleted.',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete it',
                    cancelButtonText: 'Cancel',
                    confirmButtonColor: '#dc3545',
                }).then(function(result) {
                    if (!result.isConfirmed) {
                        return;
                    }

                    $.ajax({
                        url: url,
                        method: 'DELETE'
                    }).done(function(response) {
                        reloadWith(response.message || 'Campaign deleted');
                    }).fail(function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: xhr.responseJSON?.message || 'Something went wrong.'
                        });
                    });
                });
            });
        });
    </script>
@endsection
