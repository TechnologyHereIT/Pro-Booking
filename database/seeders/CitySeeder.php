<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cities = [
            ['name' => 'الرياض', 'slug' => 'riyadh', 'is_active' => true],
            ['name' => 'جدة', 'slug' => 'jeddah', 'is_active' => true],
            ['name' => 'الدمام', 'slug' => 'dammam', 'is_active' => true],
            ['name' => 'مكة المكرمة', 'slug' => 'makkah', 'is_active' => true],
            ['name' => 'المدينة المنورة', 'slug' => 'madinah', 'is_active' => true],
            ['name' => 'الخبر', 'slug' => 'khobar', 'is_active' => true],
            ['name' => 'تبوك', 'slug' => 'tabuk', 'is_active' => true],
            ['name' => 'الطائف', 'slug' => 'taif', 'is_active' => true],
            ['name' => 'أبها', 'slug' => 'abha', 'is_active' => true],
            ['name' => 'بريدة', 'slug' => 'buraydah', 'is_active' => true],
            ['name' => 'حائل', 'slug' => 'hail', 'is_active' => true],
            ['name' => 'عرعر', 'slug' => 'arar', 'is_active' => true],
            ['name' => 'الجبيل', 'slug' => 'jubail', 'is_active' => true],
            ['name' => 'ينبع', 'slug' => 'yanbu', 'is_active' => true],
            ['name' => 'القصيم', 'slug' => 'qassim', 'is_active' => true],
        ];

        DB::table('cities')->insert($cities);
    }
}