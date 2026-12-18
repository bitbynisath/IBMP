@extends('layouts.app')

@section('title')
    Creative Assignments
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
            ['label' => 'Total Assignments', 'value' => $counts['total'], 'icon' => 'ti-user-check', 'dark' => true],
            ['label' => 'Pending', 'value' => $counts['pending'], 'icon' => 'ti-clock', 'dark' => false],
            ['label' => 'In Progress', 'value' => $counts['in_progress'], 'icon' => 'ti-brush', 'dark' => false],
            ['label' => 'Done', 'value' => $counts['done'], 'icon' => 'ti-circle-check', 'dark' => false],
        ];
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="h4 mb-1">Creative Assignments</h2>
            <p class="text-muted small mb-0">Assign designers and copywriters to creatives and track their work.</p>
        </div>
        @can('add creative assignments')
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-assignment-modal" id="btn-add-assignment">
                <i class="ti ti-plus me-1"></i> Create Assignment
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

    <!-- Add Assignment Modal -->
    <div class="modal fade" id="add-assignment-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="add-assignment-form" action="{{ route('creative-assignments.store') }}" method="POST" enctype="multipart/form-data">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold">Create Assignment</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="add-creative-id" class="form-label">Creative <span class="text-danger">*</span></label>
                                <select class="form-select" id="add-creative-id" name="creative_id" required>
                                    <option value="">Select Creative</option>
                                    @foreach ($creatives as $creative)
                                        <option value="{{ $creative->id }}">{{ $creative->title }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="add-assignee-id" class="form-label">Assignee <span class="text-danger">*</span></label>
                                <select class="form-select" id="add-assignee-id" name="assignee_id" required>
                                    <option value="">Select Assignee</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="add-role" class="form-label">Role <span class="text-danger">*</span></label>
                                <select class="form-select" id="add-role" name="role" required>
                                    <option value="">Select Role</option>
                                    @foreach (\App\Models\CreativeAssignment::ROLES as $role)
                                        <option value="{{ $role }}">{{ $role }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="add-status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select" id="add-status" name="status" required>
                                    @foreach (\App\Models\CreativeAssignment::STATUSES as $status)
                                        <option value="{{ $status }}" @selected($status === 'Pending')>{{ $status }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="add-request-date" class="form-label">Requested On <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="add-request-date" name="request_date" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="add-due-date" class="form-label">Due Date</label>
                                <input type="date" class="form-control" id="add-due-date" name="due_date">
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

    <!-- Edit Assignment Modal -->
    <div class="modal fade" id="edit-assignment-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="edit-assignment-form" action="{{ route('creative-assignments.update') }}" method="POST" enctype="multipart/form-data">
                    @method('PUT')
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold">Edit Assignment</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="edit-id" name="id">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit-creative-id" class="form-label">Creative <span class="text-danger">*</span></label>
                                <select class="form-select" id="edit-creative-id" name="creative_id" required>
                                    <option value="">Select Creative</option>
                                    @foreach ($creatives as $creative)
                                        <option value="{{ $creative->id }}">{{ $creative->title }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit-assignee-id" class="form-label">Assignee <span class="text-danger">*</span></label>
                                <select class="form-select" id="edit-assignee-id" name="assignee_id" required>
                                    <option value="">Select Assignee</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit-role" class="form-label">Role <span class="text-danger">*</span></label>
                                <select class="form-select" id="edit-role" name="role" required>
                                    <option value="">Select Role</option>
                                    @foreach (\App\Models\CreativeAssignment::ROLES as $role)
                                        <option value="{{ $role }}">{{ $role }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit-status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select" id="edit-status" name="status" required>
                                    @foreach (\App\Models\CreativeAssignment::STATUSES as $status)
                                        <option value="{{ $status }}">{{ $status }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit-request-date" class="form-label">Requested On <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="edit-request-date" name="request_date" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit-due-date" class="form-label">Due Date</label>
                                <input type="date" class="form-control" id="edit-due-date" name="due_date">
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

    <!-- View Assignment Modal -->
    <div class="modal fade" id="view-assignment-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-semibold" id="view-title"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <dl class="row g-3 mb-0">
                        <div class="col-md-6"><div class="creative-detail"><dt>Creative</dt><dd id="view-creative"></dd></div></div>
                        <div class="col-md-6"><div class="creative-detail"><dt>Assignee</dt><dd id="view-assignee"></dd></div></div>
                        <div class="col-md-6"><div class="creative-detail"><dt>Role</dt><dd id="view-role"></dd></div></div>
                        <div class="col-md-6"><div class="creative-detail"><dt>Status</dt><dd id="view-status"></dd></div></div>
                        <div class="col-md-6"><div class="creative-detail"><dt>Requested On</dt><dd id="view-request-date"></dd></div></div>
                        <div class="col-md-6"><div class="creative-detail"><dt>Due Date</dt><dd id="view-due-date"></dd></div></div>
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
            var table = LaravelDataTables['creative-assignments-table'];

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

            $('#add-assignment-modal').on('show.bs.modal', function() {
                $('#add-assignment-form').trigger('reset');
                $('#add-assignment-form').validate().resetForm();
                $('#add-assignment-form').find('.is-invalid').removeClass('is-invalid');
            });

            $('#creative-assignments-table').on('click', '.btn-view-assignment', function() {
                var $button = $(this);

                $('#view-title').text(($button.data('creative') || 'Creative') + ' – ' + $button.data('role'));
                $('#view-creative').text($button.data('creative') || '—');
                $('#view-assignee').text($button.data('assignee') || '—');
                $('#view-role').text($button.data('role'));
                $('#view-status').text($button.data('status'));
                $('#view-request-date').text($button.data('request-date-label') || '—');
                $('#view-due-date').text($button.data('due-date-label') || '—');
                $('#view-assignment-modal').modal('show');
            });

            $('#creative-assignments-table').on('click', '.btn-edit-assignment', function() {
                var $button = $(this);

                $('#edit-assignment-form').validate().resetForm();
                $('#edit-assignment-form').find('.is-invalid').removeClass('is-invalid');
                $('#edit-id').val($button.data('id'));
                $('#edit-creative-id').val($button.data('creative-id'));
                $('#edit-assignee-id').val($button.data('assignee-id'));
                $('#edit-role').val($button.data('role'));
                $('#edit-status').val($button.data('status'));
                $('#edit-request-date').val($button.data('request-date'));
                $('#edit-due-date').val($button.data('due-date'));
                $('#edit-assignment-modal').modal('show');
            });

            var validationOptions = {
                rules: {
                    creative_id: { required: true },
                    assignee_id: { required: true },
                    role: { required: true },
                    status: { required: true },
                    request_date: { required: true }
                },
                messages: {
                    creative_id: { required: 'Please select creative' },
                    assignee_id: { required: 'Please select assignee' },
                    role: { required: 'Please select role' },
                    status: { required: 'Please select status' },
                    request_date: { required: 'Please select request date' }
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

            function submitAssignmentForm(form, $modal) {
                $.ajax({
                    url: form.action,
                    method: 'POST',
                    data: new FormData(form),
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        Swal.fire({
                            title: 'Submitting...',
                            text: 'Saving creative assignment, please wait.',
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

            $('#add-assignment-form').validate($.extend({}, validationOptions, {
                submitHandler: function(form) {
                    submitAssignmentForm(form, $('#add-assignment-modal'));
                }
            }));

            $('#edit-assignment-form').validate($.extend({}, validationOptions, {
                submitHandler: function(form) {
                    submitAssignmentForm(form, $('#edit-assignment-modal'));
                }
            }));

            $('#creative-assignments-table').on('click', '.btn-delete-assignment', function() {
                var url = $(this).data('url');

                Swal.fire({
                    icon: 'warning',
                    title: 'Are you sure?',
                    text: 'This creative assignment will be permanently deleted.',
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
