@extends('layouts.app')

@section('title')
    Campaigns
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
            ['label' => 'Total Campaigns', 'value' => $counts['total'], 'icon' => 'ti-target', 'dark' => true],
            ['label' => 'Active Campaigns', 'value' => $counts['active'], 'icon' => 'ti-player-play', 'dark' => false],
            ['label' => 'Completed Campaigns', 'value' => $counts['completed'], 'icon' => 'ti-circle-check', 'dark' => false],
            ['label' => 'Draft Campaigns', 'value' => $counts['draft'], 'icon' => 'ti-file-pencil', 'dark' => false],
        ];
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="h4 mb-1">Campaigns</h2>
            <p class="text-muted small mb-0">Plan, launch and track every marketing campaign.</p>
        </div>
        @can('add campaigns')
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-campaign-modal" id="btn-add-campaign">
                <i class="ti ti-plus me-1"></i> Create Campaign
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

    <!-- Add Campaign Modal -->
    <div class="modal fade" id="add-campaign-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="add-campaign-form" action="{{ route('campaigns.store') }}" method="POST" enctype="multipart/form-data">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold">Create Campaign</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="add-name" class="form-label">Campaign Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="add-name" name="name" maxlength="200" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="add-marketing-plan-id" class="form-label">Marketing Plan <span class="text-danger">*</span></label>
                                <select class="form-select" id="add-marketing-plan-id" name="marketing_plan_id" required>
                                    <option value="">Select Marketing Plan</option>
                                    @foreach ($marketingPlans as $marketingPlan)
                                        <option value="{{ $marketingPlan->id }}">{{ $marketingPlan->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="add-objective" class="form-label">Objective <span class="text-danger">*</span></label>
                                <select class="form-select" id="add-objective" name="objective" required>
                                    <option value="">Select Objective</option>
                                    @foreach (\App\Models\Campaign::OBJECTIVES as $objective)
                                        <option value="{{ $objective }}">{{ $objective }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="add-platform" class="form-label">Platform</label>
                                <select class="form-select" id="add-platform" name="platform">
                                    <option value="">All Platforms</option>
                                    <option value="Facebook">Facebook</option>
                                    <option value="Instagram">Instagram</option>
                                    <option value="Google">Google</option>
                                    <option value="TikTok">TikTok</option>
                                    <option value="YouTube">YouTube</option>
                                    <option value="WhatsApp">WhatsApp</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="add-language" class="form-label">Language</label>
                                <input type="text" class="form-control" id="add-language" name="language" maxlength="100">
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
                                <label for="add-lead-target" class="form-label">Lead Target</label>
                                <input type="number" class="form-control" id="add-lead-target" name="lead_target" min="0" step="1">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="add-conversion-target" class="form-label">Conversion Target</label>
                                <input type="number" class="form-control" id="add-conversion-target" name="conversion_target" min="0" step="1">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="add-revenue-target" class="form-label">Revenue Target</label>
                                <input type="number" class="form-control" id="add-revenue-target" name="revenue_target" min="0" step="0.01">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="add-proposed-budget" class="form-label">Proposed Budget</label>
                                <input type="number" class="form-control" id="add-proposed-budget" name="proposed_budget" min="0" step="0.01">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="add-owner-id" class="form-label">Owner <span class="text-danger">*</span></label>
                                <select class="form-select" id="add-owner-id" name="owner_id" required>
                                    <option value="">Select Owner</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="add-status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select" id="add-status" name="status" required>
                                    @foreach (\App\Models\Campaign::STATUSES as $status)
                                        <option value="{{ $status }}" @selected($status === 'Draft')>{{ $status }}</option>
                                    @endforeach
                                </select>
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

    <!-- Edit Campaign Modal -->
    <div class="modal fade" id="edit-campaign-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="edit-campaign-form" action="{{ route('campaigns.update') }}" method="POST" enctype="multipart/form-data">
                    @method('PUT')
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold">Edit Campaign</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="edit-id" name="id">

                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="edit-name" class="form-label">Campaign Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="edit-name" name="name" maxlength="200" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit-marketing-plan-id" class="form-label">Marketing Plan <span class="text-danger">*</span></label>
                                <select class="form-select" id="edit-marketing-plan-id" name="marketing_plan_id" required>
                                    <option value="">Select Marketing Plan</option>
                                    @foreach ($marketingPlans as $marketingPlan)
                                        <option value="{{ $marketingPlan->id }}">{{ $marketingPlan->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit-objective" class="form-label">Objective <span class="text-danger">*</span></label>
                                <select class="form-select" id="edit-objective" name="objective" required>
                                    <option value="">Select Objective</option>
                                    @foreach (\App\Models\Campaign::OBJECTIVES as $objective)
                                        <option value="{{ $objective }}">{{ $objective }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit-platform" class="form-label">Platform</label>
                                <select class="form-select" id="edit-platform" name="platform">
                                    <option value="">All Platforms</option>
                                    <option value="Facebook">Facebook</option>
                                    <option value="Instagram">Instagram</option>
                                    <option value="Google">Google</option>
                                    <option value="TikTok">TikTok</option>
                                    <option value="YouTube">YouTube</option>
                                    <option value="WhatsApp">WhatsApp</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit-language" class="form-label">Language</label>
                                <input type="text" class="form-control" id="edit-language" name="language" maxlength="100">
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
                                <label for="edit-lead-target" class="form-label">Lead Target</label>
                                <input type="number" class="form-control" id="edit-lead-target" name="lead_target" min="0" step="1">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit-conversion-target" class="form-label">Conversion Target</label>
                                <input type="number" class="form-control" id="edit-conversion-target" name="conversion_target" min="0" step="1">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit-revenue-target" class="form-label">Revenue Target</label>
                                <input type="number" class="form-control" id="edit-revenue-target" name="revenue_target" min="0" step="0.01">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit-proposed-budget" class="form-label">Proposed Budget</label>
                                <input type="number" class="form-control" id="edit-proposed-budget" name="proposed_budget" min="0" step="0.01">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit-owner-id" class="form-label">Owner <span class="text-danger">*</span></label>
                                <select class="form-select" id="edit-owner-id" name="owner_id" required>
                                    <option value="">Select Owner</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit-status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select" id="edit-status" name="status" required>
                                    @foreach (\App\Models\Campaign::STATUSES as $status)
                                        <option value="{{ $status }}">{{ $status }}</option>
                                    @endforeach
                                </select>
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

    <!-- View Campaign Modal -->
    <div class="modal fade" id="view-campaign-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-semibold" id="view-name"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <dl class="row g-3 mb-0">
                        <div class="col-md-6"><div class="campaign-detail"><dt>Marketing Plan</dt><dd id="view-marketing-plan"></dd></div></div>
                        <div class="col-md-6"><div class="campaign-detail"><dt>Objective</dt><dd id="view-objective"></dd></div></div>
                        <div class="col-md-6"><div class="campaign-detail"><dt>Platform</dt><dd id="view-platform"></dd></div></div>
                        <div class="col-md-6"><div class="campaign-detail"><dt>Language</dt><dd id="view-language"></dd></div></div>
                        <div class="col-md-6"><div class="campaign-detail"><dt>Start Date</dt><dd id="view-start-date"></dd></div></div>
                        <div class="col-md-6"><div class="campaign-detail"><dt>End Date</dt><dd id="view-end-date"></dd></div></div>
                        <div class="col-md-6"><div class="campaign-detail"><dt>Lead Target</dt><dd id="view-lead-target"></dd></div></div>
                        <div class="col-md-6"><div class="campaign-detail"><dt>Conversion Target</dt><dd id="view-conversion-target"></dd></div></div>
                        <div class="col-md-6"><div class="campaign-detail"><dt>Revenue Target</dt><dd id="view-revenue-target"></dd></div></div>
                        <div class="col-md-6"><div class="campaign-detail"><dt>Proposed Budget</dt><dd id="view-proposed-budget"></dd></div></div>
                        <div class="col-md-6"><div class="campaign-detail"><dt>Owner</dt><dd id="view-owner"></dd></div></div>
                        <div class="col-md-6"><div class="campaign-detail"><dt>Status</dt><dd id="view-status"></dd></div></div>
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
            var table = LaravelDataTables['campaigns-table'];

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

            $.validator.addMethod('endAfterStart', function(value, element) {
                var startDate = $(element).closest('form').find('[name="start_date"]').val();
                return this.optional(element) || !startDate || value >= startDate;
            }, 'End date cannot be before start date');

            $('#add-campaign-modal').on('show.bs.modal', function() {
                $('#add-campaign-form').trigger('reset');
                $('#add-campaign-form').validate().resetForm();
                $('#add-campaign-form').find('.is-invalid').removeClass('is-invalid');
            });

            $('#campaigns-table').on('click', '.btn-view-campaign', function() {
                var $button = $(this);

                $('#view-name').text($button.data('name'));
                $('#view-marketing-plan').text($button.data('marketing-plan') || '—');
                $('#view-objective').text($button.data('objective'));
                $('#view-platform').text($button.data('platform') || 'All Platforms');
                $('#view-language').text($button.data('language') || 'All Languages');
                $('#view-start-date').text($button.data('start-date-label'));
                $('#view-end-date').text($button.data('end-date-label'));
                $('#view-lead-target').text($button.data('lead-target') || '—');
                $('#view-conversion-target').text($button.data('conversion-target') || '—');
                $('#view-revenue-target').text($button.data('revenue-target') || '—');
                $('#view-proposed-budget').text($button.data('proposed-budget') || '—');
                $('#view-owner').text($button.data('owner') || '—');
                $('#view-status').text($button.data('status'));
                $('#view-campaign-modal').modal('show');
            });

            $('#campaigns-table').on('click', '.btn-edit-campaign', function() {
                var $button = $(this);

                $('#edit-campaign-form').validate().resetForm();
                $('#edit-campaign-form').find('.is-invalid').removeClass('is-invalid');
                $('#edit-id').val($button.data('id'));
                $('#edit-name').val($button.data('name'));
                $('#edit-marketing-plan-id').val($button.data('marketing-plan-id'));
                $('#edit-objective').val($button.data('objective'));
                $('#edit-platform').val($button.data('platform'));
                $('#edit-language').val($button.data('language'));
                $('#edit-start-date').val($button.data('start-date'));
                $('#edit-end-date').val($button.data('end-date'));
                $('#edit-lead-target').val($button.data('lead-target'));
                $('#edit-conversion-target').val($button.data('conversion-target'));
                $('#edit-revenue-target').val($button.data('revenue-target'));
                $('#edit-proposed-budget').val($button.data('proposed-budget'));
                $('#edit-owner-id').val($button.data('owner-id'));
                $('#edit-status').val($button.data('status'));
                $('#edit-campaign-modal').modal('show');
            });

            $('#add-campaign-form').validate({
                rules: {
                    name: {
                        required: true,
                        maxlength: 200
                    },
                    marketing_plan_id: {
                        required: true
                    },
                    objective: {
                        required: true
                    },
                    language: {
                        maxlength: 100
                    },
                    start_date: {
                        required: true
                    },
                    end_date: {
                        required: true,
                        endAfterStart: true
                    },
                    lead_target: {
                        digits: true
                    },
                    conversion_target: {
                        digits: true
                    },
                    revenue_target: {
                        number: true,
                        min: 0
                    },
                    proposed_budget: {
                        number: true,
                        min: 0
                    },
                    owner_id: {
                        required: true
                    },
                    status: {
                        required: true
                    }
                },
                messages: {
                    name: {
                        required: 'Please enter campaign name'
                    },
                    marketing_plan_id: {
                        required: 'Please select marketing plan'
                    },
                    objective: {
                        required: 'Please select objective'
                    },
                    start_date: {
                        required: 'Please select start date'
                    },
                    end_date: {
                        required: 'Please select end date'
                    },
                    owner_id: {
                        required: 'Please select owner'
                    },
                    status: {
                        required: 'Please select status'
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
                    $.ajax({
                        url: form.action,
                        method: 'POST',
                        data: new FormData(form),
                        processData: false,
                        contentType: false,
                        beforeSend: function() {
                            Swal.fire({
                                title: 'Submitting...',
                                text: 'Saving campaign, please wait.',
                                allowOutsideClick: false,
                                didOpen: function() {
                                    Swal.showLoading();
                                }
                            });
                        },
                        success: function(response) {
                            Swal.close();
                            $('#add-campaign-modal').modal('hide');
                            form.reset();
                            Toast.fire({
                                icon: 'success',
                                title: response.message
                            });
                            table.ajax.reload();
                        },
                        error: function(xhr) {
                            Swal.close();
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

            $('#edit-campaign-form').validate({
                rules: {
                    name: {
                        required: true,
                        maxlength: 200
                    },
                    marketing_plan_id: {
                        required: true
                    },
                    objective: {
                        required: true
                    },
                    language: {
                        maxlength: 100
                    },
                    start_date: {
                        required: true
                    },
                    end_date: {
                        required: true,
                        endAfterStart: true
                    },
                    lead_target: {
                        digits: true
                    },
                    conversion_target: {
                        digits: true
                    },
                    revenue_target: {
                        number: true,
                        min: 0
                    },
                    proposed_budget: {
                        number: true,
                        min: 0
                    },
                    owner_id: {
                        required: true
                    },
                    status: {
                        required: true
                    }
                },
                messages: {
                    name: {
                        required: 'Please enter campaign name'
                    },
                    marketing_plan_id: {
                        required: 'Please select marketing plan'
                    },
                    objective: {
                        required: 'Please select objective'
                    },
                    start_date: {
                        required: 'Please select start date'
                    },
                    end_date: {
                        required: 'Please select end date'
                    },
                    owner_id: {
                        required: 'Please select owner'
                    },
                    status: {
                        required: 'Please select status'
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
                    $.ajax({
                        url: form.action,
                        method: 'POST',
                        data: new FormData(form),
                        processData: false,
                        contentType: false,
                        beforeSend: function() {
                            Swal.fire({
                                title: 'Submitting...',
                                text: 'Saving campaign, please wait.',
                                allowOutsideClick: false,
                                didOpen: function() {
                                    Swal.showLoading();
                                }
                            });
                        },
                        success: function(response) {
                            Swal.close();
                            $('#edit-campaign-modal').modal('hide');
                            Toast.fire({
                                icon: 'success',
                                title: response.message
                            });
                            table.ajax.reload();
                        },
                        error: function(xhr) {
                            Swal.close();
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

            $('#campaigns-table').on('click', '.btn-delete-campaign', function() {
                var url = $(this).data('url');

                Swal.fire({
                    icon: 'warning',
                    title: 'Are you sure?',
                    text: 'This campaign will be permanently deleted.',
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
