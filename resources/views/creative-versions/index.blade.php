@extends('layouts.app')

@section('title')
    Creative Versions
@endsection

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="h4 mb-1">Creative Versions</h2>
            <p class="text-muted small mb-0">Track each version submitted for a creative.</p>
        </div>
        @can('add creative versions')
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-version-modal" id="btn-add-version">
                <i class="ti ti-plus me-1"></i> Add Version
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

    <!-- Add Version Modal -->
    <div class="modal fade" id="add-version-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="add-version-form" action="{{ route('creative-versions.store') }}" method="POST" enctype="multipart/form-data">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold">Add Version</h5>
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
                            <label for="add-version-no" class="form-label">Version No</label>
                            <input type="number" class="form-control" id="add-version-no" name="version_no" min="1" step="1" required>
                        </div>

                        <div class="mb-3">
                            <label for="add-submitted-at" class="form-label">Submitted On</label>
                            <input type="datetime-local" class="form-control" id="add-submitted-at" name="submitted_at">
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
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="edit-version-form" action="{{ route('creative-versions.update') }}" method="POST" enctype="multipart/form-data">
                    @method('PUT')
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold">Edit Version</h5>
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
                            <label for="edit-version-no" class="form-label">Version No</label>
                            <input type="number" class="form-control" id="edit-version-no" name="version_no" min="1" step="1" required>
                        </div>

                        <div class="mb-3">
                            <label for="edit-submitted-at" class="form-label">Submitted On</label>
                            <input type="datetime-local" class="form-control" id="edit-submitted-at" name="submitted_at">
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
            });

            $('#creative-versions-table').on('click', '.btn-edit-version', function() {
                var $button = $(this);

                $('#edit-version-form').validate().resetForm();
                $('#edit-id').val($button.data('id'));
                $('#edit-creative-id').val($button.data('creative-id'));
                $('#edit-version-no').val($button.data('version-no'));
                $('#edit-submitted-at').val($button.data('submitted-at'));
                $('#edit-version-modal').modal('show');
            });

            $('#add-version-form').validate({
                rules: {
                    creative_id: {
                        required: true
                    },
                    version_no: {
                        required: true,
                        digits: true,
                        min: 1
                    }
                },
                messages: {
                    creative_id: {
                        required: 'Please select creative'
                    },
                    version_no: {
                        required: 'Please enter version number'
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
                                text: 'Saving version, please wait.',
                                allowOutsideClick: false,
                                didOpen: function() {
                                    Swal.showLoading();
                                }
                            });
                        },
                        success: function(response) {
                            Swal.close();
                            $('#add-version-modal').modal('hide');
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

            $('#edit-version-form').validate({
                rules: {
                    creative_id: {
                        required: true
                    },
                    version_no: {
                        required: true,
                        digits: true,
                        min: 1
                    }
                },
                messages: {
                    creative_id: {
                        required: 'Please select creative'
                    },
                    version_no: {
                        required: 'Please enter version number'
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
                                text: 'Saving version, please wait.',
                                allowOutsideClick: false,
                                didOpen: function() {
                                    Swal.showLoading();
                                }
                            });
                        },
                        success: function(response) {
                            Swal.close();
                            $('#edit-version-modal').modal('hide');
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

            $('#creative-versions-table').on('click', '.btn-delete-version', function() {
                var url = $(this).data('url');

                Swal.fire({
                    icon: 'warning',
                    title: 'Are you sure?',
                    text: 'This version will be permanently deleted.',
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
