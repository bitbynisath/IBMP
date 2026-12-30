@extends('layouts.app')

@section('title')
    Creatives
@endsection

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="h4 mb-1">Creatives</h2>
            <p class="text-muted small mb-0">Request, track and approve campaign creatives.</p>
        </div>
        @can('add creatives')
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-creative-modal" id="btn-add-creative">
                <i class="ti ti-plus me-1"></i> Add Creative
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

    <!-- Add Creative Modal -->
    <div class="modal fade" id="add-creative-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="add-creative-form" action="{{ route('creatives.store') }}" method="POST" enctype="multipart/form-data">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold">Add Creative</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="add-title" class="form-label">Title</label>
                            <input type="text" class="form-control" id="add-title" name="title" maxlength="200" required>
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
                            <label for="add-campaign-phase-id" class="form-label">Campaign Phase</label>
                            <select class="form-select" id="add-campaign-phase-id" name="campaign_phase_id">
                                <option value="">No Phase</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="add-type" class="form-label">Type</label>
                            <select class="form-select" id="add-type" name="type" required>
                                <option value="">Select Type</option>
                                <option value="Image">Image</option>
                                <option value="Video">Video</option>
                                <option value="Carousel">Carousel</option>
                                <option value="Reel">Reel</option>
                                <option value="Story">Story</option>
                                <option value="Copy">Copy</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="add-status" class="form-label">Status</label>
                            <select class="form-select" id="add-status" name="status" required>
                                <option value="Requested">Requested</option>
                                <option value="In Progress">In Progress</option>
                                <option value="Submitted">Submitted</option>
                                <option value="Changes Requested">Changes Requested</option>
                                <option value="Approved">Approved</option>
                                <option value="Archived">Archived</option>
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

    <!-- Edit Creative Modal -->
    <div class="modal fade" id="edit-creative-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="edit-creative-form" action="{{ route('creatives.update') }}" method="POST" enctype="multipart/form-data">
                    @method('PUT')
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold">Edit Creative</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="edit-id" name="id">

                        <div class="mb-3">
                            <label for="edit-title" class="form-label">Title</label>
                            <input type="text" class="form-control" id="edit-title" name="title" maxlength="200" required>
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
                            <label for="edit-campaign-phase-id" class="form-label">Campaign Phase</label>
                            <select class="form-select" id="edit-campaign-phase-id" name="campaign_phase_id">
                                <option value="">No Phase</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="edit-type" class="form-label">Type</label>
                            <select class="form-select" id="edit-type" name="type" required>
                                <option value="">Select Type</option>
                                <option value="Image">Image</option>
                                <option value="Video">Video</option>
                                <option value="Carousel">Carousel</option>
                                <option value="Reel">Reel</option>
                                <option value="Story">Story</option>
                                <option value="Copy">Copy</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="edit-status" class="form-label">Status</label>
                            <select class="form-select" id="edit-status" name="status" required>
                                <option value="Requested">Requested</option>
                                <option value="In Progress">In Progress</option>
                                <option value="Submitted">Submitted</option>
                                <option value="Changes Requested">Changes Requested</option>
                                <option value="Approved">Approved</option>
                                <option value="Archived">Archived</option>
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
            var table = LaravelDataTables['creatives-table'];

            var campaignPhases = @json($campaignPhases);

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

                campaignPhases.forEach(function(campaignPhase) {
                    if (String(campaignPhase.campaign_id) === String(campaignId)) {
                        $phaseSelect.append($('<option>', { value: campaignPhase.id, text: campaignPhase.phase_type }));
                    }
                });

                $phaseSelect.val(selectedPhaseId || '');
            }

            $('#add-campaign-id').on('change', function() {
                fillPhases($('#add-campaign-phase-id'), $(this).val());
            });

            $('#edit-campaign-id').on('change', function() {
                fillPhases($('#edit-campaign-phase-id'), $(this).val());
            });

            $('#add-creative-modal').on('show.bs.modal', function() {
                $('#add-creative-form').trigger('reset');
                $('#add-creative-form').validate().resetForm();
                fillPhases($('#add-campaign-phase-id'), '');
            });

            $('#creatives-table').on('click', '.btn-edit-creative', function() {
                var $button = $(this);

                $('#edit-creative-form').validate().resetForm();
                $('#edit-id').val($button.data('id'));
                $('#edit-title').val($button.data('title'));
                $('#edit-campaign-id').val($button.data('campaign-id'));
                fillPhases($('#edit-campaign-phase-id'), $button.data('campaign-id'), $button.data('campaign-phase-id'));
                $('#edit-type').val($button.data('type'));
                $('#edit-status').val($button.data('status'));
                $('#edit-creative-modal').modal('show');
            });

            $('#add-creative-form').validate({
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
                        required: 'Please enter title'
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
                                text: 'Saving creative, please wait.',
                                allowOutsideClick: false,
                                didOpen: function() {
                                    Swal.showLoading();
                                }
                            });
                        },
                        success: function(response) {
                            Swal.close();
                            $('#add-creative-modal').modal('hide');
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

            $('#edit-creative-form').validate({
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
                        required: 'Please enter title'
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
                                text: 'Saving creative, please wait.',
                                allowOutsideClick: false,
                                didOpen: function() {
                                    Swal.showLoading();
                                }
                            });
                        },
                        success: function(response) {
                            Swal.close();
                            $('#edit-creative-modal').modal('hide');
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
