@extends('layouts.app')

@section('title', 'SkillBridge SMK - Persiapan Karier Siswa SMK')

@section('content')
<main class="container py-5">
    <section class="py-lg-5 border-bottom">
        <p class="small text-secondary mb-2">SkillBridge SMK | RPL &amp; TKJ</p>
        <h1 class="display-5 fw-bold text-dark">Siapkan diri untuk dunia kerja.</h1>
        <p class="lead text-secondary mt-3 mb-4">Ukur kemampuan, belajar, dan siapkan lamaran kerja dalam satu platform.</p>
        <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="btn btn-dark">{{ auth()->check() ? 'Buka dashboard' : 'Daftar sekarang' }}</a>
    </section>

    <section id="fitur" class="py-5">
        <h2 class="h4 fw-bold mb-3">Fitur</h2>
        <div class="row">
            <div class="col-md-6">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item px-0">Asesmen kompetensi RPL dan TKJ</li>
                    <li class="list-group-item px-0">Rekomendasi modul belajar</li>
                    <li class="list-group-item px-0">Simulasi wawancara kerja</li>
                </ul>
            </div>
            <div class="col-md-6">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item px-0">Portofolio proyek</li>
                    <li class="list-group-item px-0">Penyusunan CV ATS</li>
                    <li class="list-group-item px-0">Lowongan kerja dan tracer study</li>
                </ul>
            </div>
        </div>
    </section>
</main>
@endsection
