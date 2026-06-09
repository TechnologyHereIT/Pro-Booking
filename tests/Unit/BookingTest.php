<?php

namespace Tests\Unit;

use App\Models\Booking;
use App\Models\User;
use App\Models\Office;
use App\Models\City;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_booking_can_be_created()
    {
        $city = City::factory()->create(['is_active' => true]);
        $office = Office::factory()->create(['city_id' => $city->id, 'is_active' => true]);
        $user = User::factory()->create(['role' => 'company', 'is_approved' => true]);

        $booking = Booking::create([
            'user_id' => $user->id,
            'office_id' => $office->id,
            'city_id' => $city->id,
            'start_at' => now()->addDay(),
            'duration_hours' => 2,
            'total_price' => 500.00,
            'status' => 'pending',
            'customer_name' => 'Test Customer',
            'customer_email' => 'test@example.com',
            'customer_phone' => '0501234567',
        ]);

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'customer_name' => 'Test Customer',
            'status' => 'pending',
        ]);
    }

    public function test_booking_belongs_to_user()
    {
        $user = User::factory()->create(['role' => 'company']);
        $city = City::factory()->create();
        $office = Office::factory()->create(['city_id' => $city->id]);

        $booking = Booking::factory()->create([
            'user_id' => $user->id,
            'office_id' => $office->id,
            'city_id' => $city->id,
        ]);

        $this->assertInstanceOf(User::class, $booking->user);
        $this->assertEquals($user->id, $booking->user->id);
    }

    public function test_booking_belongs_to_office()
    {
        $city = City::factory()->create();
        $office = Office::factory()->create(['city_id' => $city->id]);

        $booking = Booking::factory()->create([
            'office_id' => $office->id,
            'city_id' => $city->id,
        ]);

        $this->assertInstanceOf(Office::class, $booking->office);
        $this->assertEquals($office->id, $booking->office->id);
    }

    public function test_booking_can_have_staff()
    {
        $city = City::factory()->create();
        $office = Office::factory()->create(['city_id' => $city->id]);
        $staff1 = User::factory()->create(['role' => 'staff', 'is_approved' => true]);
        $staff2 = User::factory()->create(['role' => 'staff', 'is_approved' => true]);

        $booking = Booking::factory()->create([
            'office_id' => $office->id,
            'city_id' => $city->id,
        ]);

        $booking->staff()->attach([$staff1->id, $staff2->id]);

        $this->assertCount(2, $booking->staff);
        $this->assertTrue($booking->staff->contains($staff1));
        $this->assertTrue($booking->staff->contains($staff2));
    }

    public function test_booking_status_can_be_updated()
    {
        $city = City::factory()->create();
        $office = Office::factory()->create(['city_id' => $city->id]);

        $booking = Booking::factory()->create([
            'office_id' => $office->id,
            'city_id' => $city->id,
            'status' => 'pending',
        ]);

        $booking->update(['status' => 'confirmed']);

        $this->assertEquals('confirmed', $booking->fresh()->status);
    }
}
