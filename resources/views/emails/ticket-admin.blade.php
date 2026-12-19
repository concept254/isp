@extends('emails.layout')
@section('title', 'Ticket '.$ticket->reference)
@section('body')
<p><b>{{ $ticket->subject }}</b><br>From {{ $ticket->user->name }} &middot; priority <b>{{ $ticket->priority }}</b> &middot; {{ $ticket->category }}</p>
@php $last = $ticket->replies->last(); @endphp
<p style="background:#f4f6f9;padding:14px;border-radius:8px;white-space:pre-line;">{{ $last?->body }}</p>
@include('emails._button', ['url' => route('admin.tickets.show', $ticket), 'label' => 'Open ticket'])
@endsection
