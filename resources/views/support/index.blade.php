@extends('layouts.app')
@section('title','Help Desk Support')
@section('content')
<div class="container section"><div style="display:flex;justify-content:space-between;align-items:center"><div><div class="eyebrow">Help Desk</div><h1 style="color:var(--navy)">Support Tickets</h1></div><a class="btn btn-primary" href="{{ route('support.create') }}">Create ticket</a></div>
<div class="panel"><table class="table"><thead><tr><th>Ticket</th><th>Subject</th><th>Category</th><th>Priority</th><th>Status</th><th></th></tr></thead><tbody>@forelse($tickets as $ticket)<tr><td>{{ $ticket->ticket_number }}</td><td>{{ $ticket->subject }}</td><td>{{ ucfirst($ticket->category) }}</td><td>{{ ucfirst($ticket->priority) }}</td><td><span class="badge">{{ str_replace('_',' ',ucfirst($ticket->status)) }}</span></td><td><a href="{{ route('support.show',$ticket) }}">Open</a></td></tr>@empty<tr><td colspan="6">No tickets yet.</td></tr>@endforelse</tbody></table>{{ $tickets->links() }}</div></div>
@endsection
