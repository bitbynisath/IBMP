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

        Permission::firstOrCreate(['name' => 'view tasks']);
        Permission::firstOrCreate(['name' => 'add tasks']);
        Permission::firstOrCreate(['name' => 'update tasks']);
        Permission::firstOrCreate(['name' => 'delete tasks']);

        Permission::firstOrCreate(['name' => 'view campaigns']);
        Permission::firstOrCreate(['name' => 'add campaigns']);
        Permission::firstOrCreate(['name' => 'update campaigns']);
        Permission::firstOrCreate(['name' => 'delete campaigns']);

        Permission::firstOrCreate(['name' => 'view campaign audiences']);
        Permission::firstOrCreate(['name' => 'add campaign audiences']);
        Permission::firstOrCreate(['name' => 'update campaign audiences']);
        Permission::firstOrCreate(['name' => 'delete campaign audiences']);

        Permission::firstOrCreate(['name' => 'view campaign phases']);
        Permission::firstOrCreate(['name' => 'add campaign phases']);
        Permission::firstOrCreate(['name' => 'update campaign phases']);
        Permission::firstOrCreate(['name' => 'delete campaign phases']);

        Permission::firstOrCreate(['name' => 'view creatives']);
        Permission::firstOrCreate(['name' => 'add creatives']);
        Permission::firstOrCreate(['name' => 'update creatives']);
        Permission::firstOrCreate(['name' => 'delete creatives']);

        Permission::firstOrCreate(['name' => 'view creative versions']);
        Permission::firstOrCreate(['name' => 'add creative versions']);
        Permission::firstOrCreate(['name' => 'update creative versions']);
        Permission::firstOrCreate(['name' => 'delete creative versions']);

        Permission::firstOrCreate(['name' => 'view creative assignments']);
        Permission::firstOrCreate(['name' => 'add creative assignments']);
        Permission::firstOrCreate(['name' => 'update creative assignments']);
        Permission::firstOrCreate(['name' => 'delete creative assignments']);

        Permission::firstOrCreate(['name' => 'view creative approvals']);
        Permission::firstOrCreate(['name' => 'add creative approvals']);
        Permission::firstOrCreate(['name' => 'update creative approvals']);
        Permission::firstOrCreate(['name' => 'delete creative approvals']);

        Permission::firstOrCreate(['name' => 'view ads']);
        Permission::firstOrCreate(['name' => 'add ads']);
        Permission::firstOrCreate(['name' => 'update ads']);
        Permission::firstOrCreate(['name' => 'delete ads']);
    }
}
