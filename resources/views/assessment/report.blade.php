@extends('layouts.app')

@section('title', 'Hasil Asesmen — SkillBridge SMK')

@section('content')
<div class="container py-5">

    <div class="card shadow-sm mb-4">
        <div class="card-body p-4 p-md-5">
            <div class="row align-items-center g-4">
                <div class="col-sm-auto text-center">
                    <div class="display-2 fw-bold lh-1 {{ $score >= 70 ? 'text-success' : 'text-warning' }}">
                        {{ number_format($score, 0) }}
                    </div>
                    <div class="small text-secondary text-uppercase mt-1">Skor Kesiapan</div>
                </div>
                <div class="col-sm">
                    <span
                        class="badge {{ $score >= 70 ? 'text-bg-success' : 'text-bg-warning' }} text-uppercase">{{ $level }}</span>
                    <h1 class="h4 fw-bold mt-2">{{ $attempt->assessment->title }}</h1>
                    <p class="small text-secondary mb-0">
                        Diselesaikan {{ $attempt->completed_at->format('d M Y, H:i') }} &bull;
                        {{ $attempt->answers->where('is_correct', true)->count() }} dari
                        {{ $attempt->answers->count() }} soal benar
                    </p>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2 mt-4 ms-n2">
                <a href="{{ route('assessment.index') }}" class="btn btn-light">Kembali ke Asesmen</a>
                <form method="POST"
                    action="{{ route('assessment.start', ['assessment' => $attempt->assessment->slug]) }}">
                    @csrf
                    <button type="submit" class="btn btn-primary">Ulangi Asesmen</button>
                </form>
            </div>
        </div>
    </div>
    <div class="card shadow-sm mb-4">
        <div class="card-body p-4">
            <h2 class="h5 fw-bold mb-3">Grafik Kompetensi</h2>
            <canvas id="skillChart" height="110" role="img" aria-label="Grafik skor per kompetensi"></canvas>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <div class="card h-100 shadow-sm">
                <div class="card-body p-4">
                    <h2 class="h5 fw-bold mb-3">Skor per Kompetensi</h2>
                    @foreach ($skills as $skill)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between small">
                                <span class="fw-semibold">{{ $skill['skill'] }}</span>
                                <span class="fw-bold">{{ number_format($skill['score'], 0) }}%</span>
                            </div>
                            <div class="progress" role="progressbar" aria-label="{{ $skill['skill'] }}"
                                aria-valuenow="{{ (int) $skill['score'] }}" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar {{ $skill['is_gap'] ? 'bg-warning' : 'bg-success' }}"
                                    style="width: {{ $skill['score'] }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card h-100 shadow-sm">
                <div class="card-body p-4">
                    <h2 class="h5 fw-bold">Gap Kompetensi</h2>
                    @php($gaps = $skills->where('is_gap', true))

                    @if ($gaps->isEmpty())
                        <p class="small text-secondary mb-0">Tidak ada gap. Semua kompetensi Anda berada di atas
                            {{ \App\Services\AssessmentService::GAP_THRESHOLD }}%. Pertahankan!
                        </p>
                    @else
                        <p class="small text-secondary">Skill di bawah {{ \App\Services\AssessmentService::GAP_THRESHOLD }}%
                            yang perlu diperkuat:</p>
                        <ul class="list-group">
                            @foreach ($gaps as $gap)
                                <li class="list-group-item list-group-item-warning d-flex justify-content-between">
                                    <span class="fw-semibold">{{ $gap['skill'] }}</span>
                                    <span class="fw-bold">{{ number_format($gap['score'], 0) }}%</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <h2 class="h5 fw-bold">Rekomendasi Modul Belajar</h2>

                @if ($modules->isEmpty())
                    <p class="small text-secondary mb-0">Belum ada rekomendasi karena tidak ada gap kompetensi.</p>
                @else
                    <p class="small text-secondary">Modul berikut dipilih dari skill yang masih di bawah
                        {{ \App\Services\AssessmentService::GAP_THRESHOLD }}%:
                    </p>
                    <div class="list-group">
                        @foreach ($modules as $module)
                            <a href="{{ route('learning.modules.show', ['module' => $module->slug]) }}"
                                class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                <span>
                                    <span class="fw-semibold">{{ $module->title }}</span><br>
                                    <span class="small text-secondary">{{ $module->skill }}</span>
                                </span>
                                <span class="badge text-bg-primary">Pelajari</span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script>

        document.addEventListener('DOMContentLoaded', () => {
            const canvas = document.getElementById('skillChart');
            if (!canvas || !window.Chart) return;

            const skills = @json($skills);

            new window.Chart(canvas, {
                type: 'bar',
                data: {
                    labels: skills.map((s) => s.skill),
                    datasets: [{
                        label: 'Skor (%)',
                        data: skills.map((s) => s.score),
                        backgroundColor: skills.map((s) => (s.is_gap ? '#ffc107' : '#198754')),
                    }],
                },
                options: {
                    scales: { y: { beginAtZero: true, max: 100 } },
                    plugins: { legend: { display: false } },
                },
            });
        });
    </script>
@endpush