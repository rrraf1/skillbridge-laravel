@extends('layouts.app')

@section('title', 'Kelola Profil')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-slate-900 mb-2">Kelola Profil</h1>
    <p class="text-slate-600 mb-6">Role akun: <span class="font-semibold uppercase">{{ $user->role }}</span></p>

    @if ($errors->any())
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm space-y-6">
        <div class="flex items-center gap-4">
            @if ($user->avatar_path)
                <img src="{{ asset('storage/' . $user->avatar_path) }}" alt="Avatar" class="w-16 h-16 rounded-full object-cover border border-slate-200">
            @else
                <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 font-bold text-lg">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
            @endif
            <div>
                <p class="font-medium text-slate-900">{{ $user->name }}</p>
                <p class="text-sm text-slate-500">{{ $user->email }} · &#64;{{ $user->username }}</p>
                @if ($user->avatar_path)
                    <form action="{{ route('profile.avatar.destroy') }}" method="POST" class="mt-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs text-red-600 hover:underline">Hapus foto profil</button>
                    </form>
                @endif
            </div>
        </div>

        @if ($user->hasRole('student'))
            @php $profile = $user->studentProfile; @endphp
            <form action="{{ route('profile.student.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-medium mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2" required>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Sekolah</label>
                        <select name="school_id" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                            <option value="">-- Pilih Sekolah --</option>
                            @foreach ($schools as $school)
                                <option value="{{ $school->id }}" @selected(old('school_id', $profile?->school_id) == $school->id)>
                                    {{ $school->school_name }} ({{ $school->city }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Jurusan</label>
                        <select name="major" class="w-full rounded-lg border border-slate-300 px-3 py-2" required>
                            <option value="RPL" @selected(old('major', $profile?->major) === 'RPL')>RPL</option>
                            <option value="TKJ" @selected(old('major', $profile?->major) === 'TKJ')>TKJ</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Provinsi</label>
                        <input type="text" name="province" value="{{ old('province', $profile?->province) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Kota/Kabupaten</label>
                        <input type="text" name="city" value="{{ old('city', $profile?->city) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2" required>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Keahlian (pisahkan dengan koma)</label>
                    <input type="text" name="skills_text" value="{{ old('skills_text', implode(', ', $profile?->skills ?? [])) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2" placeholder="PHP, Laravel, MySQL">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Status</label>
                    <select name="employment_status" class="w-full rounded-lg border border-slate-300 px-3 py-2" required>
                        @foreach (['student' => 'Pelajar Aktif', 'seeking' => 'Mencari Kerja', 'employed' => 'Bekerja', 'continuing_education' => 'Kuliah', 'entrepreneur' => 'Wirausaha'] as $val => $label)
                            <option value="{{ $val }}" @selected(old('employment_status', $profile?->employment_status) === $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Bio Singkat</label>
                    <textarea name="bio" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('bio', $profile?->bio) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Foto Profil (JPG/PNG/WEBP, maks 2MB)</label>
                    <input type="file" name="avatar" accept="image/*" class="w-full text-sm">
                </div>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700">Simpan Profil Siswa</button>
            </form>
        @elseif ($user->hasRole('school'))
            @php $profile = $user->schoolProfile; @endphp
            <form action="{{ route('profile.school.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-medium mb-1">Nama Pengelola</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2" required>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Nama Sekolah (Unik)</label>
                        <input type="text" name="school_name" value="{{ old('school_name', $profile?->school_name) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">NPSN</label>
                        <input type="text" name="npsn" value="{{ old('npsn', $profile?->npsn) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Provinsi</label>
                        <input type="text" name="province" value="{{ old('province', $profile?->province) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Kota/Kabupaten</label>
                        <input type="text" name="city" value="{{ old('city', $profile?->city) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2" required>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Alamat</label>
                    <textarea name="address" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('address', $profile?->address) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Nomor Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone', $profile?->phone) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Logo Sekolah (JPG/PNG/WEBP, maks 2MB)</label>
                    <input type="file" name="avatar" accept="image/*" class="w-full text-sm">
                </div>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700">Simpan Profil Sekolah</button>
            </form>
        @elseif ($user->hasRole('company'))
            @php $profile = $user->companyProfile; @endphp
            <form action="{{ route('profile.company.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-medium mb-1">Nama PIC</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2" required>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Nama Perusahaan</label>
                        <input type="text" name="company_name" value="{{ old('company_name', $profile?->company_name) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Industri</label>
                        <input type="text" name="industry" value="{{ old('industry', $profile?->industry) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2" required>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Provinsi</label>
                        <input type="text" name="province" value="{{ old('province', $profile?->province) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Kota</label>
                        <input type="text" name="city" value="{{ old('city', $profile?->city) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Lokasi Tampil</label>
                        <input type="text" name="location" value="{{ old('location', $profile?->location) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2" required>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Website</label>
                    <input type="url" name="website" value="{{ old('website', $profile?->website) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2" placeholder="https://...">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Deskripsi Perusahaan</label>
                    <textarea name="description" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('description', $profile?->description) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Logo Perusahaan (JPG/PNG/WEBP, maks 2MB)</label>
                    <input type="file" name="avatar" accept="image/*" class="w-full text-sm">
                </div>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700">Simpan Profil Perusahaan</button>
            </form>
        @else
            <p class="text-sm text-slate-600">Akun Administrator tidak memerlukan profil tambahan. Dashboard Admin akan tersedia pada Phase 5.</p>
        @endif
    </div>
</div>
@endsection