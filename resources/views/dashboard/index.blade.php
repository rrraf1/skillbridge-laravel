@extends('layouts.app')

@section('title', 'Dashboard — SkillBridge SMK')

@section('content')
<div class="container py-5">
    <p class="text-secondary mb-2">{{ ucfirst(auth()->user()->role) }}</p>
    <h1 class="h2 fw-bold">Halo, {{ auth()->user()->name }}.</h1>
    <p class="text-secondary">Selamat datang di SkillBridge SMK. Pilih menu di atas untuk melanjutkan.</p>
</div>
@endsection
