@extends('layouts.app')

@section('title', 'Tambah Pengguna — Admin SkillBridge SMK')

@section('content')
<div class="container py-5">
    @include('admin._nav')

    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h1 class="h4 fw-bold mb-1">Tambah Pengguna Baru</h1>
                    <p class="small text-secondary mb-4">Akun akan langsung disinkronkan dengan peran Spatie Permission.</p>

                    <form action="{{ route('admin.users.store') }}" method="POST">
                        @csrf
                        @include('admin.users._form')

                        <div class="d-flex flex-wrap gap-2 justify-content-end border-top pt-3 mt-4">
                            <a href="{{ route('admin.users.index') }}" class="btn btn-light">Batal</a>
                            <button type="submit" class="btn btn-primary">Simpan Pengguna</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
