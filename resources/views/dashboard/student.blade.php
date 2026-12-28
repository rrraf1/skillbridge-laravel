@extends('layouts.app')

@section('title', 'Dashboard Siswa — SkillBridge SMK')

@section('content')
<div class="container py-5">

    {{-- Sapaan + level --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body p-4 p-md-5">
            <div class="row align-items-center g-4">
                <div class="col-md">
                    <span class="badge bg-primary-subtle text-primary-emphasis text-uppercase">Siswa {{ $profile?->major }}</span>
                    <h1 class="h3 fw-bold mt-3">Halo, {{ auth()->user()->name }}!</h1>
                    <p class="text-secondary mb-0">Lanjutkan perjalanan kesiapan kerja Anda.</p>
                </div>
                <div class="col-md-5">
                    <div class="d-flex justify-content-between small fw-semibold mb-1">
                        <span>Level {{ $progress['level'] }} &bull; {{ $progress['title'] }}</span>
                        <span>{{ $progress['xp_in_level'] }} / {{ $progress['xp_needed'] }} XP</span>
                    </div>
                    <div class="progress" role="progressbar" aria-label="Progres level"
                         aria-valuenow="{{ $progress['percent'] }}" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-bar" style="width: {{ $progress['percent'] }}%"></div>
                    </div>
                    <p class="small text-secondary mt-1 mb-0">{{ $progress['xp_to_next'] }} XP lagi menuju level berikutnya</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Ringkasan --}}
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body text-center">
                    <p class="small text-secondary text-uppercase mb-1">Skor Kesiapan Terbaru</p>
                    @if ($latestAttempt)
                        <p class="display-5 fw-bold mb-1 {{ (float) $latestAttempt->score >= 70 ? 'text-success' : 'text-warning' }}">{{ number_format((float) $latestAttempt->score, 0) }}</p>
                        <span class="badge {{ (float) $latestAttempt->score >= 70 ? 'text-bg-success' : 'text-bg-warning' }}">{{ $readiness }}</span>
                        <div class="mt-3">
                            <a href="{{ route('assessment.report', $latestAttempt) }}" class="btn btn-sm btn-outline-primary">Lihat Laporan</a>
                        </div>
                    @else
                        <p class="fw-semibold mt-3">Belum ada asesmen</p>
                        <a href="{{ route('assessment.index') }}" class="btn btn-sm btn-primary">Mulai Asesmen</a>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body text-center">
                    <p class="small text-secondary text-uppercase mb-1">Total XP</p>
                    <p class="display-5 fw-bold text-primary mb-0">{{ $profile?->xp ?? 0 }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body text-center">
                    <p class="small text-secondary text-uppercase mb-1">Badge Diraih</p>
                    <p class="display-5 fw-bold text-success mb-0">{{ $badges->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Akses cepat --}}
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('assessment.index') }}" class="btn btn-outline-primary">Asesmen</a>
        <a href="{{ route('learning.index') }}" class="btn btn-outline-primary">Akademi Belajar</a>
        <a href="{{ route('interview.index') }}" class="btn btn-outline-primary">Simulasi Interview</a>
        <a href="{{ route('portfolio.index') }}" class="btn btn-outline-primary">Portofolio</a>
        <a href="{{ route('resume.index') }}" class="btn btn-outline-primary">CV ATS</a>
    </div>

    <div class="row g-4">
        {{-- Rekomendasi --}}
        <div class="col-lg-6">
            <div class="card h-100 shadow-sm">
                <div class="card-body p-4">
                    <h2 class="h5 fw-bold">Rekomendasi Belajar</h2>
                    @forelse ($modules as $module)
    <a href="{{ route('learning.modules.show', ['module' => $module->slug]) }}" class="d-block py-2 border-bottom text-decoration-none">
        <span class="fw-semibold">{{ $module->title }}</span><br>
        <span class="small text-secondary">{{ $module->skill }}</span>
    </a>
@empty
                        <p class="small text-secondary mb-0">
                            {{ $latestAttempt ? 'Tidak ada gap kompetensi. Pertahankan!' : 'Selesaikan asesmen untuk mendapat rekomendasi modul.' }}
                        </p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Badge dan aktivitas --}}
        <div class="col-lg-6">
            <div class="card shadow-sm mb-4">
                <div class="card-body p-4">
                    <h2 class="h5 fw-bold">Badge Saya</h2>
                    @forelse ($badges as $badge)
                        <span class="badge text-bg-success me-1">{{ $badge->name }}</span>
                    @empty
                        <p class="small text-secondary mb-0">Belum ada badge. Selesaikan misi pertama Anda!</p>
                    @endforelse
                </div>
            </div>

           <div class="card shadow-sm">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h2 class="h5 fw-bold mb-0">Aktivitas Terakhir</h2>
            <a href="{{ route('learning.activities') }}" class="small text-decoration-none fw-semibold">Lihat semua</a>
        </div>
        @forelse ($activities as $activity)
            <div class="d-flex justify-content-between align-items-center small py-2 border-bottom">
                <span>{{ $activity->description }}</span>
                <span class="text-nowrap ms-3">
                    @if ($activity->xp_earned > 0)
                        <span class="badge text-bg-primary me-1">+{{ $activity->xp_earned }} XP</span>
                    @endif
                    <span class="text-secondary">{{ $activity->created_at->diffForHumans() }}</span>
                </span>
            </div>
        @empty
            <p class="small text-secondary mb-0">Belum ada aktivitas.</p>
        @endforelse
    </div>
</div>
        </div>
    </div>
</div>
@endsection