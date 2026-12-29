@extends('layouts.app')

@section('title', 'Riwayat Lamaran — SkillBridge SMK')

@section('content')
<div class="container py-5">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <span class="badge bg-primary-subtle text-primary-emphasis text-uppercase">Bursa Kerja</span>
            <h1 class="h3 fw-bold mt-2 mb-1">Riwayat Lamaran Saya</h1>
            <p class="text-secondary mb-0">Pantau status lamaran dan kesempatan kerja yang pernah Anda pilih.</p>
        </div>
        <a href="{{ route('jobs.index') }}" class="btn btn-outline-primary">Lihat Lowongan</a>
    </div>

    <form method="GET" action="{{ route('jobs.applications.index') }}" class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="status" class="form-label fw-semibold">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">Semua status</option>
                        @foreach (['submitted', 'reviewed', 'interviewing', 'hired', 'rejected', 'withdrawn'] as $status)
                            <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="from" class="form-label fw-semibold">Dari tanggal</label>
                    <input type="date" id="from" name="from" value="{{ $filters['from'] ?? '' }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <label for="to" class="form-label fw-semibold">Sampai tanggal</label>
                    <input type="date" id="to" name="to" value="{{ $filters['to'] ?? '' }}" class="form-control">
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-outline-primary">Filter</button>
                    <a href="{{ route('jobs.applications.index') }}" class="btn btn-light">Reset</a>
                </div>
            </div>
        </div>
    </form>

    @if ($applications->isEmpty())
        <div class="card shadow-sm text-center">
            <div class="card-body p-5">
                <h2 class="h5 fw-bold mb-2">Belum Ada Riwayat Lamaran</h2>
                <p class="small text-secondary mb-3">Lamaran yang Anda kirim akan muncul di halaman ini.</p>
                <a href="{{ route('jobs.index') }}" class="btn btn-primary">Jelajahi Lowongan</a>
            </div>
        </div>
    @else
        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Lowongan</th>
                            <th scope="col">Perusahaan</th>
                            <th scope="col">Tanggal Melamar</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($applications as $application)
                            <tr>
                                <td><a href="{{ route('jobs.show', $application->jobVacancy) }}" class="fw-semibold text-decoration-none">{{ $application->jobVacancy->title }}</a></td>
                                <td>{{ $application->jobVacancy->company->company_name }}</td>
                                <td>{{ $application->applied_at?->format('d M Y') }}</td>
                                <td><span class="badge bg-primary-subtle text-primary-emphasis">{{ $application->status }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @if ($applications->hasPages())
            <div class="mt-4">{{ $applications->links() }}</div>
        @endif
    @endif
</div>
@endsection
