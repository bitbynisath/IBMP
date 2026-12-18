<?php

namespace App\DataTables;

use App\Models\Campaign;
use App\Models\MarketingPlan;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class CampaignDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $user = auth()->user();

        $canUpdate = $user?->can('update campaigns') ?? false;
        $canDelete = $user?->can('delete campaigns') ?? false;

        $marketingPlans = MarketingPlan::pluck('name', 'id');

        return (new EloquentDataTable($query))

            ->editColumn('platform', function (Campaign $campaign) {
                return $campaign->platform ?? 'All Platforms';
            })

            ->editColumn('start_date', function (Campaign $campaign) {
                return $campaign->start_date?->format('d M Y');
            })

            ->editColumn('end_date', function (Campaign $campaign) {
                return $campaign->end_date?->format('d M Y');
            })

            ->editColumn('proposed_budget', function (Campaign $campaign) {
                return $campaign->proposed_budget !== null
                    ? number_format((float) $campaign->proposed_budget, 2)
                    : '—';
            })

            ->addColumn('owner', function (Campaign $campaign) {
                return $campaign->owner?->name ?? '—';
            })

            ->addColumn('status_badge', function (Campaign $campaign) {
                $class = match ($campaign->status) {
                    'Active' => 'text-bg-success',
                    'Completed' => 'text-bg-primary',
                    'Closed' => 'text-bg-dark',
                    'Paused' => 'text-bg-danger',
                    'Planning', 'Approval Pending', 'Finance Pending' => 'text-bg-warning',
                    'Approved', 'Funded', 'Ready to Launch', 'Scheduled' => 'text-bg-info',
                    default => 'text-bg-secondary',
                };

                return '<span class="badge rounded-pill '.$class.'">'.e($campaign->status).'</span>';
            })

            ->addColumn('actions', function (Campaign $campaign) use ($canUpdate, $canDelete, $marketingPlans) {
                $data = ' data-id="'.$campaign->id.'"'
                    .' data-name="'.e($campaign->name).'"'
                    .' data-marketing-plan-id="'.e($campaign->marketing_plan_id).'"'
                    .' data-marketing-plan="'.e($marketingPlans[$campaign->marketing_plan_id] ?? '').'"'
                    .' data-objective="'.e($campaign->objective).'"'
                    .' data-platform="'.e($campaign->platform).'"'
                    .' data-language="'.e($campaign->language).'"'
                    .' data-start-date="'.e($campaign->start_date?->format('Y-m-d')).'"'
                    .' data-end-date="'.e($campaign->end_date?->format('Y-m-d')).'"'
                    .' data-start-date-label="'.e($campaign->start_date?->format('d M Y')).'"'
                    .' data-end-date-label="'.e($campaign->end_date?->format('d M Y')).'"'
                    .' data-lead-target="'.e($campaign->lead_target).'"'
                    .' data-conversion-target="'.e($campaign->conversion_target).'"'
                    .' data-revenue-target="'.e($campaign->revenue_target).'"'
                    .' data-proposed-budget="'.e($campaign->proposed_budget).'"'
                    .' data-owner-id="'.e($campaign->owner_id).'"'
                    .' data-owner="'.e($campaign->owner?->name ?? '').'"'
                    .' data-status="'.e($campaign->status).'"';

                $buttons = '<div class="btn-group btn-group-sm" role="group">';

                $buttons .= '<button type="button" class="btn btn-outline-secondary btn-view-campaign"'
                    .$data
                    .' title="View"><i class="ti ti-eye"></i></button>';

                if ($canUpdate) {
                    $buttons .= '<button type="button" class="btn btn-outline-primary btn-edit-campaign"'
                        .$data
                        .' title="Edit"><i class="ti ti-pencil"></i></button>';
                }

                if ($canDelete) {
                    $buttons .= '<button type="button" class="btn btn-outline-danger btn-delete-campaign"'
                        .' data-url="'.e(route('campaigns.destroy', $campaign)).'"'
                        .' title="Delete"><i class="ti ti-trash"></i></button>';
                }

                return $buttons.'</div>';
            })

            ->rawColumns(['status_badge', 'actions'])
            ->setRowId('id');
    }

    public function query(Campaign $model): QueryBuilder
    {
        return $model->newQuery()
            ->with('owner')
            ->select('campaigns.*');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('campaigns-table')
            ->addTableClass('table-hover align-middle w-100')
            ->columns($this->getColumns())
            ->minifiedAjax();
    }

    public function getColumns(): array
    {
        return [
            Column::make('name')
                ->title('Campaign Name'),

            Column::make('objective')
                ->title('Objective'),

            Column::make('platform')
                ->title('Platform'),

            Column::make('start_date')
                ->title('Start Date'),

            Column::make('end_date')
                ->title('End Date'),

            Column::make('proposed_budget')
                ->title('Budget'),

            Column::make('owner')
                ->name('owner.name')
                ->title('Owner')
                ->orderable(false),

            Column::make('status_badge')
                ->name('status')
                ->title('Status')
                ->orderable(false)
                ->searchable(false),

            Column::computed('actions')
                ->title('Actions')
                ->exportable(false)
                ->printable(false)
                ->orderable(false)
                ->searchable(false),
        ];
    }

    protected function filename(): string
    {
        return 'Campaigns_'.date('YmdHis');
    }
}
