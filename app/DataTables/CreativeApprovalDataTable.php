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
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $user = auth()->user();

        $canUpdate = $user?->can('update creative approvals') ?? false;
        $canDelete = $user?->can('delete creative approvals') ?? false;

        return (new EloquentDataTable($query))

            ->addColumn('creative_version', function (CreativeApproval $approval) {
                $version = $approval->creativeVersion;

                return $version
                    ? ($version->creative?->title ?? '—').' – v'.$version->version_no
                    : '—';
            })

            ->addColumn('approver', function (CreativeApproval $approval) {
                return $approval->approver?->name ?? '—';
            })

            ->editColumn('comment', function (CreativeApproval $approval) {
                return $approval->comment ?? '—';
            })

            ->editColumn('decided_at', function (CreativeApproval $approval) {
                return $approval->decided_at?->format('d M Y, h:i A') ?? '—';
            })

            ->addColumn('decision_badge', function (CreativeApproval $approval) {
                $class = match ($approval->decision) {
                    'Approved' => 'text-bg-success',
                    'Changes Requested' => 'text-bg-warning',
                    'Rejected' => 'text-bg-danger',
                    default => 'text-bg-secondary',
                };

                return '<span class="badge rounded-pill '.$class.'">'.e($approval->decision).'</span>';
            })

            ->addColumn('actions', function (CreativeApproval $approval) use ($canUpdate, $canDelete) {
                $version = $approval->creativeVersion;

                $data = ' data-id="'.$approval->id.'"'
                    .' data-creative-version-id="'.e($approval->creative_version_id).'"'
                    .' data-creative-version="'.e($version ? ($version->creative?->title ?? '').' – v'.$version->version_no : '').'"'
                    .' data-approver="'.e($approval->approver?->name ?? '').'"'
                    .' data-decision="'.e($approval->decision).'"'
                    .' data-comment="'.e($approval->comment).'"'
                    .' data-decided-at="'.e($approval->decided_at?->format('d M Y, h:i A')).'"';

                $buttons = '<div class="btn-group btn-group-sm" role="group">';

                $buttons .= '<button type="button" class="btn btn-outline-secondary btn-view-approval"'
                    .$data
                    .' title="View"><i class="ti ti-eye"></i></button>';

                if ($canUpdate) {
                    $buttons .= '<button type="button" class="btn btn-outline-primary btn-edit-approval"'
                        .$data
                        .' title="Edit"><i class="ti ti-pencil"></i></button>';
                }

                if ($canDelete) {
                    $buttons .= '<button type="button" class="btn btn-outline-danger btn-delete-approval"'
                        .' data-url="'.e(route('creative-approvals.destroy', $approval)).'"'
                        .' title="Delete"><i class="ti ti-trash"></i></button>';
                }

                return $buttons.'</div>';
            })

            ->rawColumns(['decision_badge', 'actions'])
            ->setRowId('id');
    }

    public function query(CreativeApproval $model): QueryBuilder
    {
        return $model->newQuery()
            ->with(['creativeVersion.creative', 'approver'])
            ->select('creative_approvals.*');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('creative-approvals-table')
            ->addTableClass('table-hover align-middle w-100')
            ->columns($this->getColumns())
            ->minifiedAjax();
    }

    public function getColumns(): array
    {
        return [
            Column::make('creative_version')
                ->name('creativeVersion.creative.title')
                ->title('Creative Version')
                ->orderable(false),

            Column::make('approver')
                ->name('approver.name')
                ->title('Approver')
                ->orderable(false),

            Column::make('decision_badge')
                ->name('decision')
                ->title('Decision')
                ->orderable(false)
                ->searchable(false),

            Column::make('comment')
                ->title('Comment'),

            Column::make('decided_at')
                ->title('Decided On')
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
        return 'CreativeApprovals_'.date('YmdHis');
    }
}
