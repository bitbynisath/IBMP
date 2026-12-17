<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ItemTypeSeeder extends Seeder
{
    public function run(): void
    {
        $itemTypes = [
            [
                'name' => 'Course',
                'code' => 'COURSE',
            ],
            [
                'name' => 'Treatment',
                'code' => 'TREATMENT',
            ],
            [
                'name' => 'Service',
                'code' => 'SERVICE',
            ],
        ];

        foreach ($itemTypes as $itemType) {
            DB::table('item_types')->updateOrInsert(
                ['code' => $itemType['code']],
                [
                    'name' => $itemType['name'],
                    'description' => $itemType['name'] . ' business item',
                    'status' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
