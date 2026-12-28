@extends('layouts.app')

@section('title', 'Portofolio Kerja — SkillBridge SMK')

@section('content')
<div class="container py-5">

    <div class="card shadow-sm mb-4">
        <div class="card-body p-4 p-md-5 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <span class="badge bg-primary-subtle text-primary-emphasis text-uppercase">Portofolio Kerja</span>
                <h1 class="h3 fw-bold mt-2 mb-1">Galeri Proyek Saya</h1>
                <p class="text-secondary mb-0">Tampilkan karya terbaik Anda untuk memperkuat CV dan profil di hadapan perusahaan.</p>
            </div>
            <a href="{{ route('portfolio.create') }}" class="btn btn-primary flex-shrink-0">+ Tambah Proyek</a>
        </div>
    </div>

    @if ($portfolios->isEmpty())
        <div class="card shadow-sm text-center">
            <div class="card-body p-5">
                <h2 class="h5 fw-bold mb-2">Portofolio Masih Kosong</h2>
                <p class="small text-secondary mb-3">Belum ada proyek yang ditampilkan. Mulai unggah karya praktik, tugas akhir, atau proyek PKL Anda.</p>
                <a href="{{ route('portfolio.create') }}" class="btn btn-primary">Unggah Karya Pertama</a>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach ($portfolios as $portfolio)
                <div class="col-md-6 col-xl-4">
                    <div class="card h-100 shadow-sm overflow-hidden">
                        @if ($portfolio->image_path)
                            <img src="{{ asset('storage/' . $portfolio->image_path) }}"
                                 alt="{{ $portfolio->title }}"
                                 class="card-img-top object-fit-cover border-bottom"
                                 style="height: 200px;">
                        @else
                            <div class="bg-body-secondary border-bottom d-flex align-items-center justify-content-center text-secondary small"
                                 style="height: 200px;">
                                Belum ada gambar
                            </div>
                        @endif

                        <div class="card-body d-flex flex-column">
                            <h2 class="h5 fw-bold mb-2">{{ $portfolio->title }}</h2>
                            <p class="small text-secondary flex-grow-1">{{ \Illuminate\Support\Str::limit($portfolio->description, 140) }}</p>

                            @if (! empty($portfolio->tech_stack))
                                <div class="d-flex flex-wrap gap-1 mb-3">
                                    @foreach ($portfolio->tech_stack as $tech)
                                        <span class="badge bg-primary-subtle text-primary-emphasis">{{ $tech }}</span>
                                    @endforeach
                                </div>
                            @endif

                            @if ($portfolio->project_url || $portfolio->repo_url)
                                <div class="d-flex flex-wrap gap-3 small mb-3">
                                    @if ($portfolio->project_url)
                                        <a href="{{ $portfolio->project_url }}" target="_blank" rel="noopener noreferrer" class="text-decoration-none fw-semibold">Demo &nearr;</a>
                                    @endif
                                    @if ($portfolio->repo_url)
                                        <a href="{{ $portfolio->repo_url }}" target="_blank" rel="noopener noreferrer" class="text-decoration-none fw-semibold">Repositori &nearr;</a>
                                    @endif
                                </div>
                            @endif

                            <div class="d-flex gap-2 pt-2 border-top">
                                <a href="{{ route('portfolio.edit', $portfolio) }}" class="btn btn-sm btn-outline-primary flex-grow-1">Edit</a>
                                <form id="delete-portfolio-{{ $portfolio->id }}" action="{{ route('portfolio.destroy', $portfolio) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-outline-danger"
                                            data-bs-toggle="modal" data-bs-target="#confirmModal"
                                            data-confirm-title="Hapus proyek?"
                                            data-confirm-message="Proyek &quot;{{ $portfolio->title }}&quot; beserta gambarnya akan dihapus permanen."
                                            data-confirm-form="delete-portfolio-{{ $portfolio->id }}">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($portfolios->hasPages())
            <div class="mt-4">
                {{ $portfolios->links() }}
            </div>
        @endif
    @endif
</div>
@endsection