<?php

namespace Tests\Feature;

use App\Models\CompanyProfile;
use App\Models\Cv;
use App\Models\JobApplication;
use App\Models\JobVacancy;
use App\Models\StudentProfile;
use App\Models\User;
use App\Notifications\ApplicationStatusChangedNotification;
use App\Notifications\NewJobApplicationNotification;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class JobApplicationNotificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_applying_for_job_sends_mail_and_database_notification_only_to_vacancy_owner(): void
    {
        Notification::fake();

        [$companyUserA, $companyA] = $this->makeCompany('PT Alpha');
        [$companyUserB] = $this->makeCompany('PT Beta');
        $student = $this->makeStudent('Rizky Pratama', 'RPL', withCv: true);
        $vacancy = $this->makeVacancy($companyA, 'Junior Laravel Developer', 'RPL');

        $this->actingAs($student)
            ->post(route('jobs.applications.apply', $vacancy), [
                'cover_letter' => 'Saya siap bergabung.',
            ])
            ->assertRedirect(route('jobs.show', $vacancy))
            ->assertSessionHas('success');

        Notification::assertSentTo(
            $companyUserA,
            NewJobApplicationNotification::class,
            function (NewJobApplicationNotification $notification, array $channels) use ($companyUserA, $student, $vacancy) {
                $this->assertEqualsCanonicalizing(['mail', 'database'], $channels);

                $payload = $notification->toArray($companyUserA);
                $this->assertSame('new_job_application', $payload['type']);
                $this->assertSame($vacancy->id, $payload['vacancy_id']);
                $this->assertSame($student->id, $payload['applicant_id']);

                $mail = $notification->toMail($companyUserA);
                $this->assertStringContainsString($vacancy->title, $mail->subject);

                return true;
            }
        );

        Notification::assertNotSentTo($companyUserB, NewJobApplicationNotification::class);
        Notification::assertNotSentTo($student, NewJobApplicationNotification::class);
    }

    public function test_failed_job_application_does_not_dispatch_notification(): void
    {
        Notification::fake();

        [$companyUser, $company] = $this->makeCompany('PT Alpha');
        $studentWithoutCv = $this->makeStudent('Tanpa CV', 'RPL', withCv: false);
        $vacancy = $this->makeVacancy($company, 'Backend Developer', 'RPL');

        $this->actingAs($studentWithoutCv)
            ->post(route('jobs.applications.apply', $vacancy), [
                'cover_letter' => 'Mencoba tanpa CV.',
            ])
            ->assertSessionHasErrors('cv');

        Notification::assertNothingSent();

        // Lowongan tidak cocok jurusan
        $studentTkj = $this->makeStudent('Siswa TKJ', 'TKJ', withCv: true);
        $this->actingAs($studentTkj)
            ->post(route('jobs.applications.apply', $vacancy), [
                'cover_letter' => 'Jurusan berbeda.',
            ])
            ->assertSessionHasErrors('vacancy');

        Notification::assertNotSentTo($companyUser, NewJobApplicationNotification::class);
    }

    public function test_updating_application_status_notifies_applicant_via_mail_and_database(): void
    {
        Notification::fake();

        [$companyUser, $company] = $this->makeCompany('PT Nusantara Tech');
        $student = $this->makeStudent('Siti Rahma', 'RPL', withCv: true);
        $vacancy = $this->makeVacancy($company, 'Frontend Intern', 'RPL');

        $application = JobApplication::create([
            'job_vacancy_id' => $vacancy->id,
            'user_id' => $student->id,
            'cv_id' => $student->cv->id,
            'status' => 'submitted',
            'applied_at' => now(),
        ]);

        $this->actingAs($companyUser)
            ->patch(route('company.applications.update', $application), [
                'status' => 'reviewed',
                'reviewer_notes' => 'Portofolio sangat rapi.',
            ])
            ->assertRedirect(route('company.applications.show', $application))
            ->assertSessionHas('success');

        Notification::assertSentTo(
            $student,
            ApplicationStatusChangedNotification::class,
            function (ApplicationStatusChangedNotification $notification, array $channels) use ($student, $application, $vacancy) {
                $this->assertEqualsCanonicalizing(['mail', 'database'], $channels);

                $payload = $notification->toArray($student);
                $this->assertSame('application_status_changed', $payload['type']);
                $this->assertSame($application->id, $payload['application_id']);
                $this->assertSame('submitted', $payload['previous_status']);
                $this->assertSame('reviewed', $payload['new_status']);
                $this->assertSame('Portofolio sangat rapi.', $payload['reviewer_notes']);

                $mail = $notification->toMail($student);
                $this->assertStringContainsString($vacancy->title, $mail->subject);
                $this->assertStringContainsString('Portofolio sangat rapi.', implode(' ', $mail->introLines));

                return true;
            }
        );

        Notification::assertNotSentTo($companyUser, ApplicationStatusChangedNotification::class);
    }

    public function test_invalid_status_transition_does_not_dispatch_notification(): void
    {
        Notification::fake();

        [$companyUser, $company] = $this->makeCompany('PT Nusantara Tech');
        $student = $this->makeStudent('Budi Santoso', 'RPL', withCv: true);
        $vacancy = $this->makeVacancy($company, 'QA Engineer', 'RPL');

        $application = JobApplication::create([
            'job_vacancy_id' => $vacancy->id,
            'user_id' => $student->id,
            'cv_id' => $student->cv->id,
            'status' => 'submitted',
            'applied_at' => now(),
        ]);

        // Langsung loncat dari submitted ke hired tidak diperbolehkan
        $this->actingAs($companyUser)
            ->patch(route('company.applications.update', $application), [
                'status' => 'hired',
                'reviewer_notes' => 'Loncat status.',
            ])
            ->assertSessionHasErrors('status');

        Notification::assertNothingSent();
    }

    public function test_notifications_are_persisted_in_database_table(): void
    {
        [$companyUser, $company] = $this->makeCompany('PT Garuda Net');
        $student = $this->makeStudent('Dina Lestari', 'TKJ', withCv: true);
        $vacancy = $this->makeVacancy($company, 'Junior Network Engineer', 'TKJ');

        $this->actingAs($student)
            ->post(route('jobs.applications.apply', $vacancy), [
                'cover_letter' => 'Siap bekerja.',
            ])
            ->assertRedirect(route('jobs.show', $vacancy));

        $this->assertSame(1, $companyUser->notifications()->count());
        $this->assertSame('new_job_application', $companyUser->notifications()->first()->data['type']);

        $application = JobApplication::firstOrFail();

        $this->actingAs($companyUser)
            ->patch(route('company.applications.update', $application), [
                'status' => 'reviewed',
                'reviewer_notes' => 'Lanjut tahap berikut.',
            ])
            ->assertRedirect(route('company.applications.show', $application));

        $this->assertSame(1, $student->notifications()->count());
        $this->assertSame('application_status_changed', $student->notifications()->first()->data['type']);
        $this->assertSame('reviewed', $student->notifications()->first()->data['new_status']);
    }

    /**
     * @return array{0: User, 1: CompanyProfile}
     */
    private function makeCompany(string $name): array
    {
        $user = User::factory()->createOne([
            'username' => 'company_'.uniqid(),
            'role' => 'company',
        ]);
        $user->assignRole('company');

        $company = CompanyProfile::create([
            'user_id' => $user->id,
            'company_name' => $name,
            'industry' => 'Teknologi',
            'location' => 'Bandung',
        ]);

        return [$user, $company];
    }

    private function makeStudent(string $name, string $major, bool $withCv): User
    {
        $user = User::factory()->createOne([
            'name' => $name,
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
        ]);

        if ($withCv) {
            Cv::create([
                'user_id' => $user->id,
                'full_name' => $user->name,
                'email' => $user->email,
                'major' => $major,
            ]);
        }

        return $user;
    }

    private function makeVacancy(CompanyProfile $company, string $title, string $major): JobVacancy
    {
        return JobVacancy::create([
            'company_id' => $company->id,
            'title' => $title,
            'description' => 'Deskripsi lowongan.',
            'location' => 'Bandung',
            'major_required' => $major,
            'is_active' => true,
            'deadline_at' => now()->addDays(10),
        ]);
    }
}
