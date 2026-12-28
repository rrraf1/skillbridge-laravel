@extends('layouts.app')

@section('title', 'Simulasi Wawancara — SkillBridge SMK')

@section('content')
<div class="container py-5">

    <div class="card shadow-sm mb-4">
        <div class="card-body p-4 p-md-5 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-4">
            <div>
                <span class="badge bg-primary-subtle text-primary-emphasis text-uppercase">Simulasi Interview &bull; {{ $major }}</span>
                <h1 class="h3 fw-bold mt-3">Latihan Wawancara Kerja</h1>
                <p class="text-secondary mb-0">
                    Jawab 3 pertanyaan teknis &amp; kolaborasi sesuai jurusan {{ $major }} secara bertahap.
                    Selesaikan sesi untuk memperoleh evaluasi terstruktur dan bonus +{{ \App\Services\GamificationService::XP_INTERVIEW }} XP.
                </p>
            </div>
            <div class="flex-shrink-0">
                @if ($inProgress)
                    <a href="{{ route('interview.show', $inProgress) }}" class="btn btn-warning btn-lg">
                        Lanjutkan Sesi
                    </a>
                @else
                    <form method="POST" action="{{ route('interview.start') }}">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-lg">Mulai Simulasi</button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <div class="alert alert-info small mb-4" role="alert">
        <strong>Catatan Evaluasi:</strong> Penilaian simulasi ini menggunakan aturan evaluasi otomatis berbasis kelengkapan jawaban (<em>rule-based evaluation</em>) untuk melatih struktur penjelasan Anda sebelum menghadapi pewawancara sebenarnya.
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h2 class="h5 fw-bold mb-3">Riwayat Simulasi</h2>

            @if ($history->isEmpty())
                <p class="small text-secondary mb-0">Belum ada sesi simulasi wawancara yang diselesaikan.</p>
            @else
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Jurusan</th>
                                <th>Skor</th>
                                <th>Kategori</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($history as $item)
                                @php($itemScore = (float) $item->overall_score)
                                <tr>
                                    <td>{{ $item->completed_at?->format('d M Y, H:i') }}</td>
                                    <td><span class="badge text-bg-secondary">{{ $item->major }}</span></td>
                                    <td class="fw-bold">{{ number_format($itemScore, 0) }}</td>
                                    <td>
                                        <span class="badge {{ $itemScore >= 80 ? 'text-bg-success' : ($itemScore >= 60 ? 'text-bg-primary' : 'text-bg-warning') }}">
                                            {{ $service->scoreLabel($itemScore) }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('interview.result', $item) }}" class="btn btn-sm btn-outline-primary">
                                            Lihat Umpan Balik
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($history->hasPages())
                    <div class="mt-3">
                        {{ $history->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection