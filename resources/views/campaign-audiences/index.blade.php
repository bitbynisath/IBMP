@extends('layouts.app')

@section('title')
    Campaign Audiences
@endsection

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="h4 mb-1">Campaign Audiences</h2>
            <p class="text-muted small mb-0">Define who each campaign is targeting.</p>
        </div>
        @can('add campaign audiences')
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-audience-modal" id="btn-add-audience">
                <i class="ti ti-plus me-1"></i> Add Audience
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

    <!-- Add Audience Modal -->
    <div class="modal fade" id="add-audience-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="add-audience-form" action="{{ route('campaign-audiences.store') }}" method="POST" enctype="multipart/form-data">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold">Add Audience</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="add-description" class="form-label">Description</label>
                            <input type="text" class="form-control" id="add-description" name="description" maxlength="200" required>
                        </div>

                        <div class="mb-3">
                            <label for="add-campaign-id" class="form-label">Campaign</label>
                            <select class="form-select" id="add-campaign-id" name="campaign_id" required>
                                <option value="">Select Campaign</option>
                                @foreach ($campaigns as $campaign)
                                    <option value="{{ $campaign->id }}">{{ $campaign->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="add-type" class="form-label">Type</label>
                            <select class="form-select" id="add-type" name="type" required>
                                <option value="">Select Type</option>
                                <option value="Primary">Primary</option>
                                <option value="Secondary">Secondary</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="add-eligibility" class="form-label">Eligibility</label>
                            <input type="text" class="form-control" id="add-eligibility" name="eligibility" maxlength="200">
                        </div>

                        <div class="mb-3">
                            <label for="add-age-min" class="form-label">Minimum Age</label>
                            <input type="number" class="form-control" id="add-age-min" name="age_min" min="0" max="120" step="1">
                        </div>

                        <div class="mb-3">
                            <label for="add-age-max" class="form-label">Maximum Age</label>
                            <input type="number" class="form-control" id="add-age-max" name="age_max" min="0" max="120" step="1">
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
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="edit-audience-form" action="{{ route('campaign-audiences.update') }}" method="POST" enctype="multipart/form-data">
                    @method('PUT')
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold">Edit Audience</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="edit-id" name="id">

                        <div class="mb-3">
                            <label for="edit-description" class="form-label">Description</label>
                            <input type="text" class="form-control" id="edit-description" name="description" maxlength="200" required>
                        </div>

                        <div class="mb-3">
                            <label for="edit-campaign-id" class="form-label">Campaign</label>
                            <select class="form-select" id="edit-campaign-id" name="campaign_id" required>
                                <option value="">Select Campaign</option>
                                @foreach ($campaigns as $campaign)
                                    <option value="{{ $campaign->id }}">{{ $campaign->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="edit-type" class="form-label">Type</label>
                            <select class="form-select" id="edit-type" name="type" required>
                                <option value="">Select Type</option>
                                <option value="Primary">Primary</option>
                                <option value="Secondary">Secondary</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="edit-eligibility" class="form-label">Eligibility</label>
                            <input type="text" class="form-control" id="edit-eligibility" name="eligibility" maxlength="200">
                        </div>

                        <div class="mb-3">
                            <label for="edit-age-min" class="form-label">Minimum Age</label>
                            <input type="number" class="form-control" id="edit-age-min" name="age_min" min="0" max="120" step="1">
                        </div>

                        <div class="mb-3">
                            <label for="edit-age-max" class="form-label">Maximum Age</label>
                            <input type="number" class="form-control" id="edit-age-max" name="age_max" min="0" max="120" step="1">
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

            $('#add-audience-modal').on('show.bs.modal', function() {
                $('#add-audience-form').trigger('reset');
                $('#add-audience-form').validate().resetForm();
            });

            $('#campaign-audiences-table').on('click', '.btn-edit-audience', function() {
                var $button = $(this);

                $('#edit-audience-form').validate().resetForm();
                $('#edit-id').val($button.data('id'));
                $('#edit-description').val($button.data('description'));
                $('#edit-campaign-id').val($button.data('campaign-id'));
                $('#edit-type').val($button.data('type'));
                $('#edit-eligibility').val($button.data('eligibility'));
                $('#edit-age-min').val($button.data('age-min'));
                $('#edit-age-max').val($button.data('age-max'));
                $('#edit-audience-modal').modal('show');
            });

            $('#add-audience-form').validate({
                rules: {
                    description: {
                        required: true,
                        maxlength: 200
                    },
                    campaign_id: {
                        required: true
                    },
                    type: {
                        required: true
                    },
                    eligibility: {
                        maxlength: 200
                    },
                    age_min: {
                        digits: true,
                        max: 120
                    },
                    age_max: {
                        digits: true,
                        max: 120
                    }
                },
                messages: {
                    description: {
                        required: 'Please enter description'
                    },
                    campaign_id: {
                        required: 'Please select campaign'
                    },
                    type: {
                        required: 'Please select type'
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
                                text: 'Saving audience, please wait.',
                                allowOutsideClick: false,
                                didOpen: function() {
                                    Swal.showLoading();
                                }
                            });
                        },
                        success: function(response) {
                            Swal.close();
                            $('#add-audience-modal').modal('hide');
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

            $('#edit-audience-form').validate({
                rules: {
                    description: {
                        required: true,
                        maxlength: 200
                    },
                    campaign_id: {
                        required: true
                    },
                    type: {
                        required: true
                    },
                    eligibility: {
                        maxlength: 200
                    },
                    age_min: {
                        digits: true,
                        max: 120
                    },
                    age_max: {
                        digits: true,
                        max: 120
                    }
                },
                messages: {
                    description: {
                        required: 'Please enter description'
                    },
                    campaign_id: {
                        required: 'Please select campaign'
                    },
                    type: {
                        required: 'Please select type'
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
                                text: 'Saving audience, please wait.',
                                allowOutsideClick: false,
                                didOpen: function() {
                                    Swal.showLoading();
                                }
                            });
                        },
                        success: function(response) {
                            Swal.close();
                            $('#edit-audience-modal').modal('hide');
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

            $('#campaign-audiences-table').on('click', '.btn-delete-audience', function() {
                var url = $(this).data('url');

                Swal.fire({
                    icon: 'warning',
                    title: 'Are you sure?',
                    text: 'This audience will be permanently deleted.',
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
