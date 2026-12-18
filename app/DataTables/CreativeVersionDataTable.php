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
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $user = auth()->user();

        $canUpdate = $user?->can('update creative versions') ?? false;
        $canDelete = $user?->can('delete creative versions') ?? false;

        return (new EloquentDataTable($query))

            ->addColumn('creative', function (CreativeVersion $version) {
                return $version->creative?->title ?? '—';
            })

            ->editColumn('version_no', function (CreativeVersion $version) {
                return 'v'.$version->version_no;
            })

            ->addColumn('submitter', function (CreativeVersion $version) {
                return $version->submitter?->name ?? '—';
            })

            ->editColumn('submitted_at', function (CreativeVersion $version) {
                return $version->submitted_at?->format('d M Y, h:i A') ?? '—';
            })

            ->addColumn('status_badge', function (CreativeVersion $version) {
                return $version->submitted_at
                    ? '<span class="badge rounded-pill text-bg-success">Submitted</span>'
                    : '<span class="badge rounded-pill text-bg-secondary">Not Submitted</span>';
            })

            ->addColumn('actions', function (CreativeVersion $version) use ($canUpdate, $canDelete) {
                $data = ' data-id="'.$version->id.'"'
                    .' data-creative-id="'.e($version->creative_id).'"'
                    .' data-creative="'.e($version->creative?->title ?? '').'"'
                    .' data-version-no="'.e($version->version_no).'"'
                    .' data-submitter="'.e($version->submitter?->name ?? '').'"'
                    .' data-submitted-at="'.e($version->submitted_at?->format('Y-m-d\TH:i')).'"'
                    .' data-submitted-at-label="'.e($version->submitted_at?->format('d M Y, h:i A')).'"';

                $buttons = '<div class="btn-group btn-group-sm" role="group">';

                $buttons .= '<button type="button" class="btn btn-outline-secondary btn-view-version"'
                    .$data
                    .' title="View"><i class="ti ti-eye"></i></button>';

                if ($canUpdate) {
                    $buttons .= '<button type="button" class="btn btn-outline-primary btn-edit-version"'
                        .$data
                        .' title="Edit"><i class="ti ti-pencil"></i></button>';
                }

                if ($canDelete) {
                    $buttons .= '<button type="button" class="btn btn-outline-danger btn-delete-version"'
                        .' data-url="'.e(route('creative-versions.destroy', $version)).'"'
                        .' title="Delete"><i class="ti ti-trash"></i></button>';
                }

                return $buttons.'</div>';
            })

            ->rawColumns(['status_badge', 'actions'])
            ->setRowId('id');
    }

    public function query(CreativeVersion $model): QueryBuilder
    {
        return $model->newQuery()
            ->with(['creative', 'submitter'])
            ->select('creative_versions.*');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('creative-versions-table')
            ->addTableClass('table-hover align-middle w-100')
            ->columns($this->getColumns())
            ->minifiedAjax();
    }

    public function getColumns(): array
    {
        return [
            Column::make('creative')
                ->name('creative.title')
                ->title('Creative')
                ->orderable(false),

            Column::make('version_no')
                ->title('Version'),

            Column::make('submitter')
                ->name('submitter.name')
                ->title('Submitted By')
                ->orderable(false),

            Column::make('submitted_at')
                ->title('Submitted On')
                ->searchable(false),

            Column::make('status_badge')
                ->title('Status')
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
        return 'CreativeVersions_'.date('YmdHis');
    }
}
