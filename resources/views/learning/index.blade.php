@extends('layouts.app')

@section('title', 'Akademi Belajar — SkillBridge SMK')

@section('content')
<div class="container py-5">

    <div class="card shadow-sm mb-4">
        <div class="card-body p-4 p-md-5">
            <span class="badge bg-primary-subtle text-primary-emphasis text-uppercase">Akademi Belajar</span>
            <h1 class="h3 fw-bold mt-3">Kuasai Skill Lewat Misi</h1>
            <p class="text-secondary mb-0">
                Selesaikan misi (+{{ \App\Services\GamificationService::XP_PER_MISSION }} XP per misi) dan kuis modul
                (+{{ \App\Services\GamificationService::XP_MODULE_QUIZ_BONUS }} XP bonus) untuk naik level dan meraih badge.
            </p>
        </div>
    </div>

    @if ($modules->isEmpty())
        <div class="card text-center">
            <div class="card-body p-5">
                <p class="fw-semibold mb-1">Belum ada modul untuk jurusan Anda.</p>
                <p class="small text-secondary">Pastikan jurusan sudah terisi di profil Anda.</p>
                <a href="{{ route('profile.edit') }}" class="btn btn-dark btn-sm">Lengkapi Profil</a>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach ($modules as $module)
                @php($percent = $module->missions_count > 0 ? (int) round($module->completed_missions_count / $module->missions_count * 100) : 0)
                @php($allDone = $module->missions_count > 0 && $module->completed_missions_count >= $module->missions_count)
                <div class="col-md-6 col-xl-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex flex-wrap gap-2 mb-2">
                                <span class="badge text-bg-success">{{ $module->major }}</span>
                                <span class="badge bg-primary-subtle text-primary-emphasis">{{ $module->skill }}</span>
                                @if ($module->quiz_completed)
                                    <span class="badge text-bg-warning">Kuis selesai</span>
                                @endif
                            </div>
                            <h2 class="h5 fw-bold">{{ $module->title }}</h2>
                            <p class="small text-secondary flex-grow-1">{{ $module->description }}</p>

                            <div class="d-flex justify-content-between small fw-semibold mb-1">
                                <span>{{ $module->completed_missions_count }} / {{ $module->missions_count }} misi</span>
                                <span>{{ $module->points_xp_total }} XP</span>
                            </div>
                            <div class="progress mb-3" role="progressbar" aria-label="Progres modul"
                                 aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar" style="width: {{ $percent }}%"></div>
                            </div>

                            <a href="{{ route('learning.modules.show', ['module' => $module->slug]) }}" class="btn btn-primary">
                                @if ($module->completed_missions_count === 0)
                                    Mulai Belajar
                                @elseif ($allDone && $module->quiz_completed)
                                    Tinjau Modul
                                @else
                                    Lanjutkan
                                @endif
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
    {{-- Ringkasan Gamifikasi: Badge & Aktivitas Terbaru --}}
    <div class="row g-4 mt-2">
        <div class="col-lg-6">
            <div class="card h-100 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h5 fw-bold mb-0">Koleksi Badge</h2>
                        <span class="small text-secondary">{{ count($earnedBadgeIds) }} / {{ $allBadges->count() }} diraih</span>
                    </div>
                    <div class="list-group list-group-flush">
                        @foreach ($allBadges as $badge)
                            @php($earned = in_array($badge->id, $earnedBadgeIds, true))
                            <div class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-semibold {{ $earned ? '' : 'text-secondary' }}">{{ $badge->name }}</div>
                                    <div class="small text-secondary">{{ $badge->description }}</div>
                                </div>
                                <span class="badge {{ $earned ? 'text-bg-success' : 'text-bg-secondary' }} ms-3">
                                    {{ $earned ? 'Diraih' : 'Terkunci' }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h5 fw-bold mb-0">Aktivitas Terbaru</h2>
                        <a href="{{ route('learning.activities') }}" class="small text-decoration-none fw-semibold">Lihat semua</a>
                    </div>
                    @forelse ($recentActivities as $activity)
                        <div class="d-flex justify-content-between align-items-start small py-2 border-bottom">
                            <div>
                                <div>{{ $activity->description }}</div>
                                <div class="text-secondary">{{ $activity->created_at->diffForHumans() }}</div>
                            </div>
                            @if ($activity->xp_earned > 0)
                                <span class="badge text-bg-primary text-nowrap ms-2">+{{ $activity->xp_earned }} XP</span>
                            @endif
                        </div>
                    @empty
                        <p class="small text-secondary mb-0">Belum ada aktivitas belajar.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection