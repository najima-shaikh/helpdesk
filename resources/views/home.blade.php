@extends('layouts.app')
@section('title','Local services, trusted professionals')
@section('content')
<section class="hero">
    <div class="container hero-grid">
        <div class="hero-copy">
            <div class="eyebrow">Local help, made simple</div>
            <h1>Whatever You Need, <span>Find the Right Help.</span></h1>
            <p>From home repairs to personal assistance, connect with trusted local professionals and get things done without hassle.</p>
            <form class="search-panel" action="{{ route('services.index') }}" method="GET">
                <div class="search-field"><i data-lucide="search"></i><input name="search" placeholder="What help do you need?" value="{{ request('search') }}"></div>
                <div class="search-field"><i data-lucide="map-pin"></i><input name="location" placeholder="Your location" value="{{ request('location') }}"></div>
                <button type="submit" aria-label="Search"><i data-lucide="arrow-right"></i></button>
            </form>
        </div>
        <div class="hero-visual">
            <div class="hero-card main"><div class="person"></div></div>
            <div class="float-card one"><span class="verified"><i data-lucide="badge-check"></i> Verified provider</span></div>
            <div class="float-card two"><span class="verified"><i data-lucide="star"></i> 4.9 average rating</span></div>
        </div>
    </div>
</section>
<section class="section">
    <div class="container">
        <div class="section-head"><div><div class="eyebrow">Popular services</div><h2>What can we help you with?</h2></div><a class="btn btn-outline" href="{{ route('services.index') }}">View all services</a></div>
        <div class="category-grid">
            @foreach($categories as $category)
            <a class="category-card" href="{{ route('services.index', ['category' => $category->id]) }}">
                <img src="{{ asset('images/services/' . $category->slug . '.jpg') }}" alt="" loading="lazy" style="display:block;width:100%;height:140px;object-fit:cover;border-radius:12px">
                <div class="category-icon"><i data-lucide="{{ $category->icon ?: 'wrench' }}"></i></div>
                <h3>{{ $category->name }}</h3><p>{{ $category->description }}</p>
            </a>
            @endforeach
        </div>
    </div>
</section>
<section class="section" id="how-it-works" style="background:#fff">
    <div class="container">
        <div class="section-head"><div><div class="eyebrow">How it works</div><h2>Help in four simple steps</h2></div></div>
        <div class="steps-grid">
            @foreach([['Tell Us What You Need','Post your requirement with location and budget.'],['Connect With Professionals','Relevant local providers receive your request.'],['Choose Your Best Provider','Compare quotations and select confidently.'],['Get Your Work Done','Book, track progress, and make secure payment.']] as $index => $step)
            <div class="step"><div class="step-num">{{ $index + 1 }}</div><h3>{{ $step[0] }}</h3><p class="meta">{{ $step[1] }}</p></div>
            @endforeach
        </div>
    </div>
</section>
<section class="section">
    <div class="container">
        <div class="section-head"><div><div class="eyebrow">Top professionals</div><h2>Trusted providers near you</h2></div><a class="btn btn-outline" href="{{ route('services.index') }}">Explore providers</a></div>
        <div class="provider-grid">
            @forelse($providers as $provider)
            <div class="provider-card">
                <div class="provider-head"><div class="avatar">{{ strtoupper(substr($provider->name,0,1)) }}</div><div><h3>{{ $provider->name }}</h3><span class="verified"><i data-lucide="badge-check"></i> Verified</span></div></div>
                <p class="meta">{{ $provider->providerProfile?->skills ?: 'Local service professional' }}</p>
                <p class="meta"><i data-lucide="map-pin" style="width:14px"></i> {{ $provider->location ?: 'Sangamner' }} · {{ $provider->providerProfile?->experience_years ?: 0 }} yrs experience</p>
                <div class="card-actions"><span class="price">₹{{ number_format((float)($provider->providerProfile?->starting_price ?: 499)) }} <small>/ start</small></span><a class="btn btn-outline" href="{{ route('services.index', ['location' => $provider->location]) }}">View profile</a></div>
            </div>
            @empty
            <p>No verified providers yet.</p>
            @endforelse
        </div>
    </div>
</section>
<section class="section" style="background:#fff">
    <div class="container"><div class="cta"><div><div class="eyebrow" style="color:#a9bcff">For professionals</div><h2>Turn Your Skills Into Income.</h2><p>Get discovered, receive local jobs, and grow your service business.</p></div><a class="btn btn-orange" href="{{ route('register', ['role' => 'provider']) }}">Join as a Provider</a></div></div>
</section>
@endsection
