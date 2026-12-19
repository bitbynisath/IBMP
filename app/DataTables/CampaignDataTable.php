<?php

namespace App\DataTables;

use App\Models\Campaign;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class CampaignDataTable extends DataTable
{
    public function __construct(protected HtmlBuilder $builder) {}

    /**
     * @param  QueryBuilder<Campaign>  $query
     */
    public function dataTable($query): EloquentDataTable
    {
        $user = auth()->user();

        $canUpdate = $user?->can('update campaigns') ?? false;
        $canDelete = $user?->can('delete campaigns') ?? false;

        return (new EloquentDataTable($query))

            ->addIndexColumn()

            ->editColumn('platform', fn (Campaign $campaign) =>
                $campaign->platform ?? 'All Platforms'
            )

            ->editColumn('start_date', fn (Campaign $campaign) =>
                $campaign->start_date?->format('d M Y')
            )

            ->editColumn('end_date', fn (Campaign $campaign) =>
                $campaign->end_date?->format('d M Y')
            )

            ->editColumn('proposed_budget', fn (Campaign $campaign) =>
                $campaign->proposed_budget !== null ? number_format((float) $campaign->proposed_budget, 2) : '—'
            )

            ->addColumn('owner', fn (Campaign $campaign) =>
                $campaign->owner?->name ?? '—'
            )

            ->addColumn('status_badge', function (Campaign $campaign) {
                $status = e($campaign->status);

                return match ($campaign->status) {
                    'Active' =>
                        '<span class="badge text-bg-success">'.$status.'</span>',

                    'Completed' =>
                        '<span class="badge text-bg-primary">'.$status.'</span>',

                    'Closed' =>
                        '<span class="badge text-bg-dark">'.$status.'</span>',

                    'Paused' =>
                        '<span class="badge text-bg-danger">'.$status.'</span>',

                    'Planning', 'Approval Pending', 'Finance Pending' =>
                        '<span class="badge text-bg-warning">'.$status.'</span>',

                    'Approved', 'Funded', 'Ready to Launch', 'Scheduled' =>
                        '<span class="badge text-bg-info">'.$status.'</span>',

                    default =>
                        '<span class="badge text-bg-secondary">'.$status.'</span>',
                };
            })

            ->addColumn('actions', function (Campaign $campaign) use ($canUpdate, $canDelete) {

            if (! $canUpdate && ! $canDelete) {
                return '';
            }

            $actions = '<div class="btn-group btn-group-sm" role="group">';

            if ($canUpdate) {
                $actions .= '<button type="button"
                    class="btn btn-outline-primary btn-edit-campaign"
                    data-id="' . $campaign->id . '"
                    data-name="' . e($campaign->name) . '"
                    data-marketing-plan-id="' . e($campaign->marketing_plan_id) . '"
                    data-objective="' . e($campaign->objective) . '"
                    data-platform="' . e($campaign->platform) . '"
                    data-language="' . e($campaign->language) . '"
                    data-start-date="' . e($campaign->start_date?->format('Y-m-d')) . '"
                    data-end-date="' . e($campaign->end_date?->format('Y-m-d')) . '"
                    data-lead-target="' . e($campaign->lead_target) . '"
                    data-conversion-target="' . e($campaign->conversion_target) . '"
                    data-revenue-target="' . e($campaign->revenue_target) . '"
                    data-proposed-budget="' . e($campaign->proposed_budget) . '"
                    data-owner-id="' . e($campaign->owner_id) . '"
                    data-status="' . e($campaign->status) . '"
                    title="Edit">
                    <i class="ti ti-pencil"></i>
                </button>';
            }

            if ($canDelete) {
                $actions .= '<button type="button"
                    class="btn btn-outline-danger btn-delete-campaign"
                    data-url="' . e(route('campaigns.destroy', $campaign)) . '"
                    title="Delete">
                    <i class="ti ti-trash"></i>
                </button>';
            }

            return $actions . '</div>';
        })

            ->rawColumns(['status_badge', 'actions']);
    }

    public function query(Campaign $model)
    {
        return $model->newQuery()
            ->with('owner')
            ->select('campaigns.*')
            ->latest();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('campaigns-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->parameters([
                'responsive' => true,
                'processing' => true,
                'serverSide' => true,
                'pageLength' => 25,
            ]);
    }

    protected function getColumns(): array
    {
        return [
            Column::make('id')->title('ID'),

            Column::make('name')->title('Campaign Name'),

            Column::make('objective')->title('Objective'),

            Column::make('platform')->title('Platform'),

            Column::make('start_date')->title('Start Date'),

            Column::make('end_date')->title('End Date'),

            Column::make('proposed_budget')->title('Budget'),

            Column::computed('owner')
                ->name('owner.name')
                ->title('Owner'),

            Column::computed('status_badge')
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
