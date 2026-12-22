<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Ticket;
use App\Models\TicketReply;
use App\Support\Notifier;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AccountController extends Controller
{
    public function dashboard(Request $request)
    {
        $u = $request->user();
        $this->seo('My Account | ISP Technologies SA');

        return view('account.dashboard', [
            'openTickets' => $u->tickets()->whereIn('status', ['open', 'pending'])->count(),
            'tickets' => $u->tickets()->latest('updated_at')->take(5)->get(),
            'orders' => $u->orders()->latest()->take(5)->get(),
        ]);
    }

    public function profile()
    {
        $this->seo('My Profile | ISP Technologies SA');

        return view('account.profile');
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'phone' => 'nullable|string|max:40',
            'company' => 'nullable|string|max:160',
            'password' => 'nullable|confirmed|min:8',
        ]);
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $request->user()->update($data);

        return back()->with('success', 'Profile updated.');
    }

    public function orders(Request $request)
    {
        $this->seo('My Orders | ISP Technologies SA');

        return view('account.orders', ['orders' => $request->user()->orders()->withCount('items')->latest()->paginate(10)]);
    }

    public function orderShow(Request $request, string $reference)
    {
        $order = Order::with('items')->where('reference', $reference)->where('user_id', $request->user()->id)->firstOrFail();
        $this->seo('Order '.$reference.' | ISP Technologies SA');

        return view('account.order', compact('order'));
    }

    public function tickets(Request $request)
    {
        $this->seo('Support Tickets | ISP Technologies SA');

        return view('account.tickets', ['tickets' => $request->user()->tickets()->withCount('replies')->latest('updated_at')->paginate(10)]);
    }

    public function ticketCreate(Request $request)
    {
        $this->seo('New Support Ticket | ISP Technologies SA');

        return view('account.ticket-create', ['orders' => $request->user()->orders()->latest()->take(20)->get(['reference'])]);
    }

    public function ticketStore(Request $request)
    {
        $data = $request->validate([
            'subject' => 'required|string|max:160',
            'category' => 'required|in:General,Orders,Data Erasure,Collections,Technical,Billing,Skills Development',
            'priority' => 'required|in:low,normal,high,urgent',
            'message' => 'required|string|max:5000',
            'order_reference' => 'nullable|string|max:40',
        ]);

        $ticket = Ticket::create([
            'reference' => 'TKT-'.now()->format('ymd').'-'.strtoupper(Str::random(4)),
            'user_id' => $request->user()->id,
            'subject' => $data['subject'].(! empty($data['order_reference']) ? ' ['.$data['order_reference'].']' : ''),
            'category' => $data['category'],
            'priority' => $data['priority'],
        ]);
        $ticket->replies()->create(['user_id' => $request->user()->id, 'body' => $data['message'], 'is_staff' => false]);

        Notifier::admin('New support ticket '.$ticket->reference.': '.$ticket->subject, 'emails.ticket-admin', ['ticket' => $ticket->load('user', 'replies')], $request->user()->email);
        Notifier::send($request->user()->email, 'Ticket '.$ticket->reference.' received', 'emails.ticket-user', ['ticket' => $ticket, 'note' => 'We have received your ticket and will respond as soon as possible.']);

        return redirect()->route('account.tickets.show', $ticket->reference)->with('success', 'Ticket created. Our team has been notified.');
    }

    public function ticketShow(Request $request, string $reference)
    {
        $ticket = Ticket::with('replies.user')->where('reference', $reference)->where('user_id', $request->user()->id)->firstOrFail();
        $this->seo('Ticket '.$reference.' | ISP Technologies SA');

        return view('account.ticket', compact('ticket'));
    }

    public function ticketReply(Request $request, string $reference)
    {
        $ticket = Ticket::where('reference', $reference)->where('user_id', $request->user()->id)->firstOrFail();
        abort_if($ticket->status === 'closed', 403, 'This ticket is closed.');
        $data = $request->validate(['body' => 'required|string|max:5000']);

        $ticket->replies()->create(['user_id' => $request->user()->id, 'body' => $data['body'], 'is_staff' => false]);
        $ticket->update(['status' => 'open']);
        $ticket->touch();

        Notifier::admin('Client reply on '.$ticket->reference, 'emails.ticket-admin', ['ticket' => $ticket->load('user', 'replies')], $request->user()->email);

        return back()->with('success', 'Reply sent.');
    }
}
