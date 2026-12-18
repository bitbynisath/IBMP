@extends('layouts.app')

@section('title')
    Campaign Phases
@endsection

@push('styles')
    <style>
        /* Summary cards (same look as the dashboard stat cards) */
        .campaign-stat {
            height: 100%;
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
            padding: 1.25rem;
            border-radius: 18px;
            background: var(--ibmp-surface);
            transition: background-color .2s ease, transform .2s ease;
        }

        .campaign-stat:hover { background: var(--ibmp-tint); transform: translateY(-2px); }
        .campaign-stat-top { display: flex; align-items: center; justify-content: space-between; gap: .75rem; }
        .campaign-stat-label { margin: 0; color: var(--ibmp-body); font-size: .82rem; font-weight: 500; }

        .campaign-stat-icon {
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

        .campaign-stat:hover .campaign-stat-icon { color: var(--ibmp-bg); background: var(--ibmp-accent); }
        .campaign-stat-value { margin: 0; font-size: 1.75rem; font-weight: 500; letter-spacing: -.02em; line-height: 1; }

        .campaign-stat-dark { color: var(--ibmp-bg); background: var(--ibmp-dark); }
        .campaign-stat-dark:hover { background: #235650; }
        .campaign-stat-dark .campaign-stat-label { color: var(--ibmp-on-dark-muted); }
        .campaign-stat-dark .campaign-stat-icon { color: var(--ibmp-bg); background: var(--ibmp-on-dark-overlay); }
        .campaign-stat-dark:hover .campaign-stat-icon { color: var(--ibmp-dark); background: var(--ibmp-bg); }

        /* View modal details */
        .campaign-detail { padding: .75rem .9rem; border-radius: 12px; background: var(--ibmp-surface); }
        .campaign-detail dt { margin-bottom: .15rem; color: var(--ibmp-faint); font-size: .72rem; font-weight: 500; }
        .campaign-detail dd { margin: 0; font-size: .88rem; font-weight: 500; overflow-wrap: anywhere; }

        @media (prefers-reduced-motion: reduce) {
            .campaign-stat, .campaign-stat * { transition: none !important; }
            .campaign-stat:hover { transform: none; }
        }
    </style>
@endpush

@section('content')
    @php
        $statCards = [
            ['label' => 'Total Phases', 'value' => $counts['total'], 'icon' => 'ti-timeline', 'dark' => true],
            ['label' => 'Running Now', 'value' => $counts['current'], 'icon' => 'ti-player-play', 'dark' => false],
            ['label' => 'Upcoming', 'value' => $counts['upcoming'], 'icon' => 'ti-calendar-event', 'dark' => false],
            ['label' => 'Completed', 'value' => $counts['completed'], 'icon' => 'ti-circle-check', 'dark' => false],
        ];
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="h4 mb-1">Campaign Phases</h2>
            <p class="text-muted small mb-0">Plan the timeline, budget and lead targets of each campaign phase.</p>
        </div>
        @can('add campaign phases')
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-phase-modal" id="btn-add-phase">
                <i class="ti ti-plus me-1"></i> Create Phase
            </button>
        @endcan
    </div>

    <div class="row g-3 mb-4">
        @foreach ($statCards as $card)
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="campaign-stat {{ $card['dark'] ? 'campaign-stat-dark' : '' }}">
                    <div class="campaign-stat-top">
                        <p class="campaign-stat-label">{{ $card['label'] }}</p>
                        <span class="campaign-stat-icon"><i class="ti {{ $card['icon'] }}" aria-hidden="true"></i></span>
                    </div>
                    <p class="campaign-stat-value" data-countup>{{ $card['value'] }}</p>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                {!! $dataTable->table() !!}
            </div>
        </div>
    </div>

    <!-- Add Phase Modal -->
    <div class="modal fade" id="add-phase-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="add-phase-form" action="{{ route('campaign-phases.store') }}" method="POST" enctype="multipart/form-data">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold">Create Phase</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="add-campaign-id" class="form-label">Campaign <span class="text-danger">*</span></label>
                                <select class="form-select" id="add-campaign-id" name="campaign_id" required>
                                    <option value="">Select Campaign</option>
                                    @foreach ($campaigns as $campaign)
                                        <option value="{{ $campaign->id }}">{{ $campaign->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="add-phase-type" class="form-label">Phase <span class="text-danger">*</span></label>
                                <select class="form-select" id="add-phase-type" name="phase_type" required>
                                    <option value="">Select Phase</option>
                                    @foreach (\App\Models\CampaignPhase::PHASE_TYPES as $phaseType)
                                        <option value="{{ $phaseType }}">{{ $phaseType }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="add-start-date" class="form-label">Start Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="add-start-date" name="start_date" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="add-end-date" class="form-label">End Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="add-end-date" name="end_date" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="add-budget" class="form-label">Budget</label>
                                <input type="number" class="form-control" id="add-budget" name="budget" min="0" step="0.01">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="add-target-leads" class="form-label">Target Leads</label>
                                <input type="number" class="form-control" id="add-target-leads" name="target_leads" min="0" step="1">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Phase Modal -->
    <div class="modal fade" id="edit-phase-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="edit-phase-form" action="{{ route('campaign-phases.update') }}" method="POST" enctype="multipart/form-data">
                    @method('PUT')
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold">Edit Phase</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="edit-id" name="id">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit-campaign-id" class="form-label">Campaign <span class="text-danger">*</span></label>
                                <select class="form-select" id="edit-campaign-id" name="campaign_id" required>
                                    <option value="">Select Campaign</option>
                                    @foreach ($campaigns as $campaign)
                                        <option value="{{ $campaign->id }}">{{ $campaign->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit-phase-type" class="form-label">Phase <span class="text-danger">*</span></label>
                                <select class="form-select" id="edit-phase-type" name="phase_type" required>
                                    <option value="">Select Phase</option>
                                    @foreach (\App\Models\CampaignPhase::PHASE_TYPES as $phaseType)
                                        <option value="{{ $phaseType }}">{{ $phaseType }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit-start-date" class="form-label">Start Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="edit-start-date" name="start_date" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit-end-date" class="form-label">End Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="edit-end-date" name="end_date" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit-budget" class="form-label">Budget</label>
                                <input type="number" class="form-control" id="edit-budget" name="budget" min="0" step="0.01">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit-target-leads" class="form-label">Target Leads</label>
                                <input type="number" class="form-control" id="edit-target-leads" name="target_leads" min="0" step="1">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- View Phase Modal -->
    <div class="modal fade" id="view-phase-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-semibold" id="view-title"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <dl class="row g-3 mb-0">
                        <div class="col-md-6"><div class="campaign-detail"><dt>Campaign</dt><dd id="view-campaign"></dd></div></div>
                        <div class="col-md-6"><div class="campaign-detail"><dt>Phase</dt><dd id="view-phase-type"></dd></div></div>
                        <div class="col-md-6"><div class="campaign-detail"><dt>Start Date</dt><dd id="view-start-date"></dd></div></div>
                        <div class="col-md-6"><div class="campaign-detail"><dt>End Date</dt><dd id="view-end-date"></dd></div></div>
                        <div class="col-md-6"><div class="campaign-detail"><dt>Budget</dt><dd id="view-budget"></dd></div></div>
                        <div class="col-md-6"><div class="campaign-detail"><dt>Target Leads</dt><dd id="view-target-leads"></dd></div></div>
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
    {!! $dataTable->scripts() !!}

    <script>
        $(function() {
            var table = LaravelDataTables['campaign-phases-table'];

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

            function formatAmount(value) {
                return value === '' || value === undefined || value === null
                    ? '—'
                    : Number(value).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            }

            $('#add-phase-modal').on('show.bs.modal', function() {
                $('#add-phase-form').trigger('reset');
                $('#add-phase-form').validate().resetForm();
                $('#add-phase-form').find('.is-invalid').removeClass('is-invalid');
            });

            $('#campaign-phases-table').on('click', '.btn-view-phase', function() {
                var $button = $(this);

                $('#view-title').text(($button.data('campaign') || 'Campaign') + ' – ' + $button.data('phase-type'));
                $('#view-campaign').text($button.data('campaign') || '—');
                $('#view-phase-type').text($button.data('phase-type'));
                $('#view-start-date').text($button.data('start-date-label') || '—');
                $('#view-end-date').text($button.data('end-date-label') || '—');
                $('#view-budget').text(formatAmount($button.data('budget')));
                $('#view-target-leads').text($button.data('target-leads') === '' ? '—' : $button.data('target-leads'));
                $('#view-phase-modal').modal('show');
            });

            $('#campaign-phases-table').on('click', '.btn-edit-phase', function() {
                var $button = $(this);

                $('#edit-phase-form').validate().resetForm();
                $('#edit-phase-form').find('.is-invalid').removeClass('is-invalid');
                $('#edit-id').val($button.data('id'));
                $('#edit-campaign-id').val($button.data('campaign-id'));
                $('#edit-phase-type').val($button.data('phase-type'));
                $('#edit-start-date').val($button.data('start-date'));
                $('#edit-end-date').val($button.data('end-date'));
                $('#edit-budget').val($button.data('budget'));
                $('#edit-target-leads').val($button.data('target-leads'));
                $('#edit-phase-modal').modal('show');
            });

            var validationOptions = {
                rules: {
                    campaign_id: { required: true },
                    phase_type: { required: true },
                    start_date: { required: true },
                    end_date: { required: true },
                    budget: { number: true, min: 0 },
                    target_leads: { digits: true }
                },
                messages: {
                    campaign_id: { required: 'Please select campaign' },
                    phase_type: { required: 'Please select phase' },
                    start_date: { required: 'Please select start date' },
                    end_date: { required: 'Please select end date' }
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
                }
            };

            function submitPhaseForm(form, $modal) {
                $.ajax({
                    url: form.action,
                    method: 'POST',
                    data: new FormData(form),
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        Swal.fire({
                            title: 'Submitting...',
                            text: 'Saving campaign phase, please wait.',
                            allowOutsideClick: false,
                            didOpen: function() {
                                Swal.showLoading();
                            }
                        });
                    },
                    success: function(response) {
                        Swal.close();
                        $modal.modal('hide');
                        Toast.fire({
                            icon: 'success',
                            title: response.message
                        });
                        table.ajax.reload();
                    },
                    error: function(xhr) {
                        Swal.close();
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: xhr.responseJSON?.message || 'Something went wrong.'
                        });
                    }
                });
            }

            $('#add-phase-form').validate($.extend({}, validationOptions, {
                submitHandler: function(form) {
                    submitPhaseForm(form, $('#add-phase-modal'));
                }
            }));

            $('#edit-phase-form').validate($.extend({}, validationOptions, {
                submitHandler: function(form) {
                    submitPhaseForm(form, $('#edit-phase-modal'));
                }
            }));

            $('#campaign-phases-table').on('click', '.btn-delete-phase', function() {
                var url = $(this).data('url');

                Swal.fire({
                    icon: 'warning',
                    title: 'Are you sure?',
                    text: 'This campaign phase will be permanently deleted.',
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
                        method: 'DELETE',
                        success: function(response) {
                            table.ajax.reload(null, false);
                            Toast.fire({
                                icon: 'success',
                                title: response.message
                            });
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: xhr.responseJSON?.message || 'Something went wrong.'
                            });
                        }
                    });
                });
            });
        });
    </script>
@endsection
