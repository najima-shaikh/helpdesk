@extends('layouts.app')
@section('title','Explore Services')
@section('content')
<section class="page-header"><div class="container"><div class="eyebrow">Marketplace</div><h1>Explore local services</h1></div></section>
<div class="container">
<form class="filters" method="GET" action="{{ route('services.index') }}">
<input name="search" placeholder="Search services" value="{{ request('search') }}">
<select name="category"><option value="">All categories</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(request('category')==$category->id)>{{ $category->name }}</option>@endforeach</select>
<input name="location" placeholder="Location" value="{{ request('location') }}">
<select name="sort"><option value="">Recommended</option><option value="price_low" @selected(request('sort')=='price_low')>Price: Low to high</option><option value="price_high" @selected(request('sort')=='price_high')>Price: High to low</option><option value="newest" @selected(request('sort')=='newest')>Newest</option></select>
<button class="btn btn-primary" type="submit">Filter</button></form>
<div class="service-grid" style="margin-bottom:60px">
@forelse($services as $service)
<div class="service-card"><div class="category-icon"><i data-lucide="{{ $service->category->icon ?: 'wrench' }}"></i></div><span class="meta">{{ $service->category->name }}</span><h3>{{ $service->title }}</h3><p class="meta">{{ Str::limit($service->description,90) }}</p><p class="meta">{{ $service->location ?: 'Sangamner' }}</p><div class="card-actions"><span class="price">From ₹{{ number_format((float)$service->starting_price) }}</span><a class="btn btn-outline" href="{{ route('services.show',$service) }}">View Details</a></div></div>
@empty<div class="panel">No services matched your search.</div>@endforelse
</div>{{ $services->links() }}</div>
@endsection
