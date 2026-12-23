<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingStatusHistory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    private const STATUSES = ['pending', 'confirmed', 'provider_assigned', 'in_progress', 'completed', 'cancelled', 'disputed'];

    public function index(Request $request)
    {
        $user = $request->user();
        $query = $user->role === 'provider'
            ? Booking::where('provider_id', $user->id)
            : Booking::where('customer_id', $user->id);
        if ($user->role === 'admin') $query = Booking::query();
        $bookings = $query->with('customer', 'provider', 'request')->latest()->paginate(12);
        return view('bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        $user = auth()->user();
        abort_unless($user->role === 'admin' || $booking->customer_id === $user->id || $booking->provider_id === $user->id, 403);
        $booking->load('customer', 'provider', 'request', 'histories', 'payment', 'review');
        $allowedStatuses = $this->allowedStatuses($user, $booking);
        return view('bookings.show', compact('booking', 'allowedStatuses'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $user = $request->user();
        abort_unless($user->role === 'admin' || $booking->provider_id === $user->id || $booking->customer_id === $user->id, 403);
        $data = $request->validate([
            'status' => ['required', Rule::in(self::STATUSES)],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);
        DB::transaction(function () use ($booking, $data, $user) {
            $lockedBooking = Booking::whereKey($booking->id)->lockForUpdate()->firstOrFail();
            abort_unless(in_array($data['status'], $this->allowedStatuses($user, $lockedBooking), true), 422, 'This status change is not allowed.');
            $oldStatus = $lockedBooking->status;
            $lockedBooking->update(['status' => $data['status']]);
            BookingStatusHistory::create([
                'booking_id' => $lockedBooking->id,
                'from_status' => $oldStatus,
                'to_status' => $data['status'],
                'changed_by' => $user->id,
                'note' => $data['note'] ?? null,
            ]);
            if (in_array($data['status'], ['completed', 'cancelled'], true)) {
                $lockedBooking->request()->update(['status' => $data['status']]);
            }
        });
        return back()->with('success', 'Booking status updated.');
    }

    private function allowedStatuses(User $user, Booking $booking): array
    {
        if ($user->role === 'admin') {
            return self::STATUSES;
        }

        if ($user->id === $booking->provider_id) {
            return match ($booking->status) {
                'pending' => ['confirmed', 'cancelled'],
                'confirmed' => ['provider_assigned', 'in_progress', 'cancelled'],
                'provider_assigned' => ['in_progress', 'cancelled'],
                'in_progress' => ['completed'],
                default => [],
            };
        }

        return match ($booking->status) {
            'pending', 'confirmed', 'provider_assigned', 'in_progress' => ['cancelled'],
            'completed' => ['disputed'],
            default => [],
        };
    }
}
