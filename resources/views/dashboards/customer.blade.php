@extends('layouts.app')
@section('title','Customer Dashboard')
@section('content')
<div class="dashboard-layout">
<aside class="sidebar"><a class="side-link active" href="{{ route('dashboard') }}"><i data-lucide="layout-dashboard"></i>Dashboard</a><a class="side-link" href="{{ route('requests.index') }}"><i data-lucide="clipboard-list"></i>My Requirements</a><a class="side-link" href="{{ route('bookings.index') }}"><i data-lucide="calendar-check"></i>My Bookings</a><a class="side-link" href="{{ route('support.index') }}"><i data-lucide="life-buoy"></i>Support Tickets</a></aside>
<section class="dashboard-main"><h1>Customer Dashboard</h1><p class="meta">Welcome back, {{ auth()->user()->name }}</p>
<div class="stats-grid"><div class="stat-card">Total Requests<strong>{{ $totalRequests }}</strong></div><div class="stat-card">Active Bookings<strong>{{ $activeBookingsCount }}</strong></div><div class="stat-card">Received Quotations<strong>{{ $totalQuotations }}</strong></div><div class="stat-card">Completed Services<strong>{{ $completedBookingsCount }}</strong></div></div>
<div class="panel"><div style="display:flex;justify-content:space-between"><h3 style="margin:0;color:var(--navy)">Recent requirements</h3><a class="btn btn-primary" href="{{ route('requests.create') }}">Post requirement</a></div><table class="table"><thead><tr><th>Request</th><th>Category</th><th>Status</th><th></th></tr></thead><tbody>@forelse($requests as $request)<tr><td>{{ $request->title }}</td><td>{{ $request->category->name }}</td><td><span class="badge">{{ $request->status }}</span></td><td><a href="{{ route('requests.show',$request) }}">View</a></td></tr>@empty<tr><td colspan="4">No requirements posted yet.</td></tr>@endforelse</tbody></table></div></section></div>
@endsection
