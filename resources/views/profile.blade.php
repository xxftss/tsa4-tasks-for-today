@extends('layouts.app')
@section('title', 'Profile')
@section('content')
<div class="page-heading"><div><p class="eyebrow">THE PERSON BEHIND THE PROJECT</p><h1>Student profile<span class="dot">.</span></h1><p>Building useful things, one step at a time.</p></div></div><section class="panel profile-card"><div class="avatar-monogram" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(config('tasks.student_name'), 0, 1)) }}</div><div><h2>{{ config('tasks.student_name') }}</h2><p class="subtle">BS Information Technology</p><dl class="metadata"><div><dt>Course</dt><dd>IT0049 — Web System Technologies</dd></div><div><dt>Assessment</dt><dd>TSA4 · Tasks for Today</dd></div>@if(config('tasks.section'))<div><dt>Section</dt><dd>{{ config('tasks.section') }}</dd></div>@endif</dl></div></section>
@endsection
