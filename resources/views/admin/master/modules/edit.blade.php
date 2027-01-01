@extends('layouts.app')

@section('title', 'Edit Modul Belajar — Admin SkillBridge SMK')

@section('content')
<div class="container py-5">
    @include('admin._nav')

    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h1 class="h4 fw-bold mb-4">Edit Modul Belajar</h1>

                    <form action="{{ route('admin.master.modules.update', $module) }}" method="POST">
                        @csrf
                        @method('PUT')
                        @include('admin.master.modules._form')

                        <div class="d-flex flex-wrap gap-2 justify-content-end border-top pt-3 mt-4">
                            <a href="{{ route('admin.master.index', ['tab' => 'modules']) }}" class="btn btn-light">Batal</a>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
