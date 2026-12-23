@extends('layouts.app')
@section('title',$ticket->subject)
@section('content')
<section class="page-header"><div class="container"><div class="eyebrow">{{ $ticket->ticket_number }}</div><h1>{{ $ticket->subject }}</h1></div></section>
<div class="container section"><div class="detail-grid"><div class="detail-card"><h3>Conversation</h3><div class="quote-card"><strong>{{ $ticket->user->name }}</strong><p>{{ $ticket->description }}</p></div>@foreach($ticket->replies as $reply)<div class="quote-card"><strong>{{ $reply->user->name }}</strong><p>{{ $reply->message }}</p><span class="meta">{{ $reply->created_at->diffForHumans() }}</span></div>@endforeach</div><aside class="detail-card"><h3>Reply</h3><form method="POST" action="{{ route('support.reply',$ticket) }}">@csrf<div class="form-group"><textarea class="form-control" name="message" rows="5" required></textarea></div><button class="btn btn-primary" style="width:100%" type="submit">Send reply</button></form><p class="meta" style="margin-top:18px">Status: <span class="badge">{{ str_replace('_',' ',ucfirst($ticket->status)) }}</span></p></aside></div></div>
@endsection
