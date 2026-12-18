<?php

namespace App\DataTables;

use App\Models\Task;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;

class TaskDataTable
{
    public function __construct(protected HtmlBuilder $builder) {}

    /**
     * @param  QueryBuilder<Task>  $query
     */
    public function dataTable($query): EloquentDataTable
    {
        $user = auth()->user();

        $canUpdate = $user?->can('update tasks') ?? false;
        $canDelete = $user?->can('delete tasks') ?? false;

        return (new EloquentDataTable($query))

            ->addIndexColumn()

            ->addColumn('status_badge', function (Task $task) {
                return match ($task->status) {
                    'completed' =>
                        '<span class="badge text-bg-success">Completed</span>',

                    'in_progress' =>
                        '<span class="badge text-bg-warning">In Progress</span>',

                    default =>
                        '<span class="badge text-bg-secondary">Pending</span>',
                };
            })

            ->addColumn('created_by', fn (Task $task) =>
                $task->user?->name ?? '—'
            )

            ->addColumn('actions', function (Task $task) use (
                $canUpdate,
                $canDelete
            ) {

                if (! $canUpdate && ! $canDelete) {
                    return '';
                }

                $html = '<div class="btn-group btn-group-sm">';

                if ($canUpdate) {
                    $html .= '<button type="button"
                        class="btn btn-outline-primary btn-edit-task"
                        data-id="' . $task->id . '">
                        <i class="ti ti-pencil"></i>
                    </button>';
                }

                if ($canDelete) {
                    $html .= '<button type="button"
                        class="btn btn-outline-danger btn-delete-task"
                        data-url="' . e(route('tasks.destroy', $task)) . '">
                        <i class="ti ti-trash"></i>
                    </button>';
                }

                return $html . '</div>';
            })

            ->rawColumns(['status_badge', 'actions']);
    }

    public function query(Task $model)
    {
        return $model->newQuery()
            ->with('user')
            ->select('tasks.*')
            ->latest();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('tasks-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->parameters([
                'responsive' => true,
                'processing' => true,
                'serverSide' => true,
                'pageLength' => 25,
            ]);
    }

    protected function getColumns(): array
    {
        return [
            Column::make('id')->title('ID'),

            Column::make('title')->title('Title'),

            Column::make('description')->title('Description'),

            Column::computed('status_badge')
                ->name('status')
                ->title('Status')
                ->orderable(false)
                ->searchable(false),

            Column::computed('created_by')
                ->name('user.name')
                ->title('Created By'),

            Column::computed('actions')
                ->title('Actions')
                ->exportable(false)
                ->printable(false)
                ->searchable(false)
                ->orderable(false),
        ];
    }
}
