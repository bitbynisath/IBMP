<?php

namespace Tests\Feature;

use App\Models\HistoricalBenchmark;
use App\Models\MarketingPlan;
use App\Models\MarketingPlanStatusHistory;
use App\Models\User;
use App\Support\MarketingPlanCalculator;
use App\Support\MarketingPlanHistory;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class MarketingPlanTest extends TestCase
{
    use RefreshDatabase;

    private const ALL = ['view', 'add', 'update', 'delete', 'approve'];

    protected function setUp(): void
    {
        parent::setUp();
        // Fixed date, so the plan dates below never fall in the past
        $this->travelTo(now()->setDate(2026, 12, 15));
        $this->seed(PermissionSeeder::class);
    }

    /** @param array<int, string> $abilities */
    private function userWith(array $abilities = self::ALL): User
    {
        $user = User::factory()->create();
        $user->givePermissionTo(array_map(fn ($ability) => "$ability marketing plans", $abilities));

        return $user;
    }

    /** @param array<string, mixed> $overrides */
    private function form(array $overrides = []): array
    {
        return [
            'save_type' => 'draft',
            'name' => '2027 Intake',
            'objective' => 'Lead Generation',
            'period_start' => '2027-01-01',
            'period_end' => '2027-03-31',
            'lead_to_qualified_rate' => 40,
            'qualified_to_conversion_rate' => 25,
            'assumption_source' => 'Industry',
            'target_enrollment' => 100,
            'target_revenue' => 5000000,
            'expected_cpl' => 500,
            'testing_reserve' => 50000,
            ...$overrides,
        ];
    }

    /** @param array<string, mixed> $overrides */
    private function plan(array $overrides = []): MarketingPlan
    {
        return MarketingPlan::create([
            ...$this->form(),
            'lead_to_qualified_rate' => 0.4,
            'qualified_to_conversion_rate' => 0.25,
            'status' => 'Draft',
            'version' => 1,
            'created_by' => User::factory()->create()->id,
            ...$overrides,
        ]);
    }

    public function test_figures_are_calculated_without_rounding_errors(): void
    {
        $figures = MarketingPlanCalculator::calculate(100, 0.4, 0.25, 500, 50000);

        $this->assertSame(1000, $figures['leads']);
        $this->assertSame(400, $figures['qualified']);
        $this->assertSame(550000.0, $figures['ceiling']);
        $this->assertSame(5500.0, $figures['cost_per_enrollment']);
        $this->assertSame(0, MarketingPlanCalculator::calculate(100, 0, 0.25, 500, 0)['leads']);
    }

    public function test_every_route_needs_its_permission(): void
    {
        $plan = $this->plan();
        $this->get('/marketing-plans')->assertRedirect('/login');
        $this->actingAs(User::factory()->create());

        foreach (['', '/benchmarks', "/{$plan->id}"] as $path) {
            $this->get('/marketing-plans'.$path)->assertForbidden();
        }
        foreach (['submit', 'approve', 'reject', 'activate', 'close'] as $action) {
            $this->postJson("/marketing-plans/{$plan->id}/$action")->assertForbidden();
        }
        $this->postJson('/marketing-plans', $this->form())->assertForbidden();
        $this->putJson('/marketing-plans/update', ['id' => $plan->id])->assertForbidden();
        $this->deleteJson("/marketing-plans/{$plan->id}")->assertForbidden();

        // Updating doesn't include approving.
        $this->actingAs($this->userWith(['view', 'add', 'update', 'delete']));
        $this->postJson("/marketing-plans/{$plan->id}/approve")->assertForbidden();
        $this->postJson("/marketing-plans/{$plan->id}/reject")->assertForbidden();
    }

    public function test_a_plan_is_added_as_a_draft_with_fraction_rates(): void
    {
        $user = $this->userWith();

        $this->actingAs($user)->postJson('/marketing-plans', $this->form(['lead_to_qualified_rate' => 12.5, 'status' => 'Active', 'version' => 9]))
            ->assertCreated()
            ->assertJsonPath('summary.total', 1)
            ->assertJsonPath('summary.counts.Draft', 1);

        $plan = MarketingPlan::sole();
        $this->assertSame('0.125', $plan->lead_to_qualified_rate);
        $this->assertSame('Draft', $plan->status);
        $this->assertSame(1, $plan->version);
        $this->assertSame($user->id, $plan->created_by);
    }

    public function test_form_validation(): void
    {
        $this->actingAs($this->userWith())->postJson('/marketing-plans', $this->form([
            'save_type' => 'submit',
            'name' => '',
            'period_end' => '2026-12-31',
            'lead_to_qualified_rate' => 0,
            'qualified_to_conversion_rate' => 33.33,
            'assumption_source' => 'Manual',
            'target_enrollment' => 0,
        ]))->assertJsonValidationErrors([
            'name', 'period_end', 'lead_to_qualified_rate', 'qualified_to_conversion_rate', 'assumption_note', 'target_enrollment',
        ]);
    }

    public function test_a_draft_needs_only_a_name(): void
    {
        $this->actingAs($this->userWith());
        $draft = ['save_type' => 'draft', 'assumption_source' => 'Manual'];

        $this->postJson('/marketing-plans', $draft)->assertJsonValidationErrors('name');
        $this->postJson('/marketing-plans', $draft + ['name' => 'Idea', 'target_revenue' => 'lots'])->assertJsonValidationErrors('target_revenue');
        $this->postJson('/marketing-plans', $draft + ['name' => 'Idea', 'period_end' => '2027-03-31'])
            ->assertCreated()->assertJsonPath('message', 'Plan saved as draft');

        $plan = MarketingPlan::sole();
        $this->assertSame('Draft', $plan->status);
        $this->assertNull($plan->lead_to_qualified_rate);
        $this->assertNull($plan->target_enrollment);

        // Empty values show as "—" and stay empty in the Edit form
        $row = $this->getJson('/marketing-plans?draw=1', ['X-Requested-With' => 'XMLHttpRequest'])->assertOk()->json('data.0');
        $this->assertSame(['— – 31 Mar 2027', '—', '—', '—'], [$row['period'], $row['target_enrollment'], $row['target_revenue'], $row['working_ceiling']]);
        $details = json_decode($row['details'], true);
        $this->assertSame(['', null, '', '2027-03-31'], [$details['lead_to_qualified_rate'], $details['target_enrollment'], $details['target_revenue'], $details['period_end']]);
        $this->get("/marketing-plans/{$plan->id}")->assertOk()->assertSee('data-lead_to_qualified_rate=""', false);

        $this->postJson("/marketing-plans/{$plan->id}/submit")->assertStatus(422);
        $this->assertSame('Draft', $plan->refresh()->status);
    }

    public function test_submitting_the_form_needs_every_field(): void
    {
        $this->actingAs($this->userWith());
        $required = ['name', 'period_start', 'period_end', 'lead_to_qualified_rate', 'qualified_to_conversion_rate',
            'assumption_note', 'target_enrollment', 'target_revenue', 'expected_cpl', 'testing_reserve'];

        $this->postJson('/marketing-plans', ['save_type' => 'submit', 'assumption_source' => 'Manual'])->assertJsonValidationErrors($required);
        $this->postJson('/marketing-plans', $this->form(['save_type' => 'submit']))
            ->assertCreated()->assertJsonPath('message', 'Plan submitted for approval');
        $this->assertSame('Pending Approval', MarketingPlan::sole()->status);

        $plan = $this->plan(['status' => 'Rejected', 'approval_comment' => 'Too costly']);
        $this->putJson('/marketing-plans/update', ['id' => $plan->id, 'save_type' => 'submit', 'assumption_source' => 'Manual'])->assertJsonValidationErrors($required);
        $this->putJson('/marketing-plans/update', $this->form(['id' => $plan->id, 'save_type' => 'submit']))->assertOk();
        $plan->refresh();
        $this->assertSame(['Pending Approval', 2, null], [$plan->status, $plan->version, $plan->approval_comment]);
    }

    public function test_only_a_new_plan_must_start_today_or_later(): void
    {
        $this->actingAs($this->userWith());

        $this->postJson(route('marketing-plans.store'), $this->form(['period_start' => '2026-12-14']))
            ->assertJsonValidationErrors('period_start');
        $this->postJson(route('marketing-plans.store'), $this->form(['period_start' => '2026-12-15']))->assertCreated();

        $this->putJson(route('marketing-plans.update'), $this->form(['id' => $this->plan()->id, 'period_start' => '2026-10-01']))
            ->assertOk();
    }

    /** @return array<string, array{string, string, int}> */
    public static function editCases(): array
    {
        return [
            'draft keeps its version' => ['Draft', 'Draft', 1],
            'pending goes back to draft' => ['Pending Approval', 'Draft', 1],
            'approved gets a new version' => ['Approved', 'Draft', 2],
            'active gets a new version' => ['Active', 'Draft', 2],
            'rejected gets a new version' => ['Rejected', 'Draft', 2],
        ];
    }

    #[DataProvider('editCases')]
    public function test_editing(string $status, string $newStatus, int $newVersion): void
    {
        $user = $this->userWith();
        $reviewed = in_array($status, ['Approved', 'Active', 'Rejected'], true);
        $plan = $this->plan(['status' => $status] + ($reviewed
            ? ['approved_by' => $user->id, 'approved_at' => now(), 'approval_comment' => 'Noted']
            : []));

        $this->actingAs($user)->putJson('/marketing-plans/update', $this->form(['id' => $plan->id, 'name' => 'Renamed']))->assertOk();

        $plan->refresh();
        $this->assertSame(['Renamed', $newStatus, $newVersion], [$plan->name, $plan->status, $plan->version]);
        $this->assertNull($plan->approved_by);
        $this->assertNull($plan->approved_at);
        $this->assertNull($plan->approval_comment);
    }

    public function test_a_closed_plan_cannot_be_edited(): void
    {
        $plan = $this->plan(['status' => 'Closed']);

        $this->actingAs($this->userWith())->putJson('/marketing-plans/update', $this->form(['id' => $plan->id, 'name' => 'Renamed']))->assertStatus(422);
        $this->assertSame('2027 Intake', $plan->refresh()->name);
    }

    public function test_workflow_and_invalid_transitions(): void
    {
        $user = $this->userWith();
        $plan = $this->plan();
        $this->actingAs($user);

        $this->postJson("/marketing-plans/{$plan->id}/activate")->assertStatus(422);
        $this->postJson("/marketing-plans/{$plan->id}/submit")->assertOk();
        $this->postJson("/marketing-plans/{$plan->id}/submit")->assertStatus(422);

        $review = ['updated_at' => $plan->refresh()->updated_at->timestamp];
        $this->postJson("/marketing-plans/{$plan->id}/reject", $review)->assertJsonValidationErrors('comment');
        $this->postJson("/marketing-plans/{$plan->id}/approve", ['updated_at' => 1])->assertStatus(422);
        $this->postJson("/marketing-plans/{$plan->id}/reject", ['comment' => 'No', 'updated_at' => 1])->assertStatus(422);
        $this->postJson("/marketing-plans/{$plan->id}/approve", ['comment' => 'Ignored'] + $review)->assertOk()->assertJsonPath('message', 'Plan approved');
        $this->assertNull($plan->refresh()->approval_comment);
        $this->postJson("/marketing-plans/{$plan->id}/approve", $review)->assertStatus(422);
        $this->postJson("/marketing-plans/{$plan->id}/reject", ['comment' => 'No'] + $review)->assertStatus(422);
        $this->assertSame(550000.0, MarketingPlanCalculator::summary()['ceiling']);
        $this->assertSame($user->id, $plan->refresh()->approved_by);

        $this->postJson("/marketing-plans/{$plan->id}/close")->assertStatus(422);
        $this->postJson("/marketing-plans/{$plan->id}/activate")->assertOk();
        $this->postJson("/marketing-plans/{$plan->id}/close")->assertOk();
        $this->assertSame('Closed', $plan->refresh()->status);
    }

    public function test_summary_counts_plans_added_in_the_last_30_days(): void
    {
        $this->plan(['status' => 'Active']);
        $this->plan()->forceFill(['created_at' => now()->subDays(30)])->save();
        $this->plan()->forceFill(['created_at' => now()->subDays(31)])->save();

        $summary = MarketingPlanCalculator::summary();
        $this->assertSame(3, $summary['total']);
        $this->assertSame(2, $summary['recent']);

        $this->actingAs($this->userWith())->get('/marketing-plans')->assertOk()
            ->assertSee('<span id="recent-plans">2</span> added in the last 30 days', false)
            ->assertSee('aria-label="Active plans: 1"', false);
    }

    public function test_a_rejected_plan_can_be_submitted_again(): void
    {
        $plan = $this->plan(['status' => 'Pending Approval']);
        $this->actingAs($this->userWith());

        $this->postJson("/marketing-plans/{$plan->id}/reject", [
            'comment' => 'Too costly', 'updated_at' => $plan->updated_at->timestamp,
        ])->assertOk();
        $this->get("/marketing-plans/{$plan->id}")->assertOk()->assertSee('Too costly')->assertSee('Rejected by');

        $this->postJson("/marketing-plans/{$plan->id}/submit")->assertOk();
        $this->assertNull($plan->refresh()->approval_comment);
    }

    public function test_only_draft_and_rejected_plans_can_be_deleted(): void
    {
        $this->actingAs($this->userWith());

        foreach (['Draft' => 200, 'Rejected' => 200, 'Pending Approval' => 422, 'Approved' => 422, 'Active' => 422, 'Closed' => 422] as $status => $code) {
            $plan = $this->plan(['status' => $status]);
            $this->deleteJson("/marketing-plans/{$plan->id}")->assertStatus($code);
            $this->assertSame($code === 422, MarketingPlan::whereKey($plan->id)->exists());
        }
    }

    public function test_table_filters_search_and_escaping(): void
    {
        $this->actingAs($this->userWith());
        $first = $this->plan(['name' => '<script>x</script>', 'objective' => 'Awareness']);
        $second = $this->plan(['name' => 'Year-End', 'status' => 'Active', 'period_start' => '2026-10-01', 'period_end' => '2026-12-31']);

        $columns = [
            ['data' => 'plan', 'name' => 'name', 'searchable' => 'true', 'orderable' => 'true'],
            ['data' => 'status_badge', 'name' => 'status', 'searchable' => 'true', 'orderable' => 'true'],
            ['data' => 'created_by_avatar', 'name' => 'creator.name', 'searchable' => 'true', 'orderable' => 'false'],
        ];
        $ids = fn (array $query) => $this->getJson('/marketing-plans?'.http_build_query(['draw' => 1, 'columns' => $columns] + $query), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()->json('data.*.id');

        $this->assertSame([$second->id, $first->id], $ids([])); // newest first
        $this->assertSame([$second->id], $ids(['statuses' => 'Approved,Active']));
        $this->assertSame([$first->id], $ids(['period_from' => '2027-01-01']));
        $this->assertSame([$second->id], $ids(['period_to' => '2026-12-31']));
        $this->assertSame([$first->id], $ids(['search' => ['value' => 'awareness']]));

        $row = $this->getJson('/marketing-plans?draw=1&period_from=2027-01-01', ['X-Requested-With' => 'XMLHttpRequest'])->json('data.0');
        $this->assertStringNotContainsString('<script>', $row['plan'].$row['actions']);
        $this->assertSame('550,000', $row['working_ceiling']);
        // The Edit form gets the name exactly as it was typed
        $this->assertSame('<script>x</script>', json_decode($row['details'], true)['name']);
        $this->assertStringNotContainsString('data-name', $row['actions']);
    }

    public function test_menu_shows_only_what_the_user_may_do(): void
    {
        $this->plan();
        $actions = fn (array $abilities) => $this->actingAs($this->userWith($abilities))->getJson('/marketing-plans?draw=1', ['X-Requested-With' => 'XMLHttpRequest'])->json('data.0.actions');

        $this->assertStringNotContainsString('btn-edit', $actions(['view']));
        $this->assertStringNotContainsString('btn-delete', $actions(['view', 'update']));
        $this->assertStringContainsString('btn-delete', $actions(['view', 'delete']));
    }

    public function test_pages_load_for_every_status(): void
    {
        $this->actingAs($this->userWith());
        $this->get('/marketing-plans')->assertOk()->assertSee('New Plan');

        foreach (['Draft', 'Pending Approval', 'Approved', 'Active', 'Rejected', 'Closed'] as $status) {
            $this->get('/marketing-plans/'.$this->plan(['status' => $status])->id)->assertOk()->assertSee($status);
        }
    }

    /** The steps on the detail page; the current one is marked with *. */
    private function steps(MarketingPlan $plan): string
    {
        $html = $this->get('/marketing-plans/'.$plan->id)->assertOk()->getContent();
        preg_match('/<ol class="mp-steps.*?<\/ol>/s', $html, $list);
        preg_match_all('/<li(.*?)>(.*?)<\/li>/s', $list[0], $items, PREG_SET_ORDER);

        return implode(' > ', array_map(fn ($item) => trim(strip_tags($item[2])).(str_contains($item[1], 'aria-current') ? '*' : ''), $items));
    }

    public function test_steps_start_from_draft_when_first_saved_as_draft(): void
    {
        $this->actingAs($this->userWith());
        $this->postJson('/marketing-plans', $this->form(['save_type' => 'draft']))->assertCreated();
        $plan = MarketingPlan::sole();
        $this->assertSame('Draft* > Submitted > Pending approval > Approved > Active > Closed', $this->steps($plan));

        $this->travel(1)->minutes();
        $this->postJson("/marketing-plans/{$plan->id}/submit")->assertOk();
        $this->assertSame('Draft > Submitted > Pending approval* > Approved > Active > Closed', $this->steps($plan));

        $this->postJson("/marketing-plans/{$plan->id}/reject", ['comment' => 'No', 'updated_at' => $plan->refresh()->updated_at->timestamp])->assertOk();
        $this->assertSame('Draft > Submitted > Pending approval > Rejected* > Active > Closed', $this->steps($plan));
    }

    public function test_steps_start_from_submitted_when_submitted_straight_away(): void
    {
        $this->actingAs($this->userWith());
        $this->postJson('/marketing-plans', $this->form(['save_type' => 'submit']))->assertCreated();
        $plan = MarketingPlan::sole();
        $this->assertSame('Submitted > Pending approval* > Approved > Active > Closed', $this->steps($plan));

        // Back in draft later: the start stays the same
        $this->putJson('/marketing-plans/update', $this->form(['id' => $plan->id, 'save_type' => 'draft']))->assertOk();
        $this->assertSame('Submitted > Pending approval > Approved > Active > Closed', $this->steps($plan));
    }

    public function test_steps_of_plans_from_before_the_history(): void
    {
        $this->actingAs($this->userWith());

        $this->assertStringStartsWith('Draft* > Submitted', $this->steps($this->plan()));
        $this->assertStringStartsWith('Submitted > Pending approval*', $this->steps($this->plan(['status' => 'Pending Approval'])));
    }

    /** @return array<int, array<int, mixed>> */
    private function history(): array
    {
        return MarketingPlanStatusHistory::orderBy('id')->get()
            ->map(fn ($row) => [$row->event, $row->from_status, $row->to_status, $row->version])->all();
    }

    public function test_every_status_change_is_recorded(): void
    {
        $user = $this->userWith();
        $this->actingAs($user);
        $this->postJson('/marketing-plans', $this->form())->assertCreated();
        $plan = MarketingPlan::sole();
        $review = fn () => ['updated_at' => $plan->refresh()->updated_at->timestamp];

        $this->postJson("/marketing-plans/{$plan->id}/submit")->assertOk();
        $this->postJson("/marketing-plans/{$plan->id}/reject", ['comment' => 'Too costly'] + $review())->assertOk();
        $this->putJson('/marketing-plans/update', $this->form(['id' => $plan->id, 'save_type' => 'submit', 'expected_cpl' => 400]))->assertOk();
        $this->postJson("/marketing-plans/{$plan->id}/approve", $review())->assertOk();
        $this->postJson("/marketing-plans/{$plan->id}/activate")->assertOk();
        $this->postJson("/marketing-plans/{$plan->id}/close")->assertOk();
        $this->postJson("/marketing-plans/{$plan->id}/close")->assertStatus(422); // refused: no row

        $this->assertSame([
            ['created', null, 'Draft', 1],
            ['submitted', 'Draft', 'Pending Approval', 1],
            ['rejected', 'Pending Approval', 'Rejected', 1],
            ['revised', 'Rejected', 'Draft', 2],
            ['submitted', 'Draft', 'Pending Approval', 2],
            ['approved', 'Pending Approval', 'Approved', 2],
            ['activated', 'Approved', 'Active', 2],
            ['closed', 'Active', 'Closed', 2],
        ], $this->history());
        $this->assertSame('Too costly', MarketingPlanStatusHistory::firstWhere('event', 'rejected')->comment);
        $this->assertSame("Expected CPL|LKR 500|LKR 400\nWorking ceiling|LKR 550,000|LKR 450,000", MarketingPlanStatusHistory::firstWhere('event', 'revised')->changes_summary);
        $this->assertSame([$user->id], MarketingPlanStatusHistory::distinct()->pluck('changed_by')->all());
    }

    public function test_edits_are_recorded_only_when_something_changed(): void
    {
        $this->actingAs($this->userWith());
        $plan = $this->plan();
        $save = fn (array $fields = []) => $this->putJson('/marketing-plans/update', $this->form(['id' => $plan->id] + $fields))->assertOk();

        $save(); // same draft again
        $this->assertSame([], $this->history());

        $save(['name' => 'A|B', 'period_end' => null, 'lead_to_qualified_rate' => null, 'save_type' => 'draft']);
        $this->assertSame([['revised', 'Draft', 'Draft', 1]], $this->history());
        $this->assertSame(
            "Plan name|2027 Intake|A¦B\nPeriod|1 Jan 2027 – 31 Mar 2027|1 Jan 2027 – —\nLead → qualified|40%|—\nWorking ceiling|LKR 550,000|—",
            MarketingPlanStatusHistory::sole()->changes_summary
        );

        $save(['save_type' => 'submit']); // filled in again and submitted
        $save(['save_type' => 'submit']); // pending, nothing changed
        $this->assertCount(3, $this->history());

        $save(); // taken back without changes
        $this->assertSame(['revised', 'Pending Approval', 'Draft', 1], $this->history()[3]);
        $this->assertNull(MarketingPlanStatusHistory::latest('id')->first()->changes_summary);

        $save(['save_type' => 'submit']); // only submitted
        $this->assertSame(['submitted', 'Draft', 'Pending Approval', 1], $this->history()[4]);
        $this->assertCount(5, $this->history());
    }

    public function test_submitting_a_new_plan_records_two_events_and_deleting_removes_them(): void
    {
        $this->actingAs($this->userWith());
        $this->postJson('/marketing-plans', $this->form(['save_type' => 'submit']))->assertCreated();
        $this->assertSame([['created', null, 'Draft', 1], ['submitted', 'Draft', 'Pending Approval', 1]], $this->history());

        $plan = MarketingPlan::sole();
        $this->putJson('/marketing-plans/update', $this->form(['id' => $plan->id]))->assertOk();
        $this->deleteJson("/marketing-plans/{$plan->id}")->assertOk();
        $this->assertSame([], $this->history());
    }

    /** @param array<string, mixed> $row */
    private function record(MarketingPlan $plan, User $user, string $event, string $to, array $row = []): void
    {
        $this->travel(1)->minutes();
        MarketingPlanStatusHistory::create($row + [
            'marketing_plan_id' => $plan->id, 'event' => $event, 'to_status' => $to, 'version' => 1, 'changed_by' => $user->id,
        ]);
    }

    public function test_timeline_merges_edits_and_resubmissions(): void
    {
        [$nimal, $kamal] = User::factory(2)->create();
        $plan = $this->plan();
        $titles = fn () => array_column(MarketingPlanHistory::timeline($plan->refresh()), 'title');

        $this->record($plan, $nimal, 'created', 'Draft');
        $this->record($plan, $nimal, 'revised', 'Draft', ['from_status' => 'Draft', 'changes_summary' => "Expected CPL|LKR 1|LKR 2\nObjective|A|B"]);
        $this->record($plan, $nimal, 'revised', 'Draft', ['from_status' => 'Draft', 'changes_summary' => "Expected CPL|LKR 2|LKR 3\nObjective|B|A"]);
        $this->record($plan, $kamal, 'revised', 'Draft', ['from_status' => 'Draft', 'changes_summary' => 'Objective|A|C']);
        $this->record($plan, $kamal, 'submitted', 'Pending Approval');
        $this->assertSame(['Plan created as a draft', 'Revised', 'Revised', 'Sent for approval'], $titles());
        $this->assertSame(['Expected CPL' => ['LKR 1', 'LKR 3']], MarketingPlanHistory::timeline($plan)[1]['changes']);

        $this->record($plan, $kamal, 'rejected', 'Rejected');
        $this->record($plan, $nimal, 'revised', 'Draft', ['from_status' => 'Rejected', 'version' => 2]);
        $this->record($plan, $nimal, 'submitted', 'Pending Approval', ['version' => 2]);
        $this->record($plan, $kamal, 'approved', 'Approved', ['version' => 2]);
        $this->record($plan, $nimal, 'revised', 'Draft', ['from_status' => 'Approved', 'version' => 3, 'changes_summary' => 'Objective|C|D']);
        $this->assertSame(['Rejected', 'Revised and resubmitted', 'Approved', 'Revised · returned to draft'], array_slice($titles(), 4));
        $this->assertSame(2, MarketingPlanHistory::timeline($plan)[5]['version']);
    }

    public function test_plans_from_before_the_history_show_what_is_known(): void
    {
        $user = $this->userWith();
        $this->actingAs($user);
        $titles = fn (MarketingPlan $plan) => array_column(MarketingPlanHistory::timeline($plan->fresh()), 'title');
        $reviewed = ['approved_by' => $user->id, 'approved_at' => now()];

        $this->assertSame(['Plan created'], $titles($this->plan()));
        $rejected = $this->plan(['status' => 'Rejected', 'approval_comment' => 'Too costly'] + $reviewed);
        $this->assertSame(['Plan created', 'Rejected'], $titles($rejected));
        $this->get("/marketing-plans/{$rejected->id}")->assertOk()
            ->assertSee("Earlier changes weren't recorded.", false)->assertSee('“Too costly”')->assertSee('Now: Rejected, needs revision');

        // Changes made from now on are added to it
        $this->putJson('/marketing-plans/update', $this->form(['id' => $rejected->id, 'save_type' => 'submit', 'expected_cpl' => 400]))->assertOk();
        $this->assertSame(['Plan created', 'Revised and resubmitted'], $titles($rejected));

        $approved = $this->plan(['status' => 'Approved'] + $reviewed);
        $this->postJson("/marketing-plans/{$approved->id}/activate")->assertOk();
        $this->assertSame(['Plan created', 'Approved', 'Activated'], $titles($approved));
    }

    public function test_only_the_latest_six_events_are_shown_first(): void
    {
        $user = $this->userWith();
        $plan = $this->plan();
        $this->record($plan, $user, 'created', 'Draft');
        foreach (range(1, 3) as $ignored) {
            $this->record($plan, $user, 'submitted', 'Pending Approval');
            $this->record($plan, $user, 'rejected', 'Rejected');
        }

        $this->actingAs($user)->get("/marketing-plans/{$plan->id}")->assertOk()->assertSee('Show 1 earlier event<', false);
        MarketingPlanStatusHistory::latest('id')->first()->delete();
        $this->get("/marketing-plans/{$plan->id}")->assertOk()->assertDontSee('btn-link mp-timeline-earlier', false);
    }

    public function test_benchmarks_return_derived_rates(): void
    {
        $user = $this->userWith(['view']);
        $row = ['period_start' => '2026-01-01', 'period_end' => '2026-03-31', 'spend' => 100000, 'method' => 'Manual', 'created_by' => $user->id];
        HistoricalBenchmark::create($row + ['leads' => 0, 'qualified_leads' => 0, 'conversions' => 0]);
        HistoricalBenchmark::create($row + ['leads' => 200, 'qualified_leads' => 80, 'conversions' => 20]);

        $this->actingAs($user)->getJson('/marketing-plans/benchmarks')->assertOk()
            ->assertJsonPath('benchmarks.0.lead_to_qualified_rate', 40)
            ->assertJsonPath('benchmarks.0.qualified_to_conversion_rate', 25)
            ->assertJsonPath('benchmarks.0.cpl', 500)
            ->assertJsonPath('benchmarks.0.usable', true)
            ->assertJsonPath('benchmarks.1.usable', false);
    }
}
