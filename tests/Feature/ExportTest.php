<?php

namespace Tests\Feature;

use App\Models\CompanyProfile;
use App\Models\Cv;
use App\Models\JobApplication;
use App\Models\JobVacancy;
use App\Models\SchoolProfile;
use App\Models\StudentProfile;
use App\Models\TracerStudy;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_guests_are_redirected_to_login_from_all_export_routes(): void
    {
        $this->get(route('exports.tracer', 'csv'))->assertRedirect(route('login'));
        $this->get(route('exports.vacancies', 'csv'))->assertRedirect(route('login'));
        $this->get(route('exports.applications', 'pdf'))->assertRedirect(route('login'));
        $this->get(route('exports.admin-report', 'csv'))->assertRedirect(route('login'));
    }

    public function test_invalid_export_format_returns_not_found(): void
    {
        $admin = $this->makeUser('admin');

        $this->actingAs($admin)
            ->get('/exports/admin-report/xlsx')
            ->assertNotFound();
    }

    public function test_role_authorization_blocks_unauthorized_exports(): void
    {
        $student = $this->makeUser('student');
        [$schoolUser] = $this->makeSchool('SMKN 1 A');
        [$companyUser] = $this->makeCompany('PT Alpha');

        // Student tidak boleh akses export manapun
        $this->actingAs($student)->get(route('exports.tracer', 'csv'))->assertForbidden();
        $this->actingAs($student)->get(route('exports.vacancies', 'csv'))->assertForbidden();
        $this->actingAs($student)->get(route('exports.applications', 'csv'))->assertForbidden();
        $this->actingAs($student)->get(route('exports.admin-report', 'csv'))->assertForbidden();

        // School tidak boleh akses vacancies, applications, admin-report
        $this->actingAs($schoolUser)->get(route('exports.vacancies', 'csv'))->assertForbidden();
        $this->actingAs($schoolUser)->get(route('exports.applications', 'pdf'))->assertForbidden();
        $this->actingAs($schoolUser)->get(route('exports.admin-report', 'csv'))->assertForbidden();

        // Company tidak boleh akses tracer atau admin-report
        $this->actingAs($companyUser)->get(route('exports.tracer', 'csv'))->assertForbidden();
        $this->actingAs($companyUser)->get(route('exports.admin-report', 'pdf'))->assertForbidden();
    }

    public function test_school_exports_only_own_tracer_studies_and_sanitizes_csv_formulas(): void
    {
        [$schoolUserA, $schoolA] = $this->makeSchool('SMKN 1 Bandung');
        [, $schoolB] = $this->makeSchool('SMKN 2 Jakarta');
        $studentA = $this->makeStudent('Rizky', 'RPL');
        $studentB = $this->makeStudent('Dina', 'TKJ');

        TracerStudy::create([
            'user_id' => $studentA->id,
            'school_id' => $schoolA->id,
            'full_name' => 'Rizky Alumni A',
            'major' => 'RPL',
            'graduation_year' => 2026,
            'employment_status' => 'employed',
            'company_name' => '=SUM(1+1)',
            'role' => 'Dev',
            'monthly_salary' => 5000000,
            'submitted_at' => now(),
        ]);

        TracerStudy::create([
            'user_id' => $studentB->id,
            'school_id' => $schoolB->id,
            'full_name' => 'Dina Alumni B',
            'major' => 'TKJ',
            'graduation_year' => 2026,
            'employment_status' => 'seeking',
            'submitted_at' => now(),
        ]);

        // CSV sekolah A hanya berisi Alumni A + formula di-neutralkan
        $response = $this->actingAs($schoolUserA)
            ->get(route('exports.tracer', 'csv'))
            ->assertOk();

        $this->assertStringContainsString('text/csv', (string) $response->headers->get('Content-Type'));
        $this->assertStringContainsString('attachment;', (string) $response->headers->get('Content-Disposition'));

        $content = $response->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $content);
        $this->assertStringContainsString('Rizky Alumni A', $content);
        $this->assertStringContainsString("'=SUM(1+1)", $content);
        $this->assertStringNotContainsString('Dina Alumni B', $content);

        // Print/PDF view sekolah A
        $this->actingAs($schoolUserA)
            ->get(route('exports.tracer', 'pdf'))
            ->assertOk()
            ->assertSee('Rizky Alumni A')
            ->assertSee('window.print()', false)
            ->assertDontSee('Dina Alumni B');

        // Admin melihat keduanya
        $admin = $this->makeUser('admin');
        $adminCsv = $this->actingAs($admin)->get(route('exports.tracer', 'csv'))->streamedContent();
        $this->assertStringContainsString('Rizky Alumni A', $adminCsv);
        $this->assertStringContainsString('Dina Alumni B', $adminCsv);
    }

    public function test_company_exports_only_own_vacancies_and_applications_with_filters_and_idor_protection(): void
    {
        [$companyUserA, $companyA] = $this->makeCompany('PT Alpha');
        [, $companyB] = $this->makeCompany('PT Beta');
        $studentA = $this->makeStudent('Andi RPL', 'RPL');
        $studentB = $this->makeStudent('Budi TKJ', 'TKJ');

        $vacancyA = JobVacancy::create([
            'company_id' => $companyA->id,
            'title' => 'Backend Laravel Alpha',
            'description' => 'Lowongan Alpha',
            'location' => 'Bandung',
            'major_required' => 'RPL',
            'is_active' => true,
        ]);

        $vacancyB = JobVacancy::create([
            'company_id' => $companyB->id,
            'title' => 'Network Engineer Beta',
            'description' => 'Lowongan Beta',
            'location' => 'Jakarta',
            'major_required' => 'TKJ',
            'is_active' => true,
        ]);

        $cvA = Cv::create(['user_id' => $studentA->id, 'full_name' => $studentA->name, 'email' => $studentA->email, 'major' => 'RPL']);
        $cvB = Cv::create(['user_id' => $studentB->id, 'full_name' => $studentB->name, 'email' => $studentB->email, 'major' => 'TKJ']);

        JobApplication::create([
            'job_vacancy_id' => $vacancyA->id,
            'user_id' => $studentA->id,
            'cv_id' => $cvA->id,
            'status' => 'interviewing',
            'applied_at' => '2026-12-10 10:00:00',
        ]);
        JobApplication::create([
            'job_vacancy_id' => $vacancyA->id,
            'user_id' => $studentB->id,
            'cv_id' => $cvB->id,
            'status' => 'rejected',
            'applied_at' => '2026-12-01 10:00:00',
        ]);
        JobApplication::create([
            'job_vacancy_id' => $vacancyB->id,
            'user_id' => $studentB->id,
            'cv_id' => $cvB->id,
            'status' => 'submitted',
            'applied_at' => '2026-12-12 10:00:00',
        ]);

        // Export vacancies milik perusahaan A saja
        $vacanciesCsv = $this->actingAs($companyUserA)
            ->get(route('exports.vacancies', 'csv'))
            ->assertOk()
            ->streamedContent();
        $this->assertStringContainsString('Backend Laravel Alpha', $vacanciesCsv);
        $this->assertStringNotContainsString('Network Engineer Beta', $vacanciesCsv);

        // Export applications dengan filter status & tanggal
        $appsCsv = $this->actingAs($companyUserA)
            ->get(route('exports.applications', [
                'format' => 'csv',
                'vacancy_id' => $vacancyA->id,
                'status' => 'interviewing',
                'from' => '2026-12-05',
                'to' => '2026-12-15',
            ]))
            ->assertOk()
            ->streamedContent();
        $this->assertStringContainsString('Andi RPL', $appsCsv);
        $this->assertStringNotContainsString('Budi TKJ', $appsCsv);

        // Anti-IDOR: perusahaan A tidak boleh export pelamar lowongan perusahaan B
        $this->actingAs($companyUserA)
            ->get(route('exports.applications', [
                'format' => 'csv',
                'vacancy_id' => $vacancyB->id,
            ]))
            ->assertForbidden();

        // Print/PDF view lowongan & lamaran
        $this->actingAs($companyUserA)
            ->get(route('exports.vacancies', 'pdf'))
            ->assertOk()
            ->assertSee('Backend Laravel Alpha')
            ->assertDontSee('Network Engineer Beta');

        $this->actingAs($companyUserA)
            ->get(route('exports.applications', ['format' => 'pdf', 'vacancy_id' => $vacancyA->id]))
            ->assertOk()
            ->assertSee('Andi RPL')
            ->assertSee('Budi TKJ');
    }

    public function test_admin_can_export_platform_summary_report_in_csv_and_pdf(): void
    {
        $admin = $this->makeUser('admin');
        $this->makeStudent('Siswa Satu', 'RPL');

        $csv = $this->actingAs($admin)
            ->get(route('exports.admin-report', 'csv'))
            ->assertOk()
            ->streamedContent();

        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv);
        $this->assertStringContainsString('Total Pengguna', $csv);
        $this->assertStringContainsString('Rata-rata Readiness Score', $csv);
        $this->assertStringContainsString('Total Alumni Unik', $csv);

        $this->actingAs($admin)
            ->get(route('exports.admin-report', 'pdf'))
            ->assertOk()
            ->assertSee('Laporan Ringkasan Platform (Admin)')
            ->assertSee('window.print()', false);
    }

    private function makeUser(string $role): User
    {
        $user = User::factory()->createOne([
            'username' => $role.'_'.uniqid(),
            'role' => $role,
        ]);
        $user->assignRole($role);

        return $user;
    }

    /**
     * @return array{0: User, 1: SchoolProfile}
     */
    private function makeSchool(string $name): array
    {
        $user = $this->makeUser('school');
        $school = SchoolProfile::create([
            'user_id' => $user->id,
            'school_name' => $name,
            'province' => 'Jawa Barat',
            'city' => 'Kota Bandung',
        ]);

        return [$user, $school];
    }

    /**
     * @return array{0: User, 1: CompanyProfile}
     */
    private function makeCompany(string $name): array
    {
        $user = $this->makeUser('company');
        $company = CompanyProfile::create([
            'user_id' => $user->id,
            'company_name' => $name,
            'industry' => 'Teknologi',
            'location' => 'Bandung',
        ]);

        return [$user, $company];
    }

    private function makeStudent(string $name, string $major): User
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

        return $user;
    }
}
