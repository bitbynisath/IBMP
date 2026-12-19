<?php

namespace App\DataTables;

use App\Models\CreativeVersion;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class CreativeVersionDataTable extends DataTable
{
    public function __construct(protected HtmlBuilder $builder) {}

    /**
     * @param  QueryBuilder<CreativeVersion>  $query
     */
    public function dataTable($query): EloquentDataTable
    {
        $user = auth()->user();

        $canUpdate = $user?->can('update creative versions') ?? false;
        $canDelete = $user?->can('delete creative versions') ?? false;

        return (new EloquentDataTable($query))

            ->addIndexColumn()

            ->addColumn('creative', fn (CreativeVersion $creativeVersion) =>
                $creativeVersion->creative?->title ?? '—'
            )

            ->editColumn('version_no', fn (CreativeVersion $creativeVersion) =>
                'v'.$creativeVersion->version_no
            )

            ->addColumn('submitter', fn (CreativeVersion $creativeVersion) =>
                $creativeVersion->submitter?->name ?? '—'
            )

            ->editColumn('submitted_at', fn (CreativeVersion $creativeVersion) =>
                $creativeVersion->submitted_at?->format('d M Y, h:i A') ?? '—'
            )

            ->addColumn('status_badge', function (CreativeVersion $creativeVersion) {
                return $creativeVersion->submitted_at
                    ? '<span class="badge text-bg-success">Submitted</span>'
                    : '<span class="badge text-bg-secondary">Not Submitted</span>';
            })

            ->addColumn('actions', function (CreativeVersion $creativeVersion) use ($canUpdate, $canDelete) {

            if (! $canUpdate && ! $canDelete) {
                return '';
            }

            $actions = '<div class="btn-group btn-group-sm" role="group">';

            if ($canUpdate) {
                $actions .= '<button type="button"
                    class="btn btn-outline-primary btn-edit-version"
                    data-id="' . $creativeVersion->id . '"
                    data-creative-id="' . e($creativeVersion->creative_id) . '"
                    data-version-no="' . e($creativeVersion->version_no) . '"
                    data-submitted-at="' . e($creativeVersion->submitted_at?->format('Y-m-d\TH:i')) . '"
                    title="Edit">
                    <i class="ti ti-pencil"></i>
                </button>';
            }

            if ($canDelete) {
                $actions .= '<button type="button"
                    class="btn btn-outline-danger btn-delete-version"
                    data-url="' . e(route('creative-versions.destroy', $creativeVersion)) . '"
                    title="Delete">
                    <i class="ti ti-trash"></i>
                </button>';
            }

            return $actions . '</div>';
        })

            ->rawColumns(['status_badge', 'actions']);
    }

    public function query(CreativeVersion $model)
    {
        return $model->newQuery()
            ->with(['creative', 'submitter'])
            ->select('creative_versions.*')
            ->latest();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('creative-versions-table')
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

            Column::computed('creative')
                ->name('creative.title')
                ->title('Creative'),

            Column::make('version_no')->title('Version'),

            Column::computed('submitter')
                ->name('submitter.name')
                ->title('Submitted By'),

            Column::make('submitted_at')->title('Submitted On')->searchable(false),

            Column::computed('status_badge')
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
