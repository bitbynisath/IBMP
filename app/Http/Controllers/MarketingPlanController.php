<?php

namespace App\Http\Controllers;

use App\DataTables\MarketingPlanDataTable;
use App\Models\HistoricalBenchmark;
use App\Models\MarketingPlan;
use App\Support\MarketingPlanCalculator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MarketingPlanController extends Controller
{
    /** @return mixed */
    public function index(MarketingPlanDataTable $dataTable)
    {
        $dataTable = $dataTable->html();
        $summary = MarketingPlanCalculator::summary();

        return view('marketing-plans.index', compact('dataTable', 'summary'));
    }

    /** @return JsonResponse */
    public function data(Request $request, MarketingPlanDataTable $dataTable): JsonResponse
    {
        return $dataTable->ajax();
    }

    /** @return mixed */
    public function show(MarketingPlan $marketingPlan)
    {
        $plan = $marketingPlan->load(['creator', 'approver']);
        $figures = MarketingPlanCalculator::forPlan($plan);

        return view('marketing-plans.show', compact('plan', 'figures'));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:200'],
            'objective' => ['nullable', 'string', 'max:255'],
            'period_start' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'period_end' => ['required', 'date_format:Y-m-d', 'after_or_equal:period_start'],
            'lead_to_qualified_rate' => ['required', 'numeric', 'decimal:0,1', 'between:0.1,100'],
            'qualified_to_conversion_rate' => ['required', 'numeric', 'decimal:0,1', 'between:0.1,100'],
            'assumption_source' => ['required', 'in:Historical,Industry,Manual'],
            'assumption_note' => ['nullable', 'required_if:assumption_source,Manual', 'string', 'max:255'],
            'target_enrollment' => ['required', 'integer', 'between:1,1000000'],
            'target_revenue' => ['required', 'numeric', 'decimal:0,2', 'between:0,9999999999999'],
            'expected_cpl' => ['required', 'numeric', 'decimal:0,2', 'between:0,9999999999999'],
            'testing_reserve' => ['required', 'numeric', 'decimal:0,2', 'between:0,9999999999999'],
        ]);

        $plan = MarketingPlan::create([
            'name' => $validated['name'],
            'objective' => $validated['objective'] ?? null,
            'period_start' => $validated['period_start'],
            'period_end' => $validated['period_end'],
            // The form sends percentages, the table stores fractions (40% = 0.400).
            'lead_to_qualified_rate' => $validated['lead_to_qualified_rate'] / 100,
            'qualified_to_conversion_rate' => $validated['qualified_to_conversion_rate'] / 100,
            'assumption_source' => $validated['assumption_source'],
            'assumption_note' => $validated['assumption_note'] ?? null,
            'target_enrollment' => $validated['target_enrollment'],
            'target_revenue' => $validated['target_revenue'],
            'expected_cpl' => $validated['expected_cpl'],
            'testing_reserve' => $validated['testing_reserve'],
            'status' => 'Draft',
            'version' => 1,
            'created_by' => Auth::id(),
        ]);

        return response()->json([
            'message' => 'Plan added as a draft',
            'id' => $plan->id,
            'summary' => MarketingPlanCalculator::summary(),
        ], 201);
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'exists:marketing_plans,id'],
            'name' => ['required', 'string', 'max:200'],
            'objective' => ['nullable', 'string', 'max:255'],
            'period_start' => ['required', 'date_format:Y-m-d'],
            'period_end' => ['required', 'date_format:Y-m-d', 'after_or_equal:period_start'],
            'lead_to_qualified_rate' => ['required', 'numeric', 'decimal:0,1', 'between:0.1,100'],
            'qualified_to_conversion_rate' => ['required', 'numeric', 'decimal:0,1', 'between:0.1,100'],
            'assumption_source' => ['required', 'in:Historical,Industry,Manual'],
            'assumption_note' => ['nullable', 'required_if:assumption_source,Manual', 'string', 'max:255'],
            'target_enrollment' => ['required', 'integer', 'between:1,1000000'],
            'target_revenue' => ['required', 'numeric', 'decimal:0,2', 'between:0,9999999999999'],
            'expected_cpl' => ['required', 'numeric', 'decimal:0,2', 'between:0,9999999999999'],
            'testing_reserve' => ['required', 'numeric', 'decimal:0,2', 'between:0,9999999999999'],
        ]);

        $plan = MarketingPlan::findOrFail($validated['id']);

        if ($plan->status === 'Closed') {
            return response()->json([
                'message' => 'A closed plan cannot be edited.',
            ], 422);
        }

        $version = $plan->version;
        $message = 'Plan updated';

        if ($plan->status === 'Pending Approval') {
            $message = 'Plan updated · back to Draft';
        }

        // A plan that was already reviewed becomes a new version.
        if (in_array($plan->status, ['Approved', 'Active', 'Rejected'])) {
            $version = $plan->version + 1;
            $message = 'Saved as v'.$version.' · back to Draft';
        }

        $plan->update([
            'name' => $validated['name'],
            'objective' => $validated['objective'] ?? null,
            'period_start' => $validated['period_start'],
            'period_end' => $validated['period_end'],
            'lead_to_qualified_rate' => $validated['lead_to_qualified_rate'] / 100,
            'qualified_to_conversion_rate' => $validated['qualified_to_conversion_rate'] / 100,
            'assumption_source' => $validated['assumption_source'],
            'assumption_note' => $validated['assumption_note'] ?? null,
            'target_enrollment' => $validated['target_enrollment'],
            'target_revenue' => $validated['target_revenue'],
            'expected_cpl' => $validated['expected_cpl'],
            'testing_reserve' => $validated['testing_reserve'],
            'status' => 'Draft',
            'version' => $version,
            'approved_by' => null,
            'approved_at' => null,
            'approval_comment' => null,
        ]);

        return response()->json([
            'message' => $message,
            'id' => $plan->id,
            'summary' => MarketingPlanCalculator::summary(),
        ]);
    }

    public function destroy(MarketingPlan $marketingPlan): JsonResponse
    {
        if (! in_array($marketingPlan->status, ['Draft', 'Rejected'])) {
            return response()->json([
                'message' => 'Only draft or rejected plans can be deleted.',
            ], 422);
        }

        $marketingPlan->delete();

        return response()->json([
            'message' => 'Plan deleted',
            'summary' => MarketingPlanCalculator::summary(),
        ]);
    }

    public function submit(MarketingPlan $marketingPlan): JsonResponse
    {
        if (! in_array($marketingPlan->status, ['Draft', 'Rejected'])) {
            return response()->json([
                'message' => 'Only draft or rejected plans can be submitted.',
            ], 422);
        }

        $marketingPlan->update([
            'status' => 'Pending Approval',
            'approved_by' => null,
            'approved_at' => null,
            'approval_comment' => null,
        ]);

        return response()->json([
            'message' => 'Plan submitted for approval',
        ]);
    }

    public function review(Request $request, MarketingPlan $marketingPlan): JsonResponse
    {
        $validated = $request->validate([
            'decision' => ['required', 'in:Approved,Rejected'],
            'comment' => ['nullable', 'required_if:decision,Rejected', 'string', 'max:255'],
            'updated_at' => ['required', 'integer'],
        ]);

        if ($marketingPlan->status !== 'Pending Approval') {
            return response()->json([
                'message' => 'Only plans waiting for approval can be reviewed.',
            ], 422);
        }

        // The plan was edited after the approver opened the page.
        if ($marketingPlan->updated_at->timestamp !== (int) $validated['updated_at']) {
            return response()->json([
                'message' => 'The plan changed since you opened it. Reload the page and review it again.',
            ], 422);
        }

        $marketingPlan->update([
            'status' => $validated['decision'],
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'approval_comment' => $validated['comment'] ?? null,
        ]);

        return response()->json([
            'message' => 'Plan '.strtolower($validated['decision']),
        ]);
    }

    public function activate(MarketingPlan $marketingPlan): JsonResponse
    {
        if ($marketingPlan->status !== 'Approved') {
            return response()->json([
                'message' => 'Only approved plans can be activated.',
            ], 422);
        }

        $marketingPlan->update([
            'status' => 'Active',
        ]);

        return response()->json([
            'message' => 'Plan activated',
        ]);
    }

    public function close(MarketingPlan $marketingPlan): JsonResponse
    {
        if ($marketingPlan->status !== 'Active') {
            return response()->json([
                'message' => 'Only active plans can be closed.',
            ], 422);
        }

        $marketingPlan->update([
            'status' => 'Closed',
        ]);

        return response()->json([
            'message' => 'Plan closed',
        ]);
    }

    public function benchmarks(): JsonResponse
    {
        $benchmarks = HistoricalBenchmark::latest('id')->limit(100)->get()
            ->map(fn (HistoricalBenchmark $benchmark) => MarketingPlanCalculator::forBenchmark($benchmark));

        return response()->json([
            'benchmarks' => $benchmarks,
        ]);
    }
}
