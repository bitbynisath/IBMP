<?php

namespace App\DataTables;

use App\Models\CreativeAssignment;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class CreativeAssignmentDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $user = auth()->user();

        $canUpdate = $user?->can('update creative assignments') ?? false;
        $canDelete = $user?->can('delete creative assignments') ?? false;

        return (new EloquentDataTable($query))

            ->addColumn('creative', function (CreativeAssignment $assignment) {
                return $assignment->creative?->title ?? '—';
            })

            ->addColumn('assignee', function (CreativeAssignment $assignment) {
                return $assignment->assignee?->name ?? '—';
            })

            ->editColumn('request_date', function (CreativeAssignment $assignment) {
                return $assignment->request_date?->format('d M Y');
            })

            ->editColumn('due_date', function (CreativeAssignment $assignment) {
                return $assignment->due_date?->format('d M Y') ?? '—';
            })

            ->addColumn('status_badge', function (CreativeAssignment $assignment) {
                $class = match ($assignment->status) {
                    'Done' => 'text-bg-success',
                    'In Progress' => 'text-bg-primary',
                    'Pending' => 'text-bg-warning',
                    default => 'text-bg-secondary',
                };

                return '<span class="badge rounded-pill '.$class.'">'.e($assignment->status).'</span>';
            })

            ->addColumn('actions', function (CreativeAssignment $assignment) use ($canUpdate, $canDelete) {
                $data = ' data-id="'.$assignment->id.'"'
                    .' data-creative-id="'.e($assignment->creative_id).'"'
                    .' data-creative="'.e($assignment->creative?->title ?? '').'"'
                    .' data-assignee-id="'.e($assignment->assignee_id).'"'
                    .' data-assignee="'.e($assignment->assignee?->name ?? '').'"'
                    .' data-role="'.e($assignment->role).'"'
                    .' data-request-date="'.e($assignment->request_date?->format('Y-m-d')).'"'
                    .' data-due-date="'.e($assignment->due_date?->format('Y-m-d')).'"'
                    .' data-request-date-label="'.e($assignment->request_date?->format('d M Y')).'"'
                    .' data-due-date-label="'.e($assignment->due_date?->format('d M Y')).'"'
                    .' data-status="'.e($assignment->status).'"';

                $buttons = '<div class="btn-group btn-group-sm" role="group">';

                $buttons .= '<button type="button" class="btn btn-outline-secondary btn-view-assignment"'
                    .$data
                    .' title="View"><i class="ti ti-eye"></i></button>';

                if ($canUpdate) {
                    $buttons .= '<button type="button" class="btn btn-outline-primary btn-edit-assignment"'
                        .$data
                        .' title="Edit"><i class="ti ti-pencil"></i></button>';
                }

                if ($canDelete) {
                    $buttons .= '<button type="button" class="btn btn-outline-danger btn-delete-assignment"'
                        .' data-url="'.e(route('creative-assignments.destroy', $assignment)).'"'
                        .' title="Delete"><i class="ti ti-trash"></i></button>';
                }

                return $buttons.'</div>';
            })

            ->rawColumns(['status_badge', 'actions'])
            ->setRowId('id');
    }

    public function query(CreativeAssignment $model): QueryBuilder
    {
        return $model->newQuery()
            ->with(['creative', 'assignee'])
            ->select('creative_assignments.*');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('creative-assignments-table')
            ->addTableClass('table-hover align-middle w-100')
            ->columns($this->getColumns())
            ->minifiedAjax();
    }

    public function getColumns(): array
    {
        return [
            Column::make('creative')
                ->name('creative.title')
                ->title('Creative')
                ->orderable(false),

            Column::make('assignee')
                ->name('assignee.name')
                ->title('Assignee')
                ->orderable(false),

            Column::make('role')
                ->title('Role'),

            Column::make('request_date')
                ->title('Requested On'),

            Column::make('due_date')
                ->title('Due Date'),

            Column::make('status_badge')
                ->name('status')
                ->title('Status')
                ->orderable(false)
                ->searchable(false),

            Column::computed('actions')
                ->title('Actions')
                ->exportable(false)
                ->printable(false)
                ->orderable(false)
                ->searchable(false),
        ];
    }

    protected function filename(): string
    {
        return 'CreativeAssignments_'.date('YmdHis');
    }
}
