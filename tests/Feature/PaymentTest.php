<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Payment;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_payment_order_is_reused_and_success_requires_a_valid_signature(): void
    {
        Http::fake([
            'https://api.razorpay.com/v1/orders' => Http::response(['id' => 'order_test_123'], 200),
            'https://api.razorpay.com/v1/payments/pay_test_456' => Http::sequence()
                ->push([
                    'status' => 'authorized',
                    'order_id' => 'order_test_123',
                    'amount' => 100000,
                    'currency' => 'INR',
                ], 200)
                ->push([
                    'status' => 'captured',
                    'order_id' => 'order_test_123',
                    'amount' => 100000,
                    'currency' => 'INR',
                ], 200),
        ]);
        Config::set('services.razorpay.key_id', 'rzp_test_key');
        Config::set('services.razorpay.key_secret', 'test_secret');

        [$customer, $booking] = $this->createBooking();

        $this->actingAs($customer)
            ->post(route('payments.create', $booking))
            ->assertOk()
            ->assertViewIs('payments.checkout');
        $this->post(route('payments.create', $booking))
            ->assertOk()
            ->assertViewIs('payments.checkout');

        Http::assertSentCount(1);
        $this->assertDatabaseCount('payments', 1);

        $payment = Payment::firstOrFail();
        $paymentId = 'pay_test_456';
        $signature = hash_hmac('sha256', 'order_test_123|'.$paymentId, 'test_secret');
        $payload = [
            'razorpay_order_id' => 'order_test_123',
            'razorpay_payment_id' => $paymentId,
            'razorpay_signature' => 'invalid',
        ];

        $this->post(route('payments.verify'), $payload)->assertStatus(422);
        $this->assertSame('created', $payment->fresh()->status);

        $payload['razorpay_signature'] = $signature;
        $this->post(route('payments.verify'), $payload)->assertStatus(422);
        $this->assertSame('created', $payment->fresh()->status);

        $this->post(route('payments.verify'), $payload)
            ->assertRedirect(route('bookings.show', $booking));

        $this->assertSame('paid', $payment->fresh()->status);
        $this->assertSame('paid', $booking->fresh()->payment_status);
    }

    private function createBooking(): array
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $provider = User::factory()->create(['role' => 'provider']);
        $category = Category::create([
            'name' => 'Test Service',
            'slug' => 'test-service',
            'description' => 'Test service category',
            'is_active' => true,
        ]);
        $serviceRequest = ServiceRequest::create([
            'request_number' => 'REQ-PAYMENT-TEST',
            'customer_id' => $customer->id,
            'category_id' => $category->id,
            'title' => 'Test booking',
            'description' => 'Test payment flow',
            'location' => 'Sangamner',
            'urgency' => 'normal',
            'status' => 'assigned',
        ]);
        $quotation = \App\Models\Quotation::create([
            'service_request_id' => $serviceRequest->id,
            'provider_id' => $provider->id,
            'quoted_price' => 1000,
            'estimated_completion' => '1 hour',
            'status' => 'accepted',
        ]);
        $booking = Booking::create([
            'booking_number' => 'BK-PAYMENT-TEST',
            'customer_id' => $customer->id,
            'provider_id' => $provider->id,
            'service_request_id' => $serviceRequest->id,
            'quotation_id' => $quotation->id,
            'status' => 'confirmed',
            'amount' => 1000,
        ]);

        return [$customer, $booking];
    }
}
