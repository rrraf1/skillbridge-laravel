<?php

namespace Tests\Feature;

use App\Models\CompanyProfile;
use App\Models\JobApplication;
use App\Models\JobVacancy;
use App\Models\StudentProfile;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicantReviewTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_company_can_view_applicant_cv_and_advance_application_status(): void
    {
        $company = $this->makeCompany();
        $student = $this->makeStudent();
        $vacancy = $this->createVacancy($company);
        $application = $this->createJobApplication($student, $vacancy);

        $this->actingAs($company)->get(route('company.jobs.applicants.index', $vacancy))
            ->assertOk()
            ->assertSee($student->name)
            ->assertSee($student->email);

        $this->actingAs($company)->get(route('company.applications.show', $application))
            ->assertOk()
            ->assertSee('CV Pelamar')
            ->assertSee('Keahlian')
            ->assertSee('Laravel');

        $this->actingAs($company)->patch(route('company.applications.update', $application), [
            'status' => 'reviewed',
            'reviewer_notes' => 'CV sesuai dengan kualifikasi.',
        ])->assertRedirect(route('company.applications.show', $application))
            ->assertSessionHas('success');

        $application->refresh();
        $this->assertSame('reviewed', $application->status);
        $this->assertSame('CV sesuai dengan kualifikasi.', $application->reviewer_notes);
        $this->assertNotNull($application->reviewed_at);

        $this->actingAs($company)->patch(route('company.applications.update', $application), [
            'status' => 'interviewing',
        ])->assertRedirect(route('company.applications.show', $application));

        $this->assertDatabaseHas('job_applications', [
            'id' => $application->id,
            'status' => 'interviewing',
        ]);
    }

    public function test_company_cannot_access_or_update_applications_for_another_company(): void
    {
        $otherCompany = $this->makeCompany();
        $company = $this->makeCompany();
        $student = $this->makeStudent();
        $vacancy = $this->createVacancy($otherCompany);
        $application = $this->createJobApplication($student, $vacancy);

        $this->actingAs($company)
            ->get(route('company.jobs.applicants.index', $vacancy))
            ->assertForbidden();

        $this->actingAs($company)
            ->get(route('company.applications.show', $application))
            ->assertForbidden();

        $this->actingAs($company)
            ->patch(route('company.applications.update', $application), ['status' => 'reviewed'])
            ->assertForbidden();

        $this->assertDatabaseHas('job_applications', [
            'id' => $application->id,
            'status' => 'submitted',
        ]);
    }

    public function test_company_cannot_skip_application_status_transitions(): void
    {
        $company = $this->makeCompany();
        $student = $this->makeStudent();
        $vacancy = $this->createVacancy($company);
        $application = $this->createJobApplication($student, $vacancy);

        $this->actingAs($company)
            ->patch(route('company.applications.update', $application), ['status' => 'hired'])
            ->assertSessionHasErrors('status');

        $this->assertDatabaseHas('job_applications', [
            'id' => $application->id,
            'status' => 'submitted',
        ]);
    }

    public function test_company_applicant_filter_combines_status_and_dates_and_paginates(): void
    {
        $company = $this->makeCompany();
        $vacancy = $this->createVacancy($company);

        for ($index = 1; $index <= 12; $index++) {
            $student = $this->makeStudent();
            $this->createJobApplication($student, $vacancy, [
                'status' => $index === 1 ? 'reviewed' : 'submitted',
                'applied_at' => now()->subDays($index),
            ]);
        }

        $response = $this->actingAs($company)->get(route('company.jobs.applicants.index', [
            'jobVacancy' => $vacancy,
            'status' => 'submitted',
            'from' => now()->subDays(12)->toDateString(),
            'to' => now()->subDay()->toDateString(),
        ]));

        $response->assertOk();
        $applications = $response->viewData('applications');
        $this->assertSame(11, $applications->total());
        $this->assertTrue($applications->hasPages());
        $this->assertTrue($applications->getCollection()->every(fn (JobApplication $application) => $application->status === 'submitted'));
    }

    public function test_student_sees_only_own_application_history_and_can_filter_it(): void
    {
        $student = $this->makeStudent();
        $otherStudent = $this->makeStudent();
        $company = $this->makeCompany();
        $firstApplication = $this->createJobApplication(
            $student,
            $this->createVacancy($company, ['title' => 'Lamaran Lama']),
            ['status' => 'submitted', 'applied_at' => now()->subDays(10)]
        );
        $secondApplication = $this->createJobApplication(
            $student,
            $this->createVacancy($company, ['title' => 'Lamaran Terbaru']),
            ['status' => 'reviewed', 'applied_at' => now()->subDay()]
        );
        $this->createJobApplication(
            $otherStudent,
            $this->createVacancy($company, ['title' => 'Lamaran Siswa Lain'])
        );

        $this->actingAs($student)->get(route('jobs.applications.index', [
            'status' => 'reviewed',
            'from' => now()->subDays(2)->toDateString(),
            'to' => today()->toDateString(),
        ]))->assertOk()
            ->assertSee('Lamaran Terbaru')
            ->assertDontSee('Lamaran Lama')
            ->assertDontSee('Lamaran Siswa Lain');

        $this->assertDatabaseHas('job_applications', [
            'id' => $firstApplication->id,
            'user_id' => $student->id,
        ]);
        $this->assertDatabaseHas('job_applications', [
            'id' => $secondApplication->id,
            'user_id' => $student->id,
        ]);
    }

    private function makeCompany(): User
    {
        $user = User::factory()->create([
            'username' => 'company_'.uniqid(),
            'role' => 'company',
        ]);
        $user->assignRole('company');

        CompanyProfile::create([
            'user_id' => $user->id,
            'company_name' => 'Perusahaan Uji '.$user->id,
            'industry' => 'Teknologi',
            'location' => 'Bandung',
        ]);

        return $user->fresh();
    }

    private function makeStudent(): User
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
            'city' => 'Kota Bandung',
        ]);

        $user->cv()->create([
            'full_name' => $user->name,
            'email' => $user->email,
            'major' => 'RPL',
            'skills' => ['Laravel'],
            'education' => [['school' => 'SMK Contoh', 'major' => 'RPL', 'year' => '2023 - 2026']],
        ]);

        return $user->fresh();
    }

    private function createVacancy(User $company, array $overrides = []): JobVacancy
    {
        return $company->companyProfile->jobVacancies()->create(array_merge([
            'title' => 'Lowongan Uji',
            'description' => 'Deskripsi lowongan untuk pengujian.',
            'requirements' => ['PHP'],
            'location' => 'Bandung',
            'major_required' => 'all',
            'is_active' => true,
        ], $overrides));
    }

    private function createJobApplication(User $student, JobVacancy $vacancy, array $overrides = []): JobApplication
    {
        return $student->jobApplications()->create(array_merge([
            'job_vacancy_id' => $vacancy->id,
            'cv_id' => $student->cv->id,
            'status' => 'submitted',
            'applied_at' => now(),
        ], $overrides));
    }
}
