<?php

namespace Tests\Unit;

use App\Models\Office;
use App\Models\City;
use App\Models\Booking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OfficeTest extends TestCase
{
    use RefreshDatabase;

    public function test_office_can_be_created()
    {
        $city = City::factory()->create(['is_active' => true]);

        $office = Office::create([
            'city_id' => $city->id,
            'name' => 'Test Office',
            'capacity' => 10,
            'price_per_hour' => 100.00,
            'price_per_day' => 800.00,
            'is_active' => true,
        ]);

        $this->assertDatabaseHas('offices', [
            'name' => 'Test Office',
            'city_id' => $city->id,
        ]);
    }

    public function test_office_belongs_to_city()
    {
        $city = City::factory()->create();
        $office = Office::factory()->create(['city_id' => $city->id]);

        $this->assertInstanceOf(City::class, $office->city);
        $this->assertEquals($city->id, $office->city->id);
    }

    public function test_office_can_have_bookings()
    {
        $city = City::factory()->create();
        $office = Office::factory()->create(['city_id' => $city->id]);
        $booking = Booking::factory()->create(['office_id' => $office->id, 'city_id' => $city->id]);

        $this->assertCount(1, $office->bookings);
        $this->assertEquals($booking->id, $office->bookings->first()->id);
    }

    public function test_office_can_be_active_or_inactive()
    {
        $city = City::factory()->create();

        $activeOffice = Office::factory()->create(['city_id' => $city->id, 'is_active' => true]);
        $inactiveOffice = Office::factory()->create(['city_id' => $city->id, 'is_active' => false]);

        $this->assertTrue($activeOffice->is_active);
        $this->assertFalse($inactiveOffice->is_active);
    }

    public function test_office_has_image_url_accessor()
    {
        $city = City::factory()->create();
        $office = Office::factory()->create([
            'city_id' => $city->id,
            'image' => 'test-image.jpg',
        ]);

        $this->assertStringContainsString('test-image.jpg', $office->image_url);
    }
}
