<?php

namespace Tests\Feature;

use App\Models\InterviewSession;
use App\Models\StudentProfile;
use App\Models\User;
use App\Models\UserActivity;
use App\Services\GamificationService;
use Database\Seeders\BadgeSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InterviewTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            RolePermissionSeeder::class,
            BadgeSeeder::class,
        ]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('interview.index'))->assertRedirect(route('login'));
    }

    public function test_non_student_cannot_access_interview_simulation(): void
    {
        $company = User::factory()->createOne(['username' => 'company_'.uniqid(), 'role' => 'company']);
        $company->assignRole('company');

        $this->actingAs($company)->get(route('interview.index'))->assertForbidden();
        $this->actingAs($company)->post(route('interview.start'))->assertForbidden();
    }

    public function test_starting_creates_three_major_specific_questions_and_reuses_open_session(): void
    {
        $rpl = $this->makeStudent('RPL');
        $tkj = $this->makeStudent('TKJ');

        $this->actingAs($rpl)->post(route('interview.start'));
        $this->actingAs($rpl)->post(route('interview.start'));

        $this->assertSame(1, InterviewSession::where('user_id', $rpl->id)->count());
        $rplSession = InterviewSession::where('user_id', $rpl->id)->firstOrFail();
        $this->assertSame('RPL', $rplSession->major);
        $this->assertCount(3, $rplSession->questions);
        $this->assertStringContainsString('Git', implode(' ', $rplSession->questions));

        $this->actingAs($tkj)->post(route('interview.start'));
        $tkjSession = InterviewSession::where('user_id', $tkj->id)->firstOrFail();
        $this->assertSame('TKJ', $tkjSession->major);
        $this->assertCount(3, $tkjSession->questions);
        $this->assertStringContainsString('OSI', implode(' ', $tkjSession->questions));
    }

    public function test_rule_based_scoring_evaluates_empty_short_and_long_answers_and_awards_150_xp(): void
    {
        $student = $this->makeStudent('RPL');
        $this->actingAs($student)->post(route('interview.start'));
        $session = InterviewSession::where('user_id', $student->id)->firstOrFail();

        $this->actingAs($student)
            ->post(route('interview.submit', $session), [
                'answers' => [
                    0 => '', // kosong -> 0
                    1 => 'Pakai try catch', // < 25 karakter -> 40..60
                    2 => 'Saya membuat feature branch dari main, melakukan commit terstruktur, lalu membuka pull request untuk code review.', // >= 25 karakter -> 80..95
                ],
            ])
            ->assertRedirect(route('interview.result', $session))
            ->assertSessionHas('success');

        $session->refresh();
        $scores = $session->feedback_data['question_scores'];

        $this->assertSame('completed', $session->status);
        $this->assertNotNull($session->completed_at);
        $this->assertSame('rule_based', $session->feedback_data['evaluation_method']);
        $this->assertCount(3, $session->feedback_data['suggestions']);

        $this->assertSame(0, $scores[0]['score']);
        $this->assertGreaterThanOrEqual(40, $scores[1]['score']);
        $this->assertLessThanOrEqual(60, $scores[1]['score']);
        $this->assertGreaterThanOrEqual(80, $scores[2]['score']);
        $this->assertLessThanOrEqual(95, $scores[2]['score']);

        $this->assertSame(GamificationService::XP_INTERVIEW, $student->studentProfile->fresh()->xp);
        $this->assertTrue($student->badges()->where('slug', 'interview-ready')->exists());
        $this->assertTrue(
            UserActivity::where('user_id', $student->id)->where('type', 'interview_completed')->exists()
        );
    }

    public function test_submitting_completed_session_twice_is_idempotent_and_does_not_duplicate_xp(): void
    {
        $student = $this->makeStudent('TKJ');
        $this->actingAs($student)->post(route('interview.start'));
        $session = InterviewSession::where('user_id', $student->id)->firstOrFail();

        $answers = [
            0 => 'Saya mengecek kabel LAN, IP address lewat ipconfig, ping gateway, dan uji DNS.',
            1 => 'Switch bekerja di Layer 2 menggunakan MAC address sedangkan Router bekerja di Layer 3 menggunakan IP address.',
            2 => 'Menggunakan prefix /27 yang menyediakan 30 host aktif per subnet dengan 8 subnet dari jaringan /24.',
        ];

        $this->actingAs($student)->post(route('interview.submit', $session), ['answers' => $answers]);
        $firstScore = (float) $session->fresh()->overall_score;

        $this->actingAs($student)
            ->post(route('interview.submit', $session), ['answers' => [0 => '', 1 => '', 2 => '']])
            ->assertRedirect(route('interview.result', $session));

        $this->assertSame($firstScore, (float) $session->fresh()->overall_score);
        $this->assertSame(GamificationService::XP_INTERVIEW, $student->studentProfile->fresh()->xp);
    }

    public function test_other_student_cannot_access_or_submit_someone_elses_session(): void
    {
        $owner = $this->makeStudent('RPL');
        $intruder = $this->makeStudent('RPL');

        $this->actingAs($owner)->post(route('interview.start'));
        $session = InterviewSession::where('user_id', $owner->id)->firstOrFail();

        $this->actingAs($intruder)->get(route('interview.show', $session))->assertForbidden();
        $this->actingAs($intruder)->post(route('interview.submit', $session), ['answers' => []])->assertForbidden();
        $this->actingAs($intruder)->get(route('interview.result', $session))->assertForbidden();
    }

    public function test_result_page_renders_feedback_and_suggestions(): void
    {
        $student = $this->makeStudent('RPL');
        $this->actingAs($student)->post(route('interview.start'));
        $session = InterviewSession::where('user_id', $student->id)->firstOrFail();

        $this->actingAs($student)->post(route('interview.submit', $session), [
            'answers' => [
                0 => 'Saya memisahkan state lokal komponen dan state global agar aliran data mudah dilacak.',
                1 => 'Saya menggunakan try-catch pada async-await serta memeriksa network tab untuk melihat respons API.',
                2 => 'Saya selalu pull branch terbaru sebelum membuat branch fitur dan menyelesaikan konflik di editor.',
            ],
        ]);

        $this->actingAs($student)
            ->get(route('interview.result', $session))
            ->assertOk()
            ->assertSee('Analisis Soft Skill')
            ->assertSee('Analisis Hard Skill')
            ->assertSee('3 Saran Perbaikan');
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
}