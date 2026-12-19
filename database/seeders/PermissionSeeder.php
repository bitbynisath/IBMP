<?php

namespace Database\Seeders;

use App\Models\PermissionCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $categories = [
            'Tasks' => [
                'view tasks',
                'add tasks',
                'update tasks',
                'delete tasks',
            ],

            'Marketing Plans' => [
                'view marketing plan',
                'add marketing plan',
                'update marketing plan',
                'delete marketing plan',
                'approve marketing plan',
            ],
        ];

        foreach ($categories as $categoryName => $permissions) {
            $category = PermissionCategory::firstOrCreate(['name' => $categoryName]);

            foreach ($permissions as $permission) {
                Permission::updateOrCreate(
                    ['name' => $permission, 'guard_name' => 'web'],
                    ['category_id' => $category->id],
                );
            }
        }
    }
}
