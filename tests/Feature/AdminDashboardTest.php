<?php

namespace Tests\Feature;

use App\Models\Assessment;
use App\Models\AssessmentAttempt;
use App\Models\CompanyProfile;
use App\Models\Cv;
use App\Models\JobApplication;
use App\Models\JobVacancy;
use App\Models\SchoolProfile;
use App\Models\TracerStudy;
use App\Models\User;
use App\Models\UserActivity;
use Database\Seeders\AssessmentSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
        $this->seed(AssessmentSeeder::class);
    }

    public function test_guest_is_redirected_to_login_from_admin_dashboard(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_non_admin_roles_receive_forbidden_on_admin_dashboard(): void
    {
        foreach (['student', 'school', 'company'] as $role) {
            $user = $this->makeUser($role);

            $this->actingAs($user)
                ->get(route('admin.dashboard'))
                ->assertForbidden();
        }
    }

    public function test_admin_is_redirected_from_generic_dashboard_to_admin_dashboard(): void
    {
        $admin = $this->makeUser('admin');

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_admin_dashboard_handles_empty_domain_data_cleanly(): void
    {
        $admin = $this->makeUser('admin');

        $response = $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewIs('admin.dashboard')
            ->assertSee('Statistik & Monitoring Platform')
            ->assertSee('Belum Ada Asesmen Selesai')
            ->assertSee('Belum Ada Lamaran Kerja')
            ->assertSee('Belum Ada Data Tracer Study');

        $assessmentStats = $response->viewData('assessmentStats');
        $this->assertSame(0, $assessmentStats['total_attempts']);
        $this->assertSame(0.0, $assessmentStats['average_readiness_score']);
        $this->assertNull($assessmentStats['readiness_label']);

        $this->assertSame(0, $response->viewData('jobStats')['total']);
        $this->assertSame(0, $response->viewData('applicationStats')['total']);
        $this->assertSame(0, $response->viewData('tracerStats')['total_alumni']);
    }

    public function test_admin_dashboard_aggregates_real_database_statistics_accurately(): void
    {
        $admin = $this->makeUser('admin');
        $studentA = $this->makeUser('student');
        $studentB = $this->makeUser('student');
        $studentC = $this->makeUser('student');
        $schoolUser = $this->makeUser('school');
        $companyUser = $this->makeUser('company');

        $school = SchoolProfile::create([
            'user_id' => $schoolUser->id,
            'school_name' => 'SMK Negeri Test',
            'province' => 'Jawa Barat',
            'city' => 'Kota Bandung',
        ]);

        $company = CompanyProfile::create([
            'user_id' => $companyUser->id,
            'company_name' => 'PT Test Industri',
            'industry' => 'Teknologi Informasi',
            'province' => 'Jawa Barat',
            'city' => 'Kota Bandung',
            'location' => 'Bandung, Jawa Barat',
        ]);

        // Assessment attempts: 3 selesai + 1 masih berjalan (tidak ikut rata-rata)
        $rpl = Assessment::where('major', 'RPL')->firstOrFail();
        $tkj = Assessment::where('major', 'TKJ')->firstOrFail();

        AssessmentAttempt::create([
            'user_id' => $studentA->id,
            'assessment_id' => $rpl->id,
            'score' => 90,
            'started_at' => now()->subDays(2),
            'completed_at' => now()->subDays(2),
        ]);
        AssessmentAttempt::create([
            'user_id' => $studentB->id,
            'assessment_id' => $rpl->id,
            'score' => 70,
            'started_at' => now()->subDay(),
            'completed_at' => now()->subDay(),
        ]);
        AssessmentAttempt::create([
            'user_id' => $studentC->id,
            'assessment_id' => $tkj->id,
            'score' => 50,
            'started_at' => now()->subHours(6),
            'completed_at' => now()->subHours(5),
        ]);
        AssessmentAttempt::create([
            'user_id' => $studentA->id,
            'assessment_id' => $rpl->id,
            'score' => 0,
            'started_at' => now(),
            'completed_at' => null,
        ]);

        // Job vacancies: 2 aktif (RPL, all) + 1 nonaktif (TKJ)
        $vacancyActiveRpl = JobVacancy::create([
            'company_id' => $company->id,
            'title' => 'Junior Laravel Dev',
            'description' => 'Deskripsi lowongan',
            'location' => 'Bandung',
            'major_required' => 'RPL',
            'is_active' => true,
        ]);
        $vacancyActiveAll = JobVacancy::create([
            'company_id' => $company->id,
            'title' => 'QA Engineer',
            'description' => 'Deskripsi lowongan QA',
            'location' => 'Jakarta',
            'major_required' => 'all',
            'is_active' => true,
        ]);
        JobVacancy::create([
            'company_id' => $company->id,
            'title' => 'Network Admin',
            'description' => 'Deskripsi lowongan TKJ',
            'location' => 'Bandung',
            'major_required' => 'TKJ',
            'is_active' => false,
        ]);

        // CVs & Job Applications
        $cvA = Cv::create([
            'user_id' => $studentA->id,
            'full_name' => $studentA->name,
            'email' => $studentA->email,
            'major' => 'RPL',
        ]);
        $cvB = Cv::create([
            'user_id' => $studentB->id,
            'full_name' => $studentB->name,
            'email' => $studentB->email,
            'major' => 'RPL',
        ]);

        JobApplication::create([
            'job_vacancy_id' => $vacancyActiveRpl->id,
            'user_id' => $studentA->id,
            'cv_id' => $cvA->id,
            'status' => 'hired',
            'applied_at' => now()->subDays(3),
        ]);
        JobApplication::create([
            'job_vacancy_id' => $vacancyActiveAll->id,
            'user_id' => $studentB->id,
            'cv_id' => $cvB->id,
            'status' => 'submitted',
            'applied_at' => now()->subDay(),
        ]);
        JobApplication::create([
            'job_vacancy_id' => $vacancyActiveRpl->id,
            'user_id' => $studentB->id,
            'cv_id' => $cvB->id,
            'status' => 'interviewing',
            'applied_at' => now()->subHours(2),
        ]);

        // Tracer studies: studentA mengisi 2x -> hanya yang terbaru (employed) yang dihitung
        TracerStudy::create([
            'user_id' => $studentA->id,
            'school_id' => $school->id,
            'full_name' => $studentA->name,
            'major' => 'RPL',
            'graduation_year' => 2026,
            'employment_status' => 'seeking',
            'submitted_at' => now()->subDays(5),
        ]);
        TracerStudy::create([
            'user_id' => $studentA->id,
            'school_id' => $school->id,
            'full_name' => $studentA->name,
            'major' => 'RPL',
            'graduation_year' => 2026,
            'employment_status' => 'employed',
            'company_name' => 'PT Maju',
            'role' => 'Web Developer',
            'monthly_salary' => 5000000,
            'submitted_at' => now()->subDay(),
        ]);
        TracerStudy::create([
            'user_id' => $studentB->id,
            'school_id' => $school->id,
            'full_name' => $studentB->name,
            'major' => 'RPL',
            'graduation_year' => 2026,
            'employment_status' => 'entrepreneur',
            'monthly_salary' => 3000000,
            'submitted_at' => now()->subHours(3),
        ]);

        // Aktivitas: 1 aktivitas domain (tampil) + 1 http_action (tidak tampil)
        UserActivity::create([
            'user_id' => $studentA->id,
            'type' => 'mission_completed',
            'description' => 'Menyelesaikan misi pertama',
            'xp_earned' => 100,
        ]);
        UserActivity::create([
            'user_id' => $studentA->id,
            'type' => 'http_action',
            'description' => 'POST jobs.applications.apply',
            'xp_earned' => 0,
        ]);

        $response = $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewIs('admin.dashboard')
            ->assertSee('Menyelesaikan misi pertama')
            ->assertDontSee('POST jobs.applications.apply')
            ->assertSee('usersByRoleChart', false)
            ->assertSee('assessmentByMajorChart', false)
            ->assertSee('applicationsByStatusChart', false)
            ->assertSee('tracerStatusChart', false);

        // User stats
        $userStats = $response->viewData('userStats');
        $this->assertSame(6, $userStats['total']);
        $this->assertSame(3, $userStats['by_role']['student']['total']);
        $this->assertSame(1, $userStats['by_role']['school']['total']);
        $this->assertSame(1, $userStats['by_role']['company']['total']);
        $this->assertSame(1, $userStats['by_role']['admin']['total']);

        // Assessment stats: (90 + 70 + 50) / 3 = 70.0
        $assessmentStats = $response->viewData('assessmentStats');
        $this->assertSame(3, $assessmentStats['total_attempts']);
        $this->assertSame(1, $assessmentStats['in_progress_attempts']);
        $this->assertSame(70.0, $assessmentStats['average_readiness_score']);
        $this->assertSame('Cukup Siap', $assessmentStats['readiness_label']);
        $this->assertSame(80.0, $assessmentStats['average_by_major']['RPL']['average_score']);
        $this->assertSame(50.0, $assessmentStats['average_by_major']['TKJ']['average_score']);
        $this->assertSame(1, $assessmentStats['readiness_distribution'][0]['total']); // >= 80
        $this->assertSame(1, $assessmentStats['readiness_distribution'][1]['total']); // 70-79
        $this->assertSame(1, $assessmentStats['readiness_distribution'][2]['total']); // < 70

        // Job stats
        $jobStats = $response->viewData('jobStats');
        $this->assertSame(3, $jobStats['total']);
        $this->assertSame(2, $jobStats['active']);
        $this->assertSame(1, $jobStats['inactive']);
        $this->assertSame(1, $jobStats['by_major']['RPL']['total']);
        $this->assertSame(1, $jobStats['by_major']['TKJ']['total']);
        $this->assertSame(1, $jobStats['by_major']['all']['total']);

        // Application stats
        $applicationStats = $response->viewData('applicationStats');
        $this->assertSame(3, $applicationStats['total']);
        $this->assertSame(1, $applicationStats['hired']);
        $this->assertSame(1, $applicationStats['by_status']['submitted']['total']);
        $this->assertSame(1, $applicationStats['by_status']['interviewing']['total']);
        $this->assertSame(1, $applicationStats['by_status']['hired']['total']);
        $this->assertSame(0, $applicationStats['by_status']['rejected']['total']);

        // Tracer stats: hanya 2 alumni unik (employed + entrepreneur), avg salary = 4.000.000
        $tracerStats = $response->viewData('tracerStats');
        $this->assertSame(2, $tracerStats['total_alumni']);
        $this->assertSame(1, $tracerStats['by_status']['employed']['total']);
        $this->assertSame(0, $tracerStats['by_status']['seeking']['total']);
        $this->assertSame(1, $tracerStats['by_status']['entrepreneur']['total']);
        $this->assertSame(4000000, $tracerStats['average_salary']);

        // Recent activities hanya berisi domain activity
        $recentActivities = $response->viewData('recentActivities');
        $this->assertCount(1, $recentActivities);
    }

    private function makeUser(string $role): User
    {
        $user = User::factory()->createOne([
            'username' => $role.'_'.uniqid(),
            'role' => $role,
        ]);
        $user->assignRole($role);

        return $user;
    }
}
