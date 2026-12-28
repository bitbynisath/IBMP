<?php

namespace App\DataTables;

use App\Models\Consultation;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;

class ConsultationDataTable
{
    public function __construct(protected HtmlBuilder $builder) {}

    /**
     * @param  QueryBuilder<Consultation>  $query
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $user = auth()->user();
        $canUpdate = $user?->can('update consultations') ?? false;
        $canDelete = $user?->can('delete consultations') ?? false;

        return (new EloquentDataTable($query))
            ->addColumn('customer_name', fn (Consultation $consultation) => $consultation->customer->full_name ?? '—')
            ->addColumn('branch_name', fn (Consultation $consultation) => $consultation->branch->name ?? '—')
            ->addColumn('staff_name', fn (Consultation $consultation) => $consultation->staff->full_name ?? '—')
            ->addColumn('consultation_type_name', fn (Consultation $consultation) => $consultation->type->name ?? '—')
            ->addColumn('actions', function (Consultation $consultation) use ($canUpdate, $canDelete) {
                $actions = '<div class="btn-group btn-group-sm" role="group">';

                if ($canUpdate) {
                    $actions .= '<button type="button" class="btn btn-outline-primary btn-edit-consultation"'
                        .' data-id="'.$consultation->id.'"'
                        .' data-status="'.e($consultation->status).'"'
                        .' data-consultation-date="'.e($consultation->consultation_date?->format('Y-m-d')).'"'
                        .' title="Edit"><i class="ti ti-pencil"></i></button>';
                }

                if ($canDelete) {
                    $actions .= '<button type="button" class="btn btn-outline-danger btn-delete-consultation"'
                        .' data-url="'.e(route('consultations.destroy', $consultation)).'"'
                        .' title="Delete"><i class="ti ti-trash"></i></button>';
                }

                return $actions.'</div>';
            })
            ->rawColumns(['actions']);
    }

    /**
     * @return QueryBuilder<Consultation>
     */
    public function query(Consultation $model): QueryBuilder
    {
        return $model->newQuery()
            ->with(['customer', 'branch', 'staff', 'type'])
            ->select('consultations.*');
    }

    public function ajax(): JsonResponse
    {
        return $this->dataTable($this->query(new Consultation))->toJson();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder
            ->setTableId('consultations-table')
            ->addTableClass('table-hover align-middle w-100')
            ->columns($this->getColumns())
            ->minifiedAjax(route('consultations.data'));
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
            Column::make('consultation_type_name')->name('type.name')->title('Consultation Type')->orderable(false),
            Column::make('consultation_date')->title('Consultation Date'),
            Column::make('status')->title('Status'),
            Column::make('follow_up_date')->title('Follow-up Date'),
            Column::computed('actions')
                ->title('Actions')
                ->exportable(false)
                ->printable(false)
                ->searchable(false)
                ->orderable(false)
                ->addClass('consultation-actions'),
        ];
    }
}
