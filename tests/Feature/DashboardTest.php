<?php

namespace Tests\Feature;

use App\Models\Assessment;
use App\Models\AssessmentAttempt;
use App\Models\StudentProfile;
use App\Models\User;
use App\Services\GamificationService;
use Database\Seeders\AssessmentSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
        $this->seed(AssessmentSeeder::class);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_student_sees_student_dashboard(): void
    {
        $student = $this->makeStudent();

        $this->actingAs($student)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewIs('dashboard.student');
    }

    public function test_other_roles_keep_the_generic_dashboard(): void
    {
        $company = User::factory()->createOne(['username' => 'company_'.uniqid(), 'role' => 'company']);
        $company->assignRole('company');

        $this->actingAs($company)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewIs('dashboard.index');
    }

    public function test_student_without_assessment_sees_empty_state(): void
    {
        $student = $this->makeStudent();

        $this->actingAs($student)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Belum ada asesmen');
    }

    public function test_dashboard_uses_the_latest_attempt_not_the_highest(): void
    {
        $student = $this->makeStudent();
        $assessment = Assessment::where('major', 'RPL')->firstOrFail();

        AssessmentAttempt::create([
            'user_id' => $student->id,
            'assessment_id' => $assessment->id,
            'score' => 100,
            'started_at' => now()->subDays(2),
            'completed_at' => now()->subDays(2),
        ]);

        $newer = AssessmentAttempt::create([
            'user_id' => $student->id,
            'assessment_id' => $assessment->id,
            'score' => 40,
            'started_at' => now()->subHour(),
            'completed_at' => now()->subHour(),
        ]);

        $response = $this->actingAs($student)->get(route('dashboard'))->assertOk();

        $this->assertTrue($response->viewData('latestAttempt')->is($newer));
    }

    public function test_dashboard_shows_level_title_and_progress(): void
    {
        $student = $this->makeStudent(xp: 600);

        $this->actingAs($student)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Talenta Muda')
            ->assertSee('100 / 500 XP');
    }

    public function test_level_progress_math_and_titles(): void
    {
        $service = app(GamificationService::class);

        $zero = $service->levelProgress(0);
        $this->assertSame(1, $zero['level']);
        $this->assertSame('Pemula', $zero['title']);
        $this->assertSame(0, $zero['percent']);

        $mid = $service->levelProgress(600);
        $this->assertSame(2, $mid['level']);
        $this->assertSame('Talenta Muda', $mid['title']);
        $this->assertSame(100, $mid['xp_in_level']);
        $this->assertSame(400, $mid['xp_to_next']);
        $this->assertSame(20, $mid['percent']);

        $this->assertSame('Praktisi', $service->levelProgress(1000)['title']);
        $this->assertSame('Profesional', $service->levelProgress(1500)['title']);
        $this->assertSame('Ahli', $service->levelProgress(2000)['title']);
    }

    // ---------------------------------------------------------------- helpers

    private function makeStudent(int $xp = 0): User
    {
        $user = User::factory()->createOne([
            'username' => 'student_'.uniqid(),
            'role' => 'student',
        ]);
        $user->assignRole('student');

        StudentProfile::create([
            'user_id' => $user->id,
            'major' => 'RPL',
            'province' => 'Jawa Barat',
            'city' => 'Kota Bandung',
            'skills' => [],
            'employment_status' => 'seeking',
            'xp' => $xp,
            'level' => app(GamificationService::class)->calculateLevel($xp),
        ]);

        return $user;
    }
}