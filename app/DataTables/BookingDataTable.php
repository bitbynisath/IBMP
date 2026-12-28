<?php

namespace App\DataTables;

use App\Models\Booking;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;

class BookingDataTable
{
    public function __construct(protected HtmlBuilder $builder) {}

    /**
     * @param  QueryBuilder<Booking>  $query
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $user = auth()->user();
        $canUpdate = $user?->can('update bookings') ?? false;
        $canDelete = $user?->can('delete bookings') ?? false;

        return (new EloquentDataTable($query))
            ->addColumn('customer_name', fn (Booking $booking) => $booking->customer->full_name ?? '—')
            ->addColumn('branch_name', fn (Booking $booking) => $booking->branch->name ?? '—')
            ->addColumn('staff_name', fn (Booking $booking) => $booking->staff->full_name ?? '—')
            ->addColumn('service_item_name', fn (Booking $booking) => $booking->serviceItem->item_name ?? '—')
            ->addColumn('actions', function (Booking $booking) use ($canUpdate, $canDelete) {
                $actions = '<div class="btn-group btn-group-sm" role="group">';

                if ($canUpdate) {
                    $actions .= '<button type="button" class="btn btn-outline-primary btn-edit-booking"'
                        .' data-id="'.$booking->id.'"'
                        .' data-status="'.e($booking->status).'"'
                        .' data-appointment-date="'.e($booking->appointment_date?->format('Y-m-d')).'"'
                        .' data-appointment-time="'.e($booking->appointment_time).'"'
                        .' title="Edit"><i class="ti ti-pencil"></i></button>';
                }

                if ($canDelete) {
                    $actions .= '<button type="button" class="btn btn-outline-danger btn-delete-booking"'
                        .' data-url="'.e(route('bookings.destroy', $booking)).'"'
                        .' title="Delete"><i class="ti ti-trash"></i></button>';
                }

                return $actions.'</div>';
            })
            ->rawColumns(['actions']);
    }

    /**
     * @return QueryBuilder<Booking>
     */
    public function query(Booking $model): QueryBuilder
    {
        return $model->newQuery()
            ->with(['customer', 'branch', 'staff', 'serviceItem'])
            ->select('bookings.*');
    }

    public function ajax(): JsonResponse
    {
        return $this->dataTable($this->query(new Booking))->toJson();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder
            ->setTableId('bookings-table')
            ->addTableClass('table-hover align-middle w-100')
            ->columns($this->getColumns())
            ->minifiedAjax(route('bookings.data'));
    }

    /**
     * @return array<int, Column>
     */
    public function getColumns(): array
    {
        return [
            Column::make('id')->title('ID'),
            Column::make('customer_name')->name('customer.full_name')->title('Customer')->orderable(false),
            Column::make('branch_name')->name('branch.name')->title('Branch')->orderable(false),
            Column::make('staff_name')->name('staff.full_name')->title('Staff')->orderable(false),
            Column::make('service_item_name')->name('serviceItem.item_name')->title('Service Item')->orderable(false),
            Column::make('appointment_date')->title('Appointment Date'),
            Column::make('appointment_time')->title('Appointment Time'),
            Column::make('status')->title('Status'),
            Column::computed('actions')
                ->title('Actions')
                ->exportable(false)
                ->printable(false)
                ->searchable(false)
                ->orderable(false)
                ->addClass('booking-actions'),
        ];
    }
}
