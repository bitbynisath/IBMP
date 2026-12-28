<?php

namespace App\DataTables;

use App\Models\LicenceApplication;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;

class LicenceApplicationDataTable
{
    public function __construct(protected HtmlBuilder $builder) {}

    /**
     * @param  QueryBuilder<LicenceApplication>  $query
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $user = auth()->user();
        $canUpdate = $user?->can('update licence applications') ?? false;
        $canDelete = $user?->can('delete licence applications') ?? false;

        return (new EloquentDataTable($query))
            ->addColumn('officer_name', fn (LicenceApplication $application) => $application->officer->full_name ?? '—')
            ->addColumn('actions', function (LicenceApplication $application) use ($canUpdate, $canDelete) {
                $actions = '<div class="btn-group btn-group-sm" role="group">';

                if ($canUpdate) {
                    $actions .= '<button type="button" class="btn btn-outline-primary btn-edit-licence-application"'
                        .' data-id="'.$application->id.'"'
                        .' data-status="'.e($application->status).'"'
                        .' data-licence-type="'.e($application->licence_type).'"'
                        .' data-licence-number="'.e($application->licence_number).'"'
                        .' title="Edit"><i class="ti ti-pencil"></i></button>';
                }

                if ($canDelete) {
                    $actions .= '<button type="button" class="btn btn-outline-danger btn-delete-licence-application"'
                        .' data-url="'.e(route('licence-applications.destroy', $application)).'"'
                        .' title="Delete"><i class="ti ti-trash"></i></button>';
                }

                return $actions.'</div>';
            })
            ->rawColumns(['actions']);
    }

    /**
     * @return QueryBuilder<LicenceApplication>
     */
    public function query(LicenceApplication $model): QueryBuilder
    {
        return $model->newQuery()
            ->with(['officer'])
            ->select('licence_applications.*');
    }

    public function ajax(): JsonResponse
    {
        return $this->dataTable($this->query(new LicenceApplication))->toJson();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder
            ->setTableId('licence-applications-table')
            ->addTableClass('table-hover align-middle w-100')
            ->columns($this->getColumns())
            ->minifiedAjax(route('licence-applications.data'));
    }

    /**
     * @return array<int, Column>
     */
    public function getColumns(): array
    {
        return [
            Column::make('id')->title('ID'),
            Column::make('licence_type')->title('Licence Type'),
            Column::make('officer_name')->name('officer.full_name')->title('Licence Officer')->orderable(false),
            Column::make('status')->title('Status'),
            Column::make('licence_number')->title('Licence Number'),
            Column::make('submitted_at')->title('Submitted At'),
            Column::make('issued_at')->title('Issued At'),
            Column::computed('actions')
                ->title('Actions')
                ->exportable(false)
                ->printable(false)
                ->searchable(false)
                ->orderable(false)
                ->addClass('licence-application-actions'),
        ];
    }
}
