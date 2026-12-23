@extends('layouts.app')
@section('title','Admin Dashboard')
@section('content')
<div class="dashboard-layout">
<aside class="sidebar"><a class="side-link active" href="{{ route('dashboard') }}"><i data-lucide="layout-dashboard"></i>Overview</a><a class="side-link" href="{{ route('bookings.index') }}"><i data-lucide="calendar-check"></i>Bookings</a><a class="side-link" href="{{ route('support.index') }}"><i data-lucide="life-buoy"></i>Support Tickets</a></aside>
<section class="dashboard-main"><h1>Admin Dashboard</h1><p class="meta">Platform overview</p>
<div class="stats-grid"><div class="stat-card">Total Users<strong>{{ $usersCount }}</strong></div><div class="stat-card">Service Providers<strong>{{ $providersCount }}</strong></div><div class="stat-card">Requests<strong>{{ $requestsCount }}</strong></div><div class="stat-card">Bookings<strong>{{ $bookingsCount }}</strong></div></div>
<div class="panel"><h3 style="margin-top:0;color:var(--navy)">Recent support tickets</h3><table class="table"><thead><tr><th>Ticket</th><th>Subject</th><th>Status</th><th></th></tr></thead><tbody>@forelse($tickets as $ticket)<tr><td>{{ $ticket->ticket_number }}</td><td>{{ $ticket->subject }}</td><td><span class="badge">{{ $ticket->status }}</span></td><td><a href="{{ route('support.show',$ticket) }}">Open</a></td></tr>@empty<tr><td colspan="4">No support tickets.</td></tr>@endforelse</tbody></table></div></section></div>
@endsection
