<?php

namespace App\DataTables;

use App\Models\Organization;
use App\Services\DataScope;
use Illuminate\Contracts\View\View;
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
    public function dataTable($query): EloquentDataTable
    {
        $user = auth()->user();
        $canUpdate = $user?->can('update organizations') ?? false;
        $canDeactivate = $user?->can('deactivate organizations') ?? false;
        $canReactivate = $user?->can('reactivate organizations') ?? false;

        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->addColumn('image_thumb', function (Organization $organization): string {
                if ($organization->image_url) {
                    return '<img src="'.e($organization->image_url).'" alt="'.e($organization->name).'" class="rounded object-fit-cover" style="width: 36px; height: 36px;">';
                }

                return '<span class="d-inline-flex align-items-center justify-content-center rounded bg-light text-muted" style="width: 36px; height: 36px;"><i class="ti ti-building"></i></span>';
            })
            ->addColumn('org_type_badge', function (Organization $organization): string {
                return match ($organization->org_type) {
                    'group' => '<span class="badge text-bg-primary">Group</span>',
                    default => '<span class="badge text-bg-info">Company</span>',
                };
            })
            ->addColumn('parent_name', fn (Organization $organization): string => $organization->parent?->name ?? '—')
            ->addColumn('status_badge', function (Organization $organization): string {
                return match ($organization->status) {
                    'active' => '<span class="badge text-bg-success">Active</span>',
                    default => '<span class="badge text-bg-secondary">Inactive</span>',
                };
            })
            ->addColumn('actions', function (Organization $organization) use ($canUpdate, $canDeactivate, $canReactivate): string {
                $actions = '<div class="btn-group btn-group-sm" role="group">';

                if ($canUpdate) {
                    $actions .= '<button type="button" class="btn btn-outline-primary btn-edit-organization"'
                        .' data-id="'.$organization->id.'"'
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

    public function query(Organization $model)
    {
        $query = $model->newQuery()
            ->with('parent')
            ->select('organizations.*');

        $this->dataScope->applyToOrganizations($query, auth()->user());

        $status = request('status');
        if (in_array($status, ['active', 'inactive'], true)) {
            $query->where('organizations.status', $status);
        }

        return $query->latest();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('organizations-table')
            ->addTableClass('table-hover align-middle w-100')
            ->columns($this->getColumns())
            ->minifiedAjax('', 'data.status = $("#filter-status").val();')
            ->parameters([
                'responsive' => true,
                'processing' => true,
                'serverSide' => true,
                'pageLength' => 25,
            ]);
    }

    /**
     * @param  array<string, mixed>|\Closure(): array<string, mixed>  $data
     */
    public function render(string $view, array|\Closure $data = []): View|JsonResponse
    {
        if (request()->ajax()) {
            return $this->dataTable($this->query(new Organization))->toJson();
        }

        return view($view, [
            'dataTable' => $this->html(),
            ...value($data),
        ]);
    }

    protected function builder(): HtmlBuilder
    {
        return $this->builder;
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
            Column::computed('org_type_badge')->name('org_type')->title('Type')->orderable(false)->searchable(false),
            Column::computed('parent_name')->name('parent.name')->title('Parent')->orderable(false)->searchable(false),
            Column::make('currency_code')->title('Currency'),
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
