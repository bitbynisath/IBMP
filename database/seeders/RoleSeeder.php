<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $superAdmin = Role::firstOrCreate(
            ['name' => 'Super Admin', 'guard_name' => 'web'],
            ['description' => 'Full access to everything', 'status' => 'active']
        );

        if (empty($superAdmin->description)) {
            $superAdmin->description = 'Full access to everything';
            $superAdmin->save();
        }

        $superAdmin->givePermissionTo(Permission::where('guard_name', 'web')->pluck('name')->all());

        $user = Role::firstOrCreate(['name' => 'User', 'guard_name' => 'web']);
        $user->givePermissionTo(['view tasks', 'add tasks', 'update tasks']);

        $management = Role::firstOrCreate(
            ['name' => 'Management', 'guard_name' => 'web'],
            [
                'description' => 'Read-only access to Module 1 across all companies',
                'status' => 'active',
            ]
        );

        $management->givePermissionTo([
            'view organizations',
            'view business units',
            'view branches',
            'view departments',
            'view positions',
            'view users',
            'view position assignments',
            'view progress',
            'view all companies',
        ]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
