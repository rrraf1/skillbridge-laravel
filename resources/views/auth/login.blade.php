@extends('layouts.app')

@section('title', 'Masuk — SkillBridge SMK')

@section('content')
<div class="max-w-md mx-auto px-4 py-14">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xl p-8 space-y-6">
        <div class="text-center space-y-2">
            <h1 class="text-2xl font-black text-slate-900">Masuk ke SkillBridge SMK</h1>
            <p class="text-xs text-slate-500">Gunakan email dan kata sandi akun Anda.</p>
        </div>

        <form action="{{ route('login.attempt') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">Email</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    placeholder="nama@sekolah.sch.id"
                    class="w-full px-4 py-3 rounded-2xl border border-slate-200 text-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-600/10 outline-none"
                >
                @error('email')
                    <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-xs font-bold text-slate-700 mb-1.5">Kata Sandi</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    placeholder="••••••••"
                    class="w-full px-4 py-3 rounded-2xl border border-slate-200 text-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-600/10 outline-none"
                >
                @error('password')
                    <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="inline-flex items-center gap-2 font-medium text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-blue-600">
                    Ingat saya
                </label>
            </div>

            <button type="submit" class="w-full py-3.5 rounded-2xl bg-slate-900 hover:bg-slate-800 text-white font-extrabold text-sm transition-all cursor-pointer">
                Masuk
            </button>
        </form>

        <p class="text-center text-xs text-slate-500">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-bold text-blue-600 hover:underline">Daftar sekarang</a>
        </p>
    </div>
</div>
@endsection
