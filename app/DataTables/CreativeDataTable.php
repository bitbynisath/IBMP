<?php

namespace App\DataTables;

use App\Models\Creative;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;

class CreativeDataTable
{
    public function __construct(protected HtmlBuilder $builder) {}

    /**
     * @param  QueryBuilder<Creative>  $query
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $user = auth()->user();
        $canUpdate = $user?->can('update creatives') ?? false;
        $canDelete = $user?->can('delete creatives') ?? false;

        return (new EloquentDataTable($query))
            ->addColumn('campaign', fn (Creative $creative) => $creative->campaign->name ?? '—')
            ->addColumn('phase', fn (Creative $creative) => $creative->campaignPhase->phase_type ?? '—')
            ->addColumn('creator', fn (Creative $creative) => $creative->creator->name ?? '—')
            ->editColumn('created_at', fn (Creative $creative) => $creative->created_at?->format('d M Y'))
            ->addColumn('status_badge', function (Creative $creative) {
                $class = match ($creative->status) {
                    'Approved' => 'text-bg-success',
                    'Submitted' => 'text-bg-info',
                    'In Progress' => 'text-bg-primary',
                    'Changes Requested' => 'text-bg-warning',
                    'Archived' => 'text-bg-dark',
                    default => 'text-bg-secondary',
                };

                return '<span class="badge rounded-pill '.$class.'">'.e($creative->status).'</span>';
            })
            ->addColumn('actions', function (Creative $creative) use ($canUpdate, $canDelete) {
                $actions = '<div class="btn-group btn-group-sm" role="group">';

                if ($canUpdate) {
                    $actions .= '<button type="button" class="btn btn-outline-primary btn-edit-creative"'
                        .' data-id="'.$creative->id.'"'
                        .' data-title="'.e($creative->title).'"'
                        .' data-campaign-id="'.e($creative->campaign_id).'"'
                        .' data-campaign-phase-id="'.e($creative->campaign_phase_id).'"'
                        .' data-type="'.e($creative->type).'"'
                        .' data-status="'.e($creative->status).'"'
                        .' title="Edit"><i class="ti ti-pencil"></i></button>';
                }

                if ($canDelete) {
                    $actions .= '<button type="button" class="btn btn-outline-danger btn-delete-creative"'
                        .' data-url="'.e(route('creatives.destroy', $creative)).'"'
                        .' title="Delete"><i class="ti ti-trash"></i></button>';
                }

                return $actions.'</div>';
            })
            ->rawColumns(['status_badge', 'actions']);
    }

    /**
     * @return QueryBuilder<Creative>
     */
    public function query(Creative $model): QueryBuilder
    {
        return $model->newQuery()
            ->with(['campaign', 'campaignPhase', 'creator'])
            ->select('creatives.*');
    }

    public function ajax(): JsonResponse
    {
        return $this->dataTable($this->query(new Creative))->toJson();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder
            ->setTableId('creatives-table')
            ->addTableClass('table-hover align-middle w-100')
            ->columns($this->getColumns())
            ->minifiedAjax(route('creatives.data'));
    }

    /**
     * @return array<int, Column>
     */
    public function getColumns(): array
    {
        return [
            Column::make('title')->title('Title'),
            Column::make('type')->title('Type'),
            Column::make('campaign')->name('campaign.name')->title('Campaign')->orderable(false),
            Column::make('phase')->name('campaignPhase.phase_type')->title('Phase')->orderable(false),
            Column::make('creator')->name('creator.name')->title('Created By')->orderable(false),
            Column::make('created_at')->title('Created On')->searchable(false),
            Column::make('status_badge')->name('status')->title('Status')->orderable(false)->searchable(false),
            Column::computed('actions')
                ->title('Actions')
                ->exportable(false)
                ->printable(false)
                ->searchable(false)
                ->orderable(false),
        ];
    }
}
