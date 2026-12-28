<?php

namespace App\DataTables;

use App\Models\ServiceDelivery;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;

class ServiceDeliveryDataTable
{
    public function __construct(protected HtmlBuilder $builder) {}

    /**
     * @param  QueryBuilder<ServiceDelivery>  $query
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $user = auth()->user();
        $canUpdate = $user?->can('update service deliveries') ?? false;

        return (new EloquentDataTable($query))
            ->addColumn('customer_name', fn (ServiceDelivery $delivery) => $delivery->customer->full_name ?? '—')
            ->addColumn('service_item_name', fn (ServiceDelivery $delivery) => $delivery->serviceItem->item_name ?? '—')
            ->addColumn('actions', function (ServiceDelivery $delivery) use ($canUpdate) {
                $actions = '<div class="btn-group btn-group-sm" role="group">';

                if ($canUpdate) {
                    $actions .= '<button type="button" class="btn btn-outline-primary btn-edit-service-delivery"'
                        .' data-id="'.$delivery->id.'"'
                        .' data-status="'.e($delivery->status).'"'
                        .' title="Edit"><i class="ti ti-pencil"></i></button>';
                }

                return $actions.'</div>';
            })
            ->rawColumns(['actions']);
    }

    /**
     * @return QueryBuilder<ServiceDelivery>
     */
    public function query(ServiceDelivery $model): QueryBuilder
    {
        return $model->newQuery()
            ->with(['customer', 'serviceItem'])
            ->select('service_deliveries.*');
    }

    public function ajax(): JsonResponse
    {
        return $this->dataTable($this->query(new ServiceDelivery))->toJson();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder
            ->setTableId('service-deliveries-table')
            ->addTableClass('table-hover align-middle w-100')
            ->columns($this->getColumns())
            ->minifiedAjax(route('service-deliveries.data'));
    }

    /**
     * @return array<int, Column>
     */
    public function getColumns(): array
    {
        return [
            Column::make('id')->title('ID'),
            Column::make('customer_name')->name('customer.full_name')->title('Customer')->orderable(false),
            Column::make('service_item_name')->name('serviceItem.item_name')->title('Service Item')->orderable(false),
            Column::make('status')->title('Status'),
            Column::make('started_at')->title('Started At'),
            Column::make('completed_at')->title('Completed At'),
            Column::computed('actions')
                ->title('Actions')
                ->exportable(false)
                ->printable(false)
                ->searchable(false)
                ->orderable(false)
                ->addClass('service-delivery-actions'),
        ];
    }
}
