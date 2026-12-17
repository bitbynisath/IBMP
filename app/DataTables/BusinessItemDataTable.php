<?php

namespace App\DataTables;

use App\Models\BusinessItem;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;

class BusinessItemDataTable
{
    public function __construct(protected HtmlBuilder $builder) {}

    /**
     * Prepare Business Item DataTable.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $canUpdate = Gate::allows('update business items');
        $canDelete = Gate::allows('delete business items');

        return (new EloquentDataTable($query))

            ->addColumn('item_type', function (BusinessItem $item) {
                return e($item->itemType?->name ?? '-');
            })

            ->addColumn('business_unit', function (BusinessItem $item) {
                return e($item->businessUnit?->name ?? '-');
            })

            ->addColumn('branch', function (BusinessItem $item) {
                return e($item->branch?->name ?? '-');
            })

            ->addColumn('status_badge', function (BusinessItem $item) {
                $status = ucfirst(str_replace('_', ' ', $item->status));

                return '<span class="badge rounded-pill text-bg-secondary">'
                    . e($status) .
                    '</span>';
            })

            ->addColumn('actions', function (BusinessItem $item) use (
                $canUpdate,
                $canDelete
            ) {
                $actions = '<div class="btn-group btn-group-sm">';

                if ($canUpdate) {
                    $actions .= '<a href="' . e(route('business-items.edit', $item)) . '"'
                        . ' class="btn btn-outline-primary" title="Edit">'
                        . '<i class="ti ti-pencil"></i></a>';
                }

                if ($canDelete) {
                    $actions .= '<button type="button"'
                        . ' class="btn btn-outline-danger btn-delete-business-item"'
                        . ' data-url="' . e(route('business-items.destroy', $item)) . '"'
                        . ' title="Delete">'
                        . '<i class="ti ti-trash"></i></button>';
                }

                return $actions . '</div>';
            })

            ->rawColumns(['status_badge', 'actions']);
    }

    /**
     * Get Business Item query.
     */
    public function query(BusinessItem $model): QueryBuilder
    {
        return $model->newQuery()
            ->with(['itemType', 'businessUnit', 'branch'])
            ->select('business_items.*');
    }

    /**
     * Return AJAX DataTable response.
     */
    public function ajax(): JsonResponse
    {
        return $this->dataTable(
            $this->query(new BusinessItem)
        )->toJson();
    }

    /**
     * Configure DataTable HTML.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder
            ->setTableId('business-items-table')
            ->addTableClass('table-hover align-middle w-100')
            ->columns($this->getColumns())
            ->minifiedAjax(route('business-items.data'));
    }

    /**
     * Define DataTable columns.
     */
    public function getColumns(): array
    {
        return [
            Column::make('id')
                ->title('ID'),

            Column::make('item_code')
                ->title('Item Code'),

            Column::make('name')
                ->title('Name'),

            Column::computed('item_type')
                ->title('Type')
                ->orderable(false)
                ->searchable(false),

            Column::computed('business_unit')
                ->title('Business Unit')
                ->orderable(false)
                ->searchable(false),

            Column::computed('branch')
                ->title('Branch')
                ->orderable(false)
                ->searchable(false),

            Column::make('regular_price')
                ->title('Price'),

            Column::make('status_badge')
                ->name('status')
                ->title('Status')
                ->orderable(false)
                ->searchable(false),

            Column::computed('actions')
                ->title('Actions')
                ->exportable(false)
                ->printable(false)
                ->searchable(false)
                ->orderable(false),
        ];
    }
}
