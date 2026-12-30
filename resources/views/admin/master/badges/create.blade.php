@extends('layouts.app')

@section('title', 'Tambah Badge — Admin SkillBridge SMK')

@section('content')
<div class="container py-5">
    @include('admin._nav')

    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h1 class="h4 fw-bold mb-4">Tambah Badge Baru</h1>

                    <form action="{{ route('admin.master.badges.store') }}" method="POST">
                        @csrf
                        @include('admin.master.badges._form')

                        <div class="d-flex flex-wrap gap-2 justify-content-end border-top pt-3 mt-4">
                            <a href="{{ route('admin.master.index', ['tab' => 'badges']) }}" class="btn btn-light">Batal</a>
                            <button type="submit" class="btn btn-primary">Simpan Badge</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
