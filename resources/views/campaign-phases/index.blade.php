@extends('layouts.app')

@section('title')
    Campaign Phases
@endsection

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="h4 mb-1">Campaign Phases</h2>
            <p class="text-muted small mb-0">Plan the timeline, budget and lead targets of each campaign phase.</p>
        </div>
        @can('add campaign phases')
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-phase-modal" id="btn-add-phase">
                <i class="ti ti-plus me-1"></i> Add Phase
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

    <!-- Add Phase Modal -->
    <div class="modal fade" id="add-phase-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="add-phase-form" action="{{ route('campaign-phases.store') }}" method="POST" enctype="multipart/form-data">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold">Add Phase</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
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
                            <label for="add-phase-type" class="form-label">Phase</label>
                            <select class="form-select" id="add-phase-type" name="phase_type" required>
                                <option value="">Select Phase</option>
                                <option value="Teaser">Teaser</option>
                                <option value="Launch">Launch</option>
                                <option value="Sustain">Sustain</option>
                                <option value="Retargeting">Retargeting</option>
                                <option value="Last Call">Last Call</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="add-start-date" class="form-label">Start Date</label>
                            <input type="date" class="form-control" id="add-start-date" name="start_date" required>
                        </div>

                        <div class="mb-3">
                            <label for="add-end-date" class="form-label">End Date</label>
                            <input type="date" class="form-control" id="add-end-date" name="end_date" required>
                        </div>

                        <div class="mb-3">
                            <label for="add-budget" class="form-label">Budget</label>
                            <input type="number" class="form-control" id="add-budget" name="budget" min="0" step="0.01">
                        </div>

                        <div class="mb-3">
                            <label for="add-target-leads" class="form-label">Target Leads</label>
                            <input type="number" class="form-control" id="add-target-leads" name="target_leads" min="0" step="1">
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

    <!-- Edit Phase Modal -->
    <div class="modal fade" id="edit-phase-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="edit-phase-form" action="{{ route('campaign-phases.update') }}" method="POST" enctype="multipart/form-data">
                    @method('PUT')
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold">Edit Phase</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="edit-id" name="id">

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
                            <label for="edit-phase-type" class="form-label">Phase</label>
                            <select class="form-select" id="edit-phase-type" name="phase_type" required>
                                <option value="">Select Phase</option>
                                <option value="Teaser">Teaser</option>
                                <option value="Launch">Launch</option>
                                <option value="Sustain">Sustain</option>
                                <option value="Retargeting">Retargeting</option>
                                <option value="Last Call">Last Call</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="edit-start-date" class="form-label">Start Date</label>
                            <input type="date" class="form-control" id="edit-start-date" name="start_date" required>
                        </div>

                        <div class="mb-3">
                            <label for="edit-end-date" class="form-label">End Date</label>
                            <input type="date" class="form-control" id="edit-end-date" name="end_date" required>
                        </div>

                        <div class="mb-3">
                            <label for="edit-budget" class="form-label">Budget</label>
                            <input type="number" class="form-control" id="edit-budget" name="budget" min="0" step="0.01">
                        </div>

                        <div class="mb-3">
                            <label for="edit-target-leads" class="form-label">Target Leads</label>
                            <input type="number" class="form-control" id="edit-target-leads" name="target_leads" min="0" step="1">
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
            var table = LaravelDataTables['campaign-phases-table'];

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

            $('#add-phase-modal').on('show.bs.modal', function() {
                $('#add-phase-form').trigger('reset');
                $('#add-phase-form').validate().resetForm();
            });

            $('#campaign-phases-table').on('click', '.btn-edit-phase', function() {
                var $button = $(this);

                $('#edit-phase-form').validate().resetForm();
                $('#edit-id').val($button.data('id'));
                $('#edit-campaign-id').val($button.data('campaign-id'));
                $('#edit-phase-type').val($button.data('phase-type'));
                $('#edit-start-date').val($button.data('start-date'));
                $('#edit-end-date').val($button.data('end-date'));
                $('#edit-budget').val($button.data('budget'));
                $('#edit-target-leads').val($button.data('target-leads'));
                $('#edit-phase-modal').modal('show');
            });

            $('#add-phase-form').validate({
                rules: {
                    campaign_id: {
                        required: true
                    },
                    phase_type: {
                        required: true
                    },
                    start_date: {
                        required: true
                    },
                    end_date: {
                        required: true
                    },
                    budget: {
                        number: true,
                        min: 0
                    },
                    target_leads: {
                        digits: true
                    }
                },
                messages: {
                    campaign_id: {
                        required: 'Please select campaign'
                    },
                    phase_type: {
                        required: 'Please select phase'
                    },
                    start_date: {
                        required: 'Please select start date'
                    },
                    end_date: {
                        required: 'Please select end date'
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
                                text: 'Saving phase, please wait.',
                                allowOutsideClick: false,
                                didOpen: function() {
                                    Swal.showLoading();
                                }
                            });
                        },
                        success: function(response) {
                            Swal.close();
                            $('#add-phase-modal').modal('hide');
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

            $('#edit-phase-form').validate({
                rules: {
                    campaign_id: {
                        required: true
                    },
                    phase_type: {
                        required: true
                    },
                    start_date: {
                        required: true
                    },
                    end_date: {
                        required: true
                    },
                    budget: {
                        number: true,
                        min: 0
                    },
                    target_leads: {
                        digits: true
                    }
                },
                messages: {
                    campaign_id: {
                        required: 'Please select campaign'
                    },
                    phase_type: {
                        required: 'Please select phase'
                    },
                    start_date: {
                        required: 'Please select start date'
                    },
                    end_date: {
                        required: 'Please select end date'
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
                                text: 'Saving phase, please wait.',
                                allowOutsideClick: false,
                                didOpen: function() {
                                    Swal.showLoading();
                                }
                            });
                        },
                        success: function(response) {
                            Swal.close();
                            $('#edit-phase-modal').modal('hide');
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

            $('#campaign-phases-table').on('click', '.btn-delete-phase', function() {
                var url = $(this).data('url');

                Swal.fire({
                    icon: 'warning',
                    title: 'Are you sure?',
                    text: 'This phase will be permanently deleted.',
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
