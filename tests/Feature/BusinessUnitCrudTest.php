<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Branch;
use App\Models\BusinessUnit;
use App\Models\CodeSequence;
use App\Models\Department;
use App\Models\Organization;
use App\Models\Position;
use App\Models\PositionAssignment;
use App\Models\User;
use Database\Seeders\CodeSequenceSeeder;
use Database\Seeders\PermissionCategorySeeder;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\SystemSettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BusinessUnitCrudTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            PermissionCategorySeeder::class,
            PermissionSeeder::class,
            RoleSeeder::class,
            CodeSequenceSeeder::class,
            SystemSettingSeeder::class,
        ]);

        $this->superAdmin = User::factory()->create();
        $this->superAdmin->assignRole('Super Admin');
    }

    public function test_duplicate_code_is_refused_including_different_case(): void
    {
        $organization = Organization::factory()->create();
        BusinessUnit::factory()->create([
            'organization_id' => $organization->id,
            'code' => 'BU-ALPHA-01',
        ]);

        $response = $this->actingAs($this->superAdmin)->postJson(route('business-units.store'), [
            'organization_id' => $organization->id,
            'code' => 'bu-alpha-01',
            'name' => 'Duplicate Code BU',
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors(['code']);
        $this->assertSame(1, BusinessUnit::count());
    }

    public function test_code_and_organization_cannot_be_changed_on_update(): void
    {
        $orgOne = Organization::factory()->create();
        $orgTwo = Organization::factory()->create();

        $businessUnit = BusinessUnit::factory()->create([
            'organization_id' => $orgOne->id,
            'code' => 'AHG-BU-001',
            'name' => 'Original BU',
        ]);

        $response = $this->actingAs($this->superAdmin)->putJson(route('business-units.update'), [
            'id' => $businessUnit->id,
            'organization_id' => $orgTwo->id,
            'code' => 'HACKED-999',
            'name' => 'Updated BU',
        ]);

        $response->assertOk();

        $businessUnit->refresh();
        $this->assertSame('AHG-BU-001', $businessUnit->code);
        $this->assertSame($orgOne->id, $businessUnit->organization_id);
        $this->assertSame('Updated BU', $businessUnit->name);
    }

    public function test_generated_code_is_next_in_sequence_and_is_never_reused(): void
    {
        $organization = Organization::factory()->create();

        $this->actingAs($this->superAdmin)
            ->getJson(route('business-units.next-code'))
            ->assertOk()
            ->assertJson(['code' => 'AHG-BU-001']);

        $this->actingAs($this->superAdmin)
            ->postJson(route('business-units.store'), [
                'organization_id' => $organization->id,
                'code' => '',
                'name' => 'First BU',
            ])
            ->assertCreated();

        $this->assertDatabaseHas('business_units', [
            'code' => 'AHG-BU-001',
            'name' => 'First BU',
        ]);
        $this->assertSame(1, CodeSequence::where('record_type', 'business_unit')->value('last_number'));

        $this->actingAs($this->superAdmin)
            ->postJson(route('business-units.store'), [
                'organization_id' => $organization->id,
                'code' => '',
                'name' => 'Second BU',
            ])
            ->assertCreated();

        $this->assertDatabaseHas('business_units', [
            'code' => 'AHG-BU-002',
            'name' => 'Second BU',
        ]);
        $this->assertSame(2, CodeSequence::where('record_type', 'business_unit')->value('last_number'));
    }

    public function test_same_name_is_refused_inside_one_organization_but_allowed_in_another(): void
    {
        $orgOne = Organization::factory()->create();
        $orgTwo = Organization::factory()->create();

        BusinessUnit::factory()->create([
            'organization_id' => $orgOne->id,
            'name' => 'Shared Name',
        ]);

        $this->actingAs($this->superAdmin)
            ->postJson(route('business-units.store'), [
                'organization_id' => $orgOne->id,
                'name' => 'Shared Name',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['name']);

        $this->actingAs($this->superAdmin)
            ->postJson(route('business-units.store'), [
                'organization_id' => $orgTwo->id,
                'name' => 'Shared Name',
            ])
            ->assertCreated();
    }

    public function test_heads_endpoint_returns_only_active_employees_of_the_same_organization(): void
    {
        $orgOne = Organization::factory()->create();
        $orgTwo = Organization::factory()->create();

        $activeSameOrg = User::factory()->create([
            'organization_id' => $orgOne->id,
            'status' => 'active',
        ]);
        User::factory()->create([
            'organization_id' => $orgOne->id,
            'status' => 'inactive',
        ]);
        User::factory()->create([
            'organization_id' => $orgTwo->id,
            'status' => 'active',
        ]);

        $response = $this->actingAs($this->superAdmin)
            ->getJson(route('business-units.heads', ['organization_id' => $orgOne->id]))
            ->assertOk();

        $headIds = collect($response->json('heads'))->pluck('id')->all();
        $this->assertSame([$activeSameOrg->id], $headIds);
    }

    public function test_deactivation_is_blocked_while_active_branch_exists_and_succeeds_after_it_is_inactive(): void
    {
        $businessUnit = BusinessUnit::factory()->create();

        $branch = Branch::create([
            'business_unit_id' => $businessUnit->id,
            'code' => 'AHG-BR-001',
            'name' => 'Colombo Branch',
            'status' => 'active',
        ]);

        $this->actingAs($this->superAdmin)
            ->putJson(route('business-units.deactivate', $businessUnit), [
                'reason' => 'Restructuring',
            ])
            ->assertStatus(422)
            ->assertJsonFragment(['message' => 'Cannot deactivate: 1 active branch.']);

        $this->assertSame('active', $businessUnit->fresh()->status);

        $branch->update(['status' => 'inactive']);

        $this->actingAs($this->superAdmin)
            ->putJson(route('business-units.deactivate', $businessUnit), [
                'reason' => 'Branches closed',
            ])
            ->assertOk();

        $this->assertSame('inactive', $businessUnit->fresh()->status);
    }

    public function test_reactivation_is_refused_when_organization_is_inactive(): void
    {
        $organization = Organization::factory()->inactive()->create();
        $businessUnit = BusinessUnit::factory()->inactive()->create([
            'organization_id' => $organization->id,
        ]);

        $this->actingAs($this->superAdmin)
            ->putJson(route('business-units.reactivate', $businessUnit))
            ->assertStatus(422)
            ->assertJson(['message' => 'Cannot reactivate: organization is inactive.']);

        $this->assertSame('inactive', $businessUnit->fresh()->status);

        $organization->update(['status' => 'active']);

        $this->actingAs($this->superAdmin)
            ->putJson(route('business-units.reactivate', $businessUnit))
            ->assertOk();

        $this->assertSame('active', $businessUnit->fresh()->status);
    }

    public function test_user_without_permission_gets_403_on_each_route(): void
    {
        $user = User::factory()->create();
        $businessUnit = BusinessUnit::factory()->create();

        $this->actingAs($user)->get(route('business-units.index'))->assertForbidden();
        $this->actingAs($user)
            ->withHeader('X-Requested-With', 'XMLHttpRequest')
            ->getJson(route('business-units.index'))
            ->assertForbidden();
        $this->actingAs($user)->getJson(route('business-units.next-code'))->assertForbidden();
        $this->actingAs($user)->getJson(route('business-units.heads'))->assertForbidden();
        $this->actingAs($user)->postJson(route('business-units.store'), [])->assertForbidden();
        $this->actingAs($user)->putJson(route('business-units.update'), [])->assertForbidden();
        $this->actingAs($user)->putJson(route('business-units.deactivate', $businessUnit))->assertForbidden();
        $this->actingAs($user)->putJson(route('business-units.reactivate', $businessUnit))->assertForbidden();
    }

    public function test_user_with_view_own_company_sees_only_own_organizations_business_units_and_cannot_deactivate_or_reactivate_another(): void
    {
        $ownOrg = Organization::factory()->create(['name' => 'Own Company']);
        $otherOrg = Organization::factory()->create(['name' => 'Other Company']);

        $ownBu = BusinessUnit::factory()->create(['organization_id' => $ownOrg->id, 'code' => 'BU-OWN-01']);
        $otherBu = BusinessUnit::factory()->create(['organization_id' => $otherOrg->id, 'code' => 'BU-OTH-01']);

        $user = User::factory()->create(['organization_id' => $ownOrg->id]);
        $user->givePermissionTo([
            'view business units',
            'deactivate business units',
            'reactivate business units',
            'view own company',
        ]);

        $dataResponse = $this->actingAs($user)
            ->withHeader('X-Requested-With', 'XMLHttpRequest')
            ->getJson(route('business-units.index'));
        $dataResponse->assertOk();
        $codes = collect($dataResponse->json('data'))->pluck('code')->all();
        $this->assertContains($ownBu->code, $codes);
        $this->assertNotContains($otherBu->code, $codes);

        $this->actingAs($user)->putJson(route('business-units.deactivate', $otherBu))->assertNotFound();
        $this->actingAs($user)->putJson(route('business-units.reactivate', $otherBu))->assertNotFound();
    }

    public function test_user_with_view_own_business_unit_sees_only_current_assignment_business_unit(): void
    {
        $organization = Organization::factory()->create();
        $assignedBu = BusinessUnit::factory()->create(['organization_id' => $organization->id, 'code' => 'BU-ASSIGN-01']);
        $otherBu = BusinessUnit::factory()->create(['organization_id' => $organization->id, 'code' => 'BU-OTHER-01']);

        $assignedBranch = Branch::create([
            'business_unit_id' => $assignedBu->id,
            'code' => 'AHG-BR-001',
            'name' => 'Assigned Branch',
            'status' => 'active',
        ]);
        $otherBranch = Branch::create([
            'business_unit_id' => $otherBu->id,
            'code' => 'AHG-BR-002',
            'name' => 'Other Branch',
            'status' => 'active',
        ]);

        $department = Department::create([
            'organization_id' => $organization->id,
            'branch_id' => $assignedBranch->id,
            'code' => 'AHG-DP-001',
            'name' => 'Sales Dept',
            'status' => 'active',
        ]);

        $position = Position::create([
            'department_id' => $department->id,
            'branch_id' => null,
            'code' => 'AHG-PO-0001',
            'title' => 'Executive',
            'headcount' => 1,
            'status' => 'active',
        ]);

        $otherDepartment = Department::create([
            'organization_id' => $organization->id,
            'branch_id' => $otherBranch->id,
            'code' => 'AHG-DP-002',
            'name' => 'Old Dept',
            'status' => 'active',
        ]);

        $endedPosition = Position::create([
            'department_id' => $otherDepartment->id,
            'branch_id' => $otherBranch->id,
            'code' => 'AHG-PO-0002',
            'title' => 'Old Role',
            'headcount' => 1,
            'status' => 'active',
        ]);

        $user = User::factory()->create(['organization_id' => $organization->id]);
        $user->givePermissionTo([
            'view business units',
            'view own business unit',
        ]);

        // Before assignment: sees none
        $emptyResponse = $this->actingAs($user)
            ->withHeader('X-Requested-With', 'XMLHttpRequest')
            ->getJson(route('business-units.index'));
        $emptyResponse->assertOk();
        $this->assertEmpty($emptyResponse->json('data'));

        // Current permanent assignment via department -> branch -> business_unit
        PositionAssignment::create([
            'user_id' => $user->id,
            'position_id' => $position->id,
            'assignment_type' => 'permanent',
            'reason' => 'new_hire',
            'start_date' => now()->toDateString(),
            'end_date' => null,
        ]);

        // Ended assignment should not grant access to $otherBu
        PositionAssignment::create([
            'user_id' => $user->id,
            'position_id' => $endedPosition->id,
            'assignment_type' => 'permanent',
            'reason' => 'transfer',
            'start_date' => now()->subMonth()->toDateString(),
            'end_date' => now()->subDay()->toDateString(),
        ]);

        $dataResponse = $this->actingAs($user)
            ->withHeader('X-Requested-With', 'XMLHttpRequest')
            ->getJson(route('business-units.index'));
        $dataResponse->assertOk();
        $codes = collect($dataResponse->json('data'))->pluck('code')->all();
        $this->assertSame([$assignedBu->code], $codes);
    }

    public function test_deactivate_and_reactivate_write_audit_logs(): void
    {
        $organization = Organization::factory()->create(['status' => 'active']);
        $businessUnit = BusinessUnit::factory()->create([
            'organization_id' => $organization->id,
            'code' => 'AUD-BU-001',
            'name' => 'Audit BU',
            'status' => 'active',
        ]);

        $this->actingAs($this->superAdmin)->putJson(route('business-units.deactivate', $businessUnit), [
            'reason' => 'Seasonal pause',
        ])->assertOk();

        $deactivateLog = AuditLog::where('record_type', 'business_unit')
            ->where('record_id', $businessUnit->id)
            ->where('action', 'deactivate')
            ->first();
        $this->assertNotNull($deactivateLog);
        $this->assertStringContainsString('active', (string) $deactivateLog->previous_value);
        $this->assertStringContainsString('inactive', (string) $deactivateLog->new_value);
        $this->assertSame('Seasonal pause', $deactivateLog->reason);

        $this->actingAs($this->superAdmin)->putJson(route('business-units.reactivate', $businessUnit))->assertOk();

        $reactivateLog = AuditLog::where('record_type', 'business_unit')
            ->where('record_id', $businessUnit->id)
            ->where('action', 'reactivate')
            ->first();
        $this->assertNotNull($reactivateLog);
        $this->assertStringContainsString('inactive', (string) $reactivateLog->previous_value);
        $this->assertStringContainsString('active', (string) $reactivateLog->new_value);
    }
}
