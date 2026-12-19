<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Support\Notifier;
use Illuminate\Http\Request;

class TicketAdminController extends Controller
{
    public function index(Request $request)
    {
        $tickets = Ticket::with('user')->withCount('replies')
            ->when($request->query('status'), fn ($q, $s) => $q->where('status', $s))
            ->when($request->query('priority'), fn ($q, $s) => $q->where('priority', $s))
            ->when(trim((string) $request->query('q')), fn ($q, $t) => $q->where(fn ($w) => $w->where('reference', 'like', "%$t%")->orWhere('subject', 'like', "%$t%")))
            ->orderByRaw("CASE priority WHEN 'urgent' THEN 0 WHEN 'high' THEN 1 WHEN 'normal' THEN 2 ELSE 3 END")
            ->latest('updated_at')->paginate(20)->withQueryString();

        return view('admin.tickets.index', compact('tickets'));
    }

    public function show(Ticket $ticket)
    {
        return view('admin.tickets.show', ['ticket' => $ticket->load('user', 'replies.user')]);
    }

    public function reply(Request $request, Ticket $ticket)
    {
        $data = $request->validate(['body' => 'required|string|max:5000']);
        $ticket->replies()->create(['user_id' => $request->user()->id, 'body' => $data['body'], 'is_staff' => true]);
        $ticket->update(['status' => $request->input('status', 'pending')]);
        $ticket->touch();

        $ticket->load('user', 'replies.user');
        Notifier::send($ticket->user->email, 'Reply on ticket '.$ticket->reference, 'emails.ticket-user', ['ticket' => $ticket, 'note' => 'Our support team replied to your ticket.']);

        return back()->with('success', 'Reply sent to the client.');
    }

    public function status(Request $request, Ticket $ticket)
    {
        $data = $request->validate(['status' => 'required|in:open,pending,resolved,closed', 'priority' => 'nullable|in:low,normal,high,urgent']);
        $ticket->update(array_filter($data));

        return back()->with('success', 'Ticket updated.');
    }
}
