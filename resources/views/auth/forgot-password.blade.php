@extends('layouts.app')
@section('title', 'Reset your password')
@section('content')
<div class="auth-wrap"><p class="eyebrow">TASKS FOR TODAY</p><h1>Reset your password<span class="dot">.</span></h1><p class="subtle">Enter the email address associated with your account.</p><section class="panel auth-panel">@if(session('status'))<p class="notice success" role="status">{{ session('status') }}</p>@endif
<form method="POST" action="{{ route('password.email', [], false) }}" novalidate>@csrf<div class="field"><label for="email">Email address</label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required @error('email') aria-invalid="true" @enderror>@error('email')<p class="field-error" role="alert">{{ $message }}</p>@enderror</div><button class="button full" type="submit">Generate reset link</button></form><p class="help">In log-mail mode, reset links are written to the private application log.</p></section></div>
@endsection
