<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        $staff = [
            // الرياض
            ['city_id' => 1, 'full_name' => 'سارة آل سعود', 'role' => 'receptionist', 'price_per_hour' => 150, 'skills' => '5 سنوات خبرة', 'is_active' => 1],
            ['city_id' => 1, 'full_name' => 'محمد العتيبي', 'role' => 'secretary', 'price_per_hour' => 120, 'skills' => '3 سنوات خبرة', 'is_active' => 1],
            ['city_id' => 1, 'full_name' => 'فاطمة الدوسري', 'role' => 'coordinator', 'price_per_hour' => 180, 'skills' => '7 سنوات خبرة', 'is_active' => 1],
            ['city_id' => 1, 'full_name' => 'أحمد القحطاني', 'role' => 'translator', 'price_per_hour' => 220, 'skills' => '4 سنوات خبرة', 'is_active' => 1],
            
            // جدة
            ['city_id' => 2, 'full_name' => 'نورا الزهراني', 'role' => 'receptionist', 'price_per_hour' => 160, 'skills' => '6 سنوات خبرة', 'is_active' => 1],
            ['city_id' => 2, 'full_name' => 'خالد البقمي', 'role' => 'tech_support', 'price_per_hour' => 200, 'skills' => '4 سنوات خبرة', 'is_active' => 1],
            ['city_id' => 2, 'full_name' => 'مريم الغامدي', 'role' => 'host', 'price_per_hour' => 140, 'skills' => '2 سنوات خبرة', 'is_active' => 1],
            
            // الدمام
            ['city_id' => 3, 'full_name' => 'عبدالله الشهراني', 'role' => 'secretary', 'price_per_hour' => 130, 'skills' => '3 سنوات خبرة', 'is_active' => 1],
            ['city_id' => 3, 'full_name' => 'هديل العنزي', 'role' => 'receptionist', 'price_per_hour' => 140, 'skills' => '4 سنوات خبرة', 'is_active' => 1],
        ];

        DB::table('staff')->insert($staff);
    }
}