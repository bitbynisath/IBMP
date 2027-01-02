<?php

namespace Tests\Feature;

use App\Models\HistoricalBenchmark;
use App\Models\PermissionCategory;
use App\Models\User;
use Database\Seeders\PermissionCategorySeeder;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class HistoricalBenchmarkTest extends TestCase
{
    use RefreshDatabase;

    private const ALL = ['view', 'add', 'update', 'delete'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([PermissionCategorySeeder::class, PermissionSeeder::class]);
    }

    /** @param array<int, string> $abilities */
    private function userWith(array $abilities = self::ALL): User
    {
        $user = User::factory()->create();
        $user->givePermissionTo(array_map(fn ($ability) => "$ability historical benchmarks", $abilities));

        return $user;
    }

    /** @param array<string, mixed> $overrides */
    private function benchmark(array $overrides = []): HistoricalBenchmark
    {
        return HistoricalBenchmark::create([
            'period_start' => '2026-04-01',
            'period_end' => '2026-06-30',
            'spend' => 890000,
            'leads' => 680,
            'qualified_leads' => 415,
            'conversions' => 61,
            'revenue' => 8846600,
            'method' => 'Manual',
            'created_by' => User::factory()->create()->id,
            ...$overrides,
        ]);
    }

    /** @param array<string, mixed> $overrides */
    private function breakdown(HistoricalBenchmark $benchmark, string $type, string $segment, array $overrides = []): HistoricalBenchmark
    {
        $benchmark->breakdowns()->create(['type' => $type, 'segment' => $segment, 'leads' => 50, 'cpl' => 1200, 'conversion_rate' => 0.125, ...$overrides]);

        return $benchmark;
    }

    /** @param array<string, mixed> $query */
    private function rows(array $query = []): array
    {
        $columns = array_map(
            fn ($name) => ['data' => $name, 'name' => $name === 'period' ? 'period_start' : $name, 'searchable' => $name === 'period' ? 'true' : 'false', 'orderable' => 'true'],
            ['period', 'spend', 'cpl', 'qualified_rate', 'roas']
        );

        return $this->getJson('/historical-benchmarks?'.http_build_query(['draw' => 1, 'columns' => $columns] + $query), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()->assertJsonMissingPath('error')->json('data');
    }

    public function test_permissions_are_linked_to_their_category(): void
    {
        $category = PermissionCategory::where('name', 'Historical Benchmark')->firstOrFail();

        $this->assertEqualsCanonicalizing(
            array_map(fn ($ability) => "$ability historical benchmarks", self::ALL),
            Permission::where('category_id', $category->id)->pluck('name')->all()
        );
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get(route('historical-benchmarks.index'))->assertRedirect(route('login'));
    }

    public function test_every_route_needs_its_permission(): void
    {
        $this->actingAs($this->userWith([]));

        $this->get(route('historical-benchmarks.index'))->assertForbidden();

        $this->actingAs($this->userWith(['view']));

        $this->post(route('historical-benchmarks.store'))->assertForbidden();
        $this->put(route('historical-benchmarks.update'))->assertForbidden();
        $this->delete(route('historical-benchmarks.destroy', $this->benchmark()))->assertForbidden();
    }

    public function test_page_and_menu_link_show_for_users_who_may_view(): void
    {
        $this->actingAs($this->userWith(['view']))
            ->get(route('historical-benchmarks.index'))
            ->assertOk()
            ->assertSee('href="'.route('historical-benchmarks.index').'"', false)
            ->assertDontSee('Generate from Campaign');

        $this->actingAs($this->userWith())
            ->get(route('historical-benchmarks.index'))
            ->assertSee('Generate from Campaign');
    }

    public function test_menu_link_is_hidden_without_permission(): void
    {
        $this->actingAs($this->userWith([]))
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee(route('historical-benchmarks.index'));
    }

    public function test_list_shows_calculated_figures(): void
    {
        $this->actingAs($this->userWith(['view']));
        $this->benchmark();

        $row = $this->rows()[0];

        $this->assertSame('LKR 890,000', $row['spend']);
        $this->assertSame('LKR 1,309', $row['cpl']);
        $this->assertSame('61.0%', $row['qualified_rate']);
        $this->assertSame('<span class="hb-good">9.94x</span>', $row['roas']);
        $this->assertStringContainsString('Not linked yet', $row['business_item']);
    }

    public function test_list_handles_zero_leads_zero_spend_and_losses(): void
    {
        $this->actingAs($this->userWith(['view']));
        $this->benchmark(['spend' => 0, 'leads' => 0, 'qualified_leads' => 0, 'conversions' => 0]);
        $this->benchmark(['spend' => 1000, 'revenue' => 500]);

        [$loss, $empty] = $this->rows(); // newest first

        $this->assertSame(['—', '—', '—'], [$empty['cpl'], $empty['qualified_rate'], $empty['roas']]);
        $this->assertSame('<span class="hb-bad">0.50x</span>', $loss['roas']);
    }

    public function test_list_filters_and_searches(): void
    {
        $this->actingAs($this->userWith(['view']));
        $first = $this->breakdown($this->breakdown($this->benchmark(), 'Audience', 'School leavers'), 'Location', 'Colombo');
        $second = $this->breakdown($this->breakdown($this->benchmark(['period_start' => '2026-07-01', 'period_end' => '2026-09-30']), 'Language', 'Tamil'), 'Creative', 'Reel');
        $ids = fn (array $query) => array_column($this->rows($query), 'id');

        $this->assertSame([$second->id, $first->id], $ids([]));
        // Any overlap with the chosen dates counts
        $this->assertSame([$second->id], $ids(['period_from' => '2026-07-01']));
        $this->assertSame([$first->id], $ids(['period_to' => '2026-06-30']));
        $this->assertSame([$second->id, $first->id], $ids(['period_from' => '2026-06-30', 'period_to' => '2026-07-01']));
        $this->assertSame([], $ids(['period_from' => '2027-01-01']));
        $this->assertSame([$first->id, $second->id], $ids(['order' => [['column' => 0, 'dir' => 'asc']]]));

        foreach (['leavers' => $first, 'colombo' => $first, 'tamil' => $second, 'reel' => $second] as $keyword => $expected) {
            $this->assertSame([$expected->id], $ids(['search' => ['value' => $keyword]]));
        }

        $this->assertSame([], $ids(['period_from' => '2026-07-01', 'search' => ['value' => 'colombo']]));
    }

    public function test_calculated_columns_can_be_sorted(): void
    {
        $this->actingAs($this->userWith(['view']));
        // CPL 1.5, 1.2 and 3; qualified 50%, 90% and 10%; ROAS 2, 0.5 and 1.5
        $a = $this->benchmark(['spend' => 15, 'leads' => 10, 'qualified_leads' => 5, 'revenue' => 30])->id;
        $b = $this->benchmark(['spend' => 12, 'leads' => 10, 'qualified_leads' => 9, 'revenue' => 6])->id;
        $c = $this->benchmark(['spend' => 30, 'leads' => 10, 'qualified_leads' => 1, 'revenue' => 45])->id;
        $sorted = fn (int $column, string $dir) => array_column($this->rows(['order' => [['column' => $column, 'dir' => $dir]]]), 'id');

        $this->assertSame([$b, $a, $c], $sorted(2, 'asc'));
        $this->assertSame([$c, $a, $b], $sorted(2, 'desc'));
        $this->assertSame([$c, $a, $b], $sorted(3, 'asc'));
        $this->assertSame([$b, $c, $a], $sorted(4, 'asc'));
    }

    public function test_list_escapes_text(): void
    {
        $this->actingAs($this->userWith(['view']));
        $creator = User::factory()->create(['name' => '"><b>z</b>']);
        $this->breakdown($this->benchmark(['created_by' => $creator->id]), 'Audience', '"><b>y</b><script>x</script>');

        $row = $this->rows()[0];

        $this->assertStringNotContainsString('<script>', $row['period'].$row['actions']);
        $this->assertStringNotContainsString('<b>', $row['period'].$row['actions']);
    }

    /** @param array<string, mixed> $overrides */
    private function form(array $overrides = []): array
    {
        return [
            'period_start' => '2026-07-01',
            'period_end' => '2026-09-30',
            'spend' => '310000.50',
            'leads' => 230,
            'qualified_leads' => 150,
            'conversions' => 35,
            'revenue' => 3326300,
            'breakdowns' => [
                'Audience' => [
                    ['segment' => 'Wellness tourists', 'leads' => 200, 'cpl' => '1200.50', 'conversion_rate' => 12.5],
                    ['segment' => 'Locals', 'leads' => 30, 'cpl' => 900, 'conversion_rate' => 0],
                ],
                'Location' => [3 => ['segment' => 'Kandy', 'leads' => 230, 'cpl' => 1348, 'conversion_rate' => 100]],
            ],
            ...$overrides,
        ];
    }

    public function test_a_benchmark_can_be_added_and_loaded_into_a_plan(): void
    {
        $user = $this->userWith();
        $user->givePermissionTo('view marketing plans');
        $this->actingAs($user);

        $this->postJson('/historical-benchmarks', $this->form(['method' => 'Generated', 'created_by' => 999]))->assertCreated()
            ->assertJsonPath('id', HistoricalBenchmark::sole()->id);

        $this->assertDatabaseHas('historical_benchmarks', [
            'spend' => 310000.50, 'qualified_leads' => 150, 'method' => 'Manual', 'created_by' => $user->id,
        ]);
        $this->assertDatabaseCount('historical_benchmark_breakdowns', 3);
        $this->assertDatabaseHas('historical_benchmark_breakdowns', ['type' => 'Audience', 'segment' => 'Wellness tourists', 'leads' => 200, 'cpl' => 1200.50, 'conversion_rate' => 0.125]);
        $this->getJson('/marketing-plans/benchmarks')->assertOk()
            ->assertJsonPath('benchmarks.0.period', '1 Jul 2026 – 30 Sep 2026')
            ->assertJsonPath('benchmarks.0.audience', 'Wellness tourists, Locals')
            ->assertJsonPath('benchmarks.0.location', 'Kandy')
            ->assertJsonPath('benchmarks.0.lead_to_qualified_rate', 65.2)
            ->assertJsonPath('benchmarks.0.usable', true);
    }

    public function test_a_benchmark_can_be_edited_and_deleted(): void
    {
        $this->actingAs($this->userWith());
        $benchmark = $this->breakdown($this->benchmark(['method' => 'Generated']), 'Language', 'Tamil');
        $other = $this->breakdown($this->benchmark(), 'Language', 'Sinhala');

        $saved = $benchmark->breakdowns()->sole();
        $foreign = $other->breakdowns()->sole();

        // The row with an id is updated, the rows without one are added
        $form = $this->form(['id' => $benchmark->id]);
        $form['breakdowns']['Language'] = [['id' => $saved->id, 'segment' => 'English', 'leads' => 60, 'cpl' => 1000, 'conversion_rate' => 15]];
        $this->putJson('/historical-benchmarks/update', $form)->assertOk()->assertJsonPath('id', $benchmark->id);
        $this->assertDatabaseHas('historical_benchmark_breakdowns', ['id' => $saved->id, 'type' => 'Language', 'segment' => 'English', 'leads' => 60, 'cpl' => 1000, 'conversion_rate' => 0.15]);

        $edited = $benchmark->fresh();
        $this->assertSame(['2026-07-01', '2026-09-30', 230], [$edited->period_start->format('Y-m-d'), $edited->period_end->format('Y-m-d'), $edited->leads]);
        $this->assertSame(['English', 'Wellness tourists', 'Locals', 'Kandy'], $edited->breakdowns->sortBy('id')->pluck('segment')->all());
        // How and by whom it was made never changes
        $this->assertSame(['Generated', $benchmark->created_by], [$edited->method, $edited->created_by]);

        // Another benchmark's row can't be changed
        $this->putJson('/historical-benchmarks/update', $this->form(['id' => $benchmark->id, 'breakdowns' => [
            'Language' => [['id' => $foreign->id, 'segment' => 'Changed', 'leads' => 1, 'cpl' => 1, 'conversion_rate' => 1]],
        ]]))->assertOk();
        $this->assertSame('Sinhala', $foreign->fresh()->segment);

        // No rows sent: the saved ones stay
        $this->putJson('/historical-benchmarks/update', ['breakdowns' => null] + $this->form(['id' => $benchmark->id]))->assertOk();
        $this->assertSame(4, $benchmark->breakdowns()->count());

        $this->deleteJson('/historical-benchmarks/'.$other->id)->assertOk();
        $this->deleteJson('/historical-benchmarks/'.$benchmark->id)->assertOk();
        $this->assertDatabaseEmpty('historical_benchmark_breakdowns'); // deleted with their benchmark
        $this->assertDatabaseEmpty('historical_benchmarks');
        $this->deleteJson('/historical-benchmarks/'.$benchmark->id)->assertNotFound();
    }

    public function test_wrong_values_are_refused(): void
    {
        $this->actingAs($this->userWith());
        $id = $this->benchmark()->id;

        $wrong = [
            'period_start' => ['', '2026-Q3', '2026-02-30'],
            'period_end' => ['', 'abc', '2026-06-30'],
            'spend' => ['', -1, 1.234, 'abc'],
            'leads' => ['', -1, 1.5, 1000001],
            'qualified_leads' => ['', -1, 231],
            'conversions' => ['', -1, 151],
            'revenue' => ['', -1],
        ];

        foreach ($wrong as $field => $values) {
            foreach ($values as $value) {
                $this->postJson('/historical-benchmarks', $this->form([$field => $value]))->assertJsonValidationErrorFor($field);
                $this->putJson('/historical-benchmarks/update', $this->form(['id' => $id, $field => $value]))->assertJsonValidationErrorFor($field);
            }
        }

        $this->putJson('/historical-benchmarks/update', $this->form(['id' => 999]))->assertJsonValidationErrorFor('id');
        $this->postJson('/historical-benchmarks', $this->form(['qualified_leads' => 231]))
            ->assertJsonFragment(['message' => "Qualified leads can't be more than leads."]);
        $this->postJson('/historical-benchmarks', $this->form(['leads' => 0, 'qualified_leads' => 0, 'conversions' => 0, 'breakdowns' => null]))->assertCreated();
        $this->assertDatabaseCount('historical_benchmarks', 2);
    }

    public function test_wrong_breakdown_rows_are_refused(): void
    {
        $this->actingAs($this->userWith());
        $row = ['segment' => 'Colombo', 'leads' => 50, 'cpl' => 1200, 'conversion_rate' => 15];
        $post = fn (mixed $breakdowns) => $this->postJson('/historical-benchmarks', $this->form(['breakdowns' => $breakdowns]));

        foreach (['segment' => ['', str_repeat('x', 151)], 'leads' => ['', -1, 1.5], 'cpl' => ['', -1, 1.234], 'conversion_rate' => ['', -1, 100.1, 12.55]] as $field => $values) {
            foreach ($values as $value) {
                $post(['Location' => [[$field => $value] + $row]])->assertJsonValidationErrorFor("breakdowns.Location.0.$field");
            }
        }

        $post(['Platform' => [$row]])->assertJsonValidationErrorFor('breakdowns');
        $post(['Location' => ['text']])->assertJsonValidationErrorFor('breakdowns.Location.0');
        $post(['Location' => 'text'])->assertJsonValidationErrorFor('breakdowns.Location');
        $post(['Location' => [['leads' => 200] + $row, ['leads' => 31] + $row]]) // 231 of 230 leads
            ->assertJsonFragment(['message' => "Location breakdown leads can't add up to more than the total leads."]);
        $this->assertDatabaseEmpty('historical_benchmarks');
    }

    public function test_list_shortens_many_segments(): void
    {
        $this->actingAs($this->userWith(['view']));
        $benchmark = $this->benchmark();

        foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $segment) {
            $this->breakdown($benchmark, 'Audience', $segment);
        }

        $this->assertStringContainsString('A · B · C · D +2 more', $this->rows()[0]['period']);
    }

    public function test_buttons_show_only_what_the_user_may_do(): void
    {
        $this->benchmark();
        $actions = function (array $abilities) {
            $this->actingAs($this->userWith($abilities));

            return $this->rows()[0]['actions'];
        };

        $this->assertSame(1, substr_count($actions(['view']), 'dropdown-item')); // View only
        $this->assertStringContainsString('btn-view', $actions(['view']));
        $this->assertStringNotContainsString('btn-delete', $actions(['view', 'update']));
        $this->assertStringNotContainsString('btn-edit', $actions(['view', 'delete']));

        $this->get('/historical-benchmarks')->assertDontSee('id="btn-add-historical-benchmark"', false);
        $this->actingAs($this->userWith())->get('/historical-benchmarks')->assertSee('id="btn-add-historical-benchmark"', false);
    }

    public function test_rows_carry_the_details_for_the_pop_ups(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 15));
        $this->actingAs($this->userWith(['view']));
        $creator = User::factory()->create(['name' => 'Sample & Creator']);
        $this->breakdown($this->benchmark(['method' => 'Generated', 'created_by' => $creator->id]), 'Language', 'Tamil');

        $row = $this->rows()[0];
        $details = json_decode($row['details'], true);

        $this->assertSame(
            ['1 Apr 2026 – 30 Jun 2026', '2026-04-01', '2026-06-30', '415', 'Generated', 'Sample & Creator', 'December 15, 2026'],
            [$details['period'], $details['period_start'], $details['period_end'], $details['qualified_leads'], $details['method'], $details['created_by'], $details['created_at']]
        );
        $this->assertSame([['id' => HistoricalBenchmark::sole()->breakdowns()->sole()->id, 'type' => 'Language', 'segment' => 'Tamil', 'leads' => 50, 'cpl' => '1200.00', 'conversion_rate' => 12.5]], $details['breakdowns']);
        // The buttons themselves carry only the id
        $this->assertStringNotContainsString('data-spend', $row['actions']);
    }
}
