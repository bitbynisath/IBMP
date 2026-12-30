<?php

namespace Database\Seeders;

use App\Models\PermissionCategory;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (['view tasks', 'add tasks', 'update tasks', 'delete tasks'] as $taskPermission) {
            Permission::firstOrCreate(['name' => $taskPermission, 'guard_name' => 'web']);
        }

        $permissionsByCategory = [
            'Marketing Plan' => [
                'view marketing plan',
                'add marketing plan',
                'update marketing plan',
                'delete marketing plan',
                'approve marketing plan',
            ],
            'Historical Benchmark' => [
                'view historical benchmark',
                'add historical benchmark',
                'update historical benchmark',
                'delete historical benchmark',
            ],
        ];

        $categories = PermissionCategory::whereIn('name', array_keys($permissionsByCategory))
            ->pluck('id', 'name');

        foreach ($permissionsByCategory as $categoryName => $permissionNames) {
            $categoryId = $categories[$categoryName] ?? null;

            foreach ($permissionNames as $name) {
                $permission = Permission::firstOrCreate(
                    ['name' => $name, 'guard_name' => 'web'],
                    ['category_id' => $categoryId]
                );

                if (empty($permission->category_id) && $categoryId !== null) {
                    $permission->category_id = $categoryId;
                    $permission->save();
                }
            }
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
