<?php

namespace Database\Seeders;

use App\Models\PermissionCategory;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]
            ->forgetCachedPermissions();

        // Preserve existing Task permissions
        $taskPermissions = [
            'view tasks',
            'add tasks',
            'update tasks',
            'delete tasks',
        ];

        foreach ($taskPermissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        // Create or reuse Sales permission category
        $salesCategory = PermissionCategory::firstOrCreate([
            'name' => 'Sales',
        ]);

        // Sales permissions
        $salesPermissions = [
            'view sales pipeline',
            'create sales leads',
            'update sales leads',
            'assign sales leads',
            'update sales lead status',
            'manage sales activities',
            'manage sales counselling',
            'check lead eligibility',
            'manage lead documents',
            'manage consultations',
            'view consultation findings',
            'manage consultation findings',
            'manage sales applications',
            'manage sales follow-ups',
            'view sales reports',
        ];

        foreach ($salesPermissions as $permission) {
            Permission::updateOrCreate(
                [
                    'name' => $permission,
                    'guard_name' => 'web',
                ],
                [
                    'category_id' => $salesCategory->id,
                ]
            );
        }

        app()[\Spatie\Permission\PermissionRegistrar::class]
            ->forgetCachedPermissions();
    }
}
