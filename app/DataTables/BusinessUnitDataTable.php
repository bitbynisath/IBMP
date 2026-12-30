<?php

namespace App\DataTables;

use App\Models\BusinessUnit;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class BusinessUnitDataTable extends DataTable
{
    /**
     * @param  QueryBuilder<BusinessUnit>  $query
     */
    public function dataTable($query): EloquentDataTable
    {
        $user = auth()->user();
        $canUpdate = $user?->can('update business units') ?? false;
        $canDeactivate = $user?->can('deactivate business units') ?? false;
        $canReactivate = $user?->can('reactivate business units') ?? false;

        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->addColumn('image_url', fn (BusinessUnit $businessUnit): ?string => $businessUnit->image_url)
            ->addColumn('image_thumb', function (BusinessUnit $businessUnit): string {
                if ($businessUnit->image_url) {
                    return '<img src="'.e($businessUnit->image_url).'" alt="'.e($businessUnit->name).'" class="rounded object-fit-cover" style="width: 36px; height: 36px;">';
                }

                return '<span class="d-inline-flex align-items-center justify-content-center rounded bg-light text-muted" style="width: 36px; height: 36px;"><i class="ti ti-building-community"></i></span>';
            })
            ->addColumn('organization_name', fn (BusinessUnit $businessUnit): string => $businessUnit->organization?->name ?? '—')
            ->addColumn('head_name', fn (BusinessUnit $businessUnit): string => $businessUnit->head?->name ?? '—')
            ->addColumn('active_branches_count', fn (BusinessUnit $businessUnit): int => (int) ($businessUnit->active_branches_count ?? 0))
            ->addColumn('status_badge', function (BusinessUnit $businessUnit): string {
                return match ($businessUnit->status) {
                    'active' => '<span class="badge text-bg-success">Active</span>',
                    default => '<span class="badge text-bg-secondary">Inactive</span>',
                };
            })
            ->addColumn('actions', function (BusinessUnit $businessUnit) use ($canUpdate, $canDeactivate, $canReactivate): string {
                $actions = '<div class="btn-group btn-group-sm" role="group">';

                if ($canUpdate) {
                    $actions .= '<button type="button" class="btn btn-outline-primary btn-edit-business-unit"'
                        .' data-id="'.$businessUnit->id.'"'
                        .' title="Edit"><i class="ti ti-pencil"></i></button>';
                }

                if ($businessUnit->status === 'active' && $canDeactivate) {
                    $actions .= '<button type="button" class="btn btn-outline-warning btn-deactivate-business-unit"'
                        .' data-url="'.e(route('business-units.deactivate', $businessUnit)).'"'
                        .' data-name="'.e($businessUnit->name).'"'
                        .' title="Deactivate"><i class="ti ti-ban"></i></button>';
                }

                if ($businessUnit->status === 'inactive' && $canReactivate) {
                    $actions .= '<button type="button" class="btn btn-outline-success btn-reactivate-business-unit"'
                        .' data-url="'.e(route('business-units.reactivate', $businessUnit)).'"'
                        .' data-name="'.e($businessUnit->name).'"'
                        .' title="Reactivate"><i class="ti ti-refresh"></i></button>';
                }

                return $actions.'</div>';
            })
            ->rawColumns(['image_thumb', 'status_badge', 'actions']);
    }

    public function query(BusinessUnit $model)
    {
        $query = $model->newQuery()
            ->with(['organization', 'head'])
            ->withCount(['branches as active_branches_count' => fn ($q) => $q->where('status', 'active')])
            ->select('business_units.*')
            ->forUser(auth()->user());

        $status = request('status');
        if (in_array($status, ['active', 'inactive'], true)) {
            $query->where('business_units.status', $status);
        }

        $organizationId = request('organization_id');
        if ($organizationId !== null && $organizationId !== '') {
            $query->where('business_units.organization_id', (int) $organizationId);
        }

        return $query->latest();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('business-units-table')
            ->addTableClass('table-hover align-middle w-100')
            ->columns($this->getColumns())
            ->minifiedAjax('', 'data.status = $("#filter-status").val(); data.organization_id = $("#filter-organization").val();')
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
            Column::computed('image_thumb')->title('Image')->exportable(false)->printable(false)->searchable(false)->orderable(false),
            Column::make('code')->title('Code'),
            Column::make('name')->title('Name'),
            Column::computed('organization_name')->name('organization.name')->title('Organization')->orderable(false)->searchable(false),
            Column::computed('head_name')->name('head.name')->title('Head')->orderable(false)->searchable(false),
            Column::computed('active_branches_count')->title('Active Branches')->searchable(false)->orderable(false),
            Column::computed('status_badge')->name('status')->title('Status')->orderable(false)->searchable(false),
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
