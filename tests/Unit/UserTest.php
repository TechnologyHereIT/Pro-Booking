<?php

namespace Tests\Unit;

use App\Models\User;
use App\Models\Booking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_be_created()
    {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'role' => 'company',
            'is_approved' => false,
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'role' => 'company',
        ]);
    }

    public function test_user_can_be_admin()
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->assertTrue($user->isAdmin());
        $this->assertFalse($user->isCompany());
        $this->assertFalse($user->isStaff());
    }

    public function test_user_can_be_company()
    {
        $user = User::factory()->create(['role' => 'company']);

        $this->assertFalse($user->isAdmin());
        $this->assertTrue($user->isCompany());
        $this->assertFalse($user->isStaff());
    }

    public function test_user_can_be_staff()
    {
        $user = User::factory()->create(['role' => 'staff']);

        $this->assertFalse($user->isAdmin());
        $this->assertFalse($user->isCompany());
        $this->assertTrue($user->isStaff());
    }

    public function test_user_can_have_bookings()
    {
        $user = User::factory()->create(['role' => 'company']);
        $booking = Booking::factory()->create(['user_id' => $user->id]);

        $this->assertCount(1, $user->bookings);
        $this->assertEquals($booking->id, $user->bookings->first()->id);
    }

    public function test_user_can_be_approved()
    {
        $user = User::factory()->create(['is_approved' => false]);

        $this->assertFalse($user->is_approved);

        $user->update(['is_approved' => true]);

        $this->assertTrue($user->fresh()->is_approved);
    }
}
