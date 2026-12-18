<?php

namespace App\DataTables;

use App\Models\CreativeVersion;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;

class CreativeVersionDataTable
{
    public function __construct(protected HtmlBuilder $builder) {}

    /**
     * @param  QueryBuilder<CreativeVersion>  $query
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $user = auth()->user();
        $canUpdate = $user?->can('update creative versions') ?? false;
        $canDelete = $user?->can('delete creative versions') ?? false;

        return (new EloquentDataTable($query))
            ->addColumn('creative', fn (CreativeVersion $creativeVersion) => $creativeVersion->creative->title ?? '—')
            ->editColumn('version_no', fn (CreativeVersion $creativeVersion) => 'v'.$creativeVersion->version_no)
            ->addColumn('submitter', fn (CreativeVersion $creativeVersion) => $creativeVersion->submitter->name ?? '—')
            ->editColumn('submitted_at', fn (CreativeVersion $creativeVersion) => $creativeVersion->submitted_at?->format('d M Y, h:i A') ?? '—')
            ->addColumn('status_badge', function (CreativeVersion $creativeVersion) {
                return $creativeVersion->submitted_at
                    ? '<span class="badge rounded-pill text-bg-success">Submitted</span>'
                    : '<span class="badge rounded-pill text-bg-secondary">Not Submitted</span>';
            })
            ->addColumn('actions', function (CreativeVersion $creativeVersion) use ($canUpdate, $canDelete) {
                $actions = '<div class="btn-group btn-group-sm" role="group">';

                if ($canUpdate) {
                    $actions .= '<button type="button" class="btn btn-outline-primary btn-edit-version"'
                        .' data-id="'.$creativeVersion->id.'"'
                        .' data-creative-id="'.e($creativeVersion->creative_id).'"'
                        .' data-version-no="'.e($creativeVersion->version_no).'"'
                        .' data-submitted-at="'.e($creativeVersion->submitted_at?->format('Y-m-d\TH:i')).'"'
                        .' title="Edit"><i class="ti ti-pencil"></i></button>';
                }

                if ($canDelete) {
                    $actions .= '<button type="button" class="btn btn-outline-danger btn-delete-version"'
                        .' data-url="'.e(route('creative-versions.destroy', $creativeVersion)).'"'
                        .' title="Delete"><i class="ti ti-trash"></i></button>';
                }

                return $actions.'</div>';
            })
            ->rawColumns(['status_badge', 'actions']);
    }

    /**
     * @return QueryBuilder<CreativeVersion>
     */
    public function query(CreativeVersion $model): QueryBuilder
    {
        return $model->newQuery()
            ->with(['creative', 'submitter'])
            ->select('creative_versions.*');
    }

    public function ajax(): JsonResponse
    {
        return $this->dataTable($this->query(new CreativeVersion))->toJson();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder
            ->setTableId('creative-versions-table')
            ->addTableClass('table-hover align-middle w-100')
            ->columns($this->getColumns())
            ->minifiedAjax(route('creative-versions.data'));
    }

    /**
     * @return array<int, Column>
     */
    public function getColumns(): array
    {
        return [
            Column::make('creative')->name('creative.title')->title('Creative')->orderable(false),
            Column::make('version_no')->title('Version'),
            Column::make('submitter')->name('submitter.name')->title('Submitted By')->orderable(false),
            Column::make('submitted_at')->title('Submitted On')->searchable(false),
            Column::make('status_badge')->title('Status')->orderable(false)->searchable(false),
            Column::computed('actions')
                ->title('Actions')
                ->exportable(false)
                ->printable(false)
                ->searchable(false)
                ->orderable(false),
        ];
    }
}
