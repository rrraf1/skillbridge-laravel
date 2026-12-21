@extends('layouts.app')

@section('title', 'Kelola Profil')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center"><div class="col-lg-9">
        <h1 class="h2 fw-bold">Kelola profil</h1>
        <p class="text-secondary">Peran akun: {{ strtoupper($user->role) }}</p>
        @if ($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <div class="border rounded p-4 bg-white mb-4">
            <div class="d-flex align-items-center gap-3">
                @if ($user->avatar_path)<img src="{{ asset('storage/' . $user->avatar_path) }}" alt="Avatar" class="rounded-circle border object-fit-cover" width="64" height="64">@else<div class="rounded-circle border bg-light d-inline-flex align-items-center justify-content-center fw-bold p-3">{{ strtoupper(substr($user->name, 0, 1)) }}</div>@endif
                <div><div class="fw-semibold">{{ $user->name }}</div><div class="text-secondary small">{{ $user->email }} | &#64;{{ $user->username }}</div>
                    @if ($user->avatar_path)<form action="{{ route('profile.avatar.destroy') }}" method="POST" class="mt-1">@csrf @method('DELETE')<button type="submit" class="btn btn-link btn-sm text-danger p-0">Hapus foto profil</button></form>@endif
                </div>
            </div>
        </div>

        @if ($user->hasRole('student'))
            @php $profile = $user->studentProfile; @endphp
            <form action="{{ route('profile.student.update') }}" method="POST" enctype="multipart/form-data" class="border rounded p-4 bg-white">
                @csrf @method('PUT')
                <div class="mb-3"><label class="form-label">Nama lengkap</label><input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required></div>
                <div class="row"><div class="col-md-6 mb-3"><label class="form-label">Sekolah</label><select name="school_id" class="form-select"><option value="">-- Pilih sekolah --</option>@foreach ($schools as $school)<option value="{{ $school->id }}" @selected(old('school_id', $profile?->school_id) == $school->id)>{{ $school->school_name }} ({{ $school->city }})</option>@endforeach</select></div><div class="col-md-6 mb-3"><label class="form-label">Jurusan</label><select name="major" class="form-select" required><option value="RPL" @selected(old('major', $profile?->major) === 'RPL')>RPL</option><option value="TKJ" @selected(old('major', $profile?->major) === 'TKJ')>TKJ</option></select></div></div>
                <div class="row"><div class="col-md-6 mb-3"><label class="form-label">Provinsi</label><input name="province" value="{{ old('province', $profile?->province) }}" class="form-control" required></div><div class="col-md-6 mb-3"><label class="form-label">Kota/Kabupaten</label><input name="city" value="{{ old('city', $profile?->city) }}" class="form-control" required></div></div>
                <div class="mb-3"><label class="form-label">Keahlian (pisahkan dengan koma)</label><input name="skills_text" value="{{ old('skills_text', implode(', ', $profile?->skills ?? [])) }}" class="form-control" placeholder="PHP, Laravel, MySQL"></div>
                <div class="mb-3"><label class="form-label">Status</label><select name="employment_status" class="form-select" required>@foreach (['student' => 'Pelajar Aktif', 'seeking' => 'Mencari Kerja', 'employed' => 'Bekerja', 'continuing_education' => 'Kuliah', 'entrepreneur' => 'Wirausaha'] as $val => $label)<option value="{{ $val }}" @selected(old('employment_status', $profile?->employment_status) === $val)>{{ $label }}</option>@endforeach</select></div>
                <div class="mb-3"><label class="form-label">Bio singkat</label><textarea name="bio" rows="3" class="form-control">{{ old('bio', $profile?->bio) }}</textarea></div>
                <div class="mb-3"><label class="form-label">Foto profil (JPG/PNG/WEBP, maks 2MB)</label><input type="file" name="avatar" accept="image/*" class="form-control"></div>
                <button type="submit" class="btn btn-dark">Simpan profil siswa</button>
            </form>
        @elseif ($user->hasRole('school'))
            @php $profile = $user->schoolProfile; @endphp
            <form action="{{ route('profile.school.update') }}" method="POST" enctype="multipart/form-data" class="border rounded p-4 bg-white">
                @csrf @method('PUT')
                <div class="mb-3"><label class="form-label">Nama pengelola</label><input name="name" value="{{ old('name', $user->name) }}" class="form-control" required></div>
                <div class="row"><div class="col-md-6 mb-3"><label class="form-label">Nama sekolah</label><input name="school_name" value="{{ old('school_name', $profile?->school_name) }}" class="form-control" required></div><div class="col-md-6 mb-3"><label class="form-label">NPSN</label><input name="npsn" value="{{ old('npsn', $profile?->npsn) }}" class="form-control"></div></div>
                <div class="row"><div class="col-md-6 mb-3"><label class="form-label">Provinsi</label><input name="province" value="{{ old('province', $profile?->province) }}" class="form-control" required></div><div class="col-md-6 mb-3"><label class="form-label">Kota/Kabupaten</label><input name="city" value="{{ old('city', $profile?->city) }}" class="form-control" required></div></div>
                <div class="mb-3"><label class="form-label">Alamat</label><textarea name="address" rows="2" class="form-control">{{ old('address', $profile?->address) }}</textarea></div>
                <div class="mb-3"><label class="form-label">Nomor telepon</label><input name="phone" value="{{ old('phone', $profile?->phone) }}" class="form-control"></div>
                <div class="mb-3"><label class="form-label">Logo sekolah (JPG/PNG/WEBP, maks 2MB)</label><input type="file" name="avatar" accept="image/*" class="form-control"></div>
                <button type="submit" class="btn btn-dark">Simpan profil sekolah</button>
            </form>
        @elseif ($user->hasRole('company'))
            @php $profile = $user->companyProfile; @endphp
            <form action="{{ route('profile.company.update') }}" method="POST" enctype="multipart/form-data" class="border rounded p-4 bg-white">
                @csrf @method('PUT')
                <div class="mb-3"><label class="form-label">Nama PIC</label><input name="name" value="{{ old('name', $user->name) }}" class="form-control" required></div>
                <div class="row"><div class="col-md-6 mb-3"><label class="form-label">Nama perusahaan</label><input name="company_name" value="{{ old('company_name', $profile?->company_name) }}" class="form-control" required></div><div class="col-md-6 mb-3"><label class="form-label">Industri</label><input name="industry" value="{{ old('industry', $profile?->industry) }}" class="form-control" required></div></div>
                <div class="row"><div class="col-md-4 mb-3"><label class="form-label">Provinsi</label><input name="province" value="{{ old('province', $profile?->province) }}" class="form-control"></div><div class="col-md-4 mb-3"><label class="form-label">Kota</label><input name="city" value="{{ old('city', $profile?->city) }}" class="form-control"></div><div class="col-md-4 mb-3"><label class="form-label">Lokasi tampil</label><input name="location" value="{{ old('location', $profile?->location) }}" class="form-control" required></div></div>
                <div class="mb-3"><label class="form-label">Website</label><input type="url" name="website" value="{{ old('website', $profile?->website) }}" class="form-control" placeholder="https://..."></div>
                <div class="mb-3"><label class="form-label">Deskripsi perusahaan</label><textarea name="description" rows="3" class="form-control">{{ old('description', $profile?->description) }}</textarea></div>
                <div class="mb-3"><label class="form-label">Logo perusahaan (JPG/PNG/WEBP, maks 2MB)</label><input type="file" name="avatar" accept="image/*" class="form-control"></div>
                <button type="submit" class="btn btn-dark">Simpan profil perusahaan</button>
            </form>
        @else
            <p class="text-secondary">Akun administrator tidak memerlukan profil tambahan. Dashboard admin akan tersedia pada Phase 5.</p>
        @endif
    </div></div>
</div>
@endsection
