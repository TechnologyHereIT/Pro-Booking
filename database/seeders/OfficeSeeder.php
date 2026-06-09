<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OfficeSeeder extends Seeder
{
    public function run(): void
    {
        $offices = [
            ['city_id' => 1, 'name' => 'مكتب فردي برج الملك فهد', 'type' => 'individual', 'capacity' => 1, 'price_per_hour' => 120, 'price_per_day' => 800, 'is_active' => 1],
            ['city_id' => 1, 'name' => 'غرفة اجتماعات العليا', 'type' => 'meeting', 'capacity' => 8, 'price_per_hour' => 250, 'price_per_day' => 1500, 'is_active' => 1],
            ['city_id' => 1, 'name' => 'مكتب فريق عمل 5 اشخاص', 'type' => 'team', 'capacity' => 5, 'price_per_hour' => 350, 'price_per_day' => 2200, 'is_active' => 1],
            ['city_id' => 2, 'name' => 'مكتب فردي كورنيش جدة', 'type' => 'individual', 'capacity' => 1, 'price_per_hour' => 130, 'price_per_day' => 850, 'is_active' => 1],
            ['city_id' => 2, 'name' => 'غرفة اجتماعات جدة بلازا', 'type' => 'meeting', 'capacity' => 10, 'price_per_hour' => 280, 'price_per_day' => 1800, 'is_active' => 1],
            ['city_id' => 3, 'name' => 'مكتب فريق الدمام', 'type' => 'team', 'capacity' => 4, 'price_per_hour' => 300, 'price_per_day' => 1900, 'is_active' => 1],
        ];

        DB::table('offices')->insert($offices);
    }
}