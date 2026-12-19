@extends('emails.layout')
@section('title', isset($verified) ? 'Client verified their email' : 'New client registration')
@section('body')
<p><b>{{ $user->name }}</b> ({{ $user->email }}) @if($user->company)from {{ $user->company }} @endif {{ isset($verified) ? 'has verified their email address and is waiting for activation.' : 'has registered an account.' }}</p>
@include('emails._button', ['url' => route('admin.users', ['filter' => 'pending']), 'label' => 'Review pending clients'])
@endsection
