<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use App\Models\JobVacancy;
use App\Models\TracerStudy;
use App\Services\AdminAnalyticsService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    private const TRACER_STATUS_LABELS = [
        'employed' => 'Bekerja',
        'seeking' => 'Mencari kerja',
        'continuing_education' => 'Melanjutkan pendidikan',
        'entrepreneur' => 'Wirausaha',
    ];

    private const APPLICATION_STATUS_LABELS = [
        'submitted' => 'Diajukan',
        'reviewed' => 'Ditinjau',
        'interviewing' => 'Wawancara',
        'hired' => 'Diterima',
        'rejected' => 'Ditolak',
        'withdrawn' => 'Ditarik',
    ];

    public function __construct(
        private readonly AdminAnalyticsService $analytics,
    ) {
    }

    public function tracer(Request $request, string $format): StreamedResponse|View
    {
        $user = $request->user();
        $isAdmin = $user->hasRole('admin');
        $school = $isAdmin ? null : $user->schoolProfile;

        if (! $isAdmin) {
            abort_if($school === null, 403, 'Profil sekolah belum lengkap.');
        }

        $records = TracerStudy::query()
            ->with(['school:id,school_name'])
            ->when(! $isAdmin, fn ($q) => $q->where('school_id', $school->id))
            ->latest('submitted_at')
            ->latest('id')
            ->get();

        $scopeLabel = $isAdmin
            ? 'Seluruh Sekolah (Admin)'
            : $school->school_name;

        if ($format === 'csv') {
            $headers = [
                'Nama Alumni',
                'Sekolah',
                'Jurusan',
                'Tahun Lulus',
                'Status',
                'Perusahaan/Institusi',
                'Jabatan',
                'Penghasilan Bulanan (IDR)',
                'Masukan untuk Sekolah',
                'Tanggal Isi',
            ];

            return $this->streamCsv(
                'tracer-study-'.now()->format('Ymd-His').'.csv',
                $headers,
                function () use ($records) {
                    foreach ($records as $study) {
                        yield [
                            $study->full_name,
                            $study->school?->school_name ?? '-',
                            $study->major,
                            $study->graduation_year,
                            self::TRACER_STATUS_LABELS[$study->employment_status] ?? $study->employment_status,
                            $study->company_name ?? '-',
                            $study->role ?? '-',
                            $study->monthly_salary ?? '',
                            $study->feedback_for_school ?? '-',
                            $study->submitted_at?->format('Y-m-d H:i') ?? '-',
                        ];
                    }
                }
            );
        }

        return view('exports.tracer-pdf', [
            'records' => $records,
            'scopeLabel' => $scopeLabel,
            'statusLabels' => self::TRACER_STATUS_LABELS,
            'backUrl' => $isAdmin ? route('admin.dashboard') : route('school.tracer.index'),
        ]);
    }

    public function vacancies(Request $request, string $format): StreamedResponse|View
    {
        $user = $request->user();
        $isAdmin = $user->hasRole('admin');
        $company = $isAdmin ? null : $user->companyProfile;

        if (! $isAdmin) {
            abort_if($company === null, 403, 'Profil perusahaan belum lengkap.');
        }

        $vacancies = JobVacancy::query()
            ->with(['company:id,company_name'])
            ->withCount('applications')
            ->when(! $isAdmin, fn ($q) => $q->where('company_id', $company->id))
            ->latest('id')
            ->get();

        $scopeLabel = $isAdmin
            ? 'Seluruh Perusahaan (Admin)'
            : $company->company_name;

        if ($format === 'csv') {
            $headers = [
                'ID',
                'Judul Lowongan',
                'Perusahaan',
                'Lokasi',
                'Jurusan',
                'Rentang Gaji',
                'Status',
                'Jumlah Pelamar',
                'Batas Akhir',
                'Dibuat Pada',
            ];

            return $this->streamCsv(
                'job-vacancies-'.now()->format('Ymd-His').'.csv',
                $headers,
                function () use ($vacancies) {
                    foreach ($vacancies as $vacancy) {
                        yield [
                            $vacancy->id,
                            $vacancy->title,
                            $vacancy->company?->company_name ?? '-',
                            $vacancy->location,
                            $vacancy->major_required === 'all' ? 'Semua Jurusan' : $vacancy->major_required,
                            $vacancy->salary_range ?? '-',
                            $vacancy->is_active ? 'Aktif' : 'Nonaktif',
                            $vacancy->applications_count,
                            $vacancy->deadline_at?->format('Y-m-d') ?? '-',
                            $vacancy->created_at?->format('Y-m-d H:i') ?? '-',
                        ];
                    }
                }
            );
        }

        return view('exports.vacancies-pdf', [
            'vacancies' => $vacancies,
            'scopeLabel' => $scopeLabel,
            'backUrl' => $isAdmin ? route('admin.dashboard') : route('company.jobs.index'),
        ]);
    }

    public function applications(Request $request, string $format): StreamedResponse|View
    {
        $user = $request->user();
        $isAdmin = $user->hasRole('admin');
        $company = $isAdmin ? null : $user->companyProfile;

        if (! $isAdmin) {
            abort_if($company === null, 403, 'Profil perusahaan belum lengkap.');
        }

        $vacancyId = $request->query('vacancy_id');
        $status = trim((string) $request->query('status', ''));
        $from = trim((string) $request->query('from', ''));
        $to = trim((string) $request->query('to', ''));

        $selectedVacancy = null;
        if (filled($vacancyId)) {
            $selectedVacancy = JobVacancy::query()->findOrFail((int) $vacancyId);

            if (! $isAdmin && $selectedVacancy->company_id !== $company->id) {
                abort(403, 'Anda tidak memiliki akses untuk mengekspor pelamar lowongan ini.');
            }
        }

        $applications = JobApplication::query()
            ->with([
                'user:id,name,email',
                'user.studentProfile:id,user_id,major',
                'jobVacancy:id,company_id,title',
                'jobVacancy.company:id,company_name',
            ])
            ->when(! $isAdmin, fn ($q) => $q->whereHas('jobVacancy', fn ($sub) => $sub->where('company_id', $company->id)))
            ->when($selectedVacancy !== null, fn ($q) => $q->where('job_vacancy_id', $selectedVacancy->id))
            ->when(array_key_exists($status, self::APPLICATION_STATUS_LABELS), fn ($q) => $q->where('status', $status))
            ->when($from !== '' && strtotime($from) !== false, fn ($q) => $q->whereDate('applied_at', '>=', $from))
            ->when($to !== '' && strtotime($to) !== false, fn ($q) => $q->whereDate('applied_at', '<=', $to))
            ->latest('applied_at')
            ->latest('id')
            ->get();

        $scopeLabel = $selectedVacancy
            ? 'Lowongan: '.$selectedVacancy->title
            : ($isAdmin ? 'Seluruh Lamaran (Admin)' : $company->company_name);

        if ($format === 'csv') {
            $headers = [
                'ID Lamaran',
                'Nama Pelamar',
                'Email Pelamar',
                'Jurusan',
                'Lowongan',
                'Perusahaan',
                'Status',
                'Tanggal Melamar',
                'Tanggal Ditinjau',
                'Catatan Reviewer',
            ];

            return $this->streamCsv(
                'job-applications-'.now()->format('Ymd-His').'.csv',
                $headers,
                function () use ($applications) {
                    foreach ($applications as $application) {
                        yield [
                            $application->id,
                            $application->user?->name ?? '-',
                            $application->user?->email ?? '-',
                            $application->user?->studentProfile?->major ?? '-',
                            $application->jobVacancy?->title ?? '-',
                            $application->jobVacancy?->company?->company_name ?? '-',
                            self::APPLICATION_STATUS_LABELS[$application->status] ?? $application->status,
                            $application->applied_at?->format('Y-m-d H:i') ?? '-',
                            $application->reviewed_at?->format('Y-m-d H:i') ?? '-',
                            $application->reviewer_notes ?? '-',
                        ];
                    }
                }
            );
        }

        return view('exports.applications-pdf', [
            'applications' => $applications,
            'scopeLabel' => $scopeLabel,
            'statusLabels' => self::APPLICATION_STATUS_LABELS,
            'filters' => [
                'status' => $status,
                'from' => $from,
                'to' => $to,
            ],
            'backUrl' => $isAdmin
                ? route('admin.dashboard')
                : ($selectedVacancy
                    ? route('company.jobs.applicants.index', $selectedVacancy)
                    : route('company.jobs.index')),
        ]);
    }

    public function adminReport(string $format): StreamedResponse|View
    {
        $userStats = $this->analytics->userStats();
        $assessmentStats = $this->analytics->assessmentStats();
        $jobStats = $this->analytics->jobStats();
        $applicationStats = $this->analytics->applicationStats();
        $tracerStats = $this->analytics->tracerStats();
        $platformSummary = $this->analytics->platformSummary();

        if ($format === 'csv') {
            $headers = ['Kategori', 'Metrik', 'Nilai'];

            return $this->streamCsv(
                'admin-report-'.now()->format('Ymd-His').'.csv',
                $headers,
                function () use ($userStats, $assessmentStats, $jobStats, $applicationStats, $tracerStats, $platformSummary) {
                    yield ['Pengguna', 'Total Pengguna', $userStats['total']];
                    foreach ($userStats['by_role'] as $item) {
                        yield ['Pengguna', 'Peran: '.$item['label'], $item['total']];
                    }

                    yield ['Asesmen', 'Total Attempt Selesai', $assessmentStats['total_attempts']];
                    yield ['Asesmen', 'Attempt Berjalan', $assessmentStats['in_progress_attempts']];
                    yield ['Asesmen', 'Rata-rata Readiness Score', $assessmentStats['average_readiness_score']];
                    foreach ($assessmentStats['average_by_major'] as $item) {
                        yield ['Asesmen', 'Rata-rata '.$item['major'], $item['average_score']];
                    }

                    yield ['Lowongan', 'Total Lowongan', $jobStats['total']];
                    yield ['Lowongan', 'Lowongan Aktif', $jobStats['active']];
                    yield ['Lowongan', 'Lowongan Nonaktif', $jobStats['inactive']];

                    yield ['Lamaran', 'Total Lamaran', $applicationStats['total']];
                    foreach ($applicationStats['by_status'] as $item) {
                        yield ['Lamaran', 'Status: '.$item['label'], $item['total']];
                    }

                    yield ['Tracer Study', 'Total Alumni Unik', $tracerStats['total_alumni']];
                    foreach ($tracerStats['by_status'] as $item) {
                        yield ['Tracer Study', 'Status: '.$item['label'], $item['total']];
                    }
                    yield ['Tracer Study', 'Rata-rata Gaji Bulanan (IDR)', $tracerStats['average_salary'] ?? '-'];

                    yield ['Platform', 'Total Sekolah', $platformSummary['total_schools']];
                    yield ['Platform', 'Total Perusahaan', $platformSummary['total_companies']];
                    yield ['Platform', 'Total Modul Belajar', $platformSummary['total_modules']];
                    yield ['Platform', 'Total Portofolio', $platformSummary['total_portfolios']];
                    yield ['Platform', 'Total CV', $platformSummary['total_cvs']];
                }
            );
        }

        return view('exports.admin-report-pdf', [
            'userStats' => $userStats,
            'assessmentStats' => $assessmentStats,
            'jobStats' => $jobStats,
            'applicationStats' => $applicationStats,
            'tracerStats' => $tracerStats,
            'platformSummary' => $platformSummary,
            'backUrl' => route('admin.dashboard'),
        ]);
    }

    /**
     * Streaming CSV dengan UTF-8 BOM dan mitigasi CSV formula injection.
     *
     * @param  array<int, string>  $headers
     */
    private function streamCsv(string $filename, array $headers, callable $rowsCallback): StreamedResponse
    {
        return response()->streamDownload(function () use ($headers, $rowsCallback) {
            $output = fopen('php://output', 'w');

            // UTF-8 BOM agar Microsoft Excel membaca aksara dan karakter Indonesia dengan benar.
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, array_map([$this, 'sanitizeCsvCell'], $headers));

            foreach ($rowsCallback() as $row) {
                fputcsv($output, array_map([$this, 'sanitizeCsvCell'], $row));
            }

            fclose($output);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function sanitizeCsvCell(mixed $value): string
    {
        $string = (string) ($value ?? '');

        if ($string !== '' && in_array($string[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$string;
        }

        return $string;
    }
}
