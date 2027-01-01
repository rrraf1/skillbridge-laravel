@extends('layouts.app')

@section('title', 'Kelola Profil')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h1 class="h3 fw-bold mb-1">Kelola Profil</h1>
            <div class="card shadow-sm">
                <div class="card-body p-4">

                    {{-- Identitas & avatar --}}
                    <div class="d-flex align-items-center gap-3 mb-4">
                        @if ($user->avatar_path)
                            <img src="{{ asset('storage/' . $user->avatar_path) }}" alt="Avatar" width="64" height="64"
                                 class="rounded-circle object-fit-cover border">
                        @else
                            <span class="badge rounded-3 text-bg-secondary fs-3 px-3 py-2">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                        @endif

                        <div>
                            <p class="fw-semibold mb-0">{{ $user->name }}</p>
                            <p class="small text-secondary mb-1">{{ $user->email }} · &#64;{{ $user->username }}</p>
                            @if ($user->avatar_path)
                                <form id="avatar-delete-form" action="{{ route('profile.avatar.destroy') }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-link btn-sm text-danger p-0"
                                            data-bs-toggle="modal" data-bs-target="#confirmModal"
                                            data-confirm-title="Hapus foto profil?"
                                            data-confirm-message="Foto profil Anda akan dihapus permanen."
                                            data-confirm-form="avatar-delete-form">
                                        Hapus foto profil
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>

                    @if ($user->hasRole('student'))
                        @php $profile = $user->studentProfile; $saveLabel = 'Siswa'; @endphp
                        <form id="profile-form" action="{{ route('profile.student.update') }}" method="POST" enctype="multipart/form-data" class="row g-3">
                            @csrf
                            @method('PUT')

                            <div class="col-12">
                                <label class="form-label fw-semibold">Nama Lengkap</label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Sekolah</label>
                                <select name="school_id" class="form-select">
                                    <option value="">-- Pilih Sekolah --</option>
                                    @foreach ($schools as $school)
                                        <option value="{{ $school->id }}" @selected(old('school_id', $profile?->school_id) == $school->id)>
                                            {{ $school->school_name }} ({{ $school->city }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Jurusan</label>
                                <select name="major" class="form-select" required>
                                    <option value="RPL" @selected(old('major', $profile?->major) === 'RPL')>RPL</option>
                                    <option value="TKJ" @selected(old('major', $profile?->major) === 'TKJ')>TKJ</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Provinsi</label>
                                <input type="text" name="province" value="{{ old('province', $profile?->province) }}" class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Kota/Kabupaten</label>
                                <input type="text" name="city" value="{{ old('city', $profile?->city) }}" class="form-control" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Keahlian (pisahkan dengan koma)</label>
                                <input type="text" name="skills_text" value="{{ old('skills_text', implode(', ', $profile?->skills ?? [])) }}"
                                       class="form-control" placeholder="PHP, Laravel, MySQL">
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Status</label>
                                <select name="employment_status" class="form-select" required>
                                    @foreach (['student' => 'Pelajar Aktif', 'seeking' => 'Mencari Kerja', 'employed' => 'Bekerja', 'continuing_education' => 'Kuliah', 'entrepreneur' => 'Wirausaha'] as $val => $label)
                                        <option value="{{ $val }}" @selected(old('employment_status', $profile?->employment_status) === $val)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Bio Singkat</label>
                                <textarea name="bio" rows="3" class="form-control">{{ old('bio', $profile?->bio) }}</textarea>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Foto Profil (JPG/PNG/WEBP, maks 2MB)</label>
                                <input type="file" name="avatar" accept="image/*" class="form-control">
                            </div>

                        </form>

                    @elseif ($user->hasRole('school'))
                        @php $profile = $user->schoolProfile; $saveLabel = 'Sekolah'; @endphp
                        <form id="profile-form" action="{{ route('profile.school.update') }}" method="POST" enctype="multipart/form-data" class="row g-3">
                            @csrf
                            @method('PUT')

                            <div class="col-12">
                                <label class="form-label fw-semibold">Nama Pengelola</label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nama Sekolah (Unik)</label>
                                <input type="text" name="school_name" value="{{ old('school_name', $profile?->school_name) }}" class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">NPSN</label>
                                <input type="text" name="npsn" value="{{ old('npsn', $profile?->npsn) }}" class="form-control">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Provinsi</label>
                                <input type="text" name="province" value="{{ old('province', $profile?->province) }}" class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Kota/Kabupaten</label>
                                <input type="text" name="city" value="{{ old('city', $profile?->city) }}" class="form-control" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Alamat</label>
                                <textarea name="address" rows="2" class="form-control">{{ old('address', $profile?->address) }}</textarea>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Nomor Telepon</label>
                                <input type="text" name="phone" value="{{ old('phone', $profile?->phone) }}" class="form-control">
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Logo Sekolah (JPG/PNG/WEBP, maks 2MB)</label>
                                <input type="file" name="avatar" accept="image/*" class="form-control">
                            </div>

                        </form>

                    @elseif ($user->hasRole('company'))
                        @php $profile = $user->companyProfile; $saveLabel = 'Perusahaan'; @endphp
                        <form id="profile-form" action="{{ route('profile.company.update') }}" method="POST" enctype="multipart/form-data" class="row g-3">
                            @csrf
                            @method('PUT')

                            <div class="col-12">
                                <label class="form-label fw-semibold">Nama PIC</label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nama Perusahaan</label>
                                <input type="text" name="company_name" value="{{ old('company_name', $profile?->company_name) }}" class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Industri</label>
                                <input type="text" name="industry" value="{{ old('industry', $profile?->industry) }}" class="form-control" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Provinsi</label>
                                <input type="text" name="province" value="{{ old('province', $profile?->province) }}" class="form-control">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Kota</label>
                                <input type="text" name="city" value="{{ old('city', $profile?->city) }}" class="form-control">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Lokasi Tampil</label>
                                <input type="text" name="location" value="{{ old('location', $profile?->location) }}" class="form-control" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Website</label>
                                <input type="url" name="website" value="{{ old('website', $profile?->website) }}" class="form-control" placeholder="https://...">
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Deskripsi Perusahaan</label>
                                <textarea name="description" rows="3" class="form-control">{{ old('description', $profile?->description) }}</textarea>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Logo Perusahaan (JPG/PNG/WEBP, maks 2MB)</label>
                                <input type="file" name="avatar" accept="image/*" class="form-control">
                            </div>

                        </form>

                    @else
                        <p class="text-secondary mb-0">Akun Administrator tidak memerlukan profil tambahan. Kelola pengguna, peran, dan data platform melalui Dashboard Admin.</p>
                    @endif

                    @isset($saveLabel)
                        <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between border-top pt-3 mt-2">
                            <button type="submit" form="profile-form" class="btn btn-primary">Simpan Profil {{ $saveLabel }}</button>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-danger">Keluar</button>
                            </form>
                        </div>
                    @else
                        <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between border-top pt-3 mt-4">
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary">Buka Dashboard Admin</a>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-danger">Keluar</button>
                            </form>
                        </div>
                    @endisset
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
