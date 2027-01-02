<?php

namespace App\DataTables;

use App\Models\HistoricalBenchmark;
use App\Models\HistoricalBenchmarkBreakdown;
use App\Support\MarketingPlanCalculator;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class HistoricalBenchmarkDataTable extends DataTable
{
    /**
     * @param  QueryBuilder<HistoricalBenchmark>  $query
     */
    public function dataTable($query): EloquentDataTable
    {
        $user = auth()->user();
        $canUpdate = $user?->can('update historical benchmarks') ?? false;
        $canDelete = $user?->can('delete historical benchmarks') ?? false;

        return (new EloquentDataTable($query))
            // TODO: show the item's name when the Business Items module is connected
            ->addColumn('business_item', function (HistoricalBenchmark $benchmark) {
                return '<span class="hb-muted">'.($benchmark->business_item_id ? 'Item #'.$benchmark->business_item_id : 'Not linked yet').'</span>';
            })
            // TODO: show the campaign's name when the Campaign submodule is connected
            ->addColumn('campaign', function (HistoricalBenchmark $benchmark) {
                return '<span class="hb-muted">'.($benchmark->source_campaign_id ? 'Campaign #'.$benchmark->source_campaign_id : 'Not linked yet').'</span>';
            })
            ->addColumn('period', function (HistoricalBenchmark $benchmark) {
                $segments = $benchmark->breakdowns->pluck('segment')->unique();
                $more = $segments->count() - 4;

                return '<span class="hb-period">'.$benchmark->period_start->format('j M Y').' – '.$benchmark->period_end->format('j M Y').'</span>'
                    .($segments->isNotEmpty() ? '<span class="hb-segments">'.e($segments->take(4)->implode(' · ')).($more > 0 ? ' +'.$more.' more' : '').'</span>' : '');
            })
            ->editColumn('spend', fn (HistoricalBenchmark $benchmark) => 'LKR '.MarketingPlanCalculator::money($benchmark->spend))
            ->editColumn('leads', fn (HistoricalBenchmark $benchmark) => number_format($benchmark->leads))
            ->editColumn('conversions', fn (HistoricalBenchmark $benchmark) => number_format($benchmark->conversions))
            // Calculated columns show "—" when there is nothing to divide by
            ->addColumn('cpl', fn (HistoricalBenchmark $benchmark) => $benchmark->leads > 0 ? 'LKR '.number_format($benchmark->spend / $benchmark->leads) : '—')
            ->addColumn('qualified_rate', fn (HistoricalBenchmark $benchmark) => $benchmark->leads > 0 ? number_format($benchmark->qualified_leads / $benchmark->leads * 100, 1).'%' : '—')
            ->addColumn('roas', function (HistoricalBenchmark $benchmark) {
                if ($benchmark->spend <= 0) {
                    return '—';
                }

                // Below 1x the campaign earned less than it cost
                $roas = $benchmark->revenue / $benchmark->spend;

                return '<span class="'.($roas >= 1 ? 'hb-good' : 'hb-bad').'">'.number_format($roas, 2).'x</span>';
            })
            ->addColumn('actions', function (HistoricalBenchmark $benchmark) use ($canUpdate, $canDelete) {
                $period = $benchmark->period_start->format('j M Y').' – '.$benchmark->period_end->format('j M Y');

                // Fixed strategy: the menu is not clipped by .table-responsive.
                $actions = '<div class="dropdown">'
                    .'<button type="button" class="btn btn-icon hb-dots" data-bs-toggle="dropdown" aria-expanded="false"'
                    .' data-bs-popper-config=\'{"strategy":"fixed"}\' aria-label="Actions for '.$period.'">'
                    .'<i class="ti ti-dots-vertical" aria-hidden="true"></i></button>'
                    .'<ul class="dropdown-menu dropdown-menu-end">'
                    .'<li><button type="button" class="dropdown-item btn-view-historical-benchmark"'
                    .' data-id="'.$benchmark->id.'"'
                    .'><i class="ti ti-eye me-2" aria-hidden="true"></i>View</button></li>';

                if ($canUpdate) {
                    $actions .= '<li><button type="button" class="dropdown-item btn-edit-historical-benchmark"'
                        .' data-id="'.$benchmark->id.'"'
                        .'><i class="ti ti-pencil me-2" aria-hidden="true"></i>Edit</button></li>';
                }

                if ($canDelete) {
                    $actions .= '<li><hr class="dropdown-divider"></li>'
                        .'<li><button type="button" class="dropdown-item hb-danger btn-delete-historical-benchmark"'
                        .' data-url="'.e(route('historical-benchmarks.destroy', $benchmark)).'">'
                        .'<i class="ti ti-trash me-2" aria-hidden="true"></i>Delete</button></li>';
                }

                return $actions.'</ul></div>';
            })
            // Plain values for the View and Edit pop-ups (JSON, not escaped: only use them with .val() or .text())
            ->addColumn('details', fn (HistoricalBenchmark $benchmark) => json_encode([
                'id' => $benchmark->id,
                'period' => $benchmark->period_start->format('j M Y').' – '.$benchmark->period_end->format('j M Y'),
                'period_start' => $benchmark->period_start->format('Y-m-d'),
                'period_end' => $benchmark->period_end->format('Y-m-d'),
                'spend' => (string) $benchmark->spend,
                'leads' => (string) $benchmark->leads,
                'qualified_leads' => (string) $benchmark->qualified_leads,
                'conversions' => (string) $benchmark->conversions,
                'revenue' => (string) $benchmark->revenue,
                'method' => $benchmark->method,
                'created_by' => $benchmark->creator->name ?? '—',
                'created_at' => $benchmark->created_at?->format('F j, Y') ?? '—',
                'breakdowns' => $benchmark->breakdowns->map(fn (HistoricalBenchmarkBreakdown $row) => [
                    'id' => $row->id,
                    'type' => $row->type,
                    'segment' => $row->segment,
                    'leads' => $row->leads,
                    'cpl' => $row->cpl,
                    'conversion_rate' => round($row->conversion_rate * 100, 1),
                ]),
            ]))
            ->orderColumn('cpl', 'spend * 1.0 / NULLIF(leads, 0) $1')
            ->orderColumn('qualified_rate', 'qualified_leads * 1.0 / NULLIF(leads, 0) $1')
            ->orderColumn('roas', 'revenue * 1.0 / NULLIF(spend, 0) $1')
            // The search box looks in the breakdown segments; dates have their own filters
            ->filterColumn('period_start', function (QueryBuilder $query, string $keyword) {
                $query->whereHas('breakdowns', fn (QueryBuilder $rows) => $rows->where('segment', 'like', "%{$keyword}%"));
            })
            ->setRowAttr(['data-id' => fn (HistoricalBenchmark $benchmark) => $benchmark->id])
            ->rawColumns(['business_item', 'campaign', 'period', 'roas', 'actions', 'details']);
    }

    public function query(HistoricalBenchmark $model)
    {
        $query = $model->newQuery()
            ->with(['creator:id,name', 'breakdowns'])
            ->select('historical_benchmarks.*');

        // Any benchmark whose period overlaps the chosen range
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
            $query->latest('historical_benchmarks.id');
        }

        return $query;
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('historical-benchmarks-table')
            ->addTableClass('table-hover align-middle w-100')
            ->columns($this->getColumns())
            ->parameters([
                'pageLength' => 25,
                'order' => [],
                'autoWidth' => false,
                // Only the table scrolls sideways
                'dom' => '<"hb-table-bar"lf><"table-responsive"t><"hb-table-bar"ip>',
                'language' => [
                    'search' => '',
                    'searchPlaceholder' => 'Search segments…',
                    'lengthMenu' => '_MENU_ entries per page',
                    'emptyTable' => 'No historical benchmarks yet.',
                    'zeroRecords' => 'No benchmarks match these filters.',
                ],
            ])
            ->minifiedAjax('', 'data.period_from = $("#filter-from").val(); data.period_to = $("#filter-to").val();');
    }

    /**
     * @return array<int, Column>
     */
    protected function getColumns(): array
    {
        return [
            Column::computed('business_item')->title('Business Item'),
            Column::computed('campaign')->title('Campaign'),
            Column::make('period')->name('period_start')->title('Period'),
            Column::make('spend')->title('Spend')->searchable(false)->addClass('text-end text-nowrap'),
            Column::make('leads')->title('Leads')->searchable(false)->addClass('text-end'),
            Column::make('conversions')->title('Conv.')->searchable(false)->addClass('text-end'),
            Column::make('cpl')->title('CPL')->searchable(false)->addClass('text-end text-nowrap'),
            Column::make('qualified_rate')->title('Qual %')->searchable(false)->addClass('text-end text-nowrap'),
            Column::make('roas')->title('ROAS')->searchable(false)->addClass('text-end text-nowrap'),
            Column::computed('actions')
                ->title('Actions')
                ->exportable(false)
                ->printable(false)
                ->searchable(false)
                ->orderable(false)
                ->addClass('historical-benchmark-actions'),
        ];
    }
}
