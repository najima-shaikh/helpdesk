<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_provider_sees_sample_jobs_after_repeated_seeding(): void
    {
        $this->seed();
        $this->seed();

        $provider = User::where('email', 'provider@helpdesk.test')->firstOrFail();

        $this->actingAs($provider)
            ->get(route('requests.index'))
            ->assertOk()
            ->assertSee('Deep clean a two-bedroom home')
            ->assertSee('Install two ceiling fans')
            ->assertSee('Move a wardrobe across Sangamner');

        $this->assertSame(1, ServiceRequest::where('request_number', 'REQ-DEMO-CLEANING')->count());
    }

    public function test_demo_customer_and_provider_see_their_seeded_bookings(): void
    {
        $this->seed();

        $customer = User::where('email', 'customer@helpdesk.test')->firstOrFail();
        $provider = User::where('email', 'provider@helpdesk.test')->firstOrFail();

        $this->actingAs($customer)
            ->get(route('bookings.index'))
            ->assertOk()
            ->assertSee('BK-DEMO-ELECTRIC')
            ->assertSee('BK-DEMO-PLUMBING');

        $this->actingAs($provider)
            ->get(route('bookings.index'))
            ->assertOk()
            ->assertSee('BK-DEMO-PLUMBING')
            ->assertDontSee('BK-DEMO-ELECTRIC');

        $this->assertSame(1, Booking::where('booking_number', 'BK-DEMO-PLUMBING')->count());
    }
}
