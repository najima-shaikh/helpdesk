<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Booking;
use App\Models\Quotation;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_each_role_dashboard_renders_successfully(): void
    {
        foreach (['customer', 'provider', 'admin'] as $role) {
            $user = User::factory()->create(['role' => $role]);

            $this->actingAs($user)
                ->get(route('dashboard'))
                ->assertOk();
        }
    }

    public function test_provider_can_browse_open_and_quoted_jobs(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $provider = User::factory()->create(['role' => 'provider']);
        $category = Category::create([
            'name' => 'Plumbing',
            'slug' => 'plumbing',
            'description' => 'Pipe repair',
            'is_active' => true,
        ]);
        ServiceRequest::create([
            'request_number' => 'REQ-TEST-001',
            'customer_id' => $customer->id,
            'category_id' => $category->id,
            'title' => 'Quoted plumbing job',
            'description' => 'Fix a leaking tap.',
            'location' => 'Sangamner',
            'urgency' => 'normal',
            'status' => 'quoted',
        ]);

        $this->actingAs($provider)
            ->get(route('requests.index'))
            ->assertOk()
            ->assertSee('Available Jobs')
            ->assertSee('Quoted plumbing job');
    }

    public function test_customer_can_accept_a_provider_quotation_and_create_a_booking(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $provider = User::factory()->create(['role' => 'provider']);
        $category = Category::create([
            'name' => 'Electrical',
            'slug' => 'electrical',
            'description' => 'Electrical repairs',
            'is_active' => true,
        ]);

        $this->actingAs($customer)
            ->post(route('requests.store'), [
                'title' => 'Repair a faulty switch',
                'category_id' => $category->id,
                'description' => 'One wall switch is not working.',
                'location' => 'Sangamner',
                'urgency' => 'normal',
            ])
            ->assertRedirect(route('dashboard'));

        $serviceRequest = ServiceRequest::firstOrFail();

        $this->actingAs($provider)
            ->post(route('quotations.store', $serviceRequest), [
                'quoted_price' => 650,
                'estimated_completion' => 'About 1 hour',
                'details' => 'Includes inspection and repair.',
            ])
            ->assertRedirect();

        $quotation = Quotation::firstOrFail();

        $this->actingAs($customer)
            ->post(route('quotations.accept', $quotation))
            ->assertRedirect();

        $this->actingAs($customer)
            ->post(route('quotations.accept', $quotation))
            ->assertStatus(409);

        $this->assertDatabaseHas('bookings', [
            'service_request_id' => $serviceRequest->id,
            'customer_id' => $customer->id,
            'provider_id' => $provider->id,
            'quotation_id' => $quotation->id,
        ]);
        $this->assertSame('assigned', $serviceRequest->fresh()->status);
        $this->assertSame(1, Booking::count());
    }

    public function test_booking_status_changes_follow_role_and_workflow(): void
    {
        [$customer, $provider, $booking] = $this->createPendingBooking();

        $this->actingAs($provider)
            ->patch(route('bookings.status', $booking), ['status' => 'completed'])
            ->assertStatus(422);

        $this->actingAs($customer)
            ->patch(route('bookings.status', $booking), ['status' => 'in_progress'])
            ->assertStatus(422);

        $this->actingAs($provider)
            ->patch(route('bookings.status', $booking), ['status' => 'confirmed'])
            ->assertRedirect();

        $this->assertSame('confirmed', $booking->fresh()->status);
        $this->assertDatabaseHas('booking_status_histories', [
            'booking_id' => $booking->id,
            'from_status' => 'pending',
            'to_status' => 'confirmed',
            'changed_by' => $provider->id,
        ]);
    }

    private function createPendingBooking(): array
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $provider = User::factory()->create(['role' => 'provider']);
        $category = Category::create([
            'name' => 'Home Repair',
            'slug' => 'home-repair',
            'description' => 'General home repairs',
            'is_active' => true,
        ]);
        $serviceRequest = ServiceRequest::create([
            'request_number' => 'REQ-BOOKING-TEST',
            'customer_id' => $customer->id,
            'category_id' => $category->id,
            'title' => 'Repair a cabinet',
            'description' => 'Fix a loose cabinet hinge.',
            'location' => 'Sangamner',
            'urgency' => 'normal',
            'status' => 'assigned',
        ]);
        $quotation = Quotation::create([
            'service_request_id' => $serviceRequest->id,
            'provider_id' => $provider->id,
            'quoted_price' => 500,
            'estimated_completion' => '1 hour',
            'status' => 'accepted',
        ]);
        $booking = Booking::create([
            'booking_number' => 'BK-BOOKING-TEST',
            'customer_id' => $customer->id,
            'provider_id' => $provider->id,
            'service_request_id' => $serviceRequest->id,
            'quotation_id' => $quotation->id,
            'status' => 'pending',
            'amount' => 500,
        ]);

        return [$customer, $provider, $booking];
    }
}
