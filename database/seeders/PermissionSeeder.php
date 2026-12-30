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
            'Organization' => [
                'view organizations',
                'add organizations',
                'update organizations',
                'deactivate organizations',
                'reactivate organizations',
            ],
            'Business Unit' => [
                'view business units',
                'add business units',
                'update business units',
                'deactivate business units',
                'reactivate business units',
            ],
            'Branch' => [
                'view branches',
                'add branches',
                'update branches',
                'deactivate branches',
                'reactivate branches',
            ],
            'Department' => [
                'view departments',
                'add departments',
                'update departments',
                'deactivate departments',
                'reactivate departments',
            ],
            'Position' => [
                'view positions',
                'add positions',
                'update positions',
                'deactivate positions',
                'reactivate positions',
            ],
            'Employee' => [
                'view users',
                'add users',
                'update users',
                'deactivate users',
                'reactivate users',
                'reset user passwords',
                'assign user roles',
            ],
            'Assignment & Transfer' => [
                'view position assignments',
                'transfer employees',
                'manage handovers',
                'correct assignments',
            ],
            'Progress' => [
                'view progress',
                'view own progress',
                'manage position targets',
            ],
            'Role & Permission' => [
                'view roles',
                'add roles',
                'update roles',
                'deactivate roles',
                'reactivate roles',
                'manage permissions',
            ],
            'Audit' => [
                'view audit logs',
            ],
            'System Settings' => [
                'view settings',
                'update settings',
                'correct codes',
            ],
            'Data Scope' => [
                'view all companies',
                'view own company',
                'view own business unit',
                'view own branch',
                'view own department',
            ],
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
