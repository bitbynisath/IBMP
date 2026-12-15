<?php

namespace Tests\Feature;

use App\Models\HistoricalBenchmark;
use App\Models\MarketingPlan;
use App\Models\User;
use App\Support\MarketingPlanCalculator;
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

        foreach (['', '/data', '/benchmarks', "/{$plan->id}"] as $path) {
            $this->get('/marketing-plans'.$path)->assertForbidden();
        }
        foreach (['submit', 'review', 'activate', 'close'] as $action) {
            $this->postJson("/marketing-plans/{$plan->id}/$action")->assertForbidden();
        }
        $this->postJson('/marketing-plans', $this->form())->assertForbidden();
        $this->putJson('/marketing-plans/update', ['id' => $plan->id])->assertForbidden();
        $this->deleteJson("/marketing-plans/{$plan->id}")->assertForbidden();

        // Updating doesn't include approving.
        $this->actingAs($this->userWith(['view', 'add', 'update', 'delete']))
            ->postJson("/marketing-plans/{$plan->id}/review")->assertForbidden();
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
        $this->postJson("/marketing-plans/{$plan->id}/review", ['decision' => 'Rejected'] + $review)->assertJsonValidationErrors('comment');
        $this->postJson("/marketing-plans/{$plan->id}/review", ['decision' => 'Approved', 'updated_at' => 1])->assertStatus(422);
        $this->postJson("/marketing-plans/{$plan->id}/review", ['decision' => 'Approved'] + $review)
            ->assertOk();
        $this->assertSame(550000.0, MarketingPlanCalculator::summary()['ceiling']);
        $this->assertSame($user->id, $plan->refresh()->approved_by);

        $this->postJson("/marketing-plans/{$plan->id}/close")->assertStatus(422);
        $this->postJson("/marketing-plans/{$plan->id}/activate")->assertOk();
        $this->postJson("/marketing-plans/{$plan->id}/close")->assertOk();
        $this->assertSame('Closed', $plan->refresh()->status);
    }

    public function test_a_rejected_plan_can_be_submitted_again(): void
    {
        $plan = $this->plan(['status' => 'Pending Approval']);
        $this->actingAs($this->userWith());

        $this->postJson("/marketing-plans/{$plan->id}/review", [
            'decision' => 'Rejected', 'comment' => 'Too costly', 'updated_at' => $plan->updated_at->timestamp,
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
        $ids = fn (array $query) => $this->getJson('/marketing-plans/data?'.http_build_query(['draw' => 1, 'columns' => $columns] + $query))
            ->assertOk()->json('data.*.id');

        $this->assertSame([$second->id, $first->id], $ids([])); // newest first
        $this->assertSame([$second->id], $ids(['statuses' => 'Approved,Active']));
        $this->assertSame([$first->id], $ids(['period_from' => '2027-01-01']));
        $this->assertSame([$second->id], $ids(['period_to' => '2026-12-31']));
        $this->assertSame([$first->id], $ids(['search' => ['value' => 'awareness']]));

        $row = $this->getJson('/marketing-plans/data?draw=1&period_from=2027-01-01')->json('data.0');
        $this->assertStringNotContainsString('<script>', $row['plan'].$row['actions']);
        $this->assertSame('550,000', $row['working_ceiling']);
    }

    public function test_menu_shows_only_what_the_user_may_do(): void
    {
        $this->plan();
        $actions = fn (array $abilities) => $this->actingAs($this->userWith($abilities))->getJson('/marketing-plans/data?draw=1')->json('data.0.actions');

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

    public function test_benchmarks_return_derived_rates(): void
    {
        $user = $this->userWith(['view']);
        $row = ['period' => 'Q1 2026', 'spend' => 100000, 'method' => 'Manual', 'created_by' => $user->id];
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
