<?php

namespace Tests\Feature;

use App\Models\Assessment;
use App\Models\AssessmentAnswer;
use App\Models\AssessmentAttempt;
use App\Models\LearningModule;
use App\Models\StudentProfile;
use App\Models\User;
use App\Models\UserActivity;
use Database\Seeders\AssessmentSeeder;
use Database\Seeders\LearningModuleSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssessmentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
        $this->seed(AssessmentSeeder::class);
        $this->seed(LearningModuleSeeder::class);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('assessment.index'))->assertRedirect(route('login'));
    }

    public function test_non_student_roles_cannot_access_assessment(): void
    {
       $company = User::factory()->createOne(['username' => 'company_'.uniqid(), 'role' => 'company']);
        $company->assignRole('company');

        $this->actingAs($company)->get(route('assessment.index'))->assertForbidden();
    }

    public function test_index_only_lists_package_for_students_major(): void
    {
        $student = $this->makeStudent('RPL');
        $rpl = Assessment::where('major', 'RPL')->firstOrFail();
        $tkj = Assessment::where('major', 'TKJ')->firstOrFail();

        $this->actingAs($student)
            ->get(route('assessment.index'))
            ->assertOk()
            ->assertSee($rpl->title)
            ->assertDontSee($tkj->title);
    }

    public function test_student_cannot_start_assessment_of_another_major(): void
    {
        $student = $this->makeStudent('RPL');
        $tkj = Assessment::where('major', 'TKJ')->firstOrFail();

        $this->actingAs($student)
            ->post(route('assessment.start', ['assessment' => $tkj->slug]))
            ->assertForbidden();
    }

    public function test_starting_twice_reuses_the_open_attempt(): void
    {
        $student = $this->makeStudent('RPL');
        $assessment = Assessment::where('major', 'RPL')->firstOrFail();

        $this->actingAs($student)->post(route('assessment.start', ['assessment' => $assessment->slug]));
        $this->actingAs($student)->post(route('assessment.start', ['assessment' => $assessment->slug]));

        $this->assertSame(1, AssessmentAttempt::where('user_id', $student->id)->count());
    }

    public function test_question_page_does_not_leak_correct_answers(): void
    {
        [$student, , $attempt] = $this->startAttempt('RPL');

        $response = $this->actingAs($student)->get(route('assessment.show', $attempt));

        $response->assertOk();
        $questions = $response->viewData('questions');
        $this->assertCount(5, $questions);
        $this->assertArrayNotHasKey('correct_answer_index', $questions->first()->getAttributes());
    }

    public function test_submit_scores_on_server_and_detects_gaps_below_70_percent(): void
    {
        [$student, $assessment, $attempt] = $this->startAttempt('RPL');

        $this->actingAs($student)
            ->post(route('assessment.submit', $attempt), ['answers' => $this->answers($assessment, 3)])
            ->assertRedirect(route('assessment.report', $attempt));

        $attempt->refresh();

        $this->assertNotNull($attempt->completed_at);
        $this->assertEquals(60.0, (float) $attempt->score);
        $this->assertCount(2, $attempt->competency_gaps);
        $this->assertSame(5, AssessmentAnswer::where('attempt_id', $attempt->id)->count());

        $gapSkills = array_column($attempt->competency_gaps, 'skill');
        $this->assertEqualsCanonicalizing(['Git & Kolaborasi', 'REST API & Testing'], $gapSkills);

        $expectedModules = LearningModule::where('major', 'RPL')->whereIn('skill', $gapSkills)->pluck('id')->all();
        $this->assertEqualsCanonicalizing($expectedModules, $attempt->recommended_learning);

        $this->assertTrue(
            UserActivity::where('user_id', $student->id)->where('type', 'assessment_completed')->exists()
        );
    }

    public function test_perfect_score_has_no_gaps(): void
    {
        [$student, $assessment, $attempt] = $this->startAttempt('TKJ');

        $this->actingAs($student)
            ->post(route('assessment.submit', $attempt), ['answers' => $this->answers($assessment, 5)]);

        $attempt->refresh();

        $this->assertEquals(100.0, (float) $attempt->score);
        $this->assertSame([], $attempt->competency_gaps);
        $this->assertSame([], $attempt->recommended_learning);
    }

    public function test_empty_submission_scores_zero_and_marks_every_skill_as_gap(): void
    {
        [$student, , $attempt] = $this->startAttempt('RPL');

        $this->actingAs($student)->post(route('assessment.submit', $attempt), []);

        $attempt->refresh();

        $this->assertEquals(0.0, (float) $attempt->score);
        $this->assertCount(5, $attempt->competency_gaps);
    }

    public function test_submitting_twice_does_not_duplicate_answers_or_change_score(): void
    {
        [$student, $assessment, $attempt] = $this->startAttempt('RPL');

        $this->actingAs($student)->post(route('assessment.submit', $attempt), ['answers' => $this->answers($assessment, 5)]);
        $this->actingAs($student)->post(route('assessment.submit', $attempt), ['answers' => $this->answers($assessment, 0)])
            ->assertRedirect(route('assessment.report', $attempt));

        $this->assertSame(5, AssessmentAnswer::where('attempt_id', $attempt->id)->count());
        $this->assertEquals(100.0, (float) $attempt->fresh()->score);
    }

    public function test_out_of_range_option_index_counts_as_unanswered(): void
    {
        [$student, $assessment, $attempt] = $this->startAttempt('RPL');

        $answers = $this->answers($assessment, 5);
        $firstQuestionId = array_key_first($answers);
        $answers[$firstQuestionId] = 9;

        $this->actingAs($student)->post(route('assessment.submit', $attempt), ['answers' => $answers]);

        $this->assertEquals(80.0, (float) $attempt->fresh()->score);
        $this->assertNull(
            AssessmentAnswer::where('attempt_id', $attempt->id)->where('question_id', $firstQuestionId)->value('selected_index')
        );
    }

    public function test_other_students_cannot_view_or_submit_someone_elses_attempt(): void
    {
        [, , $attempt] = $this->startAttempt('RPL');
        $intruder = $this->makeStudent('RPL');

        $this->actingAs($intruder)->get(route('assessment.show', $attempt))->assertForbidden();
        $this->actingAs($intruder)->post(route('assessment.submit', $attempt), [])->assertForbidden();
        $this->actingAs($intruder)->get(route('assessment.report', $attempt))->assertForbidden();
    }

    public function test_opening_an_expired_attempt_auto_submits_it_with_zero_score(): void
    {
        [$student, $assessment, $attempt] = $this->startAttempt('RPL');
        $attempt->update(['started_at' => now()->subMinutes($assessment->duration_minutes + 5)]);

        $this->actingAs($student)
            ->get(route('assessment.show', $attempt))
            ->assertRedirect(route('assessment.report', $attempt));

        $attempt->refresh();
        $this->assertNotNull($attempt->completed_at);
        $this->assertEquals(0.0, (float) $attempt->score);
    }

    public function test_answers_sent_after_deadline_plus_grace_are_not_graded(): void
    {
        [$student, $assessment, $attempt] = $this->startAttempt('RPL');
        $attempt->update(['started_at' => now()->subMinutes($assessment->duration_minutes + 5)]);

        $this->actingAs($student)
            ->post(route('assessment.submit', $attempt), ['answers' => $this->answers($assessment, 5)])
            ->assertSessionHas('warning');

        $this->assertEquals(0.0, (float) $attempt->fresh()->score);
    }

    public function test_report_shows_score_and_skill_breakdown(): void
    {
        [$student, $assessment, $attempt] = $this->startAttempt('RPL');
        $this->actingAs($student)->post(route('assessment.submit', $attempt), ['answers' => $this->answers($assessment, 3)]);

        $this->actingAs($student)
            ->get(route('assessment.report', $attempt))
            ->assertOk()
            ->assertSee('60')
            ->assertSee('Perlu Penguatan')
            ->assertSee('Git & Kolaborasi');
    }

    public function test_every_assessed_skill_has_a_matching_learning_module(): void
    {
        foreach (Assessment::with('questions')->get() as $assessment) {
            foreach ($assessment->questions as $question) {
                $this->assertTrue(
                    LearningModule::where('major', $assessment->major)->where('skill', $question->skill_tested)->exists(),
                    "Skill '{$question->skill_tested}' ({$assessment->major}) belum punya modul belajar."
                );
            }
        }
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

    /** @return array{0: User, 1: Assessment, 2: AssessmentAttempt} */
    private function startAttempt(string $major): array
    {
        $student = $this->makeStudent($major);
        $assessment = Assessment::where('major', $major)->firstOrFail();

        $this->actingAs($student)->post(route('assessment.start', ['assessment' => $assessment->slug]));

        return [$student, $assessment, AssessmentAttempt::where('user_id', $student->id)->firstOrFail()];
    }

    /**
     * 
     *
     * @return array<int, int>
     */
    private function answers(Assessment $assessment, int $correct): array
    {
        $answers = [];

        foreach ($assessment->questions as $i => $question) {
            $answers[$question->id] = $i < $correct
                ? $question->correct_answer_index
                : ($question->correct_answer_index + 1) % count($question->options);
        }

        return $answers;
    }
}