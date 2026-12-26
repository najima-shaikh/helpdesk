<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomRequirementTest extends TestCase
{
    use RefreshDatabase;

    public function test_provider_does_not_see_customer_only_custom_requirement_action(): void
    {
        $this->seed();

        $provider = User::where('email', 'provider@helpdesk.test')->firstOrFail();
        $service = Service::where('slug', 'electrician-service')->firstOrFail();

        $this->actingAs($provider)
            ->get(route('services.show', $service->slug))
            ->assertOk()
            ->assertDontSee('Post custom requirement')
            ->assertSee('Only customer accounts can post a custom requirement.');
    }

    public function test_customer_can_submit_a_custom_requirement_from_service_page(): void
    {
        $this->seed();

        $customer = User::where('email', 'customer@helpdesk.test')->firstOrFail();
        $service = Service::where('slug', 'electrician-service')->firstOrFail();

        $this->actingAs($customer)
            ->get(route('services.show', $service->slug))
            ->assertOk()
            ->assertSee('Post custom requirement')
            ->assertSee(route('requests.create', ['category_id' => $service->category_id]));

        $this->actingAs($customer)
            ->get(route('requests.create', ['category_id' => $service->category_id]))
            ->assertOk()
            ->assertSee('Tell us what you need')
            ->assertSee('value="'.$service->category_id.'" selected', false);

        $this->actingAs($customer)
            ->post(route('requests.store'), [
                'title' => 'Custom electrician request',
                'category_id' => $service->category_id,
                'description' => 'Please inspect and repair two faulty switches.',
                'location' => 'Sangamner, Maharashtra',
                'urgency' => 'normal',
            ])
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('service_requests', [
            'title' => 'Custom electrician request',
            'customer_id' => $customer->id,
            'category_id' => $service->category_id,
        ]);
    }
}
