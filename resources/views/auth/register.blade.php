@extends('layouts.app')

@section('title', 'Daftar Akun — SkillBridge SMK')

@section('content')
<div class="max-w-lg mx-auto px-4 py-12">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xl p-8 space-y-6">
        <div class="text-center space-y-2">
            <h1 class="text-2xl font-black text-slate-900">Buat Akun SkillBridge SMK</h1>
            <p class="text-xs text-slate-500">Pilih peran Anda dan mulai perjalanan kesiapan kerja.</p>
        </div>

        <form action="{{ route('register.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="role" class="block text-xs font-bold text-slate-700 mb-1.5">Peran Akun</label>
                <select
                    id="role"
                    name="role"
                    required
                    class="w-full px-4 py-3 rounded-2xl border border-slate-200 text-sm bg-white focus:border-blue-600 outline-none"
                >
                    <option value="student" @selected(old('role', 'student') === 'student')>Siswa SMK</option>
                    <option value="school" @selected(old('role') === 'school')>Sekolah (SMK)</option>
                    <option value="company" @selected(old('role') === 'company')>Perusahaan / Industri</option>
                </select>
                @error('role')
                    <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="name" class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap / Instansi</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name') }}"
                    required
                    placeholder="Contoh: Budi Santoso"
                    class="w-full px-4 py-3 rounded-2xl border border-slate-200 text-sm focus:border-blue-600 outline-none"
                >
                @error('name')
                    <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="username" class="block text-xs font-bold text-slate-700 mb-1.5">Username (Unik)</label>
                <input
                    id="username"
                    name="username"
                    type="text"
                    value="{{ old('username') }}"
                    required
                    placeholder="budi_santoso"
                    class="w-full px-4 py-3 rounded-2xl border border-slate-200 text-sm focus:border-blue-600 outline-none"
                >
                @error('username')
                    <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">Email (Unik)</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    placeholder="budi@smk.sch.id"
                    class="w-full px-4 py-3 rounded-2xl border border-slate-200 text-sm focus:border-blue-600 outline-none"
                >
                @error('email')
                    <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-xs font-bold text-slate-700 mb-1.5">Kata Sandi</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        placeholder="Min. 8 karakter"
                        class="w-full px-4 py-3 rounded-2xl border border-slate-200 text-sm focus:border-blue-600 outline-none"
                    >
                    @error('password')
                        <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-slate-700 mb-1.5">Konfirmasi Sandi</label>
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        required
                        placeholder="Ulangi kata sandi"
                        class="w-full px-4 py-3 rounded-2xl border border-slate-200 text-sm focus:border-blue-600 outline-none"
                    >
                </div>
            </div>

            <button type="submit" class="w-full py-3.5 rounded-2xl bg-gradient-to-r from-blue-600 to-emerald-500 hover:opacity-95 text-white font-extrabold text-sm transition-all cursor-pointer">
                Daftar Akun
            </button>
        </form>

        <p class="text-center text-xs text-slate-500">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-bold text-blue-600 hover:underline">Masuk di sini</a>
        </p>
    </div>
</div>
@endsection
