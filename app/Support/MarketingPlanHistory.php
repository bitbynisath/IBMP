<?php

namespace App\Support;

use App\Models\MarketingPlan;
use App\Models\MarketingPlanStatusHistory;

/**
 * Text for the status history of a marketing plan.
 */
class MarketingPlanHistory
{
    /**
     * The plan's fields as people read them, e.g. "Expected CPL" => "LKR 1,350".
     *
     * @return array<string, string>
     */
    public static function values(MarketingPlan $plan): array
    {
        $money = fn ($amount) => $amount === null ? '—' : 'LKR '.MarketingPlanCalculator::money($amount);
        $percent = fn ($rate) => $rate === null ? '—' : MarketingPlanCalculator::percent($rate);
        $date = fn ($date) => $date?->format('j M Y') ?? '—';

        return [
            'Plan name' => $plan->name,
            'Objective' => $plan->objective ?? '—',
            'Period' => $plan->period_start || $plan->period_end ? $date($plan->period_start).' – '.$date($plan->period_end) : '—',
            'Lead → qualified' => $percent($plan->lead_to_qualified_rate),
            'Qualified → enrolled' => $percent($plan->qualified_to_conversion_rate),
            'Assumption source' => $plan->assumption_source,
            'Assumption note' => $plan->assumption_note ?? '—',
            'Target enrollment' => $plan->target_enrollment === null ? '—' : number_format($plan->target_enrollment),
            'Target revenue' => $money($plan->target_revenue),
            'Expected CPL' => $money($plan->expected_cpl),
            'Testing reserve' => $money($plan->testing_reserve),
            'Working ceiling' => $money(MarketingPlanCalculator::hasFigures($plan) ? MarketingPlanCalculator::forPlan($plan)['ceiling'] : null),
        ];
    }

    /**
     * One changed field per line: "Expected CPL|LKR 1,350|LKR 1,200". Null when nothing changed.
     *
     * @param  array<string, string>  $old
     * @param  array<string, string>  $new
     */
    public static function changes(array $old, array $new): ?string
    {
        $lines = [];

        foreach ($new as $label => $value) {
            if ($old[$label] !== $value) {
                // "|" and line breaks separate the parts, so they can't be inside a value
                $lines[] = $label.'|'.str_replace(['|', "\r", "\n"], ['¦', '', ' '], $old[$label])
                    .'|'.str_replace(['|', "\r", "\n"], ['¦', '', ' '], $value);
            }
        }

        return $lines ? implode("\n", $lines) : null;
    }

    /**
     * The events for the detail page, oldest first. Only the display is tidied up, the rows stay as recorded:
     * - edits by the same person with nothing in between become one
     * - an edit and the submission right after it become "Revised and resubmitted"
     *
     * @return array<int, array<string, mixed>>
     */
    public static function timeline(MarketingPlan $plan): array
    {
        $rows = $plan->statusHistories->sortBy('id')->values();
        $events = self::isFullyRecorded($plan) ? [] : self::eventsFromPlan($plan);
        // A plan that started before the history may have been submitted already
        $submittedBefore = ! in_array($rows->first()?->from_status, [null, 'Draft']);

        foreach ($rows as $row) {
            $last = array_key_last($events);
            $afterOwnEdit = $last !== null && $events[$last]['event'] === 'revised' && $events[$last]['user']->is($row->changedBy);

            if ($row->event === 'revised' && $afterOwnEdit) {
                $events[$last]['changes'] = self::mergeChanges($events[$last]['changes'], self::readChanges($row));
                $events[$last]['version'] = $row->version;
                $events[$last]['at'] = $row->created_at;

                continue;
            }

            if ($row->event === 'submitted' && $afterOwnEdit && $submittedBefore) {
                $events[$last]['event'] = 'resubmitted';
                $events[$last]['title'] = 'Revised and resubmitted';
                $events[$last]['at'] = $row->created_at;

                continue;
            }

            $changes = self::readChanges($row);

            $events[] = [
                'event' => $row->event,
                'title' => match ($row->event) {
                    'created' => self::startedAsDraft($plan) ? 'Plan created as a draft' : 'Plan created',
                    'submitted' => 'Sent for approval',
                    'revised' => match (true) {
                        ! in_array($row->from_status, ['Pending Approval', 'Approved', 'Active']) => 'Revised',
                        $changes === [] => 'Returned to draft',
                        default => 'Revised · returned to draft',
                    },
                    'approved' => 'Approved',
                    'rejected' => 'Rejected',
                    'activated' => 'Activated',
                    default => 'Closed',
                },
                'version' => in_array($row->event, ['created', 'revised']) ? $row->version : null,
                'comment' => $row->comment,
                'changes' => $changes,
                'user' => $row->changedBy,
                'at' => $row->created_at,
            ];

            $submittedBefore = $submittedBefore || $row->event === 'submitted';
        }

        return $events;
    }

