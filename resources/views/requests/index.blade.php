@extends('layouts.app')
@section('title','My Requirements')
@section('content')
<div class="container section"><div style="display:flex;justify-content:space-between;align-items:center"><div><div class="eyebrow">{{ $isProvider ? 'Provider' : ($isAdmin ? 'Admin' : 'Customer') }}</div><h1 style="color:var(--navy)">{{ $isProvider ? 'Available Jobs' : ($isAdmin ? 'All Requirements' : 'My Requirements') }}</h1></div>@if($canPostRequirements)<a class="btn btn-primary" href="{{ route('requests.create') }}">Post requirement</a>@endif</div>
<div class="panel"><table class="table"><thead><tr><th>Request ID</th><th>Title</th><th>Category</th><th>Status</th><th>Quotations</th><th></th></tr></thead><tbody>@forelse($requests as $request)<tr><td>{{ $request->request_number }}</td><td>{{ $request->title }}</td><td>{{ $request->category->name }}</td><td><span class="badge">{{ $request->status }}</span></td><td>{{ $request->quotations->count() }}</td><td><a href="{{ route('requests.show',$request) }}">View</a></td></tr>@empty<tr><td colspan="6">No requirements posted yet.</td></tr>@endforelse</tbody></table>{{ $requests->links() }}</div></div>
@endsection
