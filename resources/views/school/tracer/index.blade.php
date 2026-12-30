@extends('layouts.app')

@section('title', 'Dashboard Tracer Study — SkillBridge SMK')

@section('content')
<div class="container py-5">
    <div class="card shadow-sm mb-4">
        <div class="card-body p-4 p-md-5 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <span class="badge bg-primary-subtle text-primary-emphasis text-uppercase">Dashboard Sekolah</span>
                <h1 class="h3 fw-bold mt-2 mb-1">Tracer Study Alumni</h1>
                <p class="text-secondary mb-0">{{ $school->school_name }} · Statistik berdasarkan data tracer study alumni sekolah Anda.</p>
            </div>
            <div class="d-flex flex-wrap gap-2 flex-shrink-0">
                <a href="{{ route('exports.tracer', 'csv') }}" class="btn btn-outline-success btn-sm">Export CSV</a>
                <a href="{{ route('exports.tracer', 'pdf') }}" class="btn btn-outline-dark btn-sm">Cetak / PDF</a>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <p class="small text-secondary text-uppercase mb-1">Alumni Mengisi</p>
                    <p class="display-6 fw-bold text-primary mb-0">{{ $totalAlumni }}</p>
                </div>
            </div>
        </div>
        @foreach ($statistics as $statistic)
            <div class="col-sm-6 col-xl-3">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <p class="small text-secondary text-uppercase mb-1">{{ $statistic['label'] }}</p>
                        <p class="display-6 fw-bold mb-0">{{ $statistic['total'] }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if ($totalAlumni > 0)
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <h2 class="h5 fw-bold mb-3">Status Alumni</h2>
                <div style="max-width: 620px;">
                    <canvas id="tracerStatusChart" aria-label="Grafik status alumni" role="img"></canvas>
                </div>
            </div>
        </div>
    @else
        <div class="card shadow-sm mb-4">
            <div class="card-body text-center p-5">
                <h2 class="h5 fw-bold mb-2">Belum Ada Data Tracer Study</h2>
                <p class="small text-secondary mb-0">Statistik akan muncul setelah alumni mengirimkan data tracer study.</p>
            </div>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h2 class="h5 fw-bold mb-3">Data Alumni</h2>
            @if ($tracerStudies->isEmpty())
                <p class="text-secondary mb-0">Belum ada alumni yang mengisi tracer study.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Alumni</th>
                                <th scope="col">Jurusan</th>
                                <th scope="col">Tahun Lulus</th>
                                <th scope="col">Status</th>
                                <th scope="col">Perusahaan/Institusi</th>
                                <th scope="col">Jabatan</th>
                                <th scope="col">Penghasilan</th>
                                <th scope="col">Masukan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tracerStudies as $study)
                                <tr>
                                    <td>{{ $study->full_name }}</td>
                                    <td>{{ $study->major }}</td>
                                    <td>{{ $study->graduation_year }}</td>
                                    <td>{{ $statusLabels[$study->employment_status] }}</td>
                                    <td>{{ $study->company_name ?: '—' }}</td>
                                    <td>{{ $study->role ?: '—' }}</td>
                                    <td>{{ $study->monthly_salary !== null ? 'Rp '.number_format($study->monthly_salary, 0, ',', '.') : '—' }}</td>
                                    <td>{{ $study->feedback_for_school ?: '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if ($tracerStudies->hasPages())
                    <div class="mt-4">{{ $tracerStudies->links() }}</div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection

@if ($totalAlumni > 0)
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const canvas = document.getElementById('tracerStatusChart');
                if (!canvas || !window.Chart) return;

                const statistics = @json($statistics->values());

                new window.Chart(canvas, {
                    type: 'bar',
                    data: {
                        labels: statistics.map((item) => item.label),
                        datasets: [{
                            label: 'Jumlah alumni',
                            data: statistics.map((item) => item.total),
                            backgroundColor: ['#198754', '#ffc107', '#0d6efd', '#6f42c1'],
                        }],
                    },
                    options: {
                        indexAxis: 'y',
                        scales: { x: { beginAtZero: true, ticks: { precision: 0 } } },
                        plugins: { legend: { display: false } },
                    },
                });
            });
        </script>
    @endpush
@endif
