@extends('layouts.app')
@section('title','Provider Dashboard')
@section('content')
<div class="dashboard-layout">
<aside class="sidebar"><a class="side-link active" href="{{ route('dashboard') }}"><i data-lucide="layout-dashboard"></i>Overview</a><a class="side-link" href="{{ route('requests.index') }}"><i data-lucide="briefcase"></i>Available Jobs</a><a class="side-link" href="{{ route('bookings.index') }}"><i data-lucide="calendar-check"></i>My Bookings</a><a class="side-link" href="{{ route('support.index') }}"><i data-lucide="life-buoy"></i>Support</a></aside>
<section class="dashboard-main"><h1>Provider Dashboard</h1><p class="meta">Welcome back, {{ auth()->user()->name }}</p>
<div class="stats-grid"><div class="stat-card">Available Jobs<strong>{{ $availableJobsCount }}</strong></div><div class="stat-card">Active Jobs<strong>{{ $activeBookingsCount }}</strong></div><div class="stat-card">Quotations<strong>{{ $quotations->count() }}</strong></div><div class="stat-card">Earnings<strong>₹{{ number_format((float)$earnings) }}</strong></div></div>
<div class="panel"><h3 style="margin-top:0;color:var(--navy)">Open requirements</h3><table class="table"><thead><tr><th>Requirement</th><th>Location</th><th>Budget</th><th></th></tr></thead><tbody>@forelse($availableRequests as $request)<tr><td>{{ $request->title }}</td><td>{{ $request->location }}</td><td>{{ $request->budget_min ? '₹'.$request->budget_min.'+' : 'Flexible' }}</td><td><a href="{{ route('requests.show',$request) }}">Submit quote</a></td></tr>@empty<tr><td colspan="4">No open jobs available.</td></tr>@endforelse</tbody></table></div></section></div>
@endsection
