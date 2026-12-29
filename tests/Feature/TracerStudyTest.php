<?php

namespace Tests\Feature;

use App\Models\CompanyProfile;
use App\Models\SchoolProfile;
use App\Models\StudentProfile;
use App\Models\TracerStudy;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TracerStudyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_student_can_submit_tracer_study_and_update_same_graduation_year(): void
    {
        $school = $this->makeSchool();
        $student = $this->makeStudent($school);

        $this->actingAs($student)->post(route('tracer.store'), [
            'full_name' => 'Alumni Contoh',
            'graduation_year' => 2025,
            'employment_status' => 'employed',
            'company_name' => 'PT Contoh',
            'role' => 'Web Developer',
            'monthly_salary' => 5000000,
            'feedback_for_school' => 'Materi praktik sangat membantu.',
        ])->assertRedirect(route('tracer.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('tracer_studies', [
            'user_id' => $student->id,
            'school_id' => $school->id,
            'full_name' => 'Alumni Contoh',
            'major' => 'RPL',
            'employment_status' => 'employed',
            'company_name' => 'PT Contoh',
        ]);

        $this->actingAs($student)->post(route('tracer.store'), [
            'full_name' => 'Alumni Contoh',
            'graduation_year' => 2025,
            'employment_status' => 'entrepreneur',
            'company_name' => 'Usaha Contoh',
        ])->assertRedirect(route('tracer.index'));

        $this->assertDatabaseCount('tracer_studies', 1);
        $this->assertDatabaseHas('tracer_studies', [
            'user_id' => $student->id,
            'graduation_year' => 2025,
            'employment_status' => 'entrepreneur',
            'company_name' => 'Usaha Contoh',
            'monthly_salary' => null,
        ]);
    }

    public function test_student_can_view_tracer_study_history(): void
    {
        $school = $this->makeSchool();
        $student = $this->makeStudent($school);
        $student->tracerStudies()->create([
            'school_id' => $school->id,
            'full_name' => $student->name,
            'major' => 'RPL',
            'graduation_year' => 2024,
            'employment_status' => 'seeking',
        ]);
        $student->tracerStudies()->create([
            'school_id' => $school->id,
            'full_name' => $student->name,
            'major' => 'RPL',
            'graduation_year' => 2025,
            'employment_status' => 'employed',
        ]);

        $this->actingAs($student)->get(route('tracer.index'))
            ->assertOk()
            ->assertSee('Riwayat Pengisian')
            ->assertSee('2024')
            ->assertSee('2025');
    }

    public function test_student_without_school_is_redirected_and_cannot_submit(): void
    {
        $student = $this->makeStudent(null);

        $this->actingAs($student)->get(route('tracer.index'))
            ->assertOk()
            ->assertSee('Profil Anda belum terhubung dengan sekolah');

        $this->actingAs($student)->post(route('tracer.store'), [
            'full_name' => $student->name,
            'graduation_year' => 2025,
            'employment_status' => 'seeking',
        ])->assertRedirect(route('profile.edit'))
            ->assertSessionHas('warning');

        $this->assertDatabaseCount('tracer_studies', 0);
    }

    public function test_tracer_study_fields_are_validated(): void
    {
        $student = $this->makeStudent($this->makeSchool());

        $this->actingAs($student)->post(route('tracer.store'), [
            'full_name' => '',
            'graduation_year' => now()->year + 1,
            'employment_status' => 'unknown',
            'monthly_salary' => -1,
        ])->assertSessionHasErrors([
            'full_name',
            'graduation_year',
            'employment_status',
            'monthly_salary',
        ]);

        $this->assertDatabaseCount('tracer_studies', 0);
    }

    public function test_only_students_can_submit_tracer_studies(): void
    {
        $this->post(route('tracer.store'), [])->assertRedirect(route('login'));

        $company = User::factory()->create([
            'username' => 'company_'.uniqid(),
            'role' => 'company',
        ]);
        $company->assignRole('company');
        CompanyProfile::create([
            'user_id' => $company->id,
            'company_name' => 'PT Contoh',
            'industry' => 'Teknologi',
            'location' => 'Bandung',
        ]);

        $this->actingAs($company)->get(route('tracer.index'))->assertForbidden();
    }

    public function test_school_dashboard_shows_only_its_real_data_and_status_statistics(): void
    {
        $school = $this->makeSchool('SMK Satu');
        $otherSchool = $this->makeSchool('SMK Dua');
        $schoolUser = $school->user;
        $employedStudent = $this->makeStudent($school);
        $seekingStudent = $this->makeStudent($school);
        $otherStudent = $this->makeStudent($otherSchool);

        $this->createTracerStudy($employedStudent, $school, 'seeking', 'Alumni Satu', 2024);
        $this->createTracerStudy($employedStudent, $school, 'employed', 'Alumni Satu', 2025);
        $this->createTracerStudy($seekingStudent, $school, 'seeking', 'Alumni Dua');
        $this->createTracerStudy($otherStudent, $otherSchool, 'entrepreneur', 'Alumni Sekolah Lain');

        $response = $this->actingAs($schoolUser)->get(route('school.tracer.index'));

        $response->assertOk()
            ->assertSee('SMK Satu')
            ->assertSee('Alumni Satu')
            ->assertSee('Alumni Dua')
            ->assertDontSee('Alumni Sekolah Lain')
            ->assertSee('tracerStatusChart');

        $this->assertSame(2, $response->viewData('totalAlumni'));
        $statistics = $response->viewData('statistics');
        $this->assertSame(1, $statistics['employed']['total']);
        $this->assertSame(1, $statistics['seeking']['total']);
        $this->assertSame(0, $statistics['continuing_education']['total']);
        $this->assertSame(0, $statistics['entrepreneur']['total']);
    }

    public function test_school_dashboard_shows_zero_statistics_when_no_alumni_have_submitted(): void
    {
        $school = $this->makeSchool();

        $response = $this->actingAs($school->user)->get(route('school.tracer.index'));

        $response->assertOk()
            ->assertSee('Belum Ada Data Tracer Study')
            ->assertDontSee('tracerStatusChart');
        $this->assertSame(0, $response->viewData('totalAlumni'));

        foreach ($response->viewData('statistics') as $statistic) {
            $this->assertSame(0, $statistic['total']);
        }
    }

    public function test_only_school_role_can_access_school_tracer_dashboard(): void
    {
        $this->get(route('school.tracer.index'))->assertRedirect(route('login'));

        $student = $this->makeStudent($this->makeSchool());
        $this->actingAs($student)->get(route('school.tracer.index'))->assertForbidden();
    }

    private function makeSchool(string $name = 'SMK Uji'): SchoolProfile
    {
        $user = User::factory()->create([
            'username' => 'school_'.uniqid(),
            'role' => 'school',
        ]);
        $user->assignRole('school');

        return SchoolProfile::create([
            'user_id' => $user->id,
            'school_name' => $name.' '.$user->id,
            'province' => 'Jawa Barat',
            'city' => 'Bandung',
        ]);
    }

    private function makeStudent(?SchoolProfile $school): User
    {
        $student = User::factory()->create([
            'username' => 'student_'.uniqid(),
            'role' => 'student',
        ]);
        $student->assignRole('student');

        StudentProfile::create([
            'user_id' => $student->id,
            'school_id' => $school?->id,
            'major' => 'RPL',
            'province' => 'Jawa Barat',
            'city' => 'Bandung',
            'employment_status' => 'seeking',
        ]);

        return $student->fresh();
    }

    private function createTracerStudy(
        User $student,
        SchoolProfile $school,
        string $status,
        string $name,
        int $graduationYear = 2025
    ): TracerStudy {
        return $student->tracerStudies()->create([
            'school_id' => $school->id,
            'full_name' => $name,
            'major' => $student->studentProfile->major,
            'graduation_year' => $graduationYear,
            'employment_status' => $status,
            'company_name' => $status === 'employed' ? 'PT Contoh' : null,
            'role' => $status === 'employed' ? 'Developer' : null,
            'monthly_salary' => $status === 'employed' ? 5000000 : null,
        ]);
    }
}
