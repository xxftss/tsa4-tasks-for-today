@extends('layouts.app')
@section('title', 'Verify your email')
@section('content')
<div class="auth-wrap"><p class="eyebrow">TASKS FOR TODAY</p><h1>Verify your email<span class="dot">.</span></h1><p class="subtle">Generate a verification link for your account.</p><section class="panel auth-panel">@if(session('status'))<p class="notice success" role="status">{{ session('status') }}</p>@endif
<form method="POST" action="{{ route('verification.send', [], false) }}">@csrf<button class="button full" type="submit">Generate verification link</button></form><p class="help">Log-mail mode stores the message in the private application log.</p></section></div>
@endsection
