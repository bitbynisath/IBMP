@extends('layouts.app')

@section('title')
    My Tasks
@endsection

@push('styles')
    <style>
        /* Status counts strip (links to the ?status filters) */
        .task-counts { display: flex; flex-wrap: wrap; gap: .5rem; margin-bottom: 1rem; }

        .task-count {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            padding: .45rem .85rem;
            border-radius: 999px;
            color: var(--ibmp-body);
            background: var(--ibmp-surface);
            font-size: .8rem;
            font-weight: 500;
            text-decoration: none;
            transition: background-color .2s ease, color .2s ease;
        }

        .task-count:hover,
        .task-count:focus-visible { color: var(--ibmp-text); background: var(--ibmp-tint); }
        .task-count.is-current { color: var(--ibmp-text); background: var(--ibmp-tint); }
        .task-count-value { color: var(--ibmp-text); font-weight: 600; }
    </style>
@endpush

@section('content')
    @php
        $currentStatus = request('status');
        $countChips = [
            ['key' => 'total', 'label' => 'Total', 'status' => null],
            ['key' => 'pending', 'label' => 'Pending', 'status' => 'pending'],
            ['key' => 'in_progress', 'label' => 'In progress', 'status' => 'in_progress'],
            ['key' => 'completed', 'label' => 'Completed', 'status' => 'completed'],
        ];
        $isFiltered = in_array($currentStatus, ['pending', 'in_progress', 'completed'], true);
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h2 class="h4 mb-1">My Tasks</h2>
            <p class="text-muted small mb-0">Manage and track the status of every task.</p>
        </div>
        @can('add tasks')
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-task-modal" id="btn-add-task">
                <i class="ti ti-plus me-1" aria-hidden="true"></i> Add Task
            </button>
        @endcan
    </div>

    <nav class="task-counts" aria-label="Filter tasks by status">
        @foreach ($countChips as $chip)
            @php
                $isCurrent = $chip['status'] === null ? ! $isFiltered : $currentStatus === $chip['status'];
            @endphp
            <a href="{{ route('my-tasks.index', $chip['status'] ? ['status' => $chip['status']] : []) }}"
                class="task-count {{ $isCurrent ? 'is-current' : '' }}" @if ($isCurrent) aria-current="true" @endif>
                @if ($chip['status'])
                    <span class="status-dot status-{{ $chip['status'] }}" aria-hidden="true"></span>
                @endif
                <span>{{ $chip['label'] }}</span>
                <span class="task-count-value" data-count="{{ $chip['key'] }}">{{ $counts[$chip['key']] }}</span>
            </a>
        @endforeach
    </nav>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive"
                @can('delete tasks') data-restore-url="{{ route('my-tasks.restore', ['task' => '__ID__']) }}" @endcan>
                {!! $dataTable->table() !!}
            </div>
        </div>
    </div>

    <!-- Add Task Modal -->
    <div class="modal fade" id="add-task-modal" tabindex="-1" aria-labelledby="add-task-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="add-task-form" action="{{ route('my-tasks.store') }}" method="POST" enctype="multipart/form-data" data-ajax-form>
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold" id="add-task-title">Add Task</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="add-title" class="form-label">Title</label>
                            <input type="text" class="form-control" id="add-title" name="title" maxlength="255" required>
                        </div>

                        <div class="mb-3">
                            <label for="add-description" class="form-label">Description</label>
                            <textarea class="form-control" id="add-description" name="description" rows="3"></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="add-image" class="form-label">Image</label>
                            <input type="file" class="form-control" id="add-image" name="image" accept=".jpg,.jpeg,.png,.webp">
                        </div>

                        <div class="mb-3">
                            <label for="add-status" class="form-label">Status</label>
                            <select class="form-select" id="add-status" name="status" required>
                                <option value="pending">Pending</option>
                                <option value="in_progress">In Progress</option>
                                <option value="completed">Completed</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" data-loading="Saving" data-success="Added">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Task Modal -->
    <div class="modal fade" id="edit-task-modal" tabindex="-1" aria-labelledby="edit-task-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 1rem; border: none;">
                <form id="edit-task-form" action="{{ route('my-tasks.update') }}" method="POST" enctype="multipart/form-data" data-ajax-form>
                    @method('PUT')
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold" id="edit-task-title">Edit Task</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="edit-id" name="id">

                        <div class="mb-3">
                            <label for="edit-title" class="form-label">Title</label>
                            <input type="text" class="form-control" id="edit-title" name="title" maxlength="255" required>
                        </div>

                        <div class="mb-3">
                            <label for="edit-description" class="form-label">Description</label>
                            <textarea class="form-control" id="edit-description" name="description" rows="3"></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="edit-image" class="form-label">Image</label>
                            <input type="file" class="form-control" id="edit-image" name="image" accept=".jpg,.jpeg,.png,.webp">
                        </div>

                        <div class="mb-3">
                            <label for="edit-status" class="form-label">Status</label>
                            <select class="form-select" id="edit-status" name="status" required>
                                <option value="pending">Pending</option>
                                <option value="in_progress">In Progress</option>
                                <option value="completed">Completed</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" data-loading="Saving" data-success="Updated">Save</button>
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
            var table = LaravelDataTables['my-tasks-table'];
            var tableEl = document.getElementById('my-tasks-table');
            var restoreUrl = tableEl.closest('[data-restore-url]')?.getAttribute('data-restore-url') || null;
            var tasksUrl = @json(route('my-tasks.index'));
            var currentFilter = new URLSearchParams(window.location.search).get('status');
            var STATUS_LABELS = { pending: 'Pending', in_progress: 'In progress', completed: 'Completed' };

            function rowOf(id) {
                return document.getElementById('task-' + id);
            }

            // Reload the data but keep the current page, search and sort.
            function reloadTable(callback) {
                table.ajax.reload(function() {
                    // Deleting the last row of a page: step back one page.
                    if (table.rows({ page: 'current' }).count() === 0 && table.page() > 0) {
                        table.one('draw', function() { if (callback) callback(); });
                        table.page('previous').draw('page');
                        return;
                    }
                    if (callback) callback();
                }, false);
            }

            // Saving: fields at .55 opacity and read-only; the modal can't be closed meanwhile.
            function setFormBusy(form, busy) {
                form.classList.toggle('is-busy', busy);
                form.querySelectorAll('input:not([type="hidden"]), textarea, select').forEach(function(field) {
                    if (field.tagName === 'SELECT' || field.type === 'file') {
                        field.disabled = busy;
                    } else {
                        field.readOnly = busy;
                    }
                });
                form.querySelectorAll('[data-bs-dismiss="modal"]').forEach(function(button) {
                    button.disabled = busy;
                });
            }

            $('#add-task-modal, #edit-task-modal').on('hide.bs.modal', function(e) {
                if (this.querySelector('form.is-busy')) e.preventDefault();
            });

            // Errors: restore the button; validation errors go under the fields (no popup).
            function saveFailed(form, validator, button, xhr) {
                IBMP.button.reset(button);
                setFormBusy(form, false);

                var json = xhr.responseJSON || {};
                var message = json.message || 'Something went wrong.';

                if (xhr.status === 422 && json.errors) {
                    var fieldErrors = {};
                    var otherErrors = [];

                    Object.keys(json.errors).forEach(function(name) {
                        var field = form.elements[name];
                        if (field && field.type !== 'hidden') {
                            fieldErrors[name] = json.errors[name][0];
                        } else {
                            otherErrors.push(json.errors[name][0]);
                        }
                    });

                    if (Object.keys(fieldErrors).length) validator.showErrors(fieldErrors);
                    if (!otherErrors.length) return;
                    message = otherErrors.join(' ');
                }

                Swal.fire({ icon: 'error', title: 'Error', text: message });
            }

            function validateOptions(submitHandler) {
                return {
                    rules: {
                        title: { required: true, maxlength: 255 },
                        status: { required: true }
                    },
                    messages: {
                        title: { required: 'Please enter title' },
                        status: { required: 'Please select status' }
                    },
                    errorElement: 'div',
                    errorClass: 'text-danger small',
                    highlight: function(element) { $(element).addClass('is-invalid'); },
                    unhighlight: function(element) { $(element).removeClass('is-invalid'); },
                    errorPlacement: function(error, element) { error.insertAfter(element); },
                    submitHandler: submitHandler
                };
            }

            function submitButton(form) {
                return form.querySelector('[type="submit"]');
            }

            /* ---------- Add: "Ripple and +1" ---------- */
            var addForm = document.getElementById('add-task-form');

            $('#add-task-modal').on('show.bs.modal', function() {
                addForm.reset();
                $(addForm).validate().resetForm();
                $(addForm).find('.is-invalid').removeClass('is-invalid');
            });

            $('#add-task-modal').on('hidden.bs.modal', function() {
                IBMP.button.reset(submitButton(addForm));
            });

            // A new row outside the current page/sort: jump to the newest tasks and highlight it.
            function showTask(id, status) {
                if (currentFilter && currentFilter !== status) {
                    window.location.href = tasksUrl;
                    return;
                }
                table.one('draw', function() {
                    var tr = rowOf(id);
                    if (tr) IBMP.row.ripple(tr);
                });
                table.search('').order([0, 'desc']).page('first').draw();
            }

            var addValidator = $(addForm).validate(validateOptions(function(form) {
                var button = submitButton(form);
                var data = new FormData(form); // read before the fields are disabled

                IBMP.button.loading(button);
                setFormBusy(form, true);

                $.ajax({
                    url: form.action,
                    method: 'POST',
                    data: data,
                    processData: false,
                    contentType: false
                }).done(function(response) {
                    IBMP.button.success(button, function() {
                        setFormBusy(form, false);
                        $('#add-task-modal').modal('hide');

                        reloadTable(function() {
                            IBMP.counts.apply(response.counts);
                            var tr = rowOf(response.id);

                            if (tr) {
                                IBMP.row.ripple(tr);
                                IBMP.toast('Task added');
                            } else {
                                IBMP.toast('Task added', {
                                    action: { text: 'View', onClick: function() { showTask(response.id, response.status); } }
                                });
                            }
                        });
                    });
                }).fail(function(xhr) {
                    saveFailed(form, addValidator, button, xhr);
                });
            }));

            /* ---------- Edit: "Inline morph" ---------- */
            var editForm = document.getElementById('edit-task-form');
            var editingId = null;
            var editSaved = false;

            // Columns whose text may change (by DataTables column name).
            var MORPH_COLUMNS = ['title:name', 'description:name', 'user.name:name'];

            function snapshotRow(tr) {
                var cells = {};
                MORPH_COLUMNS.forEach(function(selector) {
                    var index = table.column(selector).index('visible');
                    if (index != null && tr.cells[index]) cells[selector] = tr.cells[index].textContent.trim();
                });
                return { cells: cells };
            }

            function animateEdit(tr, before, response) {
                MORPH_COLUMNS.forEach(function(selector) {
                    var index = table.column(selector).index('visible');
                    var td = index != null ? tr.cells[index] : null;
                    if (td && selector in before.cells && td.textContent.trim() !== before.cells[selector]) {
                        IBMP.row.morphText(td, before.cells[selector]);
                    }
                });

                if (response.old_status !== response.status) {
                    var dot = tr.querySelector('.status-dot');
                    var label = tr.querySelector('.status-label');
                    if (dot) {
                        dot.className = 'status-dot status-' + response.old_status;
                        void dot.offsetWidth; // start from the old colour so it transitions
                        dot.className = 'status-dot status-' + response.status;
                    }
                    if (label) IBMP.row.morphText(label, STATUS_LABELS[response.old_status] || '');
                }

                IBMP.row.sweep(tr);
            }

            function focusEditButton(id) {
                var button = rowOf(id)?.querySelector('.btn-edit-task');
                if (button) button.focus();
            }

            $('#my-tasks-table').on('click', '.btn-edit-task', function() {
                var $button = $(this);

                editingId = $button.data('id');
                editSaved = false;
                $(editForm).validate().resetForm();
                $(editForm).find('.is-invalid').removeClass('is-invalid');
                $('#edit-id').val($button.data('id'));
                $('#edit-title').val($button.data('title'));
                $('#edit-description').val($button.data('description'));
                $('#edit-status').val($button.data('status'));
                $('#edit-image').val('');
                $('#edit-task-modal').modal('show');
            });

            $('#edit-task-modal').on('hidden.bs.modal', function() {
                IBMP.button.reset(submitButton(editForm));
                if (!editSaved) focusEditButton(editingId); // cancelled: back to the row
            });

            var editValidator = $(editForm).validate(validateOptions(function(form) {
                var button = submitButton(form);
                var data = new FormData(form);
                var tr = rowOf(form.elements.id.value);
                var before = tr ? snapshotRow(tr) : null;

                IBMP.button.loading(button);
                setFormBusy(form, true);

                $.ajax({
                    url: form.action,
                    method: 'POST',
                    data: data,
                    processData: false,
                    contentType: false
                }).done(function(response) {
                    IBMP.button.success(button, function() {
                        setFormBusy(form, false);
                        editSaved = true;
                        $('#edit-task-modal').modal('hide');

                        reloadTable(function() {
                            IBMP.counts.apply(response.counts);
                            var row = rowOf(response.id);

                            if (row && before) {
                                animateEdit(row, before, response);
                                IBMP.announce('Task updated');
                                focusEditButton(response.id);
                            } else {
                                // e.g. the new status no longer matches the current filter
                                IBMP.toast('Task updated');
                            }
                        });
                    });
                }).fail(function(xhr) {
                    saveFailed(form, editValidator, button, xhr);
                });
            }));

            /* ---------- Delete: inline confirm + paper fold + undo ---------- */
            $('#my-tasks-table').on('click', '.btn-delete-task', function() {
                openDeleteConfirm(this);
            });

            function openDeleteConfirm(deleteButton) {
                var tr = deleteButton.closest('tr');
                var cell = deleteButton.closest('td');
                var group = deleteButton.closest('.btn-group');
                var id = deleteButton.getAttribute('data-id');
                var url = deleteButton.getAttribute('data-url');

                if (tr.classList.contains('ibmp-row-warn')) return;

                tr.classList.add('ibmp-row-warn');
                group.hidden = true;

                var pill = document.createElement('div');
                pill.className = 'ibmp-confirm';
                pill.setAttribute('role', 'group');
                pill.setAttribute('aria-label', 'Delete task #' + id + '?');
                pill.innerHTML = '<span>Delete this task?</span>'
                    + '<button type="button" class="ibmp-confirm-delete">Delete</button>'
                    + '<button type="button" class="ibmp-confirm-keep">Keep</button>';
                cell.appendChild(pill);

                var confirmButton = pill.querySelector('.ibmp-confirm-delete');
                var keepButton = pill.querySelector('.ibmp-confirm-keep');

                function cancel() {
                    pill.remove();
                    group.hidden = false;
                    tr.classList.remove('ibmp-row-warn');
                    deleteButton.focus();
                }

                keepButton.addEventListener('click', cancel);
                pill.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape' && !confirmButton.disabled) {
                        e.preventDefault();
                        cancel();
                    }
                });

                confirmButton.addEventListener('click', function(e) {
                    var viaKeyboard = e.detail === 0; // Enter/Space, not a mouse click
                    confirmButton.disabled = true;
                    keepButton.disabled = true;
                    confirmButton.setAttribute('aria-busy', 'true');

                    var spinner = IBMP.timing(function() {
                        confirmButton.innerHTML = '<span class="ibmp-spin" aria-hidden="true"></span>Deleting';
                        IBMP.announce('Deleting…');
                    });

                    $.ajax({ url: url, method: 'DELETE' }).done(function(response) {
                        spinner.done(function() {
                            IBMP.row.fold(tr, function() {
                                IBMP.counts.apply(response.counts);
                                reloadTable(function() {
                                    showUndoToast(response.id, viaKeyboard);
                                });
                            });
                        });
                    }).fail(function() {
                        spinner.done(function() {
                            cancel();
                            Swal.fire({ icon: 'error', title: 'Error', text: 'Something went wrong.' });
                        });
                    });
                });

                keepButton.focus();
            }

            function focusTable() {
                tableEl.setAttribute('tabindex', '-1');
                tableEl.focus();
            }

            function showUndoToast(id, focusUndo) {
                IBMP.toast('#' + id + ' deleted', {
                    duration: 5000,
                    progress: true,
                    focusAction: focusUndo,
                    action: restoreUrl ? { text: 'Undo', onClick: function() { undoDelete(id); } } : null,
                    onClose: function(info) {
                        if (info.hadFocus && document.activeElement === document.body) focusTable();
                    }
                });
            }

            function undoDelete(id) {
                $.ajax({
                    url: restoreUrl.replace('__ID__', id),
                    method: 'POST'
                }).done(function(response) {
                    reloadTable(function() {
                        IBMP.counts.apply(response.counts);
                        var tr = rowOf(response.id);

                        if (tr) {
                            IBMP.row.restored(tr);
                            var button = tr.querySelector('.btn-delete-task, .btn-edit-task');
                            var active = document.activeElement;
                            if (button && (!active || active === document.body || active === tableEl)) button.focus();
                        }
                        IBMP.toast('#' + response.id + ' restored');
                    });
                }).fail(function() {
                    Swal.fire({ icon: 'error', title: 'Error', text: 'The task could not be restored.' });
                });
            }
        });
    </script>
@endsection
