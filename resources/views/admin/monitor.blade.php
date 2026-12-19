@extends('layouts.admin')
@section('title', 'Live monitor')
@section('content')
<div data-vue="LiveMonitor" data-props="{{ json_encode(["url" => route("admin.live")]) }}">
    <div class="flex justify-center py-16"><span class="spinner text-gold-600" style="width:28px;height:28px"></span></div>
</div>
@endsection
