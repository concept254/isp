@extends('emails.layout')
@section('title', 'Ticket '.$ticket->reference)
@section('body')
<p>{{ $note }}</p>
<p><b>{{ $ticket->subject }}</b></p>
@php $last = $ticket->replies->last(); @endphp
@if($last)<p style="background:#f4f6f9;padding:14px;border-radius:8px;white-space:pre-line;">{{ $last->body }}</p>@endif
@include('emails._button', ['url' => route('account.tickets.show', $ticket->reference), 'label' => 'View ticket'])
@endsection
