@extends('layouts.app')

@section('title')
    Creative Approvals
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
            ['label' => 'Total Reviews', 'value' => $counts['total'], 'icon' => 'ti-clipboard-check', 'dark' => true],
            ['label' => 'Approved', 'value' => $counts['approved'], 'icon' => 'ti-circle-check', 'dark' => false],
            ['label' => 'Changes Requested', 'value' => $counts['changes_requested'], 'icon' => 'ti-message-2', 'dark' => false],
            ['label' => 'Rejected', 'value' => $counts['rejected'], 'icon' => 'ti-circle-x', 'dark' => false],
        ];
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="h4 mb-1">Creative Approvals</h2>
            <p class="text-muted small mb-0">Review creative versions and record the decision.</p>
        </div>
        @can('add creative approvals')
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-approval-modal" id="btn-add-approval">
                <i class="ti ti-plus me-1"></i> Add Review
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

    <!-- Add Approval Modal -->
    <div class="modal fade" id="add-approval-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="add-approval-form" action="{{ route('creative-approvals.store') }}" method="POST" enctype="multipart/form-data">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold">Add Review</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="add-creative-version-id" class="form-label">Creative Version <span class="text-danger">*</span></label>
                                <select class="form-select" id="add-creative-version-id" name="creative_version_id" required>
                                    <option value="">Select Creative Version</option>
                                    @foreach ($creativeVersions as $version)
                                        <option value="{{ $version->id }}">{{ ($version->creative->title ?? 'Creative').' – v'.$version->version_no }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="add-decision" class="form-label">Decision <span class="text-danger">*</span></label>
                                <select class="form-select" id="add-decision" name="decision" required>
                                    <option value="">Select Decision</option>
                                    @foreach (\App\Models\CreativeApproval::DECISIONS as $decision)
                                        <option value="{{ $decision }}">{{ $decision }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12 mb-3">
                                <label for="add-comment" class="form-label">Comment</label>
                                <textarea class="form-control" id="add-comment" name="comment" rows="3" maxlength="255"></textarea>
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

    <!-- Edit Approval Modal -->
    <div class="modal fade" id="edit-approval-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="edit-approval-form" action="{{ route('creative-approvals.update') }}" method="POST" enctype="multipart/form-data">
                    @method('PUT')
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold">Edit Review</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="edit-id" name="id">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit-creative-version-id" class="form-label">Creative Version <span class="text-danger">*</span></label>
                                <select class="form-select" id="edit-creative-version-id" name="creative_version_id" required>
                                    <option value="">Select Creative Version</option>
                                    @foreach ($creativeVersions as $version)
                                        <option value="{{ $version->id }}">{{ ($version->creative->title ?? 'Creative').' – v'.$version->version_no }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit-decision" class="form-label">Decision <span class="text-danger">*</span></label>
                                <select class="form-select" id="edit-decision" name="decision" required>
                                    <option value="">Select Decision</option>
                                    @foreach (\App\Models\CreativeApproval::DECISIONS as $decision)
                                        <option value="{{ $decision }}">{{ $decision }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12 mb-3">
                                <label for="edit-comment" class="form-label">Comment</label>
                                <textarea class="form-control" id="edit-comment" name="comment" rows="3" maxlength="255"></textarea>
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

    <!-- View Approval Modal -->
    <div class="modal fade" id="view-approval-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-semibold" id="view-title"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <dl class="row g-3 mb-0">
                        <div class="col-md-6"><div class="creative-detail"><dt>Approver</dt><dd id="view-approver"></dd></div></div>
                        <div class="col-md-6"><div class="creative-detail"><dt>Decision</dt><dd id="view-decision"></dd></div></div>
                        <div class="col-md-6"><div class="creative-detail"><dt>Decided On</dt><dd id="view-decided-at"></dd></div></div>
                        <div class="col-12"><div class="creative-detail"><dt>Comment</dt><dd id="view-comment"></dd></div></div>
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
            var table = LaravelDataTables['creative-approvals-table'];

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

            $('#add-approval-modal').on('show.bs.modal', function() {
                $('#add-approval-form').trigger('reset');
                $('#add-approval-form').validate().resetForm();
                $('#add-approval-form').find('.is-invalid').removeClass('is-invalid');
            });

            $('#creative-approvals-table').on('click', '.btn-view-approval', function() {
                var $button = $(this);

                $('#view-title').text($button.data('creative-version') || 'Creative Version');
                $('#view-approver').text($button.data('approver') || '—');
                $('#view-decision').text($button.data('decision'));
                $('#view-decided-at').text($button.data('decided-at') || '—');
                $('#view-comment').text($button.data('comment') || '—');
                $('#view-approval-modal').modal('show');
            });

            $('#creative-approvals-table').on('click', '.btn-edit-approval', function() {
                var $button = $(this);

                $('#edit-approval-form').validate().resetForm();
                $('#edit-approval-form').find('.is-invalid').removeClass('is-invalid');
                $('#edit-id').val($button.data('id'));
                $('#edit-creative-version-id').val($button.data('creative-version-id'));
                $('#edit-decision').val($button.data('decision'));
                $('#edit-comment').val($button.data('comment'));
                $('#edit-approval-modal').modal('show');
            });

            var validationOptions = {
                rules: {
                    creative_version_id: { required: true },
                    decision: { required: true },
                    comment: { maxlength: 255 }
                },
                messages: {
                    creative_version_id: { required: 'Please select creative version' },
                    decision: { required: 'Please select decision' }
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

            function submitApprovalForm(form, $modal) {
                $.ajax({
                    url: form.action,
                    method: 'POST',
                    data: new FormData(form),
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        Swal.fire({
                            title: 'Submitting...',
                            text: 'Saving review, please wait.',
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

            $('#add-approval-form').validate($.extend({}, validationOptions, {
                submitHandler: function(form) {
                    submitApprovalForm(form, $('#add-approval-modal'));
                }
            }));

            $('#edit-approval-form').validate($.extend({}, validationOptions, {
                submitHandler: function(form) {
                    submitApprovalForm(form, $('#edit-approval-modal'));
                }
            }));

            $('#creative-approvals-table').on('click', '.btn-delete-approval', function() {
                var url = $(this).data('url');

                Swal.fire({
                    icon: 'warning',
                    title: 'Are you sure?',
                    text: 'This review will be permanently deleted.',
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
