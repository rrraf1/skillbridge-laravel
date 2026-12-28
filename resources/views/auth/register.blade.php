@extends('layouts.app')

@section('title', 'Daftar Akun — SkillBridge SMK')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-6">
            <div class="card shadow">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <h1 class="h4 fw-bold">Buat Akun SkillBridge SMK</h1>
                        <p class="small text-secondary mb-0">Pilih peran Anda dan mulai perjalanan kesiapan kerja.</p>
                    </div>

                    <form action="{{ route('register.store') }}" method="POST" class="row g-3">
                        @csrf

                        <div class="col-12">
                            <label for="role" class="form-label fw-semibold">Peran Akun</label>
                            <select id="role" name="role" required class="form-select @error('role') is-invalid @enderror">
                                <option value="student" @selected(old('role', 'student') === 'student')>Siswa SMK</option>
                                <option value="school" @selected(old('role') === 'school')>Sekolah (SMK)</option>
                                <option value="company" @selected(old('role') === 'company')>Perusahaan / Industri</option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="name" class="form-label fw-semibold">Nama Lengkap / Instansi</label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" required
                                   placeholder="Contoh: Budi Santoso"
                                   class="form-control @error('name') is-invalid @enderror">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="username" class="form-label fw-semibold">Username (Unik)</label>
                            <input id="username" name="username" type="text" value="{{ old('username') }}" required
                                   placeholder="budi_santoso"
                                   class="form-control @error('username') is-invalid @enderror">
                            @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="email" class="form-label fw-semibold">Email (Unik)</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required
                                   placeholder="budi@smk.sch.id"
                                   class="form-control @error('email') is-invalid @enderror">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-sm-6">
                            <label for="password" class="form-label fw-semibold">Kata Sandi</label>
                            <input id="password" name="password" type="password" required
                                   placeholder="Min. 8 karakter"
                                   class="form-control @error('password') is-invalid @enderror">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-sm-6">
                            <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Sandi</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" required
                                   placeholder="Ulangi kata sandi" class="form-control">
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-primary w-100">Daftar Akun</button>
                        </div>
                    </form>

                    <p class="text-center small text-secondary mt-4 mb-0">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="fw-semibold">Masuk di sini</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
