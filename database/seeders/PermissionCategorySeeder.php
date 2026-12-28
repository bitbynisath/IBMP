<?php

namespace Database\Seeders;

use App\Models\PermissionCategory;
use Illuminate\Database\Seeder;

class PermissionCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Customer',
            'Service',
            'Staff',
            'Inquiry',
            'Payment',
            'Booking & Appointment',
            'Consultancy',
            'Treatment',
            'Course',
            'Licence',
        ];

        foreach ($categories as $name) {
            PermissionCategory::firstOrCreate(['name' => $name]);
        }
    }
}
