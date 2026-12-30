<?php

namespace App\Http\Controllers;

use App\DataTables\HistoricalBenchmarkDataTable;
use App\Models\HistoricalBenchmark;
use App\Models\HistoricalBenchmarkBreakdown;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HistoricalBenchmarkController extends Controller
{
    /** @return mixed */
    public function index(HistoricalBenchmarkDataTable $dataTable)
    {
        $dataTable = $dataTable->html();

        return view('historical-benchmarks.index', compact('dataTable'));
    }

    public function data(Request $request, HistoricalBenchmarkDataTable $dataTable): JsonResponse
    {
        return $dataTable->ajax();
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'period_start' => ['required', 'date_format:Y-m-d'],
            'period_end' => ['required', 'date_format:Y-m-d', 'after_or_equal:period_start'],
            'spend' => ['required', 'numeric', 'decimal:0,2', 'between:0,9999999999999'],
            'leads' => ['required', 'integer', 'between:0,1000000'],
            'qualified_leads' => ['required', 'integer', 'min:0', 'lte:leads'],
            'conversions' => ['required', 'integer', 'min:0', 'lte:qualified_leads'],
            'revenue' => ['required', 'numeric', 'decimal:0,2', 'between:0,9999999999999'],
            // breakdowns[Audience][0][segment], one list of rows per type
            'breakdowns' => ['nullable', 'array:Audience,Location,Language,Creative'],
            'breakdowns.*' => ['array', 'max:50', function (string $attribute, mixed $rows, Closure $fail) use ($request) {
                if (is_array($rows) && collect($rows)->sum(fn ($row) => (int) ($row['leads'] ?? 0)) > (int) $request->leads) {
                    $fail(str($attribute)->after('.').' breakdown leads can\'t add up to more than the total leads.');
                }
            }],
            'breakdowns.*.*' => ['array:segment,leads,cpl,conversion_rate'],
            'breakdowns.*.*.segment' => ['required', 'string', 'max:150'],
            'breakdowns.*.*.leads' => ['required', 'integer', 'between:0,1000000'],
            'breakdowns.*.*.cpl' => ['required', 'numeric', 'decimal:0,2', 'between:0,9999999999999'],
            'breakdowns.*.*.conversion_rate' => ['required', 'numeric', 'decimal:0,1', 'between:0,100'],
        ], [
            'qualified_leads.lte' => "Qualified leads can't be more than leads.",
            'conversions.lte' => "Conversions can't be more than qualified leads.",
        ], [
            'breakdowns.*.*.segment' => 'breakdown segment',
            'breakdowns.*.*.leads' => 'breakdown leads',
            'breakdowns.*.*.cpl' => 'breakdown CPL',
            'breakdowns.*.*.conversion_rate' => 'breakdown conversion rate',
        ]);

        $benchmark = HistoricalBenchmark::create([
            'period_start' => $validated['period_start'],
            'period_end' => $validated['period_end'],
            'spend' => $validated['spend'],
            'leads' => $validated['leads'],
            'qualified_leads' => $validated['qualified_leads'],
            'conversions' => $validated['conversions'],
            'revenue' => $validated['revenue'],
            'method' => 'Manual',
            'created_by' => Auth::id(),
        ]);

        foreach ($validated['breakdowns'] ?? [] as $type => $rows) {
            foreach ($rows as $row) {
                HistoricalBenchmarkBreakdown::create([
                    'historical_benchmark_id' => $benchmark->id,
                    'type' => $type,
                    'segment' => $row['segment'],
                    'leads' => $row['leads'],
                    'cpl' => $row['cpl'],
                    // The form sends percentages, the table stores fractions (15% = 0.150)
                    'conversion_rate' => $row['conversion_rate'] / 100,
                ]);
            }
        }

        return response()->json([
            'message' => 'Benchmark created successfully.',
            'id' => $benchmark->id,
        ], 201);
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'exists:historical_benchmarks,id'],
            'period_start' => ['required', 'date_format:Y-m-d'],
            'period_end' => ['required', 'date_format:Y-m-d', 'after_or_equal:period_start'],
            'spend' => ['required', 'numeric', 'decimal:0,2', 'between:0,9999999999999'],
            'leads' => ['required', 'integer', 'between:0,1000000'],
            'qualified_leads' => ['required', 'integer', 'min:0', 'lte:leads'],
            'conversions' => ['required', 'integer', 'min:0', 'lte:qualified_leads'],
            'revenue' => ['required', 'numeric', 'decimal:0,2', 'between:0,9999999999999'],
            // breakdowns[Audience][0][segment], one list of rows per type
            'breakdowns' => ['nullable', 'array:Audience,Location,Language,Creative'],
            'breakdowns.*' => ['array', 'max:50', function (string $attribute, mixed $rows, Closure $fail) use ($request) {
                if (is_array($rows) && collect($rows)->sum(fn ($row) => (int) ($row['leads'] ?? 0)) > (int) $request->leads) {
                    $fail(str($attribute)->after('.').' breakdown leads can\'t add up to more than the total leads.');
                }
            }],
            'breakdowns.*.*' => ['array:segment,leads,cpl,conversion_rate'],
            'breakdowns.*.*.segment' => ['required', 'string', 'max:150'],
            'breakdowns.*.*.leads' => ['required', 'integer', 'between:0,1000000'],
            'breakdowns.*.*.cpl' => ['required', 'numeric', 'decimal:0,2', 'between:0,9999999999999'],
            'breakdowns.*.*.conversion_rate' => ['required', 'numeric', 'decimal:0,1', 'between:0,100'],
        ], [
            'qualified_leads.lte' => "Qualified leads can't be more than leads.",
            'conversions.lte' => "Conversions can't be more than qualified leads.",
        ], [
            'breakdowns.*.*.segment' => 'breakdown segment',
            'breakdowns.*.*.leads' => 'breakdown leads',
            'breakdowns.*.*.cpl' => 'breakdown CPL',
            'breakdowns.*.*.conversion_rate' => 'breakdown conversion rate',
        ]);

        $benchmark = HistoricalBenchmark::findOrFail($validated['id']);

        $benchmark->update([
            'period_start' => $validated['period_start'],
            'period_end' => $validated['period_end'],
            'spend' => $validated['spend'],
            'leads' => $validated['leads'],
            'qualified_leads' => $validated['qualified_leads'],
            'conversions' => $validated['conversions'],
            'revenue' => $validated['revenue'],
        ]);

        // The form sends every row, so the saved ones are replaced
        $benchmark->breakdowns()->delete();

        foreach ($validated['breakdowns'] ?? [] as $type => $rows) {
            foreach ($rows as $row) {
                HistoricalBenchmarkBreakdown::create([
                    'historical_benchmark_id' => $benchmark->id,
                    'type' => $type,
                    'segment' => $row['segment'],
                    'leads' => $row['leads'],
                    'cpl' => $row['cpl'],
                    // The form sends percentages, the table stores fractions (15% = 0.150)
                    'conversion_rate' => $row['conversion_rate'] / 100,
                ]);
            }
        }

        return response()->json([
            'message' => 'Benchmark updated successfully.',
            'id' => $benchmark->id,
        ]);
    }

    public function destroy(HistoricalBenchmark $historicalBenchmark): JsonResponse
    {
        $historicalBenchmark->delete();

        return response()->json([
            'message' => 'Benchmark deleted successfully.',
        ]);
    }
}
