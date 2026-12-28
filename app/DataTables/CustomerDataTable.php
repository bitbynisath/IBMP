<?php

namespace App\DataTables;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;

class CustomerDataTable
{
    public function __construct(protected HtmlBuilder $builder) {}

    /**
     * @param  QueryBuilder<Customer>  $query
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $user = auth()->user();
        $canUpdate = $user?->can('update customers') ?? false;
        $canDelete = $user?->can('delete customers') ?? false;

        return (new EloquentDataTable($query))
            ->addColumn('actions', function (Customer $customer) use ($canUpdate, $canDelete) {
                $actions = '<div class="btn-group btn-group-sm" role="group">';

                if ($canUpdate) {
                    $actions .= '<button type="button" class="btn btn-outline-primary btn-edit-customer"'
                        .' data-id="'.$customer->id.'"'
                        .' data-full-name="'.e($customer->full_name).'"'
                        .' data-phone="'.e($customer->phone).'"'
                        .' data-email="'.e($customer->email).'"'
                        .' title="Edit"><i class="ti ti-pencil"></i></button>';
                }

                if ($canDelete) {
                    $actions .= '<button type="button" class="btn btn-outline-danger btn-delete-customer"'
                        .' data-url="'.e(route('customers.destroy', $customer)).'"'
                        .' title="Delete"><i class="ti ti-trash"></i></button>';
                }

                return $actions.'</div>';
            })
            ->rawColumns(['actions']);
    }

    /**
     * @return QueryBuilder<Customer>
     */
    public function query(Customer $model): QueryBuilder
    {
        return $model->newQuery()
            ->select('customers.*');
    }

    public function ajax(): JsonResponse
    {
        return $this->dataTable($this->query(new Customer))->toJson();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder
            ->setTableId('customers-table')
            ->addTableClass('table-hover align-middle w-100')
            ->columns($this->getColumns())
            ->minifiedAjax(route('customers.data'));
    }

    /**
     * @return array<int, Column>
     */
    public function getColumns(): array
    {
        return [
            Column::make('id')->title('ID'),
            Column::make('full_name')->title('Full Name'),
            Column::make('phone')->title('Phone'),
            Column::make('email')->title('Email'),
            Column::computed('actions')
                ->title('Actions')
                ->exportable(false)
                ->printable(false)
                ->searchable(false)
                ->orderable(false)
                ->addClass('customer-actions'),
        ];
    }
}
