<?php

namespace App\DataTables;

use App\Models\AppointmentReminder;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;

class AppointmentReminderDataTable
{
    public function __construct(protected HtmlBuilder $builder) {}

    /**
     * @param  QueryBuilder<AppointmentReminder>  $query
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $user = auth()->user();
        $canUpdate = $user?->can('update appointment reminders') ?? false;
        $canDelete = $user?->can('delete appointment reminders') ?? false;

        return (new EloquentDataTable($query))
            ->addColumn('customer_name', fn (AppointmentReminder $reminder) => $reminder->customer->full_name ?? '—')
            ->addColumn('booking_reference', fn (AppointmentReminder $reminder) => $reminder->booking ? 'Booking #'.$reminder->booking->id : '—')
            ->addColumn('actions', function (AppointmentReminder $reminder) use ($canUpdate, $canDelete) {
                $actions = '<div class="btn-group btn-group-sm" role="group">';

                if ($canUpdate) {
                    $actions .= '<button type="button" class="btn btn-outline-primary btn-edit-appointment-reminder"'
                        .' data-id="'.$reminder->id.'"'
                        .' data-channel="'.e($reminder->channel).'"'
                        .' data-message="'.e($reminder->message).'"'
                        .' data-remind-at="'.e($reminder->remind_at?->format('Y-m-d\TH:i')).'"'
                        .' title="Edit"><i class="ti ti-pencil"></i></button>';
                }

                if ($canDelete) {
                    $actions .= '<button type="button" class="btn btn-outline-danger btn-delete-appointment-reminder"'
                        .' data-url="'.e(route('appointment-reminders.destroy', $reminder)).'"'
                        .' title="Delete"><i class="ti ti-trash"></i></button>';
                }

                return $actions.'</div>';
            })
            ->rawColumns(['actions']);
    }

    /**
     * @return QueryBuilder<AppointmentReminder>
     */
    public function query(AppointmentReminder $model): QueryBuilder
    {
        return $model->newQuery()
            ->with(['customer', 'booking'])
            ->select('appointment_reminders.*');
    }

    public function ajax(): JsonResponse
    {
        return $this->dataTable($this->query(new AppointmentReminder))->toJson();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder
            ->setTableId('appointment-reminders-table')
            ->addTableClass('table-hover align-middle w-100')
            ->columns($this->getColumns())
            ->minifiedAjax(route('appointment-reminders.data'));
    }

    /**
     * @return array<int, Column>
     */
    public function getColumns(): array
    {
        return [
            Column::make('id')->title('ID'),
            Column::make('customer_name')->name('customer.full_name')->title('Customer')->orderable(false),
            Column::make('booking_reference')->name('booking.id')->title('Booking')->orderable(false),
            Column::make('channel')->title('Channel'),
            Column::make('message')->title('Message'),
            Column::make('remind_at')->title('Remind At'),
            Column::make('sent_at')->title('Sent At'),
            Column::computed('actions')
                ->title('Actions')
                ->exportable(false)
                ->printable(false)
                ->searchable(false)
                ->orderable(false)
                ->addClass('appointment-reminder-actions'),
        ];
    }
}
