@extends('layouts.app')

@section('title', $module->title.' — SkillBridge SMK')

@section('content')
<div class="container py-5">

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('learning.index') }}">Akademi Belajar</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $module->title }}</li>
        </ol>
    </nav>

    <div class="card shadow-sm mb-4">
        <div class="card-body p-4 p-md-5">
            <div class="d-flex flex-wrap gap-2 mb-2">
                <span class="badge text-bg-success">{{ $module->major }}</span>
                <span class="badge bg-primary-subtle text-primary-emphasis">{{ $module->skill }}</span>
            </div>
            <h1 class="h3 fw-bold">{{ $module->title }}</h1>
            <p class="text-secondary mb-0">{{ $module->description }}</p>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body p-4">
            <h2 class="h5 fw-bold mb-3">Misi</h2>
            <div class="list-group">
                @foreach ($module->missions as $mission)
                    @php($done = in_array($mission->id, $completedIds, true))
                    <a href="{{ route('learning.missions.show', $mission) }}"
                       class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                        <span>
                            <span class="fw-semibold">{{ $loop->iteration }}. {{ $mission->title }}</span><br>
                            <span class="small text-secondary">{{ $mission->description }}</span>
                        </span>
                        <span class="badge {{ $done ? 'text-bg-success' : 'text-bg-secondary' }}">
                            {{ $done ? 'Selesai' : '+'.$mission->points_xp.' XP' }}
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h2 class="h5 fw-bold">Kuis Modul</h2>

            @if ($quizCompleted)
                <div class="alert alert-success mb-0">Kuis modul sudah selesai dan bonus XP sudah diklaim.</div>
            @elseif (! $allMissionsDone)
                <div class="alert alert-secondary mb-0">
                    Kuis modul terbuka setelah semua misi selesai
                    (bonus +{{ \App\Services\GamificationService::XP_MODULE_QUIZ_BONUS }} XP).
                </div>
              @else
                <p class="small text-secondary">
                    Semua misi selesai. Jawab minimal {{ \App\Services\LearningService::QUIZ_PASS_PERCENT }}% soal dengan benar
                    untuk meraih bonus +{{ \App\Services\GamificationService::XP_MODULE_QUIZ_BONUS }} XP.
                </p>
                <a href="{{ route('learning.modules.quiz', ['module' => $module->slug]) }}" class="btn btn-warning">Kerjakan Kuis Modul</a>
            @endif
        </div>
    </div>
</div>
@endsection