<?php

namespace Tests\Unit;

use App\Models\InterviewSession;
use App\Models\LearningMission;
use App\Models\LearningModule;
use App\Models\StudentProfile;
use App\Models\User;
use App\Services\GamificationService;
use Database\Seeders\BadgeSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GamificationServiceTest extends TestCase
{
    use RefreshDatabase;

    private GamificationService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([RolePermissionSeeder::class, BadgeSeeder::class]);
        $this->service = app(GamificationService::class);
    }

    public function test_level_calculation_follows_500_xp_per_level(): void
    {
        $this->assertSame(1, $this->service->calculateLevel(0));
        $this->assertSame(1, $this->service->calculateLevel(499));
        $this->assertSame(2, $this->service->calculateLevel(500));
        $this->assertSame(3, $this->service->calculateLevel(1000));
    }

    public function test_mission_xp_prevents_duplicate_claims_and_awards_badge(): void
    {
        $user = $this->createStudentUser();
        $module = $this->createModuleWithMission();
        $mission = $module->missions->first();

        $first = $this->service->awardMissionXp($user, $module, $mission);
        $second = $this->service->awardMissionXp($user, $module, $mission);

        $this->assertTrue($first['awarded']);
        $this->assertSame(100, $first['total_xp']);
        $this->assertFalse($second['awarded']);
        $this->assertSame(100, $second['total_xp']);
        $this->assertDatabaseHas('user_badges', [
            'user_id' => $user->id,
        ]);
        $this->assertSame(1, $user->badges()->count());
    }

    public function test_module_quiz_bonus_prevents_duplicate_null_mission_claims(): void
    {
        $user = $this->createStudentUser();
        $module = $this->createModuleWithMission();

        $first = $this->service->awardModuleQuizXp($user, $module);
        $second = $this->service->awardModuleQuizXp($user, $module);

        $this->assertTrue($first['awarded']);
        $this->assertSame(100, $first['total_xp']);
        $this->assertFalse($second['awarded']);
        $this->assertSame(100, $second['total_xp']);
    }

    public function test_interview_xp_awards_150_once_and_triggers_rising_talent_at_500_xp(): void
    {
        $user = $this->createStudentUser(xp: 400);
        $session = InterviewSession::create([
            'user_id' => $user->id,
            'major' => 'RPL',
            'status' => 'completed',
            'questions' => ['Ceritakan proyek terbaikmu'],
            'answers' => ['Saya membangun aplikasi web Laravel untuk UMKM.'],
            'overall_score' => 88,
            'completed_at' => now(),
        ]);

        $first = $this->service->awardInterviewXp($user, $session);
        $second = $this->service->awardInterviewXp($user, $session);

        $this->assertTrue($first['awarded']);
        $this->assertSame(550, $first['total_xp']);
        $this->assertSame(2, $first['level']);
        $this->assertFalse($second['awarded']);
        $this->assertTrue($user->badges()->where('slug', 'interview-ready')->exists());
        $this->assertTrue($user->badges()->where('slug', 'rising-talent')->exists());
    }

    private function createStudentUser(int $xp = 0): User
    {
        $user = User::factory()->create([
            'username' => 'student_'.uniqid(),
            'role' => 'student',
        ]);
        $user->assignRole('student');

        StudentProfile::create([
            'user_id' => $user->id,
            'major' => 'RPL',
            'province' => 'Jawa Barat',
            'city' => 'Bandung',
            'xp' => $xp,
            'level' => $this->service->calculateLevel($xp),
        ]);

        return $user;
    }

    private function createModuleWithMission(): LearningModule
    {
        $module = LearningModule::create([
            'slug' => 'mod-'.uniqid(),
            'title' => 'Modul Uji',
            'description' => 'Deskripsi modul uji',
            'major' => 'RPL',
            'skill' => 'Web Fullstack',
            'points_xp_total' => 200,
            'order_index' => 1,
        ]);

        LearningMission::create([
            'module_id' => $module->id,
            'title' => 'Misi 1',
            'description' => 'Deskripsi misi 1',
            'content_markdown' => '# Materi',
            'points_xp' => 100,
            'order_index' => 1,
        ]);

        return $module->load('missions');
    }
}