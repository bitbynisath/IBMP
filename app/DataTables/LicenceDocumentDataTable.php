<?php

namespace App\DataTables;

use App\Models\LicenceDocument;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;

class LicenceDocumentDataTable
{
    public function __construct(protected HtmlBuilder $builder) {}

    /**
     * @param  QueryBuilder<LicenceDocument>  $query
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $user = auth()->user();
        $canUpdate = $user?->can('update licence documents') ?? false;
        $canDelete = $user?->can('delete licence documents') ?? false;

        return (new EloquentDataTable($query))
            ->addColumn('licence_number', fn (LicenceDocument $document) => $document->licence->licence_number ?? '—')
            ->addColumn('verified_by_name', fn (LicenceDocument $document) => $document->verifiedBy->full_name ?? '—')
            ->addColumn('file', function (LicenceDocument $document) {
                if (! $document->file_url) {
                    return '—';
                }

                return '<a href="'.e($document->file_url).'" target="_blank" rel="noopener">View</a>';
            })
            ->addColumn('actions', function (LicenceDocument $document) use ($canUpdate, $canDelete) {
                $actions = '<div class="btn-group btn-group-sm" role="group">';

                if ($canUpdate) {
                    $actions .= '<button type="button" class="btn btn-outline-primary btn-edit-licence-document"'
                        .' data-id="'.$document->id.'"'
                        .' data-document-name="'.e($document->document_name).'"'
                        .' data-verification-status="'.e($document->verification_status).'"'
                        .' data-remarks="'.e($document->remarks).'"'
                        .' title="Edit"><i class="ti ti-pencil"></i></button>';
                }

                if ($canDelete) {
                    $actions .= '<button type="button" class="btn btn-outline-danger btn-delete-licence-document"'
                        .' data-url="'.e(route('licence-documents.destroy', $document)).'"'
                        .' title="Delete"><i class="ti ti-trash"></i></button>';
                }

                return $actions.'</div>';
            })
            ->rawColumns(['file', 'actions']);
    }

    /**
     * @return QueryBuilder<LicenceDocument>
     */
    public function query(LicenceDocument $model): QueryBuilder
    {
        return $model->newQuery()
            ->with(['licence', 'verifiedBy'])
            ->select('licence_documents.*');
    }

    public function ajax(): JsonResponse
    {
        return $this->dataTable($this->query(new LicenceDocument))->toJson();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder
            ->setTableId('licence-documents-table')
            ->addTableClass('table-hover align-middle w-100')
            ->columns($this->getColumns())
            ->minifiedAjax(route('licence-documents.data'));
    }

    /**
     * @return array<int, Column>
     */
    public function getColumns(): array
    {
        return [
            Column::make('id')->title('ID'),
            Column::make('licence_number')->name('licence.licence_number')->title('Licence')->orderable(false),
            Column::make('document_name')->title('Document Name'),
            Column::computed('file')->title('File')->exportable(false)->printable(false)->searchable(false)->orderable(false),
            Column::make('verification_status')->title('Verification Status'),
            Column::make('remarks')->title('Remarks'),
            Column::make('verified_by_name')->name('verifiedBy.full_name')->title('Verified By')->orderable(false),
            Column::make('collected_at')->title('Collected At'),
            Column::computed('actions')
                ->title('Actions')
                ->exportable(false)
                ->printable(false)
                ->searchable(false)
                ->orderable(false)
                ->addClass('licence-document-actions'),
        ];
    }
}
