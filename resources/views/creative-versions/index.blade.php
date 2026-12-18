@extends('layouts.app')

@section('title')
    Creative Versions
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
            ['label' => 'Total Versions', 'value' => $counts['total'], 'icon' => 'ti-versions', 'dark' => true],
            ['label' => 'Submitted', 'value' => $counts['submitted'], 'icon' => 'ti-send', 'dark' => false],
            ['label' => 'Not Submitted', 'value' => $counts['not_submitted'], 'icon' => 'ti-clock', 'dark' => false],
            ['label' => 'Creatives With Versions', 'value' => $counts['creatives'], 'icon' => 'ti-palette', 'dark' => false],
        ];
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="h4 mb-1">Creative Versions</h2>
            <p class="text-muted small mb-0">Track each version submitted for a creative.</p>
        </div>
        @can('add creative versions')
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-version-modal" id="btn-add-version">
                <i class="ti ti-plus me-1"></i> Create Version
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

    <!-- Add Version Modal -->
    <div class="modal fade" id="add-version-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="add-version-form" action="{{ route('creative-versions.store') }}" method="POST" enctype="multipart/form-data">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold">Create Version</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="add-creative-id" class="form-label">Creative <span class="text-danger">*</span></label>
                                <select class="form-select" id="add-creative-id" name="creative_id" required>
                                    <option value="">Select Creative</option>
                                    @foreach ($creatives as $creative)
                                        <option value="{{ $creative->id }}">{{ $creative->title }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="add-version-no" class="form-label">Version No <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="add-version-no" name="version_no" min="1" step="1" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="add-submitted-at" class="form-label">Submitted On</label>
                                <input type="datetime-local" class="form-control" id="add-submitted-at" name="submitted_at">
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

    <!-- Edit Version Modal -->
    <div class="modal fade" id="edit-version-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="edit-version-form" action="{{ route('creative-versions.update') }}" method="POST" enctype="multipart/form-data">
                    @method('PUT')
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold">Edit Version</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="edit-id" name="id">

                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="edit-creative-id" class="form-label">Creative <span class="text-danger">*</span></label>
                                <select class="form-select" id="edit-creative-id" name="creative_id" required>
                                    <option value="">Select Creative</option>
                                    @foreach ($creatives as $creative)
                                        <option value="{{ $creative->id }}">{{ $creative->title }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit-version-no" class="form-label">Version No <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="edit-version-no" name="version_no" min="1" step="1" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit-submitted-at" class="form-label">Submitted On</label>
                                <input type="datetime-local" class="form-control" id="edit-submitted-at" name="submitted_at">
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

    <!-- View Version Modal -->
    <div class="modal fade" id="view-version-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-semibold" id="view-title"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <dl class="row g-3 mb-0">
                        <div class="col-md-6"><div class="creative-detail"><dt>Creative</dt><dd id="view-creative"></dd></div></div>
                        <div class="col-md-6"><div class="creative-detail"><dt>Version</dt><dd id="view-version-no"></dd></div></div>
                        <div class="col-md-6"><div class="creative-detail"><dt>Submitted By</dt><dd id="view-submitter"></dd></div></div>
                        <div class="col-md-6"><div class="creative-detail"><dt>Submitted On</dt><dd id="view-submitted-at"></dd></div></div>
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
            var table = LaravelDataTables['creative-versions-table'];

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

            $('#add-version-modal').on('show.bs.modal', function() {
                $('#add-version-form').trigger('reset');
                $('#add-version-form').validate().resetForm();
                $('#add-version-form').find('.is-invalid').removeClass('is-invalid');
            });

            $('#creative-versions-table').on('click', '.btn-view-version', function() {
                var $button = $(this);

                $('#view-title').text(($button.data('creative') || 'Creative') + ' – v' + $button.data('version-no'));
                $('#view-creative').text($button.data('creative') || '—');
                $('#view-version-no').text('v' + $button.data('version-no'));
                $('#view-submitter').text($button.data('submitter') || '—');
                $('#view-submitted-at').text($button.data('submitted-at-label') || 'Not submitted');
                $('#view-version-modal').modal('show');
            });

            $('#creative-versions-table').on('click', '.btn-edit-version', function() {
                var $button = $(this);

                $('#edit-version-form').validate().resetForm();
                $('#edit-version-form').find('.is-invalid').removeClass('is-invalid');
                $('#edit-id').val($button.data('id'));
                $('#edit-creative-id').val($button.data('creative-id'));
                $('#edit-version-no').val($button.data('version-no'));
                $('#edit-submitted-at').val($button.data('submitted-at'));
                $('#edit-version-modal').modal('show');
            });

            var validationOptions = {
                rules: {
                    creative_id: { required: true },
                    version_no: { required: true, digits: true, min: 1 }
                },
                messages: {
                    creative_id: { required: 'Please select creative' },
                    version_no: { required: 'Please enter version number' }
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

            function submitVersionForm(form, $modal) {
                $.ajax({
                    url: form.action,
                    method: 'POST',
                    data: new FormData(form),
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        Swal.fire({
                            title: 'Submitting...',
                            text: 'Saving creative version, please wait.',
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

            $('#add-version-form').validate($.extend({}, validationOptions, {
                submitHandler: function(form) {
                    submitVersionForm(form, $('#add-version-modal'));
                }
            }));

            $('#edit-version-form').validate($.extend({}, validationOptions, {
                submitHandler: function(form) {
                    submitVersionForm(form, $('#edit-version-modal'));
                }
            }));

            $('#creative-versions-table').on('click', '.btn-delete-version', function() {
                var url = $(this).data('url');

                Swal.fire({
                    icon: 'warning',
                    title: 'Are you sure?',
                    text: 'This creative version will be permanently deleted.',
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
