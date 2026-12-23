<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Quotation;
use App\Models\ServiceRequest;
use App\Models\SupportTicket;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        if ($user->role === 'admin') {
            return view('dashboards.admin', [
                'usersCount' => \App\Models\User::count(),
                'providersCount' => \App\Models\User::where('role', 'provider')->count(),
                'requestsCount' => ServiceRequest::count(),
                'bookingsCount' => Booking::count(),
                'tickets' => SupportTicket::latest()->take(8)->get(),
            ]);
        }
        if ($user->role === 'provider') {
            $profile = $user->providerProfile;
            return view('dashboards.provider', [
                'profile' => $profile,
                'availableRequests' => ServiceRequest::whereIn('status', ['open', 'quoted'])->with('category')->latest()->take(8)->get(),
                'availableJobsCount' => ServiceRequest::whereIn('status', ['open', 'quoted'])->count(),
                'quotations' => Quotation::where('provider_id', $user->id)->latest()->take(8)->get(),
                'bookings' => Booking::where('provider_id', $user->id)->latest()->take(8)->get(),
                'activeBookingsCount' => Booking::where('provider_id', $user->id)->whereNotIn('status', ['completed', 'cancelled'])->count(),
                'earnings' => Booking::where('provider_id', $user->id)->where('payment_status', 'paid')->sum('amount'),
            ]);
        }
        return view('dashboards.customer', [
            'requests' => ServiceRequest::where('customer_id', $user->id)->with('category')->latest()->take(8)->get(),
            'totalRequests' => ServiceRequest::where('customer_id', $user->id)->count(),
            'bookings' => Booking::where('customer_id', $user->id)->latest()->take(8)->get(),
            'activeBookingsCount' => Booking::where('customer_id', $user->id)->whereNotIn('status', ['completed', 'cancelled'])->count(),
            'completedBookingsCount' => Booking::where('customer_id', $user->id)->where('status', 'completed')->count(),
            'quotations' => Quotation::whereHas('request', fn ($q) => $q->where('customer_id', $user->id))->latest()->take(8)->get(),
            'totalQuotations' => Quotation::whereHas('request', fn ($q) => $q->where('customer_id', $user->id))->count(),
        ]);
    }
}
