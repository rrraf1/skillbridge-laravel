@extends('layouts.app')

@section('title', 'Asesmen Kompetensi — SkillBridge SMK')

@section('content')
<div class="container py-5">

    <div class="card shadow-sm mb-4">
        <div class="card-body p-4 p-md-5">
            <span class="badge bg-primary-subtle text-primary-emphasis text-uppercase">Langkah 1 — Asesmen Kompetensi</span>
            <h1 class="h3 fw-bold mt-3">Ukur Kesiapan Kerja Anda</h1>
            <p class="text-secondary mb-0">
                Kerjakan asesmen pilihan ganda untuk menemukan skill yang sudah kuat dan yang masih perlu diperkuat.
            </p>
        </div>
    </div>

    @if ($assessments->isEmpty())
        <div class="card text-center">
            <div class="card-body p-5">
                <p class="fw-semibold mb-1">Belum ada paket asesmen untuk jurusan Anda.</p>
                <p class="small text-secondary">Pastikan jurusan sudah terisi di profil Anda.</p>
                <a href="{{ route('profile.edit') }}" class="btn btn-dark btn-sm">Lengkapi Profil</a>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach ($assessments as $assessment)
                @php($open = $inProgress->get($assessment->id))
                <div class="col-md-6">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex gap-2 mb-2">
                                <span class="badge text-bg-success">{{ $assessment->major }}</span>
                                @if ($open)
                                    <span class="badge text-bg-warning">Sedang berjalan</span>
                                @endif
                            </div>
                            <h2 class="h5 fw-bold">{{ $assessment->title }}</h2>
                            <p class="small text-secondary flex-grow-1">{{ $assessment->description }}</p>
                            <p class="small fw-semibold mb-3">
                                {{ $assessment->questions_count }} soal &bull; {{ $assessment->duration_minutes }} menit
                            </p>

                            <form method="POST" action="{{ route('assessment.start', ['assessment' => $assessment->slug]) }}">
                                @csrf
                                <button type="submit" class="btn btn-primary w-100">
                                    {{ $open ? 'Lanjutkan Asesmen' : 'Mulai Asesmen' }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
        <div class="card shadow-sm mt-4">
        <div class="card-body p-4">
            <h2 class="h5 fw-bold mb-3">Riwayat Asesmen</h2>

            @if ($history->isEmpty())
                <p class="small text-secondary mb-0">Anda belum pernah menyelesaikan asesmen.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Paket</th>
                                <th>Skor</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($history as $attempt)
                                @php($score = (float) $attempt->score)
                                <tr>
                                    <td class="text-nowrap">{{ $attempt->completed_at->format('d M Y, H:i') }}</td>
                                    <td class="fw-semibold">{{ $attempt->assessment->title }}</td>
                                    <td class="fw-bold">{{ number_format($score, 0) }}</td>
                                    <td>
                                        <span class="badge {{ $score >= 70 ? 'text-bg-success' : 'text-bg-warning' }}">
                                            {{ $service->readinessLabel($score) }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('assessment.report', $attempt) }}" class="btn btn-sm btn-outline-primary">Lihat Laporan</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">{{ $history->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection