@extends('layouts.app')

@section('title', $vacancy->title . ' — SkillBridge SMK')

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('company.jobs.index') }}">Lowongan Saya</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $vacancy->title }}</li>
        </ol>
    </nav>

    <div class="card shadow-sm">
        <div class="card-body p-4 p-md-5">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3 mb-4">
                <div>
                    <span class="badge {{ $vacancy->is_active ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis' }}">
                        {{ $vacancy->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                    <h1 class="h3 fw-bold mt-2 mb-1">{{ $vacancy->title }}</h1>
                    <p class="text-secondary mb-0">{{ $vacancy->location }}</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('company.jobs.applicants.index', $vacancy) }}" class="btn btn-outline-primary">Lihat Pelamar</a>
                    <a href="{{ route('company.jobs.edit', $vacancy) }}" class="btn btn-outline-primary">Edit Lowongan</a>
                    <form method="POST" action="{{ route('company.jobs.status', $vacancy) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-outline-secondary">
                            {{ $vacancy->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                        </button>
                    </form>
                    <button type="button" class="btn btn-outline-danger"
                            data-bs-toggle="modal" data-bs-target="#confirmModal"
                            data-confirm-title="Hapus lowongan?"
                            data-confirm-message="Lowongan ini beserta seluruh riwayat lamarannya akan dihapus permanen."
                            data-confirm-form="delete-vacancy-form">
                        Hapus
                    </button>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-sm-6">
                    <h2 class="h6 fw-bold">Jurusan</h2>
                    <p class="text-secondary mb-0">{{ $vacancy->major_required === 'all' ? 'Semua jurusan' : $vacancy->major_required }}</p>
                </div>
                <div class="col-sm-6">
                    <h2 class="h6 fw-bold">Rentang Gaji</h2>
                    <p class="text-secondary mb-0">{{ $vacancy->salary_range ?: 'Tidak dicantumkan' }}</p>
                </div>
                <div class="col-sm-6">
                    <h2 class="h6 fw-bold">Batas Lamaran</h2>
                    <p class="text-secondary mb-0">{{ $vacancy->deadline_at?->format('d M Y') ?? 'Tidak ditentukan' }}</p>
                </div>
            </div>

            <hr>
            <h2 class="h5 fw-bold">Deskripsi Pekerjaan</h2>
            <p class="text-secondary">{{ $vacancy->description }}</p>

            @if ($vacancy->requirements)
                <h2 class="h5 fw-bold mt-4">Kualifikasi</h2>
                <ul class="text-secondary">
                    @foreach ($vacancy->requirements as $requirement)
                        <li>{{ $requirement }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    <form id="delete-vacancy-form" method="POST" action="{{ route('company.jobs.destroy', $vacancy) }}" class="d-none">
        @csrf
        @method('DELETE')
    </form>
</div>
@endsection
