<?php

namespace App\DataTables;

use App\Models\CampaignAudience;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;

class CampaignAudienceDataTable
{
    public function __construct(protected HtmlBuilder $builder) {}

    /**
     * @param  QueryBuilder<CampaignAudience>  $query
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $user = auth()->user();
        $canUpdate = $user?->can('update campaign audiences') ?? false;
        $canDelete = $user?->can('delete campaign audiences') ?? false;

        return (new EloquentDataTable($query))
            ->addColumn('campaign', fn (CampaignAudience $campaignAudience) => $campaignAudience->campaign->name ?? '—')
            ->editColumn('eligibility', fn (CampaignAudience $campaignAudience) => $campaignAudience->eligibility ?? '—')
            ->addColumn('age_range', function (CampaignAudience $campaignAudience) {
                if ($campaignAudience->age_min === null && $campaignAudience->age_max === null) {
                    return 'All Ages';
                }

                return ($campaignAudience->age_min ?? 'Any').' – '.($campaignAudience->age_max ?? 'Any');
            })
            ->addColumn('type_badge', function (CampaignAudience $campaignAudience) {
                $class = match ($campaignAudience->type) {
                    'Primary' => 'text-bg-primary',
                    'Secondary' => 'text-bg-info',
                    default => 'text-bg-secondary',
                };

                return '<span class="badge rounded-pill '.$class.'">'.e($campaignAudience->type).'</span>';
            })
            ->addColumn('actions', function (CampaignAudience $campaignAudience) use ($canUpdate, $canDelete) {
                $actions = '<div class="btn-group btn-group-sm" role="group">';

                if ($canUpdate) {
                    $actions .= '<button type="button" class="btn btn-outline-primary btn-edit-audience"'
                        .' data-id="'.$campaignAudience->id.'"'
                        .' data-description="'.e($campaignAudience->description).'"'
                        .' data-campaign-id="'.e($campaignAudience->campaign_id).'"'
                        .' data-type="'.e($campaignAudience->type).'"'
                        .' data-eligibility="'.e($campaignAudience->eligibility).'"'
                        .' data-age-min="'.e($campaignAudience->age_min).'"'
                        .' data-age-max="'.e($campaignAudience->age_max).'"'
                        .' title="Edit"><i class="ti ti-pencil"></i></button>';
                }

                if ($canDelete) {
                    $actions .= '<button type="button" class="btn btn-outline-danger btn-delete-audience"'
                        .' data-url="'.e(route('campaign-audiences.destroy', $campaignAudience)).'"'
                        .' title="Delete"><i class="ti ti-trash"></i></button>';
                }

                return $actions.'</div>';
            })
            ->rawColumns(['type_badge', 'actions']);
    }

    /**
     * @return QueryBuilder<CampaignAudience>
     */
    public function query(CampaignAudience $model): QueryBuilder
    {
        return $model->newQuery()
            ->with('campaign')
            ->select('campaign_audiences.*');
    }

    public function ajax(): JsonResponse
    {
        return $this->dataTable($this->query(new CampaignAudience))->toJson();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder
            ->setTableId('campaign-audiences-table')
            ->addTableClass('table-hover align-middle w-100')
            ->columns($this->getColumns())
            ->minifiedAjax(route('campaign-audiences.data'));
    }

    /**
     * @return array<int, Column>
     */
    public function getColumns(): array
    {
        return [
            Column::make('description')->title('Description'),
            Column::make('campaign')->name('campaign.name')->title('Campaign')->orderable(false),
            Column::make('type_badge')->name('type')->title('Type')->orderable(false)->searchable(false),
            Column::make('eligibility')->title('Eligibility'),
            Column::make('age_range')->title('Age Range')->orderable(false)->searchable(false),
            Column::computed('actions')
                ->title('Actions')
                ->exportable(false)
                ->printable(false)
                ->searchable(false)
                ->orderable(false),
        ];
    }
}
