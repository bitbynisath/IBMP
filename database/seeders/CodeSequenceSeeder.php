<?php

namespace Database\Seeders;

use App\Models\CodeSequence;
use Illuminate\Database\Seeder;

class CodeSequenceSeeder extends Seeder
{
    public function run(): void
    {
        CodeSequence::updateOrCreate(
            [
                'record_type' => 'business_item',
            ],
            [
                'prefix' => 'ITM',
                'number_length' => 4,
            ]
        );
    }
}