<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\BusinessUnit;
use App\Models\CodeSequence;
use App\Models\Organization;
use App\Models\User;
use Database\Seeders\CodeSequenceSeeder;
use Database\Seeders\PermissionCategorySeeder;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\SystemSettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
            ->assertCreated();

        $this->assertDatabaseHas('organizations', [
            'code' => 'AHG-CO-001',
            'name' => 'First Org',
        ]);
        $this->assertSame(1, CodeSequence::where('record_type', 'organization')->value('last_number'));

        $this->actingAs($this->superAdmin)
            ->postJson(route('organizations.store'), [
                'code' => '',
                'name' => 'Second Org',
                'org_type' => 'group',
            ])
            ->assertCreated();

        $this->assertDatabaseHas('organizations', [
            'code' => 'AHG-CO-002',
            'name' => 'Second Org',
        ]);
        $this->assertSame(2, CodeSequence::where('record_type', 'organization')->value('last_number'));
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
        $this->actingAs($user)
            ->withHeader('X-Requested-With', 'XMLHttpRequest')
            ->getJson(route('organizations.index'))
            ->assertForbidden();
        $this->actingAs($user)->getJson(route('organizations.next-code'))->assertForbidden();
        $this->actingAs($user)->postJson(route('organizations.store'), [])->assertForbidden();
        $this->actingAs($user)->putJson(route('organizations.update'), [])->assertForbidden();
        $this->actingAs($user)->putJson(route('organizations.deactivate', $organization))->assertForbidden();
        $this->actingAs($user)->putJson(route('organizations.reactivate', $organization))->assertForbidden();
    }

    public function test_user_with_view_own_company_sees_only_own_organization_and_cannot_deactivate_or_reactivate_another(): void
    {
        $ownOrg = Organization::factory()->create(['name' => 'Own Company']);
        $otherOrg = Organization::factory()->create(['name' => 'Other Company']);

        $user = User::factory()->create(['organization_id' => $ownOrg->id]);
        $user->givePermissionTo([
            'view organizations',
            'deactivate organizations',
            'reactivate organizations',
            'view own company',
        ]);

        $dataResponse = $this->actingAs($user)
            ->withHeader('X-Requested-With', 'XMLHttpRequest')
            ->getJson(route('organizations.index'));
        $dataResponse->assertOk();
        $codes = collect($dataResponse->json('data'))->pluck('code')->all();
        $this->assertContains($ownOrg->code, $codes);
        $this->assertNotContains($otherOrg->code, $codes);

        $this->actingAs($user)->putJson(route('organizations.deactivate', $otherOrg))->assertNotFound();
        $this->actingAs($user)->putJson(route('organizations.reactivate', $otherOrg))->assertNotFound();
    }

    public function test_deactivate_and_reactivate_write_audit_logs(): void
    {
        $organization = Organization::factory()->create([
            'code' => 'AUD-001',
            'name' => 'Audit Org',
            'status' => 'active',
        ]);

        $this->actingAs($this->superAdmin)->putJson(route('organizations.deactivate', $organization), [
            'reason' => 'Seasonal pause',
        ])->assertOk();

        $deactivateLog = AuditLog::where('record_type', 'organization')
            ->where('record_id', $organization->id)
            ->where('action', 'deactivate')
            ->first();
        $this->assertNotNull($deactivateLog);
        $this->assertStringContainsString('active', (string) $deactivateLog->previous_value);
        $this->assertStringContainsString('inactive', (string) $deactivateLog->new_value);
        $this->assertSame('Seasonal pause', $deactivateLog->reason);

        $this->actingAs($this->superAdmin)->putJson(route('organizations.reactivate', $organization))->assertOk();

        $reactivateLog = AuditLog::where('record_type', 'organization')
            ->where('record_id', $organization->id)
            ->where('action', 'reactivate')
            ->first();
        $this->assertNotNull($reactivateLog);
        $this->assertStringContainsString('inactive', (string) $reactivateLog->previous_value);
        $this->assertStringContainsString('active', (string) $reactivateLog->new_value);
    }
}
