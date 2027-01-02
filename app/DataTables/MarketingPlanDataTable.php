<?php

namespace App\DataTables;

use App\Models\MarketingPlan;
use App\Support\MarketingPlanCalculator;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class MarketingPlanDataTable extends DataTable
{
    /**
     * @param  QueryBuilder<MarketingPlan>  $query
     */
    public function dataTable($query): EloquentDataTable
    {
        $user = auth()->user();
        $canUpdate = $user?->can('update marketing plans') ?? false;
        $canDelete = $user?->can('delete marketing plans') ?? false;

        return (new EloquentDataTable($query))
            ->addColumn('plan', function (MarketingPlan $plan) {
                return '<a class="mp-plan-name" href="'.e(route('marketing-plans.show', $plan)).'">'.e($plan->name).'</a>'
                    .($plan->objective ? '<span class="mp-plan-objective">'.e($plan->objective).'</span>' : '');
            })
            // TODO: show the item's name when the Business Items module is connected
            ->addColumn('business_item', function (MarketingPlan $plan) {
                return '<span class="mp-muted">'.($plan->business_item_id ? 'Item #'.$plan->business_item_id : 'Not linked yet').'</span>';
            })
            ->addColumn('period', function (MarketingPlan $plan) {
                if (! $plan->period_start && ! $plan->period_end) {
                    return '—';
                }

                return ($plan->period_start?->format('j M Y') ?? '—').' – '.($plan->period_end?->format('j M Y') ?? '—');
            })
            ->editColumn('target_enrollment', fn (MarketingPlan $plan) => $plan->target_enrollment === null ? '—' : number_format($plan->target_enrollment))
            ->editColumn('target_revenue', fn (MarketingPlan $plan) => $plan->target_revenue === null ? '—' : MarketingPlanCalculator::money($plan->target_revenue))
            ->addColumn('working_ceiling', fn (MarketingPlan $plan) => MarketingPlanCalculator::hasFigures($plan) ? MarketingPlanCalculator::money(MarketingPlanCalculator::forPlan($plan)['ceiling']) : '—')
            ->editColumn('version', fn (MarketingPlan $plan) => 'v'.$plan->version)
            ->addColumn('status_badge', function (MarketingPlan $plan) {
                return match ($plan->status) {
                    'Pending Approval' => '<span class="status-tag"><span class="status-dot mp-dot-pending"></span>Pending Approval</span>',
                    'Approved' => '<span class="status-tag"><span class="status-dot mp-dot-approved"></span>Approved</span>',
                    'Active' => '<span class="status-tag"><span class="status-dot mp-dot-active"></span>Active</span>',
                    'Rejected' => '<span class="status-tag"><span class="status-dot mp-dot-rejected"></span>Rejected</span>',
                    'Closed' => '<span class="status-tag"><span class="status-dot mp-dot-closed"></span>Closed</span>',
                    default => '<span class="status-tag"><span class="status-dot mp-dot-draft"></span>Draft</span>',
                };
            })
            ->addColumn('created_by_avatar', function (MarketingPlan $plan) {
                $name = $plan->creator->name ?? '—';
                $names = explode(' ', $name);
                $initials = mb_strtoupper(mb_substr($names[0], 0, 1).mb_substr($names[1] ?? '', 0, 1));

                return '<span class="mp-avatar" title="'.e($name).'" aria-hidden="true">'.e($initials).'</span>'
                    .'<span class="visually-hidden">'.e($name).'</span>';
            })
            ->addColumn('actions', function (MarketingPlan $plan) use ($canUpdate, $canDelete) {
                // Fixed strategy: the menu is not clipped by .table-responsive.
                $actions = '<div class="dropdown">'
                    .'<button type="button" class="btn btn-icon mp-dots" data-bs-toggle="dropdown" aria-expanded="false"'
                    .' data-bs-popper-config=\'{"strategy":"fixed"}\' aria-label="Actions for '.e($plan->name).'">'
                    .'<i class="ti ti-dots-vertical" aria-hidden="true"></i></button>'
                    .'<ul class="dropdown-menu dropdown-menu-end">'
                    .'<li><a class="dropdown-item" href="'.e(route('marketing-plans.show', $plan)).'">'
                    .'<i class="ti ti-eye me-2" aria-hidden="true"></i>View</a></li>';

                if ($canUpdate && $plan->status !== 'Closed') {
                    $actions .= '<li><button type="button" class="dropdown-item btn-edit-marketing-plan"'
                        .' data-id="'.$plan->id.'"'
                        .'><i class="ti ti-pencil me-2" aria-hidden="true"></i>Edit</button></li>';
                }

                if ($canDelete && in_array($plan->status, ['Draft', 'Rejected'])) {
                    $actions .= '<li><hr class="dropdown-divider"></li>'
                        .'<li><button type="button" class="dropdown-item mp-danger btn-delete-marketing-plan"'
                        .' data-url="'.e(route('marketing-plans.destroy', $plan)).'">'
                        .'<i class="ti ti-trash me-2" aria-hidden="true"></i>Delete</button></li>';
                }

                return $actions.'</ul></div>';
            })
            // Plain values for the Edit form (JSON, not escaped: only use them with .val() or .text())
            ->addColumn('details', fn (MarketingPlan $plan) => json_encode([
                'id' => $plan->id,
                'status' => $plan->status,
                'version' => $plan->version,
                'name' => $plan->name,
                'objective' => $plan->objective,
                'period_start' => $plan->period_start?->format('Y-m-d'),
                'period_end' => $plan->period_end?->format('Y-m-d'),
                'lead_to_qualified_rate' => $plan->lead_to_qualified_rate === null ? '' : round($plan->lead_to_qualified_rate * 100, 1),
                'qualified_to_conversion_rate' => $plan->qualified_to_conversion_rate === null ? '' : round($plan->qualified_to_conversion_rate * 100, 1),
                'assumption_source' => $plan->assumption_source,
                'assumption_note' => $plan->assumption_note,
                'target_enrollment' => $plan->target_enrollment,
                'target_revenue' => (string) $plan->target_revenue,
                'expected_cpl' => (string) $plan->expected_cpl,
                'testing_reserve' => (string) $plan->testing_reserve,
            ]))
            ->filterColumn('name', function (QueryBuilder $query, string $keyword) {
                $query->where(fn (QueryBuilder $q) => $q
                    ->where('marketing_plans.name', 'like', "%{$keyword}%")
                    ->orWhere('marketing_plans.objective', 'like', "%{$keyword}%"));
            })
            ->setRowAttr([
                'data-id' => fn (MarketingPlan $plan) => $plan->id,
                'data-url' => fn (MarketingPlan $plan) => route('marketing-plans.show', $plan),
            ])
            ->rawColumns(['plan', 'business_item', 'status_badge', 'created_by_avatar', 'actions', 'details']);
    }

    public function query(MarketingPlan $model)
    {
        $query = $model->newQuery()
            ->with(['creator', 'approver'])
            ->select('marketing_plans.*');

        $statuses = request('statuses');
        if ($statuses) {
            $query->whereIn('marketing_plans.status', explode(',', $statuses));
        }

        // Any plan whose period overlaps the chosen range
        $from = request('period_from');
        if ($from) {
            $query->whereDate('period_end', '>=', $from);
        }

        $to = request('period_to');
        if ($to) {
            $query->whereDate('period_start', '<=', $to);
        }

        // Newest first, until a column heading is clicked
        if (! request('order')) {
            $query->latest('marketing_plans.id');
        }

        return $query;
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('marketing-plans-table')
            ->addTableClass('table-hover align-middle w-100')
            ->columns($this->getColumns())
            ->parameters([
                'pageLength' => 25,
                'order' => [],
                'autoWidth' => false,
                // Only the table scrolls sideways; the search box is in the filter bar.
                'dom' => '<"table-responsive"t><"mp-table-foot"lip>',
                'language' => [
                    'emptyTable' => 'No marketing plans yet.',
                    'zeroRecords' => 'No plans match these filters.',
                    'info' => 'Showing _START_ to _END_ of _TOTAL_ plans',
                    'infoEmpty' => 'No plans to show',
                ],
            ])
            ->minifiedAjax('', 'data.statuses = $("#filter-statuses").val(); data.period_from = $("#filter-from").val(); data.period_to = $("#filter-to").val();');
    }

    /**
     * @return array<int, Column>
     */
    protected function getColumns(): array
    {
        return [
            Column::make('plan')->name('name')->title('Plan'),
            Column::computed('business_item')->title('Business item'),
            Column::make('period')->name('period_start')->title('Period')->searchable(false)->addClass('text-nowrap'),
            Column::make('target_enrollment')->title('Target enrollment')->searchable(false)->addClass('text-end'),
            Column::make('target_revenue')->title('Target revenue (LKR)')->searchable(false)->addClass('text-end'),
            Column::computed('working_ceiling')->title('Working ceiling (LKR)')->addClass('text-end'),
            Column::make('version')->title('Version')->searchable(false),
            Column::make('status_badge')->name('status')->title('Status'),
            Column::make('created_by_avatar')->name('creator.name')->title('Created by')->orderable(false),
            Column::computed('actions')
                ->title('Actions')
                ->exportable(false)
                ->printable(false)
                ->searchable(false)
                ->orderable(false)
                ->addClass('marketing-plan-actions'),
        ];
    }
}
