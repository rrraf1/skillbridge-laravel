@extends('layouts.app')

@section('title', 'Tambah Proyek Portofolio — SkillBridge SMK')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('portfolio.index') }}">Portofolio Kerja</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tambah Proyek</li>
                </ol>
            </nav>

            <div class="card shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <h1 class="h4 fw-bold mb-1">Tambah Proyek Baru</h1>
                    <p class="small text-secondary mb-4">Lengkapi informasi karya Anda dan unggah tangkapan layar proyek bila tersedia.</p>

                    <form method="POST" action="{{ route('portfolio.store') }}" enctype="multipart/form-data">
                        @csrf
                        @include('portfolio._form', ['portfolio' => null])

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Simpan Proyek</button>
                            <a href="{{ route('portfolio.index') }}" class="btn btn-light">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection