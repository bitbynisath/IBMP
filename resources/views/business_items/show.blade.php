@extends('layouts.app')

@section('title')
    Business Item Details
@endsection

@section('content')

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="h4 mb-1">Business Item Details</h2>
            <p class="text-muted small mb-0">
                View complete business item information.
            </p>
        </div>

        <div class="d-flex gap-2">

            <a href="{{ route('business-items.index') }}"
                class="btn btn-outline-secondary">
                <i class="ti ti-arrow-left me-1"></i>
                Back
            </a>

            @can('update business items')
                <a href="{{ route('business-items.edit', $businessItem) }}"
                    class="btn btn-primary">
                    <i class="ti ti-pencil me-1"></i>
                    Edit
                </a>
            @endcan

        </div>
    </div>

    {{-- Basic Information --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Basic Information</h5>
        </div>

        <div class="card-body">
            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="text-muted small">Item Code</label>
                    <div class="fw-semibold">{{ $businessItem->item_code }}</div>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted small">Item Name</label>
                    <div class="fw-semibold">{{ $businessItem->name }}</div>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted small">Item Type</label>
                    <div>{{ $businessItem->itemType?->name ?? '-' }}</div>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted small">Category</label>
                    <div>{{ $businessItem->category ?? '-' }}</div>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted small">Business Unit</label>
                    <div>{{ $businessItem->businessUnit?->name ?? '-' }}</div>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted small">Branch</label>
                    <div>{{ $businessItem->branch?->name ?? '-' }}</div>
                </div>

                <div class="col-12 mb-3">
                    <label class="text-muted small">Description</label>
                    <div>{{ $businessItem->description ?? '-' }}</div>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted small">Status</label>
                    <div>
                        @php
                            $statusClass = match ($businessItem->status) {
                                'active' => 'text-bg-success',
                                'inactive' => 'text-bg-danger',
                                default => 'text-bg-secondary',
                            };
                        @endphp

                        <span class="badge {{ $statusClass }}">
                            {{ ucfirst($businessItem->status) }}
                        </span>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Pricing Information --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Pricing Information</h5>
        </div>

        <div class="card-body">
            <div class="row">

                <div class="col-md-4 mb-3">
                    <label class="text-muted small">Regular Price</label>
                    <div class="fw-semibold">
                        {{ $businessItem->currency }}
                        {{ number_format((float) $businessItem->regular_price, 2) }}
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="text-muted small">Offer Price</label>
                    <div class="fw-semibold">
                        @if($businessItem->offer_price !== null)
                            {{ $businessItem->currency }}
                            {{ number_format((float) $businessItem->offer_price, 2) }}
                        @else
                            -
                        @endif
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="text-muted small">Currency</label>
                    <div>{{ $businessItem->currency }}</div>
                </div>

            </div>
        </div>
    </div>

    {{-- Schedule and Targets --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Schedule and Targets</h5>
        </div>

        <div class="card-body">
            <div class="row">

                <div class="col-md-4 mb-3">
                    <label class="text-muted small">Start Date</label>
                    <div>{{ $businessItem->start_date?->format('d M Y') ?? '-' }}</div>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="text-muted small">End Date</label>
                    <div>{{ $businessItem->end_date?->format('d M Y') ?? '-' }}</div>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="text-muted small">Registration Close Date</label>
                    <div>{{ $businessItem->registration_close_date?->format('d M Y') ?? '-' }}</div>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="text-muted small">Capacity</label>
                    <div>{{ $businessItem->capacity ?? '-' }}</div>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="text-muted small">Target Sales</label>
                    <div>{{ $businessItem->target_sales ?? '-' }}</div>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="text-muted small">Target Revenue</label>
                    <div>
                        @if($businessItem->target_revenue !== null)
                            {{ $businessItem->currency }}
                            {{ number_format((float) $businessItem->target_revenue, 2) }}
                        @else
                            -
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Additional Information --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Additional Information</h5>
        </div>

        <div class="card-body">
            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="text-muted small">Eligibility</label>
                    <div>{{ $businessItem->eligibility ?? '-' }}</div>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted small">Languages</label>
                    <div>
                        {{ !empty($businessItem->languages)
                            ? implode(', ', $businessItem->languages)
                            : '-' }}
                    </div>
                </div>

                <div class="col-12 mb-3">
                    <label class="text-muted small">Locations</label>
                    <div>{{ $businessItem->locations ?? '-' }}</div>
                </div>

            </div>
        </div>
    </div>

    {{-- Audit Information --}}
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Audit Information</h5>
        </div>

        <div class="card-body">
            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="text-muted small">Created By</label>
                    <div>{{ $businessItem->creator?->name ?? '-' }}</div>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted small">Updated By</label>
                    <div>{{ $businessItem->updater?->name ?? '-' }}</div>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted small">Created At</label>
                    <div>{{ $businessItem->created_at?->format('d M Y, h:i A') ?? '-' }}</div>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted small">Updated At</label>
                    <div>{{ $businessItem->updated_at?->format('d M Y, h:i A') ?? '-' }}</div>
                </div>

            </div>
        </div>
    </div>

@endsection
