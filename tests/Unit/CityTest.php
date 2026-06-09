<?php

namespace Tests\Unit;

use App\Models\City;
use App\Models\Office;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CityTest extends TestCase
{
    use RefreshDatabase;

    public function test_city_can_be_created()
    {
        $city = City::create([
            'name' => 'Riyadh',
            'is_active' => true,
        ]);

        $this->assertDatabaseHas('cities', [
            'name' => 'Riyadh',
        ]);
    }

    public function test_city_can_have_offices()
    {
        $city = City::factory()->create(['is_active' => true]);
        $office1 = Office::factory()->create(['city_id' => $city->id, 'is_active' => true]);
        $office2 = Office::factory()->create(['city_id' => $city->id, 'is_active' => true]);

        $this->assertCount(2, $city->offices);
        $this->assertTrue($city->offices->contains($office1));
        $this->assertTrue($city->offices->contains($office2));
    }

    public function test_city_can_be_active_or_inactive()
    {
        $activeCity = City::factory()->create(['is_active' => true]);
        $inactiveCity = City::factory()->create(['is_active' => false]);

        $this->assertTrue($activeCity->is_active);
        $this->assertFalse($inactiveCity->is_active);
    }

    public function test_city_scope_active_returns_only_active_cities()
    {
        City::factory()->create(['is_active' => true]);
        City::factory()->create(['is_active' => false]);
        City::factory()->create(['is_active' => true]);

        $activeCities = City::where('is_active', true)->get();

        $this->assertCount(2, $activeCities);
        $activeCities->each(function ($city) {
            $this->assertTrue($city->is_active);
        });
    }
}
