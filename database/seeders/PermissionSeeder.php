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
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'Tasks' => [
                'view tasks',
                'add tasks',
                'update tasks',
                'delete tasks',
            ],

            'Campaigns' => [
                'view campaigns',
                'add campaigns',
                'update campaigns',
                'delete campaigns',
            ],

            'Campaign Audiences' => [
                'view campaign audiences',
                'add campaign audiences',
                'update campaign audiences',
                'delete campaign audiences',
            ],

            'Campaign Phases' => [
                'view campaign phases',
                'add campaign phases',
                'update campaign phases',
                'delete campaign phases',
            ],

            'Creatives' => [
                'view creatives',
                'add creatives',
                'update creatives',
                'delete creatives',
            ],

            'Creative Versions' => [
                'view creative versions',
                'add creative versions',
                'update creative versions',
                'delete creative versions',
            ],

            'Creative Assignments' => [
                'view creative assignments',
                'add creative assignments',
                'update creative assignments',
                'delete creative assignments',
            ],

            'Creative Approvals' => [
                'view creative approvals',
                'add creative approvals',
                'update creative approvals',
                'delete creative approvals',
            ],

            'Ads' => [
                'view ads',
                'add ads',
                'update ads',
                'delete ads',
            ],
        ];

        foreach ($permissions as $categoryName => $names) {
            $category = PermissionCategory::firstOrCreate(['name' => $categoryName]);

            foreach ($names as $name) {
                Permission::updateOrCreate(
                    ['name' => $name, 'guard_name' => 'web'],
                    ['category_id' => $category->id]
                );
            }
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
