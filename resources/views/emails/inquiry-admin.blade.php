@extends('emails.layout')
@section('title', $inquiry->subject ?: 'New website enquiry')
@section('body')
<p><b>{{ $inquiry->name }}</b> @if($inquiry->company)({{ $inquiry->company }})@endif sent a {{ $inquiry->type }} enquiry.</p>
<p style="background:#f4f6f9;padding:14px;border-radius:8px;white-space:pre-line;">{{ $inquiry->message }}</p>
<p>Email: <a href="mailto:{{ $inquiry->email }}">{{ $inquiry->email }}</a><br>Phone: {{ $inquiry->phone ?: 'not given' }}</p>
@include('emails._button', ['url' => route('admin.inquiries.show', $inquiry), 'label' => 'View in admin'])
@endsection
