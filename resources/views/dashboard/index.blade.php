@extends('layouts.app')

@section('title', 'Dashboard — SkillBridge SMK')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-10 space-y-6">
    <div class="bg-white rounded-3xl border border-slate-200 p-8 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <span class="inline-block px-3 py-1 rounded-xl bg-blue-50 text-blue-700 text-xs font-extrabold uppercase">
                Peran: {{ auth()->user()->role }}
            </span>
            <h1 class="text-2xl font-black text-slate-900 mt-2">Halo, {{ auth()->user()->name }}!</h1>
            <p class="text-xs text-slate-500 mt-1">Selamat datang di dashboard SkillBridge SMK ({{ '@' . auth()->user()->username }}).</p>
        </div>
    </div>
</div>
@endsection
