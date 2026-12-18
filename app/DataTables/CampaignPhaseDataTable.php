<?php

namespace App\DataTables;

use App\Models\CampaignPhase;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;

class CampaignPhaseDataTable
{
    public function __construct(protected HtmlBuilder $builder) {}

    /**
     * @param  QueryBuilder<CampaignPhase>  $query
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $user = auth()->user();
        $canUpdate = $user?->can('update campaign phases') ?? false;
        $canDelete = $user?->can('delete campaign phases') ?? false;

        return (new EloquentDataTable($query))
            ->addColumn('campaign', fn (CampaignPhase $campaignPhase) => $campaignPhase->campaign->name ?? '—')
            ->editColumn('start_date', fn (CampaignPhase $campaignPhase) => $campaignPhase->start_date?->format('d M Y'))
            ->editColumn('end_date', fn (CampaignPhase $campaignPhase) => $campaignPhase->end_date?->format('d M Y'))
            ->editColumn('budget', fn (CampaignPhase $campaignPhase) => $campaignPhase->budget !== null ? number_format((float) $campaignPhase->budget, 2) : '—')
            ->editColumn('target_leads', fn (CampaignPhase $campaignPhase) => $campaignPhase->target_leads ?? '—')
            ->addColumn('phase_badge', function (CampaignPhase $campaignPhase) {
                $class = match ($campaignPhase->phase_type) {
                    'Teaser' => 'text-bg-info',
                    'Launch' => 'text-bg-success',
                    'Sustain' => 'text-bg-primary',
                    'Retargeting' => 'text-bg-warning',
                    'Last Call' => 'text-bg-danger',
                    default => 'text-bg-secondary',
                };

                return '<span class="badge rounded-pill '.$class.'">'.e($campaignPhase->phase_type).'</span>';
            })
            ->addColumn('actions', function (CampaignPhase $campaignPhase) use ($canUpdate, $canDelete) {
                $actions = '<div class="btn-group btn-group-sm" role="group">';

                if ($canUpdate) {
                    $actions .= '<button type="button" class="btn btn-outline-primary btn-edit-phase"'
                        .' data-id="'.$campaignPhase->id.'"'
                        .' data-campaign-id="'.e($campaignPhase->campaign_id).'"'
                        .' data-phase-type="'.e($campaignPhase->phase_type).'"'
                        .' data-start-date="'.e($campaignPhase->start_date?->format('Y-m-d')).'"'
                        .' data-end-date="'.e($campaignPhase->end_date?->format('Y-m-d')).'"'
                        .' data-budget="'.e($campaignPhase->budget).'"'
                        .' data-target-leads="'.e($campaignPhase->target_leads).'"'
                        .' title="Edit"><i class="ti ti-pencil"></i></button>';
                }

                if ($canDelete) {
                    $actions .= '<button type="button" class="btn btn-outline-danger btn-delete-phase"'
                        .' data-url="'.e(route('campaign-phases.destroy', $campaignPhase)).'"'
                        .' title="Delete"><i class="ti ti-trash"></i></button>';
                }

                return $actions.'</div>';
            })
            ->rawColumns(['phase_badge', 'actions']);
    }

    /**
     * @return QueryBuilder<CampaignPhase>
     */
    public function query(CampaignPhase $model): QueryBuilder
    {
        return $model->newQuery()
            ->with('campaign')
            ->select('campaign_phases.*');
    }

    public function ajax(): JsonResponse
    {
        return $this->dataTable($this->query(new CampaignPhase))->toJson();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder
            ->setTableId('campaign-phases-table')
            ->addTableClass('table-hover align-middle w-100')
            ->columns($this->getColumns())
            ->minifiedAjax(route('campaign-phases.data'));
    }

    /**
     * @return array<int, Column>
     */
    public function getColumns(): array
    {
        return [
            Column::make('campaign')->name('campaign.name')->title('Campaign')->orderable(false),
            Column::make('phase_badge')->name('phase_type')->title('Phase')->orderable(false)->searchable(false),
            Column::make('start_date')->title('Start Date'),
            Column::make('end_date')->title('End Date'),
            Column::make('budget')->title('Budget'),
            Column::make('target_leads')->title('Target Leads'),
            Column::computed('actions')
                ->title('Actions')
                ->exportable(false)
                ->printable(false)
                ->searchable(false)
                ->orderable(false),
        ];
    }
}
