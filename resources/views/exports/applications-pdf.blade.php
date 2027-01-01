@extends('exports.print-layout')

@section('title', 'Laporan Lamaran Kerja — SkillBridge SMK')
@section('heading', 'Laporan Lamaran Kerja & Pelamar')
@section('subheading', 'Cakupan: ' . $scopeLabel . ' · Total: ' . $applications->count() . ' lamaran')

@section('content')
    @if (($filters['status'] ?? '') !== '' || ($filters['from'] ?? '') !== '' || ($filters['to'] ?? '') !== '')
        <p class="small text-secondary mb-3">
            Filter aktif:
            @if (($filters['status'] ?? '') !== '')
                Status <strong>{{ $statusLabels[$filters['status']] ?? $filters['status'] }}</strong>;
            @endif
            @if (($filters['from'] ?? '') !== '')
                Dari <strong>{{ $filters['from'] }}</strong>;
            @endif
            @if (($filters['to'] ?? '') !== '')
                Sampai <strong>{{ $filters['to'] }}</strong>;
            @endif
        </p>
    @endif

    @if ($applications->isEmpty())
        <p class="text-secondary text-center py-4 mb-0">Belum ada data lamaran yang sesuai untuk dicetak.</p>
    @else
        <div class="table-responsive">
            <table class="table table-bordered table-sm align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Pelamar</th>
                        <th>Email</th>
                        <th>Jurusan</th>
                        <th>Lowongan</th>
                        <th>Perusahaan</th>
                        <th>Status</th>
                        <th>Tgl Melamar</th>
                        <th>Catatan Reviewer</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($applications as $index => $application)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-semibold">{{ $application->user?->name ?? '—' }}</td>
                            <td>{{ $application->user?->email ?? '—' }}</td>
                            <td>{{ $application->user?->studentProfile?->major ?? '—' }}</td>
                            <td>{{ $application->jobVacancy?->title ?? '—' }}</td>
                            <td>{{ $application->jobVacancy?->company?->company_name ?? '—' }}</td>
                            <td>{{ $statusLabels[$application->status] ?? $application->status }}</td>
                            <td class="text-nowrap">{{ $application->applied_at?->format('d M Y') ?? '—' }}</td>
                            <td>{{ $application->reviewer_notes ?: '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
