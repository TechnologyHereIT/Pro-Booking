<?php

namespace Tests\Unit;

use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_service_can_be_created()
    {
        $service = Service::create([
            'name' => 'Test Service',
            'description' => 'Test description',
            'price' => 100.00,
            'price_type' => 'per_hour',
            'icon' => 'star',
            'is_active' => true,
        ]);

        $this->assertDatabaseHas('services', [
            'name' => 'Test Service',
            'price_type' => 'per_hour',
        ]);
    }

    public function test_service_can_be_active_or_inactive()
    {
        $activeService = Service::factory()->create(['is_active' => true]);
        $inactiveService = Service::factory()->create(['is_active' => false]);

        $this->assertTrue($activeService->is_active);
        $this->assertFalse($inactiveService->is_active);
    }

    public function test_service_scope_active_returns_only_active_services()
    {
        Service::factory()->create(['is_active' => true]);
        Service::factory()->create(['is_active' => false]);
        Service::factory()->create(['is_active' => true]);

        $activeServices = Service::active()->get();

        $this->assertCount(2, $activeServices);
        $activeServices->each(function ($service) {
            $this->assertTrue($service->is_active);
        });
    }

    public function test_service_price_type_can_be_per_hour()
    {
        $service = Service::factory()->create(['price_type' => 'per_hour']);

        $this->assertEquals('per_hour', $service->price_type);
    }

    public function test_service_price_type_can_be_per_day()
    {
        $service = Service::factory()->create(['price_type' => 'per_day']);

        $this->assertEquals('per_day', $service->price_type);
    }

    public function test_service_price_type_can_be_fixed()
    {
        $service = Service::factory()->create(['price_type' => 'fixed']);

        $this->assertEquals('fixed', $service->price_type);
    }
}
