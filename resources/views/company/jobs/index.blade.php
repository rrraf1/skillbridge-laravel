@extends('layouts.app')

@section('title', 'Lowongan Saya — SkillBridge SMK')

@section('content')
<div class="container py-5">
    <div class="card shadow-sm mb-4">
        <div class="card-body p-4 p-md-5 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <span class="badge bg-primary-subtle text-primary-emphasis text-uppercase">Portal Perusahaan</span>
                <h1 class="h3 fw-bold mt-2 mb-1">Lowongan Pekerjaan Saya</h1>
                <p class="text-secondary mb-0">Kelola lowongan dan informasi posisi yang tersedia di perusahaan Anda.</p>
            </div>
            <div class="d-flex flex-wrap gap-2 flex-shrink-0">
                <a href="{{ route('exports.vacancies', 'csv') }}" class="btn btn-outline-success">Export CSV</a>
                <a href="{{ route('exports.vacancies', 'pdf') }}" class="btn btn-outline-dark">Cetak / PDF</a>
                <a href="{{ route('company.jobs.create') }}" class="btn btn-primary">+ Buat Lowongan</a>
            </div>
        </div>
    </div>

    @if ($vacancies->isEmpty())
        <div class="card shadow-sm text-center">
            <div class="card-body p-5">
                <h2 class="h5 fw-bold mb-2">Belum Ada Lowongan</h2>
                <p class="small text-secondary mb-3">Buat lowongan pertama agar siswa dapat melihat kesempatan kerja di perusahaan Anda.</p>
                <a href="{{ route('company.jobs.create') }}" class="btn btn-primary">Buat Lowongan Pertama</a>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach ($vacancies as $vacancy)
                <div class="col-md-6 col-xl-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <h2 class="h5 fw-bold mb-0">{{ $vacancy->title }}</h2>
                                <span class="badge {{ $vacancy->is_active ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis' }}">
                                    {{ $vacancy->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>
                            <p class="small text-secondary mb-1">{{ $vacancy->location }}</p>
                            <p class="small text-secondary flex-grow-1">{{ \Illuminate\Support\Str::limit($vacancy->description, 150) }}</p>
                            <p class="small mb-3">Jurusan: {{ $vacancy->major_required === 'all' ? 'Semua jurusan' : $vacancy->major_required }}</p>
                            <a href="{{ route('company.jobs.show', $vacancy) }}" class="btn btn-outline-primary">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($vacancies->hasPages())
            <div class="mt-4">{{ $vacancies->links() }}</div>
        @endif
    @endif
</div>
@endsection
