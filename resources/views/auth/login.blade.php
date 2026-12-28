@extends('layouts.app')

@section('title', 'Masuk — SkillBridge SMK')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-5 col-xl-4">
            <div class="card shadow">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <h1 class="h4 fw-bold">Masuk ke SkillBridge SMK</h1>
                        <p class="small text-secondary mb-0">Gunakan email dan kata sandi akun Anda.</p>
                    </div>

                    <form action="{{ route('login.attempt') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Email</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                                   placeholder="nama@sekolah.sch.id"
                                   class="form-control @error('email') is-invalid @enderror">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">Kata Sandi</label>
                            <input id="password" name="password" type="password" required
                                   placeholder="••••••••"
                                   class="form-control @error('password') is-invalid @enderror">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label" for="remember">Ingat saya</label>
                        </div>

                        <button type="submit" class="btn btn-dark w-100">Masuk</button>
                    </form>

                    <p class="text-center small text-secondary mt-4 mb-0">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="fw-semibold">Daftar sekarang</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
