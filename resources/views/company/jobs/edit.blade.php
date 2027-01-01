@extends('layouts.app')

@section('title', 'Edit Lowongan — SkillBridge SMK')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('company.jobs.index') }}">Lowongan Saya</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('company.jobs.show', $vacancy) }}">{{ $vacancy->title }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit</li>
                </ol>
            </nav>

            <div class="card shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <h1 class="h4 fw-bold mb-1">Edit Lowongan</h1>
                    <p class="small text-secondary mb-4">Perbarui informasi lowongan pekerjaan Anda.</p>

                    <form method="POST" action="{{ route('company.jobs.update', $vacancy) }}">
                        @csrf
                        @method('PUT')
                        @include('company.jobs._form', ['vacancy' => $vacancy])

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            <a href="{{ route('company.jobs.show', $vacancy) }}" class="btn btn-light">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
