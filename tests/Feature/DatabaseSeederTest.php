<?php

namespace Tests\Feature;

use App\Models\Assessment;
use App\Models\AssessmentQuestion;
use App\Models\Badge;
use App\Models\JobApplication;
use App\Models\JobVacancy;
use App\Models\LearningMission;
use App\Models\LearningModule;
use App\Models\TracerStudy;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_populates_required_roles_modules_badges_and_records(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertEqualsCanonicalizing(
            ['student', 'school', 'company', 'admin'],
            Role::pluck('name')->all()
        );

        $this->assertSame(2, Assessment::count());
        $this->assertSame(10, AssessmentQuestion::count());
        $this->assertSame(10, LearningModule::count());
        $this->assertSame(5, LearningModule::where('major', 'RPL')->count());
        $this->assertSame(5, LearningModule::where('major', 'TKJ')->count());
        $this->assertGreaterThanOrEqual(20, LearningMission::count());
        $this->assertSame(4, Badge::count());
        $this->assertGreaterThanOrEqual(5, JobVacancy::count());
        $this->assertGreaterThanOrEqual(4, JobApplication::count());
        $this->assertGreaterThanOrEqual(4, TracerStudy::count());

        $totalRecords = User::count()
            + AssessmentQuestion::count()
            + LearningModule::count()
            + LearningMission::count()
            + Badge::count()
            + JobVacancy::count()
            + TracerStudy::count();

        $this->assertGreaterThanOrEqual(15, $totalRecords);

        // Semua user wajib sinkron dengan Spatie Role.
        foreach (User::all() as $user) {
            $this->assertTrue($user->hasRole($user->role), "User {$user->email} tidak sinkron role Spatie.");
        }
    }
}