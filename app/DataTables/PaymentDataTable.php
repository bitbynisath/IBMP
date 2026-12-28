<?php

namespace App\DataTables;

use App\Models\Payment;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;

class PaymentDataTable
{
    public function __construct(protected HtmlBuilder $builder) {}

    /**
     * @param  QueryBuilder<Payment>  $query
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $user = auth()->user();
        $canUpdate = $user?->can('update payments') ?? false;
        $canDelete = $user?->can('delete payments') ?? false;

        return (new EloquentDataTable($query))
            ->addColumn('customer_name', fn (Payment $payment) => $payment->customer->full_name ?? '—')
            ->addColumn('actions', function (Payment $payment) use ($canUpdate, $canDelete) {
                $actions = '<div class="btn-group btn-group-sm" role="group">';

                if ($canUpdate) {
                    $actions .= '<button type="button" class="btn btn-outline-primary btn-edit-payment"'
                        .' data-id="'.$payment->id.'"'
                        .' data-payment-type="'.e($payment->payment_type).'"'
                        .' data-payment-status="'.e($payment->payment_status).'"'
                        .' data-amount="'.e($payment->amount).'"'
                        .' title="Edit"><i class="ti ti-pencil"></i></button>';
                }

                if ($canDelete) {
                    $actions .= '<button type="button" class="btn btn-outline-danger btn-delete-payment"'
                        .' data-url="'.e(route('payments.destroy', $payment)).'"'
                        .' title="Delete"><i class="ti ti-trash"></i></button>';
                }

                return $actions.'</div>';
            })
            ->rawColumns(['actions']);
    }

    /**
     * @return QueryBuilder<Payment>
     */
    public function query(Payment $model): QueryBuilder
    {
        return $model->newQuery()
            ->with(['customer'])
            ->select('payments.*');
    }

    public function ajax(): JsonResponse
    {
        return $this->dataTable($this->query(new Payment))->toJson();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder
            ->setTableId('payments-table')
            ->addTableClass('table-hover align-middle w-100')
            ->columns($this->getColumns())
            ->minifiedAjax(route('payments.data'));
    }

    /**
     * @return array<int, Column>
     */
    public function getColumns(): array
    {
        return [
            Column::make('id')->title('ID'),
            Column::make('customer_name')->name('customer.full_name')->title('Customer')->orderable(false),
            Column::make('amount')->title('Amount'),
            Column::make('payment_type')->title('Payment Type'),
            Column::make('payment_status')->title('Payment Status'),
            Column::make('created_at')->title('Created At'),
            Column::computed('actions')
                ->title('Actions')
                ->exportable(false)
                ->printable(false)
                ->searchable(false)
                ->orderable(false)
                ->addClass('payment-actions'),
        ];
    }
}
