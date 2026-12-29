@extends('layouts.app')

@section('title', 'Review Pelamar — SkillBridge SMK')

@section('content')
    <div class="container py-5">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('company.jobs.index') }}">Lowongan Saya</a></li>
                <li class="breadcrumb-item"><a
                        href="{{ route('company.jobs.show', $application->jobVacancy) }}">{{ $application->jobVacancy->title }}</a>
                </li>
                <li class="breadcrumb-item"><a
                        href="{{ route('company.jobs.applicants.index', $application->jobVacancy) }}">Pelamar</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $application->user->name }}</li>
            </ol>
        </nav>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card shadow-sm mb-4">
                    <div class="card-body p-4">
                        <span class="badge bg-primary-subtle text-primary-emphasis">{{ $application->status }}</span>
                        <h1 class="h4 fw-bold mt-2 mb-1">{{ $application->user->name }}</h1>
                        <p class="text-secondary mb-3">{{ $application->user->email }} ·
                            {{ $application->user->studentProfile?->major ?? 'Jurusan belum tersedia' }}</p>
                        @if ($application->user->studentProfile?->school?->school_name)
                            <p class="small mb-2">Sekolah: {{ $application->user->studentProfile->school->school_name }}</p>
                        @endif
                        @if ($application->user->studentProfile?->bio)
                            <h2 class="h6 fw-bold mt-4">Tentang Siswa</h2>
                            <p class="text-secondary mb-0">{{ $application->user->studentProfile->bio }}</p>
                        @endif
                        <p class="small text-secondary mt-3 mb-0">Melamar pada
                            {{ $application->applied_at?->format('d M Y, H:i') }}</p>
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h2 class="h5 fw-bold mb-3">CV Pelamar</h2>
                        <p class="mb-1 fw-semibold">{{ $application->cv->full_name }}</p>
                        <p class="small text-secondary mb-1">{{ $application->cv->email }}</p>
                        @if ($application->cv->phone)
                            <p class="small text-secondary mb-1">{{ $application->cv->phone }}</p>
                        @endif
                        @if ($application->cv->address)
                            <p class="small text-secondary mb-3">{{ $application->cv->address }}</p>
                        @endif
                        @if ($application->cv->summary)
                            <h3 class="h6 fw-bold mt-4">Ringkasan</h3>
                            <p class="text-secondary">{{ $application->cv->summary }}</p>
                        @endif
                        @if ($application->cv->skills)
                            <h3 class="h6 fw-bold mt-4">Keahlian</h3>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach ($application->cv->skills as $skill)
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis">{{ $skill }}</span>
                                @endforeach
                            </div>
                        @endif
                        @foreach (['education' => 'Pendidikan', 'experience' => 'Pengalaman', 'projects' => 'Proyek'] as $field => $heading)
                            @if ($application->cv->$field)
                                <h3 class="h6 fw-bold mt-4">{{ $heading }}</h3>
                                @foreach ($application->cv->$field as $item)
                                    <div class="border-start border-3 ps-3 mb-3">
                                        @foreach ($item as $label => $value)
                                            @if ($value)
                                                <p class="small mb-1">{{ $value }}</p>
                                            @endif
                                        @endforeach
                                    </div>
                                @endforeach
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h2 class="h5 fw-bold mb-3">Surat Lamaran</h2>
                        <p class="text-secondary mb-0">
                            {{ $application->cover_letter ?: 'Siswa tidak menyertakan surat lamaran.' }}</p>
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h2 class="h5 fw-bold mb-3">Review Lamaran</h2>
                        @if ($nextStatuses)
                            <form method="POST" action="{{ route('company.applications.update', $application) }}">
                                @csrf
                                @method('PATCH')
                                <div class="mb-3">
                                    <label for="status" class="form-label fw-semibold">Status berikutnya</label>
                                    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror"
                                        required>
                                        @foreach ($nextStatuses as $status)
                                            <option value="{{ $status }}">{{ $status }}</option>
                                        @endforeach
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="reviewer_notes" class="form-label fw-semibold">Catatan (opsional)</label>
                                    <textarea id="reviewer_notes" name="reviewer_notes" rows="4" maxlength="3000"
                                        class="form-control @error('reviewer_notes') is-invalid @enderror">{{ old('reviewer_notes', $application->reviewer_notes) }}</textarea>
                                    @error('reviewer_notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <button type="submit" class="btn btn-primary">Simpan Review</button>
                            </form>
                        @else
                            <p class="text-secondary mb-0">Lamaran ini sudah berstatus akhir dan tidak dapat diperbarui.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection