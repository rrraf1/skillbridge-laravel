@extends('layouts.app')

@section('title', 'SkillBridge SMK — Jembatan Kompetensi Siswa SMK Menuju Industri')

@section('content')
<div class="relative overflow-hidden">
    {{-- Hero Section --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 pt-16 pb-20 lg:pt-24 lg:pb-28">
        <div class="text-center max-w-3xl mx-auto space-y-6">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-blue-50 border border-blue-200 text-blue-700 text-xs font-extrabold tracking-wide uppercase">
                Platform Persiapan Karir Siswa SMK (RPL & TKJ)
            </span>

            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight text-slate-900 leading-tight">
                Ukur Kesiapan Kerja, Tutup <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-emerald-500">Skill Gap</span>, dan Raih Karir Impian.
            </h1>

            <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl mx-auto">
                Satu ekosistem terpadu untuk siswa SMK, sekolah, dan perusahaan mitra: mulai dari asesmen kompetensi, akademi belajar gamifikasi, simulasi wawancara, portofolio, CV ATS-friendly, hingga bursa kerja dan tracer study alumni.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-4">
                <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="w-full sm:w-auto px-8 py-4 rounded-2xl bg-gradient-to-r from-blue-600 to-emerald-500 hover:opacity-95 text-white font-extrabold text-sm shadow-lg shadow-blue-600/20 transition-all">
                    Mulai Evaluasi Karir &rarr;
                </a>
                <a href="#fitur" class="w-full sm:w-auto px-8 py-4 rounded-2xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold text-sm transition-all">
                    Pelajari Fitur
                </a>
            </div>
        </div>

        {{-- Highlight Stats --}}
        <div class="mt-16 grid grid-cols-2 lg:grid-cols-4 gap-4 max-w-4xl mx-auto">
            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 text-center shadow-sm">
                <p class="text-3xl font-black text-blue-600">2 Paket</p>
                <p class="text-xs font-bold text-slate-500 mt-1">Uji Kompetensi RPL & TKJ</p>
            </div>
            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 text-center shadow-sm">
                <p class="text-3xl font-black text-emerald-600">10 Modul</p>
                <p class="text-xs font-bold text-slate-500 mt-1">Akademi Belajar Terstruktur</p>
            </div>
            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 text-center shadow-sm">
                <p class="text-3xl font-black text-indigo-600">4 Peran</p>
                <p class="text-xs font-bold text-slate-500 mt-1">Siswa, Sekolah, Industri, Admin</p>
            </div>
            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 text-center shadow-sm">
                <p class="text-3xl font-black text-amber-500">100% ATS</p>
                <p class="text-xs font-bold text-slate-500 mt-1">CV Generator Siap Rekrutmen</p>
            </div>
        </div>
    </section>

    {{-- 6 Core Feature Areas --}}
    <section id="fitur" class="bg-white border-y border-slate-200/80 py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 space-y-12">
            <div class="text-center max-w-2xl mx-auto space-y-3">
                <h2 class="text-3xl font-black text-slate-900">6 Pilar Ekosistem SkillBridge SMK</h2>
                <p class="text-sm text-slate-600">Dirancang khusus untuk mendampingi perjalanan siswa dari bangku sekolah hingga diterima di industri.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="p-7 rounded-3xl bg-slate-50 border border-slate-200/80 space-y-3 hover:shadow-md transition-shadow">
                    <span class="inline-flex px-3 py-1 rounded-xl bg-blue-100 text-blue-700 text-xs font-extrabold">01</span>
                    <h3 class="text-lg font-extrabold text-slate-900">Asesmen Kompetensi</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">Uji kemampuan teknis RPL (JavaScript, OOP, Git, SQL, Web API) dan TKJ (Subnetting, OSI, Protokol, Perangkat, Troubleshooting) dengan skor otomatis.</p>
                </div>

                <div class="p-7 rounded-3xl bg-slate-50 border border-slate-200/80 space-y-3 hover:shadow-md transition-shadow">
                    <span class="inline-flex px-3 py-1 rounded-xl bg-emerald-100 text-emerald-700 text-xs font-extrabold">02</span>
                    <h3 class="text-lg font-extrabold text-slate-900">Rekomendasi Belajar</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">Deteksi otomatis skill gap di bawah 70% beserta rekomendasi 10 modul belajar interaktif, misi, kuis, XP, level, dan lencana.</p>
                </div>

                <div class="p-7 rounded-3xl bg-slate-50 border border-slate-200/80 space-y-3 hover:shadow-md transition-shadow">
                    <span class="inline-flex px-3 py-1 rounded-xl bg-indigo-100 text-indigo-700 text-xs font-extrabold">03</span>
                    <h3 class="text-lg font-extrabold text-slate-900">Simulasi Wawancara</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">Latihan menjawab 3 pertanyaan teknis sesuai jurusan dengan umpan balik terstruktur, analisis hard/soft skill, dan hadiah 150 XP.</p>
                </div>

                <div class="p-7 rounded-3xl bg-slate-50 border border-slate-200/80 space-y-3 hover:shadow-md transition-shadow">
                    <span class="inline-flex px-3 py-1 rounded-xl bg-amber-100 text-amber-700 text-xs font-extrabold">04</span>
                    <h3 class="text-lg font-extrabold text-slate-900">Galeri Portofolio</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">Pamerkan proyek unggulan lengkap dengan deskripsi, tech stack, tautan demo/repository, serta unggahan gambar karya nyata.</p>
                </div>

                <div class="p-7 rounded-3xl bg-slate-50 border border-slate-200/80 space-y-3 hover:shadow-md transition-shadow">
                    <span class="inline-flex px-3 py-1 rounded-xl bg-rose-100 text-rose-700 text-xs font-extrabold">05</span>
                    <h3 class="text-lg font-extrabold text-slate-900">Resume ATS Friendly</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">Editor CV dua panel dengan pratinjau langsung yang rapi, ramah sistem ATS perusahaan, serta siap cetak atau simpan ke PDF.</p>
                </div>

                <div class="p-7 rounded-3xl bg-slate-50 border border-slate-200/80 space-y-3 hover:shadow-md transition-shadow">
                    <span class="inline-flex px-3 py-1 rounded-xl bg-cyan-100 text-cyan-700 text-xs font-extrabold">06</span>
                    <h3 class="text-lg font-extrabold text-slate-900">Portal Kerja & Tracer Study</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">Lamar lowongan dari perusahaan mitra menggunakan CV Anda, pantau status lamaran, serta laporkan tracer study alumni untuk sekolah.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- User Journey Section --}}
    <section id="alur" class="max-w-7xl mx-auto px-4 sm:px-6 py-20">
        <div class="bg-slate-900 rounded-3xl p-8 sm:p-12 text-white flex flex-col lg:flex-row items-center justify-between gap-8">
            <div class="space-y-4 max-w-xl">
                <h2 class="text-2xl sm:text-3xl font-black">Alur Terpadu Dari Sekolah Hingga Dunia Kerja</h2>
                <p class="text-sm text-slate-300 leading-relaxed">
                    Asesmen Kompetensi &rarr; Deteksi Skill Gap &rarr; Akademi Belajar &rarr; Simulasi Interview &rarr; Portofolio &rarr; CV ATS &rarr; Lamar Kerja &rarr; Tracer Study Alumni.
                </p>
            </div>
            <div class="flex flex-wrap gap-3 shrink-0">
                <a href="{{ route('register') }}" class="px-6 py-3.5 rounded-2xl bg-blue-600 hover:bg-blue-500 text-white font-extrabold text-xs transition-all">
                    Daftar Sekarang
                </a>
                <a href="{{ route('login') }}" class="px-6 py-3.5 rounded-2xl bg-white/10 hover:bg-white/20 text-white font-bold text-xs transition-all">
                    Sudah Punya Akun
                </a>
            </div>
        </div>
    </section>
</div>
@endsection
