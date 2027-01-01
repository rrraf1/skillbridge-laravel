<?php

namespace Tests\Feature;

use App\Models\CompanyProfile;
use App\Models\Cv;
use App\Models\JobApplication;
use App\Models\JobVacancy;
use App\Models\StudentProfile;
use App\Models\User;
use App\Services\JobApplicationService;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class StudentJobPortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_student_can_browse_open_vacancies_and_filter_by_major(): void
    {
        $student = $this->makeStudent();
        $company = $this->makeCompany();
        $rplVacancy = $this->createVacancy($company, ['major_required' => 'RPL']);
        $this->createVacancy($company, ['title' => 'Lowongan TKJ', 'major_required' => 'TKJ']);
        $this->createVacancy($company, ['title' => 'Lowongan Nonaktif', 'is_active' => false]);
        $this->createVacancy($company, [
            'title' => 'Lowongan Kedaluwarsa',
            'deadline_at' => now()->subDay(),
        ]);

        $this->actingAs($student)->get(route('jobs.index'))
            ->assertOk()
            ->assertSee($rplVacancy->title)
            ->assertSee('Lowongan TKJ')
            ->assertDontSee('Lowongan Nonaktif')
            ->assertDontSee('Lowongan Kedaluwarsa');

        $this->actingAs($student)->get(route('jobs.index', ['major' => 'RPL']))
            ->assertOk()
            ->assertSee($rplVacancy->title)
            ->assertDontSee('Lowongan TKJ');
    }

    public function test_only_students_can_access_the_job_portal(): void
    {
        $this->get(route('jobs.index'))->assertRedirect(route('login'));

        $company = $this->makeCompany();
        $this->actingAs($company)->get(route('jobs.index'))->assertForbidden();
    }

    public function test_student_can_view_vacancy_details(): void
    {
        $student = $this->makeStudent();
        $company = $this->makeCompany();
        $vacancy = $this->createVacancy($company, [
            'requirements' => ['Menguasai PHP', 'Memahami Git'],
        ]);

        $this->actingAs($student)->get(route('jobs.show', $vacancy))
            ->assertOk()
            ->assertSee($vacancy->title)
            ->assertSee('Menguasai PHP')
            ->assertSee($company->companyProfile->company_name);
    }

    public function test_student_cannot_apply_without_a_saved_cv(): void
    {
        $student = $this->makeStudent();
        $vacancy = $this->createVacancy($this->makeCompany());

        $this->actingAs($student)->post(route('jobs.applications.apply', $vacancy))
            ->assertSessionHasErrors('cv');

        $this->assertDatabaseCount('job_applications', 0);
    }

    public function test_student_can_apply_with_own_cv_and_duplicate_application_is_rejected(): void
    {
        $student = $this->makeStudent();
        $student->cv()->create([
            'full_name' => $student->name,
            'email' => $student->email,
            'major' => 'RPL',
        ]);
        $vacancy = $this->createVacancy($this->makeCompany());

        $this->actingAs($student)->post(route('jobs.applications.apply', $vacancy), [
            'cover_letter' => 'Saya tertarik melamar posisi ini.',
            'cv_id' => Cv::where('user_id', $student->id)->value('id'),
        ])->assertRedirect(route('jobs.show', $vacancy))
            ->assertSessionHas('success');

        $application = JobApplication::firstOrFail();
        $this->assertSame('submitted', $application->status);
        $this->assertSame($student->cv->id, $application->cv_id);

        $this->actingAs($student)->post(route('jobs.applications.apply', $vacancy))
            ->assertSessionHasErrors('application');

        $this->assertDatabaseCount('job_applications', 1);
    }

    public function test_student_cannot_apply_to_a_vacancy_for_another_major(): void
    {
        $student = $this->makeStudent(['major' => 'RPL']);
        $student->cv()->create([
            'full_name' => $student->name,
            'email' => $student->email,
            'major' => 'RPL',
        ]);
        $vacancy = $this->createVacancy($this->makeCompany(), ['major_required' => 'TKJ']);

        $this->actingAs($student)->post(route('jobs.applications.apply', $vacancy))
            ->assertSessionHasErrors('vacancy');

        $this->assertDatabaseCount('job_applications', 0);
    }

    public function test_student_can_withdraw_open_application_but_cannot_withdraw_terminal_status(): void
    {
        $student = $this->makeStudent();
        $student->cv()->create([
            'full_name' => $student->name,
            'email' => $student->email,
            'major' => 'RPL',
        ]);
        $vacancy = $this->createVacancy($this->makeCompany());

        $this->actingAs($student)->post(route('jobs.applications.apply', $vacancy));
        $application = JobApplication::firstOrFail();

        $this->actingAs($student)->delete(route('jobs.applications.withdraw', $application))
            ->assertRedirect(route('jobs.show', $vacancy))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('job_applications', [
            'id' => $application->id,
            'status' => 'withdrawn',
        ]);

        $this->actingAs($student)->delete(route('jobs.applications.withdraw', $application))
            ->assertSessionHasErrors('application');

        $this->actingAs($student)->post(route('jobs.applications.apply', $vacancy))
            ->assertSessionHasErrors('application');

        $this->assertDatabaseCount('job_applications', 1);
    }

    public function test_student_cannot_withdraw_a_rejected_application(): void
    {
        $student = $this->makeStudent();
        $student->cv()->create([
            'full_name' => $student->name,
            'email' => $student->email,
            'major' => 'RPL',
        ]);
        $vacancy = $this->createVacancy($this->makeCompany());
        $application = $student->jobApplications()->create([
            'job_vacancy_id' => $vacancy->id,
            'cv_id' => $student->cv->id,
            'status' => 'rejected',
        ]);

        $this->actingAs($student)
            ->delete(route('jobs.applications.withdraw', $application))
            ->assertSessionHasErrors('application');

        $this->assertDatabaseHas('job_applications', [
            'id' => $application->id,
            'status' => 'rejected',
        ]);
    }

    public function test_student_cannot_withdraw_another_students_application(): void
    {
        $owner = $this->makeStudent();
        $owner->cv()->create([
            'full_name' => $owner->name,
            'email' => $owner->email,
            'major' => 'RPL',
        ]);
        $vacancy = $this->createVacancy($this->makeCompany());
        $application = $owner->jobApplications()->create([
            'job_vacancy_id' => $vacancy->id,
            'cv_id' => $owner->cv->id,
            'status' => 'submitted',
        ]);
        $otherStudent = $this->makeStudent();

        $this->actingAs($otherStudent)
            ->delete(route('jobs.applications.withdraw', $application))
            ->assertForbidden();

        $this->assertDatabaseHas('job_applications', [
            'id' => $application->id,
            'status' => 'submitted',
        ]);
    }

    public function test_failed_application_insert_rolls_back_transaction(): void
    {
        $student = $this->makeStudent();
        $student->cv()->create([
            'full_name' => $student->name,
            'email' => $student->email,
            'major' => 'RPL',
        ]);
        $vacancy = $this->createVacancy($this->makeCompany());

        JobApplication::creating(function () {
            throw new RuntimeException('Gagal menyimpan lamaran.');
        });

        try {
            app(JobApplicationService::class)->apply($student, $vacancy, null);
            $this->fail('Seharusnya proses penyimpanan lamaran gagal.');
        } catch (RuntimeException) {
            $this->assertDatabaseCount('job_applications', 0);
        }
    }

    private function makeStudent(array $profileOverrides = []): User
    {
        $user = User::factory()->create([
            'username' => 'student_'.uniqid(),
            'role' => 'student',
        ]);
        $user->assignRole('student');

        StudentProfile::create(array_merge([
            'user_id' => $user->id,
            'major' => 'RPL',
            'province' => 'Jawa Barat',
            'city' => 'Kota Bandung',
            'skills' => [],
            'employment_status' => 'seeking',
            'xp' => 0,
            'level' => 1,
        ], $profileOverrides));

        return $user->fresh();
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
}
