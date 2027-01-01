@extends('layouts.app')

@section('title', 'Pelamar — ' . $vacancy->title)

@section('content')
    <div class="container py-5">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('company.jobs.index') }}">Lowongan Saya</a></li>
                <li class="breadcrumb-item"><a href="{{ route('company.jobs.show', $vacancy) }}">{{ $vacancy->title }}</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Pelamar</li>
            </ol>
        </nav>

        <div class="card shadow-sm mb-4">
            <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <h1 class="h4 fw-bold mb-1">Pelamar: {{ $vacancy->title }}</h1>
                    <p class="small text-secondary mb-0">Tinjau profil dan CV siswa yang melamar posisi ini.</p>
                </div>
                @php($exportQuery = array_filter(['vacancy_id' => $vacancy->id, 'status' => $filters['status'] ?? null, 'from' => $filters['from'] ?? null, 'to' => $filters['to'] ?? null]))
                <div class="d-flex flex-wrap gap-2 flex-shrink-0">
                    <a href="{{ route('exports.applications', array_merge(['format' => 'csv'], $exportQuery)) }}" class="btn btn-outline-success btn-sm">Export CSV</a>
                    <a href="{{ route('exports.applications', array_merge(['format' => 'pdf'], $exportQuery)) }}" class="btn btn-outline-dark btn-sm">Cetak / PDF</a>
                </div>
            </div>
        </div>

        <form method="GET" action="{{ route('company.jobs.applicants.index', $vacancy) }}" class="card shadow-sm mb-4">
            <div class="card-body">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label for="status" class="form-label fw-semibold">Status</label>
                        <select id="status" name="status" class="form-select">
                            <option value="">Semua status</option>
                            @foreach (['submitted', 'reviewed', 'interviewing', 'hired', 'rejected', 'withdrawn'] as $status)
                                <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ $status }}
                                </option>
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
                        <a href="{{ route('company.jobs.applicants.index', $vacancy) }}" class="btn btn-light">Reset</a>
                    </div>
                </div>
            </div>
        </form>

        @if ($applications->isEmpty())
            <div class="card shadow-sm text-center">
                <div class="card-body p-5">
                    <h2 class="h5 fw-bold mb-2">Belum Ada Pelamar</h2>
                    <p class="small text-secondary mb-0">Lamaran yang masuk untuk lowongan ini akan tampil di sini.</p>
                </div>
            </div>
        @else
            <div class="card shadow-sm">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Pelamar</th>
                                <th scope="col">Jurusan</th>
                                <th scope="col">Tanggal Melamar</th>
                                <th scope="col">Status</th>
                                <th scope="col"><span class="visually-hidden">Aksi</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($applications as $application)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $application->user->name }}</div>
                                        <div class="small text-secondary">{{ $application->user->email }}</div>
                                    </td>
                                    <td>{{ $application->user->studentProfile?->major ?? '—' }}</td>
                                    <td>{{ $application->applied_at?->format('d M Y') }}</td>
                                    <td><span
                                            class="badge bg-primary-subtle text-primary-emphasis">{{ $application->status }}</span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('company.applications.show', $application) }}"
                                            class="btn btn-sm btn-outline-primary">Tinjau</a>
                                    </td>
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