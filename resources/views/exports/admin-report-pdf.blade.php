@extends('exports.print-layout')

@section('title', 'Laporan Ringkasan Admin — SkillBridge SMK')
@section('heading', 'Laporan Ringkasan Platform (Admin)')
@section('subheading', 'Agregasi langsung dari database SkillBridge SMK')

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="border rounded p-3">
                <div class="small text-secondary text-uppercase">Total Pengguna</div>
                <div class="h4 fw-bold mb-0">{{ $userStats['total'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="border rounded p-3">
                <div class="small text-secondary text-uppercase">Rata-rata Readiness</div>
                <div class="h4 fw-bold mb-0">
                    {{ $assessmentStats['total_attempts'] > 0 ? number_format($assessmentStats['average_readiness_score'], 1, ',', '.') : '—' }}
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="border rounded p-3">
                <div class="small text-secondary text-uppercase">Lowongan Aktif</div>
                <div class="h4 fw-bold mb-0">{{ $jobStats['active'] }} / {{ $jobStats['total'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="border rounded p-3">
                <div class="small text-secondary text-uppercase">Total Lamaran</div>
                <div class="h4 fw-bold mb-0">{{ $applicationStats['total'] }}</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <h2 class="h6 fw-bold mb-2">Pengguna per Peran</h2>
            <table class="table table-bordered table-sm small mb-4">
                <thead class="table-light"><tr><th>Peran</th><th class="text-end">Jumlah</th></tr></thead>
                <tbody>
                    @foreach ($userStats['by_role'] as $item)
                        <tr><td>{{ $item['label'] }}</td><td class="text-end">{{ $item['total'] }}</td></tr>
                    @endforeach
                </tbody>
            </table>

            <h2 class="h6 fw-bold mb-2">Statistik Asesmen</h2>
            <table class="table table-bordered table-sm small mb-0">
                <tbody>
                    <tr><td>Attempt Selesai</td><td class="text-end">{{ $assessmentStats['total_attempts'] }}</td></tr>
                    <tr><td>Attempt Berjalan</td><td class="text-end">{{ $assessmentStats['in_progress_attempts'] }}</td></tr>
                    @foreach ($assessmentStats['average_by_major'] as $item)
                        <tr>
                            <td>Rata-rata {{ $item['major'] }} ({{ $item['attempts'] }} attempt)</td>
                            <td class="text-end">{{ number_format($item['average_score'], 1, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="col-md-6">
            <h2 class="h6 fw-bold mb-2">Status Lamaran Kerja</h2>
            <table class="table table-bordered table-sm small mb-4">
                <thead class="table-light"><tr><th>Status</th><th class="text-end">Jumlah</th></tr></thead>
                <tbody>
                    @foreach ($applicationStats['by_status'] as $item)
                        <tr><td>{{ $item['label'] }}</td><td class="text-end">{{ $item['total'] }}</td></tr>
                    @endforeach
                </tbody>
            </table>

            <h2 class="h6 fw-bold mb-2">Hasil Tracer Study ({{ $tracerStats['total_alumni'] }} Alumni Unik)</h2>
            <table class="table table-bordered table-sm small mb-0">
                <thead class="table-light"><tr><th>Status</th><th class="text-end">Jumlah</th></tr></thead>
                <tbody>
                    @foreach ($tracerStats['by_status'] as $item)
                        <tr><td>{{ $item['label'] }}</td><td class="text-end">{{ $item['total'] }}</td></tr>
                    @endforeach
                    <tr>
                        <td class="fw-semibold">Rata-rata Gaji Bulanan</td>
                        <td class="text-end fw-semibold">
                            {{ $tracerStats['average_salary'] !== null ? 'Rp ' . number_format($tracerStats['average_salary'], 0, ',', '.') : '—' }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4 pt-3 border-top small text-secondary">
        Ringkasan Data Platform:
        {{ $platformSummary['total_schools'] }} Sekolah &middot;
        {{ $platformSummary['total_companies'] }} Perusahaan &middot;
        {{ $platformSummary['total_modules'] }} Modul Belajar &middot;
        {{ $platformSummary['total_portfolios'] }} Portofolio &middot;
        {{ $platformSummary['total_cvs'] }} CV.
    </div>
@endsection
