<?php

namespace App\DataTables;

use App\Models\BusinessItem;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class BusinessItemDataTable extends DataTable
{
    /**
     * @param QueryBuilder<BusinessItem> $query
     */
    public function dataTable($query): EloquentDataTable
    {
        $user = auth()->user();

        $canUpdate = $user?->can('update business items') ?? false;
        $canDeactivate = $user?->can('deactivate business items') ?? false;
        $canReactivate = $user?->can('reactivate business items') ?? false;

        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->addColumn(
                'business_unit_name',
                fn (BusinessItem $item): string => $item->businessUnit?->name ?? '—'
            )
            ->addColumn(
                'branch_name',
                fn (BusinessItem $item): string => $item->branch?->name ?? '—'
            )
            ->addColumn('type_badge', function (BusinessItem $item): string {
                $label = ucfirst($item->item_type);

                return '<span class="badge text-bg-info">'.e($label).'</span>';
            })
            ->addColumn('status_badge', function (BusinessItem $item): string {
                return match ($item->status) {
                    'active' => '<span class="badge text-bg-success">Active</span>',
                    'inactive' => '<span class="badge text-bg-secondary">Inactive</span>',
                    default => '<span class="badge text-bg-warning">Draft</span>',
                };
            })
            ->addColumn(
                'actions',
                function (BusinessItem $item) use (
                    $canUpdate,
                    $canDeactivate,
                    $canReactivate
                ): string {
                    $actions = '<div class="btn-group btn-group-sm" role="group">';

                    if ($canUpdate) {
                        $actions .= '<button type="button"'
                            .' class="btn btn-outline-primary btn-edit-business-item"'
                            .' data-id="'.$item->id.'" title="Edit">'
                            .'<i class="ti ti-pencil"></i></button>';
                    }

                    if ($item->status !== 'inactive' && $canDeactivate) {
                        $actions .= '<button type="button"'
                            .' class="btn btn-outline-warning btn-deactivate-business-item"'
                            .' data-url="'.e(route('business-items.deactivate', $item)).'"'
                            .' data-name="'.e($item->name).'" title="Deactivate">'
                            .'<i class="ti ti-ban"></i></button>';
                    }

                    if ($item->status === 'inactive' && $canReactivate) {
                        $actions .= '<button type="button"'
                            .' class="btn btn-outline-success btn-reactivate-business-item"'
                            .' data-url="'.e(route('business-items.reactivate', $item)).'"'
                            .' data-name="'.e($item->name).'" title="Reactivate">'
                            .'<i class="ti ti-refresh"></i></button>';
                    }

                    return $actions.'</div>';
                }
            )
            ->rawColumns(['type_badge', 'status_badge', 'actions']);
    }

    /**
     * @return QueryBuilder<BusinessItem>
     */
    public function query(BusinessItem $model): QueryBuilder
    {
        $query = $model->newQuery()
            ->with(['businessUnit', 'branch'])
            ->select('business_items.*')
            ->whereHas('businessUnit', function ($businessUnits) {
                $businessUnits->forUser(auth()->user());
            });

        $itemType = request('item_type');

        if (in_array($itemType, ['course', 'treatment', 'service'], true)) {
            $query->where('business_items.item_type', $itemType);
        }

        $status = request('status');

        if (in_array($status, ['draft', 'active', 'inactive'], true)) {
            $query->where('business_items.status', $status);
        }

        $businessUnitId = request('business_unit_id');

        if ($businessUnitId !== null && $businessUnitId !== '') {
            $query->where('business_items.business_unit_id', (int) $businessUnitId);
        }

        $branchId = request('branch_id');

        if ($branchId !== null && $branchId !== '') {
            $query->where('business_items.branch_id', (int) $branchId);
        }

        return $query->latest();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('business-items-table')
            ->addTableClass('table-hover align-middle w-100')
            ->columns($this->getColumns())
            ->minifiedAjax('', '
                data.item_type = $("#filter-item-type").val();
                data.business_unit_id = $("#filter-business-unit").val();
                data.branch_id = $("#filter-branch").val();
                data.status = $("#filter-status").val();
            ')
            ->parameters([
                'responsive' => true,
                'processing' => true,
                'serverSide' => true,
                'pageLength' => 25,
            ]);
    }

    /**
     * @return array<int, Column>
     */
    protected function getColumns(): array
    {
        return [
            Column::make('item_code')->title('Code'),
            Column::make('name')->title('Name'),
            Column::computed('type_badge')
                ->title('Type')
                ->searchable(false)
                ->orderable(false),
            Column::computed('business_unit_name')
                ->name('businessUnit.name')
                ->title('Business Unit')
                ->searchable(false)
                ->orderable(false),
            Column::computed('branch_name')
                ->name('branch.name')
                ->title('Branch')
                ->searchable(false)
                ->orderable(false),
            Column::computed('status_badge')
                ->name('status')
                ->title('Status')
                ->searchable(false)
                ->orderable(false),
            Column::computed('actions')
                ->title('Actions')
                ->exportable(false)
                ->printable(false)
                ->searchable(false)
                ->orderable(false)
                ->addClass('text-nowrap'),
        ];
    }
}
