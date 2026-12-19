<?php

namespace App\DataTables;

use App\Models\CampaignAudience;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class CampaignAudienceDataTable extends DataTable
{
    public function __construct(protected HtmlBuilder $builder) {}

    /**
     * @param  QueryBuilder<CampaignAudience>  $query
     */
    public function dataTable($query): EloquentDataTable
    {
        $user = auth()->user();

        $canUpdate = $user?->can('update campaign audiences') ?? false;
        $canDelete = $user?->can('delete campaign audiences') ?? false;

        return (new EloquentDataTable($query))

            ->addIndexColumn()

            ->addColumn('campaign', fn (CampaignAudience $campaignAudience) =>
                $campaignAudience->campaign?->name ?? '—'
            )

            ->editColumn('eligibility', fn (CampaignAudience $campaignAudience) =>
                $campaignAudience->eligibility ?? '—'
            )

            ->addColumn('age_range', function (CampaignAudience $campaignAudience) {
                if ($campaignAudience->age_min === null && $campaignAudience->age_max === null) {
                    return 'All Ages';
                }

                return ($campaignAudience->age_min ?? 'Any').' – '.($campaignAudience->age_max ?? 'Any');
            })

            ->addColumn('type_badge', function (CampaignAudience $campaignAudience) {
                return match ($campaignAudience->type) {
                    'Primary' =>
                        '<span class="badge text-bg-primary">Primary</span>',

                    'Secondary' =>
                        '<span class="badge text-bg-info">Secondary</span>',

                    default =>
                        '<span class="badge text-bg-secondary">'.e($campaignAudience->type).'</span>',
                };
            })

            ->addColumn('actions', function (CampaignAudience $campaignAudience) use ($canUpdate, $canDelete) {

            if (! $canUpdate && ! $canDelete) {
                return '';
            }

            $actions = '<div class="btn-group btn-group-sm" role="group">';

            if ($canUpdate) {
                $actions .= '<button type="button"
                    class="btn btn-outline-primary btn-edit-audience"
                    data-id="' . $campaignAudience->id . '"
                    data-description="' . e($campaignAudience->description) . '"
                    data-campaign-id="' . e($campaignAudience->campaign_id) . '"
                    data-type="' . e($campaignAudience->type) . '"
                    data-eligibility="' . e($campaignAudience->eligibility) . '"
                    data-age-min="' . e($campaignAudience->age_min) . '"
                    data-age-max="' . e($campaignAudience->age_max) . '"
                    title="Edit">
                    <i class="ti ti-pencil"></i>
                </button>';
            }

            if ($canDelete) {
                $actions .= '<button type="button"
                    class="btn btn-outline-danger btn-delete-audience"
                    data-url="' . e(route('campaign-audiences.destroy', $campaignAudience)) . '"
                    title="Delete">
                    <i class="ti ti-trash"></i>
                </button>';
            }

            return $actions . '</div>';
        })

            ->rawColumns(['type_badge', 'actions']);
    }

    public function query(CampaignAudience $model)
    {
        return $model->newQuery()
            ->with('campaign')
            ->select('campaign_audiences.*')
            ->latest();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('campaign-audiences-table')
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

            Column::make('description')->title('Description'),

            Column::computed('campaign')
                ->name('campaign.name')
                ->title('Campaign'),

            Column::computed('type_badge')
                ->name('type')
                ->title('Type')
                ->orderable(false)
                ->searchable(false),

            Column::make('eligibility')->title('Eligibility'),

            Column::computed('age_range')
                ->title('Age Range')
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
