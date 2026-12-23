<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PaymentController extends Controller
{
    public function createOrder(Request $request, Booking $booking)
    {
        abort_unless($request->user()->id === $booking->customer_id, 403);
        abort_if(in_array($booking->status, ['cancelled', 'disputed'], true), 409, 'Payment is unavailable for this booking.');
        if ($booking->payment_status === 'paid') {
            return redirect()->route('bookings.show', $booking);
        }

        $keyId = config('services.razorpay.key_id');
        $keySecret = config('services.razorpay.key_secret');
        if (! $keyId || ! $keySecret) {
            return back()->withErrors(['payment' => 'Razorpay test credentials are not configured.']);
        }
        $commissionRate = (float) config('services.razorpay.commission_percent');
        if ($commissionRate < 0 || $commissionRate > 100) {
            return back()->withErrors(['payment' => 'The platform commission setting must be between 0 and 100.']);
        }

        $payment = Payment::where('booking_id', $booking->id)->first();
        if ($payment?->status === 'created' && $payment->gateway_order_id) {
            return view('payments.checkout', compact('booking', 'payment', 'keyId'));
        }

        $response = Http::withBasicAuth($keyId, $keySecret)
            ->post('https://api.razorpay.com/v1/orders', [
                'amount' => (int) round($booking->amount * 100),
                'currency' => 'INR',
                'receipt' => $booking->booking_number,
            ]);
        if (! $response->successful()) {
            return back()->withErrors(['payment' => 'Could not create a Razorpay order.']);
        }
        $order = $response->json();
        if (! is_array($order) || empty($order['id'])) {
            return back()->withErrors(['payment' => 'Razorpay returned an invalid order response.']);
        }
        $commission = round($booking->amount * $commissionRate / 100, 2);
        $payment = Payment::updateOrCreate(
            ['booking_id' => $booking->id],
            [
                'customer_id' => $booking->customer_id,
                'gateway' => 'razorpay',
                'gateway_order_id' => $order['id'],
                'amount' => $booking->amount,
                'commission' => $commission,
                'provider_amount' => round($booking->amount - $commission, 2),
                'status' => 'created',
                'gateway_payment_id' => null,
                'paid_at' => null,
            ]
        );
        return view('payments.checkout', compact('booking', 'payment', 'keyId'));
    }

    public function verify(Request $request)
    {
        $data = $request->validate([
            'razorpay_order_id' => ['required', 'string'],
            'razorpay_payment_id' => ['required', 'string'],
            'razorpay_signature' => ['required', 'string'],
        ]);
        $payment = Payment::where('gateway_order_id', $data['razorpay_order_id'])->firstOrFail();
        abort_unless(auth()->id() === $payment->customer_id, 403);
        if ($payment->status === 'paid' && $payment->gateway_payment_id === $data['razorpay_payment_id']) {
            return redirect()->route('bookings.show', $payment->booking_id)->with('success', 'Payment was already verified.');
        }
        abort_unless($payment->status === 'created', 409, 'This payment is no longer awaiting verification.');

        $secret = config('services.razorpay.key_secret');
        abort_unless($secret, 503, 'Razorpay credentials are not configured.');
        $expected = hash_hmac('sha256', $data['razorpay_order_id'].'|'.$data['razorpay_payment_id'], $secret);
        if (! hash_equals($expected, $data['razorpay_signature'])) {
            abort(422, 'Payment signature verification failed.');
        }
        $gatewayResponse = Http::withBasicAuth(config('services.razorpay.key_id'), $secret)
            ->connectTimeout(5)
            ->timeout(15)
            ->get('https://api.razorpay.com/v1/payments/'.$data['razorpay_payment_id']);
        if (! $gatewayResponse->successful()) {
            abort(502, 'Razorpay could not confirm the payment status.');
        }
        $gatewayPayment = $gatewayResponse->json();
        $expectedAmount = (int) round((float) $payment->amount * 100);
        abort_unless(
            is_array($gatewayPayment)
            && ($gatewayPayment['status'] ?? null) === 'captured'
            && ($gatewayPayment['order_id'] ?? null) === $payment->gateway_order_id
            && ($gatewayPayment['amount'] ?? null) === $expectedAmount
            && ($gatewayPayment['currency'] ?? null) === 'INR',
            422,
            'Razorpay has not captured the expected payment.'
        );

        $payment->update([
            'gateway_payment_id' => $data['razorpay_payment_id'],
            'status' => 'paid',
            'paid_at' => now(),
        ]);
        $payment->booking()->update(['payment_status' => 'paid']);
        return redirect()->route('bookings.show', $payment->booking_id)->with('success', 'Payment verified successfully.');
    }
}
