@extends('layouts.app')
@section('title','My Bookings')
@section('content')
<div class="container section"><h1 style="color:var(--navy)">Bookings</h1><div class="panel"><table class="table"><thead><tr><th>Booking ID</th><th>Service</th><th>Customer</th><th>Provider</th><th>Amount</th><th>Status</th><th></th></tr></thead><tbody>@forelse($bookings as $booking)<tr><td>{{ $booking->booking_number }}</td><td>{{ $booking->request->title }}</td><td>{{ $booking->customer->name }}</td><td>{{ $booking->provider->name }}</td><td>₹{{ number_format((float)$booking->amount) }}</td><td><span class="badge">{{ str_replace('_',' ',ucfirst($booking->status)) }}</span></td><td><a href="{{ route('bookings.show',$booking) }}">View</a></td></tr>@empty<tr><td colspan="7">No bookings found.</td></tr>@endforelse</tbody></table>{{ $bookings->links() }}</div></div>
@endsection
