@extends('layouts.app')
@section('title',$service->title)
@section('content')
<section class="page-header"><div class="container"><div class="eyebrow">{{ $service->category->name }}</div><h1>{{ $service->title }}</h1></div></section>
<div class="container section">
<div class="detail-grid"><div class="detail-card"><h2>About this service</h2><p class="meta" style="line-height:1.8">{{ $service->description }}</p><h3>Coverage</h3><p>{{ $service->location ?: 'Sangamner and nearby areas' }}</p><h3>Starting price</h3><p class="price" style="font-size:24px">₹{{ number_format((float)$service->starting_price) }}</p></div>
<aside class="detail-card">
    <h3>{{ $service->provider?->name ?: 'Local provider' }}</h3>
    @if($service->provider?->providerProfile?->is_verified)<span class="verified"><i data-lucide="badge-check"></i> Verified provider</span>@endif
    <p class="meta">{{ $service->provider?->providerProfile?->skills }}</p>
    @auth
        @if(auth()->user()->role === 'customer')
            <a class="btn btn-primary" style="width:100%" href="{{ route('requests.create', ['category_id' => $service->category_id]) }}">Post custom requirement</a>
        @else
            <p class="meta">Only customer accounts can post a custom requirement.</p>
        @endif
    @else
        <a class="btn btn-primary" style="width:100%" href="{{ route('login') }}">Login to book</a>
    @endauth
</aside></div></div>
@endsection
