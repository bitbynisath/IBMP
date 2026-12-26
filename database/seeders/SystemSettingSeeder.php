<?php

namespace Database\Seeders;

use App\Models\SystemSetting;
use Illuminate\Database\Seeder;

class SystemSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['setting_key' => 'password_min_length', 'setting_value' => '10', 'data_type' => 'integer'],
            ['setting_key' => 'password_require_number', 'setting_value' => 'true', 'data_type' => 'boolean'],
            ['setting_key' => 'password_require_uppercase', 'setting_value' => 'true', 'data_type' => 'boolean'],
            ['setting_key' => 'session_idle_minutes', 'setting_value' => '30', 'data_type' => 'integer'],
            ['setting_key' => 'login_max_attempts', 'setting_value' => '5', 'data_type' => 'integer'],
            ['setting_key' => 'login_lock_minutes', 'setting_value' => '5', 'data_type' => 'integer'],
            ['setting_key' => 'transfer_backdate_limit_days', 'setting_value' => '30', 'data_type' => 'integer'],
            ['setting_key' => 'transfer_requires_approval', 'setting_value' => 'false', 'data_type' => 'boolean'],
            ['setting_key' => 'employee_can_view_own_progress', 'setting_value' => 'false', 'data_type' => 'boolean'],
            ['setting_key' => 'default_currency', 'setting_value' => 'LKR', 'data_type' => 'string'],
        ];

        foreach ($settings as $setting) {
            SystemSetting::firstOrCreate(
                ['setting_key' => $setting['setting_key']],
                [
                    'setting_value' => $setting['setting_value'],
                    'data_type' => $setting['data_type'],
                ]
            );
        }
    }
}
