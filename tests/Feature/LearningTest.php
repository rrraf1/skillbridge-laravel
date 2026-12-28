<?php

namespace Tests\Feature;

use App\Models\Assessment;
use App\Models\AssessmentAttempt;
use App\Models\LearningModule;
use App\Models\StudentProfile;
use App\Models\User;
use App\Models\UserActivity;
use App\Services\GamificationService;
use Database\Seeders\AssessmentSeeder;
use Database\Seeders\BadgeSeeder;
use Database\Seeders\LearningModuleSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LearningTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            RolePermissionSeeder::class,
            BadgeSeeder::class,
            AssessmentSeeder::class,
            LearningModuleSeeder::class,
        ]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('learning.index'))->assertRedirect(route('login'));
        $this->get(route('learning.activities'))->assertRedirect(route('login'));
    }

    public function test_non_student_roles_cannot_access_learning_hub(): void
    {
        $company = User::factory()->createOne(['username' => 'company_'.uniqid(), 'role' => 'company']);
        $company->assignRole('company');

        $this->actingAs($company)->get(route('learning.index'))->assertForbidden();
        $this->actingAs($company)->get(route('learning.activities'))->assertForbidden();
    }

    public function test_index_only_lists_modules_for_students_major(): void
    {
        $student = $this->makeStudent('RPL');
        $rpl = LearningModule::where('major', 'RPL')->firstOrFail();
        $tkj = LearningModule::where('major', 'TKJ')->firstOrFail();

        $this->actingAs($student)
            ->get(route('learning.index'))
            ->assertOk()
            ->assertSee($rpl->title)
            ->assertDontSee($tkj->title);
    }

    public function test_student_cannot_access_module_mission_or_quiz_of_another_major(): void
    {
        $student = $this->makeStudent('RPL');
        $tkjModule = LearningModule::where('major', 'TKJ')->with('missions')->firstOrFail();
        $tkjMission = $tkjModule->missions->firstOrFail();

        $this->actingAs($student)
            ->get(route('learning.modules.show', ['module' => $tkjModule->slug]))
            ->assertForbidden();

        $this->actingAs($student)
            ->get(route('learning.missions.show', $tkjMission))
            ->assertForbidden();

        $this->actingAs($student)
            ->get(route('learning.modules.quiz', ['module' => $tkjModule->slug]))
            ->assertForbidden();
    }

    public function test_mission_page_does_not_leak_correct_answers(): void
    {
        $student = $this->makeStudent('RPL');
        $mission = LearningModule::where('major', 'RPL')->firstOrFail()->missions()->firstOrFail();

        $response = $this->actingAs($student)
            ->get(route('learning.missions.show', $mission))
            ->assertOk();

        $questions = $response->viewData('questions');
        $this->assertNotEmpty($questions);
        $this->assertArrayNotHasKey('correct_answer_index', $questions->first());
    }

    public function test_completing_mission_with_wrong_answer_does_not_award_xp(): void
    {
        $student = $this->makeStudent('RPL');
        $mission = LearningModule::where('major', 'RPL')->firstOrFail()->missions()->firstOrFail();

        $wrongAnswers = $this->quizAnswers($mission->quiz_data ?? [], correct: false);

        $this->actingAs($student)
            ->post(route('learning.missions.complete', $mission), ['answers' => $wrongAnswers])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertSame(0, $student->studentProfile->fresh()->xp);
        $this->assertDatabaseMissing('user_mission_progress', [
            'user_id' => $student->id,
            'mission_id' => $mission->id,
        ]);
    }

    public function test_completing_mission_awards_xp_badge_and_prevents_duplicate_claims(): void
    {
        $student = $this->makeStudent('RPL');
        $module = LearningModule::where('major', 'RPL')->with('missions')->firstOrFail();
        $mission = $module->missions->firstOrFail();
        $correctAnswers = $this->quizAnswers($mission->quiz_data ?? [], correct: true);

        // Klaim pertama -> berhasil +100 XP & badge first-mission
        $this->actingAs($student)
            ->post(route('learning.missions.complete', $mission), ['answers' => $correctAnswers])
            ->assertRedirect(route('learning.modules.show', ['module' => $module->slug]))
            ->assertSessionHas('success');

        $this->assertSame(GamificationService::XP_PER_MISSION, $student->studentProfile->fresh()->xp);
        $this->assertTrue($student->badges()->where('slug', 'first-mission')->exists());
        $this->assertTrue(
            UserActivity::where('user_id', $student->id)->where('type', 'mission_completed')->exists()
        );

        // Klaim kedua -> duplikat ditolak, XP tetap 100
        $this->actingAs($student)
            ->post(route('learning.missions.complete', $mission), ['answers' => $correctAnswers])
            ->assertRedirect(route('learning.modules.show', ['module' => $module->slug]))
            ->assertSessionHas('warning');

        $this->assertSame(GamificationService::XP_PER_MISSION, $student->studentProfile->fresh()->xp);
    }

    public function test_module_quiz_is_locked_until_all_missions_are_completed(): void
    {
        $student = $this->makeStudent('RPL');
        $module = LearningModule::where('major', 'RPL')->firstOrFail();

        $this->actingAs($student)
            ->get(route('learning.modules.quiz', ['module' => $module->slug]))
            ->assertRedirect(route('learning.modules.show', ['module' => $module->slug]))
            ->assertSessionHas('warning');
    }

    public function test_module_quiz_grades_awards_bonus_xp_and_prevents_duplicate_claims(): void
    {
        $student = $this->makeStudent('RPL');
        $module = LearningModule::where('major', 'RPL')->with('missions')->firstOrFail();

        // Selesaikan semua misi terlebih dahulu
        foreach ($module->missions as $mission) {
            $this->actingAs($student)->post(
                route('learning.missions.complete', $mission),
                ['answers' => $this->quizAnswers($mission->quiz_data ?? [], correct: true)]
            );
        }

        $xpAfterMissions = $student->studentProfile->fresh()->xp;
        $allQuizData = $module->missions->flatMap(fn ($m) => $m->quiz_data ?? [])->values()->all();

        // Kuis gagal (< 70%) -> tidak ada bonus XP
        $this->actingAs($student)
            ->post(route('learning.modules.quiz.submit', ['module' => $module->slug]), [
                'answers' => $this->quizAnswers($allQuizData, correct: false),
            ])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertSame($xpAfterMissions, $student->studentProfile->fresh()->xp);

        // Kuis lulus (>= 70%) -> bonus +100 XP & badge module-finisher
        $this->actingAs($student)
            ->post(route('learning.modules.quiz.submit', ['module' => $module->slug]), [
                'answers' => $this->quizAnswers($allQuizData, correct: true),
            ])
            ->assertRedirect(route('learning.modules.show', ['module' => $module->slug]))
            ->assertSessionHas('success');

        $expectedXp = $xpAfterMissions + GamificationService::XP_MODULE_QUIZ_BONUS;
        $this->assertSame($expectedXp, $student->studentProfile->fresh()->xp);
        $this->assertTrue($student->badges()->where('slug', 'module-finisher')->exists());

        // Klaim ulang kuis modul -> dicegah
        $this->actingAs($student)
            ->post(route('learning.modules.quiz.submit', ['module' => $module->slug]), [
                'answers' => $this->quizAnswers($allQuizData, correct: true),
            ])
            ->assertRedirect(route('learning.modules.show', ['module' => $module->slug]))
            ->assertSessionHas('warning');

        $this->assertSame($expectedXp, $student->studentProfile->fresh()->xp);
    }

    public function test_activity_history_shows_only_own_activities_and_supports_type_filter(): void
    {
        $student = $this->makeStudent('RPL');
        $other = $this->makeStudent('RPL');

        UserActivity::create([
            'user_id' => $student->id,
            'type' => 'mission_completed',
            'description' => 'Aktivitas Misi Siswa A',
            'xp_earned' => 100,
        ]);

        UserActivity::create([
            'user_id' => $student->id,
            'type' => 'assessment_completed',
            'description' => 'Aktivitas Asesmen Siswa A',
            'xp_earned' => 0,
        ]);

        UserActivity::create([
            'user_id' => $other->id,
            'type' => 'mission_completed',
            'description' => 'Aktivitas Rahasia Siswa B',
            'xp_earned' => 100,
        ]);

        $this->actingAs($student)
            ->get(route('learning.activities'))
            ->assertOk()
            ->assertSee('Aktivitas Misi Siswa A')
            ->assertSee('Aktivitas Asesmen Siswa A')
            ->assertDontSee('Aktivitas Rahasia Siswa B');

        $this->actingAs($student)
            ->get(route('learning.activities', ['type' => 'mission_completed']))
            ->assertOk()
            ->assertSee('Aktivitas Misi Siswa A')
            ->assertDontSee('Aktivitas Asesmen Siswa A');
    }

    public function test_assessment_report_and_dashboard_link_directly_to_recommended_modules(): void
    {
        $student = $this->makeStudent('RPL');
        $assessment = Assessment::where('major', 'RPL')->with('questions')->firstOrFail();

        $this->actingAs($student)->post(route('assessment.start', ['assessment' => $assessment->slug]));
        $attempt = AssessmentAttempt::where('user_id', $student->id)->firstOrFail();

        // Kirim jawaban kosong agar semua 5 skill menjadi gap dan semua modul RPL direkomendasikan
        $this->actingAs($student)->post(route('assessment.submit', $attempt), ['answers' => []]);

        $module = LearningModule::where('major', 'RPL')->orderBy('order_index')->firstOrFail();
        $expectedUrl = route('learning.modules.show', ['module' => $module->slug]);

        $this->actingAs($student)
            ->get(route('assessment.report', $attempt))
            ->assertOk()
            ->assertSee($expectedUrl, false);

        $this->actingAs($student)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee($expectedUrl, false)
            ->assertSee(route('learning.activities'), false);
    }

    // ---------------------------------------------------------------- helpers

    private function makeStudent(string $major): User
    {
        $user = User::factory()->createOne([
            'username' => 'student_'.uniqid(),
            'role' => 'student',
        ]);
        $user->assignRole('student');

        StudentProfile::create([
            'user_id' => $user->id,
            'major' => $major,
            'province' => 'Jawa Barat',
            'city' => 'Kota Bandung',
            'skills' => [],
            'employment_status' => 'seeking',
            'xp' => 0,
            'level' => 1,
        ]);

        return $user;
    }

    /** @return array<int, int> */
    private function quizAnswers(array $questions, bool $correct): array
    {
        $answers = [];

        foreach ($questions as $index => $q) {
            $right = (int) $q['correct_answer_index'];
            $answers[$index] = $correct
                ? $right
                : ($right + 1) % count($q['options']);
        }

        return $answers;
    }
}