    /** False for a plan that was created before its history was recorded. */
    public static function isFullyRecorded(MarketingPlan $plan): bool
    {
        return $plan->statusHistories->sortBy('id')->first()?->event === 'created';
    }

    /** True when the plan was first saved as a draft, false when it was submitted straight away. */
    public static function startedAsDraft(MarketingPlan $plan): bool
    {
        [$first, $second] = $plan->statusHistories->sortBy('id')->values()->pad(2, null);

        if (! self::isFullyRecorded($plan)) {
            // Created before the history: go by the oldest status that is known
            return ($first ? $first->from_status : $plan->status) === 'Draft';
        }

        // "Submit for approval" in the Add form records both events at once
        return $second?->event !== 'submitted' || $first->created_at->diffInSeconds($second->created_at) > 2;
    }

    /** Text of the "Now" marker at the end of the timeline. */
    public static function now(MarketingPlan $plan): string
    {
        return $plan->status.', '.match ($plan->status) {
            'Draft' => 'not sent for approval yet',
            'Pending Approval' => 'waiting for a decision',
            'Approved' => 'ready to be activated',
            'Rejected' => 'needs revision',
            'Active' => 'running',
            default => 'finished',
        };
    }

    /**
     * What the plan itself still knows about the time before its history was recorded.
     *
     * @return array<int, array<string, mixed>>
     */
    private static function eventsFromPlan(MarketingPlan $plan): array
    {
        $events = [[
            'event' => 'created',
            'title' => 'Plan created',
            'version' => 1,
            'comment' => null,
            'changes' => [],
            'user' => $plan->creator,
            'at' => $plan->created_at,
        ]];

        // The current approval or rejection, unless it was recorded
        if ($plan->approved_at && $plan->approver && ! $plan->statusHistories->contains(fn ($row) => in_array($row->event, ['approved', 'rejected']))) {
            $events[] = [
                'event' => $plan->status === 'Rejected' ? 'rejected' : 'approved',
                'title' => $plan->status === 'Rejected' ? 'Rejected' : 'Approved',
                'version' => null,
                'comment' => $plan->approval_comment,
                'changes' => [],
                'user' => $plan->approver,
                'at' => $plan->approved_at,
            ];
        }

        return $events;
    }

    /**
     * "Expected CPL|LKR 1,350|LKR 1,200" → ['Expected CPL' => ['LKR 1,350', 'LKR 1,200']]
     *
     * @return array<string, array{string, string}>
     */
    private static function readChanges(MarketingPlanStatusHistory $row): array
    {
        $changes = [];

        foreach (array_filter(explode("\n", (string) $row->changes_summary)) as $line) {
            [$label, $old, $new] = explode('|', $line);
            $changes[$label] = [$old, $new];
        }

        return $changes;
    }

    /**
     * First old value → last new value; a field that is back at its old value is left out.
     *
     * @param  array<string, array{string, string}>  $first
     * @param  array<string, array{string, string}>  $second
     * @return array<string, array{string, string}>
     */
    private static function mergeChanges(array $first, array $second): array
    {
        foreach ($second as $label => [$old, $new]) {
            $first[$label] = [$first[$label][0] ?? $old, $new];
        }

        return array_filter($first, fn ($change) => $change[0] !== $change[1]);
    }
}
