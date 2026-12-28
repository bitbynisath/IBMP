<?php

namespace App\DataTables;

use App\Models\ServiceItem;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;

class ServiceItemDataTable
{
    public function __construct(protected HtmlBuilder $builder) {}

    /**
     * @param  QueryBuilder<ServiceItem>  $query
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $user = auth()->user();
        $canUpdate = $user?->can('update service items') ?? false;
        $canDelete = $user?->can('delete service items') ?? false;

        return (new EloquentDataTable($query))
            ->addColumn('actions', function (ServiceItem $serviceItem) use ($canUpdate, $canDelete) {
                $actions = '<div class="btn-group btn-group-sm" role="group">';

                if ($canUpdate) {
                    $actions .= '<button type="button" class="btn btn-outline-primary btn-edit-service-item"'
                        .' data-id="'.$serviceItem->id.'"'
                        .' data-item-name="'.e($serviceItem->item_name).'"'
                        .' data-item-type="'.e($serviceItem->item_type).'"'
                        .' data-price="'.e($serviceItem->price).'"'
                        .' data-total-sessions="'.e($serviceItem->total_sessions).'"'
                        .' data-is-active="'.($serviceItem->is_active ? '1' : '0').'"'
                        .' title="Edit"><i class="ti ti-pencil"></i></button>';
                }

                if ($canDelete) {
                    $actions .= '<button type="button" class="btn btn-outline-danger btn-delete-service-item"'
                        .' data-url="'.e(route('service-items.destroy', $serviceItem)).'"'
                        .' title="Delete"><i class="ti ti-trash"></i></button>';
                }

                return $actions.'</div>';
            })
            ->rawColumns(['actions']);
    }

    /**
     * @return QueryBuilder<ServiceItem>
     */
    public function query(ServiceItem $model): QueryBuilder
    {
        return $model->newQuery()
            ->select('service_items.*');
    }

    public function ajax(): JsonResponse
    {
        return $this->dataTable($this->query(new ServiceItem))->toJson();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder
            ->setTableId('service-items-table')
            ->addTableClass('table-hover align-middle w-100')
            ->columns($this->getColumns())
            ->minifiedAjax(route('service-items.data'));
    }

    /**
     * @return array<int, Column>
     */
    public function getColumns(): array
    {
        return [
            Column::make('id')->title('ID'),
            Column::make('item_name')->title('Item Name'),
            Column::make('item_type')->title('Item Type'),
            Column::make('price')->title('Price'),
            Column::make('total_sessions')->title('Total Sessions'),
            Column::make('is_active')->title('Active'),
            Column::computed('actions')
                ->title('Actions')
                ->exportable(false)
                ->printable(false)
                ->searchable(false)
                ->orderable(false)
                ->addClass('service-item-actions'),
        ];
    }
}
