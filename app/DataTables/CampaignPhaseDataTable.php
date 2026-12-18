<?php

namespace App\DataTables;

use App\Models\CampaignPhase;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class CampaignPhaseDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $user = auth()->user();

        $canUpdate = $user?->can('update campaign phases') ?? false;
        $canDelete = $user?->can('delete campaign phases') ?? false;

        return (new EloquentDataTable($query))

            ->addColumn('campaign', function (CampaignPhase $phase) {
                return $phase->campaign?->name ?? '—';
            })

            ->editColumn('start_date', function (CampaignPhase $phase) {
                return $phase->start_date?->format('d M Y');
            })

            ->editColumn('end_date', function (CampaignPhase $phase) {
                return $phase->end_date?->format('d M Y');
            })

            ->editColumn('budget', function (CampaignPhase $phase) {
                return $phase->budget !== null
                    ? number_format((float) $phase->budget, 2)
                    : '—';
            })

            ->editColumn('target_leads', function (CampaignPhase $phase) {
                return $phase->target_leads ?? '—';
            })

            ->addColumn('phase_badge', function (CampaignPhase $phase) {
                $class = match ($phase->phase_type) {
                    'Teaser' => 'text-bg-info',
                    'Launch' => 'text-bg-success',
                    'Sustain' => 'text-bg-primary',
                    'Retargeting' => 'text-bg-warning',
                    'Last Call' => 'text-bg-danger',
                    default => 'text-bg-secondary',
                };

                return '<span class="badge rounded-pill '.$class.'">'.e($phase->phase_type).'</span>';
            })

            ->addColumn('actions', function (CampaignPhase $phase) use ($canUpdate, $canDelete) {
                $data = ' data-id="'.$phase->id.'"'
                    .' data-campaign-id="'.e($phase->campaign_id).'"'
                    .' data-campaign="'.e($phase->campaign?->name ?? '').'"'
                    .' data-phase-type="'.e($phase->phase_type).'"'
                    .' data-start-date="'.e($phase->start_date?->format('Y-m-d')).'"'
                    .' data-end-date="'.e($phase->end_date?->format('Y-m-d')).'"'
                    .' data-start-date-label="'.e($phase->start_date?->format('d M Y')).'"'
                    .' data-end-date-label="'.e($phase->end_date?->format('d M Y')).'"'
                    .' data-budget="'.e($phase->budget).'"'
                    .' data-target-leads="'.e($phase->target_leads).'"';

                $buttons = '<div class="btn-group btn-group-sm" role="group">';

                $buttons .= '<button type="button" class="btn btn-outline-secondary btn-view-phase"'
                    .$data
                    .' title="View"><i class="ti ti-eye"></i></button>';

                if ($canUpdate) {
                    $buttons .= '<button type="button" class="btn btn-outline-primary btn-edit-phase"'
                        .$data
                        .' title="Edit"><i class="ti ti-pencil"></i></button>';
                }

                if ($canDelete) {
                    $buttons .= '<button type="button" class="btn btn-outline-danger btn-delete-phase"'
                        .' data-url="'.e(route('campaign-phases.destroy', $phase)).'"'
                        .' title="Delete"><i class="ti ti-trash"></i></button>';
                }

                return $buttons.'</div>';
            })

            ->rawColumns(['phase_badge', 'actions'])
            ->setRowId('id');
    }

    public function query(CampaignPhase $model): QueryBuilder
    {
        return $model->newQuery()
            ->with('campaign')
            ->select('campaign_phases.*');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('campaign-phases-table')
            ->addTableClass('table-hover align-middle w-100')
            ->columns($this->getColumns())
            ->minifiedAjax();
    }

    public function getColumns(): array
    {
        return [
            Column::make('campaign')
                ->name('campaign.name')
                ->title('Campaign')
                ->orderable(false),

            Column::make('phase_badge')
                ->name('phase_type')
                ->title('Phase')
                ->orderable(false)
                ->searchable(false),

            Column::make('start_date')
                ->title('Start Date'),

            Column::make('end_date')
                ->title('End Date'),

            Column::make('budget')
                ->title('Budget'),

            Column::make('target_leads')
                ->title('Target Leads'),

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
        return 'CampaignPhases_'.date('YmdHis');
    }
}
