@extends('exports.print-layout')

@section('title', 'Laporan Tracer Study — SkillBridge SMK')
@section('heading', 'Laporan Alumni Tracer Study')
@section('subheading', 'Cakupan: ' . $scopeLabel . ' · Total: ' . $records->count() . ' data')

@section('content')
    @if ($records->isEmpty())
        <p class="text-secondary text-center py-4 mb-0">Belum ada data tracer study untuk dicetak.</p>
    @else
        <div class="table-responsive">
            <table class="table table-bordered table-sm align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nama Alumni</th>
                        <th>Sekolah</th>
                        <th>Jurusan</th>
                        <th>Tahun Lulus</th>
                        <th>Status</th>
                        <th>Perusahaan / Institusi</th>
                        <th>Jabatan</th>
                        <th class="text-end">Gaji/Bulan</th>
                        <th>Masukan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($records as $index => $study)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-semibold">{{ $study->full_name }}</td>
                            <td>{{ $study->school?->school_name ?? '—' }}</td>
                            <td>{{ $study->major }}</td>
                            <td>{{ $study->graduation_year }}</td>
                            <td>{{ $statusLabels[$study->employment_status] ?? $study->employment_status }}</td>
                            <td>{{ $study->company_name ?: '—' }}</td>
                            <td>{{ $study->role ?: '—' }}</td>
                            <td class="text-end text-nowrap">
                                {{ $study->monthly_salary !== null ? 'Rp ' . number_format($study->monthly_salary, 0, ',', '.') : '—' }}
                            </td>
                            <td>{{ $study->feedback_for_school ?: '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
