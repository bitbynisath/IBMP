@extends('layouts.app')

@section('title')
    Organizations
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@25.2.1/build/css/intlTelInput.css">
    <style>
        .iti { width: 100%; }
    </style>
@endpush

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="h4 mb-1">Organizations</h2>
            <p class="text-muted small mb-0">Manage group and company organizations.</p>
        </div>
        @can('add organizations')
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-organization-modal" id="btn-add-organization">
                <i class="ti ti-plus me-1"></i> Add Organization
            </button>
        @endcan
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row g-2 mb-3">
                <div class="col-sm-4 col-md-3">
                    <label for="filter-status" class="form-label small text-muted mb-1">Status</label>
                    <select id="filter-status" class="form-select form-select-sm">
                        <option value="">All</option>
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

    <!-- Add Organization Modal -->
    <div class="modal fade" id="add-organization-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="add-organization-form" action="{{ route('organizations.store') }}" method="POST" enctype="multipart/form-data">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold">Add Organization</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="add-code" class="form-label">Code</label>
                                <input type="text" class="form-control text-uppercase" id="add-code" name="code" maxlength="30" required>
                            </div>

                            <div class="col-md-8">
                                <label for="add-name" class="form-label">Name</label>
                                <input type="text" class="form-control" id="add-name" name="name" maxlength="150" required>
                            </div>

                            <div class="col-md-4">
                                <label for="add-org-type" class="form-label">Type</label>
                                <select class="form-select" id="add-org-type" name="org_type" required>
                                    <option value="group">Group</option>
                                    <option value="company">Company</option>
                                </select>
                            </div>

                            <div class="col-md-8">
                                <label for="add-parent-id" class="form-label">Parent Group</label>
                                <select class="form-select" id="add-parent-id" name="parent_id" disabled>
                                    <option value="">— None —</option>
                                    @foreach ($parentGroups as $group)
                                        <option value="{{ $group->id }}">{{ $group->code }} — {{ $group->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label for="add-registration-no" class="form-label">Registration No</label>
                                <input type="text" class="form-control" id="add-registration-no" name="registration_no" maxlength="50">
                            </div>

                            <div class="col-md-4">
                                <label for="add-founded-by" class="form-label">Founded By</label>
                                <input type="text" class="form-control" id="add-founded-by" name="founded_by" maxlength="150">
                            </div>

                            <div class="col-md-4">
                                <label for="add-currency-code" class="form-label">Currency Code</label>
                                <input type="text" class="form-control text-uppercase" id="add-currency-code" name="currency_code" value="LKR" maxlength="3">
                            </div>

                            <div class="col-md-6">
                                <label for="add-phone" class="form-label">Phone</label>
                                <input type="text" class="form-control" id="add-phone" name="phone" maxlength="20">
                            </div>

                            <div class="col-md-6">
                                <label for="add-email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="add-email" name="email" maxlength="150">
                            </div>

                            <div class="col-12">
                                <label for="add-address" class="form-label">Address</label>
                                <input type="text" class="form-control" id="add-address" name="address" maxlength="255">
                            </div>

                            <div class="col-md-8">
                                <label for="add-image" class="form-label">Image</label>
                                <input type="file" class="form-control" id="add-image" name="image" accept=".jpg,.jpeg,.png,.webp">
                            </div>

                            <div class="col-md-4 d-flex align-items-end">
                                <img id="add-image-preview" src="" alt="Preview" class="rounded border d-none object-fit-cover" style="width: 64px; height: 64px;">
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

    <!-- Edit Organization Modal -->
    <div class="modal fade" id="edit-organization-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="edit-organization-form" action="{{ route('organizations.update') }}" method="POST" enctype="multipart/form-data">
                    @method('PUT')
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold">Edit Organization</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="edit-id" name="id">

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="edit-code" class="form-label">Code</label>
                                <input type="text" class="form-control bg-light" id="edit-code" readonly>
                            </div>

                            <div class="col-md-8">
                                <label for="edit-name" class="form-label">Name</label>
                                <input type="text" class="form-control" id="edit-name" name="name" maxlength="150" required>
                            </div>

                            <div class="col-md-4">
                                <label for="edit-org-type" class="form-label">Type</label>
                                <select class="form-select" id="edit-org-type" name="org_type" required>
                                    <option value="group">Group</option>
                                    <option value="company">Company</option>
                                </select>
                            </div>

                            <div class="col-md-8">
                                <label for="edit-parent-id" class="form-label">Parent Group</label>
                                <select class="form-select" id="edit-parent-id" name="parent_id">
                                    <option value="">— None —</option>
                                    @foreach ($parentGroups as $group)
                                        <option value="{{ $group->id }}">{{ $group->code }} — {{ $group->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label for="edit-registration-no" class="form-label">Registration No</label>
                                <input type="text" class="form-control" id="edit-registration-no" name="registration_no" maxlength="50">
                            </div>

                            <div class="col-md-4">
                                <label for="edit-founded-by" class="form-label">Founded By</label>
                                <input type="text" class="form-control" id="edit-founded-by" name="founded_by" maxlength="150">
                            </div>

                            <div class="col-md-4">
                                <label for="edit-currency-code" class="form-label">Currency Code</label>
                                <input type="text" class="form-control text-uppercase" id="edit-currency-code" name="currency_code" maxlength="3">
                            </div>

                            <div class="col-md-6">
                                <label for="edit-phone" class="form-label">Phone</label>
                                <input type="text" class="form-control" id="edit-phone" name="phone" maxlength="20">
                            </div>

                            <div class="col-md-6">
                                <label for="edit-email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="edit-email" name="email" maxlength="150">
                            </div>

                            <div class="col-12">
                                <label for="edit-address" class="form-label">Address</label>
                                <input type="text" class="form-control" id="edit-address" name="address" maxlength="255">
                            </div>

                            <div class="col-md-8">
                                <label for="edit-image" class="form-label">Image</label>
                                <input type="file" class="form-control" id="edit-image" name="image" accept=".jpg,.jpeg,.png,.webp">
                            </div>

                            <div class="col-md-4 d-flex align-items-end">
                                <img id="edit-image-preview" src="" alt="Preview" class="rounded border d-none object-fit-cover" style="width: 64px; height: 64px;">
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

    <!-- View Organization Modal -->
    <div class="modal fade" id="view-organization-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-semibold">View Organization</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="view-code" class="form-label">Code</label>
                            <input type="text" class="form-control text-uppercase bg-light" id="view-code" readonly>
                        </div>

                        <div class="col-md-8">
                            <label for="view-name" class="form-label">Name</label>
                            <input type="text" class="form-control bg-light" id="view-name" readonly>
                        </div>

                        <div class="col-md-4">
                            <label for="view-org-type" class="form-label">Type</label>
                            <input type="text" class="form-control bg-light" id="view-org-type" readonly>
                        </div>

                        <div class="col-md-8">
                            <label for="view-parent-name" class="form-label">Parent Group</label>
                            <input type="text" class="form-control bg-light" id="view-parent-name" readonly>
                        </div>

                        <div class="col-md-4">
                            <label for="view-registration-no" class="form-label">Registration No</label>
                            <input type="text" class="form-control bg-light" id="view-registration-no" readonly>
                        </div>

                        <div class="col-md-4">
                            <label for="view-founded-by" class="form-label">Founded By</label>
                            <input type="text" class="form-control bg-light" id="view-founded-by" readonly>
                        </div>

                        <div class="col-md-4">
                            <label for="view-currency-code" class="form-label">Currency Code</label>
                            <input type="text" class="form-control text-uppercase bg-light" id="view-currency-code" readonly>
                        </div>

                        <div class="col-md-6">
                            <label for="view-phone" class="form-label">Phone</label>
                            <input type="text" class="form-control bg-light" id="view-phone" readonly>
                        </div>

                        <div class="col-md-6">
                            <label for="view-email" class="form-label">Email</label>
                            <input type="text" class="form-control bg-light" id="view-email" readonly>
                        </div>

                        <div class="col-12">
                            <label for="view-address" class="form-label">Address</label>
                            <input type="text" class="form-control bg-light" id="view-address" readonly>
                        </div>

                        <div class="col-md-4">
                            <label for="view-status" class="form-label">Status</label>
                            <input type="text" class="form-control bg-light" id="view-status" readonly>
                        </div>

                        <div class="col-md-8 d-flex align-items-end gap-2">
                            <img id="view-image-preview" src="" alt="Organization Image" class="rounded border d-none object-fit-cover" style="width: 64px; height: 64px;">
                            <span id="view-image-empty" class="text-muted small">No image uploaded.</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@25.2.1/build/js/intlTelInput.min.js"></script>
    {!! $dataTable->scripts() !!}

    <script>
        $(function() {
            var table = LaravelDataTables['organizations-table'];

            var Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: function(toast) {
                    $(toast).on('mouseenter', Swal.stopTimer);
                    $(toast).on('mouseleave', Swal.resumeTimer);
                }
            });

            if ($.validator && !$.validator.methods.pattern) {
                $.validator.addMethod('pattern', function(value, element, param) {
                    if (this.optional(element)) {
                        return true;
                    }
                    if (typeof param === 'string') {
                        param = new RegExp('^(?:' + param + ')$');
                    }
                    return param.test(value);
                }, 'Invalid format.');
            }

            function toggleParentSelect($typeSelect, $parentSelect) {
                if ($typeSelect.val() === 'group') {
                    $parentSelect.val('').prop('disabled', true);
                } else {
                    $parentSelect.prop('disabled', false);
                }
            }

            function bindImagePreview(inputSelector, previewSelector) {
                $(inputSelector).on('change', function() {
                    var file = this.files && this.files[0];
                    var $preview = $(previewSelector);

                    if (!file) {
                        return;
                    }

                    var reader = new FileReader();
                    reader.onload = function(e) {
                        $preview.attr('src', e.target.result).removeClass('d-none');
                    };
                    reader.readAsDataURL(file);
                });
            }

            function initIntlTelInput(selector, formSelector) {
                var $telInput = $(selector);
                var telInput = $telInput.get(0);
                if (!telInput || typeof window.intlTelInput !== 'function') {
                    return null;
                }

                var iti = window.intlTelInput(telInput, {
                    loadUtils: () => import(
                        'https://cdn.jsdelivr.net/npm/intl-tel-input@25.2.1/build/js/utils.js'
                    ),
                    initialCountry: 'LK',
                    hiddenInput: () => ({
                        phone: 'phone_full'
                    }),
                });

                var $hiddenTel = $(formSelector).find("input[name='phone_full']");
                $telInput.on('input', function() {
                    $hiddenTel.val(iti.getNumber());
                    $telInput.valid();
                });

                return iti;
            }

            var addTelIti = initIntlTelInput('#add-phone', '#add-organization-form');
            var editTelIti = initIntlTelInput('#edit-phone', '#edit-organization-form');

            bindImagePreview('#add-image', '#add-image-preview');
            bindImagePreview('#edit-image', '#edit-image-preview');

            $('#filter-status').on('change', function() {
                table.ajax.reload();
            });

            $('#add-org-type').on('change', function() {
                toggleParentSelect($('#add-org-type'), $('#add-parent-id'));
            });

            $('#edit-org-type').on('change', function() {
                toggleParentSelect($('#edit-org-type'), $('#edit-parent-id'));
            });

            $('#add-organization-modal').on('show.bs.modal', function() {
                $('#add-organization-form').trigger('reset');
                $('#add-organization-form').validate().resetForm();
                $('#add-organization-form .is-invalid').removeClass('is-invalid');
                $('#add-currency-code').val('LKR');
                $('#add-image-preview').attr('src', '').addClass('d-none');
                if (addTelIti) {
                    addTelIti.setNumber('');
                }
                $('#add-organization-form input[name="phone_full"]').val('');
                toggleParentSelect($('#add-org-type'), $('#add-parent-id'));

                $.ajax({
                    url: '{{ route('organizations.next-code') }}',
                    method: 'GET',
                    success: function(response) {
                        if (response && response.code) {
                            $('#add-code').val(response.code);
                        }
                    }
                });
            });

            $('#organizations-table').on('click', '.btn-view-organization', function() {
                var $tr = $(this).closest('tr');
                if ($tr.hasClass('child')) {
                    $tr = $tr.prev();
                }

                var org = table.row($tr).data();
                if (!org) {
                    return;
                }

                $('#view-code').val(org.code || '');
                $('#view-name').val(org.name || '');
                $('#view-org-type').val(org.org_type === 'group' ? 'Group' : 'Company');
                $('#view-parent-name').val(org.parent ? (org.parent.code + ' — ' + org.parent.name) : '— None —');
                $('#view-registration-no').val(org.registration_no || '—');
                $('#view-founded-by').val(org.founded_by || '—');
                $('#view-currency-code').val(org.currency_code || 'LKR');
                $('#view-phone').val(org.phone || '—');
                $('#view-email').val(org.email || '—');
                $('#view-address').val(org.address || '—');
                $('#view-status').val(org.status === 'active' ? 'Active' : 'Inactive');

                if (org.image_url) {
                    $('#view-image-preview').attr('src', org.image_url).removeClass('d-none');
                    $('#view-image-empty').addClass('d-none');
                } else {
                    $('#view-image-preview').attr('src', '').addClass('d-none');
                    $('#view-image-empty').removeClass('d-none');
                }

                $('#view-organization-modal').modal('show');
            });

            $('#organizations-table').on('click', '.btn-edit-organization', function() {
                var $tr = $(this).closest('tr');
                if ($tr.hasClass('child')) {
                    $tr = $tr.prev();
                }

                var org = table.row($tr).data();
                if (!org) {
                    return;
                }

                var currentId = String(org.id);

                $('#edit-organization-form').trigger('reset');
                $('#edit-organization-form').validate().resetForm();
                $('#edit-organization-form .is-invalid').removeClass('is-invalid');
                $('#edit-image-preview').attr('src', '').addClass('d-none');

                $('#edit-id').val(org.id);
                $('#edit-code').val(org.code);
                $('#edit-name').val(org.name);
                $('#edit-org-type').val(org.org_type);
                $('#edit-registration-no').val(org.registration_no || '');
                $('#edit-founded-by').val(org.founded_by || '');
                $('#edit-address').val(org.address || '');
                $('#edit-phone').val(org.phone || '');
                if (editTelIti) {
                    editTelIti.setNumber(org.phone || '');
                    $('#edit-organization-form input[name="phone_full"]').val(editTelIti.getNumber() || org.phone || '');
                }
                $('#edit-email').val(org.email || '');
                $('#edit-currency-code').val(org.currency_code || 'LKR');

                $('#edit-parent-id option').show();
                $('#edit-parent-id option[value="' + currentId + '"]').hide();
                $('#edit-parent-id').val(org.parent_id || '');
                toggleParentSelect($('#edit-org-type'), $('#edit-parent-id'));

                if (org.image_url) {
                    $('#edit-image-preview').attr('src', org.image_url).removeClass('d-none');
                }

                $('#edit-organization-modal').modal('show');
            });

            var validationConfig = {
                rules: {
                    code: {
                        required: true,
                        maxlength: 30,
                        pattern: /^[A-Z0-9]+(-[A-Z0-9]+)*$/
                    },
                    name: {
                        required: true,
                        maxlength: 150
                    },
                    org_type: {
                        required: true
                    },
                    registration_no: {
                        maxlength: 50
                    },
                    founded_by: {
                        maxlength: 150
                    },
                    address: {
                        maxlength: 255
                    },
                    phone: {
                        maxlength: 20
                    },
                    email: {
                        email: true,
                        maxlength: 150
                    },
                    currency_code: {
                        minlength: 3,
                        maxlength: 3,
                        pattern: /^[A-Z]{3}$/
                    }
                },
                messages: {
                    code: {
                        required: 'Please enter organization code',
                        pattern: 'Use uppercase letters, numbers, and hyphens only'
                    },
                    name: {
                        required: 'Please enter organization name'
                    },
                    org_type: {
                        required: 'Please select organization type'
                    },
                    currency_code: {
                        pattern: 'Use 3 uppercase letters (e.g. LKR)'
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
                }
            };

            function submitFormAjax(form, modalSelector) {
                $.ajax({
                    url: form.action,
                    method: 'POST',
                    data: new FormData(form),
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        Swal.fire({
                            title: 'Submitting...',
                            text: 'Saving organization, please wait.',
                            allowOutsideClick: false,
                            didOpen: function() {
                                Swal.showLoading();
                            }
                        });
                    },
                    success: function(response) {
                        Swal.close();
                        $(modalSelector).modal('hide');
                        form.reset();
                        Toast.fire({
                            icon: 'success',
                            title: response.message
                        });
                        table.ajax.reload(null, false);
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

            $('#add-organization-form').validate($.extend(true, {}, validationConfig, {
                submitHandler: function(form) {
                    submitFormAjax(form, '#add-organization-modal');
                }
            }));

            $('#edit-organization-form').validate($.extend(true, {}, validationConfig, {
                rules: {
                    code: {}
                },
                submitHandler: function(form) {
                    submitFormAjax(form, '#edit-organization-modal');
                }
            }));

            $('#organizations-table').on('click', '.btn-deactivate-organization', function() {
                var url = $(this).data('url');
                var name = $(this).data('name');

                Swal.fire({
                    icon: 'warning',
                    title: 'Deactivate ' + name + '?',
                    html: '<p class="mb-3">Please provide a reason for deactivation.</p><form id="swal-deactivate-form"><textarea name="reason" class="form-control" rows="3" maxlength="750" placeholder="Reason (required)" required></textarea></form>',
                    didOpen: function() {
                        $('#swal-deactivate-form').validate({
                            rules: {
                                reason: {
                                    required: true,
                                    maxlength: 750,
                                    normalizer: function(value) {
                                        return $.trim(value);
                                    }
                                }
                            },
                            highlight: function(element) {
                                $(element).addClass('is-invalid');
                            },
                            unhighlight: function(element) {
                                $(element).removeClass('is-invalid');
                            },
                            errorPlacement: function() {}
                        });
                    },
                    preConfirm: function() {
                        if (!$('#swal-deactivate-form').valid()) {
                            return false;
                        }
                        return $.trim($('#swal-deactivate-form textarea[name="reason"]').val());
                    },
                    showCancelButton: true,
                    confirmButtonText: 'Yes, deactivate',
                    cancelButtonText: 'Cancel',
                    confirmButtonColor: '#f59f00',
                }).then(function(result) {
                    if (!result.isConfirmed) {
                        return;
                    }

                    $.ajax({
                        url: url,
                        method: 'PUT',
                        data: {
                            reason: result.value.trim()
                        },
                        success: function(response) {
                            table.ajax.reload(null, false);
                            Toast.fire({
                                icon: 'success',
                                title: response.message
                            });
                        },
                        error: function(xhr) {
                            var errorMessage = xhr.responseJSON?.message || 'Something went wrong.';
                            Swal.fire({
                                icon: 'error',
                                title: 'Cannot Deactivate',
                                text: errorMessage
                            });
                        }
                    });
                });
            });

            $('#organizations-table').on('click', '.btn-reactivate-organization', function() {
                var url = $(this).data('url');
                var name = $(this).data('name');

                Swal.fire({
                    icon: 'question',
                    title: 'Reactivate ' + name + '?',
                    html: '<p class="mb-3">Please provide a reason for reactivation.</p><form id="swal-reactivate-form"><textarea name="reason" class="form-control" rows="3" maxlength="750" placeholder="Reason (required)" required></textarea></form>',
                    didOpen: function() {
                        $('#swal-reactivate-form').validate({
                            rules: {
                                reason: {
                                    required: true,
                                    maxlength: 750,
                                    normalizer: function(value) {
                                        return $.trim(value);
                                    }
                                }
                            },
                            highlight: function(element) {
                                $(element).addClass('is-invalid');
                            },
                            unhighlight: function(element) {
                                $(element).removeClass('is-invalid');
                            },
                            errorPlacement: function() {}
                        });
                    },
                    preConfirm: function() {
                        if (!$('#swal-reactivate-form').valid()) {
                            return false;
                        }
                        return $.trim($('#swal-reactivate-form textarea[name="reason"]').val());
                    },
                    showCancelButton: true,
                    confirmButtonText: 'Yes, reactivate',
                    cancelButtonText: 'Cancel',
                    confirmButtonColor: '#2fb344',
                }).then(function(result) {
                    if (!result.isConfirmed) {
                        return;
                    }

                    $.ajax({
                        url: url,
                        method: 'PUT',
                        data: {
                            reason: result.value.trim()
                        },
                        success: function(response) {
                            table.ajax.reload(null, false);
                            Toast.fire({
                                icon: 'success',
                                title: response.message
                            });
                        },
                        error: function(xhr) {
                            var errorMessage = xhr.responseJSON?.message || 'Something went wrong.';
                            Swal.fire({
                                icon: 'error',
                                title: 'Cannot Reactivate',
                                text: errorMessage
                            });
                        }
                    });
                });
            });
        });
    </script>
@endsection
