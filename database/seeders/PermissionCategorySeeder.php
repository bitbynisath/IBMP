<?php

namespace Database\Seeders;

use App\Models\PermissionCategory;
use Illuminate\Database\Seeder;

class PermissionCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Organization',
            'Business Unit',
            'Branch',
            'Department',
            'Position',
            'Employee',
            'Assignment & Transfer',
            'Progress',
            'Role & Permission',
            'Audit',
            'System Settings',
            'Data Scope',
            'Marketing Plan',
            'Historical Benchmark',
        ];

        foreach ($categories as $name) {
            PermissionCategory::firstOrCreate(['name' => $name]);
        }
    }
}
