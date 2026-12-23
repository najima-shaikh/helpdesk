@extends('layouts.app')
@section('title','Create account')
@section('content')
<div class="auth-page"><div class="auth-card"><h1>{{ $role === 'provider' ? 'Join as a provider' : 'Create your account' }}</h1><p class="meta">Start using Help Desk in a few simple steps.</p>
@if($errors->any())<div class="error-box">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
<form method="POST" action="{{ route('register') }}">@csrf<input type="hidden" name="role" value="{{ $role }}">
<div class="form-grid"><div class="form-group"><label>Full name</label><input class="form-control" name="name" value="{{ old('name') }}" required></div><div class="form-group"><label>Phone</label><input class="form-control" name="phone" value="{{ old('phone') }}"></div></div>
<div class="form-group"><label>Email address</label><input class="form-control" type="email" name="email" value="{{ old('email') }}" required></div>
<div class="form-group"><label>Location</label><input class="form-control" name="location" value="{{ old('location') }}" placeholder="Sangamner"></div>
<div class="form-grid"><div class="form-group"><label>Password</label><input class="form-control" type="password" name="password" required></div><div class="form-group"><label>Confirm password</label><input class="form-control" type="password" name="password_confirmation" required></div></div>
<button class="btn btn-primary" style="width:100%" type="submit">Create account</button>
</form><p class="meta" style="text-align:center;margin-top:18px">Already have an account? <a href="{{ route('login') }}" style="color:var(--blue);font-weight:700">Login</a></p></div></div>
@endsection
