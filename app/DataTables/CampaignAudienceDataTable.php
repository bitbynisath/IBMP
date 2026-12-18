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
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $user = auth()->user();

        $canUpdate = $user?->can('update campaign audiences') ?? false;
        $canDelete = $user?->can('delete campaign audiences') ?? false;

        return (new EloquentDataTable($query))

            ->addColumn('campaign', function (CampaignAudience $audience) {
                return $audience->campaign?->name ?? '—';
            })

            ->editColumn('eligibility', function (CampaignAudience $audience) {
                return $audience->eligibility ?? '—';
            })

            ->addColumn('age_range', function (CampaignAudience $audience) {
                if ($audience->age_min === null && $audience->age_max === null) {
                    return 'All Ages';
                }

                return ($audience->age_min ?? 'Any').' – '.($audience->age_max ?? 'Any');
            })

            ->addColumn('type_badge', function (CampaignAudience $audience) {
                $class = match ($audience->type) {
                    'Primary' => 'text-bg-primary',
                    'Secondary' => 'text-bg-info',
                    default => 'text-bg-secondary',
                };

                return '<span class="badge rounded-pill '.$class.'">'.e($audience->type).'</span>';
            })

            ->addColumn('actions', function (CampaignAudience $audience) use ($canUpdate, $canDelete) {
                $data = ' data-id="'.$audience->id.'"'
                    .' data-campaign-id="'.e($audience->campaign_id).'"'
                    .' data-campaign="'.e($audience->campaign?->name ?? '').'"'
                    .' data-type="'.e($audience->type).'"'
                    .' data-description="'.e($audience->description).'"'
                    .' data-eligibility="'.e($audience->eligibility).'"'
                    .' data-age-min="'.e($audience->age_min).'"'
                    .' data-age-max="'.e($audience->age_max).'"';

                $buttons = '<div class="btn-group btn-group-sm" role="group">';

                $buttons .= '<button type="button" class="btn btn-outline-secondary btn-view-audience"'
                    .$data
                    .' title="View"><i class="ti ti-eye"></i></button>';

                if ($canUpdate) {
                    $buttons .= '<button type="button" class="btn btn-outline-primary btn-edit-audience"'
                        .$data
                        .' title="Edit"><i class="ti ti-pencil"></i></button>';
                }

                if ($canDelete) {
                    $buttons .= '<button type="button" class="btn btn-outline-danger btn-delete-audience"'
                        .' data-url="'.e(route('campaign-audiences.destroy', $audience)).'"'
                        .' title="Delete"><i class="ti ti-trash"></i></button>';
                }

                return $buttons.'</div>';
            })

            ->rawColumns(['type_badge', 'actions'])
            ->setRowId('id');
    }

    public function query(CampaignAudience $model): QueryBuilder
    {
        return $model->newQuery()
            ->with('campaign')
            ->select('campaign_audiences.*');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('campaign-audiences-table')
            ->addTableClass('table-hover align-middle w-100')
            ->columns($this->getColumns())
            ->minifiedAjax();
    }

    public function getColumns(): array
    {
        return [
            Column::make('description')
                ->title('Description'),

            Column::make('campaign')
                ->name('campaign.name')
                ->title('Campaign')
                ->orderable(false),

            Column::make('type_badge')
                ->name('type')
                ->title('Type')
                ->orderable(false)
                ->searchable(false),

            Column::make('eligibility')
                ->title('Eligibility'),

            Column::make('age_range')
                ->title('Age Range')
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
        return 'CampaignAudiences_'.date('YmdHis');
    }
}
