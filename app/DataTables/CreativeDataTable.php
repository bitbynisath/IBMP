<?php

namespace App\DataTables;

use App\Models\Creative;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class CreativeDataTable extends DataTable
{
    public function __construct(protected HtmlBuilder $builder) {}

    /**
     * @param  QueryBuilder<Creative>  $query
     */
    public function dataTable($query): EloquentDataTable
    {
        $user = auth()->user();

        $canUpdate = $user?->can('update creatives') ?? false;
        $canDelete = $user?->can('delete creatives') ?? false;

        return (new EloquentDataTable($query))

            ->addIndexColumn()

            ->addColumn('campaign', fn (Creative $creative) =>
                $creative->campaign?->name ?? '—'
            )

            ->addColumn('phase', fn (Creative $creative) =>
                $creative->campaignPhase?->phase_type ?? '—'
            )

            ->addColumn('creator', fn (Creative $creative) =>
                $creative->creator?->name ?? '—'
            )

            ->editColumn('created_at', fn (Creative $creative) =>
                $creative->created_at?->format('d M Y')
            )

            ->addColumn('status_badge', function (Creative $creative) {
                return match ($creative->status) {
                    'Approved' =>
                        '<span class="badge text-bg-success">Approved</span>',

                    'Submitted' =>
                        '<span class="badge text-bg-info">Submitted</span>',

                    'In Progress' =>
                        '<span class="badge text-bg-primary">In Progress</span>',

                    'Changes Requested' =>
                        '<span class="badge text-bg-warning">Changes Requested</span>',

                    'Archived' =>
                        '<span class="badge text-bg-dark">Archived</span>',

                    default =>
                        '<span class="badge text-bg-secondary">'.e($creative->status).'</span>',
                };
            })

            ->addColumn('actions', function (Creative $creative) use ($canUpdate, $canDelete) {

            if (! $canUpdate && ! $canDelete) {
                return '';
            }

            $actions = '<div class="btn-group btn-group-sm" role="group">';

            if ($canUpdate) {
                $actions .= '<button type="button"
                    class="btn btn-outline-primary btn-edit-creative"
                    data-id="' . $creative->id . '"
                    data-title="' . e($creative->title) . '"
                    data-campaign-id="' . e($creative->campaign_id) . '"
                    data-campaign-phase-id="' . e($creative->campaign_phase_id) . '"
                    data-type="' . e($creative->type) . '"
                    data-status="' . e($creative->status) . '"
                    title="Edit">
                    <i class="ti ti-pencil"></i>
                </button>';
            }

            if ($canDelete) {
                $actions .= '<button type="button"
                    class="btn btn-outline-danger btn-delete-creative"
                    data-url="' . e(route('creatives.destroy', $creative)) . '"
                    title="Delete">
                    <i class="ti ti-trash"></i>
                </button>';
            }

            return $actions . '</div>';
        })

            ->rawColumns(['status_badge', 'actions']);
    }

    public function query(Creative $model)
    {
        return $model->newQuery()
            ->with(['campaign', 'campaignPhase', 'creator'])
            ->select('creatives.*')
            ->latest();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('creatives-table')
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

            Column::make('title')->title('Title'),

            Column::make('type')->title('Type'),

            Column::computed('campaign')
                ->name('campaign.name')
                ->title('Campaign'),

            Column::computed('phase')
                ->name('campaignPhase.phase_type')
                ->title('Phase'),

            Column::computed('creator')
                ->name('creator.name')
                ->title('Created By'),

            Column::make('created_at')->title('Created On')->searchable(false),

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
