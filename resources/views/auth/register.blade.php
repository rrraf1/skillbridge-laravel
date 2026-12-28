@extends('layouts.app')

@section('title', 'Daftar Akun - SkillBridge SMK')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-9 col-lg-7">
            <div class="border rounded p-4 p-md-5 bg-white">
                <h1 class="h3 fw-bold mb-2">Buat akun SkillBridge</h1>
                <p class="text-secondary mb-4">Pilih peran dan lengkapi data akun.</p>
                <form action="{{ route('register.store') }}" method="POST">
                    @csrf
                    <div class="mb-3"><label for="role" class="form-label">Peran akun</label><select id="role" name="role" class="form-select" required><option value="student" @selected(old('role', 'student') === 'student')>Siswa SMK</option><option value="school" @selected(old('role') === 'school')>Sekolah (SMK)</option><option value="company" @selected(old('role') === 'company')>Perusahaan / Industri</option></select>@error('role')<div class="form-text text-danger">{{ $message }}</div>@enderror</div>
                    <div class="mb-3"><label for="name" class="form-label">Nama lengkap / instansi</label><input id="name" name="name" value="{{ old('name') }}" class="form-control" required>@error('name')<div class="form-text text-danger">{{ $message }}</div>@enderror</div>
                    <div class="mb-3"><label for="username" class="form-label">Username</label><input id="username" name="username" value="{{ old('username') }}" class="form-control" required>@error('username')<div class="form-text text-danger">{{ $message }}</div>@enderror</div>
                    <div class="mb-3"><label for="email" class="form-label">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" class="form-control" required autocomplete="email">@error('email')<div class="form-text text-danger">{{ $message }}</div>@enderror</div>
                    <div class="row">
                        <div class="col-md-6 mb-3"><label for="password" class="form-label">Kata sandi</label><input id="password" name="password" type="password" class="form-control" required>@error('password')<div class="form-text text-danger">{{ $message }}</div>@enderror</div>
                        <div class="col-md-6 mb-3"><label for="password_confirmation" class="form-label">Konfirmasi kata sandi</label><input id="password_confirmation" name="password_confirmation" type="password" class="form-control" required></div>
                    </div>
                    <button type="submit" class="btn btn-dark w-100">Daftar akun</button>
                </form>
                <p class="text-secondary text-center mt-4 mb-0">Sudah punya akun? <a class="link-dark" href="{{ route('login') }}">Masuk</a></p>
            </div>
        </div>
    </div>
</div>
@endsection
