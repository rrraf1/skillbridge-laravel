<?php

namespace App\Services;

use App\Models\AssessmentAttempt;
use App\Models\CompanyProfile;
use App\Models\Cv;
use App\Models\JobApplication;
use App\Models\JobVacancy;
use App\Models\LearningModule;
use App\Models\Portfolio;
use App\Models\SchoolProfile;
use App\Models\TracerStudy;
use App\Models\User;
use App\Models\UserActivity;
use Illuminate\Support\Collection;

class AdminAnalyticsService
{
    public function __construct(
        private readonly AssessmentService $assessments,
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function userStats(): array
    {
        $roleLabels = [
            'student' => 'Siswa',
            'school' => 'Sekolah',
            'company' => 'Perusahaan',
            'admin' => 'Admin',
        ];

        $counts = User::query()
            ->selectRaw('role, COUNT(*) as total')
            ->groupBy('role')
            ->pluck('total', 'role');

        $byRole = collect($roleLabels)->mapWithKeys(fn (string $label, string $role) => [
            $role => [
                'role' => $role,
                'label' => $label,
                'total' => (int) ($counts[$role] ?? 0),
            ],
        ])->all();

        return [
            'total' => (int) array_sum(array_column($byRole, 'total')),
            'by_role' => $byRole,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function assessmentStats(): array
    {
        $threshold = AssessmentService::GAP_THRESHOLD;

        $totalAttempts = AssessmentAttempt::query()
            ->whereNotNull('completed_at')
            ->count();

        $inProgressAttempts = AssessmentAttempt::query()
            ->whereNull('completed_at')
            ->count();

        $averageScore = $totalAttempts > 0
            ? round((float) AssessmentAttempt::query()->whereNotNull('completed_at')->avg('score'), 2)
            : 0.0;

        $majorRows = AssessmentAttempt::query()
            ->join('assessments', 'assessment_attempts.assessment_id', '=', 'assessments.id')
            ->whereNotNull('assessment_attempts.completed_at')
            ->selectRaw('assessments.major as major, COUNT(*) as attempts, AVG(assessment_attempts.score) as avg_score')
            ->groupBy('assessments.major')
            ->get()
            ->keyBy('major');

        $averageByMajor = collect(['RPL', 'TKJ'])->mapWithKeys(function (string $major) use ($majorRows) {
            $row = $majorRows->get($major);

            return [
                $major => [
                    'major' => $major,
                    'attempts' => (int) ($row->attempts ?? 0),
                    'average_score' => $row ? round((float) $row->avg_score, 2) : 0.0,
                ],
            ];
        })->all();

        $distribution = AssessmentAttempt::query()
            ->whereNotNull('completed_at')
            ->selectRaw(
                'SUM(CASE WHEN score >= 80 THEN 1 ELSE 0 END) as very_ready, '
                .'SUM(CASE WHEN score >= ? AND score < 80 THEN 1 ELSE 0 END) as ready, '
                .'SUM(CASE WHEN score < ? THEN 1 ELSE 0 END) as needs_improvement',
                [$threshold, $threshold]
            )
            ->first();

        return [
            'total_attempts' => $totalAttempts,
            'in_progress_attempts' => $inProgressAttempts,
            'average_readiness_score' => $averageScore,
            'readiness_label' => $totalAttempts > 0
                ? $this->assessments->readinessLabel($averageScore)
                : null,
            'average_by_major' => $averageByMajor,
            'readiness_distribution' => [
                [
                    'key' => 'very_ready',
                    'label' => 'Sangat Siap (>= 80)',
                    'total' => (int) ($distribution?->very_ready ?? 0),
                    'color' => 'bg-success',
                ],
                [
                    'key' => 'ready',
                    'label' => 'Cukup Siap ('.$threshold.'–79)',
                    'total' => (int) ($distribution?->ready ?? 0),
                    'color' => 'bg-info',
                ],
                [
                    'key' => 'needs_improvement',
                    'label' => 'Perlu Penguatan (< '.$threshold.')',
                    'total' => (int) ($distribution?->needs_improvement ?? 0),
                    'color' => 'bg-warning',
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function jobStats(): array
    {
        $active = JobVacancy::query()->where('is_active', true)->count();
        $inactive = JobVacancy::query()->where('is_active', false)->count();

        $majorLabels = [
            'RPL' => 'RPL',
            'TKJ' => 'TKJ',
            'all' => 'Semua Jurusan',
        ];

        $majorCounts = JobVacancy::query()
            ->selectRaw('major_required, COUNT(*) as total')
            ->groupBy('major_required')
            ->pluck('total', 'major_required');

        $byMajor = collect($majorLabels)->mapWithKeys(fn (string $label, string $major) => [
            $major => [
                'major' => $major,
                'label' => $label,
                'total' => (int) ($majorCounts[$major] ?? 0),
            ],
        ])->all();

        return [
            'total' => $active + $inactive,
            'active' => $active,
            'inactive' => $inactive,
            'by_major' => $byMajor,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function applicationStats(): array
    {
        $statusLabels = [
            'submitted' => 'Diajukan',
            'reviewed' => 'Ditinjau',
            'interviewing' => 'Wawancara',
            'hired' => 'Diterima',
            'rejected' => 'Ditolak',
            'withdrawn' => 'Ditarik',
        ];

        $counts = JobApplication::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $byStatus = collect($statusLabels)->mapWithKeys(fn (string $label, string $status) => [
            $status => [
                'status' => $status,
                'label' => $label,
                'total' => (int) ($counts[$status] ?? 0),
            ],
        ])->all();

        return [
            'total' => (int) array_sum(array_column($byStatus, 'total')),
            'hired' => (int) ($byStatus['hired']['total'] ?? 0),
            'by_status' => $byStatus,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function tracerStats(): array
    {
        $statusLabels = [
            'employed' => 'Bekerja',
            'seeking' => 'Mencari kerja',
            'continuing_education' => 'Melanjutkan pendidikan',
            'entrepreneur' => 'Wirausaha',
        ];

        // Konsisten dengan SchoolTracerDashboardController: ambil entri terbaru per alumni.
        $latestStudies = TracerStudy::query()
            ->latest('submitted_at')
            ->latest('id')
            ->get(['id', 'user_id', 'employment_status', 'monthly_salary'])
            ->unique('user_id');

        $counts = $latestStudies->countBy('employment_status');

        $byStatus = collect($statusLabels)->mapWithKeys(fn (string $label, string $status) => [
            $status => [
                'status' => $status,
                'label' => $label,
                'total' => (int) ($counts[$status] ?? 0),
            ],
        ])->all();

        $salaries = $latestStudies->whereNotNull('monthly_salary')->pluck('monthly_salary');

        return [
            'total_alumni' => $latestStudies->count(),
            'by_status' => $byStatus,
            'average_salary' => $salaries->isNotEmpty()
                ? (int) round((float) $salaries->avg())
                : null,
        ];
    }

    /**
     * @return array<string, int>
     */
    public function platformSummary(): array
    {
        return [
            'total_schools' => SchoolProfile::query()->count(),
            'total_companies' => CompanyProfile::query()->count(),
            'total_modules' => LearningModule::query()->count(),
            'total_portfolios' => Portfolio::query()->count(),
            'total_cvs' => Cv::query()->count(),
        ];
    }

    /**
     * @return Collection<int, UserActivity>
     */
    public function recentActivities(int $limit = 8): Collection
    {
        return UserActivity::query()
            ->with('user:id,name,username,role')
            ->where('type', '!=', 'http_action')
            ->latest('created_at')
            ->latest('id')
            ->take($limit)
            ->get();
    }
}
