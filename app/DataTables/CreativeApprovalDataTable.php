<?php

namespace App\DataTables;

use App\Models\CreativeApproval;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class CreativeApprovalDataTable extends DataTable
{
    public function __construct(protected HtmlBuilder $builder) {}

    /**
     * @param  QueryBuilder<CreativeApproval>  $query
     */
    public function dataTable($query): EloquentDataTable
    {
        $user = auth()->user();

        $canUpdate = $user?->can('update creative approvals') ?? false;
        $canDelete = $user?->can('delete creative approvals') ?? false;

        return (new EloquentDataTable($query))

            ->addIndexColumn()

            ->addColumn('creative_version', function (CreativeApproval $creativeApproval) {
                $version = $creativeApproval->creativeVersion;

                return $version ? ($version->creative?->title ?? '—').' – v'.$version->version_no : '—';
            })

            ->addColumn('approver', fn (CreativeApproval $creativeApproval) =>
                $creativeApproval->approver?->name ?? '—'
            )

            ->editColumn('comment', fn (CreativeApproval $creativeApproval) =>
                $creativeApproval->comment ?? '—'
            )

            ->editColumn('decided_at', fn (CreativeApproval $creativeApproval) =>
                $creativeApproval->decided_at?->format('d M Y, h:i A') ?? '—'
            )

            ->addColumn('decision_badge', function (CreativeApproval $creativeApproval) {
                return match ($creativeApproval->decision) {
                    'Approved' =>
                        '<span class="badge text-bg-success">Approved</span>',

                    'Changes Requested' =>
                        '<span class="badge text-bg-warning">Changes Requested</span>',

                    'Rejected' =>
                        '<span class="badge text-bg-danger">Rejected</span>',

                    default =>
                        '<span class="badge text-bg-secondary">'.e($creativeApproval->decision).'</span>',
                };
            })

            ->addColumn('actions', function (CreativeApproval $creativeApproval) use ($canUpdate, $canDelete) {

            if (! $canUpdate && ! $canDelete) {
                return '';
            }

            $actions = '<div class="btn-group btn-group-sm" role="group">';

            if ($canUpdate) {
                $actions .= '<button type="button"
                    class="btn btn-outline-primary btn-edit-approval"
                    data-id="' . $creativeApproval->id . '"
                    data-creative-version-id="' . e($creativeApproval->creative_version_id) . '"
                    data-decision="' . e($creativeApproval->decision) . '"
                    data-comment="' . e($creativeApproval->comment) . '"
                    title="Edit">
                    <i class="ti ti-pencil"></i>
                </button>';
            }

            if ($canDelete) {
                $actions .= '<button type="button"
                    class="btn btn-outline-danger btn-delete-approval"
                    data-url="' . e(route('creative-approvals.destroy', $creativeApproval)) . '"
                    title="Delete">
                    <i class="ti ti-trash"></i>
                </button>';
            }

            return $actions . '</div>';
        })

            ->rawColumns(['decision_badge', 'actions']);
    }

    public function query(CreativeApproval $model)
    {
        return $model->newQuery()
            ->with(['creativeVersion.creative', 'approver'])
            ->select('creative_approvals.*')
            ->latest();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('creative-approvals-table')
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

            Column::computed('approver')
                ->name('approver.name')
                ->title('Approver'),

            Column::computed('decision_badge')
                ->name('decision')
                ->title('Decision')
                ->orderable(false)
                ->searchable(false),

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
