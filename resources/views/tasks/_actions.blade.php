<div class="btn-group btn-group-sm" role="group">
    @can('update tasks')
        <button type="button"
                class="btn btn-outline-primary btn-edit-task"
                data-id="{{ $task->id }}"
                data-title="{{ $task->title }}"
                data-description="{{ $task->description }}"
                data-status="{{ $task->status }}"
                title="Edit">
            <i class="ti ti-pencil"></i>
        </button>
    @endcan
    @can('delete tasks')
        <button type="button" class="btn btn-outline-danger btn-delete-task" data-url="{{ route('tasks.destroy', $task) }}" title="Delete">
            <i class="ti ti-trash"></i>
        </button>
    @endcan
</div>
