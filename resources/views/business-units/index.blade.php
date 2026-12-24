@extends('layouts.app')

@section('title')
    Business Units
@endsection

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="h4 mb-1">Business Units</h2>
            <p class="text-muted small mb-0">Manage business units within organizations.</p>
        </div>
        @can('add business units')
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-business-unit-modal" id="btn-add-business-unit">
                <i class="ti ti-plus me-1"></i> Add Business Unit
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
                <div class="col-sm-6 col-md-4">
                    <label for="filter-organization" class="form-label small text-muted mb-1">Organization</label>
                    <select id="filter-organization" class="form-select form-select-sm">
                        <option value="">All</option>
                        @foreach ($organizations as $org)
                            <option value="{{ $org->id }}">{{ $org->code }} — {{ $org->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="table-responsive">
                {!! $dataTable->table() !!}
            </div>
        </div>
    </div>

    <!-- Add Business Unit Modal -->
    <div class="modal fade" id="add-business-unit-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="add-business-unit-form" action="{{ route('business-units.store') }}" method="POST" enctype="multipart/form-data">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold">Add Business Unit</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="add-organization-id" class="form-label">Organization</label>
                                <select class="form-select" id="add-organization-id" name="organization_id" required>
                                    <option value="">Select Organization</option>
                                    @foreach ($activeOrganizations as $org)
                                        <option value="{{ $org->id }}">{{ $org->code }} — {{ $org->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="add-code" class="form-label">Code</label>
                                <input type="text" class="form-control text-uppercase" id="add-code" name="code" maxlength="30" required>
                            </div>

                            <div class="col-md-6">
                                <label for="add-name" class="form-label">Name</label>
                                <input type="text" class="form-control" id="add-name" name="name" maxlength="150" required>
                            </div>

                            <div class="col-md-6">
                                <label for="add-head-user-id" class="form-label">Head</label>
                                <select class="form-select" id="add-head-user-id" name="head_user_id">
                                    <option value="">— None —</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label for="add-description" class="form-label">Description</label>
                                <textarea class="form-control" id="add-description" name="description" rows="2" maxlength="255"></textarea>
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

    <!-- Edit Business Unit Modal -->
    <div class="modal fade" id="edit-business-unit-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="edit-business-unit-form" action="{{ route('business-units.update') }}" method="POST" enctype="multipart/form-data">
                    @method('PUT')
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold">Edit Business Unit</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="edit-id" name="id">

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="edit-organization-name" class="form-label">Organization</label>
                                <input type="text" class="form-control bg-light" id="edit-organization-name" readonly>
                            </div>

                            <div class="col-md-6">
                                <label for="edit-code" class="form-label">Code</label>
                                <input type="text" class="form-control bg-light" id="edit-code" readonly>
                            </div>

                            <div class="col-md-6">
                                <label for="edit-name" class="form-label">Name</label>
                                <input type="text" class="form-control" id="edit-name" name="name" maxlength="150" required>
                            </div>

                            <div class="col-md-6">
                                <label for="edit-head-user-id" class="form-label">Head</label>
                                <select class="form-select" id="edit-head-user-id" name="head_user_id">
                                    <option value="">— None —</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label for="edit-description" class="form-label">Description</label>
                                <textarea class="form-control" id="edit-description" name="description" rows="2" maxlength="255"></textarea>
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
@endsection

@section('scripts')
    {!! $dataTable->scripts() !!}

    <script>
        $(function() {
            var table = LaravelDataTables['business-units-table'];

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

            function loadHeads($select, organizationId, selectedId) {
                $select.empty().append('<option value="">— None —</option>');

                if (!organizationId) {
                    return;
                }

                $.ajax({
                    url: '{{ route('business-units.heads') }}',
                    method: 'GET',
                    data: {
                        organization_id: organizationId
                    },
                    success: function(response) {
                        var heads = response && response.heads ? response.heads : [];
                        $.each(heads, function(_, head) {
                            var $option = $('<option></option>').val(head.id).text(head.name);
                            $select.append($option);
                        });

                        if (selectedId) {
                            $select.val(String(selectedId));
                        }
                    }
                });
            }

            bindImagePreview('#add-image', '#add-image-preview');
            bindImagePreview('#edit-image', '#edit-image-preview');

            $('#filter-status, #filter-organization').on('change', function() {
                table.ajax.reload();
            });

            $('#add-organization-id').on('change', function() {
                var orgId = $(this).val();
                loadHeads($('#add-head-user-id'), orgId, null);

                if (orgId && !$('#add-code').val()) {
                    $.ajax({
                        url: '{{ route('business-units.next-code') }}',
                        method: 'GET',
                        success: function(response) {
                            if (response && response.code) {
                                $('#add-code').val(response.code);
                            }
                        }
                    });
                }
            });

            $('#add-business-unit-modal').on('show.bs.modal', function() {
                $('#add-business-unit-form').trigger('reset');
                $('#add-business-unit-form').validate().resetForm();
                $('#add-business-unit-form .is-invalid').removeClass('is-invalid');
                $('#add-head-user-id').empty().append('<option value="">— None —</option>');
                $('#add-image-preview').attr('src', '').addClass('d-none');

                $.ajax({
                    url: '{{ route('business-units.next-code') }}',
                    method: 'GET',
                    success: function(response) {
                        if (response && response.code) {
                            $('#add-code').val(response.code);
                        }
                    }
                });
            });

            $('#business-units-table').on('click', '.btn-edit-business-unit', function() {
                var $tr = $(this).closest('tr');
                if ($tr.hasClass('child')) {
                    $tr = $tr.prev();
                }

                var bu = table.row($tr).data();
                if (!bu) {
                    return;
                }

                $('#edit-business-unit-form').trigger('reset');
                $('#edit-business-unit-form').validate().resetForm();
                $('#edit-business-unit-form .is-invalid').removeClass('is-invalid');
                $('#edit-image-preview').attr('src', '').addClass('d-none');

                $('#edit-id').val(bu.id);
                $('#edit-code').val(bu.code);
                $('#edit-organization-name').val(bu.organization ? (bu.organization.code + ' — ' + bu.organization.name) : '');
                $('#edit-name').val(bu.name);
                $('#edit-description').val(bu.description || '');

                loadHeads($('#edit-head-user-id'), bu.organization_id, bu.head_user_id);

                if (bu.image_url) {
                    $('#edit-image-preview').attr('src', bu.image_url).removeClass('d-none');
                }

                $('#edit-business-unit-modal').modal('show');
            });

            var validationConfig = {
                rules: {
                    organization_id: {
                        required: true
                    },
                    code: {
                        required: true,
                        maxlength: 30,
                        pattern: /^[A-Z0-9]+(-[A-Z0-9]+)*$/
                    },
                    name: {
                        required: true,
                        maxlength: 150
                    },
                    description: {
                        maxlength: 255
                    }
                },
                messages: {
                    organization_id: {
                        required: 'Please select an organization'
                    },
                    code: {
                        required: 'Please enter business unit code',
                        pattern: 'Use uppercase letters, numbers, and hyphens only'
                    },
                    name: {
                        required: 'Please enter business unit name'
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
                            text: 'Saving business unit, please wait.',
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

            $('#add-business-unit-form').validate($.extend(true, {}, validationConfig, {
                submitHandler: function(form) {
                    submitFormAjax(form, '#add-business-unit-modal');
                }
            }));

            $('#edit-business-unit-form').validate($.extend(true, {}, validationConfig, {
                rules: {
                    organization_id: {},
                    code: {}
                },
                submitHandler: function(form) {
                    submitFormAjax(form, '#edit-business-unit-modal');
                }
            }));

            $('#business-units-table').on('click', '.btn-deactivate-business-unit', function() {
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

            $('#business-units-table').on('click', '.btn-reactivate-business-unit', function() {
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
