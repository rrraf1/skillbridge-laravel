@extends('layouts.app')

@section('title', 'Riwayat Aktivitas — SkillBridge SMK')

@section('content')
<div class="container py-5">

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('learning.index') }}">Akademi Belajar</a></li>
            <li class="breadcrumb-item active" aria-current="page">Riwayat Aktivitas</li>
        </ol>
    </nav>

    <div class="card shadow-sm mb-4">
        <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h1 class="h4 fw-bold mb-1">Riwayat Aktivitas Belajar</h1>
                <p class="small text-secondary mb-0">
                    Level {{ $progress['level'] }} ({{ $progress['title'] }}) &bull; Total {{ $profile?->xp ?? 0 }} XP
                </p>
            </div>
            <form method="GET" action="{{ route('learning.activities') }}" class="d-flex gap-2">
                <select name="type" class="form-select form-select-sm" aria-label="Filter jenis aktivitas" onchange="this.form.submit()">
                    <option value="">Semua Aktivitas</option>
                    @foreach ($allowedTypes as $key => $label)
                        <option value="{{ $key }}" @selected($selectedType === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                @if ($selectedType)
                    <a href="{{ route('learning.activities') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                @endif
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            @if ($activities->isEmpty())
                <div class="p-5 text-center text-secondary small">
                    Belum ada catatan aktivitas{{ $selectedType ? ' untuk kategori ini' : '' }}.
                </div>
            @else
                <div class="list-group list-group-flush">
                    @foreach ($activities as $activity)
                        <div class="list-group-item d-flex justify-content-between align-items-center py-3 px-4">
                            <div>
                                <div class="fw-semibold">{{ $activity->description }}</div>
                                <div class="small text-secondary">
                                    {{ $allowedTypes[$activity->type] ?? $activity->type }} &bull;
                                    {{ $activity->created_at->format('d M Y, H:i') }}
                                    ({{ $activity->created_at->diffForHumans() }})
                                </div>
                            </div>
                            @if ($activity->xp_earned > 0)
                                <span class="badge text-bg-primary text-nowrap ms-3">+{{ $activity->xp_earned }} XP</span>
                            @elseif ($activity->type === 'badge_earned')
                                <span class="badge text-bg-success text-nowrap ms-3">Badge</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    @if ($activities->hasPages())
        <div class="mt-4">
            {{ $activities->links() }}
        </div>
    @endif
</div>
@endsection