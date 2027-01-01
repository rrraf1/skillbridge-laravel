@extends('layouts.app')

@section('title', 'Buat Lowongan — SkillBridge SMK')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('company.jobs.index') }}">Lowongan Saya</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Buat Lowongan</li>
                </ol>
            </nav>

            <div class="card shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <h1 class="h4 fw-bold mb-1">Buat Lowongan Baru</h1>
                    <p class="small text-secondary mb-4">Isi informasi posisi pekerjaan yang ingin dibuka.</p>

                    <form method="POST" action="{{ route('company.jobs.store') }}">
                        @csrf
                        @include('company.jobs._form', ['vacancy' => null])

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Simpan Lowongan</button>
                            <a href="{{ route('company.jobs.index') }}" class="btn btn-light">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
