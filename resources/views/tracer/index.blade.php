@extends('layouts.app')

@section('title', 'Tracer Study Alumni — SkillBridge SMK')

@section('content')
<div class="container py-5">
    <div class="card shadow-sm mb-4">
        <div class="card-body p-4 p-md-5">
            <span class="badge bg-primary-subtle text-primary-emphasis text-uppercase">Tracer Study Alumni</span>
            <h1 class="h3 fw-bold mt-2 mb-1">Bagikan Perjalanan Setelah Lulus</h1>
            <p class="text-secondary mb-0">Informasi Anda membantu sekolah memahami perkembangan karier alumni.</p>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body p-4">
            <h2 class="h5 fw-bold mb-3">Form Tracer Study</h2>

            @if (! $profile?->school_id)
                <div class="alert alert-warning mb-0">
                    Profil Anda belum terhubung dengan sekolah. Lengkapi profil terlebih dahulu agar tracer study dapat dikirim.
                    <a href="{{ route('profile.edit') }}" class="alert-link">Lengkapi profil</a>
                </div>
            @else
                <form method="POST" action="{{ route('tracer.store') }}">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="full_name" class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" id="full_name" name="full_name"
                                   value="{{ old('full_name', $latestStudy?->full_name ?? auth()->user()->name) }}"
                                   class="form-control @error('full_name') is-invalid @enderror" maxlength="255" required>
                            @error('full_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3">
                            <label for="major" class="form-label fw-semibold">Jurusan</label>
                            <input type="text" id="major" value="{{ $profile->major }}" class="form-control" readonly>
                        </div>
                        <div class="col-md-3">
                            <label for="graduation_year" class="form-label fw-semibold">Tahun Kelulusan</label>
                            <input type="number" id="graduation_year" name="graduation_year"
                                   value="{{ old('graduation_year', $latestStudy?->graduation_year) }}"
                                   min="1900" max="{{ now()->year }}"
                                   class="form-control @error('graduation_year') is-invalid @enderror" required>
                            @error('graduation_year')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="employment_status" class="form-label fw-semibold">Status Saat Ini</label>
                            <select id="employment_status" name="employment_status"
                                    class="form-select @error('employment_status') is-invalid @enderror" required>
                                <option value="">Pilih status</option>
                                @foreach ([
                                    'employed' => 'Bekerja',
                                    'seeking' => 'Mencari kerja',
                                    'continuing_education' => 'Melanjutkan pendidikan',
                                    'entrepreneur' => 'Wirausaha',
                                ] as $status => $label)
                                    <option value="{{ $status }}" @selected(old('employment_status', $latestStudy?->employment_status) === $status)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('employment_status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="company_name" class="form-label fw-semibold">Perusahaan atau Institusi (opsional)</label>
                            <input type="text" id="company_name" name="company_name"
                                   value="{{ old('company_name', $latestStudy?->company_name) }}"
                                   class="form-control @error('company_name') is-invalid @enderror" maxlength="255">
                            @error('company_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="role" class="form-label fw-semibold">Jabatan atau Program Studi (opsional)</label>
                            <input type="text" id="role" name="role" value="{{ old('role', $latestStudy?->role) }}"
                                   class="form-control @error('role') is-invalid @enderror" maxlength="255">
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="monthly_salary" class="form-label fw-semibold">Penghasilan Bulanan (opsional)</label>
                            <input type="number" id="monthly_salary" name="monthly_salary"
                                   value="{{ old('monthly_salary', $latestStudy?->monthly_salary) }}" min="0"
                                   class="form-control @error('monthly_salary') is-invalid @enderror">
                            @error('monthly_salary')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <label for="feedback_for_school" class="form-label fw-semibold">Masukan untuk Sekolah (opsional)</label>
                            <textarea id="feedback_for_school" name="feedback_for_school" rows="4" maxlength="5000"
                                      class="form-control @error('feedback_for_school') is-invalid @enderror">{{ old('feedback_for_school', $latestStudy?->feedback_for_school) }}</textarea>
                            @error('feedback_for_school')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary mt-4">Simpan Tracer Study</button>
                </form>
            @endif
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h2 class="h5 fw-bold mb-3">Riwayat Pengisian</h2>
            @if ($tracerStudies->isEmpty())
                <p class="text-secondary mb-0">Anda belum mengirim tracer study.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Tahun Lulus</th>
                                <th scope="col">Status</th>
                                <th scope="col">Perusahaan/Institusi</th>
                                <th scope="col">Dikirim</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tracerStudies as $study)
                                <tr>
                                    <td>{{ $study->graduation_year }}</td>
                                    <td>{{ $statusLabels[$study->employment_status] }}</td>
                                    <td>{{ $study->company_name ?: '—' }}</td>
                                    <td>{{ $study->submitted_at?->format('d M Y') }}</td>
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
