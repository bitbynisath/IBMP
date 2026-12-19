@extends('layouts.app')

@section('title')
    Ads
@endsection

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="h4 mb-1">Ads</h2>
            <p class="text-muted small mb-0">Launch approved creative versions as paid or organic ads.</p>
        </div>
        @can('add ads')
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-ad-modal" id="btn-add-ad">
                <i class="ti ti-plus me-1"></i> Add Ad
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

    <!-- Add Ad Modal -->
    <div class="modal fade" id="add-ad-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="add-ad-form" action="{{ route('ads.store') }}" method="POST" enctype="multipart/form-data">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold">Add Ad</h5>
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
                            <label for="add-type" class="form-label">Type</label>
                            <select class="form-select" id="add-type" name="type" required>
                                <option value="">Select Type</option>
                                <option value="Paid">Paid</option>
                                <option value="Organic">Organic</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="add-platform" class="form-label">Platform</label>
                            <select class="form-select" id="add-platform" name="platform" required>
                                <option value="">Select Platform</option>
                                <option value="Facebook">Facebook</option>
                                <option value="Instagram">Instagram</option>
                                <option value="Google">Google</option>
                                <option value="TikTok">TikTok</option>
                                <option value="YouTube">YouTube</option>
                                <option value="WhatsApp">WhatsApp</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="add-ad-ref" class="form-label">Ad Reference</label>
                            <input type="text" class="form-control" id="add-ad-ref" name="ad_ref" maxlength="100">
                        </div>

                        <div class="mb-3">
                            <label for="add-status" class="form-label">Status</label>
                            <select class="form-select" id="add-status" name="status" required>
                                <option value="Draft">Draft</option>
                                <option value="Active">Active</option>
                                <option value="Paused">Paused</option>
                                <option value="Stopped">Stopped</option>
                            </select>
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
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="edit-ad-form" action="{{ route('ads.update') }}" method="POST" enctype="multipart/form-data">
                    @method('PUT')
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold">Edit Ad</h5>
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
                            <label for="edit-type" class="form-label">Type</label>
                            <select class="form-select" id="edit-type" name="type" required>
                                <option value="">Select Type</option>
                                <option value="Paid">Paid</option>
                                <option value="Organic">Organic</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="edit-platform" class="form-label">Platform</label>
                            <select class="form-select" id="edit-platform" name="platform" required>
                                <option value="">Select Platform</option>
                                <option value="Facebook">Facebook</option>
                                <option value="Instagram">Instagram</option>
                                <option value="Google">Google</option>
                                <option value="TikTok">TikTok</option>
                                <option value="YouTube">YouTube</option>
                                <option value="WhatsApp">WhatsApp</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="edit-ad-ref" class="form-label">Ad Reference</label>
                            <input type="text" class="form-control" id="edit-ad-ref" name="ad_ref" maxlength="100">
                        </div>

                        <div class="mb-3">
                            <label for="edit-status" class="form-label">Status</label>
                            <select class="form-select" id="edit-status" name="status" required>
                                <option value="Draft">Draft</option>
                                <option value="Active">Active</option>
                                <option value="Paused">Paused</option>
                                <option value="Stopped">Stopped</option>
                            </select>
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
            });

            $('#ads-table').on('click', '.btn-edit-ad', function() {
                var $button = $(this);

                $('#edit-ad-form').validate().resetForm();
                $('#edit-id').val($button.data('id'));
                $('#edit-creative-version-id').val($button.data('creative-version-id'));
                $('#edit-type').val($button.data('type'));
                $('#edit-platform').val($button.data('platform'));
                $('#edit-ad-ref').val($button.data('ad-ref'));
                $('#edit-status').val($button.data('status'));
                $('#edit-ad-modal').modal('show');
            });

            $('#add-ad-form').validate({
                rules: {
                    creative_version_id: {
                        required: true
                    },
                    type: {
                        required: true
                    },
                    platform: {
                        required: true
                    },
                    ad_ref: {
                        maxlength: 100
                    },
                    status: {
                        required: true
                    }
                },
                messages: {
                    creative_version_id: {
                        required: 'Please select creative version'
                    },
                    type: {
                        required: 'Please select type'
                    },
                    platform: {
                        required: 'Please select platform'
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
                                text: 'Saving ad, please wait.',
                                allowOutsideClick: false,
                                didOpen: function() {
                                    Swal.showLoading();
                                }
                            });
                        },
                        success: function(response) {
                            Swal.close();
                            $('#add-ad-modal').modal('hide');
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

            $('#edit-ad-form').validate({
                rules: {
                    creative_version_id: {
                        required: true
                    },
                    type: {
                        required: true
                    },
                    platform: {
                        required: true
                    },
                    ad_ref: {
                        maxlength: 100
                    },
                    status: {
                        required: true
                    }
                },
                messages: {
                    creative_version_id: {
                        required: 'Please select creative version'
                    },
                    type: {
                        required: 'Please select type'
                    },
                    platform: {
                        required: 'Please select platform'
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
                                text: 'Saving ad, please wait.',
                                allowOutsideClick: false,
                                didOpen: function() {
                                    Swal.showLoading();
                                }
                            });
                        },
                        success: function(response) {
                            Swal.close();
                            $('#edit-ad-modal').modal('hide');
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
