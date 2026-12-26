<?php

namespace Database\Seeders;

use App\Models\CodeSequence;
use Illuminate\Database\Seeder;

class CodeSequenceSeeder extends Seeder
{
    public function run(): void
    {
        $sequences = [
            ['record_type' => 'organization', 'prefix' => 'AHG-CO-', 'number_length' => 3, 'last_number' => 0],
            ['record_type' => 'business_unit', 'prefix' => 'AHG-BU-', 'number_length' => 3, 'last_number' => 0],
            ['record_type' => 'branch', 'prefix' => 'AHG-BR-', 'number_length' => 3, 'last_number' => 0],
            ['record_type' => 'department', 'prefix' => 'AHG-DP-', 'number_length' => 3, 'last_number' => 0],
            ['record_type' => 'position', 'prefix' => 'AHG-PO-', 'number_length' => 4, 'last_number' => 0],
            ['record_type' => 'employee', 'prefix' => 'AHG-EM-', 'number_length' => 4, 'last_number' => 0],
            ['record_type' => 'business_item', 'prefix' => 'AHG-BI-', 'number_length' => 4, 'last_number' => 0],
        ];

        foreach ($sequences as $sequence) {
            CodeSequence::firstOrCreate(
                ['record_type' => $sequence['record_type']],
                [
                    'prefix' => $sequence['prefix'],
                    'number_length' => $sequence['number_length'],
                    'last_number' => $sequence['last_number'],
                ]
            );
        }
    }
}
