<?php

namespace App\DataTables;

use App\Models\ConsultationType;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;

class ConsultationTypeDataTable
{
    public function __construct(protected HtmlBuilder $builder) {}

    /**
     * @param  QueryBuilder<ConsultationType>  $query
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $user = auth()->user();
        $canUpdate = $user?->can('update consultation types') ?? false;
        $canDelete = $user?->can('delete consultation types') ?? false;

        return (new EloquentDataTable($query))
            ->addColumn('active_badge', function (ConsultationType $consultationType) {
                if ($consultationType->is_active) {
                    return '<span class="badge rounded-pill text-bg-success">Active</span>';
                }

                return '<span class="badge rounded-pill text-bg-secondary">Inactive</span>';
            })
            ->addColumn('actions', function (ConsultationType $consultationType) use ($canUpdate, $canDelete) {
                $actions = '<div class="btn-group btn-group-sm" role="group">';

                if ($canUpdate) {
                    $actions .= '<button type="button" class="btn btn-outline-primary btn-edit-consultation-type"'
                        .' data-id="'.$consultationType->id.'"'
                        .' data-name="'.e($consultationType->name).'"'
                        .' data-is-active="'.($consultationType->is_active ? '1' : '0').'"'
                        .' title="Edit"><i class="ti ti-pencil"></i></button>';
                }

                if ($canDelete) {
                    $actions .= '<button type="button" class="btn btn-outline-danger btn-delete-consultation-type"'
                        .' data-url="'.e(route('consultation-types.destroy', $consultationType)).'"'
                        .' title="Delete"><i class="ti ti-trash"></i></button>';
                }

                return $actions.'</div>';
            })
            ->rawColumns(['active_badge', 'actions']);
    }

    /**
     * @return QueryBuilder<ConsultationType>
     */
    public function query(ConsultationType $model): QueryBuilder
    {
        return $model->newQuery()
            ->select('consultation_types.*');
    }

    public function ajax(): JsonResponse
    {
        return $this->dataTable($this->query(new ConsultationType))->toJson();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder
            ->setTableId('consultation-types-table')
            ->addTableClass('table-hover align-middle w-100')
            ->columns($this->getColumns())
            ->minifiedAjax(route('consultation-types.data'));
    }

    /**
     * @return array<int, Column>
     */
    public function getColumns(): array
    {
        return [
            Column::make('id')->title('ID'),
            Column::make('name')->title('Name'),
            Column::make('active_badge')->name('is_active')->title('Status')->orderable(false)->searchable(false),
            Column::computed('actions')
                ->title('Actions')
                ->exportable(false)
                ->printable(false)
                ->searchable(false)
                ->orderable(false)
                ->addClass('consultation-type-actions'),
        ];
    }
}
