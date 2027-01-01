@extends('layouts.app')

@section('title', 'Pencarian Global — SkillBridge SMK')

@section('content')
<div class="container py-5">
    <div class="card shadow-sm mb-4">
        <div class="card-body p-4 p-md-5">
            <span class="badge bg-primary-subtle text-primary-emphasis text-uppercase">Pencarian Global</span>
            <h1 class="h3 fw-bold mt-2 mb-1">Cari di SkillBridge</h1>
            <p class="text-secondary mb-4">Temukan lowongan, materi belajar, dan portofolio Anda.</p>

            <form method="GET" action="{{ route('search') }}" role="search">
                <label for="q" class="form-label fw-semibold">Kata kunci</label>
                <div class="input-group">
                    <input type="search" id="q" name="q" value="{{ $keyword }}" maxlength="100"
                           class="form-control @error('q') is-invalid @enderror"
                           placeholder="Masukkan kata kunci" aria-label="Kata kunci pencarian">
                    <button type="submit" class="btn btn-primary">Cari</button>
                </div>
                @error('q')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </form>
        </div>
    </div>

    @if ($keyword === '')
        <div class="card shadow-sm text-center">
            <div class="card-body p-5">
                <h2 class="h5 fw-bold mb-2">Masukkan Kata Kunci</h2>
                <p class="small text-secondary mb-0">Hasil lowongan, modul, dan portofolio akan tampil setelah Anda mencari.</p>
            </div>
        </div>
    @else
        <section class="mb-5" aria-labelledby="jobs-heading">
            <h2 id="jobs-heading" class="h4 fw-bold mb-3">Lowongan</h2>
            @if ($jobs->isEmpty())
                <p class="text-secondary">Tidak ada lowongan yang cocok.</p>
            @else
                <div class="row g-3">
                    @foreach ($jobs as $job)
                        <div class="col-md-6 col-xl-4">
                            <article class="card h-100 shadow-sm">
                                <div class="card-body">
                                    <h3 class="h5 fw-bold">{{ $job->title }}</h3>
                                    <p class="small text-secondary">{{ $job->company->company_name }} · {{ $job->location }}</p>
                                    <p class="small mb-3">Jurusan: {{ $job->major_required === 'all' ? 'Semua jurusan' : $job->major_required }}</p>
                                    <a href="{{ route('jobs.show', $job) }}" class="btn btn-sm btn-outline-primary">Lihat Lowongan</a>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
                @if ($jobs->hasPages())
                    <div class="mt-3">{{ $jobs->links() }}</div>
                @endif
            @endif
        </section>

        <section class="mb-5" aria-labelledby="modules-heading">
            <h2 id="modules-heading" class="h4 fw-bold mb-3">Modul Belajar</h2>
            @if ($modules->isEmpty())
                <p class="text-secondary">Tidak ada modul yang cocok.</p>
            @else
                <div class="row g-3">
                    @foreach ($modules as $module)
                        <div class="col-md-6 col-xl-4">
                            <article class="card h-100 shadow-sm">
                                <div class="card-body">
                                    <h3 class="h5 fw-bold">{{ $module->title }}</h3>
                                    <p class="small text-secondary">{{ $module->skill }}</p>
                                    <p class="small">{{ \Illuminate\Support\Str::words($module->description, 20, '…') }}</p>
                                    <a href="{{ route('learning.modules.show', $module) }}" class="btn btn-sm btn-outline-primary">Buka Modul</a>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
                @if ($modules->hasPages())
                    <div class="mt-3">{{ $modules->links() }}</div>
                @endif
            @endif
        </section>

        <section aria-labelledby="portfolios-heading">
            <h2 id="portfolios-heading" class="h4 fw-bold mb-3">Portofolio Saya</h2>
            @if ($portfolios->isEmpty())
                <p class="text-secondary">Tidak ada portofolio milik Anda yang cocok.</p>
            @else
                <div class="row g-3">
                    @foreach ($portfolios as $portfolio)
                        <div class="col-md-6 col-xl-4">
                            <article class="card h-100 shadow-sm">
                                <div class="card-body">
                                    <h3 class="h5 fw-bold">{{ $portfolio->title }}</h3>
                                    <p class="small text-secondary">{{ \Illuminate\Support\Str::words($portfolio->description, 20, '…') }}</p>
                                    <a href="{{ route('portfolio.edit', $portfolio) }}" class="btn btn-sm btn-outline-primary">Edit Portofolio</a>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
                @if ($portfolios->hasPages())
                    <div class="mt-3">{{ $portfolios->links() }}</div>
                @endif
            @endif
        </section>
    @endif
</div>
@endsection
