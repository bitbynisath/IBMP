<?php

namespace App\DataTables;

use App\Models\Ad;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class AdDataTable extends DataTable
{
    public function __construct(protected HtmlBuilder $builder) {}

    /**
     * @param  QueryBuilder<Ad>  $query
     */
    public function dataTable($query): EloquentDataTable
    {
        $user = auth()->user();

        $canUpdate = $user?->can('update ads') ?? false;
        $canDelete = $user?->can('delete ads') ?? false;

        return (new EloquentDataTable($query))

            ->addIndexColumn()

            ->addColumn('creative_version', function (Ad $ad) {
                $version = $ad->creativeVersion;

                return $version ? ($version->creative?->title ?? '—').' – v'.$version->version_no : '—';
            })

            ->editColumn('ad_ref', fn (Ad $ad) =>
                $ad->ad_ref ?? '—'
            )

            ->editColumn('launched_at', fn (Ad $ad) =>
                $ad->launched_at?->format('d M Y, h:i A') ?? '—'
            )

            ->addColumn('status_badge', function (Ad $ad) {
                return match ($ad->status) {
                    'Active' =>
                        '<span class="badge text-bg-success">Active</span>',

                    'Paused' =>
                        '<span class="badge text-bg-warning">Paused</span>',

                    'Stopped' =>
                        '<span class="badge text-bg-danger">Stopped</span>',

                    default =>
                        '<span class="badge text-bg-secondary">'.e($ad->status).'</span>',
                };
            })

            ->addColumn('actions', function (Ad $ad) use ($canUpdate, $canDelete) {

            if (! $canUpdate && ! $canDelete) {
                return '';
            }

            $actions = '<div class="btn-group btn-group-sm" role="group">';

            if ($canUpdate) {
                $actions .= '<button type="button"
                    class="btn btn-outline-primary btn-edit-ad"
                    data-id="' . $ad->id . '"
                    data-creative-version-id="' . e($ad->creative_version_id) . '"
                    data-type="' . e($ad->type) . '"
                    data-platform="' . e($ad->platform) . '"
                    data-ad-ref="' . e($ad->ad_ref) . '"
                    data-status="' . e($ad->status) . '"
                    title="Edit">
                    <i class="ti ti-pencil"></i>
                </button>';
            }

            if ($canDelete) {
                $actions .= '<button type="button"
                    class="btn btn-outline-danger btn-delete-ad"
                    data-url="' . e(route('ads.destroy', $ad)) . '"
                    title="Delete">
                    <i class="ti ti-trash"></i>
                </button>';
            }

            return $actions . '</div>';
        })

            ->rawColumns(['status_badge', 'actions']);
    }

    public function query(Ad $model)
    {
        return $model->newQuery()
            ->with(['creativeVersion.creative', 'launcher'])
            ->select('ads.*')
            ->latest();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('ads-table')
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

            Column::computed('creative_version')
                ->name('creativeVersion.creative.title')
                ->title('Creative Version'),

            Column::make('type')->title('Type'),

            Column::make('platform')->title('Platform'),

            Column::make('ad_ref')->title('Ad Reference'),

            Column::make('launched_at')->title('Launched On')->searchable(false),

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
