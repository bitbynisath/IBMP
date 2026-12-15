<?php

namespace Database\Seeders;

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

        Permission::create(['name' => 'view tasks']);
        Permission::create(['name' => 'add tasks']);
        Permission::create(['name' => 'update tasks']);
        Permission::create(['name' => 'delete tasks']);

        // Marketing Planning: Marketing Plans
        Permission::create(['name' => 'view marketing plans']);
        Permission::create(['name' => 'add marketing plans']);
        Permission::create(['name' => 'update marketing plans']);
        Permission::create(['name' => 'delete marketing plans']);
        Permission::create(['name' => 'approve marketing plans']);
    }
}
