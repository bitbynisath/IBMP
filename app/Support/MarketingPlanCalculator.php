<?php

namespace App\Support;

use App\Models\HistoricalBenchmark;
use App\Models\MarketingPlan;

/**
 * Funnel and budget figures of a marketing plan. Nothing here is stored.
 * updateFunnel() in marketing-plans/index and show.blade.php mirrors calculate(): change them together.
 */
class MarketingPlanCalculator
{
    /**
     * Rates are fractions (0.25 = 25%) with 3 decimals, as stored.
     *
     * @return array{overall: float, leads: int, qualified: int, enrolled: int, base_media: float, reserve: float, ceiling: float, cost_per_enrollment: float}
     */
    public static function calculate(int $enrollment, float $leadToQualified, float $qualifiedToEnrolled, float $cpl, float $reserve): array
    {
        // Whole thousandths, so 100 / (0.4 × 0.25) is exactly 1,000 and never 1,001.
        $lq = (int) round($leadToQualified * 1000);
        $qc = (int) round($qualifiedToEnrolled * 1000);
        $valid = $enrollment > 0 && $lq > 0 && $qc > 0;

        $leads = $valid ? self::ceilDivide($enrollment * 1_000_000, $lq * $qc) : 0;
        $qualified = $valid ? self::ceilDivide($enrollment * 1000, $qc) : 0;
        $baseMedia = round($leads * $cpl, 2);
        $ceiling = round($baseMedia + $reserve, 2);

        return [
            'overall' => $lq * $qc / 1_000_000,
            'leads' => $leads,
            'qualified' => $qualified,
            'enrolled' => $enrollment,
            'base_media' => $baseMedia,
            'reserve' => $reserve,
            'ceiling' => $ceiling,
            'cost_per_enrollment' => $enrollment > 0 ? round($ceiling / $enrollment, 2) : 0.0,
        ];
    }

    /**
     * @return array{overall: float, leads: int, qualified: int, enrolled: int, base_media: float, reserve: float, ceiling: float, cost_per_enrollment: float}
     */
    public static function forPlan(MarketingPlan $plan): array
    {
        return self::calculate(
            (int) $plan->target_enrollment,
            (float) $plan->lead_to_qualified_rate,
            (float) $plan->qualified_to_conversion_rate,
            (float) $plan->expected_cpl,
            (float) $plan->testing_reserve,
        );
    }

    /** False while a draft misses a number the figures are calculated from. */
    public static function hasFigures(MarketingPlan $plan): bool
    {
        return ! in_array(null, [
            $plan->target_enrollment,
            $plan->lead_to_qualified_rate,
            $plan->qualified_to_conversion_rate,
            $plan->expected_cpl,
            $plan->testing_reserve,
        ], true);
    }

    /** A draft may be unfinished, a submitted plan may not. Same fields as "Submit for approval" in the form. */
    public static function isComplete(MarketingPlan $plan): bool
    {
        return self::hasFigures($plan)
            && $plan->period_start !== null
            && $plan->period_end !== null
            && $plan->target_revenue !== null
            && ($plan->assumption_source !== 'Manual' || $plan->assumption_note !== null);
    }

    /**
     * Numbers for the stat cards and status chips on the list page.
     *
     * @return array{total: int, recent: int, counts: array<string, int>, ceiling: float}
     */
    public static function summary(): array
    {
        // "recent" = added in the last 30 days
        $rows = MarketingPlan::query()
            ->selectRaw('status, count(*) as total, sum(case when created_at >= ? then 1 else 0 end) as recent', [now()->subDays(30)])
            ->groupBy('status')
            ->get();
        $counts = $rows->pluck('total', 'status');

        return [
            'total' => (int) $counts->sum(),
            'recent' => (int) $rows->sum('recent'),
            'counts' => collect(['Draft', 'Pending Approval', 'Approved', 'Active', 'Rejected', 'Closed'])
                ->mapWithKeys(fn ($status) => [$status => (int) ($counts[$status] ?? 0)])
                ->all(),
            'ceiling' => (float) MarketingPlan::whereIn('status', ['Approved', 'Active'])->get()
                ->sum(fn (MarketingPlan $plan) => self::forPlan($plan)['ceiling']),
        ];
    }

    /**
     * One past result for the "Load from benchmarks" picker (rates as percentages).
     *
     * @return array<string, mixed>
     */
    public static function forBenchmark(HistoricalBenchmark $benchmark): array
    {
        $leadRate = $benchmark->leads > 0 ? round($benchmark->qualified_leads / $benchmark->leads * 100, 1) : 0;
        $enrollRate = $benchmark->qualified_leads > 0 ? round($benchmark->conversions / $benchmark->qualified_leads * 100, 1) : 0;

        return [
            'id' => $benchmark->id,
            'period' => $benchmark->period_start->format('j M Y').' – '.$benchmark->period_end->format('j M Y'),
            'audience' => $benchmark->breakdowns->where('type', 'Audience')->implode('segment', ', '),
            'location' => $benchmark->breakdowns->where('type', 'Location')->implode('segment', ', '),
            'leads' => $benchmark->leads,
            'qualified_leads' => $benchmark->qualified_leads,
            'conversions' => $benchmark->conversions,
            'spend' => (float) $benchmark->spend,
            'lead_to_qualified_rate' => $leadRate,
            'qualified_to_conversion_rate' => $enrollRate,
            'cpl' => $benchmark->leads > 0 ? round($benchmark->spend / $benchmark->leads, 2) : 0,
            // Rates the form would refuse can't be chosen.
            'usable' => min($leadRate, $enrollRate) >= 0.1 && max($leadRate, $enrollRate) <= 100,
        ];
    }

    /** 1500000 → "1,500,000", 1500.5 → "1,500.50" */
    public static function money(float|string|null $amount): string
    {
        $amount = round((float) $amount, 2);

        return number_format($amount, floor($amount) === $amount ? 0 : 2);
    }

    /** 0.125 → "12.5%" */
    public static function percent(float|string $fraction): string
    {
        return round((float) $fraction * 100, 2).'%';
    }

    private static function ceilDivide(int $number, int $divisor): int
    {
        return intdiv($number + $divisor - 1, $divisor);
    }
}
