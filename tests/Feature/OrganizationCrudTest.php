<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\BusinessUnit;
use App\Models\CodeSequence;
use App\Models\Organization;
use App\Models\User;
use App\Services\AuditLogger;
use Database\Seeders\CodeSequenceSeeder;
use Database\Seeders\PermissionCategorySeeder;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\SystemSettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use RuntimeException;
use Tests\TestCase;

class OrganizationCrudTest extends TestCase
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
        Organization::factory()->create(['code' => 'ALPHA-01']);

        $response = $this->actingAs($this->superAdmin)->postJson(route('organizations.store'), [
            'code' => 'alpha-01',
            'name' => 'Alpha Duplicate',
            'org_type' => 'company',
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors(['code']);
        $this->assertSame(1, Organization::count());
    }

    public function test_code_cannot_be_changed_on_update(): void
    {
        $organization = Organization::factory()->create([
            'code' => 'AHG-CO-001',
            'name' => 'Original Name',
            'org_type' => 'company',
        ]);

        $response = $this->actingAs($this->superAdmin)->putJson(route('organizations.update'), [
            'id' => $organization->id,
            'code' => 'HACKED-999',
            'name' => 'Updated Name',
            'org_type' => 'company',
        ]);

        $response->assertOk();

        $organization->refresh();
        $this->assertSame('AHG-CO-001', $organization->code);
        $this->assertSame('Updated Name', $organization->name);
    }

    public function test_generated_code_is_next_in_sequence_and_is_never_reused(): void
    {
        $this->actingAs($this->superAdmin)
            ->getJson(route('organizations.next-code'))
            ->assertOk()
            ->assertJson(['code' => 'AHG-CO-001']);

        $this->actingAs($this->superAdmin)
            ->postJson(route('organizations.store'), [
                'code' => '',
                'name' => 'First Org',
                'org_type' => 'group',
            ])
            ->assertCreated()
            ->assertJsonPath('data.code', 'AHG-CO-001');

        $this->actingAs($this->superAdmin)
            ->postJson(route('organizations.store'), [
                'code' => 'AHG-CO-005',
                'name' => 'Custom Jumped Org',
                'org_type' => 'group',
            ])
            ->assertCreated();

        $this->assertSame(5, CodeSequence::where('record_type', 'organization')->value('last_number'));

        $this->actingAs($this->superAdmin)
            ->postJson(route('organizations.store'), [
                'code' => 'AHG-CO-006',
                'name' => 'Next Suggested Org',
                'org_type' => 'group',
            ])
            ->assertCreated()
            ->assertJsonPath('data.code', 'AHG-CO-006');

        $this->assertSame(6, CodeSequence::where('record_type', 'organization')->value('last_number'));
    }

    public function test_company_cannot_be_its_own_parent_and_group_cannot_have_a_parent(): void
    {
        $group = Organization::factory()->group()->create();
        $company = Organization::factory()->create(['org_type' => 'company']);

        $this->actingAs($this->superAdmin)
            ->postJson(route('organizations.store'), [
                'code' => 'GRP-ERR',
                'name' => 'Group With Parent',
                'org_type' => 'group',
                'parent_id' => $group->id,
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['parent_id']);

        $this->actingAs($this->superAdmin)
            ->putJson(route('organizations.update'), [
                'id' => $company->id,
                'name' => $company->name,
                'org_type' => 'company',
                'parent_id' => $company->id,
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['parent_id']);
    }

    public function test_deactivation_is_blocked_by_active_business_unit_and_succeeds_after_it_is_inactive(): void
    {
        $organization = Organization::factory()->create();

        $businessUnit = BusinessUnit::create([
            'organization_id' => $organization->id,
            'code' => 'AHG-BU-001',
            'name' => 'Retail Unit',
            'status' => 'active',
        ]);

        $this->actingAs($this->superAdmin)
            ->putJson(route('organizations.deactivate', $organization), [
                'reason' => 'Closing',
            ])
            ->assertStatus(422)
            ->assertJsonFragment(['message' => 'Cannot deactivate: 1 active business unit.']);

        $this->assertSame('active', $organization->fresh()->status);

        $businessUnit->update(['status' => 'inactive']);

        $this->actingAs($this->superAdmin)
            ->putJson(route('organizations.deactivate', $organization), [
                'reason' => 'All units inactive',
            ])
            ->assertOk();

        $this->assertSame('inactive', $organization->fresh()->status);
    }

    public function test_reactivation_is_refused_when_parent_is_inactive(): void
    {
        $parent = Organization::factory()->group()->inactive()->create();
        $child = Organization::factory()->inactive()->create([
            'org_type' => 'company',
            'parent_id' => $parent->id,
        ]);

        $this->actingAs($this->superAdmin)
            ->putJson(route('organizations.reactivate', $child))
            ->assertStatus(422)
            ->assertJson(['message' => 'Cannot reactivate: parent organization is inactive.']);

        $this->assertSame('inactive', $child->fresh()->status);

        $parent->update(['status' => 'active']);

        $this->actingAs($this->superAdmin)
            ->putJson(route('organizations.reactivate', $child))
            ->assertOk();

        $this->assertSame('active', $child->fresh()->status);
    }

    public function test_user_without_permission_gets_403_on_each_route(): void
    {
        $user = User::factory()->create();
        $organization = Organization::factory()->create();

        $this->actingAs($user)->get(route('organizations.index'))->assertForbidden();
        $this->actingAs($user)->getJson(route('organizations.data'))->assertForbidden();
        $this->actingAs($user)->getJson(route('organizations.next-code'))->assertForbidden();
        $this->actingAs($user)->postJson(route('organizations.store'), [])->assertForbidden();
        $this->actingAs($user)->putJson(route('organizations.update'), [])->assertForbidden();
        $this->actingAs($user)->putJson(route('organizations.deactivate', $organization))->assertForbidden();
        $this->actingAs($user)->putJson(route('organizations.reactivate', $organization))->assertForbidden();
    }

    public function test_user_with_view_own_company_cannot_read_or_update_another_organization(): void
    {
        $ownOrg = Organization::factory()->create(['name' => 'Own Company']);
        $otherOrg = Organization::factory()->create(['name' => 'Other Company']);

        $user = User::factory()->create(['organization_id' => $ownOrg->id]);
        $user->givePermissionTo([
            'view organizations',
            'update organizations',
            'deactivate organizations',
            'reactivate organizations',
            'view own company',
        ]);

        $dataResponse = $this->actingAs($user)->getJson(route('organizations.data'));
        $dataResponse->assertOk();
        $codes = collect($dataResponse->json('data'))->pluck('code')->all();
        $this->assertContains($ownOrg->code, $codes);
        $this->assertNotContains($otherOrg->code, $codes);

        $this->actingAs($user)->putJson(route('organizations.update'), [
            'id' => $otherOrg->id,
            'name' => 'Attempted Change',
            'org_type' => 'company',
        ])->assertNotFound();

        $this->actingAs($user)->putJson(route('organizations.deactivate', $otherOrg))->assertNotFound();
        $this->actingAs($user)->putJson(route('organizations.reactivate', $otherOrg))->assertNotFound();
    }

    public function test_every_create_update_deactivate_and_reactivate_writes_an_audit_log(): void
    {
        $this->actingAs($this->superAdmin)->postJson(route('organizations.store'), [
            'code' => 'AUD-001',
            'name' => 'Audit Org',
            'org_type' => 'company',
        ])->assertCreated();

        $organization = Organization::where('code', 'AUD-001')->firstOrFail();

        $createLog = AuditLog::where('record_id', $organization->id)->where('action', 'create')->first();
        $this->assertNotNull($createLog);
        $this->assertNull($createLog->previous_value);
        $this->assertStringContainsString('Audit Org', (string) $createLog->new_value);

        $this->actingAs($this->superAdmin)->putJson(route('organizations.update'), [
            'id' => $organization->id,
            'name' => 'Audit Org Updated',
            'org_type' => 'company',
        ])->assertOk();

        $updateLog = AuditLog::where('record_id', $organization->id)->where('action', 'update')->first();
        $this->assertNotNull($updateLog);
        $this->assertStringContainsString('Audit Org', (string) $updateLog->previous_value);
        $this->assertStringContainsString('Audit Org Updated', (string) $updateLog->new_value);

        $this->actingAs($this->superAdmin)->putJson(route('organizations.deactivate', $organization), [
            'reason' => 'Seasonal pause',
        ])->assertOk();

        $deactivateLog = AuditLog::where('record_id', $organization->id)->where('action', 'deactivate')->first();
        $this->assertNotNull($deactivateLog);
        $this->assertStringContainsString('active', (string) $deactivateLog->previous_value);
        $this->assertStringContainsString('inactive', (string) $deactivateLog->new_value);
        $this->assertSame('Seasonal pause', $deactivateLog->reason);

        $this->actingAs($this->superAdmin)->putJson(route('organizations.reactivate', $organization))->assertOk();

        $reactivateLog = AuditLog::where('record_id', $organization->id)->where('action', 'reactivate')->first();
        $this->assertNotNull($reactivateLog);
        $this->assertStringContainsString('inactive', (string) $reactivateLog->previous_value);
        $this->assertStringContainsString('active', (string) $reactivateLog->new_value);
    }

    public function test_change_is_rolled_back_if_audit_write_fails(): void
    {
        $mockLogger = Mockery::mock(AuditLogger::class);
        $mockLogger->shouldReceive('record')
            ->once()
            ->andThrow(new RuntimeException('Simulated audit failure'));

        $this->app->instance(AuditLogger::class, $mockLogger);

        $this->actingAs($this->superAdmin)->postJson(route('organizations.store'), [
            'code' => 'FAIL-001',
            'name' => 'Should Rollback',
            'org_type' => 'company',
        ])->assertStatus(500);

        $this->assertDatabaseMissing('organizations', ['code' => 'FAIL-001']);
    }
}
