@extends('layouts.app')

@section('title')
    Creative Approvals
@endsection

@section('content')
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

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                {!! $dataTable->table() !!}
            </div>
        </div>
    </div>

    <!-- Add Approval Modal -->
    <div class="modal fade" id="add-approval-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="add-approval-form" action="{{ route('creative-approvals.store') }}" method="POST" enctype="multipart/form-data">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold">Add Review</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="add-creative-version-id" class="form-label">Creative Version</label>
                            <select class="form-select" id="add-creative-version-id" name="creative_version_id" required>
                                <option value="">Select Creative Version</option>
                                @foreach ($creativeVersions as $creativeVersion)
                                    <option value="{{ $creativeVersion->id }}">{{ ($creativeVersion->creative->title ?? 'Creative').' – v'.$creativeVersion->version_no }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="add-decision" class="form-label">Decision</label>
                            <select class="form-select" id="add-decision" name="decision" required>
                                <option value="">Select Decision</option>
                                <option value="Approved">Approved</option>
                                <option value="Changes Requested">Changes Requested</option>
                                <option value="Rejected">Rejected</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="add-comment" class="form-label">Comment</label>
                            <textarea class="form-control" id="add-comment" name="comment" rows="3" maxlength="255"></textarea>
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
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="edit-approval-form" action="{{ route('creative-approvals.update') }}" method="POST" enctype="multipart/form-data">
                    @method('PUT')
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold">Edit Review</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="edit-id" name="id">

                        <div class="mb-3">
                            <label for="edit-creative-version-id" class="form-label">Creative Version</label>
                            <select class="form-select" id="edit-creative-version-id" name="creative_version_id" required>
                                <option value="">Select Creative Version</option>
                                @foreach ($creativeVersions as $creativeVersion)
                                    <option value="{{ $creativeVersion->id }}">{{ ($creativeVersion->creative->title ?? 'Creative').' – v'.$creativeVersion->version_no }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="edit-decision" class="form-label">Decision</label>
                            <select class="form-select" id="edit-decision" name="decision" required>
                                <option value="">Select Decision</option>
                                <option value="Approved">Approved</option>
                                <option value="Changes Requested">Changes Requested</option>
                                <option value="Rejected">Rejected</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="edit-comment" class="form-label">Comment</label>
                            <textarea class="form-control" id="edit-comment" name="comment" rows="3" maxlength="255"></textarea>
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
            });

            $('#creative-approvals-table').on('click', '.btn-edit-approval', function() {
                var $button = $(this);

                $('#edit-approval-form').validate().resetForm();
                $('#edit-id').val($button.data('id'));
                $('#edit-creative-version-id').val($button.data('creative-version-id'));
                $('#edit-decision').val($button.data('decision'));
                $('#edit-comment').val($button.data('comment'));
                $('#edit-approval-modal').modal('show');
            });

            $('#add-approval-form').validate({
                rules: {
                    creative_version_id: {
                        required: true
                    },
                    decision: {
                        required: true
                    },
                    comment: {
                        maxlength: 255
                    }
                },
                messages: {
                    creative_version_id: {
                        required: 'Please select creative version'
                    },
                    decision: {
                        required: 'Please select decision'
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
                                text: 'Saving review, please wait.',
                                allowOutsideClick: false,
                                didOpen: function() {
                                    Swal.showLoading();
                                }
                            });
                        },
                        success: function(response) {
                            Swal.close();
                            $('#add-approval-modal').modal('hide');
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

            $('#edit-approval-form').validate({
                rules: {
                    creative_version_id: {
                        required: true
                    },
                    decision: {
                        required: true
                    },
                    comment: {
                        maxlength: 255
                    }
                },
                messages: {
                    creative_version_id: {
                        required: 'Please select creative version'
                    },
                    decision: {
                        required: 'Please select decision'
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
                                text: 'Saving review, please wait.',
                                allowOutsideClick: false,
                                didOpen: function() {
                                    Swal.showLoading();
                                }
                            });
                        },
                        success: function(response) {
                            Swal.close();
                            $('#edit-approval-modal').modal('hide');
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
