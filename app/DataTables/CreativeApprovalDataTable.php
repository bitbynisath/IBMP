<?php

namespace App\DataTables;

use App\Models\CreativeApproval;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;

class CreativeApprovalDataTable
{
    public function __construct(protected HtmlBuilder $builder) {}

    /**
     * @param  QueryBuilder<CreativeApproval>  $query
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $user = auth()->user();
        $canUpdate = $user?->can('update creative approvals') ?? false;
        $canDelete = $user?->can('delete creative approvals') ?? false;

        return (new EloquentDataTable($query))
            ->addColumn('creative_version', function (CreativeApproval $creativeApproval) {
                $version = $creativeApproval->creativeVersion;

                return $version ? ($version->creative->title ?? '—').' – v'.$version->version_no : '—';
            })
            ->addColumn('approver', fn (CreativeApproval $creativeApproval) => $creativeApproval->approver->name ?? '—')
            ->editColumn('comment', fn (CreativeApproval $creativeApproval) => $creativeApproval->comment ?? '—')
            ->editColumn('decided_at', fn (CreativeApproval $creativeApproval) => $creativeApproval->decided_at?->format('d M Y, h:i A') ?? '—')
            ->addColumn('decision_badge', function (CreativeApproval $creativeApproval) {
                $class = match ($creativeApproval->decision) {
                    'Approved' => 'text-bg-success',
                    'Changes Requested' => 'text-bg-warning',
                    'Rejected' => 'text-bg-danger',
                    default => 'text-bg-secondary',
                };

                return '<span class="badge rounded-pill '.$class.'">'.e($creativeApproval->decision).'</span>';
            })
            ->addColumn('actions', function (CreativeApproval $creativeApproval) use ($canUpdate, $canDelete) {
                $actions = '<div class="btn-group btn-group-sm" role="group">';

                if ($canUpdate) {
                    $actions .= '<button type="button" class="btn btn-outline-primary btn-edit-approval"'
                        .' data-id="'.$creativeApproval->id.'"'
                        .' data-creative-version-id="'.e($creativeApproval->creative_version_id).'"'
                        .' data-decision="'.e($creativeApproval->decision).'"'
                        .' data-comment="'.e($creativeApproval->comment).'"'
                        .' title="Edit"><i class="ti ti-pencil"></i></button>';
                }

                if ($canDelete) {
                    $actions .= '<button type="button" class="btn btn-outline-danger btn-delete-approval"'
                        .' data-url="'.e(route('creative-approvals.destroy', $creativeApproval)).'"'
                        .' title="Delete"><i class="ti ti-trash"></i></button>';
                }

                return $actions.'</div>';
            })
            ->rawColumns(['decision_badge', 'actions']);
    }

    /**
     * @return QueryBuilder<CreativeApproval>
     */
    public function query(CreativeApproval $model): QueryBuilder
    {
        return $model->newQuery()
            ->with(['creativeVersion.creative', 'approver'])
            ->select('creative_approvals.*');
    }

    public function ajax(): JsonResponse
    {
        return $this->dataTable($this->query(new CreativeApproval))->toJson();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder
            ->setTableId('creative-approvals-table')
            ->addTableClass('table-hover align-middle w-100')
            ->columns($this->getColumns())
            ->minifiedAjax(route('creative-approvals.data'));
    }

    /**
     * @return array<int, Column>
     */
    public function getColumns(): array
    {
        return [
            Column::make('creative_version')->name('creativeVersion.creative.title')->title('Creative Version')->orderable(false),
            Column::make('approver')->name('approver.name')->title('Approver')->orderable(false),
            Column::make('decision_badge')->name('decision')->title('Decision')->orderable(false)->searchable(false),
            Column::make('comment')->title('Comment'),
            Column::make('decided_at')->title('Decided On')->searchable(false),
            Column::computed('actions')
                ->title('Actions')
                ->exportable(false)
                ->printable(false)
                ->searchable(false)
                ->orderable(false),
        ];
    }
}
