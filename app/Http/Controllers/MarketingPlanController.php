<?php

namespace App\Http\Controllers;

use App\DataTables\MarketingPlanDataTable;
use App\Models\HistoricalBenchmark;
use App\Models\MarketingPlan;
use App\Models\MarketingPlanStatusHistory;
use App\Support\MarketingPlanCalculator;
use App\Support\MarketingPlanHistory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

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
        $plan = $marketingPlan->load(['creator', 'approver', 'statusHistories.changedBy']);
        $figures = MarketingPlanCalculator::forPlan($plan);
        $timeline = MarketingPlanHistory::timeline($plan);

        return view('marketing-plans.show', compact('plan', 'figures', 'timeline'));
    }

    public function store(Request $request): JsonResponse
    {
        // A draft needs only a name; "Submit for approval" needs every field.
        $validated = $request->validate([
            'save_type' => ['required', 'in:draft,submit'],
            'name' => ['required', 'string', 'max:200'],
            'objective' => ['nullable', 'string', 'max:255'],
            'period_start' => ['nullable', 'required_if:save_type,submit', 'date_format:Y-m-d', 'after_or_equal:today'],
            'period_end' => ['nullable', 'required_if:save_type,submit', 'date_format:Y-m-d', 'after_or_equal:period_start'],
            'lead_to_qualified_rate' => ['nullable', 'required_if:save_type,submit', 'numeric', 'decimal:0,1', 'between:0.1,100'],
            'qualified_to_conversion_rate' => ['nullable', 'required_if:save_type,submit', 'numeric', 'decimal:0,1', 'between:0.1,100'],
            'assumption_source' => ['required', 'in:Historical,Industry,Manual'],
            'assumption_note' => ['nullable', Rule::requiredIf($request->save_type === 'submit' && $request->assumption_source === 'Manual'), 'string', 'max:255'],
            'target_enrollment' => ['nullable', 'required_if:save_type,submit', 'integer', 'between:1,1000000'],
            'target_revenue' => ['nullable', 'required_if:save_type,submit', 'numeric', 'decimal:0,2', 'between:0,9999999999999'],
            'expected_cpl' => ['nullable', 'required_if:save_type,submit', 'numeric', 'decimal:0,2', 'between:0,9999999999999'],
            'testing_reserve' => ['nullable', 'required_if:save_type,submit', 'numeric', 'decimal:0,2', 'between:0,9999999999999'],
        ]);

        $plan = MarketingPlan::create([
            'name' => $validated['name'],
            'objective' => $validated['objective'] ?? null,
            'period_start' => $validated['period_start'] ?? null,
            'period_end' => $validated['period_end'] ?? null,
            // The form sends percentages, the table stores fractions (40% = 0.400).
            'lead_to_qualified_rate' => isset($validated['lead_to_qualified_rate']) ? $validated['lead_to_qualified_rate'] / 100 : null,
            'qualified_to_conversion_rate' => isset($validated['qualified_to_conversion_rate']) ? $validated['qualified_to_conversion_rate'] / 100 : null,
            'assumption_source' => $validated['assumption_source'],
            'assumption_note' => $validated['assumption_note'] ?? null,
            'target_enrollment' => $validated['target_enrollment'] ?? null,
            'target_revenue' => $validated['target_revenue'] ?? null,
            'expected_cpl' => $validated['expected_cpl'] ?? null,
            'testing_reserve' => $validated['testing_reserve'] ?? null,
            'status' => $validated['save_type'] === 'submit' ? 'Pending Approval' : 'Draft',
            'version' => 1,
            'created_by' => Auth::id(),
        ]);

        MarketingPlanStatusHistory::create([
            'marketing_plan_id' => $plan->id,
            'event' => 'created',
            'to_status' => 'Draft',
            'version' => $plan->version,
            'changed_by' => Auth::id(),
        ]);

        if ($plan->status === 'Pending Approval') {
            MarketingPlanStatusHistory::create([
                'marketing_plan_id' => $plan->id,
                'event' => 'submitted',
                'from_status' => 'Draft',
                'to_status' => 'Pending Approval',
                'version' => $plan->version,
                'changed_by' => Auth::id(),
            ]);
        }

        return response()->json([
            'message' => $validated['save_type'] === 'submit' ? 'Plan submitted for approval' : 'Plan saved as draft',
            'id' => $plan->id,
            'summary' => MarketingPlanCalculator::summary(),
        ], 201);
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'exists:marketing_plans,id'],
            'save_type' => ['required', 'in:draft,submit'],
            'name' => ['required', 'string', 'max:200'],
            'objective' => ['nullable', 'string', 'max:255'],
            'period_start' => ['nullable', 'required_if:save_type,submit', 'date_format:Y-m-d'],
            'period_end' => ['nullable', 'required_if:save_type,submit', 'date_format:Y-m-d', 'after_or_equal:period_start'],
            'lead_to_qualified_rate' => ['nullable', 'required_if:save_type,submit', 'numeric', 'decimal:0,1', 'between:0.1,100'],
            'qualified_to_conversion_rate' => ['nullable', 'required_if:save_type,submit', 'numeric', 'decimal:0,1', 'between:0.1,100'],
            'assumption_source' => ['required', 'in:Historical,Industry,Manual'],
            'assumption_note' => ['nullable', Rule::requiredIf($request->save_type === 'submit' && $request->assumption_source === 'Manual'), 'string', 'max:255'],
            'target_enrollment' => ['nullable', 'required_if:save_type,submit', 'integer', 'between:1,1000000'],
            'target_revenue' => ['nullable', 'required_if:save_type,submit', 'numeric', 'decimal:0,2', 'between:0,9999999999999'],
            'expected_cpl' => ['nullable', 'required_if:save_type,submit', 'numeric', 'decimal:0,2', 'between:0,9999999999999'],
            'testing_reserve' => ['nullable', 'required_if:save_type,submit', 'numeric', 'decimal:0,2', 'between:0,9999999999999'],
        ]);

        $plan = MarketingPlan::findOrFail($validated['id']);

        if ($plan->status === 'Closed') {
            return response()->json([
                'message' => 'A closed plan cannot be edited.',
            ], 422);
        }

        $oldStatus = $plan->status;
        $oldVersion = $plan->version;
        $oldValues = MarketingPlanHistory::values($plan);
        $version = $plan->version;

        // A plan that was already reviewed becomes a new version.
        if (in_array($plan->status, ['Approved', 'Active', 'Rejected'])) {
            $version = $plan->version + 1;
        }

        $plan->update([
            'name' => $validated['name'],
            'objective' => $validated['objective'] ?? null,
            'period_start' => $validated['period_start'] ?? null,
            'period_end' => $validated['period_end'] ?? null,
            'lead_to_qualified_rate' => isset($validated['lead_to_qualified_rate']) ? $validated['lead_to_qualified_rate'] / 100 : null,
            'qualified_to_conversion_rate' => isset($validated['qualified_to_conversion_rate']) ? $validated['qualified_to_conversion_rate'] / 100 : null,
            'assumption_source' => $validated['assumption_source'],
            'assumption_note' => $validated['assumption_note'] ?? null,
            'target_enrollment' => $validated['target_enrollment'] ?? null,
            'target_revenue' => $validated['target_revenue'] ?? null,
            'expected_cpl' => $validated['expected_cpl'] ?? null,
            'testing_reserve' => $validated['testing_reserve'] ?? null,
            'status' => $validated['save_type'] === 'submit' ? 'Pending Approval' : 'Draft',
            'version' => $version,
            'approved_by' => null,
            'approved_at' => null,
            'approval_comment' => null,
        ]);

        $changes = MarketingPlanHistory::changes($oldValues, MarketingPlanHistory::values($plan));
        $returnedToDraft = $plan->status === 'Draft' && $oldStatus !== 'Draft';

        // Saving without changing anything is not an event.
        if ($changes || $returnedToDraft || $version !== $oldVersion) {
            MarketingPlanStatusHistory::create([
                'marketing_plan_id' => $plan->id,
                'event' => 'revised',
                'from_status' => $oldStatus,
                'to_status' => 'Draft',
                'version' => $plan->version,
                'changes_summary' => $changes,
                'changed_by' => Auth::id(),
            ]);
        }

        if ($plan->status === 'Pending Approval' && ($changes || $oldStatus !== 'Pending Approval')) {
            MarketingPlanStatusHistory::create([
                'marketing_plan_id' => $plan->id,
                'event' => 'submitted',
                'from_status' => 'Draft',
                'to_status' => 'Pending Approval',
                'version' => $plan->version,
                'changed_by' => Auth::id(),
            ]);
        }

        return response()->json([
            'message' => $validated['save_type'] === 'submit' ? 'Plan submitted for approval' : 'Plan saved as draft',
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

        if (! MarketingPlanCalculator::isComplete($marketingPlan)) {
            return response()->json([
                'message' => 'This draft is not finished. Click Edit, fill in the empty fields and submit it from there.',
            ], 422);
        }

        $oldStatus = $marketingPlan->status;

        $marketingPlan->update([
            'status' => 'Pending Approval',
            'approved_by' => null,
            'approved_at' => null,
            'approval_comment' => null,
        ]);

        MarketingPlanStatusHistory::create([
            'marketing_plan_id' => $marketingPlan->id,
            'event' => 'submitted',
            'from_status' => $oldStatus,
            'to_status' => 'Pending Approval',
            'version' => $marketingPlan->version,
            'changed_by' => Auth::id(),
        ]);

        return response()->json([
            'message' => 'Plan submitted for approval',
        ]);
    }

    public function approve(Request $request, MarketingPlan $marketingPlan): JsonResponse
    {
        $validated = $request->validate([
            'updated_at' => ['required', 'integer'],
        ]);

        if ($marketingPlan->status !== 'Pending Approval') {
            return response()->json([
                'message' => 'Only plans waiting for approval can be approved.',
            ], 422);
        }

        // The plan was edited after the approver opened the page.
        if ($marketingPlan->updated_at->timestamp !== (int) $validated['updated_at']) {
            return response()->json([
                'message' => 'The plan changed since you opened it. Reload the page and check it again.',
            ], 422);
        }

        $marketingPlan->update([
            'status' => 'Approved',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'approval_comment' => null,
        ]);

        MarketingPlanStatusHistory::create([
            'marketing_plan_id' => $marketingPlan->id,
            'event' => 'approved',
            'from_status' => 'Pending Approval',
            'to_status' => 'Approved',
            'version' => $marketingPlan->version,
            'changed_by' => Auth::id(),
        ]);

        return response()->json([
            'message' => 'Plan approved',
        ]);
    }

    public function reject(Request $request, MarketingPlan $marketingPlan): JsonResponse
    {
        $validated = $request->validate([
            'comment' => ['required', 'string', 'max:255'],
            'updated_at' => ['required', 'integer'],
        ]);

        if ($marketingPlan->status !== 'Pending Approval') {
            return response()->json([
                'message' => 'Only plans waiting for approval can be rejected.',
            ], 422);
        }

        // The plan was edited after the approver opened the page.
        if ($marketingPlan->updated_at->timestamp !== (int) $validated['updated_at']) {
            return response()->json([
                'message' => 'The plan changed since you opened it. Reload the page and check it again.',
            ], 422);
        }

        $marketingPlan->update([
            'status' => 'Rejected',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'approval_comment' => $validated['comment'],
        ]);

        MarketingPlanStatusHistory::create([
            'marketing_plan_id' => $marketingPlan->id,
            'event' => 'rejected',
            'from_status' => 'Pending Approval',
            'to_status' => 'Rejected',
            'version' => $marketingPlan->version,
            'comment' => $validated['comment'],
            'changed_by' => Auth::id(),
        ]);

        return response()->json([
            'message' => 'Plan rejected',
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

        MarketingPlanStatusHistory::create([
            'marketing_plan_id' => $marketingPlan->id,
            'event' => 'activated',
            'from_status' => 'Approved',
            'to_status' => 'Active',
            'version' => $marketingPlan->version,
            'changed_by' => Auth::id(),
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

        MarketingPlanStatusHistory::create([
            'marketing_plan_id' => $marketingPlan->id,
            'event' => 'closed',
            'from_status' => 'Active',
            'to_status' => 'Closed',
            'version' => $marketingPlan->version,
            'changed_by' => Auth::id(),
        ]);

        return response()->json([
            'message' => 'Plan closed',
        ]);
    }

    public function benchmarks(): JsonResponse
    {
        $benchmarks = HistoricalBenchmark::with('breakdowns')->latest('id')->limit(100)->get()
            ->map(fn (HistoricalBenchmark $benchmark) => MarketingPlanCalculator::forBenchmark($benchmark));

        return response()->json([
            'benchmarks' => $benchmarks,
        ]);
    }
}
