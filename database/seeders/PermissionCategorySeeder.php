<?php

namespace Database\Seeders;

use App\Models\PermissionCategory;
use Illuminate\Database\Seeder;

class PermissionCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Marketing Plan',
            'Historical Benchmark',
        ];

        foreach ($categories as $name) {
            PermissionCategory::firstOrCreate(['name' => $name]);
        }
    }
}
