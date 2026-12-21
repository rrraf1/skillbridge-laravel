@extends('layouts.app')

@section('title', 'Masuk - SkillBridge SMK')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <div class="border rounded p-4 p-md-5 bg-white">
                <h1 class="h3 fw-bold mb-2">Masuk</h1>
                <p class="text-secondary mb-4">Gunakan email dan kata sandi akun Anda.</p>
                <form action="{{ route('login.attempt') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" class="form-control" required autofocus autocomplete="email">
                        @error('email')<div class="form-text text-danger">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Kata Sandi</label>
                        <input id="password" name="password" type="password" class="form-control" required autocomplete="current-password">
                        @error('password')<div class="form-text text-danger">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-check mb-3">
                        <input type="checkbox" name="remember" id="remember" class="form-check-input">
                        <label for="remember" class="form-check-label">Ingat saya</label>
                    </div>
                    <button type="submit" class="btn btn-dark w-100">Masuk</button>
                </form>
                <p class="text-secondary text-center mt-4 mb-0">Belum punya akun? <a class="link-dark" href="{{ route('register') }}">Daftar sekarang</a></p>
            </div>
        </div>
    </div>
</div>
@endsection
