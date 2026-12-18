@extends('layouts.app')

@section('title')
    Campaign Audiences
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
            ['label' => 'Total Audiences', 'value' => $counts['total'], 'icon' => 'ti-users-group', 'dark' => true],
            ['label' => 'Primary', 'value' => $counts['primary'], 'icon' => 'ti-target-arrow', 'dark' => false],
            ['label' => 'Secondary', 'value' => $counts['secondary'], 'icon' => 'ti-users', 'dark' => false],
            ['label' => 'Campaigns Covered', 'value' => $counts['campaigns'], 'icon' => 'ti-speakerphone', 'dark' => false],
        ];
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="h4 mb-1">Campaign Audiences</h2>
            <p class="text-muted small mb-0">Define who each campaign is targeting.</p>
        </div>
        @can('add campaign audiences')
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-audience-modal" id="btn-add-audience">
                <i class="ti ti-plus me-1"></i> Create Audience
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

    <!-- Add Audience Modal -->
    <div class="modal fade" id="add-audience-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="add-audience-form" action="{{ route('campaign-audiences.store') }}" method="POST" enctype="multipart/form-data">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold">Create Audience</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="add-description" class="form-label">Description <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="add-description" name="description" maxlength="200" required>
                            </div>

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
                                <label for="add-type" class="form-label">Type <span class="text-danger">*</span></label>
                                <select class="form-select" id="add-type" name="type" required>
                                    <option value="">Select Type</option>
                                    @foreach (\App\Models\CampaignAudience::TYPES as $type)
                                        <option value="{{ $type }}">{{ $type }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12 mb-3">
                                <label for="add-eligibility" class="form-label">Eligibility</label>
                                <input type="text" class="form-control" id="add-eligibility" name="eligibility" maxlength="200">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="add-age-min" class="form-label">Minimum Age</label>
                                <input type="number" class="form-control" id="add-age-min" name="age_min" min="0" max="120" step="1">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="add-age-max" class="form-label">Maximum Age</label>
                                <input type="number" class="form-control" id="add-age-max" name="age_max" min="0" max="120" step="1">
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

    <!-- Edit Audience Modal -->
    <div class="modal fade" id="edit-audience-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="edit-audience-form" action="{{ route('campaign-audiences.update') }}" method="POST" enctype="multipart/form-data">
                    @method('PUT')
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold">Edit Audience</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="edit-id" name="id">

                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="edit-description" class="form-label">Description <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="edit-description" name="description" maxlength="200" required>
                            </div>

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
                                <label for="edit-type" class="form-label">Type <span class="text-danger">*</span></label>
                                <select class="form-select" id="edit-type" name="type" required>
                                    <option value="">Select Type</option>
                                    @foreach (\App\Models\CampaignAudience::TYPES as $type)
                                        <option value="{{ $type }}">{{ $type }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12 mb-3">
                                <label for="edit-eligibility" class="form-label">Eligibility</label>
                                <input type="text" class="form-control" id="edit-eligibility" name="eligibility" maxlength="200">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit-age-min" class="form-label">Minimum Age</label>
                                <input type="number" class="form-control" id="edit-age-min" name="age_min" min="0" max="120" step="1">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit-age-max" class="form-label">Maximum Age</label>
                                <input type="number" class="form-control" id="edit-age-max" name="age_max" min="0" max="120" step="1">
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

    <!-- View Audience Modal -->
    <div class="modal fade" id="view-audience-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-semibold" id="view-title"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <dl class="row g-3 mb-0">
                        <div class="col-md-6"><div class="campaign-detail"><dt>Campaign</dt><dd id="view-campaign"></dd></div></div>
                        <div class="col-md-6"><div class="campaign-detail"><dt>Type</dt><dd id="view-type"></dd></div></div>
                        <div class="col-12"><div class="campaign-detail"><dt>Eligibility</dt><dd id="view-eligibility"></dd></div></div>
                        <div class="col-md-6"><div class="campaign-detail"><dt>Minimum Age</dt><dd id="view-age-min"></dd></div></div>
                        <div class="col-md-6"><div class="campaign-detail"><dt>Maximum Age</dt><dd id="view-age-max"></dd></div></div>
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
            var table = LaravelDataTables['campaign-audiences-table'];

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

            function orDash(value) {
                return value === '' || value === undefined || value === null ? '—' : value;
            }

            $('#add-audience-modal').on('show.bs.modal', function() {
                $('#add-audience-form').trigger('reset');
                $('#add-audience-form').validate().resetForm();
                $('#add-audience-form').find('.is-invalid').removeClass('is-invalid');
            });

            $('#campaign-audiences-table').on('click', '.btn-view-audience', function() {
                var $button = $(this);

                $('#view-title').text($button.data('description'));
                $('#view-campaign').text(orDash($button.data('campaign')));
                $('#view-type').text($button.data('type'));
                $('#view-eligibility').text(orDash($button.data('eligibility')));
                $('#view-age-min').text(orDash($button.data('age-min')));
                $('#view-age-max').text(orDash($button.data('age-max')));
                $('#view-audience-modal').modal('show');
            });

            $('#campaign-audiences-table').on('click', '.btn-edit-audience', function() {
                var $button = $(this);

                $('#edit-audience-form').validate().resetForm();
                $('#edit-audience-form').find('.is-invalid').removeClass('is-invalid');
                $('#edit-id').val($button.data('id'));
                $('#edit-description').val($button.data('description'));
                $('#edit-campaign-id').val($button.data('campaign-id'));
                $('#edit-type').val($button.data('type'));
                $('#edit-eligibility').val($button.data('eligibility'));
                $('#edit-age-min').val($button.data('age-min'));
                $('#edit-age-max').val($button.data('age-max'));
                $('#edit-audience-modal').modal('show');
            });

            var validationOptions = {
                rules: {
                    description: { required: true, maxlength: 200 },
                    campaign_id: { required: true },
                    type: { required: true },
                    eligibility: { maxlength: 200 },
                    age_min: { digits: true, max: 120 },
                    age_max: { digits: true, max: 120 }
                },
                messages: {
                    description: { required: 'Please enter audience description' },
                    campaign_id: { required: 'Please select campaign' },
                    type: { required: 'Please select type' }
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

            function submitAudienceForm(form, $modal) {
                $.ajax({
                    url: form.action,
                    method: 'POST',
                    data: new FormData(form),
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        Swal.fire({
                            title: 'Submitting...',
                            text: 'Saving campaign audience, please wait.',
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

            $('#add-audience-form').validate($.extend({}, validationOptions, {
                submitHandler: function(form) {
                    submitAudienceForm(form, $('#add-audience-modal'));
                }
            }));

            $('#edit-audience-form').validate($.extend({}, validationOptions, {
                submitHandler: function(form) {
                    submitAudienceForm(form, $('#edit-audience-modal'));
                }
            }));

            $('#campaign-audiences-table').on('click', '.btn-delete-audience', function() {
                var url = $(this).data('url');

                Swal.fire({
                    icon: 'warning',
                    title: 'Are you sure?',
                    text: 'This campaign audience will be permanently deleted.',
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
