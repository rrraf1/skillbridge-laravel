@extends('layouts.app')

@section('title', $vacancy->title . ' — Bursa Kerja SkillBridge')

@section('content')
    <div class="container py-5">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('jobs.index') }}">Bursa Kerja</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $vacancy->title }}</li>
            </ol>
        </nav>

        <div class="card shadow-sm">
            <div class="card-body p-4 p-md-5">
                <span
                    class="badge {{ $vacancy->is_active ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis' }}">
                    {{ $vacancy->is_active ? 'Menerima Lamaran' : 'Tidak Aktif' }}
                </span>
                <h1 class="h3 fw-bold mt-2 mb-1">{{ $vacancy->title }}</h1>
                <p class="text-secondary mb-4">{{ $vacancy->company->company_name }} · {{ $vacancy->location }}</p>

                <div class="row g-4 mb-4">
                    <div class="col-sm-6">
                        <h2 class="h6 fw-bold">Jurusan</h2>
                        <p class="text-secondary mb-0">
                            {{ $vacancy->major_required === 'all' ? 'Semua jurusan' : $vacancy->major_required }}</p>
                    </div>
                    <div class="col-sm-6">
                        <h2 class="h6 fw-bold">Rentang Gaji</h2>
                        <p class="text-secondary mb-0">{{ $vacancy->salary_range ?: 'Tidak dicantumkan' }}</p>
                    </div>
                    <div class="col-sm-6">
                        <h2 class="h6 fw-bold">Batas Lamaran</h2>
                        <p class="text-secondary mb-0">{{ $vacancy->deadline_at?->format('d M Y') ?? 'Tidak ditentukan' }}
                        </p>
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

                <hr class="my-4">
                <h2 class="h5 fw-bold">Lamaran Saya</h2>

                @if ($application)
                    <p class="text-secondary">Status lamaran: <span
                            class="fw-semibold">{{ ucfirst($application->status) }}</span></p>
                    @if (in_array($application->status, ['submitted', 'reviewed', 'interviewing'], true))
                        <form id="withdraw-application-form" method="POST"
                            action="{{ route('jobs.applications.withdraw', $application) }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                        </form>
                        <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#confirmModal"
                            data-confirm-title="Batalkan lamaran?"
                            data-confirm-message="Lamaran yang dibatalkan tidak dapat dikirim ulang ke lowongan ini."
                            data-confirm-form="withdraw-application-form">
                            Batalkan Lamaran
                        </button>
                    @else
                        <p class="small text-secondary mb-0">Lamaran ini sudah berstatus akhir dan tidak dapat dibatalkan.</p>
                    @endif
                @elseif (!$hasCv)
                    <div class="alert alert-warning mb-0">
                        Simpan CV ATS terlebih dahulu sebelum melamar.
                        <a href="{{ route('resume.index') }}" class="alert-link">Buat CV</a>
                    </div>
                @elseif (!$canApply)
                    <p class="text-secondary mb-0">Lowongan ini tidak tersedia untuk jurusan Anda atau sudah tidak menerima
                        lamaran.</p>
                @else
                    <form method="POST" action="{{ route('jobs.applications.apply', $vacancy) }}">
                        @csrf
                        <div class="mb-3">
                            <label for="cover_letter" class="form-label fw-semibold">Surat Lamaran (opsional)</label>
                            <textarea id="cover_letter" name="cover_letter" rows="4" maxlength="3000"
                                class="form-control @error('cover_letter') is-invalid @enderror"
                                placeholder="Ceritakan singkat ketertarikan dan kualifikasi Anda.">{{ old('cover_letter') }}</textarea>
                            @error('cover_letter')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">Kirim Lamaran</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
@endsection