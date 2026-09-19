<?php

namespace App\DataTables;

use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;

class TaskDataTable
{
    public function __construct(protected HtmlBuilder $builder)
    {
    }

    public function ajax(): JsonResponse
    {
        $query = Task::with('user')->select('tasks.*');

        return (new EloquentDataTable($query))
            ->addColumn('status_badge', function (Task $task) {
                return match ($task->status) {
                    'completed' => '<span class="badge rounded-pill text-bg-success">Completed</span>',
                    'in_progress' => '<span class="badge rounded-pill text-bg-warning">In Progress</span>',
                    default => '<span class="badge rounded-pill text-bg-secondary">Pending</span>',
                };
            })
            ->addColumn('created_by', fn (Task $task) => $task->user->name ?? '—')
            ->addColumn('actions', fn (Task $task) => view('tasks._actions', ['task' => $task])->render())
            ->rawColumns(['status_badge', 'actions'])
            ->toJson();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder
            ->setTableId('tasks-table')
            ->addTableClass('table-hover align-middle w-100')
            ->columns($this->getColumns())
            ->minifiedAjax(route('tasks.data'));
    }

    protected function getColumns(): array
    {
        return [
            Column::make('id')->title('ID'),
            Column::make('title')->title('Title'),
            Column::make('description')->title('Description'),
            Column::make('status_badge')->name('status')->title('Status')->orderable(false)->searchable(false),
            Column::make('created_by')->name('user.name')->title('Created By')->orderable(false),
            Column::computed('actions')->title('Actions'),
        ];
    }
}
