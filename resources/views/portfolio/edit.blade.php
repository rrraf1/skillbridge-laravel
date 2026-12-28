@extends('layouts.app')

@section('title', 'Edit Proyek — SkillBridge SMK')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('portfolio.index') }}">Portofolio Kerja</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit Proyek</li>
                </ol>
            </nav>

            <div class="card shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <h1 class="h4 fw-bold mb-1">Edit Proyek Portofolio</h1>
                    <p class="small text-secondary mb-4">Perbarui detail karya atau ganti gambar proyek Anda.</p>

                    @if ($portfolio->image_path)
                        <div class="mb-4 p-3 border rounded bg-body-tertiary d-flex flex-column flex-sm-row align-items-sm-center gap-3">
                            <img src="{{ asset('storage/' . $portfolio->image_path) }}"
                                 alt="{{ $portfolio->title }}"
                                 class="rounded border object-fit-cover"
                                 style="width: 160px; height: 100px;">
                            <div>
                                <p class="small fw-semibold mb-1">Gambar saat ini</p>
                                <button type="button" class="btn btn-sm btn-outline-danger"
                                        data-bs-toggle="modal" data-bs-target="#confirmModal"
                                        data-confirm-title="Hapus gambar proyek?"
                                        data-confirm-message="Gambar ini akan dihapus permanen dari penyimpanan."
                                        data-confirm-form="delete-image-form">
                                    Hapus Gambar
                                </button>
                            </div>
                        </div>

                        <form id="delete-image-form" action="{{ route('portfolio.image.destroy', $portfolio) }}" method="POST" class="d-none">
                            @csrf
                            @method('DELETE')
                        </form>
                    @endif

                    <form method="POST" action="{{ route('portfolio.update', $portfolio) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        @include('portfolio._form', ['portfolio' => $portfolio])

                        <div class="d-flex flex-wrap justify-content-between gap-2">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                <a href="{{ route('portfolio.index') }}" class="btn btn-light">Kembali</a>
                            </div>
                            <button type="button" class="btn btn-outline-danger"
                                    data-bs-toggle="modal" data-bs-target="#confirmModal"
                                    data-confirm-title="Hapus proyek?"
                                    data-confirm-message="Proyek &quot;{{ $portfolio->title }}&quot; beserta gambarnya akan dihapus permanen."
                                    data-confirm-form="delete-portfolio-form">
                                Hapus Proyek
                            </button>
                        </div>
                    </form>

                    <form id="delete-portfolio-form" action="{{ route('portfolio.destroy', $portfolio) }}" method="POST" class="d-none">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection