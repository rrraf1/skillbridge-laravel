@extends('layouts.app')

@section('title', 'SkillBridge SMK — Jembatan Kompetensi Siswa SMK Menuju Industri')

@section('content')
{{-- Hero --}}
<section class="container py-5">
    <div class="row justify-content-center text-center py-lg-4">
        <div class="col-lg-9 col-xl-8">
            <span class="badge rounded-pill bg-primary-subtle text-primary-emphasis border border-primary-subtle text-uppercase px-3 py-2">
                Platform Persiapan Karir Siswa SMK (RPL & TKJ)
            </span>

            <h1 class="display-4 fw-bold mt-4">
                Ukur Kesiapan Kerja, Tutup <span class="text-primary">Skill Gap</span>, dan Raih Karir Impian.
            </h1>

            <p class="lead text-secondary mt-3">
                Satu ekosistem terpadu untuk siswa SMK, sekolah, dan perusahaan mitra: mulai dari asesmen kompetensi, akademi belajar gamifikasi, simulasi wawancara, portofolio, CV ATS-friendly, hingga bursa kerja dan tracer study alumni.
            </p>

            <div class="d-flex flex-column flex-sm-row justify-content-center gap-3 mt-4">
                <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="btn btn-primary btn-lg px-4">
                    Mulai Evaluasi Karir &rarr;
                </a>
                <a href="#fitur" class="btn btn-outline-secondary btn-lg px-4">Pelajari Fitur</a>
            </div>
        </div>
    </div>

    {{-- Statistik singkat --}}
    <div class="row row-cols-2 row-cols-lg-4 g-3 justify-content-center mt-4">
        <div class="col">
            <div class="card h-100 text-center shadow-sm">
                <div class="card-body">
                    <p class="h3 fw-bold text-primary mb-1">2 Paket</p>
                    <p class="small text-secondary mb-0">Uji Kompetensi RPL & TKJ</p>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card h-100 text-center shadow-sm">
                <div class="card-body">
                    <p class="h3 fw-bold text-success mb-1">10 Modul</p>
                    <p class="small text-secondary mb-0">Akademi Belajar Terstruktur</p>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card h-100 text-center shadow-sm">
                <div class="card-body">
                    <p class="h3 fw-bold text-info mb-1">4 Peran</p>
                    <p class="small text-secondary mb-0">Siswa, Sekolah, Industri, Admin</p>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card h-100 text-center shadow-sm">
                <div class="card-body">
                    <p class="h3 fw-bold text-warning mb-1">100% ATS</p>
                    <p class="small text-secondary mb-0">CV Generator Siap Rekrutmen</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 6 pilar fitur --}}
<section id="fitur" class="bg-white border-top border-bottom py-5">
    <div class="container">
        <div class="text-center mx-auto mb-5 col-lg-7">
            <h2 class="fw-bold">6 Pilar Ekosistem SkillBridge SMK</h2>
            <p class="text-secondary mb-0">Dirancang khusus untuk mendampingi perjalanan siswa dari bangku sekolah hingga diterima di industri.</p>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <div class="col">
                <div class="card h-100 bg-body-tertiary border-0 shadow-sm">
                    <div class="card-body p-4">
                        <span class="badge text-bg-primary mb-3">01</span>
                        <h3 class="h5 fw-bold">Asesmen Kompetensi</h3>
                        <p class="small text-secondary mb-0">Uji kemampuan teknis RPL (JavaScript, OOP, Git, SQL, Web API) dan TKJ (Subnetting, OSI, Protokol, Perangkat, Troubleshooting) dengan skor otomatis.</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 bg-body-tertiary border-0 shadow-sm">
                    <div class="card-body p-4">
                        <span class="badge text-bg-success mb-3">02</span>
                        <h3 class="h5 fw-bold">Rekomendasi Belajar</h3>
                        <p class="small text-secondary mb-0">Deteksi otomatis skill gap di bawah 70% beserta rekomendasi 10 modul belajar interaktif, misi, kuis, XP, level, dan lencana.</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 bg-body-tertiary border-0 shadow-sm">
                    <div class="card-body p-4">
                        <span class="badge text-bg-info mb-3">03</span>
                        <h3 class="h5 fw-bold">Simulasi Wawancara</h3>
                        <p class="small text-secondary mb-0">Latihan menjawab 3 pertanyaan teknis sesuai jurusan dengan umpan balik terstruktur, analisis hard/soft skill, dan hadiah 150 XP.</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 bg-body-tertiary border-0 shadow-sm">
                    <div class="card-body p-4">
                        <span class="badge text-bg-warning mb-3">04</span>
                        <h3 class="h5 fw-bold">Galeri Portofolio</h3>
                        <p class="small text-secondary mb-0">Pamerkan proyek unggulan lengkap dengan deskripsi, tech stack, tautan demo/repository, serta unggahan gambar karya nyata.</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 bg-body-tertiary border-0 shadow-sm">
                    <div class="card-body p-4">
                        <span class="badge text-bg-danger mb-3">05</span>
                        <h3 class="h5 fw-bold">Resume ATS Friendly</h3>
                        <p class="small text-secondary mb-0">Editor CV dua panel dengan pratinjau langsung yang rapi, ramah sistem ATS perusahaan, serta siap cetak atau simpan ke PDF.</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 bg-body-tertiary border-0 shadow-sm">
                    <div class="card-body p-4">
                        <span class="badge text-bg-secondary mb-3">06</span>
                        <h3 class="h5 fw-bold">Portal Kerja & Tracer Study</h3>
                        <p class="small text-secondary mb-0">Lamar lowongan dari perusahaan mitra menggunakan CV Anda, pantau status lamaran, serta laporkan tracer study alumni untuk sekolah.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Alur terpadu --}}
<section id="alur" class="container py-5">
    <div class="bg-dark text-white rounded-4 p-4 p-md-5 d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4">
        <div class="col-lg-7">
            <h2 class="h3 fw-bold">Alur Terpadu Dari Sekolah Hingga Dunia Kerja</h2>
            <p class="text-white-50 mb-0">
                Asesmen Kompetensi &rarr; Deteksi Skill Gap &rarr; Akademi Belajar &rarr; Simulasi Interview &rarr; Portofolio &rarr; CV ATS &rarr; Lamar Kerja &rarr; Tracer Study Alumni.
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('register') }}" class="btn btn-primary">Daftar Sekarang</a>
            <a href="{{ route('login') }}" class="btn btn-outline-light">Sudah Punya Akun</a>
        </div>
    </div>
</section>
@endsection
