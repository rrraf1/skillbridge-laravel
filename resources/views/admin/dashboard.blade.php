@extends('layouts.app')

@section('title', 'Dashboard Admin — SkillBridge SMK')

@section('content')
<div class="container py-5">

    @include('admin._nav')

    {{-- Header --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body p-4 p-md-5">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <span class="badge bg-primary-subtle text-primary-emphasis text-uppercase">Dashboard Admin</span>
                    <h1 class="h3 fw-bold mt-2 mb-1">Statistik &amp; Monitoring Platform</h1>
                    <p class="text-secondary mb-0">Halo, {{ auth()->user()->name }}. Seluruh metrik dan grafik dihitung langsung dari database aplikasi.</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Export Data
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><h6 class="dropdown-header">Laporan Ringkasan Admin</h6></li>
                            <li><a class="dropdown-item" href="{{ route('exports.admin-report', 'csv') }}">Admin Report (CSV)</a></li>
                            <li><a class="dropdown-item" href="{{ route('exports.admin-report', 'pdf') }}">Admin Report (PDF / Cetak)</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><h6 class="dropdown-header">Dataset Platform</h6></li>
                            <li><a class="dropdown-item" href="{{ route('exports.tracer', 'csv') }}">Tracer Study (CSV)</a></li>
                            <li><a class="dropdown-item" href="{{ route('exports.tracer', 'pdf') }}">Tracer Study (PDF / Cetak)</a></li>
                            <li><a class="dropdown-item" href="{{ route('exports.vacancies', 'csv') }}">Lowongan Kerja (CSV)</a></li>
                            <li><a class="dropdown-item" href="{{ route('exports.vacancies', 'pdf') }}">Lowongan Kerja (PDF / Cetak)</a></li>
                            <li><a class="dropdown-item" href="{{ route('exports.applications', 'csv') }}">Lamaran Kerja (CSV)</a></li>
                            <li><a class="dropdown-item" href="{{ route('exports.applications', 'pdf') }}">Lamaran Kerja (PDF / Cetak)</a></li>
                        </ul>
                    </div>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-primary">Kelola Pengguna</a>
                </div>
            </div>
        </div>
    </div>

    {{-- KPI Utama --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <p class="small text-secondary text-uppercase mb-1">Total Pengguna</p>
                    <p class="display-6 fw-bold text-primary mb-1">{{ number_format($userStats['total'], 0, ',', '.') }}</p>
                    <p class="small text-secondary mb-0">{{ $userStats['by_role']['student']['total'] }} siswa terdaftar</p>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <p class="small text-secondary text-uppercase mb-1">Rata-rata Readiness</p>
                    @if ($assessmentStats['total_attempts'] > 0)
                        <p class="display-6 fw-bold mb-1 {{ $assessmentStats['average_readiness_score'] >= \App\Services\AssessmentService::GAP_THRESHOLD ? 'text-success' : 'text-warning' }}">
                            {{ number_format($assessmentStats['average_readiness_score'], 1, ',', '.') }}
                        </p>
                        <span class="badge {{ $assessmentStats['average_readiness_score'] >= \App\Services\AssessmentService::GAP_THRESHOLD ? 'text-bg-success' : 'text-bg-warning' }}">
                            {{ $assessmentStats['readiness_label'] }}
                        </span>
                    @else
                        <p class="display-6 fw-bold text-secondary mb-1">—</p>
                        <p class="small text-secondary mb-0">Belum ada asesmen selesai</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <p class="small text-secondary text-uppercase mb-1">Lowongan Kerja</p>
                    <p class="display-6 fw-bold mb-1">{{ number_format($jobStats['total'], 0, ',', '.') }}</p>
                    <p class="small text-secondary mb-0">
                        <span class="text-success fw-semibold">{{ $jobStats['active'] }} aktif</span> &middot;
                        {{ $jobStats['inactive'] }} nonaktif
                    </p>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <p class="small text-secondary text-uppercase mb-1">Lamaran Kerja</p>
                    <p class="display-6 fw-bold mb-1">{{ number_format($applicationStats['total'], 0, ',', '.') }}</p>
                    <p class="small text-secondary mb-0">
                        <span class="text-success fw-semibold">{{ $applicationStats['hired'] }} diterima</span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Ringkasan Sekunder --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body py-3">
                    <p class="small text-secondary mb-1">Asesmen Selesai</p>
                    <p class="h4 fw-bold mb-0">{{ number_format($assessmentStats['total_attempts'], 0, ',', '.') }}</p>
                    <p class="small text-secondary mb-0">{{ $assessmentStats['in_progress_attempts'] }} berjalan</p>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body py-3">
                    <p class="small text-secondary mb-1">Alumni Tracer Study</p>
                    <p class="h4 fw-bold mb-0">{{ number_format($tracerStats['total_alumni'], 0, ',', '.') }}</p>
                    <p class="small text-secondary mb-0">
                        @if ($tracerStats['average_salary'] !== null)
                            Gaji rata-rata Rp {{ number_format($tracerStats['average_salary'], 0, ',', '.') }}
                        @else
                            Belum ada data gaji
                        @endif
                    </p>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body py-3">
                    <p class="small text-secondary mb-1">Sekolah &amp; Perusahaan</p>
                    <p class="h4 fw-bold mb-0">{{ $platformSummary['total_schools'] }} / {{ $platformSummary['total_companies'] }}</p>
                    <p class="small text-secondary mb-0">Profil terdaftar</p>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body py-3">
                    <p class="small text-secondary mb-1">Modul / Portofolio / CV</p>
                    <p class="h4 fw-bold mb-0">{{ $platformSummary['total_modules'] }} / {{ $platformSummary['total_portfolios'] }} / {{ $platformSummary['total_cvs'] }}</p>
                    <p class="small text-secondary mb-0">Data konten platform</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Baris Grafik 1: Pengguna & Asesmen --}}
    <div class="row g-4 mb-4">
        <div class="col-lg-5">
            <div class="card h-100 shadow-sm">
                <div class="card-body p-4">
                    <h2 class="h5 fw-bold mb-3">Pengguna per Peran</h2>
                    @if ($userStats['total'] > 0)
                        <div class="mx-auto" style="max-width: 320px;">
                            <canvas id="usersByRoleChart" role="img" aria-label="Grafik jumlah pengguna berdasarkan peran"></canvas>
                        </div>
                        <div class="row g-2 mt-3 text-center">
                            @foreach ($userStats['by_role'] as $item)
                                <div class="col-6 col-sm-3">
                                    <div class="border rounded p-2">
                                        <div class="small text-secondary">{{ $item['label'] }}</div>
                                        <div class="fw-bold">{{ $item['total'] }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="small text-secondary mb-0">Belum ada data pengguna.</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card h-100 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <h2 class="h5 fw-bold mb-0">Statistik Asesmen &amp; Readiness Score</h2>
                        <span class="badge bg-light text-dark border">{{ $assessmentStats['total_attempts'] }} selesai</span>
                    </div>

                    @if ($assessmentStats['total_attempts'] > 0)
                        <div style="max-height: 240px;">
                            <canvas id="assessmentByMajorChart" height="110" role="img" aria-label="Grafik rata-rata skor kesiapan per jurusan"></canvas>
                        </div>

                        <hr class="my-4">
                        <h3 class="h6 fw-bold mb-3">Distribusi Tingkat Kesiapan</h3>
                        @foreach ($assessmentStats['readiness_distribution'] as $bucket)
                            @php($percent = $assessmentStats['total_attempts'] > 0 ? round(($bucket['total'] / $assessmentStats['total_attempts']) * 100) : 0)
                            <div class="mb-2">
                                <div class="d-flex justify-content-between small mb-1">
                                    <span>{{ $bucket['label'] }}</span>
                                    <span class="fw-semibold">{{ $bucket['total'] }} ({{ $percent }}%)</span>
                                </div>
                                <div class="progress" role="progressbar" aria-label="{{ $bucket['label'] }}"
                                     aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100" style="height: 10px;">
                                    <div class="progress-bar {{ $bucket['color'] }}" style="width: {{ $percent }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center py-5">
                            <p class="fw-semibold mb-1">Belum Ada Asesmen Selesai</p>
                            <p class="small text-secondary mb-0">Grafik rata-rata skor dan distribusi kesiapan akan tampil setelah siswa menyelesaikan asesmen.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Baris Grafik 2: Lamaran Kerja & Tracer Study --}}
    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card h-100 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <h2 class="h5 fw-bold mb-0">Distribusi Status Lamaran Kerja</h2>
                        <span class="badge bg-light text-dark border">{{ $applicationStats['total'] }} lamaran</span>
                    </div>
                    @if ($applicationStats['total'] > 0)
                        <canvas id="applicationsByStatusChart" height="160" role="img" aria-label="Grafik distribusi status lamaran kerja"></canvas>
                    @else
                        <div class="text-center py-5">
                            <p class="fw-semibold mb-1">Belum Ada Lamaran Kerja</p>
                            <p class="small text-secondary mb-0">Statistik status lamaran akan tampil setelah siswa mulai melamar lowongan.</p>
                        </div>
                    @endif

                    <div class="d-flex flex-wrap gap-2 mt-3">
                        @foreach ($jobStats['by_major'] as $majorStat)
                            <span class="badge bg-body-secondary text-body border">
                                Lowongan {{ $majorStat['label'] }}: {{ $majorStat['total'] }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <h2 class="h5 fw-bold mb-0">Hasil Tracer Study Alumni</h2>
                        <span class="badge bg-light text-dark border">{{ $tracerStats['total_alumni'] }} alumni</span>
                    </div>
                    @if ($tracerStats['total_alumni'] > 0)
                        <canvas id="tracerStatusChart" height="160" role="img" aria-label="Grafik hasil tracer study alumni"></canvas>
                    @else
                        <div class="text-center py-5">
                            <p class="fw-semibold mb-1">Belum Ada Data Tracer Study</p>
                            <p class="small text-secondary mb-0">Statistik akan muncul setelah alumni mengirimkan tracer study.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Aktivitas Terbaru --}}
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h2 class="h5 fw-bold mb-3">Aktivitas Terbaru Platform</h2>
            @if ($recentActivities->isEmpty())
                <p class="small text-secondary mb-0">Belum ada aktivitas domain yang tercatat.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Pengguna</th>
                                <th scope="col">Peran</th>
                                <th scope="col">Aktivitas</th>
                                <th scope="col" class="text-end">Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentActivities as $activity)
                                <tr>
                                    <td>
                                        <span class="fw-semibold">{{ $activity->user?->name ?? 'Pengguna' }}</span>
                                        @if ($activity->user?->username)
                                            <br><span class="small text-secondary">{{ '@' . $activity->user->username }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-primary-subtle text-primary-emphasis text-uppercase">
                                            {{ $activity->user?->role ?? '-' }}
                                        </span>
                                    </td>
                                    <td>
                                        {{ $activity->description }}
                                        @if ($activity->xp_earned > 0)
                                            <span class="badge text-bg-primary ms-1">+{{ $activity->xp_earned }} XP</span>
                                        @endif
                                    </td>
                                    <td class="text-end text-secondary small text-nowrap">
                                        {{ $activity->created_at?->diffForHumans() }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (!window.Chart) return;

            const usersByRole = @json(array_values($userStats['by_role']));
            const usersCanvas = document.getElementById('usersByRoleChart');
            if (usersCanvas) {
                new window.Chart(usersCanvas, {
                    type: 'doughnut',
                    data: {
                        labels: usersByRole.map((item) => item.label),
                        datasets: [{
                            data: usersByRole.map((item) => item.total),
                            backgroundColor: ['#0d6efd', '#198754', '#fd7e14', '#6f42c1'],
                            borderWidth: 2,
                        }],
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { position: 'bottom' },
                        },
                    },
                });
            }

            const assessmentByMajor = @json(array_values($assessmentStats['average_by_major']));
            const assessmentCanvas = document.getElementById('assessmentByMajorChart');
            if (assessmentCanvas) {
                new window.Chart(assessmentCanvas, {
                    type: 'bar',
                    data: {
                        labels: assessmentByMajor.map((item) => `${item.major} (${item.attempts} attempt)`),
                        datasets: [{
                            label: 'Rata-rata skor kesiapan',
                            data: assessmentByMajor.map((item) => item.average_score),
                            backgroundColor: ['#0d6efd', '#20c997'],
                            borderRadius: 6,
                        }],
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: { beginAtZero: true, max: 100 },
                        },
                        plugins: { legend: { display: false } },
                    },
                });
            }

            const applicationsByStatus = @json(array_values($applicationStats['by_status']));
            const applicationsCanvas = document.getElementById('applicationsByStatusChart');
            if (applicationsCanvas) {
                new window.Chart(applicationsCanvas, {
                    type: 'bar',
                    data: {
                        labels: applicationsByStatus.map((item) => item.label),
                        datasets: [{
                            label: 'Jumlah lamaran',
                            data: applicationsByStatus.map((item) => item.total),
                            backgroundColor: ['#6c757d', '#0dcaf0', '#0d6efd', '#198754', '#dc3545', '#adb5bd'],
                            borderRadius: 6,
                        }],
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: { beginAtZero: true, ticks: { precision: 0 } },
                        },
                        plugins: { legend: { display: false } },
                    },
                });
            }

            const tracerByStatus = @json(array_values($tracerStats['by_status']));
            const tracerCanvas = document.getElementById('tracerStatusChart');
            if (tracerCanvas) {
                new window.Chart(tracerCanvas, {
                    type: 'bar',
                    data: {
                        labels: tracerByStatus.map((item) => item.label),
                        datasets: [{
                            label: 'Jumlah alumni',
                            data: tracerByStatus.map((item) => item.total),
                            backgroundColor: ['#198754', '#ffc107', '#0d6efd', '#6f42c1'],
                            borderRadius: 6,
                        }],
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        scales: {
                            x: { beginAtZero: true, ticks: { precision: 0 } },
                        },
                        plugins: { legend: { display: false } },
                    },
                });
            }
        });
    </script>
@endpush
