@extends('layouts.app')
@section('title','Post a requirement')
@section('content')
<div class="container section"><div class="detail-card" style="max-width:760px;margin:auto"><h1 style="color:var(--navy)">Tell us what you need</h1><p class="meta">Share a few details to receive quotations from relevant providers.</p>
@if($errors->any())<div class="error-box">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
<form method="POST" action="{{ route('requests.store') }}" enctype="multipart/form-data">@csrf
<div class="form-group"><label>Requirement title</label><input class="form-control" name="title" value="{{ old('title') }}" placeholder="Need an electrician" required></div>
<div class="form-grid"><div class="form-group"><label>Service category</label><select class="form-control" name="category_id" required><option value="">Select category</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id', request()->query('category_id'))==$category->id)>{{ $category->name }}</option>@endforeach</select></div><div class="form-group"><label>Urgency</label><select class="form-control" name="urgency"><option value="normal">Normal</option><option value="urgent">Urgent</option><option value="emergency">Emergency</option></select></div></div>
<div class="form-group"><label>Detailed description</label><textarea class="form-control" name="description" rows="5" required>{{ old('description') }}</textarea></div>
<div class="form-group"><label>Service location</label><input class="form-control" name="location" value="{{ old('location',auth()->user()->location) }}" required></div>
<div class="form-grid"><div class="form-group"><label>Preferred date</label><input class="form-control" type="date" name="preferred_date" value="{{ old('preferred_date') }}"></div><div class="form-group"><label>Preferred time</label><input class="form-control" type="time" name="preferred_time" value="{{ old('preferred_time') }}"></div></div>
<div class="form-grid"><div class="form-group"><label>Minimum budget (₹)</label><input class="form-control" type="number" min="0" name="budget_min" value="{{ old('budget_min') }}"></div><div class="form-group"><label>Maximum budget (₹)</label><input class="form-control" type="number" min="0" name="budget_max" value="{{ old('budget_max') }}"></div></div>
<div class="form-grid"><div class="form-group"><label>Contact phone</label><input class="form-control" name="contact_phone" value="{{ old('contact_phone',auth()->user()->phone) }}"></div><div class="form-group"><label>Images</label><input class="form-control" type="file" name="images[]" multiple accept="image/*"></div></div>
<button class="btn btn-primary" type="submit">Post requirement</button></form></div></div>
@endsection
