<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Help Desk') — Help Desk</title>
    <meta name="description" content="@yield('description', 'Find trusted local professionals for everyday services.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<nav class="navbar">
    <div class="container nav-inner">
        <a class="brand" href="{{ route('home') }}"><span class="brand-mark"><i data-lucide="life-buoy"></i></span><span>Help Desk</span></a>
        <button class="menu-toggle" type="button" aria-label="Menu" onclick="document.querySelector('.nav-links').classList.toggle('open')"><i data-lucide="menu"></i></button>
        <div class="nav-links">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('services.index') }}">Explore Services</a>
            <a href="{{ route('home') }}#how-it-works">How It Works</a>
            <a href="{{ route('register', ['role' => 'provider']) }}">Become a Provider</a>
            @auth
                <a class="btn btn-ghost" href="{{ route('dashboard') }}">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-outline" type="submit">Logout</button></form>
            @else
                <a class="btn btn-ghost" href="{{ route('login') }}">Login</a>
                <a class="btn btn-primary" href="{{ route('register') }}">Get Started</a>
            @endauth
        </div>
    </div>
</nav>
<main>@yield('content')</main>
<footer class="footer">
    <div class="container footer-grid">
        <div><a class="brand brand-light" href="{{ route('home') }}"><span class="brand-mark"><i data-lucide="life-buoy"></i></span><span>Help Desk</span></a><p>Trusted local help, whenever you need it.</p></div>
        <div><h4>Explore</h4><a href="{{ route('services.index') }}">All Services</a><a href="{{ route('register', ['role' => 'provider']) }}">Become a Provider</a></div>
        <div><h4>Support</h4><a href="{{ route('support.index') }}">Help Desk</a><a href="#">Contact Us</a><a href="#">Privacy Policy</a></div>
        <div><h4>Contact</h4><p>Sangamner, Maharashtra</p><p>support@helpdesk.test</p></div>
    </div>
    <div class="container footer-bottom">© {{ date('Y') }} Help Desk. All rights reserved.</div>
</footer>
@if(session('success'))<div class="toast">{{ session('success') }}</div>@endif
<script>lucide.createIcons();</script>
</body>
</html>
