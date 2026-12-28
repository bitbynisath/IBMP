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
            'Customer' => [
                'view customers',
                'add customers',
                'update customers',
                'delete customers',
            ],
            'Service' => [
                'view service items',
                'add service items',
                'update service items',
                'delete service items',
                'view service deliveries',
                'update service deliveries',
                'complete service deliveries',
            ],
            'Staff' => [
                'view staff',
                'add staff',
                'update staff',
                'delete staff',
            ],
            'Inquiry' => [
                'view inquiries',
                'add inquiries',
                'update inquiries',
                'delete inquiries',
            ],
            'Payment' => [
                'view payments',
                'add payments',
                'update payments',
                'delete payments',
                'verify payments',
            ],
            'Booking & Appointment' => [
                'view bookings',
                'add bookings',
                'update bookings',
                'delete bookings',
                'change booking status',
                'reschedule bookings',
                'cancel bookings',
                'view appointment reminders',
                'add appointment reminders',
                'update appointment reminders',
                'delete appointment reminders',
                'send appointment reminders',
            ],
            'Consultancy' => [
                'view consultation types',
                'add consultation types',
                'update consultation types',
                'delete consultation types',
                'view consultations',
                'add consultations',
                'update consultations',
                'delete consultations',
                'complete consultations',
            ],
            'Treatment' => [
                'view treatment cases',
                'add treatment cases',
                'update treatment cases',
                'delete treatment cases',
                'view treatment sessions',
                'add treatment sessions',
                'update treatment sessions',
                'delete treatment sessions',
                'complete treatment sessions',
            ],
            'Course' => [
                'view course classes',
                'add course classes',
                'update course classes',
                'delete course classes',
                'view course exams',
                'add course exams',
                'update course exams',
                'delete course exams',
            ],
            'Licence' => [
                'view licence applications',
                'add licence applications',
                'update licence applications',
                'delete licence applications',
                'assign licence officers',
                'verify licence applications',
                'submit licence applications',
                'issue licences',
                'view licence documents',
                'upload licence documents',
                'update licence documents',
                'delete licence documents',
                'verify licence documents',
            ],
        ];

        $categories = PermissionCategory::whereIn(
            'name',
            array_keys($permissionsByCategory)
        )->pluck('id', 'name');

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
