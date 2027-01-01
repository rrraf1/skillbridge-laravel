@extends('exports.print-layout')

@section('title', 'Laporan Lowongan Kerja — SkillBridge SMK')
@section('heading', 'Laporan Lowongan Pekerjaan')
@section('subheading', 'Cakupan: ' . $scopeLabel . ' · Total: ' . $vacancies->count() . ' lowongan')

@section('content')
    @if ($vacancies->isEmpty())
        <p class="text-secondary text-center py-4 mb-0">Belum ada lowongan kerja untuk dicetak.</p>
    @else
        <div class="table-responsive">
            <table class="table table-bordered table-sm align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Judul Lowongan</th>
                        <th>Perusahaan</th>
                        <th>Lokasi</th>
                        <th>Jurusan</th>
                        <th>Rentang Gaji</th>
                        <th>Status</th>
                        <th class="text-end">Pelamar</th>
                        <th>Batas Akhir</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($vacancies as $index => $vacancy)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-semibold">{{ $vacancy->title }}</td>
                            <td>{{ $vacancy->company?->company_name ?? '—' }}</td>
                            <td>{{ $vacancy->location }}</td>
                            <td>{{ $vacancy->major_required === 'all' ? 'Semua Jurusan' : $vacancy->major_required }}</td>
                            <td>{{ $vacancy->salary_range ?: '—' }}</td>
                            <td>{{ $vacancy->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                            <td class="text-end">{{ $vacancy->applications_count }}</td>
                            <td class="text-nowrap">{{ $vacancy->deadline_at?->format('d M Y') ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
