@extends('layouts.app')

@section('title')
    Ads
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
            ['label' => 'Total Ads', 'value' => $counts['total'], 'icon' => 'ti-ad-2', 'dark' => true],
            ['label' => 'Active', 'value' => $counts['active'], 'icon' => 'ti-player-play', 'dark' => false],
            ['label' => 'Paused', 'value' => $counts['paused'], 'icon' => 'ti-player-pause', 'dark' => false],
            ['label' => 'Draft', 'value' => $counts['draft'], 'icon' => 'ti-file-pencil', 'dark' => false],
        ];
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="h4 mb-1">Ads</h2>
            <p class="text-muted small mb-0">Launch approved creative versions as paid or organic ads.</p>
        </div>
        @can('add ads')
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-ad-modal" id="btn-add-ad">
                <i class="ti ti-plus me-1"></i> Create Ad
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

    <!-- Add Ad Modal -->
    <div class="modal fade" id="add-ad-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="add-ad-form" action="{{ route('ads.store') }}" method="POST" enctype="multipart/form-data">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold">Create Ad</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="add-creative-version-id" class="form-label">Creative Version <span class="text-danger">*</span></label>
                                <select class="form-select" id="add-creative-version-id" name="creative_version_id" required>
                                    <option value="">Select Creative Version</option>
                                    @foreach ($creativeVersions as $version)
                                        <option value="{{ $version->id }}">{{ ($version->creative->title ?? 'Creative').' – v'.$version->version_no }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="add-type" class="form-label">Type <span class="text-danger">*</span></label>
                                <select class="form-select" id="add-type" name="type" required>
                                    <option value="">Select Type</option>
                                    @foreach (\App\Models\Ad::TYPES as $type)
                                        <option value="{{ $type }}">{{ $type }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="add-platform" class="form-label">Platform <span class="text-danger">*</span></label>
                                <select class="form-select" id="add-platform" name="platform" required>
                                    <option value="">Select Platform</option>
                                    @foreach (\App\Models\Ad::PLATFORMS as $platform)
                                        <option value="{{ $platform }}">{{ $platform }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="add-ad-ref" class="form-label">Ad Reference</label>
                                <input type="text" class="form-control" id="add-ad-ref" name="ad_ref" maxlength="100">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="add-status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select" id="add-status" name="status" required>
                                    @foreach (\App\Models\Ad::STATUSES as $status)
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

    <!-- Edit Ad Modal -->
    <div class="modal fade" id="edit-ad-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="edit-ad-form" action="{{ route('ads.update') }}" method="POST" enctype="multipart/form-data">
                    @method('PUT')
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold">Edit Ad</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="edit-id" name="id">

                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="edit-creative-version-id" class="form-label">Creative Version <span class="text-danger">*</span></label>
                                <select class="form-select" id="edit-creative-version-id" name="creative_version_id" required>
                                    <option value="">Select Creative Version</option>
                                    @foreach ($creativeVersions as $version)
                                        <option value="{{ $version->id }}">{{ ($version->creative->title ?? 'Creative').' – v'.$version->version_no }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit-type" class="form-label">Type <span class="text-danger">*</span></label>
                                <select class="form-select" id="edit-type" name="type" required>
                                    <option value="">Select Type</option>
                                    @foreach (\App\Models\Ad::TYPES as $type)
                                        <option value="{{ $type }}">{{ $type }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit-platform" class="form-label">Platform <span class="text-danger">*</span></label>
                                <select class="form-select" id="edit-platform" name="platform" required>
                                    <option value="">Select Platform</option>
                                    @foreach (\App\Models\Ad::PLATFORMS as $platform)
                                        <option value="{{ $platform }}">{{ $platform }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit-ad-ref" class="form-label">Ad Reference</label>
                                <input type="text" class="form-control" id="edit-ad-ref" name="ad_ref" maxlength="100">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit-status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select" id="edit-status" name="status" required>
                                    @foreach (\App\Models\Ad::STATUSES as $status)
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

    <!-- View Ad Modal -->
    <div class="modal fade" id="view-ad-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-semibold" id="view-title"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <dl class="row g-3 mb-0">
                        <div class="col-md-6"><div class="creative-detail"><dt>Type</dt><dd id="view-type"></dd></div></div>
                        <div class="col-md-6"><div class="creative-detail"><dt>Platform</dt><dd id="view-platform"></dd></div></div>
                        <div class="col-md-6"><div class="creative-detail"><dt>Ad Reference</dt><dd id="view-ad-ref"></dd></div></div>
                        <div class="col-md-6"><div class="creative-detail"><dt>Status</dt><dd id="view-status"></dd></div></div>
                        <div class="col-md-6"><div class="creative-detail"><dt>Launched On</dt><dd id="view-launched-at"></dd></div></div>
                        <div class="col-md-6"><div class="creative-detail"><dt>Launched By</dt><dd id="view-launcher"></dd></div></div>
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
            var table = LaravelDataTables['ads-table'];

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

            $('#add-ad-modal').on('show.bs.modal', function() {
                $('#add-ad-form').trigger('reset');
                $('#add-ad-form').validate().resetForm();
                $('#add-ad-form').find('.is-invalid').removeClass('is-invalid');
            });

            $('#ads-table').on('click', '.btn-view-ad', function() {
                var $button = $(this);

                $('#view-title').text($button.data('creative-version') || 'Ad');
                $('#view-type').text($button.data('type'));
                $('#view-platform').text($button.data('platform'));
                $('#view-ad-ref').text($button.data('ad-ref') || '—');
                $('#view-status').text($button.data('status'));
                $('#view-launched-at').text($button.data('launched-at') || 'Not launched');
                $('#view-launcher').text($button.data('launcher') || '—');
                $('#view-ad-modal').modal('show');
            });

            $('#ads-table').on('click', '.btn-edit-ad', function() {
                var $button = $(this);

                $('#edit-ad-form').validate().resetForm();
                $('#edit-ad-form').find('.is-invalid').removeClass('is-invalid');
                $('#edit-id').val($button.data('id'));
                $('#edit-creative-version-id').val($button.data('creative-version-id'));
                $('#edit-type').val($button.data('type'));
                $('#edit-platform').val($button.data('platform'));
                $('#edit-ad-ref').val($button.data('ad-ref'));
                $('#edit-status').val($button.data('status'));
                $('#edit-ad-modal').modal('show');
            });

            var validationOptions = {
                rules: {
                    creative_version_id: { required: true },
                    type: { required: true },
                    platform: { required: true },
                    ad_ref: { maxlength: 100 },
                    status: { required: true }
                },
                messages: {
                    creative_version_id: { required: 'Please select creative version' },
                    type: { required: 'Please select type' },
                    platform: { required: 'Please select platform' },
                    status: { required: 'Please select status' }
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

            function submitAdForm(form, $modal) {
                $.ajax({
                    url: form.action,
                    method: 'POST',
                    data: new FormData(form),
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        Swal.fire({
                            title: 'Submitting...',
                            text: 'Saving ad, please wait.',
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

            $('#add-ad-form').validate($.extend({}, validationOptions, {
                submitHandler: function(form) {
                    submitAdForm(form, $('#add-ad-modal'));
                }
            }));

            $('#edit-ad-form').validate($.extend({}, validationOptions, {
                submitHandler: function(form) {
                    submitAdForm(form, $('#edit-ad-modal'));
                }
            }));

            $('#ads-table').on('click', '.btn-delete-ad', function() {
                var url = $(this).data('url');

                Swal.fire({
                    icon: 'warning',
                    title: 'Are you sure?',
                    text: 'This ad will be permanently deleted.',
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
