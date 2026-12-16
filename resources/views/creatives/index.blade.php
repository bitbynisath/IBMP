@extends('layouts.app')

@section('title')
    Creative Management
@endsection

@push('styles')
    <style>
        /* Summary cards (same look as the dashboard stat cards) */
        .creative-stat {
            height: 100%;
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
            padding: 1.25rem;
            border-radius: 18px;
            background: var(--ibmp-surface);
            transition: background-color .2s ease, transform .2s ease;
        }

        .creative-stat:hover { background: var(--ibmp-tint); transform: translateY(-2px); }
        .creative-stat-top { display: flex; align-items: center; justify-content: space-between; gap: .75rem; }
        .creative-stat-label { margin: 0; color: var(--ibmp-body); font-size: .82rem; font-weight: 500; }

        .creative-stat-icon {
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

        .creative-stat:hover .creative-stat-icon { color: var(--ibmp-bg); background: var(--ibmp-accent); }
        .creative-stat-value { margin: 0; font-size: 1.75rem; font-weight: 500; letter-spacing: -.02em; line-height: 1; }

        .creative-stat-dark { color: var(--ibmp-bg); background: var(--ibmp-dark); }
        .creative-stat-dark:hover { background: #235650; }
        .creative-stat-dark .creative-stat-label { color: var(--ibmp-on-dark-muted); }
        .creative-stat-dark .creative-stat-icon { color: var(--ibmp-bg); background: var(--ibmp-on-dark-overlay); }
        .creative-stat-dark:hover .creative-stat-icon { color: var(--ibmp-dark); background: var(--ibmp-bg); }

        /* View modal details */
        .creative-detail { padding: .75rem .9rem; border-radius: 12px; background: var(--ibmp-surface); }
        .creative-detail dt { margin-bottom: .15rem; color: var(--ibmp-faint); font-size: .72rem; font-weight: 500; }
        .creative-detail dd { margin: 0; font-size: .88rem; font-weight: 500; overflow-wrap: anywhere; }

        @media (prefers-reduced-motion: reduce) {
            .creative-stat, .creative-stat * { transition: none !important; }
            .creative-stat:hover { transform: none; }
        }
    </style>
@endpush

@section('content')
    @php
        $statCards = [
            ['label' => 'Total Creatives', 'value' => $counts['total'], 'icon' => 'ti-palette', 'dark' => true],
            ['label' => 'In Progress', 'value' => $counts['in_progress'], 'icon' => 'ti-brush', 'dark' => false],
            ['label' => 'Awaiting Review', 'value' => $counts['submitted'], 'icon' => 'ti-send', 'dark' => false],
            ['label' => 'Approved', 'value' => $counts['approved'], 'icon' => 'ti-circle-check', 'dark' => false],
        ];
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="h4 mb-1">Creative Management</h2>
            <p class="text-muted small mb-0">Request, track and approve campaign creatives.</p>
        </div>
        @can('add creatives')
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-creative-modal" id="btn-add-creative">
                <i class="ti ti-plus me-1"></i> Create Creative
            </button>
        @endcan
    </div>

    <div class="row g-3 mb-4">
        @foreach ($statCards as $card)
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="creative-stat {{ $card['dark'] ? 'creative-stat-dark' : '' }}">
                    <div class="creative-stat-top">
                        <p class="creative-stat-label">{{ $card['label'] }}</p>
                        <span class="creative-stat-icon"><i class="ti {{ $card['icon'] }}" aria-hidden="true"></i></span>
                    </div>
                    <p class="creative-stat-value" data-countup>{{ $card['value'] }}</p>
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

    <!-- Add Creative Modal -->
    <div class="modal fade" id="add-creative-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="add-creative-form" action="{{ route('creatives.store') }}" method="POST" enctype="multipart/form-data">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold">Create Creative</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="add-title" class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="add-title" name="title" maxlength="200" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="add-campaign-id" class="form-label">Campaign <span class="text-danger">*</span></label>
                                <select class="form-select creative-campaign-select" id="add-campaign-id" name="campaign_id" data-phase-select="#add-campaign-phase-id" required>
                                    <option value="">Select Campaign</option>
                                    @foreach ($campaigns as $campaign)
                                        <option value="{{ $campaign->id }}">{{ $campaign->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="add-campaign-phase-id" class="form-label">Campaign Phase</label>
                                <select class="form-select" id="add-campaign-phase-id" name="campaign_phase_id">
                                    <option value="">No Phase</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="add-type" class="form-label">Type <span class="text-danger">*</span></label>
                                <select class="form-select" id="add-type" name="type" required>
                                    <option value="">Select Type</option>
                                    @foreach (\App\Models\Creative::TYPES as $type)
                                        <option value="{{ $type }}">{{ $type }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="add-status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select" id="add-status" name="status" required>
                                    @foreach (\App\Models\Creative::STATUSES as $status)
                                        <option value="{{ $status }}" @selected($status === 'Requested')>{{ $status }}</option>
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

    <!-- Edit Creative Modal -->
    <div class="modal fade" id="edit-creative-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="edit-creative-form" action="{{ route('creatives.update') }}" method="POST" enctype="multipart/form-data">
                    @method('PUT')
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold">Edit Creative</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="edit-id" name="id">

                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="edit-title" class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="edit-title" name="title" maxlength="200" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit-campaign-id" class="form-label">Campaign <span class="text-danger">*</span></label>
                                <select class="form-select creative-campaign-select" id="edit-campaign-id" name="campaign_id" data-phase-select="#edit-campaign-phase-id" required>
                                    <option value="">Select Campaign</option>
                                    @foreach ($campaigns as $campaign)
                                        <option value="{{ $campaign->id }}">{{ $campaign->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit-campaign-phase-id" class="form-label">Campaign Phase</label>
                                <select class="form-select" id="edit-campaign-phase-id" name="campaign_phase_id">
                                    <option value="">No Phase</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit-type" class="form-label">Type <span class="text-danger">*</span></label>
                                <select class="form-select" id="edit-type" name="type" required>
                                    <option value="">Select Type</option>
                                    @foreach (\App\Models\Creative::TYPES as $type)
                                        <option value="{{ $type }}">{{ $type }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit-status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select" id="edit-status" name="status" required>
                                    @foreach (\App\Models\Creative::STATUSES as $status)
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

    <!-- View Creative Modal -->
    <div class="modal fade" id="view-creative-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-semibold" id="view-title"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <dl class="row g-3 mb-0">
                        <div class="col-md-6"><div class="creative-detail"><dt>Campaign</dt><dd id="view-campaign"></dd></div></div>
                        <div class="col-md-6"><div class="creative-detail"><dt>Campaign Phase</dt><dd id="view-campaign-phase"></dd></div></div>
                        <div class="col-md-6"><div class="creative-detail"><dt>Type</dt><dd id="view-type"></dd></div></div>
                        <div class="col-md-6"><div class="creative-detail"><dt>Status</dt><dd id="view-status"></dd></div></div>
                        <div class="col-md-6"><div class="creative-detail"><dt>Created By</dt><dd id="view-creator"></dd></div></div>
                        <div class="col-md-6"><div class="creative-detail"><dt>Created On</dt><dd id="view-created-at"></dd></div></div>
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
            var table = LaravelDataTables['creatives-table'];

            // Phases of every campaign; the phase dropdown only lists the selected campaign's phases.
            var campaignPhases = @json($campaignPhases->map(fn ($phase) => [
                'id' => $phase->id,
                'campaign_id' => $phase->campaign_id,
                'label' => $phase->phase_type
                    .($phase->start_date ? ' ('.$phase->start_date->format('d M').' – '.$phase->end_date?->format('d M Y').')' : ''),
            ]));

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

            function fillPhases($phaseSelect, campaignId, selectedPhaseId) {
                $phaseSelect.find('option:not(:first)').remove();

                campaignPhases.forEach(function(phase) {
                    if (String(phase.campaign_id) === String(campaignId)) {
                        $phaseSelect.append($('<option>', { value: phase.id, text: phase.label }));
                    }
                });

                $phaseSelect.val(selectedPhaseId || '');
            }

            $('.creative-campaign-select').on('change', function() {
                fillPhases($($(this).data('phase-select')), $(this).val());
            });

            $('#add-creative-modal').on('show.bs.modal', function() {
                $('#add-creative-form').trigger('reset');
                $('#add-creative-form').validate().resetForm();
                $('#add-creative-form').find('.is-invalid').removeClass('is-invalid');
                fillPhases($('#add-campaign-phase-id'), '');
            });

            $('#creatives-table').on('click', '.btn-view-creative', function() {
                var $button = $(this);

                $('#view-title').text($button.data('title'));
                $('#view-campaign').text($button.data('campaign') || '—');
                $('#view-campaign-phase').text($button.data('campaign-phase') || '—');
                $('#view-type').text($button.data('type'));
                $('#view-status').text($button.data('status'));
                $('#view-creator').text($button.data('creator') || '—');
                $('#view-created-at').text($button.data('created-at') || '—');
                $('#view-creative-modal').modal('show');
            });

            $('#creatives-table').on('click', '.btn-edit-creative', function() {
                var $button = $(this);

                $('#edit-creative-form').validate().resetForm();
                $('#edit-creative-form').find('.is-invalid').removeClass('is-invalid');
                $('#edit-id').val($button.data('id'));
                $('#edit-title').val($button.data('title'));
                $('#edit-campaign-id').val($button.data('campaign-id'));
                fillPhases($('#edit-campaign-phase-id'), $button.data('campaign-id'), $button.data('campaign-phase-id'));
                $('#edit-type').val($button.data('type'));
                $('#edit-status').val($button.data('status'));
                $('#edit-creative-modal').modal('show');
            });

            var validationOptions = {
                rules: {
                    title: {
                        required: true,
                        maxlength: 200
                    },
                    campaign_id: {
                        required: true
                    },
                    type: {
                        required: true
                    },
                    status: {
                        required: true
                    }
                },
                messages: {
                    title: {
                        required: 'Please enter creative title'
                    },
                    campaign_id: {
                        required: 'Please select campaign'
                    },
                    type: {
                        required: 'Please select type'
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
                }
            };

            function submitCreativeForm(form, $modal) {
                $.ajax({
                    url: form.action,
                    method: 'POST',
                    data: new FormData(form),
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        Swal.fire({
                            title: 'Submitting...',
                            text: 'Saving creative, please wait.',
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

            $('#add-creative-form').validate($.extend({}, validationOptions, {
                submitHandler: function(form) {
                    submitCreativeForm(form, $('#add-creative-modal'));
                }
            }));

            $('#edit-creative-form').validate($.extend({}, validationOptions, {
                submitHandler: function(form) {
                    submitCreativeForm(form, $('#edit-creative-modal'));
                }
            }));

            $('#creatives-table').on('click', '.btn-delete-creative', function() {
                var url = $(this).data('url');

                Swal.fire({
                    icon: 'warning',
                    title: 'Are you sure?',
                    text: 'This creative will be permanently deleted.',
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
