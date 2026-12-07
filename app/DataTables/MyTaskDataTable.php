<?php

namespace App\DataTables;

use App\Models\MyTask;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;

class MyTaskDataTable
{
    public function __construct(protected HtmlBuilder $builder) {}

    /**
     * @param  QueryBuilder<MyTask>  $query
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $user = auth()->user();
        $canUpdate = $user?->can('update tasks') ?? false;
        $canDelete = $user?->can('delete tasks') ?? false;

        return (new EloquentDataTable($query))
            // Row id + data attributes let the page find a row again after a reload.
            ->setRowId(fn (MyTask $task) => 'task-'.$task->id)
            ->setRowAttr([
                'data-task-id' => fn (MyTask $task) => $task->id,
                'data-status' => fn (MyTask $task) => $task->status,
            ])
            ->addColumn('status_badge', function (MyTask $task) {
                $status = in_array($task->status, ['pending', 'in_progress', 'completed'], true) ? $task->status : 'pending';
                $label = ['pending' => 'Pending', 'in_progress' => 'In progress', 'completed' => 'Completed'][$status];

                return '<span class="status-tag">'
                    .'<span class="status-dot status-'.$status.'" aria-hidden="true"></span>'
                    .'<span class="status-label">'.$label.'</span>'
                    .'</span>';
            })
            ->addColumn('created_by', fn (MyTask $task) => $task->user->name ?? '—')
            ->addColumn('actions', function (MyTask $task) use ($canUpdate, $canDelete) {
                $actions = '<div class="btn-group btn-group-sm" role="group">';

                if ($canUpdate) {
                    $actions .= '<button type="button" class="btn btn-outline-primary btn-edit-task"'
                        .' data-id="'.$task->id.'"'
                        .' data-title="'.e($task->title).'"'
                        .' data-description="'.e($task->description).'"'
                        .' data-status="'.e($task->status).'"'
                        .' title="Edit" aria-label="Edit task #'.$task->id.'"><i class="ti ti-pencil" aria-hidden="true"></i></button>';
                }

                if ($canDelete) {
                    $actions .= '<button type="button" class="btn btn-outline-danger btn-delete-task"'
                        .' data-id="'.$task->id.'"'
                        .' data-url="'.e(route('my-tasks.destroy', $task)).'"'
                        .' title="Delete" aria-label="Delete task #'.$task->id.'"><i class="ti ti-trash" aria-hidden="true"></i></button>';
                }

                return $actions.'</div>';
            })
            ->rawColumns(['status_badge', 'actions']);
    }

    /**
     * @return QueryBuilder<MyTask>
     */
    public function query(MyTask $model): QueryBuilder
    {
        $status = request('status');

        return $model->newQuery()
            ->with('user')
            ->select('tasks.*')
            ->when(
                in_array($status, ['pending', 'in_progress', 'completed'], true),
                fn (QueryBuilder $query) => $query->where('tasks.status', $status)
            );
    }

    public function ajax(): JsonResponse
    {
        return $this->dataTable($this->query(new MyTask))->toJson();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder
            ->setTableId('my-tasks-table')
            ->addTableClass('table-hover align-middle w-100')
            ->columns($this->getColumns())
            // No DataTables "Processing…" dots: row effects and toasts give the feedback.
            ->processing(false)
            ->minifiedAjax();
    }

    /**
     * @param  array<string, mixed>|\Closure(): array<string, mixed>  $data  extra view data (a closure is only run for the page, not AJAX)
     */
    public function render(string $view, array|\Closure $data = []): View|JsonResponse
    {
        if (request()->ajax()) {
            return $this->ajax();
        }

        return view($view, [
            'dataTable' => $this->html(),
            ...value($data),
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
