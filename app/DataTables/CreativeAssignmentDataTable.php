<?php

namespace App\DataTables;

use App\Models\CreativeAssignment;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;

class CreativeAssignmentDataTable
{
    public function __construct(protected HtmlBuilder $builder) {}

    /**
     * @param  QueryBuilder<CreativeAssignment>  $query
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $user = auth()->user();
        $canUpdate = $user?->can('update creative assignments') ?? false;
        $canDelete = $user?->can('delete creative assignments') ?? false;

        return (new EloquentDataTable($query))
            ->addColumn('creative', fn (CreativeAssignment $creativeAssignment) => $creativeAssignment->creative->title ?? '—')
            ->addColumn('assignee', fn (CreativeAssignment $creativeAssignment) => $creativeAssignment->assignee->name ?? '—')
            ->editColumn('request_date', fn (CreativeAssignment $creativeAssignment) => $creativeAssignment->request_date?->format('d M Y'))
            ->editColumn('due_date', fn (CreativeAssignment $creativeAssignment) => $creativeAssignment->due_date?->format('d M Y') ?? '—')
            ->addColumn('status_badge', function (CreativeAssignment $creativeAssignment) {
                $class = match ($creativeAssignment->status) {
                    'Done' => 'text-bg-success',
                    'In Progress' => 'text-bg-primary',
                    'Pending' => 'text-bg-warning',
                    default => 'text-bg-secondary',
                };

                return '<span class="badge rounded-pill '.$class.'">'.e($creativeAssignment->status).'</span>';
            })
            ->addColumn('actions', function (CreativeAssignment $creativeAssignment) use ($canUpdate, $canDelete) {
                $actions = '<div class="btn-group btn-group-sm" role="group">';

                if ($canUpdate) {
                    $actions .= '<button type="button" class="btn btn-outline-primary btn-edit-assignment"'
                        .' data-id="'.$creativeAssignment->id.'"'
                        .' data-creative-id="'.e($creativeAssignment->creative_id).'"'
                        .' data-assignee-id="'.e($creativeAssignment->assignee_id).'"'
                        .' data-role="'.e($creativeAssignment->role).'"'
                        .' data-status="'.e($creativeAssignment->status).'"'
                        .' data-request-date="'.e($creativeAssignment->request_date?->format('Y-m-d')).'"'
                        .' data-due-date="'.e($creativeAssignment->due_date?->format('Y-m-d')).'"'
                        .' title="Edit"><i class="ti ti-pencil"></i></button>';
                }

                if ($canDelete) {
                    $actions .= '<button type="button" class="btn btn-outline-danger btn-delete-assignment"'
                        .' data-url="'.e(route('creative-assignments.destroy', $creativeAssignment)).'"'
                        .' title="Delete"><i class="ti ti-trash"></i></button>';
                }

                return $actions.'</div>';
            })
            ->rawColumns(['status_badge', 'actions']);
    }

    /**
     * @return QueryBuilder<CreativeAssignment>
     */
    public function query(CreativeAssignment $model): QueryBuilder
    {
        return $model->newQuery()
            ->with(['creative', 'assignee'])
            ->select('creative_assignments.*');
    }

    public function ajax(): JsonResponse
    {
        return $this->dataTable($this->query(new CreativeAssignment))->toJson();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder
            ->setTableId('creative-assignments-table')
            ->addTableClass('table-hover align-middle w-100')
            ->columns($this->getColumns())
            ->minifiedAjax(route('creative-assignments.data'));
    }

    /**
     * @return array<int, Column>
     */
    public function getColumns(): array
    {
        return [
            Column::make('creative')->name('creative.title')->title('Creative')->orderable(false),
            Column::make('assignee')->name('assignee.name')->title('Assignee')->orderable(false),
            Column::make('role')->title('Role'),
            Column::make('request_date')->title('Requested On'),
            Column::make('due_date')->title('Due Date'),
            Column::make('status_badge')->name('status')->title('Status')->orderable(false)->searchable(false),
            Column::computed('actions')
                ->title('Actions')
                ->exportable(false)
                ->printable(false)
                ->searchable(false)
                ->orderable(false),
        ];
    }
}
