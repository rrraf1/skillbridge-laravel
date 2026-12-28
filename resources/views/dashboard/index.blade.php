@extends('layouts.app')

@section('title', 'Dashboard — SkillBridge SMK')

@section('content')
<div class="container py-5">
    <div class="card shadow-sm">
        <div class="card-body p-4 p-md-5">
            <span class="badge bg-primary-subtle text-primary-emphasis text-uppercase">Peran: {{ auth()->user()->role }}</span>
            <h1 class="h3 fw-bold mt-3">Halo, {{ auth()->user()->name }}!</h1>
            <p class="text-secondary mb-0">Selamat datang di dashboard SkillBridge SMK ({{ '@' . auth()->user()->username }}).</p>
        </div>
    </div>
</div>
@endsection
