<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}"><title>@yield('title', 'Welcome') · Tasks for Today</title><link rel="stylesheet" href="/css/app.css"><link rel="icon" href="/favicon.svg" type="image/svg+xml"></head>
<body><a class="skip" href="#main">Skip to content</a>
<header class="site-header"><div class="shell header-inner"><a class="brand" href="{{ route('home', [], false) }}"><span class="brand-symbol" aria-hidden="true">✓</span>tasks<span class="brand-light">for today</span></a><nav aria-label="Main navigation">
<a href="{{ route('home', [], false) }}" @class(['active' => request()->routeIs('home')])>Welcome</a><a href="{{ route('tasks.index', [], false) }}" @class(['active' => request()->routeIs('tasks.*')])>Task list</a><a href="{{ route('profile', [], false) }}" @class(['active' => request()->routeIs('profile')])>Profile</a><a href="{{ route('about', [], false) }}" @class(['active' => request()->routeIs('about')])>About</a>
@auth <a href="{{ route('notifications.index', [], false) }}" @class(['active' => request()->routeIs('notifications.*')])>Notifications</a> @endauth</nav>
<div class="account">@auth <span class="account-name">{{ auth()->user()->name }}</span><form action="{{ route('logout', [], false) }}" method="POST">@csrf<button class="text-button" type="submit">Log out</button></form> @else <a class="button small" href="{{ route('login', [], false) }}">Log in</a> @endauth</div></div></header>
<main class="shell main" id="main">@if(session('success'))<div class="notice success" role="status">{{ session('success') }}</div>@endif @yield('content')</main>
<footer class="shell footer"><span>Tasks for Today</span><span>IT0049 · TSA4 · {{ date('Y') }}</span></footer>
<script src="/js/app.js" defer></script></body></html>
