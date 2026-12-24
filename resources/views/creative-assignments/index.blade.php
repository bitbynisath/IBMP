@extends('layouts.app')

@section('title')
    Creative Assignments
@endsection

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="h4 mb-1">Creative Assignments</h2>
            <p class="text-muted small mb-0">Assign designers and copywriters to creatives and track their work.</p>
        </div>
        @can('add creative assignments')
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-assignment-modal" id="btn-add-assignment">
                <i class="ti ti-plus me-1"></i> Add Assignment
            </button>
        @endcan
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
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="add-assignment-form" action="{{ route('creative-assignments.store') }}" method="POST" enctype="multipart/form-data">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold">Add Assignment</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="add-creative-id" class="form-label">Creative</label>
                            <select class="form-select" id="add-creative-id" name="creative_id" required>
                                <option value="">Select Creative</option>
                                @foreach ($creatives as $creative)
                                    <option value="{{ $creative->id }}">{{ $creative->title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="add-assignee-id" class="form-label">Assignee</label>
                            <select class="form-select" id="add-assignee-id" name="assignee_id" required>
                                <option value="">Select Assignee</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="add-role" class="form-label">Role</label>
                            <select class="form-select" id="add-role" name="role" required>
                                <option value="">Select Role</option>
                                <option value="Designer">Designer</option>
                                <option value="Copywriter">Copywriter</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="add-status" class="form-label">Status</label>
                            <select class="form-select" id="add-status" name="status" required>
                                <option value="Pending">Pending</option>
                                <option value="In Progress">In Progress</option>
                                <option value="Done">Done</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="add-request-date" class="form-label">Requested On</label>
                            <input type="date" class="form-control" id="add-request-date" name="request_date" required>
                        </div>

                        <div class="mb-3">
                            <label for="add-due-date" class="form-label">Due Date</label>
                            <input type="date" class="form-control" id="add-due-date" name="due_date">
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
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="edit-assignment-form" action="{{ route('creative-assignments.update') }}" method="POST" enctype="multipart/form-data">
                    @method('PUT')
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold">Edit Assignment</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="edit-id" name="id">

                        <div class="mb-3">
                            <label for="edit-creative-id" class="form-label">Creative</label>
                            <select class="form-select" id="edit-creative-id" name="creative_id" required>
                                <option value="">Select Creative</option>
                                @foreach ($creatives as $creative)
                                    <option value="{{ $creative->id }}">{{ $creative->title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="edit-assignee-id" class="form-label">Assignee</label>
                            <select class="form-select" id="edit-assignee-id" name="assignee_id" required>
                                <option value="">Select Assignee</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="edit-role" class="form-label">Role</label>
                            <select class="form-select" id="edit-role" name="role" required>
                                <option value="">Select Role</option>
                                <option value="Designer">Designer</option>
                                <option value="Copywriter">Copywriter</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="edit-status" class="form-label">Status</label>
                            <select class="form-select" id="edit-status" name="status" required>
                                <option value="Pending">Pending</option>
                                <option value="In Progress">In Progress</option>
                                <option value="Done">Done</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="edit-request-date" class="form-label">Requested On</label>
                            <input type="date" class="form-control" id="edit-request-date" name="request_date" required>
                        </div>

                        <div class="mb-3">
                            <label for="edit-due-date" class="form-label">Due Date</label>
                            <input type="date" class="form-control" id="edit-due-date" name="due_date">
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
            });

            $('#creative-assignments-table').on('click', '.btn-edit-assignment', function() {
                var $button = $(this);

                $('#edit-assignment-form').validate().resetForm();
                $('#edit-id').val($button.data('id'));
                $('#edit-creative-id').val($button.data('creative-id'));
                $('#edit-assignee-id').val($button.data('assignee-id'));
                $('#edit-role').val($button.data('role'));
                $('#edit-status').val($button.data('status'));
                $('#edit-request-date').val($button.data('request-date'));
                $('#edit-due-date').val($button.data('due-date'));
                $('#edit-assignment-modal').modal('show');
            });

            $('#add-assignment-form').validate({
                rules: {
                    creative_id: {
                        required: true
                    },
                    assignee_id: {
                        required: true
                    },
                    role: {
                        required: true
                    },
                    status: {
                        required: true
                    },
                    request_date: {
                        required: true
                    }
                },
                messages: {
                    creative_id: {
                        required: 'Please select creative'
                    },
                    assignee_id: {
                        required: 'Please select assignee'
                    },
                    role: {
                        required: 'Please select role'
                    },
                    status: {
                        required: 'Please select status'
                    },
                    request_date: {
                        required: 'Please select request date'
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
                                text: 'Saving assignment, please wait.',
                                allowOutsideClick: false,
                                didOpen: function() {
                                    Swal.showLoading();
                                }
                            });
                        },
                        success: function(response) {
                            Swal.close();
                            $('#add-assignment-modal').modal('hide');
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

            $('#edit-assignment-form').validate({
                rules: {
                    creative_id: {
                        required: true
                    },
                    assignee_id: {
                        required: true
                    },
                    role: {
                        required: true
                    },
                    status: {
                        required: true
                    },
                    request_date: {
                        required: true
                    }
                },
                messages: {
                    creative_id: {
                        required: 'Please select creative'
                    },
                    assignee_id: {
                        required: 'Please select assignee'
                    },
                    role: {
                        required: 'Please select role'
                    },
                    status: {
                        required: 'Please select status'
                    },
                    request_date: {
                        required: 'Please select request date'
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
                                text: 'Saving assignment, please wait.',
                                allowOutsideClick: false,
                                didOpen: function() {
                                    Swal.showLoading();
                                }
                            });
                        },
                        success: function(response) {
                            Swal.close();
                            $('#edit-assignment-modal').modal('hide');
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

            $('#creative-assignments-table').on('click', '.btn-delete-assignment', function() {
                var url = $(this).data('url');

                Swal.fire({
                    icon: 'warning',
                    title: 'Are you sure?',
                    text: 'This assignment will be permanently deleted.',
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
                        error: function() {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Something went wrong.'
                            });
                        }
                    });
                });
            });
        });
    </script>
@endsection
