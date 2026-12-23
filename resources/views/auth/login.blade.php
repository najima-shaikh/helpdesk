@extends('layouts.app')
@section('title','Login')
@section('content')
<div class="auth-page"><div class="auth-card"><h1>Welcome back</h1><p class="meta">Login to manage your Help Desk account.</p>
@if($errors->any())<div class="error-box">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
<form method="POST" action="{{ route('login') }}">@csrf
<div class="form-group"><label>Email address</label><input class="form-control" type="email" name="email" value="{{ old('email') }}" required></div>
<div class="form-group"><label>Password</label><input class="form-control" type="password" name="password" required></div>
<button class="btn btn-primary" style="width:100%" type="submit">Login</button>
</form><p class="meta" style="text-align:center;margin-top:18px">New here? <a href="{{ route('register') }}" style="color:var(--blue);font-weight:700">Create an account</a></p></div></div>
@endsection
