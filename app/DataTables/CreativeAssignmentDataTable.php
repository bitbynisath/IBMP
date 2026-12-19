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
    public function __construct(protected HtmlBuilder $builder) {}

    /**
     * @param  QueryBuilder<CreativeAssignment>  $query
     */
    public function dataTable($query): EloquentDataTable
    {
        $user = auth()->user();

        $canUpdate = $user?->can('update creative assignments') ?? false;
        $canDelete = $user?->can('delete creative assignments') ?? false;

        return (new EloquentDataTable($query))

            ->addIndexColumn()

            ->addColumn('creative', fn (CreativeAssignment $creativeAssignment) =>
                $creativeAssignment->creative?->title ?? '—'
            )

            ->addColumn('assignee', fn (CreativeAssignment $creativeAssignment) =>
                $creativeAssignment->assignee?->name ?? '—'
            )

            ->editColumn('request_date', fn (CreativeAssignment $creativeAssignment) =>
                $creativeAssignment->request_date?->format('d M Y')
            )

            ->editColumn('due_date', fn (CreativeAssignment $creativeAssignment) =>
                $creativeAssignment->due_date?->format('d M Y') ?? '—'
            )

            ->addColumn('status_badge', function (CreativeAssignment $creativeAssignment) {
                return match ($creativeAssignment->status) {
                    'Done' =>
                        '<span class="badge text-bg-success">Done</span>',

                    'In Progress' =>
                        '<span class="badge text-bg-primary">In Progress</span>',

                    'Pending' =>
                        '<span class="badge text-bg-warning">Pending</span>',

                    default =>
                        '<span class="badge text-bg-secondary">'.e($creativeAssignment->status).'</span>',
                };
            })

            ->addColumn('actions', function (CreativeAssignment $creativeAssignment) use ($canUpdate, $canDelete) {

            if (! $canUpdate && ! $canDelete) {
                return '';
            }

            $actions = '<div class="btn-group btn-group-sm" role="group">';

            if ($canUpdate) {
                $actions .= '<button type="button"
                    class="btn btn-outline-primary btn-edit-assignment"
                    data-id="' . $creativeAssignment->id . '"
                    data-creative-id="' . e($creativeAssignment->creative_id) . '"
                    data-assignee-id="' . e($creativeAssignment->assignee_id) . '"
                    data-role="' . e($creativeAssignment->role) . '"
                    data-status="' . e($creativeAssignment->status) . '"
                    data-request-date="' . e($creativeAssignment->request_date?->format('Y-m-d')) . '"
                    data-due-date="' . e($creativeAssignment->due_date?->format('Y-m-d')) . '"
                    title="Edit">
                    <i class="ti ti-pencil"></i>
                </button>';
            }

            if ($canDelete) {
                $actions .= '<button type="button"
                    class="btn btn-outline-danger btn-delete-assignment"
                    data-url="' . e(route('creative-assignments.destroy', $creativeAssignment)) . '"
                    title="Delete">
                    <i class="ti ti-trash"></i>
                </button>';
            }

            return $actions . '</div>';
        })

            ->rawColumns(['status_badge', 'actions']);
    }

    public function query(CreativeAssignment $model)
    {
        return $model->newQuery()
            ->with(['creative', 'assignee'])
            ->select('creative_assignments.*')
            ->latest();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('creative-assignments-table')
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

            Column::computed('creative')
                ->name('creative.title')
                ->title('Creative'),

            Column::computed('assignee')
                ->name('assignee.name')
                ->title('Assignee'),

            Column::make('role')->title('Role'),

            Column::make('request_date')->title('Requested On'),

            Column::make('due_date')->title('Due Date'),

            Column::computed('status_badge')
                ->name('status')
                ->title('Status')
                ->orderable(false)
                ->searchable(false),

            Column::computed('actions')
                ->title('Actions')
                ->exportable(false)
                ->printable(false)
                ->searchable(false)
                ->orderable(false),
        ];
    }
}
