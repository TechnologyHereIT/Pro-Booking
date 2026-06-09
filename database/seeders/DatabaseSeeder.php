<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            CitySeeder::class,
            OfficeSeeder::class,
            StaffSeeder::class,
        ]);

        User::create([
            'name' => 'مدير النظام',
            'email' => 'mohannadyahia@icloud.com',
            'password' => \Illuminate\Support\Facades\Hash::make('A_123456'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);
    }
}
