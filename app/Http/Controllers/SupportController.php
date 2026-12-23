<?php

namespace App\Http\Controllers;

use App\Models\SupportReply;
use App\Models\SupportTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SupportController extends Controller
{
    public function index(Request $request)
    {
        $query = SupportTicket::query();
        if ($request->user()->role !== 'admin') $query->where('user_id', $request->user()->id);
        $tickets = $query->latest()->paginate(12);
        return view('support.index', compact('tickets'));
    }

    public function create()
    {
        return view('support.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:payment,booking,provider,refund,account,other'],
            'description' => ['required', 'string', 'max:5000'],
            'priority' => ['required', 'in:low,normal,high,urgent'],
        ]);
        $ticket = SupportTicket::create([
            ...$data,
            'user_id' => $request->user()->id,
            'ticket_number' => 'TKT-'.$request->user()->id.'-'.Str::upper(Str::random(8)),
        ]);
        return redirect()->route('support.show', $ticket);
    }

    public function show(SupportTicket $ticket)
    {
        abort_unless(auth()->user()->role === 'admin' || $ticket->user_id === auth()->id(), 403);
        $ticket->load('replies.user');
        return view('support.show', compact('ticket'));
    }

    public function reply(Request $request, SupportTicket $ticket)
    {
        abort_unless(auth()->user()->role === 'admin' || $ticket->user_id === auth()->id(), 403);
        $data = $request->validate(['message' => ['required', 'string', 'max:3000']]);
        SupportReply::create([
            'support_ticket_id' => $ticket->id,
            'user_id' => $request->user()->id,
            'message' => $data['message'],
        ]);
        if ($request->user()->role === 'admin') $ticket->update(['status' => 'in_progress']);
        return back()->with('success', 'Reply posted.');
    }
}
