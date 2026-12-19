<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use App\Support\Notifier;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SubscribeController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate(['email' => 'required|email|max:160', 'name' => 'nullable|string|max:120', 'website' => 'prohibited']);

        $sub = Subscriber::firstOrNew(['email' => strtolower($data['email'])]);
        $isNew = ! $sub->exists;
        $sub->fill(['name' => $data['name'] ?? $sub->name, 'is_active' => true]);
        $sub->token = $sub->token ?: Str::random(40);
        $sub->subscribed_at = $sub->subscribed_at ?: now();
        $sub->save();

        if ($isNew) {
            Notifier::send($sub->email, 'Welcome to the ISP Technologies newsletter', 'emails.subscribed', ['subscriber' => $sub]);
        }

        $msg = $isNew ? 'You are subscribed. Check your inbox for a welcome message.' : 'You are already on our list. Thank you!';

        return $request->expectsJson() ? response()->json(['ok' => true, 'message' => $msg]) : back()->with('success', $msg);
    }

    public function unsubscribe(string $token)
    {
        $sub = Subscriber::where('token', $token)->first();
        if ($sub) {
            $sub->update(['is_active' => false]);
        }

        return redirect()->route('home')->with('success', $sub ? 'You have been unsubscribed.' : 'That unsubscribe link is no longer valid.');
    }
}
