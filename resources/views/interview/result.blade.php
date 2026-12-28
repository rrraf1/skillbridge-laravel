@extends('layouts.app')

@section('title', 'Hasil Simulasi Wawancara — SkillBridge SMK')

@section('content')
<div class="container py-5">

    <div class="card shadow-sm mb-4">
        <div class="card-body p-4 p-md-5">
            <div class="row align-items-center g-4">
                <div class="col-sm-auto text-center">
                    <div class="display-2 fw-bold lh-1 {{ $score >= 80 ? 'text-success' : ($score >= 60 ? 'text-primary' : 'text-warning') }}">
                        {{ number_format($score, 0) }}
                    </div>
                    <div class="small text-secondary text-uppercase mt-1">Skor Keseluruhan</div>
                </div>
                <div class="col-sm">
                    <span class="badge {{ $score >= 80 ? 'text-bg-success' : ($score >= 60 ? 'text-bg-primary' : 'text-bg-warning') }} text-uppercase">
                        {{ $label }}
                    </span>
                    <h1 class="h4 fw-bold mt-2">Umpan Balik Simulasi Wawancara ({{ $session->major }})</h1>
                    <p class="small text-secondary mb-0">
                        Diselesaikan {{ $session->completed_at?->format('d M Y, H:i') }} &bull;
                        Metode: Evaluasi otomatis berbasis aturan (<em>rule-based</em>)
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Analisis Soft Skill & Hard Skill --}}
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card h-100 shadow-sm">
                <div class="card-body p-4">
                    <h2 class="h5 fw-bold mb-2">Analisis Soft Skill</h2>
                    <p class="small text-secondary mb-0">{{ $feedback['soft_skill_analysis'] ?? '-' }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100 shadow-sm">
                <div class="card-body p-4">
                    <h2 class="h5 fw-bold mb-2">Analisis Hard Skill ({{ $session->major }})</h2>
                    <p class="small text-secondary mb-0">{{ $feedback['hard_skill_analysis'] ?? '-' }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- 3 Saran Perbaikan --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body p-4">
            <h2 class="h5 fw-bold mb-3">3 Saran Perbaikan</h2>
            <ol class="mb-0 ps-3">
                @foreach ($feedback['suggestions'] ?? [] as $suggestion)
                    <li class="mb-2">{{ $suggestion }}</li>
                @endforeach
            </ol>
        </div>
    </div>

    {{-- Rincian Skor per Pertanyaan --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body p-4">
            <h2 class="h5 fw-bold mb-3">Rincian Jawaban</h2>
            @foreach ($feedback['question_scores'] ?? [] as $item)
                <div class="border rounded p-3 mb-3">
                    <div class="d-flex justify-content-between align-items-start gap-3 mb-2">
                        <h3 class="h6 fw-bold mb-0">{{ $loop->iteration }}. {{ $item['question'] }}</h3>
                        <span class="badge {{ $item['score'] >= 80 ? 'text-bg-success' : ($item['score'] >= 40 ? 'text-bg-warning' : 'text-bg-danger') }} text-nowrap">
                            Skor {{ $item['score'] }}
                        </span>
                    </div>
                    <p class="small bg-body-tertiary rounded p-2 mb-2">
                        {{ $item['answer'] !== '' ? $item['answer'] : '(Tidak dijawab)' }}
                    </p>
                    <p class="small text-secondary mb-0">{{ $item['remark'] }}</p>
                </div>
            @endforeach
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('interview.index') }}" class="btn btn-light">Kembali ke Riwayat</a>
        <form method="POST" action="{{ route('interview.start') }}">
            @csrf
            <button type="submit" class="btn btn-primary">Latihan Ulang</button>
        </form>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Dashboard</a>
    </div>
</div>
@endsection