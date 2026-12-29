@extends('layouts.app')

@section('title', 'Bursa Kerja — SkillBridge SMK')

@section('content')
    <div class="container py-5">
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4 p-md-5">
                <span class="badge bg-primary-subtle text-primary-emphasis text-uppercase">Bursa Kerja</span>
                <h1 class="h3 fw-bold mt-2 mb-1">Lowongan untuk Siswa SMK</h1>
                <p class="text-secondary mb-0">Temukan kesempatan kerja yang sesuai dengan jurusan dan minat Anda.</p>
                <a href="{{ route('jobs.applications.index') }}" class="btn btn-outline-primary mt-3">Riwayat Lamaran Saya</a>
            </div>
        </div>

        <form method="GET" action="{{ route('jobs.index') }}" class="card shadow-sm mb-4">
            <div class="card-body d-flex flex-column flex-sm-row align-items-sm-end gap-3">
                <div class="flex-grow-1">
                    <label for="major" class="form-label fw-semibold">Filter jurusan</label>
                    <select id="major" name="major" class="form-select">
                        <option value="">Semua jurusan</option>
                        <option value="RPL" @selected($major === 'RPL')>RPL</option>
                        <option value="TKJ" @selected($major === 'TKJ')>TKJ</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-outline-primary">Terapkan Filter</button>
                @if ($major)
                    <a href="{{ route('jobs.index') }}" class="btn btn-light">Hapus Filter</a>
                @endif
            </div>
        </form>

        @if ($vacancies->isEmpty())
            <div class="card shadow-sm text-center">
                <div class="card-body p-5">
                    <h2 class="h5 fw-bold mb-2">Belum Ada Lowongan yang Cocok</h2>
                    <p class="small text-secondary mb-0">Coba ubah filter jurusan atau kunjungi kembali nanti.</p>
                </div>
            </div>
        @else
            <div class="row g-4">
                @foreach ($vacancies as $vacancy)
                    <div class="col-md-6 col-xl-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body d-flex flex-column">
                                <h2 class="h5 fw-bold mb-1">{{ $vacancy->title }}</h2>
                                <p class="small text-secondary mb-3">{{ $vacancy->company->company_name }}</p>
                                <p class="small mb-1">{{ $vacancy->location }}</p>
                                <p class="small mb-1">Jurusan:
                                    {{ $vacancy->major_required === 'all' ? 'Semua jurusan' : $vacancy->major_required }}
                                </p>
                                <p class="small text-secondary flex-grow-1">
                                    {{ \Illuminate\Support\Str::words($vacancy->description, 25, '…') }}
                                </p>
                                <a href="{{ route('jobs.show', $vacancy) }}" class="btn btn-outline-primary">Lihat Lowongan</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($vacancies->hasPages())
                <div class="mt-4">{{ $vacancies->links() }}</div>
            @endif
        @endif
    </div>
@endsection
