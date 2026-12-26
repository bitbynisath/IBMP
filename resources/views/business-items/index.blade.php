@extends('layouts.app')

@section('title')
    Business Items
@endsection

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="h4 mb-1">Business Items</h2>
            <p class="text-muted small mb-0">Manage courses, treatments and services.</p>
        </div>

        @can('add business items')
            <button type="button" class="btn btn-primary" id="btn-add-business-item">
                <i class="ti ti-plus me-1"></i> Add Business Item
            </button>
        @endcan
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row g-2 mb-3">
                <div class="col-sm-6 col-md-3">
                    <label class="form-label small text-muted">Item Type</label>
                    <select id="filter-item-type" class="form-select form-select-sm">
                        <option value="">All Types</option>
                        <option value="course">Course</option>
                        <option value="treatment">Treatment</option>
                        <option value="service">Service</option>
                    </select>
                </div>

                <div class="col-sm-6 col-md-3">
                    <label class="form-label small text-muted">Business Unit</label>
                    <select id="filter-business-unit" class="form-select form-select-sm">
                        <option value="">All Business Units</option>
                        @foreach ($businessUnits as $businessUnit)
                            <option value="{{ $businessUnit->id }}">
                                {{ $businessUnit->code }} - {{ $businessUnit->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-sm-6 col-md-3">
                    <label class="form-label small text-muted">Branch</label>
                    <select id="filter-branch" class="form-select form-select-sm">
                        <option value="">All Branches</option>
                    </select>
                </div>

                <div class="col-sm-6 col-md-3">
                    <label class="form-label small text-muted">Status</label>
                    <select id="filter-status" class="form-select form-select-sm">
                        <option value="">All Statuses</option>
                        <option value="draft">Draft</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>

            <div class="table-responsive">
                {!! $dataTable->table() !!}
            </div>
        </div>
    </div>

    {{-- Add / Edit Modal --}}
    <div class="modal fade" id="business-item-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="business-item-form" action="{{ route('business-items.store') }}" method="POST">
                    @csrf

                    <input type="hidden" name="id" id="business-item-id">

                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold" id="business-item-modal-title">
                            Add Business Item
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        @include('business-items._form')
                    </div>

                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                            Cancel
                        </button>
                        <button type="submit" class="btn btn-primary" id="btn-save-business-item">
                            <i class="ti ti-device-floppy me-1"></i> Save Business Item
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    {!! $dataTable->scripts() !!}

    <script>
        $(function () {
            const table = LaravelDataTables['business-items-table'];
            const modalElement = document.getElementById('business-item-modal');
            const modal = new bootstrap.Modal(modalElement);
            const form = $('#business-item-form');

            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });

            const showError = function (xhr) {
                let message = xhr.responseJSON?.message || 'Something went wrong.';

                if (xhr.responseJSON?.errors) {
                    message = Object.values(xhr.responseJSON.errors).flat().join('\n');
                }

                Swal.fire({
                    icon: 'error',
                    title: 'Unable to complete',
                    text: message
                });
            };

            const toggleTypeDetails = function () {
                const type = $('#business-item-type').val();

                $('#course-details').toggle(type === 'course');
                $('#treatment-details').toggle(type === 'treatment');
            };

            const loadBranches = function (businessUnitId, selectedBranchId = '') {
                const branchSelect = $('#business-item-branch');

                branchSelect.html('<option value="">Select Branch (Optional)</option>');

                if (!businessUnitId) {
                    return $.Deferred().resolve().promise();
                }

                return $.get('{{ route('business-items.options') }}', {
                    business_unit_id: businessUnitId
                }).done(function (response) {
                    $.each(response.branches || [], function (_, branch) {
                        const selected = String(branch.id) === String(selectedBranchId)
                            ? 'selected'
                            : '';

                        branchSelect.append(
                            $('<option>', {
                                value: branch.id,
                                text: branch.code + ' - ' + branch.name,
                                selected: selected !== ''
                            })
                        );
                    });
                });
            };

            const loadCode = function () {
                $.get('{{ route('business-items.next-code') }}')
                    .done(function (response) {
                        $('#business-item-code').val(response.code || '');
                    });
            };

            const resetForm = function () {
                form[0].reset();

                $('#business-item-id').val('');
                $('#business-item-branch').html(
                    '<option value="">Select Branch (Optional)</option>'
                );

                $('#course-details, #treatment-details').hide();

                $('#business-item-modal-title').text('Add Business Item');
                $('#btn-save-business-item').html(
                    '<i class="ti ti-device-floppy me-1"></i> Save Business Item'
                );

                $('#business-item-code').val('');
            };

            const fillDetails = function (prefix, details) {
                if (!details) {
                    return;
                }

                $.each(details, function (key, value) {
                    const field = form.find('[name="' + prefix + '[' + key + ']"]');

                    if (!field.length) {
                        return;
                    }

                    if (field.is(':checkbox')) {
                        field.prop('checked', value == 1 || value === true);
                    } else {
                        field.val(value ?? '');
                    }
                });
            };

            const openAddModal = function () {
                resetForm();
                loadCode();
                modal.show();
            };

            $('#btn-add-business-item').on('click', openAddModal);

            $('#business-item-type').on('change', toggleTypeDetails);

            $('#business-item-business-unit').on('change', function () {
                loadBranches($(this).val());
            });

            $('#filter-business-unit').on('change', function () {
                const businessUnitId = $(this).val();
                const filterBranch = $('#filter-branch');

                filterBranch.html('<option value="">All Branches</option>');

                if (businessUnitId) {
                    $.get('{{ route('business-items.options') }}', {
                        business_unit_id: businessUnitId
                    }).done(function (response) {
                        $.each(response.branches || [], function (_, branch) {
                            filterBranch.append(
                                $('<option>', {
                                    value: branch.id,
                                    text: branch.code + ' - ' + branch.name
                                })
                            );
                        });
                    });
                }

                table.ajax.reload();
            });

            $('#filter-item-type, #filter-branch, #filter-status').on('change', function () {
                table.ajax.reload();
            });

            // Create / Update
            form.on('submit', function (event) {
                event.preventDefault();

                const isEdit = Boolean($('#business-item-id').val());
                const url = isEdit
                    ? '{{ route('business-items.update') }}'
                    : '{{ route('business-items.store') }}';

                const data = form.serialize();

                $('#btn-save-business-item')
                    .prop('disabled', true)
                    .text('Saving...');

                $.ajax({
                    url: url,
                    method: isEdit ? 'PUT' : 'POST',
                    data: data,

                    success: function (response) {
                        modal.hide();
                        table.ajax.reload(null, false);

                        Toast.fire({
                            icon: 'success',
                            title: response.message
                        });
                    },

                    error: showError,

                    complete: function () {
                        $('#btn-save-business-item')
                            .prop('disabled', false)
                            .html('<i class="ti ti-device-floppy me-1"></i> Save Business Item');
                    }
                });
            });

            // Edit
            $('#business-items-table').on('click', '.btn-edit-business-item', function () {
                const id = $(this).data('id');

                resetForm();

                $.get(
                    '{{ url('/business-items') }}/' + id
                ).done(function (response) {
                    const item = response.item;

                    $('#business-item-id').val(item.id);
                    $('#business-item-code').val(item.item_code);

                    form.find('[name="business_unit_id"]').val(item.business_unit_id);
                    form.find('[name="item_type"]').val(item.item_type);
                    form.find('[name="name"]').val(item.name);
                    form.find('[name="category"]').val(item.category || '');
                    form.find('[name="description"]').val(item.description || '');
                    form.find('[name="start_date"]').val(item.start_date || '');
                    form.find('[name="end_date"]').val(item.end_date || '');
                    form.find('[name="registration_close_date"]').val(item.registration_close_date || '');
                    form.find('[name="eligibility"]').val(item.eligibility || '');
                    form.find('[name="locations"]').val(item.locations || '');
                    form.find('[name="status"]').val(item.status);

                    form.find('[name="languages[]"]').val(item.languages || []);

                    loadBranches(item.business_unit_id, item.branch_id).done(function () {
                        toggleTypeDetails();

                        fillDetails('course', item.course);
                        fillDetails('treatment', item.treatment);

                        $('#business-item-modal-title').text('Edit Business Item');
                        $('#btn-save-business-item').html(
                            '<i class="ti ti-device-floppy me-1"></i> Update Business Item'
                        );

                        modal.show();
                    });
                }).fail(showError);
            });

            // Deactivate
            $('#business-items-table').on('click', '.btn-deactivate-business-item', function () {
                const url = $(this).data('url');
                const name = $(this).data('name');

                Swal.fire({
                    icon: 'warning',
                    title: 'Deactivate ' + name + '?',
                    input: 'textarea',
                    inputLabel: 'Reason for deactivation',
                    inputPlaceholder: 'Enter reason...',
                    inputAttributes: {
                        maxlength: 750
                    },
                    showCancelButton: true,
                    confirmButtonText: 'Yes, deactivate',
                    confirmButtonColor: '#f59f00',
                    inputValidator: function (value) {
                        if (!value || !value.trim()) {
                            return 'A reason is required.';
                        }
                    }
                }).then(function (result) {
                    if (!result.isConfirmed) {
                        return;
                    }

                    $.ajax({
                        url: url,
                        method: 'PUT',
                        data: { reason: result.value.trim() },

                        success: function (response) {
                            table.ajax.reload(null, false);
                            Toast.fire({
                                icon: 'success',
                                title: response.message
                            });
                        },

                        error: showError
                    });
                });
            });

            // Reactivate
            $('#business-items-table').on('click', '.btn-reactivate-business-item', function () {
                const url = $(this).data('url');
                const name = $(this).data('name');

                Swal.fire({
                    icon: 'question',
                    title: 'Reactivate ' + name + '?',
                    input: 'textarea',
                    inputLabel: 'Reason for reactivation',
                    inputPlaceholder: 'Enter reason...',
                    inputAttributes: {
                        maxlength: 750
                    },
                    showCancelButton: true,
                    confirmButtonText: 'Yes, reactivate',
                    confirmButtonColor: '#2fb344',
                    inputValidator: function (value) {
                        if (!value || !value.trim()) {
                            return 'A reason is required.';
                        }
                    }
                }).then(function (result) {
                    if (!result.isConfirmed) {
                        return;
                    }

                    $.ajax({
                        url: url,
                        method: 'PUT',
                        data: { reason: result.value.trim() },

                        success: function (response) {
                            table.ajax.reload(null, false);
                            Toast.fire({
                                icon: 'success',
                                title: response.message
                            });
                        },

                        error: showError
                    });
                });
            });
        });
    </script>
@endsection
