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
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $user = auth()->user();
        $canUpdate = $user?->can('update tasks') ?? false;
        $canDelete = $user?->can('delete tasks') ?? false;

        return (new EloquentDataTable($query))
            ->addColumn('status_badge', function (Task $task) {
                return match ($task->status) {
                    'completed' => '<span class="badge rounded-pill text-bg-success">Completed</span>',
                    'in_progress' => '<span class="badge rounded-pill text-bg-warning">In Progress</span>',
                    default => '<span class="badge rounded-pill text-bg-secondary">Pending</span>',
                };
            })
            ->addColumn('created_by', fn (Task $task) => $task->user->name ?? '—')
            ->addColumn('actions', function (Task $task) use ($canUpdate, $canDelete) {
                $actions = '<div class="btn-group btn-group-sm" role="group">';

                if ($canUpdate) {
                    $actions .= '<button type="button" class="btn btn-outline-primary btn-edit-task"'
                        .' data-id="'.$task->id.'"'
                        .' data-title="'.e($task->title).'"'
                        .' data-description="'.e($task->description).'"'
                        .' data-status="'.e($task->status).'"'
                        .' title="Edit"><i class="ti ti-pencil"></i></button>';
                }

                if ($canDelete) {
                    $actions .= '<button type="button" class="btn btn-outline-danger btn-delete-task"'
                        .' data-url="'.e(route('tasks.destroy', $task)).'"'
                        .' title="Delete"><i class="ti ti-trash"></i></button>';
                }

                return $actions.'</div>';
            })
            ->rawColumns(['status_badge', 'actions']);
    }

    /**
     * @return QueryBuilder<Task>
     */
    public function query(Task $model): QueryBuilder
    {
        return $model->newQuery()
            ->with('user')
            ->select('tasks.*');
    }

    public function ajax(): JsonResponse
    {
        return $this->dataTable($this->query(new Task))->toJson();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder
            ->setTableId('tasks-table')
            ->addTableClass('table-hover align-middle w-100')
            ->columns($this->getColumns())
            ->minifiedAjax(route('tasks.data'));
    }

    public function render(string $view): View|JsonResponse
    {
        if (request()->ajax()) {
            return $this->ajax();
        }

        return view($view, [
            'dataTable' => $this->html(),
        ]);
    }

    /**
     * @return array<int, Column>
     */
    public function getColumns(): array
    {
        return [
            Column::make('id')->title('ID'),
            Column::make('title')->title('Title'),
            Column::make('description')->title('Description'),
            Column::make('status_badge')->name('status')->title('Status')->orderable(false)->searchable(false),
            Column::make('created_by')->name('user.name')->title('Created By')->orderable(false),
            Column::computed('actions')
                ->title('Actions')
                ->exportable(false)
                ->printable(false)
                ->searchable(false)
                ->orderable(false)
                ->addClass('task-actions'),
        ];
    }
}
