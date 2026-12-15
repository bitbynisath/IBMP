<?php

namespace App\DataTables;

use App\Models\Organization;
use App\Services\DataScope;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;

class OrganizationDataTable
{
    public function __construct(
        protected HtmlBuilder $builder,
        protected DataScope $dataScope,
    ) {}

    /**
     * @param  QueryBuilder<Organization>  $query
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $user = auth()->user();
        $canUpdate = $user?->can('update organizations') ?? false;
        $canDeactivate = $user?->can('deactivate organizations') ?? false;
        $canReactivate = $user?->can('reactivate organizations') ?? false;

        return (new EloquentDataTable($query))
            ->addColumn('image_thumb', function (Organization $organization): string {
                if ($organization->image_url) {
                    return '<img src="'.e($organization->image_url).'" alt="'.e($organization->name).'" class="rounded object-fit-cover" style="width: 36px; height: 36px;">';
                }

                return '<span class="d-inline-flex align-items-center justify-content-center rounded bg-light text-muted" style="width: 36px; height: 36px;"><i class="ti ti-building"></i></span>';
            })
            ->addColumn('org_type_badge', function (Organization $organization): string {
                return match ($organization->org_type) {
                    'group' => '<span class="badge rounded-pill text-bg-primary">Group</span>',
                    default => '<span class="badge rounded-pill text-bg-info">Company</span>',
                };
            })
            ->addColumn('parent_name', fn (Organization $organization): string => $organization->parent->name ?? '—')
            ->addColumn('status_badge', function (Organization $organization): string {
                return match ($organization->status) {
                    'active' => '<span class="badge rounded-pill text-bg-success">Active</span>',
                    default => '<span class="badge rounded-pill text-bg-secondary">Inactive</span>',
                };
            })
            ->addColumn('actions', function (Organization $organization) use ($canUpdate, $canDeactivate, $canReactivate): string {
                $actions = '<div class="btn-group btn-group-sm" role="group">';

                if ($canUpdate) {
                    $actions .= '<button type="button" class="btn btn-outline-primary btn-edit-organization"'
                        .' data-id="'.$organization->id.'"'
                        .' data-code="'.e($organization->code).'"'
                        .' data-name="'.e($organization->name).'"'
                        .' data-org-type="'.e($organization->org_type).'"'
                        .' data-parent-id="'.e((string) ($organization->parent_id ?? '')).'"'
                        .' data-registration-no="'.e((string) ($organization->registration_no ?? '')).'"'
                        .' data-founded-by="'.e((string) ($organization->founded_by ?? '')).'"'
                        .' data-address="'.e((string) ($organization->address ?? '')).'"'
                        .' data-phone="'.e((string) ($organization->phone ?? '')).'"'
                        .' data-email="'.e((string) ($organization->email ?? '')).'"'
                        .' data-currency-code="'.e($organization->currency_code).'"'
                        .' data-image-url="'.e((string) ($organization->image_url ?? '')).'"'
                        .' title="Edit"><i class="ti ti-pencil"></i></button>';
                }

                if ($organization->status === 'active' && $canDeactivate) {
                    $actions .= '<button type="button" class="btn btn-outline-warning btn-deactivate-organization"'
                        .' data-url="'.e(route('organizations.deactivate', $organization)).'"'
                        .' data-name="'.e($organization->name).'"'
                        .' title="Deactivate"><i class="ti ti-ban"></i></button>';
                }

                if ($organization->status === 'inactive' && $canReactivate) {
                    $actions .= '<button type="button" class="btn btn-outline-success btn-reactivate-organization"'
                        .' data-url="'.e(route('organizations.reactivate', $organization)).'"'
                        .' data-name="'.e($organization->name).'"'
                        .' title="Reactivate"><i class="ti ti-refresh"></i></button>';
                }

                return $actions.'</div>';
            })
            ->rawColumns(['image_thumb', 'org_type_badge', 'status_badge', 'actions']);
    }

    /**
     * @return QueryBuilder<Organization>
     */
    public function query(Organization $model): QueryBuilder
    {
        $query = $model->newQuery()
            ->with('parent')
            ->select('organizations.*');

        $this->dataScope->applyToOrganizations($query, auth()->user());

        $status = request('status');
        if (in_array($status, ['active', 'inactive'], true)) {
            $query->where('organizations.status', $status);
        }

        return $query;
    }

    public function ajax(): JsonResponse
    {
        return $this->dataTable($this->query(new Organization))->toJson();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder
            ->setTableId('organizations-table')
            ->addTableClass('table-hover align-middle w-100')
            ->columns($this->getColumns())
            ->ajax([
                'url' => route('organizations.data'),
                'data' => 'function(d) { d.status = $("#filter-status").val(); }',
            ]);
    }

    /**
     * @return array<int, Column>
     */
    public function getColumns(): array
    {
        return [
            Column::computed('image_thumb')->title('Image')->exportable(false)->printable(false)->searchable(false)->orderable(false),
            Column::make('code')->title('Code'),
            Column::make('name')->title('Name'),
            Column::make('org_type_badge')->name('org_type')->title('Type')->orderable(false)->searchable(false),
            Column::make('parent_name')->name('parent.name')->title('Parent')->orderable(false)->searchable(false),
            Column::make('currency_code')->title('Currency'),
            Column::make('status_badge')->name('status')->title('Status')->orderable(false)->searchable(false),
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
