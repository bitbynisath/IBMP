@extends('layouts.app')

@section('title')
    Campaigns
@endsection

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="h4 mb-1">Campaigns</h2>
            <p class="text-muted small mb-0">Plan, launch and track every marketing campaign.</p>
        </div>
        @can('add campaigns')
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-campaign-modal" id="btn-add-campaign">
                <i class="ti ti-plus me-1"></i> Add Campaign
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

    <!-- Add Campaign Modal -->
    <div class="modal fade" id="add-campaign-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="add-campaign-form" action="{{ route('campaigns.store') }}" method="POST" enctype="multipart/form-data">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold">Add Campaign</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="add-name" class="form-label">Campaign Name</label>
                            <input type="text" class="form-control" id="add-name" name="name" maxlength="200" required>
                        </div>

                        <div class="mb-3">
                            <label for="add-marketing-plan-id" class="form-label">Marketing Plan</label>
                            <select class="form-select" id="add-marketing-plan-id" name="marketing_plan_id" required>
                                <option value="">Select Marketing Plan</option>
                                @foreach ($marketingPlans as $marketingPlan)
                                    <option value="{{ $marketingPlan->id }}">{{ $marketingPlan->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="add-objective" class="form-label">Objective</label>
                            <select class="form-select" id="add-objective" name="objective" required>
                                <option value="">Select Objective</option>
                                <option value="Awareness">Awareness</option>
                                <option value="Lead Generation">Lead Generation</option>
                                <option value="Conversion">Conversion</option>
                                <option value="Retargeting">Retargeting</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="add-platform" class="form-label">Platform</label>
                            <select class="form-select" id="add-platform" name="platform">
                                <option value="">All Platforms</option>
                                <option value="Facebook">Facebook</option>
                                <option value="Instagram">Instagram</option>
                                <option value="Google">Google</option>
                                <option value="TikTok">TikTok</option>
                                <option value="YouTube">YouTube</option>
                                <option value="WhatsApp">WhatsApp</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="add-language" class="form-label">Language</label>
                            <input type="text" class="form-control" id="add-language" name="language" maxlength="100">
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
                            <label for="add-lead-target" class="form-label">Lead Target</label>
                            <input type="number" class="form-control" id="add-lead-target" name="lead_target" min="0" step="1">
                        </div>

                        <div class="mb-3">
                            <label for="add-conversion-target" class="form-label">Conversion Target</label>
                            <input type="number" class="form-control" id="add-conversion-target" name="conversion_target" min="0" step="1">
                        </div>

                        <div class="mb-3">
                            <label for="add-revenue-target" class="form-label">Revenue Target</label>
                            <input type="number" class="form-control" id="add-revenue-target" name="revenue_target" min="0" step="0.01">
                        </div>

                        <div class="mb-3">
                            <label for="add-proposed-budget" class="form-label">Proposed Budget</label>
                            <input type="number" class="form-control" id="add-proposed-budget" name="proposed_budget" min="0" step="0.01">
                        </div>

                        <div class="mb-3">
                            <label for="add-owner-id" class="form-label">Owner</label>
                            <select class="form-select" id="add-owner-id" name="owner_id" required>
                                <option value="">Select Owner</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="add-status" class="form-label">Status</label>
                            <select class="form-select" id="add-status" name="status" required>
                                <option value="Draft">Draft</option>
                                <option value="Planning">Planning</option>
                                <option value="Approval Pending">Approval Pending</option>
                                <option value="Approved">Approved</option>
                                <option value="Finance Pending">Finance Pending</option>
                                <option value="Funded">Funded</option>
                                <option value="Ready to Launch">Ready to Launch</option>
                                <option value="Scheduled">Scheduled</option>
                                <option value="Active">Active</option>
                                <option value="Paused">Paused</option>
                                <option value="Completed">Completed</option>
                                <option value="Closed">Closed</option>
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

    <!-- Edit Campaign Modal -->
    <div class="modal fade" id="edit-campaign-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="edit-campaign-form" action="{{ route('campaigns.update') }}" method="POST" enctype="multipart/form-data">
                    @method('PUT')
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold">Edit Campaign</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="edit-id" name="id">

                        <div class="mb-3">
                            <label for="edit-name" class="form-label">Campaign Name</label>
                            <input type="text" class="form-control" id="edit-name" name="name" maxlength="200" required>
                        </div>

                        <div class="mb-3">
                            <label for="edit-marketing-plan-id" class="form-label">Marketing Plan</label>
                            <select class="form-select" id="edit-marketing-plan-id" name="marketing_plan_id" required>
                                <option value="">Select Marketing Plan</option>
                                @foreach ($marketingPlans as $marketingPlan)
                                    <option value="{{ $marketingPlan->id }}">{{ $marketingPlan->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="edit-objective" class="form-label">Objective</label>
                            <select class="form-select" id="edit-objective" name="objective" required>
                                <option value="">Select Objective</option>
                                <option value="Awareness">Awareness</option>
                                <option value="Lead Generation">Lead Generation</option>
                                <option value="Conversion">Conversion</option>
                                <option value="Retargeting">Retargeting</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="edit-platform" class="form-label">Platform</label>
                            <select class="form-select" id="edit-platform" name="platform">
                                <option value="">All Platforms</option>
                                <option value="Facebook">Facebook</option>
                                <option value="Instagram">Instagram</option>
                                <option value="Google">Google</option>
                                <option value="TikTok">TikTok</option>
                                <option value="YouTube">YouTube</option>
                                <option value="WhatsApp">WhatsApp</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="edit-language" class="form-label">Language</label>
                            <input type="text" class="form-control" id="edit-language" name="language" maxlength="100">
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
                            <label for="edit-lead-target" class="form-label">Lead Target</label>
                            <input type="number" class="form-control" id="edit-lead-target" name="lead_target" min="0" step="1">
                        </div>

                        <div class="mb-3">
                            <label for="edit-conversion-target" class="form-label">Conversion Target</label>
                            <input type="number" class="form-control" id="edit-conversion-target" name="conversion_target" min="0" step="1">
                        </div>

                        <div class="mb-3">
                            <label for="edit-revenue-target" class="form-label">Revenue Target</label>
                            <input type="number" class="form-control" id="edit-revenue-target" name="revenue_target" min="0" step="0.01">
                        </div>

                        <div class="mb-3">
                            <label for="edit-proposed-budget" class="form-label">Proposed Budget</label>
                            <input type="number" class="form-control" id="edit-proposed-budget" name="proposed_budget" min="0" step="0.01">
                        </div>

                        <div class="mb-3">
                            <label for="edit-owner-id" class="form-label">Owner</label>
                            <select class="form-select" id="edit-owner-id" name="owner_id" required>
                                <option value="">Select Owner</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="edit-status" class="form-label">Status</label>
                            <select class="form-select" id="edit-status" name="status" required>
                                <option value="Draft">Draft</option>
                                <option value="Planning">Planning</option>
                                <option value="Approval Pending">Approval Pending</option>
                                <option value="Approved">Approved</option>
                                <option value="Finance Pending">Finance Pending</option>
                                <option value="Funded">Funded</option>
                                <option value="Ready to Launch">Ready to Launch</option>
                                <option value="Scheduled">Scheduled</option>
                                <option value="Active">Active</option>
                                <option value="Paused">Paused</option>
                                <option value="Completed">Completed</option>
                                <option value="Closed">Closed</option>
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
            var table = LaravelDataTables['campaigns-table'];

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

            $('#add-campaign-modal').on('show.bs.modal', function() {
                $('#add-campaign-form').trigger('reset');
                $('#add-campaign-form').validate().resetForm();
            });

            $('#campaigns-table').on('click', '.btn-edit-campaign', function() {
                var $button = $(this);

                $('#edit-campaign-form').validate().resetForm();
                $('#edit-id').val($button.data('id'));
                $('#edit-name').val($button.data('name'));
                $('#edit-marketing-plan-id').val($button.data('marketing-plan-id'));
                $('#edit-objective').val($button.data('objective'));
                $('#edit-platform').val($button.data('platform'));
                $('#edit-language').val($button.data('language'));
                $('#edit-start-date').val($button.data('start-date'));
                $('#edit-end-date').val($button.data('end-date'));
                $('#edit-lead-target').val($button.data('lead-target'));
                $('#edit-conversion-target').val($button.data('conversion-target'));
                $('#edit-revenue-target').val($button.data('revenue-target'));
                $('#edit-proposed-budget').val($button.data('proposed-budget'));
                $('#edit-owner-id').val($button.data('owner-id'));
                $('#edit-status').val($button.data('status'));
                $('#edit-campaign-modal').modal('show');
            });

            $('#add-campaign-form').validate({
                rules: {
                    name: {
                        required: true,
                        maxlength: 200
                    },
                    marketing_plan_id: {
                        required: true
                    },
                    objective: {
                        required: true
                    },
                    language: {
                        maxlength: 100
                    },
                    start_date: {
                        required: true
                    },
                    end_date: {
                        required: true
                    },
                    lead_target: {
                        digits: true
                    },
                    conversion_target: {
                        digits: true
                    },
                    revenue_target: {
                        number: true,
                        min: 0
                    },
                    proposed_budget: {
                        number: true,
                        min: 0
                    },
                    owner_id: {
                        required: true
                    },
                    status: {
                        required: true
                    }
                },
                messages: {
                    name: {
                        required: 'Please enter campaign name'
                    },
                    marketing_plan_id: {
                        required: 'Please select marketing plan'
                    },
                    objective: {
                        required: 'Please select objective'
                    },
                    start_date: {
                        required: 'Please select start date'
                    },
                    end_date: {
                        required: 'Please select end date'
                    },
                    owner_id: {
                        required: 'Please select owner'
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
                                text: 'Saving campaign, please wait.',
                                allowOutsideClick: false,
                                didOpen: function() {
                                    Swal.showLoading();
                                }
                            });
                        },
                        success: function(response) {
                            Swal.close();
                            $('#add-campaign-modal').modal('hide');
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

            $('#edit-campaign-form').validate({
                rules: {
                    name: {
                        required: true,
                        maxlength: 200
                    },
                    marketing_plan_id: {
                        required: true
                    },
                    objective: {
                        required: true
                    },
                    language: {
                        maxlength: 100
                    },
                    start_date: {
                        required: true
                    },
                    end_date: {
                        required: true
                    },
                    lead_target: {
                        digits: true
                    },
                    conversion_target: {
                        digits: true
                    },
                    revenue_target: {
                        number: true,
                        min: 0
                    },
                    proposed_budget: {
                        number: true,
                        min: 0
                    },
                    owner_id: {
                        required: true
                    },
                    status: {
                        required: true
                    }
                },
                messages: {
                    name: {
                        required: 'Please enter campaign name'
                    },
                    marketing_plan_id: {
                        required: 'Please select marketing plan'
                    },
                    objective: {
                        required: 'Please select objective'
                    },
                    start_date: {
                        required: 'Please select start date'
                    },
                    end_date: {
                        required: 'Please select end date'
                    },
                    owner_id: {
                        required: 'Please select owner'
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
                                text: 'Saving campaign, please wait.',
                                allowOutsideClick: false,
                                didOpen: function() {
                                    Swal.showLoading();
                                }
                            });
                        },
                        success: function(response) {
                            Swal.close();
                            $('#edit-campaign-modal').modal('hide');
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

            $('#campaigns-table').on('click', '.btn-delete-campaign', function() {
                var url = $(this).data('url');

                Swal.fire({
                    icon: 'warning',
                    title: 'Are you sure?',
                    text: 'This campaign will be permanently deleted.',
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
